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
    $service_type = htmlspecialchars(trim($_POST['service_type'] ?? ''));
    $custom_service_quote = htmlspecialchars(trim($_POST['custom_service_quote'] ?? ''));
    $project_size = htmlspecialchars(trim($_POST['project_size'] ?? ''));
    $requirements = htmlspecialchars(trim($_POST['requirements'] ?? ''));
    $timeline = htmlspecialchars(trim($_POST['timeline'] ?? ''));
    $city = htmlspecialchars(trim($_POST['city'] ?? ''));

    // Handle custom service
    if ($service_type === 'Other' && !empty($custom_service_quote)) {
        $service_type = "Other: " . $custom_service_quote;
    }

    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) || empty($service_type) || empty($project_size) || empty($requirements)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }

    // Validate phone number (basic check)
    if (!preg_match('/^[\d\s\-\+\(\)]{10,}$/', $phone)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
        exit;
    }

    // Format project size
    $project_size_formatted = ucfirst($project_size);

    // Format timeline
    $timeline_labels = [
        'urgent' => 'Urgent (Within 1 week)',
        'soon' => 'Soon (2-4 weeks)',
        'flexible' => 'Flexible (1-2 months)',
        'planning' => 'Just Planning'
    ];
    $timeline_formatted = !empty($timeline) ? $timeline_labels[$timeline] : 'Not specified';

    // Generate unique reference ID
    $reference_id = 'QR-' . date('Ymd') . '-' . strtoupper(substr(md5($email . time()), 0, 6));

    // Email subject
    $subject = "🎯 New Quote Request - " . $full_name . " [Ref: " . $reference_id . "]";

    // Email body with enhanced styling
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                line-height: 1.6; 
                color: #333; 
                margin: 0;
                padding: 0;
                background-color: #f4f4f4;
            }
            .container { 
                max-width: 650px; 
                margin: 20px auto; 
                background: #ffffff; 
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            .header { 
                background: linear-gradient(135deg, #13f29d 0%, #0fb885 100%);
                color: #0a0a0a; 
                padding: 30px 20px; 
                text-align: center; 
            }
            .header h2 {
                margin: 0 0 10px 0;
                font-size: 26px;
                font-weight: 700;
            }
            .reference {
                display: inline-block;
                background: rgba(10,10,10,0.15);
                padding: 8px 16px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: 0.5px;
            }
            .content { 
                padding: 30px; 
            }
            .section-title {
                color: #13f29d;
                font-size: 18px;
                font-weight: 600;
                margin: 25px 0 15px 0;
                padding-bottom: 8px;
                border-bottom: 2px solid #13f29d;
            }
            .field { 
                margin-bottom: 15px; 
                display: flex;
                border-bottom: 1px solid #efefef;
                padding: 12px 0;
            }
            .field:last-child {
                border-bottom: none;
            }
            .field label { 
                font-weight: 600; 
                color: #555; 
                min-width: 150px;
                margin-right: 15px;
            }
            .field-value {
                flex: 1;
                color: #333;
            }
            .field-value a {
                color: #13f29d;
                text-decoration: none;
            }
            .requirements-box {
                background: #f9f9f9;
                padding: 15px;
                border-radius: 8px;
                border: 1px solid #e0e0e0;
                margin-top: 10px;
            }
            .footer { 
                text-align: center; 
                padding: 20px; 
                background: #f9f9f9;
                color: #777; 
                font-size: 12px; 
                border-top: 1px solid #e0e0e0;
            }
            .footer strong {
                color: #13f29d;
            }
            .badge {
                display: inline-block;
                padding: 4px 10px;
                background: #13f29d;
                color: #0a0a0a;
                border-radius: 12px;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            .urgent {
                background: #ff4444;
                color: #fff;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>💰 New Quote Request</h2>
                <span class='reference'>Reference: {$reference_id}</span>
            </div>
            <div class='content'>
                <h3 class='section-title'>👤 Contact Information</h3>
                <div class='field'>
                    <label>Full Name:</label>
                    <div class='field-value'><strong>{$full_name}</strong></div>
                </div>
                <div class='field'>
                    <label>Email:</label>
                    <div class='field-value'><a href='mailto:{$email}'>{$email}</a></div>
                </div>
                <div class='field'>
                    <label>Phone:</label>
                    <div class='field-value'><a href='tel:{$phone}'>{$phone}</a></div>
                </div>
                <div class='field'>
                    <label>Company:</label>
                    <div class='field-value'>" . (!empty($company) ? $company : '<em style="color:#999;">Not provided</em>') . "</div>
                </div>
                
                <h3 class='section-title'>🛠️ Service Details</h3>
                <div class='field'>
                    <label>Primary Service:</label>
                    <div class='field-value'><strong>{$service_type}</strong></div>
                </div>
                <div class='field'>
                    <label>Project Size:</label>
                    <div class='field-value'><span class='badge'>{$project_size_formatted}</span></div>
                </div>
                
                <h3 class='section-title'>📝 Project Requirements</h3>
                <div class='requirements-box'>
                    " . nl2br($requirements) . "
                </div>
                
                <h3 class='section-title'>⏰ Timeline & Location</h3>
                <div class='field'>
                    <label>Timeline:</label>
                    <div class='field-value'>" . ($timeline === 'urgent' ? "<span class='badge urgent'>{$timeline_formatted}</span>" : $timeline_formatted) . "</div>
                </div>
                <div class='field'>
                    <label>City:</label>
                    <div class='field-value'>" . (!empty($city) ? $city : '<em style="color:#999;">Not specified</em>') . "</div>
                </div>
            </div>
            <div class='footer'>
                <p><strong>Submitted:</strong> " . date('l, F j, Y \a\t g:i A') . "</p>
                <p style='margin:10px 0 0 0; color:#999; font-size:11px;'>
                    This is an automated email from your Quote Request System
                </p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Quote Request <noreply@yourdomain.com>" . "\r\n";
    $headers .= "Reply-To: {$email}" . "\r\n";
    $headers .= "X-Priority: 1" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

    // Send email to all recipients
    $success = true;
    $failed_recipients = [];

    foreach ($recipients as $recipient) {
        if (!mail($recipient, $subject, $message, $headers)) {
            $success = false;
            $failed_recipients[] = $recipient;
        }
    }

    // Send auto-reply confirmation to customer
    $customer_subject = "✅ Thank you for your quote request! [Ref: " . $reference_id . "]";
    $customer_message = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                line-height: 1.6; 
                color: #333; 
                margin: 0; 
                padding: 0; 
                background-color: #f4f4f4; 
            }
            .container { 
                max-width: 600px; 
                margin: 20px auto; 
                background: #ffffff; 
                border-radius: 12px; 
                overflow: hidden; 
                box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            }
            .header { 
                background: linear-gradient(135deg, #13f29d 0%, #0fb885 100%); 
                color: #0a0a0a; 
                padding: 30px; 
                text-align: center; 
            }
            .header h2 { 
                margin: 0; 
                font-size: 24px; 
            }
            .content { 
                padding: 30px; 
            }
            .content p { 
                margin: 0 0 15px 0; 
            }
            .highlight-box { 
                background: #f8fffc; 
                border-left: 4px solid #13f29d; 
                padding: 15px 20px; 
                margin: 20px 0; 
                border-radius: 0 6px 6px 0; 
            }
            .highlight-box strong {
                color: #13f29d;
            }
            ul {
                padding-left: 20px;
                margin: 15px 0;
            }
            ul li {
                margin-bottom: 8px;
                color: #555;
            }
            .footer { 
                text-align: center; 
                padding: 20px; 
                background: #f9f9f9; 
                color: #777; 
                font-size: 12px; 
                border-top: 1px solid #e0e0e0; 
            }
            .cta-button {
                display: inline-block;
                background: #13f29d;
                color: #0a0a0a;
                padding: 12px 30px;
                border-radius: 25px;
                text-decoration: none;
                font-weight: 600;
                margin: 15px 0;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>✅ Quote Request Received!</h2>
            </div>
            <div class='content'>
                <p>Dear <strong>{$full_name}</strong>,</p>
                <p>Thank you for submitting your quote request! We have successfully received your inquiry and our team is already reviewing it.</p>
                
                <div class='highlight-box'>
                    <strong>📋 Reference ID:</strong> {$reference_id}<br>
                    <strong>🛠️ Service:</strong> {$service_type}<br>
                    <strong>📅 Submitted:</strong> " . date('F j, Y \a\t g:i A') . "
                </div>
                
                <p><strong>What happens next?</strong></p>
                <ul>
                    <li>✅ Our team will review your requirements within 24 hours</li>
                    <li>💰 We'll prepare a customized quote based on your needs</li>
                    <li>📧 You'll receive a detailed proposal via email</li>
                    <li>📞 We'll schedule a consultation call if needed</li>
                </ul>
                
                <p>If you have any urgent questions, feel free to reply to this email or contact us directly.</p>
                
                <p style='margin-top: 25px;'>Best regards,<br><strong>Your Team</strong></p>
            </div>
            <div class='footer'>
                <p>This is an automated confirmation email</p>
                <p style='margin-top:10px; color:#999;'>Please do not reply to this email</p>
            </div>
        </div>
    </body>
    </html>
    ";

    $customer_headers = "MIME-Version: 1.0" . "\r\n";
    $customer_headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $customer_headers .= "From: Your Company <noreply@hackershaven.com>" . "\r\n";
    $customer_headers .= "Reply-To: lileshnimkar22@gmail.com" . "\r\n";

    // Send auto-reply to customer
    $customer_email_sent = mail($email, $customer_subject, $customer_message, $customer_headers);

    // Return response
    if ($success) {
        $response_data = [
            'success' => true,
            'message' => 'Quote request submitted successfully!',
            'reference_id' => $reference_id,
            'customer_email_sent' => $customer_email_sent,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        echo json_encode($response_data);
    } else {
        $response_data = [
            'success' => false,
            'message' => 'Failed to send email to some recipients. Please try again.',
            'failed_recipients' => $failed_recipients
        ];
        echo json_encode($response_data);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
