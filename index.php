<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("config.php");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LMS Platform | Home</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="light-mode">

<?php include 'includes/header.php'; ?>

<main class="container py-5">

  <!-- HERO SECTION -->
  <section class="hero text-center py-5">
    <h1 class="display-5 fw-bold">Modern LMS for Students</h1>
    <p class="lead text-muted">
      Launch your final year project with a professional Learning Management System.
    </p>

    <div class="mt-4">
      <a href="login.php" class="btn btn-primary btn-lg me-2">Login</a>
      <a href="register.php" class="btn btn-outline-primary btn-lg">Register</a>
    </div>
  </section>

  <!-- FEATURE CARDS -->
  <section class="my-5">
    <div class="row g-4">

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h4>Discover Courses</h4>
            <p>Search and enroll in courses with progress tracking.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h4>Track Progress</h4>
            <p>Monitor your learning journey and course completion with ease.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h4>Earn Certificates</h4>
            <p>Complete courses to generate and download your achievement certificates.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- FEATURED COURSES -->
  <section class="my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Featured Courses</h2>
      <a href="student/courses.php">Browse all</a>
    </div>

    <div class="row g-4">

      <?php
      $sql = "SELECT c.*, u.name AS trainer_name
              FROM courses c
              LEFT JOIN users u ON u.id = c.trainer_id
              ORDER BY c.created_at DESC
              LIMIT 3";

      $result = $mysqli->query($sql);

      if ($result && $result->num_rows > 0) {

        while ($course = $result->fetch_assoc()) {
      ?>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">

          <?php if (!empty($course['thumbnail'])) { ?>
            <img src="<?= htmlspecialchars($course['thumbnail']) ?>" class="card-img-top">
          <?php } ?>

          <div class="card-body">
            <h5 class="card-title">
              <?= htmlspecialchars($course['title']) ?>
            </h5>

            <p class="card-text">
              <?= substr(htmlspecialchars($course['description']), 0, 100) ?>...
            </p>

            <p><strong>Instructor:</strong>
              <?= htmlspecialchars($course['trainer_name'] ?? 'Instructor') ?>
            </p>

            <p class="text-primary fw-bold">
              ₹<?= number_format($course['price'], 2) ?>
            </p>

            <a href="student/course.php?id=<?= $course['id'] ?>" class="stretched-link"></a>
          </div>

        </div>
      </div>

      <?php
        }
      } else {
        echo "<p class='text-muted'>No courses found.</p>";
      }
      ?>

    </div>

  </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>