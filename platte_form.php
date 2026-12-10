<?php
require __DIR__ . '/inc/functions.php';

// id > 0: bestehende Platte bearbeiten (UPDATE) / id = 0: neue Platte (INSERT)
$id     = (int)($_GET['id'] ?? 0);
$fehler = [];

// Auswahllisten laden
$kuenstlerListe = $pdo->query('SELECT kuenstler_id, name FROM kuenstler ORDER BY name')->fetchAll();
$genreListe     = $pdo->query('SELECT genre_id, bezeichnung FROM genre ORDER BY bezeichnung')->fetchAll();

// Leere Standardwerte für eine neue Platte
$daten = [
    'titel' => '', 'erscheinungsjahr' => '', 'beschreibung' => '',
    'kuenstler_id' => 0, 'neuer_kuenstler' => '', 'herkunftsland' => '',
];
$gewaehlteGenres = [];
$altesBild = null;

// Bestehende Platte laden
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM schallplatte WHERE schallplatte_id = ?');
    $stmt->execute([$id]);
    $platte = $stmt->fetch();
    if (!$platte) {
        meldung('Diese Platte gibt es nicht.', 'fehler');
        weiterleiten('index.php');
    }
    $daten['titel']            = $platte['titel'];
    $daten['erscheinungsjahr'] = $platte['erscheinungsjahr'];
    $daten['beschreibung']     = $platte['beschreibung'];
    $daten['kuenstler_id']     = $platte['kuenstler_id'];
    $altesBild                 = $platte['bild_url'];

    $stmt = $pdo->prepare('SELECT genre_id FROM schallplatte_genre WHERE schallplatte_id = ?');
    $stmt->execute([$id]);
    $gewaehlteGenres = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// ================= Speichern =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Eingaben übernehmen
    $daten['titel']            = trim($_POST['titel'] ?? '');
    $daten['erscheinungsjahr'] = (int)($_POST['erscheinungsjahr'] ?? 0);
    $daten['beschreibung']     = trim($_POST['beschreibung'] ?? '');
    $daten['kuenstler_id']     = (int)($_POST['kuenstler_id'] ?? 0);
    $daten['neuer_kuenstler']  = trim($_POST['neuer_kuenstler'] ?? '');
    $daten['herkunftsland']    = trim($_POST['herkunftsland'] ?? '');
    $gewaehlteGenres           = $_POST['genres'] ?? [];

    // Eingaben prüfen
    if ($daten['titel'] === '') {
        $fehler[] = 'Bitte einen Titel eingeben.';
    }
    if ($daten['erscheinungsjahr'] < 1901 || $daten['erscheinungsjahr'] > 2155) {
        $fehler[] = 'Das Erscheinungsjahr muss zwischen 1901 und 2155 liegen (Datentyp YEAR).';
    }
    if ($daten['kuenstler_id'] < 1 && $daten['neuer_kuenstler'] === '') {
        $fehler[] = 'Bitte einen Künstler wählen oder einen neuen erfassen.';
    }

    // Bild hochladen (nur wenn bis hier alles stimmt)
    $neuesBild = null;
    if (count($fehler) === 0) {
        [$neuesBild, $bildFehler] = bild_hochladen();
        if ($bildFehler) {
            $fehler[] = $bildFehler;
        }
    }

    if (count($fehler) === 0) {
        try {
            // Neuer Künstler? Zuerst einfügen und seine neue ID verwenden
            if ($daten['neuer_kuenstler'] !== '') {
                $stmt = $pdo->prepare('INSERT INTO kuenstler (name, herkunftsland) VALUES (?, ?)');
                $stmt->execute([$daten['neuer_kuenstler'], $daten['herkunftsland'] ?: null]);
                $daten['kuenstler_id'] = (int)$pdo->lastInsertId();
            }

            // Neues Bild hochgeladen? Sonst das bisherige behalten
            $bild = $neuesBild ?? $altesBild;

            if ($id > 0) {
                // UPDATE: bestehende Platte ändern
                $stmt = $pdo->prepare('UPDATE schallplatte
                                       SET titel = ?, erscheinungsjahr = ?, beschreibung = ?, bild_url = ?, kuenstler_id = ?
                                       WHERE schallplatte_id = ?');
                $stmt->execute([$daten['titel'], $daten['erscheinungsjahr'], $daten['beschreibung'] ?: null,
                                $bild, $daten['kuenstler_id'], $id]);
            } else {
                // INSERT: neue Platte anlegen
                $stmt = $pdo->prepare('INSERT INTO schallplatte (titel, erscheinungsjahr, beschreibung, bild_url, kuenstler_id)
                                       VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$daten['titel'], $daten['erscheinungsjahr'], $daten['beschreibung'] ?: null,
                                $bild, $daten['kuenstler_id']]);
                $id = (int)$pdo->lastInsertId();
            }

            // Altes Bild vom Server löschen, wenn es ersetzt wurde
            if ($neuesBild && $altesBild) {
                bild_loeschen($altesBild);
            }

            // Genres: alle alten Zuordnungen löschen, dann die angekreuzten neu eintragen
            $stmt = $pdo->prepare('DELETE FROM schallplatte_genre WHERE schallplatte_id = ?');
            $stmt->execute([$id]);
            $stmt = $pdo->prepare('INSERT INTO schallplatte_genre (schallplatte_id, genre_id) VALUES (?, ?)');
            foreach ($gewaehlteGenres as $genreId) {
                $stmt->execute([$id, (int)$genreId]);
            }

            meldung('Platte gespeichert.');
            weiterleiten('platte.php?id=' . $id);
        } catch (PDOException $f) {
            $fehler[] = 'Datenbankfehler: ' . $f->getMessage();
        }
    }
}

$seitentitel = $id > 0 ? 'Platte bearbeiten' : 'Neue Platte';
require __DIR__ . '/inc/header.php';
?>

<a href="<?= $id > 0 ? 'platte.php?id=' . $id : 'index.php' ?>">← zurück</a>
<h1><?= e($seitentitel) ?></h1>

<?php foreach ($fehler as $f): ?>
    <div class="meldung-fehler"><?= e($f) ?></div>
<?php endforeach; ?>

<!-- enctype="multipart/form-data" ist nötig, damit Dateien (Bilder) mitgeschickt werden -->
<form method="post" enctype="multipart/form-data">
    <label>Titel *
        <input type="text" name="titel" value="<?= e($daten['titel']) ?>" required>
    </label>

    <div>
        <label>Erscheinungsjahr *
            <input type="number" name="erscheinungsjahr" value="<?= e($daten['erscheinungsjahr']) ?>" min="1901" max="2155" required>
        </label>
        <label>Künstler
            <select name="kuenstler_id">
                <option value="0">– neuen erfassen –</option>
                <?php foreach ($kuenstlerListe as $k): ?>
                    <option value="<?= $k['kuenstler_id'] ?>" <?= $daten['kuenstler_id'] == $k['kuenstler_id'] ? 'selected' : '' ?>><?= e($k['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>

    <fieldset>
        <legend>… oder neuer Künstler</legend>
        <div>
            <label>Name <input type="text" name="neuer_kuenstler" value="<?= e($daten['neuer_kuenstler']) ?>"></label>
            <label>Herkunftsland <input type="text" name="herkunftsland" value="<?= e($daten['herkunftsland']) ?>"></label>
        </div>
    </fieldset>

    <fieldset>
        <legend>Genres</legend>
        <div>
            <?php foreach ($genreListe as $g): ?>
                <label>
                    <input type="checkbox" name="genres[]" value="<?= $g['genre_id'] ?>" <?= in_array($g['genre_id'], $gewaehlteGenres) ? 'checked' : '' ?>>
                    <span><?= e($g['bezeichnung']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <label>Beschreibung
        <textarea name="beschreibung" rows="4"><?= e($daten['beschreibung']) ?></textarea>
    </label>

    <label>Cover-Bild (JPG oder PNG, max. 2 MB)
        <?php if ($altesBild): ?>
            <img src="<?= e(bild_pfad($altesBild)) ?>" alt="Aktuelles Cover">
            <span>Nur ein neues Bild wählen, wenn ihr das aktuelle ersetzen wollt.</span>
        <?php endif; ?>
        <input type="file" name="bild" accept=".jpg,.jpeg,.png">
    </label>

    <button>Speichern</button>
</form>

<?php require __DIR__ . '/inc/footer.php'; ?>
