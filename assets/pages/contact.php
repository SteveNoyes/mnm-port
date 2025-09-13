<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = htmlspecialchars($_POST['fullname']);
    $email    = htmlspecialchars($_POST['email']);
    $business = htmlspecialchars($_POST['business']);
    $plan     = htmlspecialchars($_POST['plan']);
    $notes    = htmlspecialchars($_POST['notes']);

    $to      = "mollinicolephoto@gmail.com";
    $subject = "New Contact Form Submission";
    $message = "
You have received a new contact form submission:

Full Name: $name
Email: $email
Business/Brand Name: $business
Plan Selection: $plan
Additional Notes: $notes
";
    $headers = "From: $email" . "\r\n" .
               "Reply-To: $email" . "\r\n";

    if (mail($to, $subject, $message, $headers)) {
        // Redirect to thank-you page after successful send
        header("Location: thank-you.html");
        exit;
    } else {
        echo "Sorry, something went wrong. Please try again.";
    }
}
?>