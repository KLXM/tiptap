@AGENTS.md

# klxm/tiptap – Orientierung für Claude Code

- Einstieg: `src/TiptapAddon.php` (Boot, Extension Points), `src/Tiptap.php` (öffentliche API), `src/Profiles.php`
  (Profile laden, Vorrang Code > DB > mitgeliefert).
- Doku: `docs/03_profiles.md` (Optionen eines Profils), `docs/04_code.md` (Profile als Klassen),
  `docs/05_developer.md` (Plugins, `#[AsTiptapStyles]`, JS-API), `docs/06_security.md` (Sanitizer).
- Beispiele zum Abschauen: `examples/NewsProfile.php`, `examples/TiptapBeispielModule.php`, `src/Profile/*`.
- Editor-JS: `resources/js/main.js` (Einstieg), `editor.js`, `inline.js`, `builder.js`; bauen mit `npm run build`
  oder `npm run watch`.
- Lokale Testinstallation: ein REDAXO 6 (Entwicklungs-Repo des Cores), das AddOn per Composer-Pfad-Repository
  einbinden; neue Attribut-Klassen erst nach `bin/console cache:clear` sichtbar.
- Skill: `tiptap-profil` – eigenes Editor-Profil als Klasse anlegen.
