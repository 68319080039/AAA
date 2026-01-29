<?php
include 'db.php';
include 'functions.php';

requireAdmin();
$user = $_SESSION['user'];

$stmt = $conn->query("SELECT l.*, u.username FROM logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 50");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - AAA System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="glass-panel sidebar">
            <h3>AAA System</h3>
            <nav>
                <a href="dashboard.php" class="menu-link">Dashboard</a>
                <a href="admin_users.php" class="menu-link">User Management</a>
                <a href="admin_logs.php" class="menu-link active">Activity Logs</a>
                <a href="logout.php" class="menu-link logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="glass-panel main-content">
            <div class="header">
                <h1>System Activity Logs</h1>
            </div>

            <div class="glass-panel" style="padding: 1rem;">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date/Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Details</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td>#
                                        <?= $log['id'] ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($log['created_at']) ?>
                                    </td>
                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($log['username'] ?? 'System') ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($log['action']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($log['details']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($log['ip_address']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>