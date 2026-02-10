<?php
// Start a session to store the user's data.
// This is needed to pass data from this page to the confirmation.php page.
session_start();

// Check if the form was submitted using the "POST" method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Sanitize and retrieve data from the form
    // htmlspecialchars() is a security measure to prevent XSS attacks
    $fullName = htmlspecialchars($_POST['fullName']);
    $email = htmlspecialchars($_POST['email']);
    $studentId = htmlspecialchars($_POST['studentId']);
    $course = htmlspecialchars($_POST['course']);
    // Note: We don't save or show the password for security.

    // 2. Store the clean data in a session variable
    // We use an array to hold all the data together
    $_SESSION['registration_data'] = [
        'name' => $fullName,
        'email' => $email,
        'id' => $studentId,
        'course' => $course
    ];

    // 3. Redirect the user to the confirmation page
    // header() sends a new location to the browser
    header('Location: confirmation.php');
    exit; // Always call exit() after a header redirect

} else {
    // If someone tries to access this file directly, redirect them to the form
    header('Location: index.html');
    exit;
}
?>