<?php
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

// -- Add your recipient list --
$recipients = ["lileshnimkar22@gmail.com", "shriyadixit56@gmail.com"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Helper to sanitize input for email body and avoid XSS
    function safe_text($txt) {
        return htmlspecialchars(trim($txt), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    // Collect and sanitize input
    $name     = safe_text($_POST['name'] ?? '');
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject  = "[Support Request] " . safe_text($_POST['subject'] ?? '');
    $message  = safe_text($_POST['message'] ?? '');
    $priority = safe_text($_POST['priority'] ?? 'Normal');

    // Basic Validation
    if (!$name || !$email || !$subject || !$message) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']); exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']); exit;
    }
    // Header injection check
    if (preg_match('/[\r\n]/', $email) || preg_match('/[\r\n]/', $name)) {
        echo json_encode(['success'=>false, 'message'=>'Invalid input detected.']); exit;
    }

    // Generate Reference ID (for admin/customer)
    $reference_id = 'SUP-' . date('Ymd') . '-' . strtoupper(substr(md5($email . time()), 0, 6));

    // Compose HTML email (admin)
    $admin_subject = "🛠 Support Request - $name [Ref: $reference_id]";
    $admin_message = "
    <html><body>
    <h2>New IT Support Request</h2>
    <p><strong>Name:</strong> $name<br>
    <strong>Email:</strong> $email<br>
    <strong>Priority:</strong> $priority<br>
    <strong>Subject:</strong> $subject<br>
    <strong>Message:</strong><br>" . nl2br($message) . "</p>
    <hr>
    <small>Submitted ".date('Y-m-d H:i:s')." | Ref: $reference_id</small>
    </body></html>";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: IT Support <noreply@yourdomain.com>\r\n";
    $headers .= "Reply-To: $email\r\n";

    $success = true;
    foreach ($recipients as $to) {
        if (!@mail($to, $admin_subject, $admin_message, $headers)) $success = false;
    }

    // HTML auto-reply to user
    $user_subject = "Support Request Received [Ref: $reference_id]";
    $user_message = "
    <html><body>
    <h3>Your request has been received!</h3>
    <p>Thank you, $name. Our team will respond soon.<br>
    <strong>Subject:</strong> $subject<br>
    <strong>Priority:</strong> $priority<br>
    <strong>Message:</strong><br>" . nl2br($message) . "</p>
    <small>Reference ID: $reference_id</small>
    </body></html>";

    $user_headers  = "MIME-Version: 1.0\r\n";
    $user_headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $user_headers .= "From: IT Support <noreply@yourdomain.com>\r\n";
    $user_headers .= "Reply-To: lileshnimkar22@gmail.com\r\n";
    @mail($email, $user_subject, $user_message, $user_headers);

    // JSON response for AJAX
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Your request has been sent! Our team will contact you soon.', 'reference' => $reference_id]); exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send request. Please try again later.']); exit;
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']); exit;
}
