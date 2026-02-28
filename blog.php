<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$stmt = $db->query('SELECT id, title, excerpt, created_at FROM posts ORDER BY created_at DESC');
$posts = $stmt->fetchAll();

render_header('Blog', $config);
?>
<h1>个人 Blog</h1>
<p>这里展示全部文章，点击标题查看详情。</p>

<?php if (!$posts): ?>
    <p class="card">暂无文章内容。</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <article class="card post">
            <h3><a href="/post.php?id=<?= (int)$post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></h3>
            <small><?= htmlspecialchars($post['created_at']) ?></small>
            <p><?= htmlspecialchars($post['excerpt']) ?></p>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
<?php render_footer(); ?>
