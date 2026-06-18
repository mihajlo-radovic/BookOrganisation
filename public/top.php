<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
start_session();
$theme = $_COOKIE['theme'] ?? 'light';
$user = Authenticator::user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizator knjiga</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="theme-<?php echo xss($theme); ?>">
<header class="bar">
    <h1>Organizator knjiga</h1>
    <nav>
        <a href="<?php echo url('index.php'); ?>">Početna</a>
        <?php if ($user): ?>
            <a href="<?php echo url('add.php'); ?>">Dodaj knjigu</a>
            <a href="<?php echo url('library.php'); ?>">Moje knjige (<?php echo xss($user['username']); ?>)</a>
            <a href="<?php echo url('logout.php'); ?>">Odjava</a>
        <?php else: ?>
            <a href="<?php echo url('login.php'); ?>">Prijava</a>
            <a href="<?php echo url('register.php'); ?>">Registracija</a>
        <?php endif; ?>
        · Tema:
        <a href="<?php echo url('theme.php?set=light'); ?>">Svetla</a> /
        <a href="<?php echo url('theme.php?set=dark'); ?>">Tamna</a>
    </nav>
</header>