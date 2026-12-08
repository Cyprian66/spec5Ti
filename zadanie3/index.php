<?php
require_once dirname(__FILE__).'/config.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: '._APP_URL.'/index.php');
    exit;
}

if (isset($_SESSION['login'], $_SESSION['role'])) {
    header('Location: '._APP_URL.'/app/calc.php');
    exit;
}

function getParamsLogin(&$form) {
    $form['login'] = $_REQUEST['login'] ?? null;
    $form['pass']  = $_REQUEST['pass']  ?? null;
}

function validateLogin(&$form, &$messages) {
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

$form = [];
$messages = [];

getParamsLogin($form);

if (validateLogin($form, $messages)) {
    header('Location: '._APP_URL.'/app/calc.php');
    exit;
}

$page_title = 'Logowanie';

include _ROOT_PATH.'/login_view.php';
