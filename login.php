<?php
require_once 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = md5($_POST['password']);
    $stmt = db()->prepare('SELECT id, name, role, status FROM users WHERE email = ? AND password = ? LIMIT 1');
    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        if ($user['status'] !== 'active') {
            $error = 'Your account is inactive. Contact support.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'student';
            header('Location: student/dashboard.php');
            exit;
        }
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="light-mode auth-page">
<?php include 'includes/header.php'; ?>
<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card glass-card shadow-sm p-4">
        <h2 class="mb-3">Login to LMS</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= sanitize($error) ?></div>
        <?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="mt-3 text-center">New here? <a href="register.php">Create account</a></p>
        <div class="mt-3 p-3 bg-light rounded">
          <h6>Demo login details</h6>
          <p class="mb-1"><strong>Login URL:</strong> <a href="login.php">http://localhost/LMS/login.php</a></p>
          <p class="mb-1"><strong>Student:</strong> student@lms.local / NewStudent@123</p>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
