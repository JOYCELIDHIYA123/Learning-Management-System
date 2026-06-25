-- Add Sample Data to LMS Database

-- 1. Add Assignments (3 assignments for the first course)
INSERT INTO assignments (course_id, title, description, due_date) VALUES
(1, 'Build a Personal Portfolio Website', 'Create a responsive personal portfolio website using HTML, CSS, and JavaScript. Include at least 4 pages: Home, About, Projects, and Contact. Make sure it is mobile-responsive.', DATE_ADD(CURDATE(), INTERVAL 7 DAY)),
(1, 'JavaScript Interactive Game', 'Build a simple interactive game using vanilla JavaScript (Rock, Paper, Scissors or Number Guessing Game). Must include score tracking and ability to reset.', DATE_ADD(CURDATE(), INTERVAL 14 DAY)),
(1, 'PHP Form with Database Integration', 'Create a contact form using PHP that stores submissions in a MySQL database. Include form validation and display submitted entries.', DATE_ADD(CURDATE(), INTERVAL 21 DAY));

-- 2. Add Submissions for student (user_id = 2)
INSERT INTO submissions (assignment_id, user_id, file) VALUES
(1, 2, 'uploads/submissions/portfolio_website_20260521.zip'),
(2, 2, 'uploads/submissions/game_project_20260521.js');

-- 3. Add Notifications
INSERT INTO notifications (user_id, message) VALUES
(2, 'Welcome to the LMS! Your enrollment for "Web Development Bootcamp" has been confirmed. Start learning today!'),
(2, 'New assignment: "Build a Personal Portfolio Website" due in 7 days. Check the course page for details.'),
(2, 'Your submission has been reviewed! Check the feedback from your trainer.'),
(2, 'Congratulations! You have completed "Web Development Bootcamp" course. Your certificate is ready for download.'),
(3, 'New submission received from a student for assignment "Build a Personal Portfolio Website". Please review it.');
