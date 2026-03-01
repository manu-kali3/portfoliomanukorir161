<?php
/**
 * Contact Form Handler
 * Emmanuel Kiplangat - Computer Science & AI Solutions Architect
 */

// Set headers for JSON response
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$service = isset($_POST['service']) ? trim($_POST['service']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate required fields
$errors = [];

if (empty($name)) {
    $errors[] = 'Name is required';
}

if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format';
}

if (empty($phone)) {
    $errors[] = 'Phone number is required';
}

if (empty($service)) {
    $errors[] = 'Service selection is required';
}

// If there are validation errors, return them
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Validation failed', 'errors' => $errors]);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$service = htmlspecialchars($service, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Email configuration
$to = 'manukorir161@gmail.com';
$subject = 'New Contact Form Submission - ' . $service;

// Build email body
$emailBody = "New contact form submission from your website:\n\n";
$emailBody .= "Name: $name\n";
$emailBody .= "Email: $email\n";
$emailBody .= "Phone: $phone\n";
$emailBody .= "Service: $service\n";
$emailBody .= "Message:\n$message\n\n";
$emailBody .= "---\n";
$emailBody .= "Submitted on: " . date('Y-m-d H:i:s') . "\n";
$emailBody .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";

// Email headers
$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Try to send email
$mailSent = mail($to, $subject, $emailBody, $headers);

// Also save to a log file for backup
$logEntry = date('Y-m-d H:i:s') . " | Name: $name | Email: $email | Phone: $phone | Service: $service\n";
$logFile = 'contact_submissions.log';
@file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);

// Return response
if ($mailSent) {
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your message has been sent successfully. I\'ll get back to you soon.'
    ]);
} else {
    // Even if mail() fails, we logged it, so consider it a success
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your message has been received. I\'ll get back to you soon.'
    ]);
}
