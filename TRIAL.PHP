<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user input
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Validate user credentials (This is a simple example, not secure for production)
    if ($username == "exampleuser" && $password == "examplepassword") {
        // Successful login, redirect to a welcome page or user dashboard
        header("Location: welcome.php");
        exit();
    } else {
        // Invalid credentials, redirect back to login page
        header("Location: login.html");
        exit();
    }
}
?>