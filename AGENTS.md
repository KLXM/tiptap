# AGENTS.md – Regeln für Beiträge (Menschen und KI)

**klxm/tiptap** ist der Text-Editor (WYSIWYG und Markdown, auf Basis von TipTap) für REDAXO 6: Profile mit
Werkzeug-Builder, Formular-Feld, YForm-Feld und Einsatz auf der Website. Composer: `klxm/tiptap`, verlangt
`redaxo/core` ^6 und `klxm/meta_extras`; `klxm/video_editor` optional. Läuft ohne fluid; fluid plus bindet es ein.

## Aufbau

- `src/` (Namespace `Klxm\Tiptap\`): `TiptapAddon` (Install, Rechte, Extension Points), `Tiptap` (Fassade für Website
  und andere AddOns, `Tiptap::register(Plugin)`), `Profiles`/`Profile`, `Sanitizer`, `Output`, `Field/Editor`
  (`#[Editor]`), `YForm/Editor` (nur mit YForm), `Media/*` (Upload, oEmbed, API-Funktionen), `Profile/*` (mitgelieferte Profile).
- Attribute: `#[AsTiptapProfile]` (Profil als Klasse, Basis `ProfileDefinition`), `#[AsTiptapStyles]` (Formate für
  vorhandene Profile, Basis `StyleDefinition`). Gefunden über die `ClassDiscovery` des Cores.
- **Vorrang gleichnamiger Profile:** Code (Projekt/AddOn) > Datenbank (Backend) > mitgeliefert (`src/Profile`).
- `resources/js/` Quellen → `assets/` (gebaut mit `npm run build`, esbuild; gebaute Dateien mit committen).
- `pages/` Backend, `lang/` Texte, `docs/` Doku (deutsch), `examples/` Beispiel-Module und -Profile, `tests/`.

## Regeln

- Anmeldung nur über Attribut-Klassen wie im Core (`#[AsModule]`); eigene Attribute tragen den AddOn-Namen.
- Profilnamen aus Code mit Kennung `tiptap.` (`tiptap.news`), Formate mit Präfix des AddOns (`consent_kit.links`).
- Texte nur über `lang/de_de.lang` und `lang/en_gb.lang` (beide pflegen). Editor in der Sprache des Profils der
  Redaktion, Website-Texte in der Sprache der Seite, Konsole englisch.
- Code-Kommentare und Commit-Texte englisch (`fix: …`, `feat: …`, `docs: …`); `CHANGELOG.md`, README.de.md und
  `docs/` deutsch.
- YForm ist optional: Klassen, die YForm brauchen, mit `class_exists`-Guard (siehe `src/YForm/Editor.php`).
- Backend nur mit Komponenten und Styles des Cores; alle KLXM-AddOns einheitlich aufgebaut.
- Redaktion arbeitet auf der Website (fluid), nicht im Backend. Für Nutzer heißt es „Elemente“.
- CSP: keine Inline-Skripte, keine `style`-Attribute im Frontend-HTML. Ausgabe nur über Sanitizer/`Output`.
- Testdateien des Cores (`tests/`, `.tools/fixtures` von redaxo/core) nie ändern.
- Paketnamen nie umbenennen, veröffentlichte Tags nie verschieben; neue Version `1.0.0-beta.N`, Release auf
  GitHub mit Text aus `CHANGELOG.md`.
- README: Hinweis „Kompatibel mit fluid“ und Screenshots (`docs/images/`); GitHub-Beschreibung beginnt mit
  „REDAXO 6 AddOn :: “.
- Keine Geheimnisse oder Kundendaten in Code, Tests, Beispielen und Commits.

## Prüfen vor dem Commit

- `php -l` auf geänderte PHP-Dateien; Stil: `vendor/bin/php-cs-fixer fix` (`.php-cs-fixer.dist.php`).
- JS geändert: `npm run build`, `assets/` mit committen.
- Tests: `REDAXO_BOOTSTRAP=/pfad/.tools/bootstrap.php vendor/bin/phpunit -c phpunit.dist.xml` (ohne Bootstrap
  werden sie übersprungen).
- Eintrag in `CHANGELOG.md`, Doku in `docs/` nachziehen.
