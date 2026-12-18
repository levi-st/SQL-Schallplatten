<?php
require 'db.php';

// Mit id: bestehende Platte bearbeiten. Ohne id: neue Platte erfassen.
$id = $_GET['id'] ?? 0;
$fehler = '';

$kuenstlerListe = $pdo->query('SELECT kuenstler_id, name FROM kuenstler ORDER BY name')->fetchAll();
$genreListe = $pdo->query('SELECT genre_id, bezeichnung FROM genre ORDER BY bezeichnung')->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM schallplatte WHERE schallplatte_id = ?');
    $stmt->execute([$id]);
    $platte = $stmt->fetch();
    if (!$platte) {
        exit('Diese Platte gibt es nicht.');
    }

    $stmt = $pdo->prepare('SELECT genre_id FROM schallplatte_genre WHERE schallplatte_id = ?');
    $stmt->execute([$id]);
    $gewaehlteGenres = $stmt->fetchAll(PDO::FETCH_COLUMN);
} else {
    $platte = ['titel' => '', 'erscheinungsjahr' => '', 'beschreibung' => '', 'kuenstler_id' => 0, 'bild_url' => null];
    $gewaehlteGenres = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platte['titel'] = $_POST['titel'];
    $platte['erscheinungsjahr'] = $_POST['erscheinungsjahr'];
    $platte['beschreibung'] = $_POST['beschreibung'];
    $platte['kuenstler_id'] = $_POST['kuenstler_id'];
    $gewaehlteGenres = $_POST['genres'] ?? [];

    // YEAR erlaubt nur 1901 bis 2155
    if (trim($platte['titel']) === '' || $platte['erscheinungsjahr'] < 1901 || $platte['erscheinungsjahr'] > 2155) {
        $fehler = 'Bitte einen Titel und ein Jahr zwischen 1901 und 2155 eingeben.';
    }

    // Bild-Upload (Methode aus dem Unterricht)
    if ($fehler === '' && $_FILES['bild']['name'] !== '') {
        $endung = strtolower(pathinfo($_FILES['bild']['name'], PATHINFO_EXTENSION));

        if ($_FILES['bild']['error'] !== UPLOAD_ERR_OK) {
            $fehler = 'Das Bild konnte nicht hochgeladen werden (evtl. zu gross).';
        } elseif (!in_array($endung, ['jpg', 'jpeg', 'png'])) {
            $fehler = 'Nur JPG- und PNG-Bilder sind erlaubt.';
        } elseif ($_FILES['bild']['size'] > 2 * 1024 * 1024) {
            $fehler = 'Das Bild darf höchstens 2 MB gross sein.';
        } elseif (getimagesize($_FILES['bild']['tmp_name']) === false) {
            $fehler = 'Die Datei ist kein echtes Bild.';
        } else {
            // Zufälliger Name, damit keine Datei überschrieben wird
            $dateiname = bin2hex(random_bytes(16)) . '.' . $endung;
            if (move_uploaded_file($_FILES['bild']['tmp_name'], 'uploads/' . $dateiname)) {
                $platte['bild_url'] = $dateiname;
            } else {
                $fehler = 'Das Bild konnte nicht gespeichert werden.';
            }
        }
    }

    if ($fehler === '') {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE schallplatte
                                   SET titel = ?, erscheinungsjahr = ?, beschreibung = ?, bild_url = ?, kuenstler_id = ?
                                   WHERE schallplatte_id = ?');
            $stmt->execute([$platte['titel'], $platte['erscheinungsjahr'], $platte['beschreibung'],
                            $platte['bild_url'], $platte['kuenstler_id'], $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO schallplatte (titel, erscheinungsjahr, beschreibung, bild_url, kuenstler_id)
                                   VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$platte['titel'], $platte['erscheinungsjahr'], $platte['beschreibung'],
                            $platte['bild_url'], $platte['kuenstler_id']]);
            $id = $pdo->lastInsertId();
        }

        // Genres: alte Zuordnungen löschen und die angekreuzten neu speichern
        $stmt = $pdo->prepare('DELETE FROM schallplatte_genre WHERE schallplatte_id = ?');
        $stmt->execute([$id]);
        $stmt = $pdo->prepare('INSERT INTO schallplatte_genre (schallplatte_id, genre_id) VALUES (?, ?)');
        foreach ($gewaehlteGenres as $genreId) {
            $stmt->execute([$id, $genreId]);
        }

        header('Location: platte.php?id=' . $id);
        exit;
    }
}

$seitentitel = $id > 0 ? 'Platte bearbeiten' : 'Neue Platte';
require 'header.php';
?>

<h1><?= $seitentitel ?></h1>

<?php if ($fehler): ?>
    <p class="fehler"><?= $fehler ?></p>
<?php endif; ?>

<!-- enctype ist nötig, damit das Bild mitgeschickt wird -->
<form method="post" enctype="multipart/form-data">
    <label>Titel
        <input type="text" name="titel" value="<?= htmlspecialchars($platte['titel']) ?>" required>
    </label>
    <label>Erscheinungsjahr
        <input type="number" name="erscheinungsjahr" value="<?= $platte['erscheinungsjahr'] ?>" min="1901" max="2155" required>
    </label>
    <label>Künstler
        <select name="kuenstler_id">
            <?php foreach ($kuenstlerListe as $kuenstler): ?>
                <option value="<?= $kuenstler['kuenstler_id'] ?>" <?= $kuenstler['kuenstler_id'] == $platte['kuenstler_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kuenstler['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <p>Genres:</p>
    <?php foreach ($genreListe as $genre): ?>
        <label>
            <input type="checkbox" name="genres[]" value="<?= $genre['genre_id'] ?>" <?= in_array($genre['genre_id'], $gewaehlteGenres) ? 'checked' : '' ?>>
            <?= htmlspecialchars($genre['bezeichnung']) ?>
        </label>
    <?php endforeach; ?>

    <label>Beschreibung
        <textarea name="beschreibung" rows="3" cols="50"><?= htmlspecialchars($platte['beschreibung'] ?? '') ?></textarea>
    </label>
    <label>Cover-Bild (JPG oder PNG, max. 2 MB)
        <input type="file" name="bild">
    </label>
    <button>Speichern</button>
</form>

<?php require 'footer.php'; ?>
