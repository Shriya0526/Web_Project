<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set response header
header('Content-Type: application/json');

// Email recipients
$recipients = [
    'lileshnimkar22@gmail.com',
    'shriyadixit56@gmail.com'
];

// Plan color configuration
$plan_colors = [
    'basic' => [
        'primary' => '#9333ea',
        'secondary' => '#a855f7',
        'name' => 'Basic Plan',
        'icon' => '🚀',
        'text_color' => '#ffffff',
        'price' => '₹9,999'
    ],
    'pro' => [
        'primary' => '#00ff99',
        'secondary' => '#33ffaa',
        'name' => 'Pro Plan',
        'icon' => '⭐',
        'text_color' => '#0a0a0a',
        'price' => '₹19,999'
    ],
    'enterprise' => [
        'primary' => '#00bfff',
        'secondary' => '#38d9ff',
        'name' => 'Enterprise Plan',
        'icon' => '🛡️',
        'text_color' => '#ffffff',
        'price' => '₹49,999'
    ],
    'managed' => [
        'primary' => '#00bfff',
        'secondary' => '#38d9ff',
        'name' => 'Managed Services Plan',
        'icon' => '🛡️',
        'text_color' => '#ffffff',
        'price' => 'Custom'
    ]
];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and collect form data
    $full_name = htmlspecialchars(trim($_POST['full_name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $company = htmlspecialchars(trim($_POST['company'] ?? ''));
    $users = htmlspecialchars(trim($_POST['users'] ?? ''));
    $requirements = htmlspecialchars(trim($_POST['requirements'] ?? ''));
    
    // Get plan type from form
    $plan_type = strtolower(htmlspecialchars(trim($_POST['plan_type'] ?? '')));
    $plan_price = htmlspecialchars(trim($_POST['plan_price'] ?? ''));
    
    // Validate plan type
    if (!isset($plan_colors[$plan_type])) {
        echo json_encode(['success' => false, 'message' => 'Invalid plan selected.']);
        exit;
    }
    
    $plan_config = $plan_colors[$plan_type];
    $plan_primary_color = $plan_config['primary'];
    $plan_secondary_color = $plan_config['secondary'];
    $plan_name = $plan_config['name'];
    $plan_icon = $plan_config['icon'];
    $plan_text_color = $plan_config['text_color'];
    
    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) || empty($company)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Please fill all required fields.',
            'missing_fields' => array_filter([
                'full_name' => empty($full_name),
                'email' => empty($email),
                'phone' => empty($phone),
                'company' => empty($company)
            ])
        ]);
        exit;
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }
    
    // Validate phone number
    if (!preg_match('/^[\d\s\-\+\(\)]{10,}$/', $phone)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
        exit;
    }
    
    // Generate unique reference ID
    $reference_id = 'PLAN-' . strtoupper($plan_type[0]) . date('Ymd') . '-' . strtoupper(substr(md5($email . time()), 0, 6));
    
    // Email subject
    $subject = "{$plan_icon} New {$plan_name} Subscription - {$full_name} [Ref: {$reference_id}]";
    
    // Email body with enhanced styling (Team Email)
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
                background: linear-gradient(135deg, {$plan_primary_color} 0%, {$plan_secondary_color} 100%);
                color: {$plan_text_color}; 
                padding: 30px 20px; 
                text-align: center; 
            }
            .header h2 {
                margin: 0 0 10px 0;
                font-size: 26px;
                font-weight: 700;
                color: {$plan_text_color};
            }
            .reference {
                display: inline-block;
                background: rgba(10,10,10,0.15);
                padding: 8px 16px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: 0.5px;
                color: {$plan_text_color};
            }
            .plan-badge {
                display: inline-block;
                background: rgba(255,255,255,0.2);
                padding: 6px 16px;
                border-radius: 20px;
                font-size: 14px;
                font-weight: 700;
                margin-top: 10px;
                color: {$plan_text_color};
            }
            .content { 
                padding: 30px; 
            }
            .section-title {
                color: {$plan_primary_color};
                font-size: 18px;
                font-weight: 600;
                margin: 25px 0 15px 0;
                padding-bottom: 8px;
                border-bottom: 2px solid {$plan_primary_color};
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
                color: {$plan_primary_color};
                text-decoration: none;
            }
            .price-box {
                background: rgba(" . hexToRgb($plan_primary_color) . ", 0.08);
                padding: 20px;
                border-radius: 10px;
                border: 2px solid {$plan_primary_color};
                margin-top: 20px;
                text-align: center;
            }
            .price-amount {
                font-size: 32px;
                font-weight: 800;
                color: {$plan_primary_color};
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
                color: {$plan_primary_color};
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>{$plan_icon} New Plan Subscription</h2>
                <span class='plan-badge'>{$plan_name}</span><br>
                <span class='reference'>Reference: {$reference_id}</span>
            </div>
            <div class='content'>
                <h3 class='section-title'>👤 Subscriber Information</h3>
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
                    <div class='field-value'><strong>{$company}</strong></div>
                </div>
                " . (!empty($users) ? "<div class='field'><label>Number of Users:</label><div class='field-value'>{$users}</div></div>" : "") . "
                
                <h3 class='section-title'>📦 Subscription Details</h3>
                <div class='price-box'>
                    <div style='font-size: 18px; color: #555; margin-bottom: 10px;'>Selected Plan</div>
                    <div style='font-size: 24px; font-weight: 700; color: {$plan_primary_color}; margin-bottom: 5px;'>{$plan_icon} {$plan_name}</div>
                    <div class='price-amount'>{$plan_price}<span style='font-size: 16px; font-weight: normal;'>/month</span></div>
                </div>
                
                " . (!empty($requirements) ? "<h3 class='section-title'>📝 Special Requirements</h3><div class='requirements-box'>" . nl2br($requirements) . "</div>" : "") . "
            </div>
            <div class='footer'>
                <p><strong>Submitted:</strong> " . date('l, F j, Y \a\t g:i A') . "</p>
                <p style='margin:10px 0 0 0; color:#999; font-size:11px;'>
                    This is an automated email from your Plan Subscription System
                </p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$plan_name} Subscription <noreply@hackershaven.com>" . "\r\n";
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
    
    // Customer auto-reply email
    $customer_subject = "✅ Welcome to {$plan_name}! [Ref: " . $reference_id . "]";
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
                background: linear-gradient(135deg, {$plan_primary_color} 0%, {$plan_secondary_color} 100%); 
                color: {$plan_text_color}; 
                padding: 30px; 
                text-align: center; 
            }
            .header h2 { 
                margin: 0; 
                font-size: 24px;
                color: {$plan_text_color};
            }
            .content { 
                padding: 30px; 
            }
            .content p { 
                margin: 0 0 15px 0; 
            }
            .highlight-box { 
                background: rgba(" . hexToRgb($plan_primary_color) . ", 0.08); 
                border-left: 4px solid {$plan_primary_color}; 
                padding: 15px 20px; 
                margin: 20px 0; 
                border-radius: 0 6px 6px 0; 
            }
            .highlight-box strong {
                color: {$plan_primary_color};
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
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>{$plan_icon} Welcome to {$plan_name}!</h2>
            </div>
            <div class='content'>
                <p>Dear <strong>{$full_name}</strong>,</p>
                <p>Thank you for subscribing to our <strong>{$plan_name}</strong>! We're excited to have you on board.</p>
                
                <div class='highlight-box'>
                    <strong>📋 Reference ID:</strong> {$reference_id}<br>
                    <strong>{$plan_icon} Plan:</strong> {$plan_name}<br>
                    <strong>💰 Price:</strong> {$plan_price}/month<br>
                    <strong>📅 Submitted:</strong> " . date('F j, Y \a\t g:i A') . "
                </div>
                
                <p><strong>What happens next?</strong></p>
                <ul>
                    <li>✅ Our team will review your subscription within 24 hours</li>
                    <li>📧 You'll receive account setup instructions via email</li>
                    <li>🔑 Access credentials will be sent once activated</li>
                    <li>📞 Our onboarding team will contact you for setup assistance</li>
                </ul>
                
                <p>If you have any questions, feel free to reply to this email.</p>
                
                <p style='margin-top: 25px;'>Best regards,<br><strong>The HackersHaven Team</strong></p>
            </div>
            <div class='footer'>
                <p>This is an automated confirmation email</p>
                <p style='margin-top:10px; color:#999;'>Reference: {$reference_id}</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $customer_headers = "MIME-Version: 1.0" . "\r\n";
    $customer_headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $customer_headers .= "From: HackersHaven Subscriptions <noreply@hackershaven.com>" . "\r\n";
    $customer_headers .= "Reply-To: lileshnimkar22@gmail.com" . "\r\n";
    
    // Send auto-reply to customer
    $customer_email_sent = mail($email, $customer_subject, $customer_message, $customer_headers);
    
    // Return response
    if ($success) {
        $response_data = [
            'success' => true,
            'message' => 'Subscription request submitted successfully!',
            'reference_id' => $reference_id,
            'plan' => $plan_name,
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

// Helper function to convert hex to RGB
function hexToRgb($hex) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    return "$r, $g, $b";
}
?>
