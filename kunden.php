<?php
require __DIR__ . '/inc/functions.php';

$fehler = [];
// > 0 = bestehenden Kunden bearbeiten (kommt über den Link "Bearbeiten" oder aus dem Formular)
$editId = (int)($_GET['edit'] ?? $_POST['kunde_id'] ?? 0);
$form = ['typ' => 'person', 'vorname' => '', 'nachname' => '', 'email' => '', 'telefon' => ''];

// Bestehenden Kunden ins Formular laden
if ($editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM kunde WHERE kunde_id = ?');
    $stmt->execute([$editId]);
    $k = $stmt->fetch();
    if ($k) {
        $form['typ']      = $k['vorname'] === null ? 'firma' : 'person';
        $form['vorname']  = $k['vorname'] ?? '';
        $form['nachname'] = $k['nachname'];
        $form['email']    = $k['email'];
        $form['telefon']  = $k['telefon'] ?? '';
    } else {
        $editId = 0;
    }
}

// ================= Aktionen =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'] ?? '';

    if ($aktion === 'loeschen') {
        try {
            // DELETE: klappt nur, wenn der Kunde keine Reservierungen hat (Fremdschlüssel)
            $stmt = $pdo->prepare('DELETE FROM kunde WHERE kunde_id = ?');
            $stmt->execute([(int)$_POST['kunde_id']]);
            meldung('Kunde gelöscht.');
        } catch (PDOException $f) {
            meldung('Löschen nicht möglich: Der Kunde hat Reservierungen.', 'fehler');
        }
        weiterleiten('kunden.php');
    }

    if ($aktion === 'speichern') {
        $form['typ']      = $_POST['typ'] ?? 'person';
        $form['vorname']  = trim($_POST['vorname'] ?? '');
        $form['nachname'] = trim($_POST['nachname'] ?? '');
        $form['email']    = trim($_POST['email'] ?? '');
        $form['telefon']  = trim($_POST['telefon'] ?? '');
        $istFirma = $form['typ'] === 'firma';

        if ($form['nachname'] === '') {
            $fehler[] = $istFirma ? 'Firmenname fehlt.' : 'Nachname fehlt.';
        }
        if (!$istFirma && $form['vorname'] === '') {
            $fehler[] = 'Vorname fehlt.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $fehler[] = 'Bitte eine gültige E-Mail-Adresse eingeben.';
        }

        if (count($fehler) === 0) {
            $vorname = $istFirma ? null : $form['vorname'];   // Firmen: Vorname bleibt NULL
            $telefon = $form['telefon'] !== '' ? $form['telefon'] : null;
            try {
                if ($editId > 0) {
                    $stmt = $pdo->prepare('UPDATE kunde SET vorname = ?, nachname = ?, email = ?, telefon = ? WHERE kunde_id = ?');
                    $stmt->execute([$vorname, $form['nachname'], $form['email'], $telefon, $editId]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO kunde (vorname, nachname, email, telefon) VALUES (?, ?, ?, ?)');
                    $stmt->execute([$vorname, $form['nachname'], $form['email'], $telefon]);
                }
                meldung('Kunde gespeichert.');
                weiterleiten('kunden.php');
            } catch (PDOException $f) {
                // Die Spalte email ist UNIQUE -> doppelte Adresse wird abgelehnt
                $fehler[] = 'Diese E-Mail-Adresse gibt es schon.';
            }
        }
    }
}

// ================= Liste: Kunden mit Anzahl Reservierungen (LEFT JOIN + GROUP BY) =================
$kunden = $pdo->query('SELECT k.kunde_id, k.vorname, k.nachname, k.email, k.telefon,
                              COUNT(r.reservierung_id) AS anzahl
                       FROM kunde k
                       LEFT JOIN reservierung r ON k.kunde_id = r.kunde_id
                       GROUP BY k.kunde_id, k.vorname, k.nachname, k.email, k.telefon
                       ORDER BY k.nachname, k.vorname')->fetchAll();

$seitentitel = 'Kunden';
require __DIR__ . '/inc/header.php';
?>

<h1>Kunden (<?= count($kunden) ?>)</h1>

<section>
    <div>
    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Typ</th><th>E-Mail</th><th>Telefon</th><th>Reservierungen</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($kunden as $k): ?>
            <tr>
                <td><?= $k['kunde_id'] ?></td>
                <td><?= e(kundenname($k)) ?></td>
                <td><?= $k['vorname'] === null ? 'Firma' : 'Privat' ?></td>
                <td><a href="mailto:<?= e($k['email']) ?>"><?= e($k['email']) ?></a></td>
                <td><?= $k['telefon'] !== null ? e($k['telefon']) : '–' ?></td>
                <td><?= $k['anzahl'] ?></td>
                <td>
                    <a href="kunden.php?edit=<?= $k['kunde_id'] ?>#formular">Bearbeiten</a>
                    <form method="post" class="inline loeschen-form">
                        <input type="hidden" name="aktion" value="loeschen">
                        <input type="hidden" name="kunde_id" value="<?= $k['kunde_id'] ?>">
                        <button title="Kunde löschen">✕</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>

<section id="formular">
    <h2><?= $editId > 0 ? 'Kunde bearbeiten' : 'Neuer Kunde' ?></h2>
    <?php foreach ($fehler as $f): ?>
        <div class="meldung-fehler"><?= e($f) ?></div>
    <?php endforeach; ?>
    <form method="post" action="kunden.php">
        <input type="hidden" name="aktion" value="speichern">
        <input type="hidden" name="kunde_id" value="<?= $editId ?>">
        <div>
            <label><input type="radio" name="typ" value="person" <?= $form['typ'] !== 'firma' ? 'checked' : '' ?>><span>Privatperson</span></label>
            <label><input type="radio" name="typ" value="firma" <?= $form['typ'] === 'firma' ? 'checked' : '' ?>><span>Firma</span></label>
        </div>
        <div>
            <label id="vorname-feld">Vorname <input type="text" name="vorname" value="<?= e($form['vorname']) ?>"></label>
            <label><span id="nachname-text">Nachname</span> <input type="text" name="nachname" value="<?= e($form['nachname']) ?>" required></label>
        </div>
        <div>
            <label>E-Mail <input type="email" name="email" value="<?= e($form['email']) ?>" required></label>
            <label>Telefon (optional) <input type="tel" name="telefon" value="<?= e($form['telefon']) ?>"></label>
        </div>
        <button>Speichern</button>
        <?php if ($editId > 0): ?><a href="kunden.php">Abbrechen</a><?php endif; ?>
    </form>
</section>

<script>
// Sicherheitsfrage vor dem Löschen
document.querySelectorAll('.loeschen-form').forEach(function (formular) {
    formular.addEventListener('submit', function (ereignis) {
        if (!confirm('Kunde wirklich löschen?')) {
            ereignis.preventDefault();
        }
    });
});

// Firmen haben keinen Vornamen: Feld ausblenden und "Nachname" in "Firmenname" umbenennen
function typUmschalten() {
    const istFirma = document.querySelector('input[name="typ"]:checked').value === 'firma';
    document.getElementById('vorname-feld').style.display = istFirma ? 'none' : '';
    document.getElementById('nachname-text').textContent = istFirma ? 'Firmenname' : 'Nachname';
}
document.querySelectorAll('input[name="typ"]').forEach(function (radio) {
    radio.addEventListener('change', typUmschalten);
});
typUmschalten();
</script>

<?php require __DIR__ . '/inc/footer.php'; ?>
