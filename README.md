# SQL-Schallplatten (SPINNIN')

Schulprojekt M290: Vinyl-Store mit Bibliothek und zwei Standorten. Die Webseite dient als Schallplattenkatalog und zur Verwaltung von Exemplaren, Kunden und Reservierungen.

Live: https://m290.linus-diezig.bbzwinf.ch

## Projektstruktur
- `index.php`, `platte.php`, `platte_form.php`, `kunden.php`, `reservierungen.php`, `auswertung.php` – Seiten der Web-GUI (PHP, HTML, CSS, JavaScript)
- `db.php` – Datenbankverbindung (liest `config.php`)
- `inc/` – Hilfsfunktionen (inkl. Bild-Upload), Kopf und Fuss jeder Seite
- `uploads/` – hochgeladene Cover-Bilder (nur auf dem Server, nicht im Repository)
- `config.example.php` – Vorlage für die Zugangsdaten
- `database/` – SQL-Schema, Beispieldaten und Abfragen
- `docs/` – Konzept, Anforderungen und ER-Modell
- `tests/` – Testfälle
- `assets/` – Projektgrafiken und Logo

## Arbeitsweise
1. GitHub Desktop: **Fetch origin** / **Pull origin**
2. Dateien lokal ändern (XAMPP zeigt Seiten ohne Datenbank unter http://m290.localhost/)
3. GitHub Desktop: **Commit to main**, dann **Push origin**
4. Plesk → Git: **Pull Updates**
5. Live auf dem Server testen

`config.php` gibt es nur auf dem Server und steht in `.gitignore`. Keine Passwörter committen.

## Hinweis zur Versionsgeschichte
Wir haben GitHub erst ab dem 10.12.2026 eingesetzt. Die Commits bis 10.12.2026 wurden auf Wunsch der Lehrperson nachtraeglich rekonstruiert und auf die Tage gelegt, an denen die jeweiligen Arbeitsschritte erledigt wurden.
