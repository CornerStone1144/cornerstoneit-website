<?php 
declare(strict_types=1);
session_start();

$cfg = require __DIR__ . '/../config.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = trim((string)($_POST['user'] ?? ''));
    $pass = (string)($_POST['pass'] ?? '');

    $cfgUser = (string)($cfg['admin_user'] ?? '');
    $cfgHash = (string)($cfg['admin_pass_hash'] ?? '');

    if ($cfgUser === '' || $cfgHash === '') {
        $error = 'Admin credentials not configured.';
    } elseif (
        hash_equals($cfgUser, $user) &&
        password_verify($pass, $cfgHash)
    ) {
        $_SESSION['admin_authed'] = true;
        header('Location: /admin/index.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login</title>

<link rel="stylesheet" href="/assets/admin.css?v=1">


</head>
<body>
<div class="card">
<h2>Admin Login</h2>

<?php if ($error): ?>
<div class="err"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
<input name="user" placeholder="Username" required>
<input name="pass" type="password" placeholder="Password" required>
<button type="submit">Sign in</button>
</form>
</div>
</body>
</html>
