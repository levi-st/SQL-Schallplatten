<?php
// Erwartet: $seitentitel (Text im Browser-Tab und als Überschrift)
$seitentitel = $seitentitel ?? "SPINNIN'";
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($seitentitel) ?> · SPINNIN'</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <strong>SPINNIN'</strong>
    <nav>
        <a href="index.php">Schallplatten</a> |
        <a href="platte_form.php">Neue Schallplatte</a> |
        <a href="reservierungen.php">Reservierungen</a> |
        <a href="kunden.php">Kunden</a> |
        <a href="auswertung.php">Auswertung</a>
    </nav>
</header>
<main>
<?php if (isset($_SESSION['meldung'])): ?>
    <p class="meldung-<?= e($_SESSION['meldung']['typ']) ?>"><?= e($_SESSION['meldung']['text']) ?></p>
    <?php unset($_SESSION['meldung']); ?>
<?php endif; ?>
