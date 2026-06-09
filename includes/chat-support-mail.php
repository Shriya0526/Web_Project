<?php
// chat-support-mail.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$name       = isset($_POST['name']) ? trim($_POST['name']) : 'Website Visitor';
$email      = isset($_POST['email']) ? trim($_POST['email']) : 'no-reply@yourdomain.com';
$message    = isset($_POST['message']) ? trim($_POST['message']) : '';
$fromPage   = isset($_POST['page']) ? trim($_POST['page']) : 'Support Chat';

if ($message === '') {
    http_response_code(400);
    echo 'Message empty';
    exit;
}

// CHANGE THESE TO YOUR REAL EMAILS
$toEmails = [
    'lileshnimkar22@gmail.com',
    'shriyadixit56@gmail.com'
];

$subject = "New Support Chat Message - $fromPage";
$body = "New message from chat widget:\n\n"
      . "Name: $name\n"
      . "Email: $email\n"
      . "Page: $fromPage\n\n"
      . "Message:\n$message\n\n"
      . "Sent on: " . date('Y-m-d H:i:s');

$headers = "From: Haven IT Hub <no-reply@yourdomain.com>\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

$allSent = true;
foreach ($toEmails as $to) {
    if (!mail($to, $subject, $body, $headers)) {
        $allSent = false;
    }
}

if ($allSent) {
    echo 'OK';
} else {
    http_response_code(500);
    echo 'Mail failed';
}
