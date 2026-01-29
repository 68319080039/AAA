<?php
include 'db.php';
include 'functions.php';

redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->execute([$username]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user;

    // AAA: Accounting (Log Login)
    logActivity($conn, 'LOGIN', 'User logged in successfully');

    // Update last login
    $update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $update->execute([$user['id']]);

    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid username or password";
    // AAA: Accounting (Log Failed Attempt)
    // Note: Logging failed attempts might fill logs quickly, but good for security auditing.
    // We catch the user ID if existing, or just log 'Unknown'.
    // For now, let's just log the failure without user ID linkage if username not found.
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - AAA Secure System</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="auth-container">
    <div class="glass-panel" style="padding: 2rem;">
      <h2 style="margin-bottom: 1.5rem; text-align: center;">Welcome Back</h2>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required placeholder="Enter your username">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="Enter your password">
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 1rem;">Sign In</button>
      </form>
    </div>
  </div>
</body>

</html>