<?php
// Vorlage: Auf dem Server als config.php anlegen und die echten Werte eintragen.
// config.php steht in .gitignore und kommt NIE ins Repository.
return [
    'host' => 'localhost',            // MariaDB läuft auf demselben Server wie die Webseite (Plesk: localhost:3306)
    'port' => 3306,
    'db'   => 'Runnin_M290_1',
    'user' => 'DEIN_BENUTZER',        // siehe Plesk > Datenbanken
    'pass' => 'DEIN_PASSWORT',
];
