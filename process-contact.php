<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $consent = isset($_POST['consent']);

    if (!$name || !$email || !$service || !$message || !$consent) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields and provide consent.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings - using mail() for this environment
        // In production, use SMTP settings
        $mail->isMail();

        // Recipients
        $mail->setFrom('info@brevansoftwares.co.ke', 'Brevan Softwares Website');
        $mail->addAddress('info@brevansoftwares.co.ke'); // Your company email
        $mail->addReplyTo($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Inquiry: $service from $name";

        $email_content = "
            <h2>New Service Inquiry</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Service:</strong> $service</p>
            <p><strong>Message:</strong><br>$message</p>
            <hr>
            <p><small>This email was sent from the Brevan Softwares website contact form.</small></p>
        ";

        $mail->Body    = $email_content;
        $mail->AltBody = strip_tags($email_content);

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Thank you for your inquiry! The Brevan Softwares team will get back to you within 24 hours.']);
    } catch (Exception $e) {
        // Log error and return user-friendly message
        error_log("[" . date('Y-m-d H:i:s') . "] PHPMailer Error: {$mail->ErrorInfo}\n", 3, "logs/contact_errors.log");
        echo json_encode(['status' => 'error', 'message' => 'Message could not be sent. Please try again later or contact us via WhatsApp.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
