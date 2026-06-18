<?php
require_once __DIR__ . '/../lib/helpers.php';
$set = $_GET['set'] ?? 'light';
if (!in_array($set, ['light','dark'], true)) { $set = 'light'; }
set_cookie('theme', $set);
$back = $_SERVER['HTTP_REFERER'] ?? url('index.php');
redirect($back);