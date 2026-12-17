-- =====================================================================
-- SPINNIN' – verwendete SQL-Abfragen (Projektarbeit M290)
-- Datenbank: Runnin_M290_1 (MariaDB)
-- In PHP stehen statt fixer Werte Platzhalter (?) – Prepared Statements.
-- Hier sind Beispielwerte eingesetzt, damit man jede Abfrage direkt in
-- phpMyAdmin ausprobieren kann. Achtung: Die Befehle in 3) bis 5)
-- verändern Daten – nur zum Testen ausführen.
-- =====================================================================


-- ---------------------------------------------------------------------
-- 1) SELECT mit JOIN (Anzeige der Tabellen)
-- ---------------------------------------------------------------------

-- index.php: Katalog mit Künstler, Genre-Filter und Suche
SELECT s.schallplatte_id, s.titel, s.erscheinungsjahr, s.bild_url, k.name AS kuenstler
FROM schallplatte s
JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
JOIN schallplatte_genre sg ON s.schallplatte_id = sg.schallplatte_id
WHERE sg.genre_id = 5 AND (s.titel LIKE '%nirvana%' OR k.name LIKE '%nirvana%')
ORDER BY k.name, s.erscheinungsjahr;

-- index.php: Anzahl verfügbare Exemplare pro Platte
SELECT schallplatte_id, COUNT(*) AS verfuegbar
FROM exemplar
WHERE status = 'verfuegbar'
GROUP BY schallplatte_id;

-- platte.php: Details einer Platte mit Künstler
SELECT s.*, k.name AS kuenstler, k.herkunftsland
FROM schallplatte s
JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
WHERE s.schallplatte_id = 36;

-- platte.php: Genres einer Platte (über die Zwischentabelle)
SELECT g.bezeichnung
FROM schallplatte_genre sg
JOIN genre g ON sg.genre_id = g.genre_id
WHERE sg.schallplatte_id = 36
ORDER BY g.bezeichnung;

-- platte.php: Exemplare einer Platte mit Standort
SELECT e.*, st.name AS standort
FROM exemplar e
JOIN standort st ON e.standort_id = st.standort_id
WHERE e.schallplatte_id = 36
ORDER BY e.standort_id, e.verwendungsart, e.exemplar_id;

-- kunden.php: Kunden mit Anzahl Reservierungen
SELECT k.kunde_id, k.vorname, k.nachname, k.email, k.telefon,
       COUNT(r.reservierung_id) AS reservierungen
FROM kunde k
LEFT JOIN reservierung r ON k.kunde_id = r.kunde_id
GROUP BY k.kunde_id, k.vorname, k.nachname, k.email, k.telefon
ORDER BY k.nachname, k.vorname;

-- reservierungen.php: offene Reservierungen und Ausleihen (JOIN über 5 Tabellen)
SELECT r.*, k.vorname, k.nachname, s.titel, ku.name AS kuenstler,
       e.verwendungsart, st.name AS standort
FROM reservierung r
JOIN kunde k        ON r.kunde_id = k.kunde_id
JOIN exemplar e     ON r.exemplar_id = e.exemplar_id
JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
JOIN kuenstler ku   ON s.kuenstler_id = ku.kuenstler_id
JOIN standort st    ON e.standort_id = st.standort_id
WHERE r.status IN ('reserviert', 'ausgeliehen')
ORDER BY r.reserviert_am DESC;

-- reservierungen.php: freie Exemplare für eine neue Reservierung
SELECT e.exemplar_id, e.verwendungsart, s.titel, ku.name AS kuenstler, st.name AS standort
FROM exemplar e
JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
JOIN kuenstler ku   ON s.kuenstler_id = ku.kuenstler_id
JOIN standort st    ON e.standort_id = st.standort_id
WHERE e.status = 'verfuegbar'
ORDER BY ku.name, s.titel, e.exemplar_id;


-- ---------------------------------------------------------------------
-- 2) Auswertungen (auswertung.php)
-- ---------------------------------------------------------------------

-- Platten pro Genre
SELECT g.bezeichnung AS genre, COUNT(sg.schallplatte_id) AS platten
FROM genre g
LEFT JOIN schallplatte_genre sg ON g.genre_id = sg.genre_id
GROUP BY g.genre_id, g.bezeichnung
ORDER BY platten DESC;

-- Exemplare pro Standort und Status
SELECT st.name AS standort, e.status, COUNT(*) AS anzahl
FROM exemplar e
JOIN standort st ON e.standort_id = st.standort_id
GROUP BY st.name, e.status
ORDER BY st.name, e.status;

-- Top 5 Künstler nach Anzahl Exemplare
SELECT k.name AS kuenstler, COUNT(e.exemplar_id) AS exemplare
FROM kuenstler k
JOIN schallplatte s ON k.kuenstler_id = s.kuenstler_id
JOIN exemplar e     ON s.schallplatte_id = e.schallplatte_id
GROUP BY k.kuenstler_id, k.name
ORDER BY exemplare DESC
LIMIT 5;

-- Kunden ohne Reservierung
SELECT k.vorname, k.nachname, k.email
FROM kunde k
LEFT JOIN reservierung r ON k.kunde_id = r.kunde_id
WHERE r.reservierung_id IS NULL;

-- Aktuelle Ausleihen: Wer hat welche Platte bis wann?
SELECT k.nachname AS kunde, s.titel, r.faellig_am
FROM reservierung r
JOIN kunde k        ON r.kunde_id = k.kunde_id
JOIN exemplar e     ON r.exemplar_id = e.exemplar_id
JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
WHERE r.status = 'ausgeliehen'
ORDER BY r.faellig_am;


-- ---------------------------------------------------------------------
-- 3) INSERT
-- ---------------------------------------------------------------------

-- platte_form.php: neue Platte (Künstler 11 = Nirvana)
INSERT INTO schallplatte (titel, erscheinungsjahr, beschreibung, bild_url, kuenstler_id)
VALUES ('MTV Unplugged in New York', 1994, 'Live-Album', NULL, 11);

-- platte_form.php: Genres der Platte zuordnen
INSERT INTO schallplatte_genre (schallplatte_id, genre_id)
VALUES (LAST_INSERT_ID(), 1);

-- platte.php: neues Exemplar
INSERT INTO exemplar (verwendungsart, zustand, verkaufspreis, schallplatte_id, standort_id)
VALUES ('verkauf', 'neu', 34.90, 36, 1);

-- kunden.php: neuer Kunde (Firma ohne Vorname)
INSERT INTO kunde (vorname, nachname, email, telefon)
VALUES (NULL, 'Beispiel AG', 'info@beispiel.example.ch', NULL);

-- reservierungen.php: Reservierung mit Abholfrist von 3 Tagen
INSERT INTO reservierung (abholfrist, kunde_id, exemplar_id)
VALUES (DATE_ADD(CURDATE(), INTERVAL 3 DAY), 1, 130);

-- Datenerfassung: allen Nirvana-Alben das Genre Grunge zuordnen (INSERT ... SELECT)
-- (beim Erfassen verwendet, ist bereits ausgeführt)
-- INSERT INTO schallplatte_genre (schallplatte_id, genre_id)
-- SELECT schallplatte_id, 5 FROM schallplatte WHERE kuenstler_id = 11;


-- ---------------------------------------------------------------------
-- 4) UPDATE
-- ---------------------------------------------------------------------

-- platte.php: Preis eines Verkaufs-Exemplars ändern
UPDATE exemplar SET verkaufspreis = 32.90
WHERE exemplar_id = 130 AND verwendungsart = 'verkauf';

-- platte.php: Exemplar verkaufen (nur wenn es verfügbar ist)
UPDATE exemplar SET status = 'verkauft'
WHERE exemplar_id = 130 AND status = 'verfuegbar' AND verwendungsart = 'verkauf';

-- reservierungen.php: Exemplar reservieren (nur wenn verfügbar)
UPDATE exemplar SET status = 'reserviert'
WHERE exemplar_id = 130 AND status = 'verfuegbar';

-- reservierungen.php: Ausleihe starten, 14 Tage Leihfrist
UPDATE reservierung
SET status = 'ausgeliehen', ausgeliehen_am = CURDATE(),
    faellig_am = DATE_ADD(CURDATE(), INTERVAL 14 DAY)
WHERE reservierung_id = 1 AND status = 'reserviert';
UPDATE exemplar SET status = 'ausgeliehen' WHERE exemplar_id = 35;

-- reservierungen.php: Rückgabe
UPDATE reservierung SET status = 'zurueckgegeben', zurueckgegeben_am = CURDATE()
WHERE reservierung_id = 2 AND status = 'ausgeliehen';
UPDATE exemplar SET status = 'verfuegbar' WHERE exemplar_id = 102;

-- reservierungen.php: Reservierung stornieren
UPDATE reservierung SET status = 'storniert'
WHERE reservierung_id = 1 AND status = 'reserviert';

-- kunden.php: Kunde bearbeiten
UPDATE kunde SET vorname = 'Lena', nachname = 'Meier', email = 'lena.meier@example.ch', telefon = '+41 79 123 45 67'
WHERE kunde_id = 1;

-- Cover zuordnen: siehe database/covers.sql


-- ---------------------------------------------------------------------
-- 5) DELETE
-- ---------------------------------------------------------------------

-- platte.php: Exemplar löschen (scheitert, wenn Reservierungen darauf zeigen)
DELETE FROM exemplar WHERE exemplar_id = 130;

-- platte.php: Platte löschen (Genre-Zuordnungen per ON DELETE CASCADE,
-- scheitert, solange noch Exemplare existieren -> Fehler #1451)
DELETE FROM schallplatte WHERE schallplatte_id = 36;

-- kunden.php: Kunde löschen (scheitert, wenn er Reservierungen hat)
DELETE FROM kunde WHERE kunde_id = 7;
