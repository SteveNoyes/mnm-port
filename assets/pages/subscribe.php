<?php
$host = "localhost";
$user = "root";        // change if needed
$pass = "";            // your DB password
$db   = "social_media_manager";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['email'])) {
    $email = $conn->real_escape_string($_POST['email']);

    // Insert email
    $sql = "INSERT INTO subscribers (email) VALUES ('$email')";

    if ($conn->query($sql) === TRUE) {
        // Force PDF download
        $file = "pdf/social_media_management_guide.pdf"; // place your PDF in same folder
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="social_media_management_guide.pdf"');
        readfile($file);
        exit;
    } else {
        echo "Error: This email may already be registered.";
    }
}
$conn->close();
?>
