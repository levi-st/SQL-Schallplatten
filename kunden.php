<?php
require 'db.php';

$fehler = '';
// Leeres Formular für einen neuen Kunden
$kunde = ['kunde_id' => 0, 'vorname' => '', 'nachname' => '', 'email' => '', 'telefon' => ''];

// Link "Bearbeiten": Kunde ins Formular laden
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM kunde WHERE kunde_id = ?');
    $stmt->execute([$_GET['id']]);
    $kunde = $stmt->fetch();
    if (!$kunde) {
        exit('Diesen Kunden gibt es nicht.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['aktion'] === 'loeschen') {
        try {
            $stmt = $pdo->prepare('DELETE FROM kunde WHERE kunde_id = ?');
            $stmt->execute([$_POST['kunde_id']]);
        } catch (PDOException $e) {
            $fehler = 'Löschen nicht möglich: Der Kunde hat Reservierungen.';
        }
    }

    if ($_POST['aktion'] === 'speichern') {
        $kunde = $_POST;
        // Firmen haben keinen Vornamen: leere Felder als NULL speichern
        $vorname = $_POST['vorname'] === '' ? null : $_POST['vorname'];
        $telefon = $_POST['telefon'] === '' ? null : $_POST['telefon'];

        // Auch auf dem Server prüfen, denn die Prüfung im Browser kann man umgehen
        if (trim($_POST['nachname']) === '' || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $fehler = 'Bitte einen Namen und eine gültige E-Mail-Adresse eingeben.';
        } else {
            try {
                if ($_POST['kunde_id'] > 0) {
                    $stmt = $pdo->prepare('UPDATE kunde SET vorname = ?, nachname = ?, email = ?, telefon = ? WHERE kunde_id = ?');
                    $stmt->execute([$vorname, $_POST['nachname'], $_POST['email'], $telefon, $_POST['kunde_id']]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO kunde (vorname, nachname, email, telefon) VALUES (?, ?, ?, ?)');
                    $stmt->execute([$vorname, $_POST['nachname'], $_POST['email'], $telefon]);
                }
                header('Location: kunden.php');
                exit;
            } catch (PDOException $e) {
                // Fehlercode 23000: die Spalte email ist UNIQUE, die Adresse gibt es schon
                if ($e->getCode() == 23000) {
                    $fehler = 'Diese E-Mail-Adresse gibt es schon.';
                } else {
                    $fehler = 'Der Kunde konnte nicht gespeichert werden.';
                }
            }
        }
    }
}

// Alle Kunden mit der Anzahl ihrer Reservierungen.
// LEFT JOIN, damit auch Kunden ohne Reservierung angezeigt werden.
$kunden = $pdo->query('SELECT k.kunde_id, k.vorname, k.nachname, k.email, k.telefon,
                              COUNT(r.reservierung_id) AS anzahl
                       FROM kunde k
                       LEFT JOIN reservierung r ON k.kunde_id = r.kunde_id
                       GROUP BY k.kunde_id, k.vorname, k.nachname, k.email, k.telefon
                       ORDER BY k.nachname')->fetchAll();

$seitentitel = 'Kunden';
require 'header.php';
?>

<h1>Kunden (<?= count($kunden) ?>)</h1>

<?php if ($fehler): ?>
    <p class="fehler"><?= $fehler ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>Name</th>
        <th>E-Mail</th>
        <th>Telefon</th>
        <th>Reservierungen</th>
        <th></th>
    </tr>
    <?php foreach ($kunden as $k): ?>
        <tr>
            <td><?= htmlspecialchars($k['vorname'] . ' ' . $k['nachname']) ?></td>
            <td><?= htmlspecialchars($k['email']) ?></td>
            <td><?= htmlspecialchars($k['telefon'] ?? '') ?></td>
            <td><?= $k['anzahl'] ?></td>
            <td>
                <a href="kunden.php?id=<?= $k['kunde_id'] ?>">Bearbeiten</a>
                <form method="post" onsubmit="return confirm('Kunde wirklich löschen?')">
                    <input type="hidden" name="aktion" value="loeschen">
                    <input type="hidden" name="kunde_id" value="<?= $k['kunde_id'] ?>">
                    <button>Löschen</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2><?= $kunde['kunde_id'] > 0 ? 'Kunde bearbeiten' : 'Neuer Kunde' ?></h2>

<form method="post">
    <input type="hidden" name="aktion" value="speichern">
    <input type="hidden" name="kunde_id" value="<?= $kunde['kunde_id'] ?>">
    <label>Vorname (bei Firmen leer lassen)
        <input type="text" name="vorname" value="<?= htmlspecialchars($kunde['vorname'] ?? '') ?>">
    </label>
    <label>Nachname oder Firmenname
        <input type="text" name="nachname" value="<?= htmlspecialchars($kunde['nachname']) ?>" required>
    </label>
    <label>E-Mail
        <input type="email" name="email" value="<?= htmlspecialchars($kunde['email']) ?>" required>
    </label>
    <label>Telefon
        <input type="text" name="telefon" value="<?= htmlspecialchars($kunde['telefon'] ?? '') ?>">
    </label>
    <button>Speichern</button>
</form>

<?php require 'footer.php'; ?>
