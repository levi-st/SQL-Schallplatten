<?php
// Wird von jeder Seite als Erstes eingebunden.
session_start();                         // für Meldungen wie "Gespeichert."
require_once __DIR__ . '/../db.php';     // stellt $pdo bereit

// Ordner und Regeln für den Bild-Upload
define('UPLOAD_ORDNER', __DIR__ . '/../uploads/');
define('MAX_BILD_GROESSE', 2 * 1024 * 1024);   // 2 MB

// Erlaubte Werte, gleich wie die ENUM-Spalten in der Datenbank
$VERWENDUNGSARTEN = ['verkauf', 'verleih'];
$ZUSTAENDE        = ['neu', 'sehr gut', 'gut', 'gebraucht'];

/** Text sicher ins HTML schreiben (Schutz vor eingeschleustem HTML/JavaScript) */
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/** Datenbankwerte lesbar machen, z. B. 'verfuegbar' -> 'verfügbar' */
function anzeige($wert)
{
    $texte = [
        'verfuegbar'     => 'verfügbar',
        'zurueckgegeben' => 'zurückgegeben',
        'verkauf'        => 'Verkauf',
        'verleih'        => 'Verleih',
    ];
    return e($texte[$wert] ?? $wert);
}

/** Preis formatieren: 34.9 -> CHF 34.90 */
function chf($betrag)
{
    if ($betrag === null) {
        return '–';
    }
    return 'CHF ' . number_format((float)$betrag, 2, '.', "'");
}

/** Datum formatieren: 2026-12-10 -> 10.12.2026 */
function datum($d)
{
    if (!$d) {
        return '–';
    }
    return date('d.m.Y', strtotime($d));
}

/** Kundenname: Firmen haben keinen Vornamen */
function kundenname($kunde)
{
    return trim($kunde['vorname'] . ' ' . $kunde['nachname']);
}

/** Meldung für die nächste Seite merken */
function meldung($text, $typ = 'ok')
{
    $_SESSION['meldung'] = ['text' => $text, 'typ' => $typ];
}

/** Zu einer anderen Seite weiterleiten und das Skript beenden */
function weiterleiten($url)
{
    header('Location: ' . $url);
    exit;
}

/** Pfad für das <img>-Tag */
function bild_pfad($dateiname)
{
    return 'uploads/' . $dateiname;
}

/**
 * Bild-Upload nach der Methode unseres Lehrers, angepasst für Schallplatten-Cover.
 * Gibt zurück: [dateiname, fehlermeldung]
 *   - kein Bild gewählt: [null, null]
 *   - erfolgreich:       ['a3f9...e1.jpg', null]
 *   - Fehler:            [null, 'Text des Fehlers']
 */
function bild_hochladen()
{
    // 1) Wurde überhaupt eine Datei gewählt?
    if (!isset($_FILES['bild']) || $_FILES['bild']['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    // 2) Zu gross für die Server-Einstellungen?
    if ($_FILES['bild']['error'] === UPLOAD_ERR_INI_SIZE) {
        return [null, 'Das Bild ist zu gross.'];
    }
    if ($_FILES['bild']['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Beim Hochladen ist ein Fehler aufgetreten.'];
    }
    // 3) Dateigrösse prüfen (max. 2 MB)
    if ($_FILES['bild']['size'] > MAX_BILD_GROESSE) {
        return [null, 'Das Bild darf höchstens 2 MB gross sein.'];
    }
    // 4) Dateiendung prüfen (wie beim Lehrer, aber nur Bildformate)
    $originalName = basename($_FILES['bild']['name']);
    $endung = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if (!in_array($endung, ['jpg', 'jpeg', 'png'], true)) {
        return [null, 'Nur JPG- und PNG-Bilder sind erlaubt.'];
    }
    // 5) Prüfen, ob es WIRKLICH ein Bild ist (eine umbenannte .php-Datei fällt hier durch)
    $info = getimagesize($_FILES['bild']['tmp_name']);
    if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png'], true)) {
        return [null, 'Die Datei ist kein gültiges JPG- oder PNG-Bild.'];
    }
    // 6) Zufälligen Dateinamen erzeugen (wie beim Lehrer)
    $neuerName = bin2hex(random_bytes(16)) . '.' . $endung;

    // 7) Datei in den Ordner "uploads" verschieben
    if (!move_uploaded_file($_FILES['bild']['tmp_name'], UPLOAD_ORDNER . $neuerName)) {
        return [null, 'Das Bild konnte nicht gespeichert werden.'];
    }
    return [$neuerName, null];
}

/** Altes Bild vom Server löschen (z. B. wenn ein neues hochgeladen wurde) */
function bild_loeschen($dateiname)
{
    if ($dateiname && is_file(UPLOAD_ORDNER . $dateiname)) {
        unlink(UPLOAD_ORDNER . $dateiname);
    }
}
