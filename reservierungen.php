<?php
require 'db.php';

$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'];

    // Transaktion: Exemplar und Reservierung werden immer zusammen geändert.
    // Geht ein Befehl schief, macht rollBack() alles rückgängig.
    try {
        $pdo->beginTransaction();

        if ($aktion === 'reservieren') {
            // Nur reservieren, wenn das Exemplar noch frei ist
            $stmt = $pdo->prepare("UPDATE exemplar SET status = 'reserviert' WHERE exemplar_id = ? AND status = 'verfuegbar'");
            $stmt->execute([$_POST['exemplar_id'] ?? 0]);
            if ($stmt->rowCount() === 1) {
                $stmt = $pdo->prepare('INSERT INTO reservierung (abholfrist, kunde_id, exemplar_id)
                                       VALUES (DATE_ADD(CURDATE(), INTERVAL 3 DAY), ?, ?)');
                $stmt->execute([$_POST['kunde_id'] ?? 0, $_POST['exemplar_id']]);
            }
        } elseif (in_array($aktion, ['ausleihen', 'abholen', 'zurueckgeben', 'stornieren'])) {
            $reservierungId = $_POST['reservierung_id'];

            if ($aktion === 'ausleihen') {
                $stmt = $pdo->prepare("UPDATE reservierung
                                       SET status = 'ausgeliehen', ausgeliehen_am = CURDATE(),
                                           faellig_am = DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                                       WHERE reservierung_id = ? AND status = 'reserviert'");
                $neuerStatus = 'ausgeliehen';
            }
            if ($aktion === 'abholen') {
                $stmt = $pdo->prepare("UPDATE reservierung SET status = 'abgeholt'
                                       WHERE reservierung_id = ? AND status = 'reserviert'");
                $neuerStatus = 'verkauft';
            }
            if ($aktion === 'zurueckgeben') {
                $stmt = $pdo->prepare("UPDATE reservierung SET status = 'zurueckgegeben', zurueckgegeben_am = CURDATE()
                                       WHERE reservierung_id = ? AND status = 'ausgeliehen'");
                $neuerStatus = 'verfuegbar';
            }
            if ($aktion === 'stornieren') {
                $stmt = $pdo->prepare("UPDATE reservierung SET status = 'storniert'
                                       WHERE reservierung_id = ? AND status = 'reserviert'");
                $neuerStatus = 'verfuegbar';
            }
            $stmt->execute([$reservierungId]);

            // Exemplar nur ändern, wenn sich die Reservierung wirklich geändert hat (z. B. nicht beim Neuladen).
            // Die Exemplar-Nummer holen wir aus der Reservierung, nicht aus dem Formular.
            if ($stmt->rowCount() === 1) {
                $stmt = $pdo->prepare('UPDATE exemplar SET status = ?
                                       WHERE exemplar_id = (SELECT exemplar_id FROM reservierung WHERE reservierung_id = ?)');
                $stmt->execute([$neuerStatus, $reservierungId]);
            }
        }

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        $fehler = 'Das hat nicht geklappt. Es wurde nichts geändert.';
    }
}

// Alle Reservierungen mit Kunde und Platte (JOIN über 4 Tabellen)
$reservierungen = $pdo->query('SELECT r.*, k.vorname, k.nachname, s.titel, e.verwendungsart
                               FROM reservierung r
                               JOIN kunde k ON r.kunde_id = k.kunde_id
                               JOIN exemplar e ON r.exemplar_id = e.exemplar_id
                               JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
                               ORDER BY r.reservierung_id DESC')->fetchAll();

// Für das Formular: alle Kunden und alle freien Exemplare
$kunden = $pdo->query('SELECT kunde_id, vorname, nachname FROM kunde ORDER BY nachname')->fetchAll();
$freieExemplare = $pdo->query("SELECT e.exemplar_id, e.verwendungsart, s.titel
                               FROM exemplar e
                               JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
                               WHERE e.status = 'verfuegbar'
                               ORDER BY s.titel")->fetchAll();

$heute = date('Y-m-d');

$seitentitel = 'Reservierungen';
require 'header.php';
?>

<h1>Reservierungen und Ausleihen</h1>

<?php if ($fehler): ?>
    <p class="fehler"><?= $fehler ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>Nr.</th>
        <th>Kunde</th>
        <th>Platte</th>
        <th>Exemplar</th>
        <th>Abholen bis</th>
        <th>Rückgabe bis</th>
        <th>Status</th>
        <th></th>
    </tr>
    <?php foreach ($reservierungen as $r): ?>
        <tr>
            <td><?= $r['reservierung_id'] ?></td>
            <td><?= htmlspecialchars($r['vorname'] . ' ' . $r['nachname']) ?></td>
            <td><?= htmlspecialchars($r['titel']) ?></td>
            <td><?= $r['exemplar_id'] ?> (<?= $r['verwendungsart'] ?>)</td>
            <td><?= $r['abholfrist'] ?></td>
            <td><?= $r['faellig_am'] ?></td>
            <td>
                <?= $r['status'] ?>
                <?php if ($r['status'] === 'reserviert' && $r['abholfrist'] < $heute): ?>
                    <strong class="fehler">Frist abgelaufen</strong>
                <?php endif; ?>
                <?php if ($r['status'] === 'ausgeliehen' && $r['faellig_am'] < $heute): ?>
                    <strong class="fehler">überfällig</strong>
                <?php endif; ?>
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="reservierung_id" value="<?= $r['reservierung_id'] ?>">
                    <?php if ($r['status'] === 'reserviert' && $r['verwendungsart'] === 'verleih'): ?>
                        <button name="aktion" value="ausleihen">Ausleihen</button>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'reserviert' && $r['verwendungsart'] === 'verkauf'): ?>
                        <button name="aktion" value="abholen">Abgeholt</button>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'reserviert'): ?>
                        <button name="aktion" value="stornieren">Stornieren</button>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'ausgeliehen'): ?>
                        <button name="aktion" value="zurueckgeben">Zurücknehmen</button>
                    <?php endif; ?>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Neue Reservierung</h2>
<p>Abholfrist: 3 Tage. Für ein Firmen-Set einfach mehrere Exemplare nacheinander reservieren.</p>

<form method="post">
    <input type="hidden" name="aktion" value="reservieren">
    <label>Kunde
        <select name="kunde_id">
            <?php foreach ($kunden as $k): ?>
                <option value="<?= $k['kunde_id'] ?>"><?= htmlspecialchars($k['vorname'] . ' ' . $k['nachname']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Exemplar
        <select name="exemplar_id">
            <?php foreach ($freieExemplare as $exemplar): ?>
                <option value="<?= $exemplar['exemplar_id'] ?>">
                    <?= htmlspecialchars($exemplar['titel']) ?> (Nr. <?= $exemplar['exemplar_id'] ?>, <?= $exemplar['verwendungsart'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button>Reservieren</button>
</form>

<?php require 'footer.php'; ?>
