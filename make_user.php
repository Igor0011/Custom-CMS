<?php
require "engine/sql.php";
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$hash = password_hash("admin123", PASSWORD_DEFAULT);

$conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)")
     ->execute(["admin", $hash]);

echo "User created!";
