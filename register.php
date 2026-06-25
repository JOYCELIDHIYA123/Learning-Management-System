<?php
require_once 'config.php';
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = trim($_POST['password']);
    $role = 'student';
    if (!$name || !$email || !$password) {
        $error = 'Please fill all fields.';
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows) {
            $error = 'Email is already registered.';
        } else {
            $hash = md5($password);
            $insert = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $insert->bind_param('ssss', $name, $email, $hash, $role);
            $insert->execute();
            if ($insert->affected_rows) {
                $success = 'Registration successful. You can login now.';
            } else {
                $error = 'Registration failed. Try again.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="light-mode auth-page">
<?php include 'includes/header.php'; ?>
<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card glass-card shadow-sm p-4">
        <h2 class="mb-3">Create your account</h2>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= sanitize($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= sanitize($error) ?></div>
        <?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login now</a></p>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
