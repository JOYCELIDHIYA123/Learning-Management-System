<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$code = isset($_GET['id']) ? sanitize($_GET['id']) : '';

if (!$code) {
    header('Location: ' . ROOT_URL . '/index.php');
    exit;
}

$stmt = db()->prepare('SELECT cert.certificate_code, cert.generated_at, u.name, c.title FROM certificates cert JOIN users u ON u.id = cert.user_id JOIN courses c ON c.id = cert.course_id WHERE cert.certificate_code = ?');
$stmt->bind_param('s', $code);
$stmt->execute();
$cert = $stmt->get_result()->fetch_assoc();

if (!$cert) {
    $valid = false;
    $message = 'Certificate not found or invalid.';
} else {
    $valid = true;
    $message = 'Certificate verified successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate | LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="dark-mode">
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card glass-card p-5 text-center">
                <?php if ($valid): ?>
                    <div style="font-size: 4rem; color: #10b981; margin-bottom: 1rem;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 style="color: #e9d5ff; margin-bottom: 1.5rem;">Certificate Verified</h2>
                    <div style="background: rgba(30, 41, 59, 0.5); border-left: 4px solid #a855f7; padding: 1.5rem; border-radius: 8px; text-align: left; margin-bottom: 1.5rem;">
                        <p style="color: #cbd5e1; margin-bottom: 0.5rem;">
                            <strong style="color: #e9d5ff;">Student Name:</strong> <?= sanitize($cert['name']) ?>
                        </p>
                        <p style="color: #cbd5e1; margin-bottom: 0.5rem;">
                            <strong style="color: #e9d5ff;">Course:</strong> <?= sanitize($cert['title']) ?>
                        </p>
                        <p style="color: #cbd5e1; margin-bottom: 0.5rem;">
                            <strong style="color: #e9d5ff;">Certificate ID:</strong> <?= sanitize($cert['certificate_code']) ?>
                        </p>
                        <p style="color: #cbd5e1; margin-bottom: 0;">
                            <strong style="color: #e9d5ff;">Issued On:</strong> <?= date('F j, Y', strtotime($cert['generated_at'])) ?>
                        </p>
                    </div>
                    <p style="color: #94a3b8; font-size: 0.9rem;">
                        This certificate has been verified in the LMS system. It confirms successful completion of the course.
                    </p>
                <?php else: ?>
                    <div style="font-size: 4rem; color: #f97316; margin-bottom: 1rem;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h2 style="color: #e9d5ff; margin-bottom: 1.5rem;">Certificate Invalid</h2>
                    <p style="color: #cbd5e1; margin-bottom: 1.5rem;">
                        <?= sanitize($message) ?>
                    </p>
                    <p style="color: #94a3b8; font-size: 0.9rem;">
                        The certificate ID provided does not exist in our system. Please check the certificate code and try again.
                    </p>
                <?php endif; ?>
                <a href="<?= ROOT_URL ?>/index.php" class="btn btn-primary mt-3">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
