<?php

use Klxm\Tiptap\RecordLinks;
use Klxm\Tiptap\TiptapAddon;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Core;
use Redaxo\Core\Filesystem\Url;
use Redaxo\Core\Http\Request;
use Redaxo\Core\Language\Language;
use Redaxo\Core\Security\CsrfToken;
use Redaxo\Core\Translation\I18n;
use Redaxo\Core\View\Component\Section;
use Redaxo\Core\View\Html;
use Redaxo\Core\View\Message;

use function Redaxo\Core\View\escape;

$addon = TiptapAddon::instance();
$csrf = CsrfToken::factory('tiptap_settings');
$tables = RecordLinks::tables();

if ('post' === Request::requestMethod()) {
    if (!$csrf->isValid()) {
        echo Message::error(I18n::msg('csrf_token_invalid'));
    } else {
        $urls = [];
        foreach (Request::post('record_urls', 'array', []) as $table => $url) {
            if (isset($tables[$table]) && is_string($url) && '' !== trim($url)) {
                $urls[$table] = mb_substr(trim($url), 0, 500);
            }
        }
        $addon->setConfig('record_urls', $urls);
        $addon->setConfig('resolve_links', Request::post('resolve_links', 'bool', false));
        echo Message::success(I18n::msg('tiptap_settings_saved'));
    }
}

$urls = (array) $addon->getConfig('record_urls', []);

// Address template with the core linkmap (overlay via rex.pick, builder.js): the button writes redaxo://ID and keeps
// the parameters; free input (other addresses with {id}) stays possible.
$canPick = (bool) Core::requireUser()->getComplexPerm('structure')?->hasStructurePerm();
$urlField = static function (string $id, string $table, string $value) use ($canPick): string {
    $article = preg_match('~^redaxo://(\\d+)~', $value, $m) ? Article::get((int) $m[1]) : null;
    $title = I18n::msg('tiptap_settings_url_pick');

    return '<div class="rex-input-group" data-tiptap-record-url data-category="' . (int) ($article->categoryId ?? 0) . '" data-language="' . Language::getCurrentId() . '">'
        . '<input class="rex-input" type="text" id="' . $id . '" name="record_urls[' . escape($table) . ']" value="' . escape($value) . '" placeholder="redaxo://12?id={id}" spellcheck="false">'
        . '<span class="rex-input-group-actions"><button type="button" class="rex-button" data-variant="field" data-tiptap-record-pick title="' . $title . '" aria-label="' . $title . '"' . ($canPick ? '' : ' disabled') . '>'
        . '<i class="rex-icon rex-icon-open-linkmap" aria-hidden="true"></i></button></span></div>'
        . (null !== $article ? '<p class="rex-field-note">' . escape($article->name . ' [' . $article->id . ']') . '</p>' : '');
};

$body = '<label class="tt-b-check"><input type="checkbox" name="resolve_links" value="1"' . ($addon->getConfig('resolve_links') ? ' checked' : '') . '> <span>'
    . I18n::msg('tiptap_settings_resolve') . '</span></label>'
    . '<p class="rex-field-note">' . I18n::msg('tiptap_settings_resolve_note') . '</p>';

$records = '<p>' . I18n::rawMsg('tiptap_settings_records_intro') . '</p>';
if (!$tables) {
    $records .= '<p class="rex-u-text-muted">' . I18n::msg('tiptap_settings_no_yform') . '</p>';
} else {
    $records .= '<table class="rex-table"><thead><tr><th>' . I18n::msg('tiptap_settings_table') . '</th><th>' . I18n::msg('tiptap_settings_url') . '</th></tr></thead><tbody>';
    foreach ($tables as $name => $label) {
        $id = 'tt-url-' . preg_replace('/[^a-z0-9_-]/i', '', $name);
        $records .= '<tr><td><label for="' . $id . '"><strong>' . escape($label) . '</strong><br><code>' . escape($name) . '</code></label></td>'
            . '<td>' . $urlField($id, $name, (string) ($urls[$name] ?? '')) . '</td></tr>';
    }
    $records .= '</tbody></table>';
}

echo '<form method="post" action="' . Url::currentBackendPage() . '">'
    . $csrf->getHiddenField()
    . new Section(title: I18n::rawMsg('tiptap_settings_output'), body: Html::raw($body))->render()
    . new Section(title: I18n::rawMsg('tiptap_settings_records'), body: Html::raw($records))->render()
    . '<div class="rex-form-actions"><button class="rex-button" data-variant="primary" type="submit">' . I18n::msg('tiptap_save') . '</button></div>'
    . '</form>';
