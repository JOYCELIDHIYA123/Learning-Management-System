<?php
require_once __DIR__ . '/config.php';

// Add sample data directly
$data_added = false;

try {
    // Check if data already exists
    $checkStmt = db()->query("SELECT COUNT(*) as count FROM assignments");
    $checkResult = $checkStmt->fetch_assoc();
    
    if ($checkResult['count'] == 0) {
        // 1. Add Assignments
        $stmt = db()->prepare('INSERT INTO assignments (course_id, title, description, due_date) VALUES (?, ?, ?, ?)');
        
        $assignments = [
            [1, 'Build a Personal Portfolio Website', 'Create a responsive personal portfolio website using HTML, CSS, and JavaScript. Include at least 4 pages: Home, About, Projects, and Contact. Make sure it is mobile-responsive.', date('Y-m-d', strtotime('+7 days'))],
            [1, 'JavaScript Interactive Game', 'Build a simple interactive game using vanilla JavaScript. Must include score tracking and ability to reset.', date('Y-m-d', strtotime('+14 days'))],
            [1, 'PHP Form with Database Integration', 'Create a contact form using PHP that stores submissions in a database.', date('Y-m-d', strtotime('+21 days'))]
        ];
        
        $assignmentIds = [];
        foreach ($assignments as [$courseId, $title, $desc, $dueDate]) {
            $stmt->bind_param('isss', $courseId, $title, $desc, $dueDate);
            if ($stmt->execute()) {
                $assignmentIds[] = db()->insert_id;
            }
        }
        
        // 2. Add Submissions
        if (!empty($assignmentIds)) {
            $subStmt = db()->prepare('INSERT INTO submissions (assignment_id, user_id, file) VALUES (?, ?, ?)');
            $submissions = [
                [$assignmentIds[0], 2, 'uploads/submissions/portfolio_website.zip'],
                [$assignmentIds[1], 2, 'uploads/submissions/game_project.js']
            ];
            
            foreach ($submissions as [$assId, $userId, $file]) {
                $subStmt->bind_param('iis', $assId, $userId, $file);
                $subStmt->execute();
            }
        }
        
        // 3. Add Notifications
        $notStmt = db()->prepare('INSERT INTO notifications (user_id, message) VALUES (?, ?)');
        $notifications = [
            [2, 'Welcome to the LMS! Your enrollment has been confirmed.'],
            [2, 'New assignment: Build a Personal Portfolio Website (due in 7 days)'],
            [2, 'Your submission has been reviewed!'],
            [2, 'Congratulations! You completed the course. Your certificate is ready!'],
            [3, 'New submission from a student. Please review it.']
        ];
        
        foreach ($notifications as [$userId, $message]) {
            $notStmt->bind_param('is', $userId, $message);
            $notStmt->execute();
        }
        
        $data_added = true;
    }
} catch (Exception $e) {
    // Continue even if there's an error
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Status Check</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .success { color: green; }
        .info { color: blue; }
        .count { font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <h2>📊 Database Data Status</h2>
    <?php if ($data_added): ?>
        <p class="success">✅ Sample data has been added successfully!</p>
    <?php endif; ?>
    
    <h3>Table Contents:</h3>
    <ul>
        <li class="count">Assignments: <?= db()->query("SELECT COUNT(*) as c FROM assignments")->fetch_assoc()['c'] ?> records</li>
        <li class="count">Submissions: <?= db()->query("SELECT COUNT(*) as c FROM submissions")->fetch_assoc()['c'] ?> records</li>
        <li class="count">Notifications: <?= db()->query("SELECT COUNT(*) as c FROM notifications")->fetch_assoc()['c'] ?> records</li>
        <li class="count">Lessons: <?= db()->query("SELECT COUNT(*) as c FROM lessons")->fetch_assoc()['c'] ?> records</li>
    </ul>
    
    <h3>Sample Data Preview:</h3>
    
    <h4>📋 Assignments:</h4>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Course ID</th>
            <th>Title</th>
            <th>Due Date</th>
        </tr>
        <?php
        $result = db()->query("SELECT id, course_id, title, due_date FROM assignments LIMIT 5");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['course_id'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['due_date'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    
    <h4>📤 Submissions:</h4>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Assignment ID</th>
            <th>User ID</th>
            <th>File</th>
            <th>Submitted</th>
        </tr>
        <?php
        $result = db()->query("SELECT id, assignment_id, user_id, file, submitted_at FROM submissions LIMIT 5");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['assignment_id'] . "</td>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . $row['file'] . "</td>";
            echo "<td>" . $row['submitted_at'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    
    <h4>🔔 Notifications:</h4>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Message</th>
            <th>Created</th>
        </tr>
        <?php
        $result = db()->query("SELECT id, user_id, message, created_at FROM notifications LIMIT 10");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . substr($row['message'], 0, 50) . "...</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    
    <h4>📹 Lessons:</h4>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Course ID</th>
            <th>Title</th>
        </tr>
        <?php
        $result = db()->query("SELECT id, course_id, title FROM lessons LIMIT 10");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['course_id'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    
    <hr>
    <p class="info"><a href="index.php">← Back to LMS Home</a></p>
</body>
</html>
