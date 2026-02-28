<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$stmt = $db->query('SELECT id, title, excerpt, created_at FROM posts ORDER BY created_at DESC LIMIT 3');
$latestPosts = $stmt->fetchAll();

render_header('首页', $config);
?>
<section class="hero">
    <h1>你的网站已经焕然一新 ✨</h1>
    <p>新版本采用深色科技风视觉，支持响应式展示，并内置个人 Blog 系统。你可以通过登录后台发布文章，首页会自动展示最新内容。</p>
    <div>
        <a class="btn primary" href="/blog.php">进入 Blog</a>
        <a class="btn" href="/login.php">后台登录</a>
    </div>
</section>

<section>
    <h2 class="section-title">核心升级</h2>
    <div class="grid">
        <article class="card"><h3>全新 UI</h3><p>重做了页面结构、配色与排版，风格更现代，移动端体验更清晰。</p></article>
        <article class="card"><h3>Blog 功能</h3><p>支持文章列表、详情页和发布时间展示，适合记录作品和日常。</p></article>
        <article class="card"><h3>登录保护</h3><p>只有登录后才可进入管理页发布文章，防止游客随意写入内容。</p></article>
    </div>
</section>

<section>
    <h2 class="section-title">最新文章</h2>
    <?php if (!$latestPosts): ?>
        <p class="card">还没有文章，去后台发布第一篇吧。</p>
    <?php else: ?>
        <?php foreach ($latestPosts as $post): ?>
            <article class="card post">
                <h3><a href="/post.php?id=<?= (int)$post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></h3>
                <small><?= htmlspecialchars($post['created_at']) ?></small>
                <p><?= htmlspecialchars($post['excerpt']) ?></p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
