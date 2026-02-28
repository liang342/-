<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare('SELECT id, username, password_hash FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
        ];
        header('Location: /admin.php');
        exit;
    }

    $error = '用户名或密码错误。';
}

render_header('登录', $config);
?>
<h1>后台登录</h1>
<form class="form" method="post">
    <?php if ($error): ?><p class="notice"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <label>用户名</label>
    <input name="username" required>

    <label>密码</label>
    <input type="password" name="password" required>

    <button class="btn primary" type="submit">登录</button>
</form>
<?php render_footer(); ?>
