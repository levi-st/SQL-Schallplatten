<?php
require 'db.php';

// Künstler mit Anzahl Platten (LEFT JOIN, damit auch Künstler ohne Platte erscheinen)
$kuenstler = $pdo->query('SELECT k.name, k.herkunftsland, COUNT(s.schallplatte_id) AS anzahl
                          FROM kuenstler k
                          LEFT JOIN schallplatte s ON k.kuenstler_id = s.kuenstler_id
                          GROUP BY k.kuenstler_id, k.name, k.herkunftsland
                          ORDER BY k.name')->fetchAll();

$genres = $pdo->query('SELECT g.bezeichnung, COUNT(sg.schallplatte_id) AS anzahl
                       FROM genre g
                       LEFT JOIN schallplatte_genre sg ON g.genre_id = sg.genre_id
                       GROUP BY g.genre_id, g.bezeichnung
                       ORDER BY g.bezeichnung')->fetchAll();

$standorte = $pdo->query('SELECT st.name, st.adresse, st.plz, st.ort, COUNT(e.exemplar_id) AS anzahl
                          FROM standort st
                          LEFT JOIN exemplar e ON st.standort_id = e.standort_id
                          GROUP BY st.standort_id, st.name, st.adresse, st.plz, st.ort')->fetchAll();

$seitentitel = 'Stammdaten';
require 'header.php';
?>

<h1>Stammdaten</h1>

<h2>Künstler (<?= count($kuenstler) ?>)</h2>
<table>
    <tr>
        <th>Name</th>
        <th>Herkunftsland</th>
        <th>Platten</th>
    </tr>
    <?php foreach ($kuenstler as $k): ?>
        <tr>
            <td><?= htmlspecialchars($k['name']) ?></td>
            <td><?= htmlspecialchars($k['herkunftsland'] ?? '') ?></td>
            <td><?= $k['anzahl'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Genres (<?= count($genres) ?>)</h2>
<table>
    <tr>
        <th>Genre</th>
        <th>Platten</th>
    </tr>
    <?php foreach ($genres as $g): ?>
        <tr>
            <td><?= htmlspecialchars($g['bezeichnung']) ?></td>
            <td><?= $g['anzahl'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Standorte (<?= count($standorte) ?>)</h2>
<table>
    <tr>
        <th>Name</th>
        <th>Adresse</th>
        <th>PLZ / Ort</th>
        <th>Exemplare</th>
    </tr>
    <?php foreach ($standorte as $st): ?>
        <tr>
            <td><?= htmlspecialchars($st['name']) ?></td>
            <td><?= htmlspecialchars($st['adresse']) ?></td>
            <td><?= htmlspecialchars($st['plz'] . ' ' . $st['ort']) ?></td>
            <td><?= $st['anzahl'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require 'footer.php'; ?>
