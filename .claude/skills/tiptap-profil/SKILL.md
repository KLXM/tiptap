---
name: tiptap-profil
description: Eigenes TipTap-Editor-Profil als PHP-Klasse im Projekt oder AddOn anlegen (#[AsTiptapProfile]) und in Modulen, YForm oder Textareas verwenden. Verwenden, wenn ein Editor mit eigener Werkzeugleiste gebraucht wird oder ein Backend-Profil in Code überführt werden soll.
---

# Editor-Profil als Klasse

Profile aus Code sind versioniert, brauchen keinen Datenbank-Abgleich zwischen Stage und Live und sind im Backend
schreibgeschützt. Vorrang bei gleichem Namen: **Code > Datenbank > mitgeliefert** (`Klxm\Tiptap\Profiles::all()`).

## Schritte

1. **Startpunkt wählen.** Schnellster Weg: im Backend *TipTap-Editor → Profile* ein Profil im Builder
   zusammenklicken und **Als PHP-Klasse** wählen – das erzeugt den Code. Sonst ein mitgeliefertes Profil als
   Vorlage nehmen (`src/Profile/SimpleProfile.php`, `DefaultProfile.php`, `MarkdownProfile.php`).
2. **Datei anlegen**, z. B. im Projekt `src/Tiptap/NewsProfile.php` (oder im eigenen AddOn unter `src/`):

```php
<?php

namespace Project\Tiptap;

use Klxm\Tiptap\AsTiptapProfile;
use Klxm\Tiptap\ProfileDefinition;
use Override;

#[AsTiptapProfile('tiptap.news', 'Meldungen', description: 'Kurztexte für Meldungen')]
final class NewsProfile extends ProfileDefinition
{
    #[Override]
    public function config(): array
    {
        return [
            'toolbar' => [
                ['bold', 'italic'],
                ['bulletList', 'orderedList'],
                ['link', 'unlink'],
                ['undo', 'redo'],
            ],
            'link' => ['records' => ['rex_yf_news']],
            'linkStyles' => [['label' => 'Als Button', 'class' => 'btn btn--primary']],
            'maxLength' => 1500,
        ];
    }
}
```

3. **Attribut ausfüllen** (`Klxm\Tiptap\AsTiptapProfile`):
   - `name` mit Kennung `tiptap.` (`tiptap.news`). Gleicher Name wie ein mitgeliefertes Profil (`tiptap.default`)
     ersetzt dieses für alle Installationen.
   - `label`, `description` als Text oder `new Translatable('schluessel')` (dann Schlüssel in `lang/de_de.lang`
     und `lang/en_gb.lang` des Pakets).
   - `mode: Mode::Markdown` für Markdown statt HTML; `priority` für die Reihenfolge in der Liste.
4. **`config()`** liefert dieselbe Struktur wie der JSON-Export eines Profils (Optionen: `docs/03_profiles.md`).
   Nur Abweichungen angeben – fehlende Werte ergänzt `Profile::DEFAULTS`.
5. **Cache leeren:** `php bin/console cache:clear` – neue oder umbenannte Klassen findet die `ClassDiscovery` erst
   danach. Änderungen an `config()` wirken sofort.
6. **Verwenden:**
   - Modul: `#[Editor('Text', profile: 'tiptap.news')] public string $text = '';` (`Klxm\Tiptap\Field\Editor`)
   - YForm: `Editor::new('text')->profile('tiptap.news')`
   - Textarea: `data-tiptap="tiptap.news"`

## Prüfen

- `php -l src/Tiptap/NewsProfile.php`
- Backend *TipTap-Editor → Profile*: Profil erscheint mit Markierung **Code** und Herkunft („Code · project“);
  ein gleichnamiges Datenbank-Profil wird als „überdeckt“ angezeigt.
- Editor im Modul öffnen: Werkzeugleiste stimmt, Zeichenzähler/`maxLength` greift; gespeichertes HTML enthält nur,
  was das Profil erlaubt (Sanitizer, `docs/06_security.md`).

Nur Formate (Block-, Text-, Link-Stile) zu vorhandenen Profilen ergänzen? Dafür `#[AsTiptapStyles]` mit
`StyleDefinition` statt eines eigenen Profils (`docs/05_developer.md`).
