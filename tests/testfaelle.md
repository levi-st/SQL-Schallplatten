# Testfälle

Getestet auf der Live-Website https://m290.linus-diezig.bbzwinf.ch (Stand 17.12.2026).

| Nr. | Testfall | Erwartetes Resultat | Ergebnis |
|---|---|---|---|
| 1 | Schallplatte mit nicht existierender `kuenstler_id` einfügen (phpMyAdmin) | Fehler #1452 (Fremdschlüssel) | bestanden |
| 2 | Katalog: Genre Hip-Hop / Suche «nirvana» | 8 bzw. 3 Alben | bestanden |
| 3 | Suche mit Apostroph (') | kein SQL-Fehler (Prepared Statement) | bestanden |
| 4 | Exemplare von «Thriller» anzeigen | 4 Exemplare mit eigener ID | bestanden |
| 5 | Firmen-Set (4 Platten) reservieren und ausleihen | 4 Reservierungen, Exemplare «ausgeliehen» | bestanden |
| 6 | `config.php` und `database/` im Browser aufrufen | keine Zugangsdaten sichtbar, 403 | bestanden |
| 7 | Platte mit Exemplaren löschen (Nevermind) | Meldung «Löschen nicht möglich» | bestanden |
| 8 | Kunde mit bestehender E-Mail anlegen | Meldung «Diese E-Mail-Adresse gibt es schon» | bestanden |
| 9 | Cover hochladen: PDF / JPG | PDF abgelehnt, JPG gespeichert und angezeigt | bestanden |
| 10 | Reservierung «Abgeholt» bzw. Ausleihe «Zurücknehmen» | Exemplar «verkauft» bzw. «verfügbar» | bestanden |
| 11 | HTML aller Seiten mit dem W3C-Validator prüfen | keine Fehler und Warnungen | bestanden |
