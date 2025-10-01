<?php
/**
 * MySQLi database connection (core PHP)
 */
$host = "localhost";
$user = "root";
$password = "1234";
$dbname = "feedback_db";

// Create connection
$mysqli = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    error_log("DB Connection failed: " . $mysqli->connect_error, 3, __DIR__ . "/../logs/error.log");
    die("Database connection failed. Please try again later.");
}

// Set charset to UTF-8
$mysqli->set_charset("utf8");
?>

