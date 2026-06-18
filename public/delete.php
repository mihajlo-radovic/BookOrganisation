<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
require_once __DIR__ . '/../lib/Repository.php';
$user = Authenticator::requireLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        Repository::delete($id, $user['id']);
    }
}
redirect(url('library.php'));