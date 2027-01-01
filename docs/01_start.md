# Einstieg

Der TipTap-Editor bringt einen modernen WYSIWYG- und Markdown-Editor nach REDAXO 6. Er basiert auf
[TipTap](https://tiptap.dev) (ProseMirror) und ist so gebaut, dass Admins ihn **ohne Code** einrichten und
Entwickler ihn **mit eigenen Werkzeugen** erweitern können.

## Was das AddOn kann

- **Profile** mit Toolbar-Builder: Werkzeuge per Klick oder Drag & Drop in Gruppen anordnen, Menüs
  (Absatzformat, Ausrichtung, Tabelle, Sonderzeichen) inklusive, Live-Vorschau.
- **Speicherformat je Profil:** HTML oder Markdown. Im Markdown-Modus bietet der Builder nur Werkzeuge an,
  die sich verlustfrei als Markdown speichern lassen.
- **REDAXO-Anbindung:** interne Links über die Linkmap (`redaxo://ID`), Dateien und Bilder aus dem Medienpool.
- **Collections und Repeater:** Der Editor ist ein Web Component (`<rex-tiptap>`). Er startet von selbst, wenn
  ein Eintrag hinzukommt, und überlebt das Verschieben.
- **Frontend:** derselbe Editor auf der Website, z. B. in fluid oder für Gäste in minimaler Form. Die Eingaben
  werden auf dem Server nach dem Profil bereinigt.
- **Import/Export** von Profilen als JSON, dazu **Profile als PHP-Klassen** (`#[AsTiptapProfile]`), versioniert mit dem
  Projekt. Siehe [Profile als PHP-Klassen](04_code.md).
- **Quelltext mit Auszeichnung:** Markdown sieht aus wie formatierter Text, die Syntax bleibt sichtbar. HTML bekommt
  Syntax-Hervorhebung. Die Ansicht nutzt CodeMirror und wird erst beim Öffnen nachgeladen.
- **Datensätze verlinken** (YForm) und **Bilder in passender Größe** über Mediamanager-Typen.
- **Content-Security-Policy:** keine `style`-Attribute, keine Inline-Skripte. Ausrichtung und Formate sind Klassen.
- **Erweiterbar:** andere AddOns melden Werkzeuge, TipTap-Erweiterungen, Symbole und Texte an.

## Schnellstart

1. Unter **TipTap-Editor → Profile** stehen vier mitgelieferte Profile: `tiptap.default`, `tiptap.simple`,
   `tiptap.markdown` und `tiptap.guest`. Sie sind Klassen im AddOn. Eigene Profile legt man im Backend oder als
   Klasse im Projekt an.
2. Profil öffnen, Werkzeuge zusammenstellen, speichern.
3. Im Modul das Feld verwenden:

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

Unter **Ausprobieren** lässt sich jedes Profil testen. Dort sieht man auch, was gespeichert und was ausgegeben wird.

## Tastenkürzel

Mac mit ⌘ (Cmd), Windows und Linux mit Strg. Ein Kürzel wirkt nur, wenn das Profil das Werkzeug hat.

| Aktion | Mac | Windows / Linux |
| --- | --- | --- |
| Fett | ⌘ B | Strg + B |
| Kursiv | ⌘ I | Strg + I |
| Unterstrichen | ⌘ U | Strg + U |
| Durchgestrichen | ⌘ ⇧ S | Strg + Umschalt + S |
| Code im Text | ⌘ E | Strg + E |
| Markieren (Hervorhebung) | ⌘ ⇧ H | Strg + Umschalt + H |
| Hochgestellt | ⌘ . | Strg + . |
| Tiefgestellt | ⌘ , | Strg + , |
| Link einfügen oder bearbeiten | ⌘ K | Strg + K |
| Absatz | ⌘ ⌥ 0 | Strg + Alt + 0 |
| Überschrift 2, 3, 4 | ⌘ ⌥ 2 bis 4 | Strg + Alt + 2 bis 4 |
| Aufzählung | ⌘ ⇧ 8 | Strg + Umschalt + 8 |
| Nummerierte Liste | ⌘ ⇧ 7 | Strg + Umschalt + 7 |
| Zitat | ⌘ ⇧ B | Strg + Umschalt + B |
| In Listen einrücken / ausrücken | Tab / ⇧ Tab | Tab / Umschalt + Tab |
| In Tabellen: nächste / vorige Zelle | Tab / ⇧ Tab | Tab / Umschalt + Tab |
| In Definitionslisten: Begriff ↔ Erklärung | Tab | Tab |
| Definitionsliste: neue Zeile (Begriff → Erklärung → Begriff), leere letzte Zeile verlässt die Liste | Enter | Enter |
| Zeilenumbruch ohne neuen Absatz | ⇧ Enter | Umschalt + Enter |
| Rückgängig | ⌘ Z | Strg + Z |
| Wiederholen | ⌘ ⇧ Z | Strg + Y |
| In die Werkzeugleiste | ⌥ F10 | Alt + F10 |
| In der Werkzeugleiste bewegen | ← → Pos1 Ende | ← → Pos1 Ende |
| Zurück in den Text, Menü schließen, Vollbild verlassen | Esc | Esc |
| Kontextmenü (Tabelle, Liste, Bild, Link) | ⇧ F10 | Umschalt + F10 oder Kontextmenü-Taste |

Markdown-Kürzel am Zeilenanfang: `## ` Überschrift, `- ` oder `1. ` Liste, `> ` Zitat.

## Bedienung mit der Maus

| Aktion | So geht es |
| --- | --- |
| Link bearbeiten, öffnen, entfernen | Cursor in den Link (Leiste darunter) oder Rechtsklick |
| Tabelle bearbeiten (Zeilen, Spalten, Zellen) | Rechtsklick in eine Zelle |
| Liste ein-/ausrücken, umwandeln, aufheben, Zählweise (1, a, i …), Listenformat, erste Nummer | Rechtsklick in die Liste |
| Überschrift-Ebene wechseln | Rechtsklick in die Überschrift |
| Zitat aufheben, Trennlinie entfernen, Definitionsliste auflösen | Rechtsklick |
| Menü des Browsers (z. B. Rechtschreibung) | Umschalt + Rechtsklick; im normalen Text bleibt es ohnehin |
| Bild bearbeiten, Format, Größe | Rechtsklick aufs Bild |
