# Testfälle

Getestet am 17. und 18.12.2026 auf https://m290.linus-diezig.bbzwinf.ch (Test 14 lokal mit XAMPP)

| Nr. | Testfall | Erwartet | Ergebnis |
|---|---|---|---|
| 1 | Platte mit einer Künstler-ID einfügen, die es nicht gibt (phpMyAdmin) | Fehler #1452 (Fremdschlüssel) | bestanden |
| 2 | Suche «nirvana» | 3 Alben | bestanden |
| 3 | Suche mit Apostroph («Sgt. Pepper's») | kein SQL-Fehler | bestanden |
| 4 | Exemplare von «Thriller» anzeigen | 4 Exemplare mit eigener Nummer | bestanden |
| 5 | Platte mit Genre und Cover erfassen, bearbeiten, löschen | Änderungen sichtbar, Platte gelöscht | bestanden |
| 6 | PDF als Cover hochladen | «Nur JPG- und PNG-Bilder sind erlaubt» | bestanden |
| 7 | Platte mit Exemplaren löschen | «Löschen nicht möglich» | bestanden |
| 8 | Kunde mit bestehender E-Mail anlegen | «Diese E-Mail-Adresse gibt es schon» | bestanden |
| 9 | Firmen-Set: 2 Exemplare reservieren, ausleihen, zurücknehmen, abholen, stornieren | Status von Reservierung und Exemplar stimmt | bestanden |
| 10 | config.php und database/ im Browser öffnen, HTML mit W3C-Validator prüfen | config.php zeigt eine leere Seite, database/ gibt 403, keine HTML-Fehler | bestanden |
| 11 | Ungültige Eingaben: ID 999, Preis «abc» und «-5», Jahr 1800, Bild mit 3 MB, E-Mail «keine-mail», Nachname nur Leerzeichen, Standort 999 | Meldung statt Fehlerseite, nichts gespeichert | bestanden |
| 12 | Verkaufs-Exemplar ohne Preis direkt in phpMyAdmin einfügen | Fehler #4025 (preis_regel) | bestanden |
| 13 | Reservieren mit einem Kunden, den es nicht gibt (Formular verändert) | Meldung «Das hat nicht geklappt», Exemplar bleibt «verfuegbar» (rollBack) | bestanden |
| 14 | data.sql in eine leere Datenbank in XAMPP importieren, danach queries.sql ausführen | Import ohne Fehler: 54 Platten, 120 Exemplare, 11 Reservierungen, 7 Kunden, 82 Zuordnungen, CHECK preis_regel vorhanden. queries.sql läuft bis zum erwarteten Fehler #1451, Status stimmen danach | bestanden |
