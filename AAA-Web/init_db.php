<?php
include 'db.php';

try {
    $sql = file_get_contents('users.sql');
    $conn->exec($sql);
    echo "Database initialized successfully.\n";
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>