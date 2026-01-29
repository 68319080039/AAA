<?php
include 'db.php';
include 'functions.php';

requireLogin();
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AAA System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="glass-panel sidebar">
            <h3>AAA System</h3>
            <span style="color: var(--text-muted); font-size: 0.9em; display: block; margin-bottom: 2rem;">
                Welcome, <?= htmlspecialchars($user['username']) ?>
            </span>

            <nav>
                <a href="dashboard.php" class="menu-link active">Dashboard</a>
                <?php if (strtolower(trim($user['role'])) === 'admin'): ?>
                    <a href="admin_users.php" class="menu-link">User Management</a>
                    <a href="admin_logs.php" class="menu-link">Activity Logs</a>
                <?php endif; ?>
                <a href="logout.php" class="menu-link logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="glass-panel main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <span style="background: rgba(99, 102, 241, 0.2); color: var(--primary); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.8em;">
                    Role: <?= strtoupper($user['role']) ?>
                </span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div class="glass-panel" style="padding: 1.5rem; text-align: center;">
                    <h4 style="color: var(--text-muted);">Session Status</h4>
                    <p style="font-size: 1.5rem; margin-top: 0.5rem; color: var(--success);">Active</p>
                </div>
                
                <?php if ($user['role'] === 'admin'): 
                    $stmt = $conn->query("SELECT COUNT(*) FROM users");
                    $userCount = $stmt->fetchColumn();
                ?>
                <div class="glass-panel" style="padding: 1.5rem; text-align: center;">
                    <h4 style="color: var(--text-muted);">Total Users</h4>
                    <p style="font-size: 1.5rem; margin-top: 0.5rem;"><?= $userCount ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div class="content-section">
                <h2>Recent Activity</h2>
                <p style="color: var(--text-muted); margin-bottom: 1rem;">Here's what's happening in the system.</p>
                
                <?php
                    // Show personal logs for user, recent global logs for admin
                    if ($user['role'] === 'admin') {
                        $logStmt = $conn->query("SELECT l.*, u.username FROM logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 5");
                    } else {
                        $logStmt = $conn->prepare("SELECT * FROM logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
                        $logStmt->execute([$user['id']]);
                    }
                    $logs = $logStmt->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <?php if ($user['role'] === 'admin'): ?><th>User</th><?php endif; ?>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= htmlspecialchars($log['created_at']) ?></td>
                                <?php if ($user['role'] === 'admin'): ?>
                                    <td><?= htmlspecialchars($log['username'] ?? 'Unknown') ?></td>
                                <?php endif; ?>
                                <td>
                                    <span style="color: var(--primary); font-weight: 500;">
                                        <?= htmlspecialchars($log['action']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($log['details']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($logs)): ?>
                                <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No recent activity</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>