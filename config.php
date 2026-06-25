<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ERROR DISPLAY
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ROOT URL
define('ROOT_URL', 'http://localhost/LMS');

// MAIL CONFIG
define('MAIL_NAME', 'LMS');
define('MAIL_FROM', 'no-reply@localhost');

// DATABASE CONFIG
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'lms');

// DATABASE CONNECTION
$mysqli = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME
);

// CHECK CONNECTION
if ($mysqli->connect_error) {

    die(
        'Database Connection Failed : ' .
        $mysqli->connect_error
    );

}

// CHARACTER SET
$mysqli->set_charset('utf8mb4');

// DB HELPER
function db() {

    global $mysqli;

    return $mysqli;

}

// SANITIZE FUNCTION
function sanitize($value) {

    return htmlspecialchars(
        trim($value),
        ENT_QUOTES,
        'UTF-8'
    );

}

// FLASH MESSAGE
function flash($key, $value = null) {

    if ($value !== null) {

        $_SESSION['flash'][$key] = $value;

        return;

    }

    if (isset($_SESSION['flash'][$key])) {

        $message = $_SESSION['flash'][$key];

        unset($_SESSION['flash'][$key]);

        return $message;

    }

    return null;

}

?>
