<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthService(new UserRepository());
    $user = $auth->authenticate($_POST['email'] ?? '', $_POST['password'] ?? '');

    if ($user !== null) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'        => $user['id'],
            'firstname' => $user['firstname'],
            'lastname'  => $user['lastname'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];
        header('Location: /index.php');
        exit;
    }

    $error = 'Identifiants invalides.';
}
?>
<form method="POST">
    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Connexion</button>
</form>