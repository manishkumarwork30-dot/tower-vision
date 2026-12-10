<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input values
    $name     = htmlspecialchars(trim($_POST['name']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $mobile   = htmlspecialchars(trim($_POST['mobile']));
    $location = htmlspecialchars(trim($_POST['location']));

    // Set the recipient email address
    $to = "info@https://towervision.in/"; // Replace with your email address

    // Email subject
    $subject = "New Tower Installation Application";

    // Email message
    $message = "
    <html>
    <head>
        <title>Tower Installation Application</title>
    </head>
    <body>
        <h2>New Tower Installation Request</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Mobile:</strong> {$mobile}</p>
        <p><strong>Location:</strong> {$location}</p>
    </body>
    </html>
    ";

    // Email headers
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From:  Towers <no-reply@https://towervision.in/>" . "\r\n";

    // Send the email
    if (mail($to, $subject, $message, $headers)) {
        echo "<script>alert('Thank you! Your application has been submitted successfully.');window.location.href='https://towervision.in//';</script>";
    } else {
        echo "<script>alert('Something went wrong! Please try again later.');window.history.back();</script>";
    }
} else {
    // If accessed directly, redirect to homepage
    header("Location: https://https://towervision.in//");
    exit();
}
?>
