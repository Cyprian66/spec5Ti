<?php
$page_title = $page_title ?? 'Strona';
$is_logged = isset($_SESSION['login'], $_SESSION['role']);
?>
<!DOCTYPE HTML>
<html lang="pl">
<head>
    <title><?php echo htmlspecialchars($page_title); ?> | Kalkulator grawitacji</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <link rel="stylesheet" href="<?php echo _APP_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo _APP_URL; ?>/assets/css/app.css">
    <noscript><link rel="stylesheet" href="<?php echo _APP_URL; ?>/assets/css/noscript.css"></noscript>
</head>
<body class="is-preload">
    <div id="wrapper">
        <header id="header">
            <h1>
                <a href="<?php echo _APP_URL; ?>/index.php"><strong>Grawitacja</strong> kalkulator</a>
                <span class="page-title"> / <?php echo htmlspecialchars($page_title); ?></span>
            </h1>
            <nav>
                <ul>
                    <?php if ($is_logged) { ?>
                    <li>
                        <a href="<?php echo _APP_URL; ?>/index.php?logout=1" class="icon solid fa-sign-out-alt">
                            Wyloguj (<?php echo htmlspecialchars($_SESSION['login']); ?>)
                        </a>
                    </li>
                    <?php } ?>
                    <li><a href="#footer" class="icon solid fa-info-circle">O aplikacji</a></li>
                </ul>
            </nav>
        </header>
        <div id="main" class="app-main">
