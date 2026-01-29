<?php
include 'db.php';
include 'functions.php';

requireAdmin();
$user = $_SESSION['user'];
$message = '';
$error = '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $hash, $role])) {
                $message = "User added successfully.";
                logActivity($conn, 'USER_ADD', "Added user: $username ($role)");
            }
        }
    } elseif ($action === 'delete') {
        $userId = $_POST['user_id'];
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$userId])) {
            $message = "User deleted successfully.";
            logActivity($conn, 'USER_DELETE', "Deleted user ID: $userId");
        }
    }
}

// Fetch Users
$stmt = $conn->query("SELECT * FROM users ORDER BY role DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - AAA System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="glass-panel sidebar">
            <h3>AAA System</h3>
            <nav>
                <a href="dashboard.php" class="menu-link">Dashboard</a>
                <a href="admin_users.php" class="menu-link active">User Management</a>
                <a href="admin_logs.php" class="menu-link">Activity Logs</a>
                <a href="logout.php" class="menu-link logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="glass-panel main-content">
            <div class="header">
                <h1>User Management</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert"
                    style="background: rgba(34, 197, 94, 0.2); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.3);">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Add User Form -->
            <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;">Add New User</h3>
                <form method="POST"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: end;">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group" style="margin: 0;">
                        <label>Username</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label>Role</label>
                        <select name="role"
                            style="width: 100%; padding: 0.75rem; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-main);">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Add User</button>
                </form>
            </div>

            <!-- Users Table -->
            <div class="glass-panel" style="padding: 1rem;">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>#
                                        <?= $u['id'] ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($u['username']) ?>
                                    </td>
                                    <td>
                                        <span
                                            style="padding: 0.25rem 0.5rem; border-radius: 4px; background: <?= $u['role'] === 'admin' ? 'rgba(99, 102, 241, 0.2)' : 'rgba(255, 255, 255, 0.1)' ?>; color: <?= $u['role'] === 'admin' ? '#818cf8' : '#cbd5e1' ?>; font-size: 0.85em;">
                                            <?= strtoupper($u['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($u['created_at']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($u['last_login'] ?? 'Never') ?>
                                    </td>
                                    <td>
                                        <?php if ($u['id'] !== $user['id']): // Prevent deleting self ?>
                                            <form method="POST" onsubmit="return confirm('Are you sure?');"
                                                style="display: inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                                <button type="submit"
                                                    style="background: none; border: none; color: var(--danger); cursor: pointer; font-weight: 600;">Delete</button>
                                            </form>
                                        <?php endif; ?>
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