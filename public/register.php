<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
start_session();
$msg = null; $err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($username && $email && $pass) {
        if (Authenticator::register($username, $email, $pass)) {
            $msg = "Uspešna registracija.";
        } else {
            $err = "Registracija nije uspela.";
        }
    } else { $err = "Popunite sva polja."; }
}
include __DIR__ . '/top.php';
?>
<form method="post" class="card">
    <h2>Registracija</h2>
    <?php if ($msg): ?><div class="flash"><?php echo xss($msg); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="flash"><?php echo xss($err); ?></div><?php endif; ?>
    <label>Korisničko ime</label>
    <input type="text" name="username" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Lozinka</label>
    <input type="password" name="password" required>
    <div class="right">
        <input type="submit" value="Registruj se">
    </div>
</form>