<?php
session_start();

$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    echo '请先复制 inc/config.sample.php 为 inc/config.php 并填写数据库配置。';
    exit;
}

$config = require $configPath;
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
$db = connect_db($config);
