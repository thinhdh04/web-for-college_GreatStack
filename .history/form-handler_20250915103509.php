<!-- <?php
$name = $_POST['name'];
$visitor_email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$email_from = 'info@yourwebsite.com';

$email_subject = 'new form submission';

$email_body = "user name: $name.\n"."user email: $visitor_email.\n"."subject: $subject.\n"."user message: $message.\n";

$to = 'abcdef123@gmail.com';

$headers = "From: $email_from \r\n";

$headers .= "Reply-To: $visitor_email \r\n";

mail($to, $email_subject, $email_body, $headers);

header("Location: contact.html");
?> -->


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $visitor_email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $email_from = 'info@yourwebsite.com';
    $email_subject = "New Form Submission";
    $email_body = "User Name: $name.\n"
                . "User Email: $visitor_email.\n"
                . "Subject: $subject.\n"
                . "User Message: $message.\n";

    $to = "abcdef123@gmail.com";

    $headers = "From: $email_from \r\n";
    $headers .= "Reply-To: $visitor_email \r\n";

    // Gửi mail
    if (mail($to, $email_subject, $email_body, $headers)) {
        header("Location: contact.html");
        exit();
    } else {
        echo "Error: Email không gửi được.";
    }
}
?>
