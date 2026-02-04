<?php
// Database configuration
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'news_website';

// Create database connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName,3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Site configuration
$siteTitle = 'ArticleRealm';
$siteTagline = 'Your trusted source for the latest news and in-depth articles';

// News API configuration
$newsApiKey = '87055bf8e55440909184a60c843c7b45'; // Replace with your News API key
$newsApiUrl = 'https://newsapi.org/v2/';

// Time zone settings
date_default_timezone_set('UTC');

// Define base URL
$baseURL = 'http://localhost/news-website/'; // Change this according to your setup

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Helper functions
function cleanInput($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function formatDate($date) {
    return date("M d, Y", strtotime($date));
}
?>