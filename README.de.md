![TipTap for REDAXO 6](docs/images/hero.png)

# TipTap for REDAXO 6

> **Kompatibel mit [fluid](https://github.com/KLXM/fluid)**, dem Bearbeiten direkt auf der Website für REDAXO 6. tiptap funktioniert auch ohne fluid. Mit [fluid plus](https://github.com/KLXM/fluid_plus) ist es eingebunden: Texte werden direkt auf der Seite und in der Seitenleiste bearbeitet.

WYSIWYG- und Markdown-Editor für REDAXO 6 auf Basis von [TipTap](https://tiptap.dev) (ProseMirror). Er läuft im
Backend, in Collections und im Frontend.
Ein AddOn von [KLXM Crossmedia](https://klxm.de). · [English](README.md)

![Editor mit Überschrift, Liste, Button-Link, Bild und Tabelle](docs/images/editor.png)

## Was das AddOn kann

- **Markdown oder HTML** je Profil. Der Quelltext ist ausgezeichnet: Markdown sieht aus wie formatierter Text,
  HTML bekommt Syntax-Hervorhebung.
- **Profile ohne Code:** Ein Builder stellt die Toolbar per Klick oder Drag & Drop in Gruppen zusammen, mit Menüs,
  Symbolen und Live-Vorschau. Import und Export laufen über JSON.
- **Profile als PHP-Klassen** (`#[AsTiptapProfile('tiptap.news', …)]`): versioniert mit dem Projekt, ohne Abgleich der
  Datenbank zwischen Stage und Live.
- **REDAXO-Anbindung:**
  - Seiten aus der Linkmap (`redaxo://ID`).
  - Dateien und Bilder aus dem Medienpool, mit Mediamanager-Typ.
  - Links auf YForm-Datensätze.
- **Formate als CSS-Klassen:** Block-, Text-, Link- (z. B. „Als Button“), Bild- und Listenformate sowie die
  Ausrichtung. Es entstehen keine `style`-Attribute, das hält die Content-Security-Policy ein.
- **Videos und Einbettungen:**
  - Lokale Videos aus dem Medienpool mit Vorschaubild, Steuerelementen, Autoplay, Schleife, Medienformaten und
    Seitenverhältnis.
  - YouTube und Vimeo per Adresse (auch einfach einfügen). Gespeichert wird nur die Adresse; auf der Website ein
    2-Klick-Platzhalter mit Vorschaubild vom eigenen Server, vor dem Klick lädt nichts vom Anbieter.
  - HTML-Embeds: geschützter Block für eigenes HTML/JS, den das Bearbeiten nicht zerstört. Freigeben dürfen nur
    Benutzer mit dem Recht „HTML-Embeds“ (Signatur des Servers), Skripte bekommen den Nonce der Antwort, optional
    erst nach Einwilligung.
- **Barrierefrei von selbst:** Hinweise beim Schreiben (vage Linktexte, Überschriftenebenen, Tabellen ohne Kopfzeile,
  fehlende Alternativtexte); die Ausgabe ergänzt Hinweise für neue Fenster und Dateien, `alt=""` für Bilder in Links mit
  Text und `scope` für Kopfzellen (`Klxm\Tiptap\Accessibility`).
- **Listen:** Zählweise je Ebene (1, a, A, i, I), Startnummer, gegliedert (1.1, 1.2) per Vorlage.
- **Kontextmenüs** für Tabellen, Listen, Bilder, Links und Überschriften. Dazu kommt eine **Link-Leiste**, die das
  Ziel lesbar anzeigt.
- **Collections und Repeater:** Das Web Component `<rex-tiptap>` startet bei neuen Einträgen von selbst und bleibt
  beim Sortieren erhalten.
- **Frontend und Gäste:** eigenes Bundle, das sich bei Bedarf selbst lädt. Eingaben werden auf dem Server nach dem
  Profil bereinigt. Angemeldete Backend-Benutzer haben auf der Website dieselben Werkzeuge wie im Backend (Linkmap,
  Medienpool, Datensätze); ohne Anmeldung bleiben vorhandene Links erhalten.
- **Bearbeiten im Kontext (Inline-Modus):** `RexTiptap.inline(element, profil)` macht ein Element der Seite selbst zum
  Editor – mit schwebender Werkzeugleiste in einer Zeile (was nicht passt, liegt hinter „⋯“) und Link-Leiste, auch im
  Shadow DOM. Der Text behält die Typografie der Website, Formate sehen aus wie für Besucher. So arbeitet z. B.
  [fluid](https://github.com/KLXM/fluid) (Bearbeiten auf der Website).
- **Seiten- und Medienauswahl auf der Website:** Eine Oberfläche wie fluid hängt ihre eigene Auswahl ein
  (`RexTiptap.pick`), im Backend bleibt es `rex.pick()`.
- **Eigene Link-Schemata** je Profil (`link.schemes`, z. B. `media://`), die das Projekt oder ein AddOn selbst
  auflöst – im Editor und im Sanitizer erlaubt.
- **Erweiterbar:** andere AddOns melden Werkzeuge, TipTap-Erweiterungen, Kontextmenü-Einträge, Symbole und Texte
  an (`Tiptap::register(new Plugin(…))`) und liefern eigene Profile als Klasse mit – fluid etwa `tiptap.fluid`.
  Formate für vorhandene Profile melden sie wie Module per Klasse an: `#[AsTiptapStyles('consent_kit.links', …)]` – mit Gruppen (z. B. „Schrift“, „Farbe“), die sich im Menü gegenseitig ersetzen, und eigenem CSS für den Editor.

## Bilder

| Bearbeiten im Kontext (Inline-Modus in fluid) | Im Formular auf der Website (Seitenleiste von fluid) |
| --- | --- |
| ![Schwebende Werkzeugleiste direkt auf der Seite, Menü Textformate geöffnet](docs/images/inline.png) | ![TipTap in der Seitenleiste von fluid](docs/images/frontend-sidebar.jpg) |

| Profil-Builder | Einstellungen und Vorschau |
| --- | --- |
| ![Toolbar-Builder mit Gruppen und Werkzeugen](docs/images/builder.png) | ![Einstellungen und Live-Vorschau](docs/images/builder-settings.png) |

| Rechtsklick in eine Liste | Rechtsklick in eine Tabelle |
| --- | --- |
| ![Kontextmenü einer Liste](docs/images/list-menu.png) | ![Kontextmenü einer Tabelle](docs/images/context-menu.png) |

| Link-Leiste | Markdown, ausgezeichnet |
| --- | --- |
| ![Link-Leiste mit lesbarem Ziel](docs/images/link-bubble.png) | ![Markdown-Quelltext mit Auszeichnung](docs/images/source-markdown.png) |

| HTML-Quelltext | Profile aus Code, mitgeliefert, Datenbank |
| --- | --- |
| ![HTML-Quelltext mit Hervorhebung](docs/images/source-html.png) | ![Profilliste](docs/images/profiles.png) |

| Als YForm-Feld (hier die Erklärung im Glossar) | |
| --- | --- |
| ![TipTap als Editor eines YForm-Textfelds](docs/images/yform-field.png) | |

## Installation

```bash
composer require klxm/tiptap:^1.0@beta
php bin/console migrate
```

Mitgeliefert sind die Profile `tiptap.default`, `tiptap.simple`, `tiptap.markdown` und `tiptap.guest`. Sie lassen
sich im Backend anpassen und jederzeit zurücksetzen.

## Kurz

```php
use Klxm\Tiptap\Field\Editor;
use Klxm\Tiptap\Tiptap;

#[Editor('Text', profile: 'tiptap.default')]
public string $text = '';

public function output(): string
{
    return Tiptap::render($this->text, 'tiptap.default');
}
```

- **YForm 6:** `yield \Klxm\Tiptap\YForm\Editor::new('text')->profile('tiptap.simple');`
- **Beliebige Textarea:** `<textarea data-tiptap="tiptap.simple">`
- **Frontend:** `echo Tiptap::editor('nachricht', $value, 'tiptap.guest');` und beim Absenden
  `Tiptap::sanitize(…, 'tiptap.guest')`.

Ein Profil als Klasse im Projekt:

```php
#[AsTiptapProfile('tiptap.news', 'Meldungen')]
final class NewsProfile extends ProfileDefinition
{
    public function config(): array
    {
        return ['toolbar' => [['bold', 'italic'], ['bulletList', 'orderedList'], ['link', 'unlink']]];
    }
}
```

## Tastenkürzel

| Aktion | Mac | Windows / Linux |
| --- | --- | --- |
| Fett, kursiv, unterstrichen | ⌘ B, I, U | Strg + B, I, U |
| Durchgestrichen, Code, Markieren | ⌘ ⇧ S, ⌘ E, ⌘ ⇧ H | Strg + Umschalt + S, Strg + E, Strg + Umschalt + H |
| Hochgestellt, tiefgestellt | ⌘ . / ⌘ , | Strg + . / Strg + , |
| Link | ⌘ K | Strg + K |
| Absatz, Überschrift 2–4 | ⌘ ⌥ 0, ⌘ ⌥ 2–4 | Strg + Alt + 0, Strg + Alt + 2–4 |
| Aufzählung, nummerierte Liste, Zitat | ⌘ ⇧ 8, ⌘ ⇧ 7, ⌘ ⇧ B | Strg + Umschalt + 8, 7, B |
| Einrücken / ausrücken (Liste), nächste Zelle (Tabelle) | Tab / ⇧ Tab | Tab / Umschalt + Tab |
| Zeilenumbruch | ⇧ Enter | Umschalt + Enter |
| Rückgängig, wiederholen | ⌘ Z, ⌘ ⇧ Z | Strg + Z, Strg + Y |
| In die Werkzeugleiste, zurück in den Text | ⌥ F10, Esc | Alt + F10, Esc |
| Kontextmenü | ⇧ F10 | Umschalt + F10 |

Alle Kürzel mit Erklärung: [Einstieg → Tastenkürzel](docs/01_start.md#tastenkürzel).

## Doku

Die Doku steht im Backend unter **TipTap-Editor → Doku** und in [`docs/`](docs/):

- [Einstieg](docs/01_start.md)
- [Verwendung](docs/02_usage.md)
- [Profile](docs/03_profiles.md)
- [Profile als PHP-Klassen](docs/04_code.md)
- [Für Entwickler](docs/05_developer.md)
- [Sicherheit](docs/06_security.md)

## Entwicklung

```bash
npm install
npm run build   # oder: npm run watch
```

Die Quellen liegen in `resources/js/`. Das Ergebnis in `assets/` wird eingecheckt, damit Composer-Nutzer kein npm
brauchen. CodeMirror für die Quelltext-Ansicht wird erst beim Öffnen nachgeladen (`assets/chunks/`).

## Lizenz

MIT, © KLXM Crossmedia GmbH. Enthält TipTap/ProseMirror (MIT), CodeMirror/Lezer (MIT), marked (MIT), linkifyjs (MIT)
und Lucide-Symbole (ISC).
