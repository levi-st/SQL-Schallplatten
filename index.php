<?php
require 'db.php';

// Suchbegriff aus der Adresse lesen (GET). Leer = alle Platten anzeigen.
$suche = $_GET['suche'] ?? '';

$stmt = $pdo->prepare('SELECT s.schallplatte_id, s.titel, s.erscheinungsjahr, s.bild_url, k.name AS kuenstler
                       FROM schallplatte s
                       JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
                       WHERE s.titel LIKE ? OR k.name LIKE ?
                       ORDER BY k.name, s.erscheinungsjahr');
$stmt->execute(['%' . $suche . '%', '%' . $suche . '%']);
$platten = $stmt->fetchAll();

$seitentitel = 'Schallplatten';
require 'header.php';
?>

<h1>Schallplatten (<?= count($platten) ?>)</h1>

<form method="get">
    <input type="text" name="suche" value="<?= htmlspecialchars($suche) ?>" placeholder="Titel oder Künstler" aria-label="Suche">
    <button>Suchen</button>
</form>
<br>

<table>
    <tr>
        <th>Cover</th>
        <th>Titel</th>
        <th>Künstler</th>
        <th>Jahr</th>
        <th></th>
    </tr>
    <?php foreach ($platten as $platte): ?>
        <tr>
            <td>
                <?php if ($platte['bild_url']): ?>
                    <img src="uploads/<?= htmlspecialchars($platte['bild_url']) ?>" alt="Cover">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($platte['titel']) ?></td>
            <td><?= htmlspecialchars($platte['kuenstler']) ?></td>
            <td><?= $platte['erscheinungsjahr'] ?></td>
            <td>
                <a href="platte.php?id=<?= $platte['schallplatte_id'] ?>">Details</a> |
                <a href="platte_form.php?id=<?= $platte['schallplatte_id'] ?>">Bearbeiten</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require 'footer.php'; ?>
