<?php
include 'db.php';

try {
    // 1. Remove duplicate users, keeping the one with the most recent login or lowest ID if null
    // We want to keep ID 1 if it works (it logged in).
    // Let's delete users that are not the 'primary' for their username
    $sql_clean = "
        DELETE u1 FROM users u1
        INNER JOIN users u2 
        WHERE u1.id > u2.id AND u1.username = u2.username;
    ";
    $conn->exec($sql_clean);
    echo "Removed duplicate users.\n";

    // 2. Add UNIQUE constraint to username
    // We check if index exists first or just try-catch
    try {
        $conn->exec("ALTER TABLE users ADD UNIQUE (username)");
        echo "Added UNIQUE constraint to username.\n";
    } catch (Exception $e) {
        echo "UNIQUE constraint might already exist: " . $e->getMessage() . "\n";
    }

    echo "Database repair complete.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>