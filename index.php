<?php
require __DIR__ . '/inc/functions.php';

// 1) Suchbegriff und Genre aus der URL lesen (GET), z. B. index.php?q=nirvana&genre=3
$q       = trim($_GET['q'] ?? '');
$genreId = (int)($_GET['genre'] ?? 0);

// 2) Alle Genres für das Auswahlfeld laden
$genres = $pdo->query('SELECT genre_id, bezeichnung FROM genre ORDER BY bezeichnung')->fetchAll();

// 3) Platten laden: Grundabfrage mit JOIN zum Künstler
$sql = 'SELECT s.schallplatte_id, s.titel, s.erscheinungsjahr, s.bild_url, k.name AS kuenstler
        FROM schallplatte s
        JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id';
$bedingungen = [];
$werte       = [];

// Genre gewählt? Dann zusätzlich über die Zwischentabelle verbinden
if ($genreId > 0) {
    $sql .= ' JOIN schallplatte_genre sg ON s.schallplatte_id = sg.schallplatte_id';
    $bedingungen[] = 'sg.genre_id = ?';
    $werte[]       = $genreId;
}

// Suchbegriff eingegeben? Dann in Titel ODER Künstlername suchen
if ($q !== '') {
    $bedingungen[] = '(s.titel LIKE ? OR k.name LIKE ?)';
    $werte[]       = '%' . $q . '%';
    $werte[]       = '%' . $q . '%';
}

if (count($bedingungen) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $bedingungen);
}
$sql .= ' ORDER BY k.name, s.erscheinungsjahr';

$stmt = $pdo->prepare($sql);     // Prepared Statement: Werte werden separat übergeben
$stmt->execute($werte);
$platten = $stmt->fetchAll();

// 4) Verfügbare Exemplare pro Platte zählen -> [schallplatte_id => anzahl]
$frei = $pdo->query("SELECT schallplatte_id, COUNT(*)
                     FROM exemplar
                     WHERE status = 'verfuegbar'
                     GROUP BY schallplatte_id")->fetchAll(PDO::FETCH_KEY_PAIR);

$seitentitel = 'Schallplatten';
require __DIR__ . '/inc/header.php';
?>

<h1>Schallplatten (<?= count($platten) ?>)</h1>

<form method="get" action="index.php">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Titel oder Künstler" aria-label="Suche">
    <select name="genre" aria-label="Genre">
        <option value="0">Alle Genres</option>
        <?php foreach ($genres as $g): ?>
            <option value="<?= $g['genre_id'] ?>" <?= $g['genre_id'] == $genreId ? 'selected' : '' ?>><?= e($g['bezeichnung']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Suchen</button>
    <a href="index.php">zurücksetzen</a>
</form>
<br>

<?php if (count($platten) === 0): ?>
    <p>Keine Schallplatten gefunden.</p>
<?php else: ?>
<table>
    <tr>
        <th>ID</th><th>Cover</th><th>Titel</th><th>Künstler</th><th>Jahr</th><th>Verfügbar</th><th>Aktionen</th>
    </tr>
    <?php foreach ($platten as $p): ?>
        <tr>
            <td><?= $p['schallplatte_id'] ?></td>
            <td>
                <?php if ($p['bild_url']): ?>
                    <img src="<?= e(bild_pfad($p['bild_url'])) ?>" alt="Cover von <?= e($p['titel']) ?>">
                <?php else: ?>
                    –
                <?php endif; ?>
            </td>
            <td><?= e($p['titel']) ?></td>
            <td><?= e($p['kuenstler']) ?></td>
            <td><?= e($p['erscheinungsjahr']) ?></td>
            <td><?= $frei[$p['schallplatte_id']] ?? 0 ?></td>
            <td>
                <a href="platte.php?id=<?= $p['schallplatte_id'] ?>">Details / Exemplare</a> |
                <a href="platte_form.php?id=<?= $p['schallplatte_id'] ?>">Bearbeiten</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
