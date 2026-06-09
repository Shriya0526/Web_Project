<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set response header
header('Content-Type: application/json');

// Email recipients
$recipients = [
    'lileshnimkar22@gmail.com',
    'shriyadixit56@gmail.com',
    // 'nmdnafees79@gmail.com'
];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and collect form data
    $full_name = htmlspecialchars(trim($_POST['full_name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $company = htmlspecialchars(trim($_POST['company'] ?? ''));
    $address = htmlspecialchars(trim($_POST['address'] ?? ''));
    $city = htmlspecialchars(trim($_POST['city'] ?? ''));
    $state = htmlspecialchars(trim($_POST['state'] ?? ''));
    $preferred_date = htmlspecialchars(trim($_POST['preferred_date'] ?? ''));
    $project_description = htmlspecialchars(trim($_POST['project_description'] ?? ''));
    
    // Collect selected services
    $services = isset($_POST['services']) ? $_POST['services'] : [];
    $custom_service = htmlspecialchars(trim($_POST['custom_service'] ?? ''));
    
    // Add custom service if provided
    if (!empty($custom_service)) {
        $services[] = "Custom: " . $custom_service;
    }
    
    $services_list = !empty($services) ? implode(", ", $services) : "None selected";
    
    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) || empty($company) || empty($address) || empty($city) || empty($state)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }
    
    // Email subject
    $subject = "New Site Survey Request - " . $full_name;
    
    // Email body (HTML format)
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
            .header { background: #13f29d; color: #0a0a0a; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { background: #fff; padding: 30px; border-radius: 0 0 8px 8px; }
            .field { margin-bottom: 15px; }
            .field label { font-weight: bold; color: #13f29d; display: block; margin-bottom: 5px; }
            .field p { margin: 0; padding: 10px; background: #f5f5f5; border-radius: 4px; }
            .footer { text-align: center; margin-top: 20px; color: #777; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>🆕 New Site Survey Request</h2>
            </div>
            <div class='content'>
                <h3>Personal Information</h3>
                <div class='field'>
                    <label>Full Name:</label>
                    <p>{$full_name}</p>
                </div>
                <div class='field'>
                    <label>Email:</label>
                    <p>{$email}</p>
                </div>
                <div class='field'>
                    <label>Phone:</label>
                    <p>{$phone}</p>
                </div>
                <div class='field'>
                    <label>Company:</label>
                    <p>{$company}</p>
                </div>
                
                <h3>Location Details</h3>
                <div class='field'>
                    <label>Address:</label>
                    <p>{$address}</p>
                </div>
                <div class='field'>
                    <label>City:</label>
                    <p>{$city}</p>
                </div>
                <div class='field'>
                    <label>State:</label>
                    <p>{$state}</p>
                </div>
                
                <h3>Services Required</h3>
                <div class='field'>
                    <p>{$services_list}</p>
                </div>
                
                <h3>Additional Details</h3>
                <div class='field'>
                    <label>Preferred Survey Date:</label>
                    <p>" . (!empty($preferred_date) ? $preferred_date : 'Not specified') . "</p>
                </div>
                <div class='field'>
                    <label>Project Description:</label>
                    <p>" . (!empty($project_description) ? nl2br($project_description) : 'Not provided') . "</p>
                </div>
                
                <div class='footer'>
                    <p>This request was submitted on " . date('F j, Y, g:i a') . "</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Site Survey <noreply@yourdomain.com>" . "\r\n";
    $headers .= "Reply-To: {$email}" . "\r\n";
    
    // Send email to all recipients
    $success = true;
    foreach ($recipients as $recipient) {
        if (!mail($recipient, $subject, $message, $headers)) {
            $success = false;
        }
    }
    
    // Return response
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Survey request submitted successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send email. Please try again.']);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
