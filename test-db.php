
<?php

require_once 'config/database.php';

try {

    $stmt = $pdo->query("SHOW TABLES");

    $tables = $stmt->fetchAll();

    echo "<h2>Danh sách bảng trong database</h2>";

    foreach ($tables as $table) {

        echo htmlspecialchars(
            array_values($table)[0]
        ) . "<br>";

    }

} catch (PDOException $e) {

    echo "Lỗi: " . $e->getMessage();

}

?>
