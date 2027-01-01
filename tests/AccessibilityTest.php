<?php

namespace Klxm\Tiptap\Tests;

use Klxm\Tiptap\Accessibility;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Accessibility fixes of the output: images in links, new window, files, tables, headings.
 *
 * @internal
 */
final class AccessibilityTest extends TestCase
{
    #[DataProvider('provideImages')]
    public function testImages(string $html, string $expected): void
    {
        self::assertSame($expected, Accessibility::images($html, static fn (string $href): ?string => 'https://example.org/team' === $href ? 'Team' : null));
    }

    /** @return iterable<string, array{string, string}> */
    public static function provideImages(): iterable
    {
        yield 'image and text in one link (H2)' => [
            '<a href="/x"><img src="a.jpg" alt="Photo of the team"> Our team</a>',
            '<a href="/x"><img src="a.jpg" alt=""> Our team</a>',
        ];
        yield 'only visually hidden text keeps the alt' => [
            '<a href="/x"><img src="a.jpg" alt="Lake"><span class="sr-only">Enlarge image 1</span></a>',
            '<a href="/x"><img src="a.jpg" alt="Lake"><span class="sr-only">Enlarge image 1</span></a>',
        ];
        yield 'image-only link without alt gets the title (F89)' => [
            '<a href="/x" title="Home"><img src="logo.svg" alt=""></a>',
            '<a href="/x" title="Home"><img src="logo.svg" alt="Home"></a>',
        ];
        yield 'image-only link without alt and title gets the target name' => [
            '<a href="https://example.org/team"><img src="logo.svg" alt=""></a>',
            '<a href="https://example.org/team"><img src="logo.svg" alt="Team"></a>',
        ];
        yield 'image-only link with alt stays' => [
            '<a href="/x"><img src="logo.svg" alt="Example Inc."></a>',
            '<a href="/x"><img src="logo.svg" alt="Example Inc."></a>',
        ];
        yield 'aria-label names the link' => [
            '<a href="/x" aria-label="Home"><img src="logo.svg" alt="Logo"> Start</a>',
            '<a href="/x" aria-label="Home"><img src="logo.svg" alt="Logo"> Start</a>',
        ];
        yield 'alt repeating the caption' => [
            '<figure><img src="a.jpg" alt="The lake at dawn"><figcaption>The lake at  dawn</figcaption></figure>',
            '<figure><img src="a.jpg" alt=""><figcaption>The lake at  dawn</figcaption></figure>',
        ];
        yield 'alt different from the caption' => [
            '<figure><img src="a.jpg" alt="Boats on the lake"><figcaption>Summer 2026</figcaption></figure>',
            '<figure><img src="a.jpg" alt="Boats on the lake"><figcaption>Summer 2026</figcaption></figure>',
        ];
    }

    #[DataProvider('provideLinks')]
    public function testLinks(string $html, string $expected): void
    {
        self::assertSame($expected, Accessibility::links($html, '(opens in a new tab)', 'sr-only'));
    }

    /** @return iterable<string, array{string, string}> */
    public static function provideLinks(): iterable
    {
        yield 'new window' => [
            '<a href="https://example.org" target="_blank">Example</a>',
            '<a href="https://example.org" target="_blank" rel="noopener">Example<span class="sr-only"> (opens in a new tab)</span></a>',
        ];
        yield 'notice already there' => [
            '<a href="https://example.org" target="_blank" rel="noopener">Example<span class="sr-only"> (öffnet in neuem Tab)</span></a>',
            '<a href="https://example.org" target="_blank" rel="noopener">Example<span class="sr-only"> (öffnet in neuem Tab)</span></a>',
        ];
        yield 'rel gets noopener' => [
            '<a href="https://example.org" target="_blank" rel="me">Example (opens in a new tab)</a>',
            '<a href="https://example.org" target="_blank" rel="me noopener">Example (opens in a new tab)</a>',
        ];
        yield 'aria-label gets the notice' => [
            '<a href="https://example.org" target="_blank" rel="noopener" aria-label="Example">Go</a>',
            '<a href="https://example.org" target="_blank" rel="noopener" aria-label="Example (opens in a new tab)">Go</a>',
        ];
        yield 'file link gets its type' => [
            '<a href="https://example.org/files/report.pdf">Annual report</a>',
            '<a href="https://example.org/files/report.pdf">Annual report<span class="sr-only"> (PDF)</span></a>',
        ];
        yield 'file type already named' => [
            '<a href="/files/report.pdf">Annual report (PDF)</a>',
            '<a href="/files/report.pdf">Annual report (PDF)</a>',
        ];
        yield 'images and pages are no files' => [
            '<a href="/media/photo.jpg">Photo</a><a href="/about/">About</a>',
            '<a href="/media/photo.jpg">Photo</a><a href="/about/">About</a>',
        ];
    }

    public function testTables(): void
    {
        self::assertSame(
            '<table><tbody><tr><th scope="col">A</th><th scope="col">B</th></tr><tr><th scope="row">1</th><td>2</td></tr></tbody></table>',
            Accessibility::tables('<table><tbody><tr><th>A</th><th>B</th></tr><tr><th>1</th><td>2</td></tr></tbody></table>'),
        );
    }

    #[DataProvider('provideHeadings')]
    public function testHeadings(string $html, string $expected, int $top = 2, ?bool $h1 = true): void
    {
        self::assertSame($expected, Accessibility::headings($html, $top, $h1));
    }

    /** @return iterable<string, array{0: string, 1: string, 2?: int, 3?: bool|null}> */
    public static function provideHeadings(): iterable
    {
        yield 'skip after h1' => ['<h1>A</h1><h3>B</h3><h4>C</h4><h2>D</h2>', '<h1>A</h1><h2>B</h2><h3>C</h3><h2>D</h2>'];
        yield 'siblings keep their level' => ['<h3>A</h3><h4>B</h4><h3>C</h3>', '<h2>A</h2><h3>B</h3><h2>C</h2>'];
        // a further h1 becomes a section like the h2 after it (pages: a second intro element)
        yield 'second h1 becomes h2' => ['<h1 class="x">A</h1><h1>B</h1><h2>C</h2>', '<h1 class="x">A</h1><h2>B</h2><h2>C</h2>'];
        yield 'correct structure stays' => ['<h1>A</h1><h2>B</h2><h3>C</h3><h2>D</h2>', '<h1>A</h1><h2>B</h2><h3>C</h3><h2>D</h2>'];
        yield 'below a section heading' => ['<h2>A</h2><h4>B</h4>', '<h3>A</h3><h4>B</h4>', 3, false];
        yield 'no h1 allowed' => ['<h1>A</h1><h2>B</h2>', '<h2>A</h2><h2>B</h2>', 2, false];
    }
}
