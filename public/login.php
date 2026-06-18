<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
start_session();
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (Authenticator::login($email, $pass)) {
        redirect(url('index.php'));
    } else {
        $error = "Pogrešan email ili lozinka.";
    }
}
include __DIR__ . '/top.php';
?>
<form method="post" class="card">
    <h2>Prijava</h2>
    <?php if ($error): ?><div class="flash"><?php echo xss($error); ?></div><?php endif; ?>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Lozinka</label>
    <input type="password" name="password" required>
    <div class="right">
        <input type="submit" value="Prijavi se">
    </div>
</form>