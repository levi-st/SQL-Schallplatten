# Testfälle

Getestet am 17.12.2026 auf https://m290.linus-diezig.bbzwinf.ch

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
| 10 | config.php und database/ im Browser öffnen, HTML mit W3C-Validator prüfen | keine Zugangsdaten (403), keine HTML-Fehler | bestanden |
