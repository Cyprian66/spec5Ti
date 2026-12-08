<?php
include _ROOT_PATH.'/templates/header.php';
?>

<section class="app-box">
    <h2>Logowanie</h2>

    <form action="<?php echo _APP_URL; ?>/index.php" method="post">
        <div class="field">
            <label for="id_login">Login</label>
            <input id="id_login" type="text" name="login"
                   value="<?php echo htmlspecialchars((string)($form['login'] ?? '')); ?>">
        </div>
        <div class="field">
            <label for="id_pass">Hasło</label>
            <input id="id_pass" type="password" name="pass">
        </div>
        <ul class="actions">
            <li><input type="submit" value="Zaloguj" class="primary"></li>
        </ul>
    </form>

    <?php if (!empty($messages)) { ?>
        <ol class="app-messages">
            <?php foreach ($messages as $msg) { ?>
                <li><?php echo htmlspecialchars($msg); ?></li>
            <?php } ?>
        </ol>
    <?php } ?>
</section>

<?php
include _ROOT_PATH.'/templates/footer.php';
