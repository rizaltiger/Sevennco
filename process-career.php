<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect input
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $position = htmlspecialchars(trim($_POST['position']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $portfolio_link = htmlspecialchars(trim($_POST['portfolio_link']));
    $cv_link = htmlspecialchars(trim($_POST['cv_link']));
    $reason = htmlspecialchars(trim($_POST['reason']));

    // Target email
    $to = "sapta.adinatasakti@gmail.com";
    $subject = "New Career Application: " . $fullname . " - " . $position;

    // Email content
    $message = "
    <html>
    <head>
    <title>New Career Application</title>
    </head>
    <body>
    <h2>New Job Application Received</h2>
    <p><strong>Name:</strong> $fullname</p>
    <p><strong>Position:</strong> $position</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>WhatsApp/Phone:</strong> $phone</p>
    <p><strong>Portfolio Link:</strong> <a href='$portfolio_link'>$portfolio_link</a></p>
    <p><strong>CV/Resume Link:</strong> <a href='$cv_link'>$cv_link</a></p>
    <h3>Reason for joining:</h3>
    <p>$reason</p>
    </body>
    </html>
    ";

    // Headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: no-reply@sevenco.pro" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";

    // Send email
    if(mail($to, $subject, $message, $headers)){
        // Success
        echo "<script>alert('Application sent successfully! We will review your profile and contact you if it matches our needs.'); window.location.href = 'career.html';</script>";
    } else{
        // Failed
        echo "<script>alert('Sorry, there was an error sending your application. Please try again later.'); window.history.back();</script>";
    }
} else {
    // Redirect back if accessed directly
    header("Location: career.html");
    exit();
}
?>