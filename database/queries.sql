-- SPINNIN' – SQL-Abfragen aus unserer Website (Projektarbeit M290)
-- In PHP stehen statt fixer Werte Fragezeichen (Prepared Statements).
-- Hier sind Beispielwerte eingesetzt, damit man alles in phpMyAdmin ausprobieren kann.
-- Achtung: INSERT, UPDATE und DELETE verändern die Daten.
-- Darum am besten in einer Test-Datenbank ausprobieren (data.sql dort importieren).


-- ===== SELECT mit JOIN =====

-- index.php: alle Platten mit Künstler, mit Suche
SELECT s.schallplatte_id, s.titel, s.erscheinungsjahr, s.bild_url, k.name AS kuenstler
FROM schallplatte s
JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
WHERE s.titel LIKE '%nirvana%' OR k.name LIKE '%nirvana%'
ORDER BY k.name, s.erscheinungsjahr;

-- platte.php: eine Platte mit Künstler
SELECT s.*, k.name AS kuenstler, k.herkunftsland
FROM schallplatte s
JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
WHERE s.schallplatte_id = 36;

-- platte.php: Genres der Platte (über die Zwischentabelle)
SELECT g.bezeichnung
FROM schallplatte_genre sg
JOIN genre g ON sg.genre_id = g.genre_id
WHERE sg.schallplatte_id = 36;

-- platte.php: Exemplare der Platte mit Standort
SELECT e.*, st.name AS standort
FROM exemplar e
JOIN standort st ON e.standort_id = st.standort_id
WHERE e.schallplatte_id = 36;

-- kunden.php: Kunden mit Anzahl Reservierungen (LEFT JOIN zeigt auch Kunden ohne Reservierung)
SELECT k.kunde_id, k.vorname, k.nachname, k.email, k.telefon,
       COUNT(r.reservierung_id) AS anzahl
FROM kunde k
LEFT JOIN reservierung r ON k.kunde_id = r.kunde_id
GROUP BY k.kunde_id, k.vorname, k.nachname, k.email, k.telefon
ORDER BY k.nachname;

-- stammdaten.php: Künstler, Genres und Standorte mit Anzahl (LEFT JOIN + GROUP BY)
SELECT k.name, k.herkunftsland, COUNT(s.schallplatte_id) AS anzahl
FROM kuenstler k
LEFT JOIN schallplatte s ON k.kuenstler_id = s.kuenstler_id
GROUP BY k.kuenstler_id, k.name, k.herkunftsland
ORDER BY k.name;

SELECT g.bezeichnung, COUNT(sg.schallplatte_id) AS anzahl
FROM genre g
LEFT JOIN schallplatte_genre sg ON g.genre_id = sg.genre_id
GROUP BY g.genre_id, g.bezeichnung
ORDER BY g.bezeichnung;

SELECT st.name, st.adresse, st.plz, st.ort, COUNT(e.exemplar_id) AS anzahl
FROM standort st
LEFT JOIN exemplar e ON st.standort_id = e.standort_id
GROUP BY st.standort_id, st.name, st.adresse, st.plz, st.ort;

-- reservierungen.php: alle Reservierungen mit Kunde und Platte
SELECT r.*, k.vorname, k.nachname, s.titel, e.verwendungsart
FROM reservierung r
JOIN kunde k ON r.kunde_id = k.kunde_id
JOIN exemplar e ON r.exemplar_id = e.exemplar_id
JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
ORDER BY r.reservierung_id DESC;

-- reservierungen.php: freie Exemplare für das Formular
SELECT e.exemplar_id, e.verwendungsart, s.titel
FROM exemplar e
JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
WHERE e.status = 'verfuegbar'
ORDER BY s.titel;


-- ===== INSERT =====

-- platte_form.php: neue Platte (Künstler 11 = Nirvana) und ihr Genre
INSERT INTO schallplatte (titel, erscheinungsjahr, beschreibung, bild_url, kuenstler_id)
VALUES ('MTV Unplugged in New York', 1994, 'Live-Album', NULL, 11);
INSERT INTO schallplatte_genre (schallplatte_id, genre_id) VALUES (LAST_INSERT_ID(), 1);

-- platte.php: neues Exemplar
INSERT INTO exemplar (verwendungsart, zustand, verkaufspreis, schallplatte_id, standort_id)
VALUES ('verkauf', 'neu', 34.90, 36, 1);

-- kunden.php: neuer Kunde (Firma: Vorname bleibt leer)
INSERT INTO kunde (vorname, nachname, email, telefon)
VALUES (NULL, 'Beispiel AG', 'info@beispiel.example.ch', NULL);

-- Genre-Zuordnung mit INSERT ... SELECT (Doku 4.3): allen Nirvana-Alben (Künstler 11) das Genre Grunge (5) geben.
-- Wurde einmal ausgeführt. Nochmals ausführen gibt Fehler #1062 (doppelter Primärschlüssel).
-- INSERT INTO schallplatte_genre (schallplatte_id, genre_id)
-- SELECT schallplatte_id, 5 FROM schallplatte WHERE kuenstler_id = 11;

-- reservierungen.php: Verleih-Exemplar 102 für Kunde 1 reservieren (3 Tage Abholfrist).
-- Transaktion: Exemplar und Reservierung werden zusammen geändert, entweder beide oder keins.
-- In PHP läuft das INSERT nur, wenn das UPDATE eine Zeile geändert hat (rowCount).
START TRANSACTION;
UPDATE exemplar SET status = 'reserviert' WHERE exemplar_id = 102 AND status = 'verfuegbar';
INSERT INTO reservierung (abholfrist, kunde_id, exemplar_id)
VALUES (DATE_ADD(CURDATE(), INTERVAL 3 DAY), 1, 102);
COMMIT;
SET @res = LAST_INSERT_ID();  -- Nummer der neuen Reservierung merken (nur für die Beispiele hier)


-- ===== UPDATE =====

-- platte_form.php: Platte bearbeiten
UPDATE schallplatte
SET titel = 'Nevermind', erscheinungsjahr = 1991, beschreibung = 'Grunge-Klassiker', bild_url = NULL, kuenstler_id = 11
WHERE schallplatte_id = 36;

-- kunden.php: Kunde bearbeiten
UPDATE kunde SET vorname = 'Lena', nachname = 'Meier', email = 'lena.meier@example.ch', telefon = NULL
WHERE kunde_id = 1;

-- reservierungen.php: die neue Reservierung ausleihen (14 Tage).
-- Die Exemplar-Nummer kommt über die Unterabfrage aus der Reservierung.
-- In PHP läuft das zweite UPDATE nur, wenn das erste eine Zeile geändert hat (rowCount).
START TRANSACTION;
UPDATE reservierung
SET status = 'ausgeliehen', ausgeliehen_am = CURDATE(), faellig_am = DATE_ADD(CURDATE(), INTERVAL 14 DAY)
WHERE reservierung_id = @res AND status = 'reserviert';
UPDATE exemplar SET status = 'ausgeliehen'
WHERE exemplar_id = (SELECT exemplar_id FROM reservierung WHERE reservierung_id = @res);
COMMIT;

-- reservierungen.php: zurückgeben
START TRANSACTION;
UPDATE reservierung SET status = 'zurueckgegeben', zurueckgegeben_am = CURDATE()
WHERE reservierung_id = @res AND status = 'ausgeliehen';
UPDATE exemplar SET status = 'verfuegbar'
WHERE exemplar_id = (SELECT exemplar_id FROM reservierung WHERE reservierung_id = @res);
COMMIT;

-- Cover den Platten zuordnen: siehe covers.sql


-- ===== DELETE =====

-- platte.php: Exemplar löschen
DELETE FROM exemplar WHERE exemplar_id = 130;

-- platte.php: Platte löschen (geht nicht, solange sie Exemplare hat: Fehler #1451)
DELETE FROM schallplatte WHERE schallplatte_id = 36;

-- kunden.php: Kunde löschen (geht nicht, wenn er Reservierungen hat)
DELETE FROM kunde WHERE kunde_id = 7;


-- ===== Datenbank-Regeln (in phpMyAdmin ausgeführt) =====

-- Abholfrist der ersten Testdaten auf 3 Tage vereinheitlicht
UPDATE reservierung
SET abholfrist = DATE_ADD(DATE(reserviert_am), INTERVAL 3 DAY)
WHERE reservierung_id BETWEEN 1 AND 8;

-- Prüfregel: Verkauf braucht einen Preis über 0, Verleih hat keinen Preis.
-- Wichtig: "IS NOT NULL" braucht es, weil ein Vergleich mit NULL weder wahr noch falsch ist
-- und CHECK die Zeile sonst durchlässt.
ALTER TABLE exemplar ADD CONSTRAINT preis_regel CHECK (
  (verwendungsart = 'verkauf' AND verkaufspreis IS NOT NULL AND verkaufspreis > 0)
  OR (verwendungsart = 'verleih' AND verkaufspreis IS NULL)
);
