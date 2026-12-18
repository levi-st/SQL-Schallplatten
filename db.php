<?php
// Verbindung zur Datenbank. Die Zugangsdaten stehen in config.php,
// diese Datei gibt es nur auf dem Server (steht in .gitignore).
$config = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';dbname=' . $config['db'] . ';charset=utf8mb4',
        $config['user'],
        $config['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // SQL-Fehler als Fehlermeldung (Exception)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Zeilen als $zeile['spaltenname']
        ]
    );
} catch (PDOException $e) {
    // Keine technischen Details anzeigen
    exit('Keine Verbindung zur Datenbank.');
}
