?php
// contact.php

$messageSent = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $to = "youremail@example.com"; // CHANGE TO YOUR EMAIL
    $mailSubject = "New Contact Form Message";

    $body = "
    Name: $name\n
    Email: $email\n
    Subject: $subject\n
    Message:\n$message
    ";

    $headers = "From: $email";

    if(mail($to, $mailSubject, $body, $headers)){
        $messageSent = "Message sent successfully!";
    } else {
        $messageSent = "Failed to send message.";
    }
}
?>
