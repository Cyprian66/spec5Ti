<?php require_once dirname(__FILE__).'/../config.php'; ?>
<!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <title>Kalkulator siły grawitacji</title>
</head>
<body>

<p>
    Zalogowany: <b><?php echo htmlspecialchars($_SESSION['login']); ?></b>
    (rola: <?php echo htmlspecialchars($_SESSION['role']); ?>)
    | <a href="<?php print(_APP_URL); ?>/index.php?logout=1">Wyloguj</a>
</p>

<h2>Kalkulator siły grawitacji</h2>

<form action="<?php print(_APP_URL); ?>/app/calc.php" method="get">

    <label for="id_m1">Masa pierwszego ciała (kg):</label>
    <input id="id_m1" type="number" step="any" name="m1"
           value="<?php echo htmlspecialchars((string)($form['m1'] ?? '')); ?>">
    <br><br>

    <label for="id_m2">Masa drugiego ciała (kg):</label>
    <input id="id_m2" type="number" step="any" name="m2"
           value="<?php echo htmlspecialchars((string)($form['m2'] ?? '')); ?>">
    <br><br>

    <label for="id_r">Odległość (m):</label>
    <input id="id_r" type="number" step="any" name="r"
           value="<?php echo htmlspecialchars((string)($form['r'] ?? '')); ?>">
    <br><br>

    <input type="submit" value="Oblicz siłę grawitacji">

</form>

<?php
if (!empty($messages)) {
    echo '<ol style="color:red;">';
    foreach ($messages as $msg) {
        echo '<li>' . htmlspecialchars($msg) . '</li>';
    }
    echo '</ol>';
}
?>

<?php if (isset($result)) { ?>
    <div style="margin:20px; padding:10px; background-color:#ff0; width:350px;">
        <?php echo 'Siła grawitacji: ' . sprintf('%.12e', $result) . ' N'; ?>
    </div>
<?php } ?>

</body>
</html>