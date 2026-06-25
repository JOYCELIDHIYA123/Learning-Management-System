CREATE DATABASE IF NOT EXISTS lms DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lms;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','student','trainer') NOT NULL DEFAULT 'student',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  trainer_id INT NOT NULL,
  thumbnail VARCHAR(255) DEFAULT 'assets/images/course-placeholder.svg',
  price DECIMAL(8,2) DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_enrollment (user_id, course_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE lessons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  video_url VARCHAR(255) NOT NULL,
  material VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  progress_percent TINYINT DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_progress (user_id, course_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wishlist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_wishlist (user_id, course_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  due_date DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  assignment_id INT NOT NULL,
  user_id INT NOT NULL,
  file VARCHAR(255) NOT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE certificates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  certificate_code VARCHAR(100) NOT NULL,
  generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@lms.local', MD5('admin123'), 'admin'),
('Student User', 'student@lms.local', MD5('student123'), 'student'),
('Trainer User', 'trainer@lms.local', MD5('trainer123'), 'trainer');

INSERT INTO courses (title, description, trainer_id, thumbnail, price) VALUES
('Web Development Bootcamp', 'Build modern responsive websites with HTML, CSS, JavaScript, PHP, and MySQL.', 3, 'assets/images/course-placeholder.svg', 49.99),
('JavaScript Complete Guide', 'Master JavaScript fundamentals, ES6, AJAX, and interactive UI components.', 3, 'assets/images/course-placeholder.svg', 39.99),
('UI/UX Design for Beginners', 'Design beautiful learning experiences with gradients, glassmorphism, and responsive layouts.', 3, 'assets/images/course-placeholder.svg', 29.99),
('Advanced PHP & MySQL', 'Build dynamic, database-driven web applications with PHP, MySQL, and secure authentication workflows.', 3, 'assets/images/course-placeholder.svg', 59.99),
('React Frontend Mastery', 'Build responsive, component-driven web apps with React, hooks, routing, and modern UI design.', 3, 'assets/images/course-placeholder.svg', 54.99);

INSERT INTO lessons (course_id, title, video_url, material) VALUES
(1, 'HTML Structure & Layout', 'https://www.youtube.com/embed/dD2EISBDjWM', 'uploads/materials/html-guide.pdf'),
(1, 'CSS Styling & Glassmorphism', 'https://www.youtube.com/embed/yfoY53QXEnI', 'uploads/materials/css-guide.pdf'),
(1, 'PHP Core Concepts', 'https://www.youtube.com/embed/BUCiSSyIGGU', 'uploads/materials/php-guide.pdf'),
(2, 'JavaScript ES6 Features', 'https://www.youtube.com/embed/NCwa_xi0Uuc', 'uploads/materials/js-guide.pdf'),
(2, 'AJAX & Dynamic UI', 'https://www.youtube.com/embed/KP2KFly8Bv8', 'uploads/materials/ajax-guide.pdf'),
(3, 'Design Principles', 'https://www.youtube.com/embed/9mkeSSzpVH4', 'uploads/materials/design-guide.pdf');
INSERT INTO lessons (course_id, title, video_url, material) VALUES
(4, 'PHP OOP Fundamentals', 'https://www.youtube.com/embed/OK_JCtrrv-c', 'uploads/materials/php-oop.pdf'),
(4, 'MySQL Data Modeling', 'https://www.youtube.com/embed/7S_tz1z_5bA', 'uploads/materials/mysql-modeling.pdf'),
(4, 'Secure Authentication', 'https://www.youtube.com/embed/Zj3-1x56vt4', 'uploads/materials/php-auth.pdf'),
(5, 'React Components & JSX', 'https://www.youtube.com/embed/Ke90Tje7VS0', 'uploads/materials/react-components.pdf'),
(5, 'State, Props, and Hooks', 'https://www.youtube.com/embed/A71aqufiNtQ', 'uploads/materials/react-hooks.pdf'),
(5, 'Build a SPA with React Router', 'https://www.youtube.com/embed/0RIyfN8ouPY', 'uploads/materials/react-spa.pdf');
