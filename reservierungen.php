<?php
require __DIR__ . '/inc/functions.php';

// ================= Aktionen =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'] ?? '';

    // ---------- Neue Reservierung (ein oder mehrere Exemplare, z. B. Firmen-Set) ----------
    if ($aktion === 'neu') {
        $kundeId     = (int)($_POST['kunde_id'] ?? 0);
        $exemplarIds = $_POST['exemplare'] ?? [];
        $tage        = (int)($_POST['tage'] ?? 3);

        if ($kundeId < 1 || count($exemplarIds) === 0) {
            meldung('Bitte einen Kunden und mindestens ein Exemplar wählen.', 'fehler');
        } else {
            $sperren  = $pdo->prepare("UPDATE exemplar SET status = 'reserviert'
                                       WHERE exemplar_id = ? AND status = 'verfuegbar'");
            $eintragen = $pdo->prepare('INSERT INTO reservierung (abholfrist, kunde_id, exemplar_id)
                                        VALUES (DATE_ADD(CURDATE(), INTERVAL ? DAY), ?, ?)');
            $anzahl = 0;
            foreach ($exemplarIds as $exId) {
                // Zuerst das Exemplar auf "reserviert" setzen. Klappt nur, wenn es noch verfügbar ist.
                $sperren->execute([(int)$exId]);
                if ($sperren->rowCount() === 1) {
                    // Dann die Reservierung eintragen
                    $eintragen->execute([$tage, $kundeId, (int)$exId]);
                    $anzahl++;
                }
            }
            meldung($anzahl . ' Exemplar(e) reserviert. Abholfrist: ' . $tage . ' Tage.');
        }
        weiterleiten('reservierungen.php');
    }

    // ---------- Status einer bestehenden Reservierung ändern ----------
    $resId = (int)($_POST['reservierung_id'] ?? 0);

    // Welches Exemplar gehört zu dieser Reservierung?
    $stmt = $pdo->prepare('SELECT exemplar_id FROM reservierung WHERE reservierung_id = ?');
    $stmt->execute([$resId]);
    $exemplarId = $stmt->fetchColumn();

    $neuerExemplarStatus = '';
    $text = '';

    if ($aktion === 'ausleihen') {          // Verleih-Exemplar wird abgeholt
        $stmt = $pdo->prepare("UPDATE reservierung
                               SET status = 'ausgeliehen', ausgeliehen_am = CURDATE(),
                                   faellig_am = DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                               WHERE reservierung_id = ? AND status = 'reserviert'");
        $neuerExemplarStatus = 'ausgeliehen';
        $text = 'Ausgeliehen. Rückgabe in 14 Tagen fällig.';
    }
    if ($aktion === 'abholen') {            // Verkaufs-Exemplar wird abgeholt und bezahlt
        $stmt = $pdo->prepare("UPDATE reservierung SET status = 'abgeholt'
                               WHERE reservierung_id = ? AND status = 'reserviert'");
        $neuerExemplarStatus = 'verkauft';
        $text = 'Abgeholt und verkauft.';
    }
    if ($aktion === 'zurueckgeben') {       // Ausgeliehene Platte kommt zurück
        $stmt = $pdo->prepare("UPDATE reservierung SET status = 'zurueckgegeben', zurueckgegeben_am = CURDATE()
                               WHERE reservierung_id = ? AND status = 'ausgeliehen'");
        $neuerExemplarStatus = 'verfuegbar';
        $text = 'Zurückgegeben. Das Exemplar ist wieder verfügbar.';
    }
    if ($aktion === 'stornieren') {         // Reservierung wird nicht abgeholt
        $stmt = $pdo->prepare("UPDATE reservierung SET status = 'storniert'
                               WHERE reservierung_id = ? AND status = 'reserviert'");
        $neuerExemplarStatus = 'verfuegbar';
        $text = 'Storniert. Das Exemplar ist wieder verfügbar.';
    }

    if ($neuerExemplarStatus !== '' && $exemplarId) {
        $stmt->execute([$resId]);
        // Nur wenn die Reservierung wirklich geändert wurde, auch das Exemplar anpassen
        if ($stmt->rowCount() === 1) {
            $stmt = $pdo->prepare('UPDATE exemplar SET status = ? WHERE exemplar_id = ?');
            $stmt->execute([$neuerExemplarStatus, $exemplarId]);
            meldung($text);
        } else {
            meldung('Diese Aktion ist für diese Reservierung nicht möglich.', 'fehler');
        }
    }
    weiterleiten('reservierungen.php?filter=' . urlencode($_GET['filter'] ?? 'offen'));
}

// ================= Liste =================
$filter = ($_GET['filter'] ?? 'offen') === 'alle' ? 'alle' : 'offen';

// JOIN über fünf Tabellen: Reservierung -> Kunde, Exemplar -> Schallplatte -> Künstler, Standort
$sql = "SELECT r.*, k.vorname, k.nachname, s.schallplatte_id, s.titel, ku.name AS kuenstler,
               e.verwendungsart, st.name AS standort
        FROM reservierung r
        JOIN kunde k        ON r.kunde_id = k.kunde_id
        JOIN exemplar e     ON r.exemplar_id = e.exemplar_id
        JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
        JOIN kuenstler ku   ON s.kuenstler_id = ku.kuenstler_id
        JOIN standort st    ON e.standort_id = st.standort_id";
if ($filter === 'offen') {
    $sql .= " WHERE r.status IN ('reserviert', 'ausgeliehen')";
}
$sql .= ' ORDER BY r.reserviert_am DESC';
$reservierungen = $pdo->query($sql)->fetchAll();

// Für das Formular: alle Kunden und alle verfügbaren Exemplare
$kunden = $pdo->query('SELECT kunde_id, vorname, nachname FROM kunde ORDER BY nachname, vorname')->fetchAll();
$freieExemplare = $pdo->query("SELECT e.exemplar_id, e.verwendungsart, s.titel, ku.name AS kuenstler, st.name AS standort
                               FROM exemplar e
                               JOIN schallplatte s ON e.schallplatte_id = s.schallplatte_id
                               JOIN kuenstler ku   ON s.kuenstler_id = ku.kuenstler_id
                               JOIN standort st    ON e.standort_id = st.standort_id
                               WHERE e.status = 'verfuegbar'
                               ORDER BY ku.name, s.titel, e.exemplar_id")->fetchAll();

$heute       = date('Y-m-d');
$seitentitel = 'Reservierungen';
require __DIR__ . '/inc/header.php';
?>

<h1>Reservierungen &amp; Ausleihen</h1>

<nav>
    <a href="?filter=offen">Offen</a>
    <a href="?filter=alle">Alle</a>
</nav>

<section>
<?php if (count($reservierungen) === 0): ?>
    <p>Keine Einträge.</p>
<?php else: ?>
    <div>
    <table>
        <thead>
            <tr><th>#</th><th>Kunde</th><th>Platte</th><th>Exemplar</th><th>Reserviert</th><th>Frist / fällig</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($reservierungen as $r):
            $ueberfaellig = $r['status'] === 'ausgeliehen' && $r['faellig_am'] < $heute;
            $fristVorbei  = $r['status'] === 'reserviert' && $r['abholfrist'] && $r['abholfrist'] < $heute; ?>
            <tr class="<?= ($ueberfaellig || $fristVorbei) ? 'warnung' : '' ?>">
                <td><?= $r['reservierung_id'] ?></td>
                <td><?= e(kundenname($r)) ?></td>
                <td><a href="platte.php?id=<?= $r['schallplatte_id'] ?>"><?= e($r['titel']) ?></a><br><small><?= e($r['kuenstler']) ?></small></td>
                <td><span>#<?= $r['exemplar_id'] ?></span> <?= anzeige($r['verwendungsart']) ?><br><small><?= e($r['standort']) ?></small></td>
                <td><?= datum($r['reserviert_am']) ?></td>
                <td>
                    <?php if ($r['status'] === 'reserviert'): ?>
                        abholen bis <?= datum($r['abholfrist']) ?>
                        <?php if ($fristVorbei): ?><br><strong>Frist abgelaufen</strong><?php endif; ?>
                    <?php elseif ($r['status'] === 'ausgeliehen'): ?>
                        fällig <?= datum($r['faellig_am']) ?>
                        <?php if ($ueberfaellig): ?><br><strong>überfällig</strong><?php endif; ?>
                    <?php elseif ($r['status'] === 'zurueckgegeben'): ?>
                        zurück am <?= datum($r['zurueckgegeben_am']) ?>
                    <?php else: ?>
                        –
                    <?php endif; ?>
                </td>
                <td><?= anzeige($r['status']) ?></td>
                <td>
                    <?php if ($r['status'] === 'reserviert' && $r['verwendungsart'] === 'verleih'): ?>
                        <form method="post" class="inline">
                            <input type="hidden" name="aktion" value="ausleihen">
                            <input type="hidden" name="reservierung_id" value="<?= $r['reservierung_id'] ?>">
                            <button>Ausleihen</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'reserviert' && $r['verwendungsart'] === 'verkauf'): ?>
                        <form method="post" class="inline">
                            <input type="hidden" name="aktion" value="abholen">
                            <input type="hidden" name="reservierung_id" value="<?= $r['reservierung_id'] ?>">
                            <button>Abgeholt</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'reserviert'): ?>
                        <form method="post" class="inline">
                            <input type="hidden" name="aktion" value="stornieren">
                            <input type="hidden" name="reservierung_id" value="<?= $r['reservierung_id'] ?>">
                            <button>Stornieren</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($r['status'] === 'ausgeliehen'): ?>
                        <form method="post" class="inline">
                            <input type="hidden" name="aktion" value="zurueckgeben">
                            <input type="hidden" name="reservierung_id" value="<?= $r['reservierung_id'] ?>">
                            <button>Zurücknehmen</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
</section>

<section>
    <h2>Neue Reservierung <small>(mehrere Exemplare = Set, z. B. für Firmen)</small></h2>
    <form method="post" id="reservierung-form">
        <input type="hidden" name="aktion" value="neu">
        <div>
            <label>Kunde
                <select name="kunde_id" required>
                    <option value="">– wählen –</option>
                    <?php foreach ($kunden as $k): ?>
                        <option value="<?= $k['kunde_id'] ?>"><?= e(kundenname($k)) ?><?= $k['vorname'] === null ? ' (Firma)' : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Abholfrist (Tage)
                <input type="number" name="tage" value="3" min="1" max="14">
            </label>
        </div>
        <label>Verfügbare Exemplare
            <span>Mehrere auswählen: Ctrl (Windows) bzw. Cmd (Mac) gedrückt halten und klicken.</span>
            <select name="exemplare[]" multiple required>
                <?php foreach ($freieExemplare as $ex): ?>
                    <option value="<?= $ex['exemplar_id'] ?>">
                        <?= e($ex['kuenstler']) ?> – <?= e($ex['titel']) ?> · #<?= $ex['exemplar_id'] ?> · <?= anzeige($ex['verwendungsart']) ?> · <?= e($ex['standort']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <p id="auswahl-info">0 Exemplare ausgewählt</p>
        <button>Reservieren</button>
    </form>
</section>

<script>
// Zeigt live an, wie viele Exemplare ausgewählt sind
const liste = document.querySelector('select[name="exemplare[]"]');
const info = document.getElementById('auswahl-info');
liste.addEventListener('change', function () {
    info.textContent = liste.selectedOptions.length + ' Exemplar(e) ausgewählt';
});
</script>

<?php require __DIR__ . '/inc/footer.php'; ?>
