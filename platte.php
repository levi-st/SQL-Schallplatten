<?php
require 'db.php';

$id = $_GET['id'] ?? 0;
$fehler = '';

// Formulare auf dieser Seite werden per POST gesendet
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'];

    if ($aktion === 'exemplar_neu') {
        $preis = $_POST['verkaufspreis'];
        if ($_POST['verwendungsart'] === 'verkauf' && (!is_numeric($preis) || $preis <= 0)) {
            $fehler = 'Verkaufs-Exemplare brauchen einen Preis über 0.';
        } else {
            // Verleih-Exemplare haben keinen Preis
            if ($_POST['verwendungsart'] === 'verleih') {
                $preis = null;
            }
            try {
                $stmt = $pdo->prepare('INSERT INTO exemplar (verwendungsart, zustand, verkaufspreis, schallplatte_id, standort_id)
                                       VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$_POST['verwendungsart'], $_POST['zustand'], $preis, $id, $_POST['standort_id']]);
            } catch (PDOException $e) {
                $fehler = 'Das Exemplar konnte nicht gespeichert werden.';
            }
        }
    }

    if ($aktion === 'exemplar_loeschen') {
        try {
            $stmt = $pdo->prepare('DELETE FROM exemplar WHERE exemplar_id = ?');
            $stmt->execute([$_POST['exemplar_id']]);
        } catch (PDOException $e) {
            $fehler = 'Löschen nicht möglich: Zu diesem Exemplar gibt es Reservierungen.';
        }
    }

    if ($aktion === 'platte_loeschen') {
        // Der Fremdschlüssel verhindert das Löschen, solange es noch Exemplare gibt
        try {
            $stmt = $pdo->prepare('DELETE FROM schallplatte WHERE schallplatte_id = ?');
            $stmt->execute([$id]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $fehler = 'Löschen nicht möglich: Die Platte hat noch Exemplare.';
        }
    }
}

// Platte mit Künstler laden
$stmt = $pdo->prepare('SELECT s.*, k.name AS kuenstler, k.herkunftsland
                       FROM schallplatte s
                       JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
                       WHERE s.schallplatte_id = ?');
$stmt->execute([$id]);
$platte = $stmt->fetch();

if (!$platte) {
    exit('Diese Platte gibt es nicht.');
}

// Genres der Platte über die Zwischentabelle
$stmt = $pdo->prepare('SELECT g.bezeichnung
                       FROM schallplatte_genre sg
                       JOIN genre g ON sg.genre_id = g.genre_id
                       WHERE sg.schallplatte_id = ?');
$stmt->execute([$id]);
$genres = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Exemplare mit Standort
$stmt = $pdo->prepare('SELECT e.*, st.name AS standort
                       FROM exemplar e
                       JOIN standort st ON e.standort_id = st.standort_id
                       WHERE e.schallplatte_id = ?');
$stmt->execute([$id]);
$exemplare = $stmt->fetchAll();

$standorte = $pdo->query('SELECT standort_id, name FROM standort')->fetchAll();

$seitentitel = $platte['titel'];
require 'header.php';
?>

<p><a href="index.php">← zurück zur Liste</a></p>

<h1><?= htmlspecialchars($platte['titel']) ?></h1>

<?php if ($fehler): ?>
    <p class="fehler"><?= $fehler ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>Cover</th>
        <td>
            <?php if ($platte['bild_url']): ?>
                <img src="uploads/<?= htmlspecialchars($platte['bild_url']) ?>" alt="Cover" style="width: 150px">
            <?php endif; ?>
        </td>
    </tr>
    <tr><th>Künstler</th><td><?= htmlspecialchars($platte['kuenstler']) ?> (<?= htmlspecialchars($platte['herkunftsland'] ?? '') ?>)</td></tr>
    <tr><th>Jahr</th><td><?= $platte['erscheinungsjahr'] ?></td></tr>
    <tr><th>Genres</th><td><?= htmlspecialchars(implode(', ', $genres)) ?></td></tr>
    <tr><th>Beschreibung</th><td><?= htmlspecialchars($platte['beschreibung'] ?? '') ?></td></tr>
</table>

<a href="platte_form.php?id=<?= $id ?>">Schallplatte bearbeiten</a>

<form method="post" onsubmit="return confirm('Schallplatte wirklich löschen?')">
    <input type="hidden" name="aktion" value="platte_loeschen">
    <button>Schallplatte löschen</button>
</form>

<h2>Exemplare (<?= count($exemplare) ?>)</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Standort</th>
        <th>Verwendung</th>
        <th>Zustand</th>
        <th>Preis (CHF)</th>
        <th>Status</th>
        <th></th>
    </tr>
    <?php foreach ($exemplare as $exemplar): ?>
        <tr>
            <td><?= $exemplar['exemplar_id'] ?></td>
            <td><?= htmlspecialchars($exemplar['standort']) ?></td>
            <td><?= $exemplar['verwendungsart'] ?></td>
            <td><?= $exemplar['zustand'] ?></td>
            <td><?= $exemplar['verkaufspreis'] ?></td>
            <td><?= $exemplar['status'] ?></td>
            <td>
                <form method="post" onsubmit="return confirm('Exemplar wirklich löschen?')">
                    <input type="hidden" name="aktion" value="exemplar_loeschen">
                    <input type="hidden" name="exemplar_id" value="<?= $exemplar['exemplar_id'] ?>">
                    <button>Löschen</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Exemplar hinzufügen</h2>

<form method="post">
    <input type="hidden" name="aktion" value="exemplar_neu">
    <label>Verwendung
        <select name="verwendungsart">
            <option value="verkauf">Verkauf</option>
            <option value="verleih">Verleih</option>
        </select>
    </label>
    <label>Zustand
        <select name="zustand">
            <option>neu</option>
            <option>sehr gut</option>
            <option>gut</option>
            <option>gebraucht</option>
        </select>
    </label>
    <label>Standort
        <select name="standort_id">
            <?php foreach ($standorte as $standort): ?>
                <option value="<?= $standort['standort_id'] ?>"><?= htmlspecialchars($standort['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Preis in CHF (nur bei Verkauf)
        <input type="number" name="verkaufspreis" step="0.05" min="0">
    </label>
    <button>Hinzufügen</button>
</form>

<?php require 'footer.php'; ?>
