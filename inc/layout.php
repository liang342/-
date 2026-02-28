<?php
function render_header(string $title, array $config): void
{
    $user = current_user();
    ?>
    <!doctype html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title) ?> - <?= htmlspecialchars($config['site_name']) ?></title>
        <link rel="stylesheet" href="/site-assets/style.css">
    </head>
    <body>
    <header class="container nav">
        <a class="logo" href="/index.php"><?= htmlspecialchars($config['site_name']) ?></a>
        <nav class="nav-links">
            <a href="/index.php">首页</a>
            <a href="/blog.php">Blog</a>
            <?php if ($user): ?>
                <a href="/admin.php">写文章</a>
                <a href="/logout.php">退出(<?= htmlspecialchars($user['username']) ?>)</a>
            <?php else: ?>
                <a href="/login.php">登录</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
    <?php
}

function render_footer(): void
{
    ?>
    </main>
    <footer class="footer">© <?= date('Y') ?> 焕新个人站 · 轻量 PHP + MySQL Blog</footer>
    </body>
    </html>
    <?php
}
