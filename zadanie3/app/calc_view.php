<?php
include _ROOT_PATH.'/templates/header.php';
?>

<section class="app-box">
    <p class="app-user">
        Zalogowany: <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong>
        (rola: <?php echo htmlspecialchars($_SESSION['role']); ?>)
    </p>

    <h2>Kalkulator siły grawitacji</h2>

    <form action="<?php echo _APP_URL; ?>/app/calc.php" method="get">
        <div class="field">
            <label for="id_m1">Masa pierwszego ciała (kg)</label>
            <input id="id_m1" type="number" step="any" name="m1"
                   value="<?php echo htmlspecialchars((string)($form['m1'] ?? '')); ?>">
        </div>
        <div class="field">
            <label for="id_m2">Masa drugiego ciała (kg)</label>
            <input id="id_m2" type="number" step="any" name="m2"
                   value="<?php echo htmlspecialchars((string)($form['m2'] ?? '')); ?>">
        </div>
        <div class="field">
            <label for="id_r">Odległość (m)</label>
            <input id="id_r" type="number" step="any" name="r"
                   value="<?php echo htmlspecialchars((string)($form['r'] ?? '')); ?>">
        </div>
        <ul class="actions">
            <li><input type="submit" value="Oblicz siłę grawitacji" class="primary"></li>
        </ul>
    </form>

    <?php if (!empty($messages)) { ?>
        <ol class="app-messages">
            <?php foreach ($messages as $msg) { ?>
                <li><?php echo htmlspecialchars($msg); ?></li>
            <?php } ?>
        </ol>
    <?php } ?>

    <?php if (isset($result)) { ?>
        <div class="app-result">
            <?php echo 'Siła grawitacji: ' . sprintf('%.12e', $result) . ' N'; ?>
        </div>
    <?php } ?>
</section>

<?php
include _ROOT_PATH.'/templates/footer.php';
