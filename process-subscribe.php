<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_input(INPUT_POST, 'subs-input', FILTER_VALIDATE_EMAIL);

    if (!$email) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address.']);
        exit;
    }

    $file = 'logs/subscriptions.txt';
    $data = $email . " | " . date('Y-m-d H:i:s') . PHP_EOL;

    if (file_put_contents($file, $data, FILE_APPEND | LOCK_EX)) {
        echo json_encode(['status' => 'success', 'message' => 'Thank you for subscribing to our newsletter!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'There was an error saving your subscription. Please try again later.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
