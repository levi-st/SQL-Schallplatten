<?php
// Baut die Verbindung zur Datenbank auf. Danach steht $pdo in jeder Seite zur Verfügung.
// Die Zugangsdaten stehen in config.php. Diese Datei gibt es NUR auf dem Server (siehe .gitignore).
$config = require __DIR__ . '/config.php';
$port   = $config['port'] ?? 3306;

try {
    $pdo = new PDO(
        'mysql:host=' . $config['host'] . ';port=' . $port . ';dbname=' . $config['db'] . ';charset=utf8mb4',
        $config['user'],
        $config['pass']
    );
    // Bei SQL-Fehlern eine Ausnahme (Exception) werfen, statt still weiterzumachen
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Ergebnisse als Array mit Spaltennamen liefern, z. B. $zeile['titel']
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $fehler) {
    die('Keine Verbindung zur Datenbank. Bitte config.php prüfen.');
}
