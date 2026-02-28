# 虚拟主机部署与数据库配置指南

## 1) 上传文件
将站点文件上传到虚拟主机的网站根目录（如 `public_html`），并确保 PHP 版本 >= 8.0。

## 2) 创建数据库与账号
在虚拟主机面板（宝塔/cPanel/Plesk）中：

1. 新建数据库（例如：`personal_site`）
2. 新建数据库用户（例如：`site_user`）
3. 给用户分配该数据库的全部权限

## 3) 导入表结构
- 打开 phpMyAdmin，选择数据库后导入 `database.sql`。
- 或使用命令行：

```bash
mysql -h 127.0.0.1 -u site_user -p personal_site < database.sql
```

> `database.sql` 里管理员密码使用了占位符。你需要先生成哈希并替换：

```bash
php -r "echo password_hash('请改成强密码', PASSWORD_DEFAULT), PHP_EOL;"
```

## 4) 填写站点配置
复制 `inc/config.sample.php` 为 `inc/config.php`，并填写真实数据库信息：

```php
<?php
return [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_name' => 'personal_site',
    'db_user' => 'site_user',
    'db_pass' => '你的数据库密码',
    'site_name' => '你的站点名',
];
```

## 5) 访问与登录
- 首页：`/index.php`
- Blog 列表：`/blog.php`
- 后台登录：`/login.php`
- 登录后可进入 `/admin.php` 发布文章。

## 6) 安全建议
- 将管理员用户名改成非 `admin`。
- 使用高强度密码。
- 为虚拟主机开启 HTTPS。
- 定期导出数据库备份。


## 本地调试（可选）
如果你只想在本机快速预览，也可以在 `inc/config.php` 中使用 `sqlite`。线上虚拟主机依然建议 MySQL。
