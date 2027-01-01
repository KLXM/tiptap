# Changelog

## 1.0.0-beta.26 – 2027-01-01

- Die versteckten Hinweise der Ausgabe („öffnet in neuem Tab“) gibt es jetzt in gut 25 Sprachen, passend zur Sprache der Seite; unbekannte Sprachen bekommen Englisch. Eigene Texte und weitere Sprachen mit `Accessibility::setTexts()` (siehe Doku „Barrierefreiheit“).
- Dateigrößen in Linknamen mit dem Dezimalzeichen der Sprache („1,2 MiB“ bzw. „1.2 MiB“).

## 1.0.0-beta.25 – 2027-01-01

- **Barrierefreie Ausgabe von selbst** (WCAG 2.2, BITV 2.0): `Tiptap::render()` korrigiert, was das Markup schon sagt, ohne sichtbaren Text zu ändern – neue Klasse `Klxm\Tiptap\Accessibility`, auch für andere AddOns:
  - Links in neuem Fenster bekommen einen versteckten Hinweis „(öffnet in neuem Tab)“ und `rel="noopener"`.
  - Links auf Dateien (PDF, Office, ZIP …) nennen Typ und Größe (aus dem Medienpool) versteckt im Linknamen, wenn der Text sie nicht schon enthält.
  - Bild und Text in einem Link: Das Bild bekommt `alt=""`, der Text benennt den Link (Technik H2). Ein Bild als einziger Inhalt eines Links behält seinen Alternativtext; fehlt er, kommt er aus dem Titel des Links oder dem Namen der Zielseite (F89).
  - Ein Alternativtext, der die Bildunterschrift wiederholt, wird leer (keine doppelte Ansage).
  - Kopfzellen von Tabellen bekommen `scope` (erste Zeile Spalte, sonst Zeile).
  - `Accessibility::headings()` bringt Überschriften in eine Reihenfolge ohne Sprünge, auf Wunsch mit genau einer `h1` (nutzt fluid für die ganze Seite).
  - Die Klasse `rex-sr-only` für versteckten Text steht in `tiptap-media.css`, das die Website dann lädt.
- **Hinweise beim Schreiben:** Unter dem Text zeigt eine dezente, zugeklappte Zeile, was einen Blick braucht – Linktexte wie „hier“ oder „mehr“, übersprungene Überschriftenebenen, leere Überschriften, Tabellen ohne Kopfzeile, Bilder ohne Alternativtext (externe Adresse). „Zeigen“ springt zur Stelle. Auch beim Bearbeiten auf der Website (unter der schwebenden Werkzeugleiste). Abschalten je Profil mit `a11yHints: false`.
- **Link-Dialog:** weist auf vage Linktexte hin und sagt, was die Website von selbst ergänzt (Dateityp und -größe, Hinweis auf neues Fenster).

## 1.0.0-beta.24 – 2027-01-01

- **Definitionslisten** (`<dl>`, `<dt>`, `<dd>`): neues Werkzeug „Definitionsliste“ für Begriffe mit Erklärung, z. B. Glossar oder FAQ. Markierte Absätze werden abwechselnd Begriff und Erklärung; ein einzelner Absatz wird der Begriff, danach geht es mit der Erklärung weiter. Enter wechselt zwischen Begriff und Erklärung, Enter in einer leeren letzten Zeile verlässt die Liste, Tab tauscht Begriff und Erklärung. Rechtsklick: tauschen oder die Liste in Absätze auflösen. Nur in HTML-Profilen (Markdown kennt keine Definitionslisten); im Builder unter „Block“ und in der Vorlage „Voll“.
- Einfügen aus Word oder Webseiten: Definitionslisten bleiben erhalten, wenn das Profil das Werkzeug hat (bisher wurden sie immer in Absätze aufgelöst).
- Quelltext-Ansicht bricht Definitionslisten zeilenweise um.

## 1.0.0-beta.23 – 2026-12-23

- An den REDAXO-Core angepasst (#6906, typisierte Extension Points für Start, Ausgabe und Sitzung): Skripte auf der Website und Profile hängen an `ResponseOutputFilter` und `AddonsBooted`. **Verlangt** REDAXO-Core 6.x ab #6906.

## 1.0.0-beta.22 – 2026-12-23

- **Tastenkürzel:** Strg/⌘ + K öffnet die Link-Auswahl (bisher öffnete im Backend die Befehlspalette von quickbar). Alt + F10 springt in die Werkzeugleiste, Esc von dort zurück in den Text.
- Doku: Tabelle aller Tastenkürzel für Mac und Windows (Einstieg → Tastenkürzel, Kurzfassung im README), jedes Kürzel im Browser geprüft.

## 1.0.0-beta.21 – 2026-12-22

- **Gruppen für Formate:** Formate können eine Gruppe haben (`group`, z. B. „Schrift“, „Farbe“). Das Menü zeigt sie als Überschrift, Textformate einer Gruppe ersetzen sich gegenseitig, statt sich zu stapeln. Neuer Editor-Befehl `setInlineStyle(klasse, ersetzt)`.
- **Farbkreise im Menü:** Formate können eine Farbe mitbringen (`swatch`: `#hex`, `rgb()`, `hsl()` oder `var(--name)`). Das Menü zeigt sie als gefüllten Kreis vor dem Eintrag – ohne `style`-Attribut, also CSP-tauglich.
- Menüs werden so breit wie ihr längster Eintrag (bis 320 px), Bezeichnungen brechen nicht mehr unnötig um.
- **CSS für Formate:** `StyleDefinition::stylesheets()` liefert CSS-Dateien, die der Editor im Backend und mit `Tiptap::assets()` lädt – Formate und ihre Vorschau im Menü sehen aus wie auf der Website.
- Doku für Entwickler: Abschnitt „Gruppen und CSS“, mit Beispiel und dem Tipp, Formate auf CSS-Variablen des Designs zeigen zu lassen.
- TipTap 3.35.3 (vorher 3.32.2), CodeMirror, Lezer und Lucide aktualisiert.
- Videos (oEmbed): Angaben und Vorschaubilder von YouTube und Vimeo kommen jetzt über das Basis-AddOn **klxm/proxy** (Quelle `video`) – Positivliste, gemeinsamer Cache, Pause bei Störungen.
- **Verlangt** klxm/proxy.

## 1.0.0-beta.20 – 2026-12-12

- Profile und Demo: Beschriftungen stehen im Core jetzt immer über den Feldern (REDAXO-Core #6871), `data-layout="vertical"` entfällt.

## 1.0.0-beta.19 – 2026-12-11

- Profile: „Abbrechen“ nutzt die Knopf-Variante `quiet` – REDAXO-Core #6853 hat die Variante `link` entfernt.

## 1.0.0-beta.18 – 2026-12-08

- Inline-Modus (Bearbeiten direkt auf der Seite, z. B. in fluid): Markdown-Profile haben jetzt die Taste „Quelltext“ in der schwebenden Werkzeugleiste. Sie wechselt an derselben Stelle zwischen formatierter Ansicht und Markdown-Quelltext, Änderungen im Quelltext werden wie gewohnt gemeldet (`rex-tiptap:change`). HTML-Profile zeigen die Taste auf der Seite weiterhin nicht.

## 1.0.0-beta.17 – 2026-12-08

- Profile: Der Titel beim Anlegen und Bearbeiten wird nicht mehr doppelt escapt (Anpassung an REDAXO-Core #6854), z. B. „&amp;“ statt „&“ im Profilnamen.

## 1.0.0-beta.16 – 2026-12-03

- YouTube und Vimeo aus dem Editor spielen im Player von Video.js, wenn das AddOn `klxm/videojs` installiert ist. Mit consent_kit stehen sie hinter dessen Platzhalter, das Standbild kommt vom eigenen Server. Profile ohne Einwilligung binden weiter das iframe direkt ein. Ohne videojs bleibt der bisherige 2-Klick-Platzhalter.

## 1.0.0-beta.15 – 2026-11-30

- meta_extras ist nicht mehr Pflicht: Ohne meta_extras bekommen Bilder ohne eigenen Alternativtext den Titel des Mediums.

## 1.0.0-beta.14 – 2026-11-29

- Videos im Text mit Untertiteln aus dem Video-Editor tragen `data-video-editor-tracks`: Mit klxm/video_editor ≥ 1.0.0-beta.6 laden sie ihre Untertitel per Skript – iOS 18 spielt Videos mit mehreren `<track>`-Elementen sonst nicht ab.

## 1.0.0-beta.13 – 2026-11-29

- Einstellungen → Datensätze verlinken: Die Adress-Vorlage je Tabelle hat einen Knopf für die Linkmap des Cores; er setzt `redaxo://ID` ein und lässt Parameter wie `?id={id}` stehen. Freie Eingabe bleibt möglich.
- Link- und Bilddialog auf der Website: Ohne eigene Auswahl (`RexTiptap.pick`) nutzt der Editor den FrontendPicker von fluid, wenn die Seite ihn lädt.

## 1.0.0-beta.12 – 2026-11-28

- Behoben: Abschnittstitel mit Sonderzeichen erschienen doppelt maskiert.
- README: Screenshot des YForm-Felds, Hinweis „Kompatibel mit fluid“.

## 1.0.0-beta.11 – 2026-11-28

- Behoben: Ohne YForm brachen Konsole und Website ab („Class Yakamara\\YForm\\Field\\Textarea not found“), weil die YForm-Feldklasse `YForm\\Editor` ohne Prüfung geladen wurde. Jetzt mit Guard wie bei anderen optionalen Klassen.

## 1.0.0-beta.10 – 2026-11-28

- Verlangt `klxm/meta_extras` (bisher `klxm/klxm_meta`, umbenannt; Alternativtexte unverändert).

## 1.0.0-beta.9 – 2026-11-28

- **Umbenannt (Bruch):** `#[AsProfile]` → `#[AsTiptapProfile]`, passend zu `#[AsTiptapStyles]`. Eigene Profile bitte anpassen (Attribut und `use`-Zeile).

## 1.0.0-beta.8 – 2026-11-27

- Mitgelieferte Profile und Formate auf Deutsch und Englisch; `#[AsProfile]` nimmt `Translatable` für Name und Beschreibung.\n- Die Seite kann die Sprache des Editors setzen (`<html data-rex-tiptap-lang>`) – fluid nutzt das für die Sprache der Redakteurin.

## 1.0.0-beta.7 – 2026-11-27

- Attribut umbenannt: `#[AsStyles]` heißt jetzt `#[AsTiptapStyles]` (Klasse `Klxm\Tiptap\AsTiptapStyles`).

## 1.0.0-beta.6 – 2026-11-27

- **Formate anmelden mit `#[AsStyles]`:** AddOns und Projekt geben vorhandenen Profilen eigene Block-, Text-, Listen-
  und Linkformate mit – als Klasse wie `#[AsModule]`, mit Kennung `präfix.name` und Profilauswahl (`tiptap.*`).
  Gilt zur Laufzeit in Editor, Sanitizer und Ausgabe, wird nie gespeichert. Die Profil-Übersicht zeigt, woher weitere
  Formate kommen.
- `Profile::styleClasses($element)`: erlaubte Format-Klassen je Element für eigene Ausgabefilter.

## 1.0.0-beta.5 – 2026-11-27

- Fix Inline-Modus: Die schwebende Link-Leiste blieb nach dem ersten Link sichtbar – `hidden` wirkte nur innerhalb der
  Editor-Box.
- README: Bild des Inline-Modus mit der einzeiligen Leiste.

## 1.0.0-beta.4 – 2026-11-27

- Inline-Modus: Der Text hat keine eigene Typografie des Editors mehr (`rex-tiptap-prose`) – es gilt nur das CSS der
  Website, auch für Link- und Listenformate. Nur Platzhalter und Cursor-Hilfen kommen vom Editor.
- Blockformate mit `element: 'heading'` gelten für jede Überschrift und behalten die Ebene.
- Fix: Textformate (`span`) behielten beim Laden Klassen, die das Profil nicht kennt.

## 1.0.0-beta.3 – 2026-11-27

- Inline-Modus: Die schwebende Werkzeugleiste bricht nicht mehr um. Was nicht in eine Zeile passt, liegt hinter „⋯“
  (Weitere Werkzeuge) – mit Maus und Tastatur, Menüs funktionieren auch dort. Höchstbreite über `--rex-tiptap-float-max`,
  Rundung über `--rex-tiptap-float-radius` (Standard: Radius + 4px).

## 1.0.0-beta.2 – 2026-11-27

- **Inline-Modus** `RexTiptap.inline(element, profil, {value, label, layer})`: Editor direkt auf einem Element der Seite
  (Bearbeiten im Kontext, z. B. fluid), schwebende Werkzeugleiste und Link-Leiste; Änderungen als `rex-tiptap:change`
  am Element, `destroy()` zeigt den Wert wieder im Element. Klasse `RexTiptap.Inline` zum Erweitern.
- Profil-Option `link.schemes`: weitere Link-Schemata (z. B. `media://`), die das Projekt oder ein AddOn selbst
  auflöst – im Editor und im Sanitizer erlaubt.
- Fix: Skripte und Stile von Plugins anderer AddOns fehlten im Backend, wenn das AddOn nach TipTap startet (es setzt
  TipTap voraus) – gesammelt wird jetzt bei `PACKAGES_INCLUDED`.
- Seiten- und Medienauswahl auch auf der Website: `RexTiptap.pick` (z. B. fluid), sonst wie bisher `rex.pick()` im Backend.
- Fix: Im Frontend verschwanden vorhandene Links auf Seiten und Dateien aus dem Text, weil die Link-Arten pauschal
  abgeschaltet wurden. Angemeldete Backend-Benutzer haben auf der Website jetzt dieselben Werkzeuge wie im Backend; ohne
  Anmeldung gelten die Link-Arten des Profils (nur ohne Auswahl).
- Editoren funktionieren im Shadow DOM (Fokus über `getRootNode()`, Klicks über `composedPath()`).
- `RexTiptapEditor`: Aufbau in `buildToolbar()`, `layout()`, `listen()` und `placeBubble()` geteilt – überschreibbar.
- Code-Stil wie der Core: php-cs-fixer mit `Config::redaxo6()`, Kommentare im Code englisch.
- README mit Bildern vom Bearbeiten auf der Website (Inline-Modus, Seitenleiste von fluid) und den neuen Funktionen.

## 1.0.0-beta.1 – 2026-11-18

Erste Fassung für REDAXO 6.

- Videos aus dem Medienpool, YouTube/Vimeo per Adresse (oEmbed, 2-Klick-Platzhalter, Vorschau im Editor) und
  HTML-Embeds (geschützter Block, signiert, Nonce, optional mit Einwilligung); Medienformate für Bilder und Videos,
  Seitenverhältnisse
- Mit video_editor: Poster automatisch (ohne Speichern), Standbild im Video-Dialog aufnehmen, Web-Fassungen als
  `<source>`, Untertitel als `<track>`, Hintergrundvideos in kleiner Fassung
- Alternativtext von Bildern aus dem Medienpool (klxm_meta, je Sprache, dekorativ = alt=""); im Bild-Dialog
  überschreibbar oder als dekorativ markierbar
- Einfügen von außen (Website, Word, Mail) wird bereinigt: keine Klassen, Stile, IDs, data-/on-Attribute, keine
  Bilder, Videos, iframes, Skripte, Formular- und Bedienelemente, keine leeren Listen/Absätze; Links nur http(s),
  mailto, tel, relativ. Kopieren innerhalb von tiptap bleibt unverändert
- Dateien per Ziehen/Einfügen (auch Screenshots) landen im Medienpool und als Bild/Video im Text: Platzhalter mit
  Fortschritt, Prüfung von Recht, Kategorie und Dateityp auf dem Server, Hinweis bei fehlendem Alternativtext;
  Profil-Einstellungen „Hochladen“ und „Medienkategorie für Uploads“. Ohne Upload-Recht wird die Datei nur abgefangen
- Toolbar-Builder sieht aus wie die echte Toolbar; Entfernen und Verschieben erscheinen beim Überfahren

- Profile mit Toolbar-Builder (Gruppen, Drag & Drop, Tastatur), Einstellungen ohne Code, Live-Vorschau
- Speicherformat HTML oder Markdown je Profil
- Import/Export von Profilen als JSON
- Feld `Field\Editor` für Module, Collections und Formulare des Cores; Feld `YForm\Editor` für YForm 6;
  `textarea[data-tiptap]` für alles andere
- Linkmap und Medienpool im Link- und Bild-Dialog, Tabellen, Sonderzeichen, Block- und Textformate,
  Ausrichtung als Klassen, Quelltext, Vollbild, Zeichenzähler und -limit
- Frontend: eigenes Bundle, lädt sich bei Bedarf selbst; Profil `tiptap.guest` für Besucher
- Serverseitige Bereinigung je Profil (`Tiptap::sanitize()`, `Tiptap::render()`), interne Links per OUTPUT_FILTER
- Kontextmenü (Rechtsklick, Kontextmenü-Taste, Umschalt + F10) – für Tabellen eingebaut, für eigene Werkzeuge über `context()`
- Quelltext-Ansicht mit Auszeichnung (CodeMirror 6, nachgeladen): Markdown formatiert, HTML hervorgehoben
- Bilder: Mediamanager-Typ und Bildformat (Klasse) je Profil, Kontextmenü am Bild, Adresse bei der Ausgabe
  aus `data-rex-media` (korrekt im Frontend)
- Links auf YForm-Datensätze (`yform://tabelle/id`), Adresse über Extension Point `RecordUrl` oder Vorlage
  (Einstellungen)
- Schreibbereich weiß, Vollbild als Blatt, Sonderzeichen im festen Raster, Tabellen ohne style-Attribute
- Link-Leiste (Bubble) mit lesbarem Ziel (Seite, Datensatz, Datei …), Bearbeiten, Öffnen, Entfernen
- Kontextmenüs für Links, Listen, Überschriften, Zitate, Codeblöcke und Trennlinien; Vorschau im Builder wie
  der echte Editor (Datensätze, Mediamanager)
- Listen: Zählweise je Ebene (1, a, A, i, I über `type`), Startnummer, Listenformate (Klassen) mit Vorlagen
- Linkformate (z. B. „Als Button“) in Link-Dialog, Link-Leiste und Kontextmenü
- Profile als PHP-Klassen (`#[AsProfile]`, `ProfileDefinition`), Namen mit Kennung (`tiptap.news`); die mitgelieferten Profile sind selbst Klassen (`tiptap.default`, `tiptap.simple`,
  `tiptap.markdown`, `tiptap.guest`; im Backend anpass- und zurücksetzbar). Vorrang: Klasse aus Projekt/AddOn vor
  Datenbank vor mitgeliefert: per ClassDiscovery gefunden, Vorrang vor der
  Datenbank, im Backend schreibgeschützt; „Als PHP-Klasse“ erzeugt den Code (nur Abweichungen von den
  Voreinstellungen)
- Erweiterungs-API für andere AddOns (`Tiptap::register()`, `RexTiptap.register()`), Ereignisse
