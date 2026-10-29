# SQL-Schallplatten

Schulprojekt M290: Vinyl-Store mit Bibliothek und zwei Standorten. Die Website dient als Schallplattenkatalog und ermöglicht Online-Reservierungen zur Abholung vor Ort.

## Projektstruktur

- `docs/` – Konzept, Anforderungen und ER-Modell
- `database/` – SQL-Schema, Beispieldaten und Abfragen
- `web/` – PHP-Web-GUI mit HTML, CSS und JavaScript
- `tests/` – Testfälle und Prüfschritte
- `assets/` – gemeinsame Projektgrafiken und Logo

## Geplante Datenbankbereiche

Künstler, Schallplatten, Genres, Standorte, Exemplare, Kunden, Reservierungen und Ausleihen. Die Genre-Zuordnung wird über `Schallplatte_Genre` umgesetzt.

## Lokal starten

1. MySQL-Datenbank in DataGrip oder einer lokalen MySQL-Umgebung erstellen.
2. `database/schema.sql` ausführen.
3. Beispieldaten aus `database/data.sql` importieren.
4. Datenbankverbindung in `web/includes/db.php` konfigurieren.
5. PHP-Webserver auf `web/` starten.

> Keine echten Passwörter oder Zugangsdaten in Git committen. Verwendet lokale Konfigurationen und Beispielwerte.
