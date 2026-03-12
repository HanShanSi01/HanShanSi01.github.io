<?php
include 'pdo.php';

try {
    // 查询userinfo表的所有记录
    $sql = "SELECT * FROM userinfo";
    $stmt = $dblj->query($sql);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>用户信息表 (userinfo)</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>ID</th><th>用户名</th><th>密码</th><th>Token</th></tr>";
    
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['username']}</td>";
        echo "<td>{$user['userpass']}</td>";
        echo "<td>{$user['token']}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>