<?php

namespace Klxm\Tiptap;

use Closure;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Util\Formatter;
use Throwable;

use function array_pop;
use function basename;
use function end;
use function html_entity_decode;
use function htmlspecialchars;
use function implode;
use function in_array;
use function max;
use function mb_strtolower;
use function min;
use function parse_url;
use function preg_match;
use function preg_match_all;
use function preg_quote;
use function preg_replace;
use function preg_replace_callback;
use function rawurldecode;
use function str_contains;
use function str_replace;
use function str_starts_with;
use function strip_tags;
use function strtolower;
use function substr;
use function strtoupper;
use function trim;

use const ENT_HTML5;
use const ENT_QUOTES;
use const PHP_URL_PATH;

/**
 * Safe accessibility fixes for HTML output (WCAG 2.2): they only add or correct what the markup already states and
 * never change visible text. Used by {@see Output::render()} and by other add-ons for their own output (e.g. fluid).
 *
 *  - Links opening a new window get a visually hidden notice and `rel="noopener"` (G201).
 *  - Links to files (PDF, Office, ZIP …) get type and size in their name, visually hidden (2.4.4, H30).
 *  - An image inside a link that also has visible text gets `alt=""` – the text names the link (H2, WAI tutorial
 *    „functional images“). An image as the only content of a link keeps its alt; an empty one is filled from the link's
 *    title or a name the caller resolves from the target (F89).
 *  - An image whose alt repeats its caption (figcaption) gets `alt=""` (no double announcement).
 *  - Header cells of tables get `scope` (H63): first row = column, otherwise row.
 *  - {@see self::headings()}: heading levels without skips, optionally one h1 (1.3.1, G141).
 */
final class Accessibility
{
    /**
     * Website texts of the notices per language (ISO 639-1 of the page language): new window and decimal separator of
     * file sizes. Unknown languages get English. Projects add or change them with {@see self::setTexts()}.
     */
    private const array TEXTS = [
        'de' => ['new_window' => '(öffnet in neuem Tab)', 'decimal' => ','],
        'en' => ['new_window' => '(opens in a new tab)', 'decimal' => '.'],
        'fr' => ['new_window' => '(s’ouvre dans un nouvel onglet)', 'decimal' => ','],
        'es' => ['new_window' => '(se abre en una pestaña nueva)', 'decimal' => ','],
        'it' => ['new_window' => '(si apre in una nuova scheda)', 'decimal' => ','],
        'pt' => ['new_window' => '(abre em uma nova aba)', 'decimal' => ','],
        'nl' => ['new_window' => '(opent in een nieuw tabblad)', 'decimal' => ','],
        'da' => ['new_window' => '(åbner i en ny fane)', 'decimal' => ','],
        'sv' => ['new_window' => '(öppnas i en ny flik)', 'decimal' => ','],
        'nb' => ['new_window' => '(åpnes i en ny fane)', 'decimal' => ','],
        'no' => ['new_window' => '(åpnes i en ny fane)', 'decimal' => ','],
        'fi' => ['new_window' => '(avautuu uuteen välilehteen)', 'decimal' => ','],
        'pl' => ['new_window' => '(otwiera się w nowej karcie)', 'decimal' => ','],
        'cs' => ['new_window' => '(otevře se v nové kartě)', 'decimal' => ','],
        'sk' => ['new_window' => '(otvorí sa na novej karte)', 'decimal' => ','],
        'hu' => ['new_window' => '(új lapon nyílik meg)', 'decimal' => ','],
        'ro' => ['new_window' => '(se deschide într-o filă nouă)', 'decimal' => ','],
        'hr' => ['new_window' => '(otvara se u novoj kartici)', 'decimal' => ','],
        'sl' => ['new_window' => '(odpre se v novem zavihku)', 'decimal' => ','],
        'el' => ['new_window' => '(ανοίγει σε νέα καρτέλα)', 'decimal' => ','],
        'tr' => ['new_window' => '(yeni sekmede açılır)', 'decimal' => ','],
        'ru' => ['new_window' => '(откроется в новой вкладке)', 'decimal' => ','],
        'uk' => ['new_window' => '(відкриється в новій вкладці)', 'decimal' => ','],
        'ar' => ['new_window' => '(يفتح في علامة تبويب جديدة)', 'decimal' => '.'],
        'ja' => ['new_window' => '（新しいタブで開きます）', 'decimal' => '.'],
        'zh' => ['new_window' => '（在新标签页中打开）', 'decimal' => '.'],
    ];

    /** @var array<string, array<string, string>> texts set by the project */
    private static array $texts = [];

    /**
     * Own texts for a language, e.g. in the project's boot():
     * `Accessibility::setTexts('fr', ['new_window' => '(nouvel onglet)'])` – keys `new_window` and `decimal`.
     *
     * @param array<string, string> $texts
     */
    public static function setTexts(string $language, array $texts): void
    {
        self::$texts[strtolower($language)] = $texts + (self::$texts[strtolower($language)] ?? []);
    }

    /** Website text in the language of the page (or $language): project text, built-in text, English */
    public static function siteText(string $key, ?string $language = null): string
    {
        if (null === $language) {
            try {
                $language = Language::getCurrent()->code;
            } catch (Throwable) {
                $language = 'de';
            }
        }
        $language = strtolower($language);
        $short = substr($language, 0, 2);

        return self::$texts[$language][$key] ?? self::$texts[$short][$key]
            ?? self::TEXTS[$short][$key] ?? self::TEXTS['en'][$key] ?? '';
    }

    /** File types named in link texts (images and videos usually open in a viewer and are left alone) */
    public const array FILE_TYPES = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp', 'rtf', 'csv', 'txt', 'zip', 'epub', 'mp3', 'm4a', 'wav', 'ics', 'vcf', 'gpx', 'kml'];

    /** Classes that hide text visually but keep it for screen readers */
    private const string HIDDEN_CLASSES = '(?:rex-sr-only|sr-only|visually-hidden|is-sr-only|screen-reader-text)';

    /**
     * All fixes except headings.
     *
     * @param string|null $newWindow notice for links opening a new window (default: text of the page language)
     * @param string $hiddenClass class that hides text visually (`rex-sr-only` is defined in tiptap-media.css)
     * @param Closure(string): ?string|null $nameFor name for an image-only link with an empty alt, from its href
     */
    public static function fix(string $html, ?string $newWindow = null, string $hiddenClass = 'rex-sr-only', ?Closure $nameFor = null, ?string $fileInfo = null): string
    {
        if ('' === $html || !str_contains($html, '<')) {
            return $html;
        }
        $html = self::images($html, $nameFor);
        $html = self::links($html, $newWindow ?? self::siteText('new_window'), $hiddenClass, $fileInfo ?? '({0}, {1})');

        return self::tables($html);
    }

    /**
     * Links: notice for a new window, file type and size for downloads.
     *
     * @param string $fileInfo pattern for the file notice, `{0}` type, `{1}` size (e.g. „({0}, {1})“)
     */
    public static function links(string $html, string $newWindow, string $hiddenClass = 'rex-sr-only', string $fileInfo = '({0}, {1})'): string
    {
        if (!str_contains($html, '<a')) {
            return $html;
        }

        return (string) preg_replace_callback('~<a(\s[^>]*)?>(.*?)</a>~is', static function (array $m) use ($newWindow, $hiddenClass, $fileInfo): string {
            $attrs = $m[1] ?? '';
            $inner = $m[2];
            $label = self::attr($attrs, 'aria-label');
            $name = mb_strtolower(self::text($inner) . ' ' . ($label ?? ''));
            $add = [];

            $href = self::attr($attrs, 'href') ?? '';
            $ext = self::fileType($href);
            if (null !== $ext && !preg_match('~\b' . preg_quote($ext, '~') . '\b~i', $name)) {
                $size = self::fileSize($href);
                $add[] = '' !== $size
                    ? str_replace(['{0}', '{1}'], [strtoupper($ext), $size], $fileInfo)
                    : '(' . strtoupper($ext) . ')';
            }

            if (1 === preg_match('~\starget\s*=\s*["\']?_blank~i', $attrs)) {
                $rel = self::attr($attrs, 'rel');
                if (null === $rel) {
                    $attrs .= ' rel="noopener"';
                } elseif (!preg_match('~\bno(?:opener|referrer)\b~i', $rel)) {
                    $attrs = (string) preg_replace('~\srel\s*=\s*(["\'])(.*?)\1~is', ' rel="$2 noopener"', $attrs, 1);
                }
                if ('' !== $newWindow && !self::mentionsNewWindow($name, $newWindow)) {
                    $add[] = $newWindow;
                }
            }
            if (!$add) {
                return '<a' . $attrs . '>' . $inner . '</a>';
            }
            $note = implode(' ', $add);
            // an aria-label replaces the content as name – the notice has to go there
            if (null !== $label) {
                $attrs = (string) preg_replace('~\saria-label\s*=\s*(["\'])(.*?)\1~is', ' aria-label="' . htmlspecialchars(trim($label) . ' ' . $note, ENT_QUOTES) . '"', $attrs, 1);

                return '<a' . $attrs . '>' . $inner . '</a>';
            }

            return '<a' . $attrs . '>' . $inner . '<span class="' . htmlspecialchars($hiddenClass, ENT_QUOTES) . '"> ' . htmlspecialchars($note, ENT_QUOTES) . '</span></a>';
        }, $html);
    }

    /**
     * Images in links and figures (see class description).
     *
     * @param Closure(string): ?string|null $nameFor name for an image-only link from its href
     */
    public static function images(string $html, ?Closure $nameFor = null): string
    {
        if (!str_contains($html, '<img')) {
            return $html;
        }
        if (str_contains($html, '<a')) {
            $html = (string) preg_replace_callback('~<a(\s[^>]*)?>(.*?)</a>~is', static function (array $m) use ($nameFor): string {
                $attrs = $m[1] ?? '';
                $inner = $m[2];
                if (!str_contains($inner, '<img') || null !== self::attr($attrs, 'aria-label') || null !== self::attr($attrs, 'aria-labelledby')) {
                    return $m[0];
                }
                // visible text names the link: the image is part of it (H2) – unless it is hidden itself
                if ('' !== self::text($inner, true)) {
                    return '<a' . $attrs . '>' . self::setAlt($inner, '') . '</a>';
                }
                // image-only link (hidden helper text aside): it needs a name (F89)
                if ('' !== self::text($inner) || '' !== self::alts($inner)) {
                    return $m[0];
                }
                $name = self::attr($attrs, 'title');
                $name = null !== $name && '' !== trim($name) ? trim($name) : ($nameFor ? $nameFor(self::attr($attrs, 'href') ?? '') : null);
                if (null === $name || '' === trim($name)) {
                    return $m[0];
                }

                return '<a' . $attrs . '>' . self::setAlt($inner, trim($name), true) . '</a>';
            }, $html);
        }
        if (str_contains($html, '<figcaption')) {
            $html = (string) preg_replace_callback('~<figure\b[^>]*>.*?</figure>~is', static function (array $m): string {
                if (!preg_match('~<figcaption\b[^>]*>(.*?)</figcaption>~is', $m[0], $cap) || 1 !== preg_match_all('~<img\b~i', $m[0])) {
                    return $m[0];
                }
                $caption = self::normalize(self::text($cap[1]));
                $alt = preg_match('~<img\b[^>]*\salt\s*=\s*(["\'])(.*?)\1~is', $m[0], $a) ? self::normalize(html_entity_decode($a[2], ENT_QUOTES | ENT_HTML5)) : '';

                return '' !== $alt && $alt === $caption ? self::setAlt($m[0], '') : $m[0];
            }, $html);
        }

        return $html;
    }

    /** Header cells get scope: first row of a table = column headers, elsewhere row headers (H63) */
    public static function tables(string $html): string
    {
        if (!str_contains($html, '<th')) {
            return $html;
        }

        return (string) preg_replace_callback('~<table\b[^>]*>.*?</table>~is', static function (array $m): string {
            $row = -1;

            return (string) preg_replace_callback('~<tr\b[^>]*>.*?</tr>~is', static function (array $r) use (&$row): string {
                ++$row;
                $scope = 0 === $row ? 'col' : 'row';

                return (string) preg_replace_callback('~<th\b([^>]*)>~i', static fn (array $t): string => preg_match('~\sscope\s*=~i', $t[1])
                    ? $t[0]
                    : '<th' . $t[1] . ' scope="' . $scope . '">', $r[0]);
            }, $m[0]);
        }, $html);
    }

    /**
     * Heading levels without skips (1.3.1): each heading is at most one level below the one it follows; the relative
     * order the author chose stays. With $h1 the first h1 stays, every further h1 becomes h2. Headings of the
     * content start at $top at the earliest (2 = below the h1 of the page).
     *
     * @param bool|null $h1 true: h1 allowed once; false: no h1 (already on the page); null: leave h1 as is
     */
    public static function headings(string $html, int $top = 2, ?bool $h1 = true): string
    {
        if (!preg_match('~<h[1-6][\s>]~i', $html)) {
            return $html;
        }
        $top = max(1, min(6, $top));
        $stack = [];   // list<array{0: int, 1: int}> input level → output level of the open headings
        $h1Used = false === $h1;
        $map = [];

        // first pass: level of every heading, in document order
        preg_match_all('~<h([1-6])(?=[\s>])~i', $html, $all);
        foreach ($all[1] as $i => $in) {
            $in = (int) $in;
            if (1 === $in && null !== $h1) {
                if (!$h1Used) {
                    $h1Used = true;
                    $map[$i] = 1;
                    $stack = [[1, 1]];
                    continue;
                }
                $in = 2;
            } elseif (1 === $in) {
                $map[$i] = 1;
                $stack = [[1, 1]];
                continue;
            }
            while ($stack && end($stack)[0] > $in) {
                array_pop($stack);
            }
            if ($stack && end($stack)[0] === $in) {
                $out = end($stack)[1];
                array_pop($stack);
            } elseif ($stack) {
                $out = end($stack)[1] + 1;
            } else {
                $out = $top;
            }
            $out = min(6, max(1 === ($stack[0][1] ?? 0) ? 2 : $top, $out));
            $stack[] = [$in, $out];
            $map[$i] = $out;
        }

        $i = -1;
        $open = [];

        return (string) preg_replace_callback('~<(/?)h([1-6])(?=[\s>])~i', static function (array $m) use (&$i, &$open, $map): string {
            if ('/' === $m[1]) {
                $level = array_pop($open) ?? (int) $m[2];

                return '</h' . $level;
            }
            ++$i;
            $level = $map[$i] ?? (int) $m[2];
            $open[] = $level;

            return '<h' . $level;
        }, $html);
    }

    /** Type of a file link (lower case) or null */
    public static function fileType(string $href): ?string
    {
        $href = html_entity_decode($href, ENT_QUOTES | ENT_HTML5);
        if ('' === $href || str_starts_with($href, '#') || preg_match('~^(?:mailto|tel|javascript):~i', $href)) {
            return null;
        }
        $path = (string) parse_url($href, PHP_URL_PATH);
        if (!preg_match('~\.([a-z0-9]{2,4})$~i', $path, $m)) {
            return null;
        }
        $ext = strtolower($m[1]);

        return in_array($ext, self::FILE_TYPES, true) ? $ext : null;
    }

    /** Size of a file from the media pool („1.2 MB“), otherwise '' */
    public static function fileSize(string $href): string
    {
        $path = rawurldecode((string) parse_url(html_entity_decode($href, ENT_QUOTES | ENT_HTML5), PHP_URL_PATH));
        if (!str_contains($path, '/media/')) {
            return '';
        }
        try {
            $media = Media::get(basename($path));

            // decimal separator of the page language (the core's getFormattedSize() always uses a comma)
            return null !== $media ? Formatter::bytes($media->size, [1, self::siteText('decimal')]) : '';
        } catch (Throwable) {
            return '';
        }
    }

    private static function mentionsNewWindow(string $name, string $notice): bool
    {
        return str_contains($name, mb_strtolower(trim($notice, ' ()')))
            || 1 === preg_match('~neue[mn]?\s+(?:tab|fenster)|new\s+(?:tab|window)|nouvel(?:le)?\s+(?:onglet|fenêtre)~iu', $name);
    }

    /** Text of a fragment; $visible: without visually hidden and aria-hidden parts */
    private static function text(string $html, bool $visible = false): string
    {
        $html = (string) preg_replace('~<(svg|script|style|template)\b.*?</\1>~is', ' ', $html);
        if ($visible) {
            $html = self::dropHidden($html);
        }

        return self::normalize(html_entity_decode(strip_tags((string) preg_replace('~<[^>]+>~', ' $0', $html)), ENT_QUOTES | ENT_HTML5));
    }

    /** Removes elements with aria-hidden="true" or a visually hidden class (innermost first, no nesting of the same tag needed) */
    private static function dropHidden(string $html): string
    {
        $pattern = '~<(span|div|p|em|strong|small|i|b)\b(?=[^>]*(?:\saria-hidden\s*=\s*["\']true["\']|\sclass\s*=\s*["\'][^"\']*\b' . self::HIDDEN_CLASSES . '\b))[^>]*>(?:(?!<\1\b).)*?</\1>~is';
        for ($n = 0; $n < 5; ++$n) {
            $next = (string) preg_replace($pattern, ' ', $html);
            if ($next === $html) {
                break;
            }
            $html = $next;
        }

        return $html;
    }

    /** Joined alt texts of the images of a fragment */
    private static function alts(string $html): string
    {
        preg_match_all('~<img\b[^>]*\salt\s*=\s*(["\'])(.*?)\1~is', $html, $m);

        return trim(implode(' ', $m[2]));
    }

    /** Sets the alt of all images ($firstOnly: of the first; the others become decorative) */
    private static function setAlt(string $html, string $alt, bool $firstOnly = false): string
    {
        $n = 0;

        return (string) preg_replace_callback('~<img\b([^>]*?)(\s*/?)>~i', static function (array $m) use ($alt, $firstOnly, &$n): string {
            $value = $firstOnly && $n++ > 0 ? '' : $alt;
            $attrs = (string) preg_replace('~\salt(?:\s*=\s*(["\']).*?\1|(?=[\s/>]|$))~is', '', $m[1]);

            return '<img' . $attrs . ' alt="' . htmlspecialchars($value, ENT_QUOTES) . '"' . $m[2] . '>';
        }, $html);
    }

    /** Value of an attribute (decoded) or null */
    private static function attr(string $attrs, string $name): ?string
    {
        if (!preg_match('~\s' . preg_quote($name, '~') . '\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))~i', $attrs, $m)) {
            return null;
        }

        return html_entity_decode(($m[1] ?? '') . ($m[2] ?? '') . ($m[3] ?? ''), ENT_QUOTES | ENT_HTML5);
    }

    private static function normalize(string $text): string
    {
        return mb_strtolower(trim((string) preg_replace('~\s+~u', ' ', $text)));
    }
}
