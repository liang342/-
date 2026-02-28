<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
require_login();

$ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $body = trim($_POST['body'] ?? '');

    if ($title && $excerpt && $body) {
        $stmt = $db->prepare('INSERT INTO posts (title, excerpt, body, author_id) VALUES (:title, :excerpt, :body, :author_id)');
        $stmt->execute([
            'title' => $title,
            'excerpt' => $excerpt,
            'body' => $body,
            'author_id' => current_user()['id'],
        ]);
        $ok = '发布成功！';
    }
}

render_header('写文章', $config);
?>
<h1>发布新文章</h1>
<form class="form" method="post">
    <?php if ($ok): ?><p><?= htmlspecialchars($ok) ?></p><?php endif; ?>
    <label>标题</label>
    <input name="title" required maxlength="150">

    <label>摘要</label>
    <input name="excerpt" required maxlength="255">

    <label>正文</label>
    <textarea name="body" required></textarea>

    <button class="btn primary" type="submit">发布文章</button>
</form>
<?php render_footer(); ?>
