<?php
require_once dirname(__FILE__).'/../config.php';

// Pobranie parametrów
$m1 = $_REQUEST['m1'] ?? '';
$m2 = $_REQUEST['m2'] ?? '';
$r = $_REQUEST['r'] ?? '';

$messages = [];

// Walidacja danych
if ($m1 === '' || $m2 === '' || $r === '') {
    $messages[] = 'Podaj obie masy oraz odległość.';
} elseif (!is_numeric($m1) || !is_numeric($m2) || !is_numeric($r)) {
    $messages[] = 'Wszystkie wartości muszą być liczbami.';
} elseif ($m1 <= 0 || $m2 <= 0 || $r <= 0) {
    $messages[] = 'Masy i odległość muszą być większe od zera.';
}

// Obliczenie siły grawitacji
if (empty($messages)) {
    $G = 6.674e-11;

    $m1 = (float)$m1;
    $m2 = (float)$m2;
    $r = (float)$r;

    $result = $G * $m1 * $m2 / ($r * $r);
}

include 'calc_view.php';