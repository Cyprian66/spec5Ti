<?php
require_once dirname(__FILE__).'/config.php';

// wylogowanie: index.php?logout=1
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: '._APP_URL.'/index.php');
    exit;
}

// już zalogowany - od razu do kalkulatora
if (isset($_SESSION['login'], $_SESSION['role'])) {
    header('Location: '._APP_URL.'/app/calc.php');
    exit;
}

// 1. pobranie parametrów
function getParamsLogin(&$form) {
    $form['login'] = $_REQUEST['login'] ?? null;
    $form['pass']  = $_REQUEST['pass']  ?? null;
}

// 2. walidacja; zwraca true, jeśli dane poprawne
function validateLogin(&$form, &$messages) {
    // pierwsze wejście na stronę
    if ($form['login'] === null && $form['pass'] === null) {
        return false;
    }

    if ($form['login'] === '') {
        $messages[] = 'Nie podano loginu.';
    }
    if ($form['pass'] === '') {
        $messages[] = 'Nie podano hasła.';
    }
    if (!empty($messages)) {
        return false;
    }

    // użytkownicy: login => [hasło, rola]
    $users = [
        'admin' => ['admin', 'admin'],
        'user'  => ['user',  'user'],
    ];

    if (isset($users[$form['login']]) && $users[$form['login']][0] === $form['pass']) {
        $_SESSION['login'] = $form['login'];
        $_SESSION['role']  = $users[$form['login']][1];
        return true;
    }

    $messages[] = 'Niepoprawny login lub hasło.';
    return false;
}

// --- część główna ---
$form = [];
$messages = [];

getParamsLogin($form);

if (validateLogin($form, $messages)) {
    header('Location: '._APP_URL.'/app/calc.php');
    exit;
}
?>
<!DOCTYPE HTML>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <title>Logowanie</title>
</head>
<body>

<h2>Logowanie</h2>

<form action="<?php print(_APP_URL); ?>/index.php" method="post">
    <label for="id_login">Login:</label>
    <input id="id_login" type="text" name="login"
           value="<?php echo htmlspecialchars((string)($form['login'] ?? '')); ?>">
    <br><br>
    <label for="id_pass">Hasło:</label>
    <input id="id_pass" type="password" name="pass">
    <br><br>
    <input type="submit" value="Zaloguj">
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

</body>
</html>