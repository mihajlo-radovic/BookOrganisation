<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
require_once __DIR__ . '/../lib/Repository.php';
$user = Authenticator::requireLogin();
$msg = null; $err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'author' => trim($_POST['author'] ?? ''),
        'year' => trim($_POST['year'] ?? ''),
        'cover_url' => trim($_POST['cover_url'] ?? '')
    ];
    if ($data['title'] && $data['author']) {
        if (Repository::create($data, $user['id'])) {
            $msg = "Knjiga je dodata.";
        } else {
            $err = "Greška prilikom dodavanja.";
        }
    } else { 
        $err = "Naslov i autor su obavezni."; 
    }
}
include __DIR__ . '/top.php';
?>
<form method="post" class="card">
    <h2>Dodaj knjigu</h2>
    <?php if ($msg): ?><div class="flash"><?php echo xss($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="flash"><?php echo xss($err); ?></div><?php endif; ?>
    <label>Naslov *</label>
    <input type="text" name="title" required>
    <label>Autor *</label>
    <input type="text" name="author" required>
    <div class="row">
        <div>
            <label>Godina</label>
            <input type="number" name="year" min="0" max="2025">
        </div>
    </div>
    <label>URL slike</label>
    <input type="text" name="cover_url" placeholder="Unesite link slike">
    <div class="right">
        <input type="submit" value="Sačuvaj">
    </div>
</form>