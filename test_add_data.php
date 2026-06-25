<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

// Enable output buffering for test
ob_start();

echo "<h2>🔄 Adding Sample Data to Database</h2>";
echo "<pre>";

try {
    // Get the first course ID for assignments
    $result = db()->query("SELECT id FROM courses LIMIT 1");
    $course = $result->fetch_assoc();
    $courseId = $course['id'] ?? 1;
    
    // Get student and trainer user IDs
    $studentResult = db()->query("SELECT id FROM users WHERE role = 'student' LIMIT 1");
    $student = $studentResult->fetch_assoc();
    $studentId = $student['id'] ?? 2;
    
    $trainerResult = db()->query("SELECT id FROM users WHERE role = 'trainer' LIMIT 1");
    $trainer = $trainerResult->fetch_assoc();
    $trainerId = $trainer['id'] ?? 3;

    echo "Using Course ID: $courseId\n";
    echo "Using Student ID: $studentId\n";
    echo "Using Trainer ID: $trainerId\n\n";

    // 1. Add Assignments
    echo "📋 Adding assignments...\n";
    $assignments = [
        [
            'course_id' => $courseId,
            'title' => 'Build a Personal Portfolio Website',
            'description' => 'Create a responsive personal portfolio website using HTML, CSS, and JavaScript. Include at least 4 pages: Home, About, Projects, and Contact. Make sure it is mobile-responsive.',
            'due_date' => date('Y-m-d', strtotime('+7 days'))
        ],
        [
            'course_id' => $courseId,
            'title' => 'JavaScript Interactive Game',
            'description' => 'Build a simple interactive game using vanilla JavaScript (Rock, Paper, Scissors or Number Guessing Game). Must include score tracking and ability to reset.',
            'due_date' => date('Y-m-d', strtotime('+14 days'))
        ],
        [
            'course_id' => $courseId,
            'title' => 'PHP Form with Database Integration',
            'description' => 'Create a contact form using PHP that stores submissions in a MySQL database. Include form validation and display submitted entries.',
            'due_date' => date('Y-m-d', strtotime('+21 days'))
        ]
    ];
    
    $assignmentIds = [];
    foreach ($assignments as $assignment) {
        $stmt = db()->prepare('INSERT INTO assignments (course_id, title, description, due_date) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isss', $assignment['course_id'], $assignment['title'], $assignment['description'], $assignment['due_date']);
        if ($stmt->execute()) {
            $assignmentIds[] = db()->insert_id;
            echo "  ✅ Assignment added: {$assignment['title']}\n";
        } else {
            echo "  ❌ Failed to add assignment: {$assignment['title']}\n";
        }
    }

    // 2. Add Submissions
    echo "\n📤 Adding submissions...\n";
    if (!empty($assignmentIds)) {
        $submissions = [
            [
                'assignment_id' => $assignmentIds[0],
                'user_id' => $studentId,
                'file' => 'uploads/submissions/portfolio_website_' . time() . '.zip'
            ],
            [
                'assignment_id' => $assignmentIds[1],
                'user_id' => $studentId,
                'file' => 'uploads/submissions/game_project_' . time() . '.js'
            ]
        ];
        
        foreach ($submissions as $submission) {
            $stmt = db()->prepare('INSERT INTO submissions (assignment_id, user_id, file) VALUES (?, ?, ?)');
            $stmt->bind_param('iis', $submission['assignment_id'], $submission['user_id'], $submission['file']);
            if ($stmt->execute()) {
                echo "  ✅ Submission added for assignment ID: {$submission['assignment_id']}\n";
            } else {
                echo "  ❌ Failed to add submission\n";
            }
        }
    }

    // 3. Add Notifications
    echo "\n🔔 Adding notifications...\n";
    $notifications = [
        [
            'user_id' => $studentId,
            'message' => 'Welcome to the LMS! Your enrollment for "Web Development Bootcamp" has been confirmed. Start learning today!'
        ],
        [
            'user_id' => $studentId,
            'message' => 'New assignment: "Build a Personal Portfolio Website" due in 7 days. Check the course page for details.'
        ],
        [
            'user_id' => $studentId,
            'message' => 'Your submission has been reviewed! Check the feedback from your trainer.'
        ],
        [
            'user_id' => $studentId,
            'message' => 'Congratulations! You have completed "Web Development Bootcamp" course. Your certificate is ready for download.'
        ],
        [
            'user_id' => $trainerId,
            'message' => 'New submission received from a student for assignment "Build a Personal Portfolio Website". Please review it.'
        ]
    ];
    
    foreach ($notifications as $notification) {
        $stmt = db()->prepare('INSERT INTO notifications (user_id, message) VALUES (?, ?)');
        $stmt->bind_param('is', $notification['user_id'], $notification['message']);
        if ($stmt->execute()) {
            echo "  ✅ Notification added\n";
        } else {
            echo "  ❌ Failed to add notification\n";
        }
    }

    // 4. Verify Additional Lessons (they should already be in database)
    echo "\n📹 Checking lessons...\n";
    $lessonCount = db()->query("SELECT COUNT(*) as count FROM lessons")->fetch_assoc()['count'];
    echo "  ✅ Total lessons in database: $lessonCount\n";

    echo "\n✅ Sample data added successfully!\n\n";
    echo "Summary:\n";
    echo "- Assignments: " . count($assignmentIds) . "\n";
    echo "- Submissions: " . (count($assignments) - 1) . "\n";
    echo "- Notifications: " . count($notifications) . "\n";
    echo "- Lessons: $lessonCount\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>
