<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$host = 'localhost';
$db   = 'contact_form';
$user = 'root';
$pass = '';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$name    = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
$email   = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
$phone   = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
$message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

// Validation
if (!empty($name) && !empty($email)) {
    $sql = "INSERT INTO contacts (name, email, phone, message)
            VALUES ('$name', '$email', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {
        // ✅ Redirect to thank you page
        header("Location: message.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Name and Email are required fields.";
}

$conn->close();


// This script will only process POST requests.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Configure your settings here ---
    // Enter your email address where you want to receive notifications.
    $to_email = 'shivakannan107@gmail.com';

    // The subject of the email.
    $subject = 'A new visitor is on your website!';

    // The body of the email.
    $message = 'Someone visited your website at: ' . date('Y-m-d H:i:s');

    // The 'From' header for the email. (Change this to an address from your domain).
    $headers = 'From: https://rawcdn.githack.com/sivakannan0008/siva_profile/160fbf2dcbf470bdbdf071af920f396120daef21/index.html';

    // --- Send the email ---
    // For the mail() function to work, your server must be configured to send emails.
    if (mail($to_email, $subject, $message, $headers)) {
        echo 'Notification sent.';
    } else {
        echo 'Failed to send notification.';
    }
} else {
    // If the request is not a POST request, do nothing.
    echo 'Invalid request.';
}
?>

