<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $service_type = htmlspecialchars(trim($_POST['service_type']));
    $message = htmlspecialchars(trim($_POST['message']));



    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

  
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        die("Invalid phone number");
    }


    $to = "info@arawebtechnologies.com";
    $subject = "New Quote Request from $name";
    $body = "
        <h2>New Quote Request</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Service Type:</strong> $service_type</p>
        <p><strong>Message:</strong><br>$message</p>
    ";
    $headers = "From: $email\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Send the email
    if (mail($to, $subject, $body, $headers)) {
        
        echo "<script>alert('Your request has been sent successfully.');
        window.location.href='../index.php';
        </script>";
    } else {
        echo "<script>alert('Failed to send your request. Please try again later.')</script>";
    }
}
?>
