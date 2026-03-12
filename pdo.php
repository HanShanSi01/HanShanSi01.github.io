<?php
$sqlname = getenv('DB_USER');
$sqlpass = getenv('DB_PASS');
$dbhost = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'game';

if (!$sqlname || !$sqlpass) {
    die("请配置环境变量 DB_USER 和 DB_PASS，或创建 .env 文件");
}

try {
    $dsn="mysql:host=$dbhost;dbname=$dbname;";
    $dblj = new PDO($dsn,$sqlname,$sqlpass,array(
        PDO::ATTR_PERSISTENT=>true,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ));
    $dblj->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $dblj->query("SET NAMES utf8mb4");
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}
?>