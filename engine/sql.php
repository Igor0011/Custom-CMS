<?php
// $pathToProject = 'http://localhost/projekat1/CMSPanel';

session_start();
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$pathParts = explode('/', trim($scriptDir, '/'));
$projectRoot = $pathParts[0] ?? '';
$pathToProject = $protocol . $host . '/' . $projectRoot . '/CMSPanel';

$host = "localhost";
$dbname = "AdminPanel";
$username = "igorj";
$password = "igorj";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully!";
} catch (PDOException $e) {
    // die("<script>alert('Connection failed: " . addslashes($e->getMessage()) . "');</script>");

}

// Check if user is logged in
// get current page filename
$currentPage = basename($_SERVER['PHP_SELF']); // e.g., "login.php"

// only redirect if NOT on login.php
if (!isset($_SESSION['user_id']) && $currentPage !== 'login.php') {
    header('Location: '.$pathToProject.'/login.php'); // redirect to login
    exit;
}
?>