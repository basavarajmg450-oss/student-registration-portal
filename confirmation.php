<?php
// Start the session to access the data we stored
session_start();

// Check if the registration data exists in the session.
// If not, redirect back to the form.
if (!isset($_SESSION['registration_data'])) {
    header('Location: index.html');
    exit;
}

// Retrieve the data from the session into a variable
$data = $_SESSION['registration_data'];

// IMPORTANT: Clear the session data
// This prevents the user from seeing old data if they refresh this page.
unset($_SESSION['registration_data']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmed</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* A few extra styles just for this page */
        .confirmation-box {
            text-align: center;
        }
        .confirmation-box h2 {
            color: #28a745; /* Green for success */
        }
        .confirmation-box p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .confirmation-box .data-summary {
            text-align: left;
            margin-top: 30px;
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 20px;
        }
        .data-summary strong {
            color: #0056b3;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background-color: #0056b3;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    
    <div class="form-container">
        <div class="confirmation-box">
            <h2>Registration Successful!</h2>
            <p>Thank you, <strong><?php echo $data['name']; ?></strong>, for enrolling.</p>
            <p>A confirmation email has been sent to <strong><?php echo $data['email']; ?></strong>.</p>
            
            <div class="data-summary">
                <strong>Your Registration Details:</strong>
                <hr>
                <p><strong>Student ID:</strong> <?php echo $data['id']; ?></p>
                <p><strong>Selected Course:</strong> <?php echo $data['course']; ?></p>
            </div>

            <a href="index.html" class="back-link">Register Another Student</a>
        </div>
    </div>

</body>
</html>