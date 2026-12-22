<?php

namespace Klxm\Tiptap;

/**
 * Base class for text formats from code, see {@see AsTiptapStyles}.
 *
 * `styles()` returns the format keys of a profile config: `blockStyles`, `inlineStyles`, `listStyles`, `linkStyles`
 * (same structure as in {@see Profile::DEFAULTS}). A format only shows where the profile has the tool for it
 * (`blockStyle`, `inlineStyle`, lists, `link`) – the toolbar stays the profile's decision.
 *
 * A format may name a `group` (e.g. „Schrift“, „Farbe“): the menu shows it as a heading, and text formats of one group
 * replace each other instead of piling up (a text has one font, one color). `stylesheets()` brings the CSS for the
 * editor.
 */
abstract class StyleDefinition
{
    /**
     * Formats by key: `blockStyles`, `inlineStyles`, `listStyles`, `linkStyles` – each a list of
     * `['label' => …, 'class' => …]`, optionally with `group` (block formats also `element`, list formats also `list`).
     *
     * @return array<string, mixed>
     */
    abstract public function styles(): array;

    /**
     * Stylesheets that style the formats inside the editor, as URLs. The editor loads them in the backend and with
     * `Tiptap::assets()` on the website; a page that styles the classes itself (e.g. the theme of the website) does not
     * need them there, so return them only where they are missing, e.g. `Core::isBackend() ? [...] : []`.
     *
     * The same stylesheets style the preview of the formats in the menus of the editor.
     *
     * @return list<string>
     */
    public function stylesheets(): array
    {
        return [];
    }

    /** Decides at runtime whether the formats apply to a profile (after the names in {@see AsTiptapStyles}) */
    public function applies(Profile $profile): bool
    {
        return true;
    }
}
