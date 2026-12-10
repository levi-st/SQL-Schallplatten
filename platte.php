<?php
require __DIR__ . '/inc/functions.php';

$id = (int)($_GET['id'] ?? 0);

// ================= Aktionen (Formulare senden per POST) =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion    = $_POST['aktion'] ?? '';
    $exemplarId = (int)($_POST['exemplar_id'] ?? 0);

    try {
        if ($aktion === 'exemplar_neu') {
            // INSERT: neues Exemplar dieser Platte
            $art      = $_POST['verwendungsart'] ?? '';
            $zustand  = $_POST['zustand'] ?? '';
            $standort = (int)($_POST['standort_id'] ?? 0);
            $preis    = str_replace(',', '.', trim($_POST['verkaufspreis'] ?? ''));

            if (!in_array($art, $VERWENDUNGSARTEN, true) || !in_array($zustand, $ZUSTAENDE, true) || $standort < 1) {
                meldung('Bitte Verwendungsart, Zustand und Standort wählen.', 'fehler');
            } elseif ($art === 'verkauf' && (!is_numeric($preis) || $preis <= 0)) {
                meldung('Verkaufs-Exemplare brauchen einen gültigen Preis, z. B. 34.90.', 'fehler');
            } else {
                if ($art === 'verleih') {
                    $preis = null;   // Verleih-Exemplare haben keinen Verkaufspreis
                }
                $stmt = $pdo->prepare('INSERT INTO exemplar (verwendungsart, zustand, verkaufspreis, schallplatte_id, standort_id)
                                       VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$art, $zustand, $preis, $id, $standort]);
                meldung('Exemplar hinzugefügt.');
            }
        }

        if ($aktion === 'preis') {
            // UPDATE: Preis eines Verkaufs-Exemplars ändern
            $preis = str_replace(',', '.', trim($_POST['verkaufspreis'] ?? ''));
            if (!is_numeric($preis) || $preis <= 0) {
                meldung('Ungültiger Preis.', 'fehler');
            } else {
                $stmt = $pdo->prepare("UPDATE exemplar SET verkaufspreis = ?
                                       WHERE exemplar_id = ? AND verwendungsart = 'verkauf'");
                $stmt->execute([$preis, $exemplarId]);
                meldung('Preis geändert.');
            }
        }

        if ($aktion === 'verkaufen') {
            // UPDATE: Exemplar direkt im Laden verkauft
            $stmt = $pdo->prepare("UPDATE exemplar SET status = 'verkauft'
                                   WHERE exemplar_id = ? AND status = 'verfuegbar' AND verwendungsart = 'verkauf'");
            $stmt->execute([$exemplarId]);
            meldung('Exemplar als verkauft markiert.');
        }

        if ($aktion === 'exemplar_loeschen') {
            // DELETE: Exemplar löschen (klappt nicht, wenn es Reservierungen dazu gibt)
            $stmt = $pdo->prepare('DELETE FROM exemplar WHERE exemplar_id = ?');
            $stmt->execute([$exemplarId]);
            meldung('Exemplar gelöscht.');
        }

        if ($aktion === 'platte_loeschen') {
            // Bildname merken, damit wir die Datei nach dem Löschen entfernen können
            $stmt = $pdo->prepare('SELECT bild_url FROM schallplatte WHERE schallplatte_id = ?');
            $stmt->execute([$id]);
            $bild = $stmt->fetchColumn();

            // DELETE: Platte löschen. Genre-Zuordnungen verschwinden per ON DELETE CASCADE.
            $stmt = $pdo->prepare('DELETE FROM schallplatte WHERE schallplatte_id = ?');
            $stmt->execute([$id]);
            bild_loeschen($bild);
            meldung('Platte gelöscht.');
            weiterleiten('index.php');
        }
    } catch (PDOException $fehler) {
        // Fehlercode 23000 = ein Fremdschlüssel verhindert das Löschen
        if ($fehler->getCode() === '23000') {
            meldung('Löschen nicht möglich: Der Datensatz wird noch verwendet (Exemplare bzw. Reservierungen).', 'fehler');
        } else {
            meldung('Datenbankfehler: ' . $fehler->getMessage(), 'fehler');
        }
    }
    weiterleiten('platte.php?id=' . $id);
}

// ================= Daten laden =================
// Platte mit Künstler (JOIN)
$stmt = $pdo->prepare('SELECT s.*, k.name AS kuenstler, k.herkunftsland
                       FROM schallplatte s
                       JOIN kuenstler k ON s.kuenstler_id = k.kuenstler_id
                       WHERE s.schallplatte_id = ?');
$stmt->execute([$id]);
$platte = $stmt->fetch();

if (!$platte) {
    meldung('Diese Platte gibt es nicht.', 'fehler');
    weiterleiten('index.php');
}

// Genres der Platte (JOIN über die Zwischentabelle)
$stmt = $pdo->prepare('SELECT g.bezeichnung
                       FROM schallplatte_genre sg
                       JOIN genre g ON sg.genre_id = g.genre_id
                       WHERE sg.schallplatte_id = ?
                       ORDER BY g.bezeichnung');
$stmt->execute([$id]);
$genres = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Exemplare mit Standortname (JOIN)
$stmt = $pdo->prepare('SELECT e.*, st.name AS standort
                       FROM exemplar e
                       JOIN standort st ON e.standort_id = st.standort_id
                       WHERE e.schallplatte_id = ?
                       ORDER BY e.standort_id, e.verwendungsart, e.exemplar_id');
$stmt->execute([$id]);
$exemplare = $stmt->fetchAll();

$standorte = $pdo->query('SELECT standort_id, name FROM standort ORDER BY standort_id')->fetchAll();

$seitentitel = $platte['titel'];
require __DIR__ . '/inc/header.php';
?>

<p><a href="index.php">← zurück zur Liste</a></p>

<h1><?= e($platte['titel']) ?></h1>

<table>
    <tr><th>Cover</th><td>
        <?php if ($platte['bild_url']): ?>
            <img src="<?= e(bild_pfad($platte['bild_url'])) ?>" alt="Cover von <?= e($platte['titel']) ?>" style="max-width: 150px">
        <?php else: ?>
            kein Bild
        <?php endif; ?>
    </td></tr>
    <tr><th>Künstler</th><td><?= e($platte['kuenstler']) ?> (<?= e($platte['herkunftsland']) ?>)</td></tr>
    <tr><th>Jahr</th><td><?= e($platte['erscheinungsjahr']) ?></td></tr>
    <tr><th>Genres</th><td><?= e(implode(', ', $genres)) ?></td></tr>
    <tr><th>Beschreibung</th><td><?= e($platte['beschreibung']) ?></td></tr>
</table>

<p>
    <a href="platte_form.php?id=<?= $id ?>">Schallplatte bearbeiten</a>
</p>
<form method="post" class="loeschen-form">
    <input type="hidden" name="aktion" value="platte_loeschen">
    <button>Schallplatte löschen</button>
</form>

<h2>Exemplare (<?= count($exemplare) ?>)</h2>
<?php if (count($exemplare) === 0): ?>
    <p>Noch keine Exemplare.</p>
<?php else: ?>
<table>
    <tr><th>ID</th><th>Standort</th><th>Verwendung</th><th>Zustand</th><th>Preis (CHF)</th><th>Status</th><th>Aktionen</th></tr>
    <?php foreach ($exemplare as $ex): ?>
        <tr>
            <td><?= $ex['exemplar_id'] ?></td>
            <td><?= e($ex['standort']) ?></td>
            <td><?= anzeige($ex['verwendungsart']) ?></td>
            <td><?= e($ex['zustand']) ?></td>
            <td>
                <?php if ($ex['verwendungsart'] === 'verkauf' && $ex['status'] === 'verfuegbar'): ?>
                    <form method="post" class="inline">
                        <input type="hidden" name="aktion" value="preis">
                        <input type="hidden" name="exemplar_id" value="<?= $ex['exemplar_id'] ?>">
                        <input type="text" name="verkaufspreis" value="<?= e($ex['verkaufspreis']) ?>" size="6" aria-label="Preis">
                        <button>Preis speichern</button>
                    </form>
                <?php else: ?>
                    <?= chf($ex['verkaufspreis']) ?>
                <?php endif; ?>
            </td>
            <td><?= anzeige($ex['status']) ?></td>
            <td>
                <?php if ($ex['status'] === 'verfuegbar' && $ex['verwendungsart'] === 'verkauf'): ?>
                    <form method="post" class="inline">
                        <input type="hidden" name="aktion" value="verkaufen">
                        <input type="hidden" name="exemplar_id" value="<?= $ex['exemplar_id'] ?>">
                        <button>Verkaufen</button>
                    </form>
                <?php endif; ?>
                <form method="post" class="inline loeschen-form">
                    <input type="hidden" name="aktion" value="exemplar_loeschen">
                    <input type="hidden" name="exemplar_id" value="<?= $ex['exemplar_id'] ?>">
                    <button>Löschen</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<h2>Exemplar hinzufügen</h2>
<form method="post">
    <input type="hidden" name="aktion" value="exemplar_neu">
    <label>Verwendung
        <select name="verwendungsart" id="verwendungsart">
            <?php foreach ($VERWENDUNGSARTEN as $v): ?>
                <option value="<?= $v ?>"><?= anzeige($v) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Zustand
        <select name="zustand">
            <?php foreach ($ZUSTAENDE as $z): ?>
                <option value="<?= e($z) ?>"><?= e($z) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Standort
        <select name="standort_id">
            <?php foreach ($standorte as $s): ?>
                <option value="<?= $s['standort_id'] ?>"><?= e($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label id="preis-feld">Preis (CHF)
        <input type="text" name="verkaufspreis" placeholder="34.90">
    </label>
    <button>Hinzufügen</button>
</form>

<script>
// JavaScript 1: Sicherheitsfrage vor jedem Löschen
document.querySelectorAll('.loeschen-form').forEach(function (formular) {
    formular.addEventListener('submit', function (ereignis) {
        if (!confirm('Wirklich löschen?')) {
            ereignis.preventDefault();   // Abbrechen: Formular wird nicht gesendet
        }
    });
});

// JavaScript 2: Preisfeld nur anzeigen, wenn "Verkauf" gewählt ist
const auswahl = document.getElementById('verwendungsart');
const preisFeld = document.getElementById('preis-feld');
function preisUmschalten() {
    preisFeld.style.display = auswahl.value === 'verkauf' ? '' : 'none';
}
auswahl.addEventListener('change', preisUmschalten);
preisUmschalten();
</script>

<?php require __DIR__ . '/inc/footer.php'; ?>
