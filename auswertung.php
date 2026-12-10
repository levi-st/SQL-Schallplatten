<?php
require __DIR__ . '/inc/functions.php';

// Kennzahlen: jeweils eine einfache COUNT-Abfrage
$anzahlPlatten   = $pdo->query('SELECT COUNT(*) FROM schallplatte')->fetchColumn();
$anzahlExemplare = $pdo->query('SELECT COUNT(*) FROM exemplar')->fetchColumn();
$anzahlFrei      = $pdo->query("SELECT COUNT(*) FROM exemplar WHERE status = 'verfuegbar'")->fetchColumn();
$anzahlKunden    = $pdo->query('SELECT COUNT(*) FROM kunde')->fetchColumn();

// Auswertungen: Titel, Erklärung und SQL. Diese Abfragen eignen sich auch für die Doku.
$auswertungen = [
    [
        'Platten pro Genre',
        'JOIN über die Zwischentabelle, gruppiert nach Genre.',
        'SELECT g.bezeichnung AS genre, COUNT(sg.schallplatte_id) AS platten
FROM genre g
LEFT JOIN schallplatte_genre sg ON g.genre_id = sg.genre_id
GROUP BY g.genre_id, g.bezeichnung
ORDER BY platten DESC',
    ],
    [
        'Lagerbestand pro Standort',
        'Anzahl Exemplare pro Standort und Status.',
        'SELECT st.name AS standort, e.status, COUNT(*) AS anzahl
FROM exemplar e
JOIN standort st ON e.standort_id = st.standort_id
GROUP BY st.name, e.status
ORDER BY st.name, e.status',
    ],
    [
        'Top 5 Künstler nach Anzahl Exemplaren',
        'JOIN über drei Tabellen, sortiert und auf 5 Zeilen begrenzt.',
        'SELECT k.name AS kuenstler, COUNT(e.exemplar_id) AS exemplare
FROM kuenstler k
JOIN schallplatte s ON k.kuenstler_id = s.kuenstler_id
JOIN exemplar e     ON s.schallplatte_id = e.schallplatte_id
GROUP BY k.kuenstler_id, k.name
ORDER BY exemplare DESC
LIMIT 5',
    ],
    [
        'Kunden ohne Reservierungen',
        'LEFT JOIN + IS NULL findet Datensätze ohne Gegenstück.',
        'SELECT k.vorname, k.nachname, k.email
FROM kunde k
LEFT JOIN reservierung r ON k.kunde_id = r.kunde_id
WHERE r.reservierung_id IS NULL',
    ],
    [
        'Aktuell ausgeliehene Platten',
        'JOIN über vier Tabellen: Wer hat welche Platte bis wann?',
        "SELECT k.nachname AS kunde, s.titel, r.faellig_am
FROM reservierung r
JOIN kunde k        ON r.kunde_id = k.kunde_id
JOIN exemplar e     ON r.exemplar_id = e.exemplar_id
JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
WHERE r.status = 'ausgeliehen'
ORDER BY r.faellig_am",
    ],
];

$seitentitel = 'Auswertung';
require __DIR__ . '/inc/header.php';
?>

<h1>Auswertung</h1>

<table>
    <tr><th>Alben</th><th>Exemplare</th><th>davon verfügbar</th><th>Kunden</th></tr>
    <tr>
        <td><?= $anzahlPlatten ?></td>
        <td><?= $anzahlExemplare ?></td>
        <td><?= $anzahlFrei ?></td>
        <td><?= $anzahlKunden ?></td>
    </tr>
</table>

<?php foreach ($auswertungen as $a):
    $name = $a[0];
    $erklaerung = $a[1];
    $sql = $a[2];
    $zeilen = $pdo->query($sql)->fetchAll(); ?>
    <section>
        <h2><?= e($name) ?></h2>
        <p><?= e($erklaerung) ?></p>
        <details>
            <summary>SQL anzeigen</summary>
            <pre><code><?= e($sql) ?></code></pre>
        </details>
        <?php if (count($zeilen) === 0): ?>
            <p>Keine Treffer.</p>
        <?php else: ?>
            <div>
            <table>
                <thead>
                    <tr><?php foreach (array_keys($zeilen[0]) as $spalte): ?><th><?= e($spalte) ?></th><?php endforeach; ?></tr>
                </thead>
                <tbody>
                <?php foreach ($zeilen as $zeile): ?>
                    <tr><?php foreach ($zeile as $wert): ?><td><?= $wert === null ? '–' : e($wert) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </section>
<?php endforeach; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
