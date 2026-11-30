<?php
require_once dirname(__FILE__).'/../config.php';

// weryfikacja sesji - bez logowania: przekierowanie
if (!isset($_SESSION['login'], $_SESSION['role'])) {
    header('Location: '._APP_URL.'/index.php');
    exit;
}

const GRAVITY_G  = 6.674e-11;
const MASS_LIMIT = 1000;   // powyżej tej masy (kg) obliczenia tylko dla roli admin

// 1. pobranie parametrów
function getParams(&$form) {
    $form['m1'] = $_REQUEST['m1'] ?? null;
    $form['m2'] = $_REQUEST['m2'] ?? null;
    $form['r']  = $_REQUEST['r']  ?? null;
}

// 2. walidacja; zwraca true, jeśli można liczyć
function validate(&$form, &$messages) {
    // pierwsze wejście na stronę, formularz jeszcze nie wysłany
    if ($form['m1'] === null && $form['m2'] === null && $form['r'] === null) {
        return false;
    }

    if ($form['m1'] === '' || $form['m2'] === '' || $form['r'] === '') {
        $messages[] = 'Podaj obie masy oraz odległość.';
        return false;
    }
    if (!is_numeric($form['m1']) || !is_numeric($form['m2']) || !is_numeric($form['r'])) {
        $messages[] = 'Wszystkie wartości muszą być liczbami.';
        return false;
    }
    if ($form['m1'] <= 0 || $form['m2'] <= 0 || $form['r'] <= 0) {
        $messages[] = 'Masy i odległość muszą być większe od zera.';
        return false;
    }

    // podział zadania wg roli
    $role = $_SESSION['role'];
    if ($role !== 'admin' && ((float)$form['m1'] > MASS_LIMIT || (float)$form['m2'] > MASS_LIMIT)) {
        $messages[] = 'Dla mas powyżej ' . MASS_LIMIT
                    . ' kg obliczenia może wykonać tylko administrator.';
        return false;
    }

    return true;
}

// 3. wykonanie zadania
function process(&$form) {
    $m1 = (float)$form['m1'];
    $m2 = (float)$form['m2'];
    $r  = (float)$form['r'];

    return GRAVITY_G * $m1 * $m2 / ($r * $r);
}

// --- część główna ---
$form = [];
$messages = [];
$result = null;

getParams($form);

if (validate($form, $messages)) {
    $result = process($form);
}

include dirname(__FILE__).'/calc_view.php';