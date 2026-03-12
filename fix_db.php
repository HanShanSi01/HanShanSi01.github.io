<?php
require_once 'pdo.php';

// 检查game1表是否存在umaxexp列
$check_column = $dblj->query("SHOW COLUMNS FROM game1 LIKE 'umaxexp'");
$column_exists = $check_column->rowCount() > 0;

if (!$column_exists) {
    // 添加umaxexp列
    $sql = "ALTER TABLE game1 ADD COLUMN umaxexp INT DEFAULT 1000";
    $dblj->exec($sql);
    echo "已添加umaxexp列到game1表";
} else {
    echo "umaxexp列已存在";
}

// 检查所有玩家记录是否有umaxexp值
$sql = "UPDATE game1 SET umaxexp = 1000 WHERE umaxexp IS NULL";
$dblj->exec($sql);
echo "\n已更新所有玩家的umaxexp值";
?>