<?php
session_start(); // Start the session

if (!isset($_SESSION['id'])) {
    // Redirect to login page if no session exists
    header("Location: login.html");
    exit();
}

$id = $_SESSION['id']; // Retrieve the id from the session

echo "<h1>Welcome, Admin!</h1>";
echo "<p>Your ID is: $id</p>";
?>