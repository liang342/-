<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $db->prepare('SELECT title, body, created_at FROM posts WHERE id = :id');
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    render_header('未找到文章', $config);
    echo '<p class="card">文章不存在。</p>';
    render_footer();
    exit;
}

render_header($post['title'], $config);
?>
<article class="card">
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <small><?= htmlspecialchars($post['created_at']) ?></small>
    <p><?= nl2br(htmlspecialchars($post['body'])) ?></p>
</article>
<?php render_footer(); ?>
