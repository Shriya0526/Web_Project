<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set response header
header('Content-Type: application/json');

// Email recipients
$to_emails = [
    'shriyadixit56@gmail.com',
    'lileshnimkar22@gmail.com'
];

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get JSON data
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Validate required fields
if (empty($data['selectedServices']) || empty($data['formData'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required data']);
    exit;
}

$selectedServices = $data['selectedServices'];
$formData = $data['formData'];
$pricing = $data['pricing'];
$referenceNumber = $data['referenceNumber'];

// Add timestamp to data
$data['submitted_at'] = date('Y-m-d H:i:s');

try {
    // ============================================
    // SAVE TO JSON FILE (Works on localhost)
    // ============================================
    $filename = 'amc-quotes.json';
    $quotes = [];

    // Read existing quotes if file exists
    if (file_exists($filename)) {
        $existing_data = file_get_contents($filename);
        $quotes = json_decode($existing_data, true) ?: [];
    }

    // Add new quote
    $quotes[] = $data;

    // Save to JSON file
    file_put_contents($filename, json_encode($quotes, JSON_PRETTY_PRINT));

    // ============================================
    // CREATE READABLE LOG FILE
    // ============================================
    $log_message = "\n\n========================================\n";
    $log_message .= "NEW AMC QUOTE REQUEST\n";
    $log_message .= "========================================\n";
    $log_message .= "Reference Number: " . $referenceNumber . "\n";
    $log_message .= "Submitted: " . date('d M Y, h:i A') . "\n\n";

    $log_message .= "--- SELECTED SERVICES ---\n";
    foreach ($selectedServices as $service) {
        $log_message .= "• {$service['name']} ({$service['category']})\n";
    }

    $log_message .= "\n--- COMPANY INFORMATION ---\n";
    $log_message .= "Company: " . $formData['companyName'] . "\n";
    $log_message .= "Industry: " . $formData['industryType'] . "\n";
    $log_message .= "Employees: " . $formData['employeeCount'] . "\n";
    $log_message .= "Workstations: " . $formData['workstations'] . "\n";
    $log_message .= "Servers: " . $formData['servers'] . "\n";

    $log_message .= "\n--- CONTACT DETAILS ---\n";
    $log_message .= "Name: " . $formData['contactName'] . "\n";
    $log_message .= "Email: " . $formData['contactEmail'] . "\n";
    $log_message .= "Phone: " . $formData['contactPhone'] . "\n";

    if (!empty($formData['requirements'])) {
        $log_message .= "\n--- SPECIAL REQUIREMENTS ---\n";
        $log_message .= $formData['requirements'] . "\n";
    }

    $log_message .= "\n--- PRICING SUMMARY ---\n";
    $log_message .= "Categories Selected: " . $pricing['categories'] . "\n";
    $log_message .= "Price per Category: ₹" . $pricing['pricePerCategory'] . "\n";
    $log_message .= "Subtotal: ₹" . $pricing['subtotal'] . "\n";
    $log_message .= "GST (18%): ₹" . $pricing['gst'] . "\n";
    $log_message .= "TOTAL MONTHLY COST: ₹" . $pricing['total'] . "\n";
    $log_message .= "========================================\n\n";

    file_put_contents('amc-quotes.log', $log_message, FILE_APPEND);

    // ============================================
    // BUILD HTML EMAIL
    // ============================================
    $subject = "New AMC Quote Request - " . $referenceNumber;

    $emailBody = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
        .header { background: linear-gradient(135deg, #13f29d, #0ec47d); color: #0a0a0a; padding: 30px 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .header h1 { margin: 0; font-size: 28px; }
        .content { background: #fff; padding: 30px; border-radius: 0 0 10px 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section { margin-bottom: 25px; }
        .section-title { color: #13f29d; font-size: 20px; font-weight: bold; margin-bottom: 15px; border-bottom: 2px solid #13f29d; padding-bottom: 8px; }
        .service-item { background: #f0fdf7; padding: 12px; margin: 8px 0; border-left: 4px solid #13f29d; border-radius: 5px; }
        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .info-label { font-weight: bold; color: #555; }
        .info-value { color: #333; }
        .pricing-box { background: linear-gradient(135deg, #f0fdf7, #e6fcf5); padding: 20px; border-radius: 10px; margin-top: 20px; border: 2px solid #13f29d; }
        .total-price { font-size: 24px; font-weight: bold; color: #13f29d; text-align: center; margin-top: 15px; }
        .footer { text-align: center; padding: 20px; color: #888; font-size: 12px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🎉 New AMC Quote Request</h1>
            <p style='margin:5px 0;font-size:14px'>Reference: {$referenceNumber}</p>
        </div>
        
        <div class='content'>
            <div class='section'>
                <div class='section-title'>📦 Selected Service Categories</div>";

    foreach ($selectedServices as $service) {
        $emailBody .= "
                <div class='service-item'>
                    <strong>{$service['name']}</strong><br>
                    <small style='color:#666'>{$service['category']}</small>
                </div>";
    }

    $emailBody .= "
            </div>
            
            <div class='section'>
                <div class='section-title'>🏢 Company Information</div>
                <div class='info-row'>
                    <span class='info-label'>Company Name:</span>
                    <span class='info-value'>{$formData['companyName']}</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Industry:</span>
                    <span class='info-value'>{$formData['industryType']}</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Number of Employees:</span>
                    <span class='info-value'>{$formData['employeeCount']}</span>
                </div>
            </div>
            
            <div class='section'>
                <div class='section-title'>💻 Technical Requirements</div>
                <div class='info-row'>
                    <span class='info-label'>Workstations/PCs:</span>
                    <span class='info-value'>{$formData['workstations']}</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Servers:</span>
                    <span class='info-value'>{$formData['servers']}</span>
                </div>
            </div>
            
            <div class='section'>
                <div class='section-title'>👤 Contact Information</div>
                <div class='info-row'>
                    <span class='info-label'>Name:</span>
                    <span class='info-value'>{$formData['contactName']}</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Email:</span>
                    <span class='info-value'><a href='mailto:{$formData['contactEmail']}'>{$formData['contactEmail']}</a></span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Phone:</span>
                    <span class='info-value'><a href='tel:{$formData['contactPhone']}'>{$formData['contactPhone']}</a></span>
                </div>
            </div>";

    if (!empty($formData['requirements'])) {
        $emailBody .= "
            <div class='section'>
                <div class='section-title'>📝 Special Requirements</div>
                <p style='padding:15px;background:#f8f8f8;border-radius:8px;color:#555'>{$formData['requirements']}</p>
            </div>";
    }

    $emailBody .= "
            <div class='pricing-box'>
                <div class='section-title' style='border:none;padding-bottom:0'>💰 Pricing Summary</div>
                <div class='info-row'>
                    <span class='info-label'>Selected Categories:</span>
                    <span class='info-value'>{$pricing['categories']} x ₹{$pricing['pricePerCategory']}</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Subtotal:</span>
                    <span class='info-value'>₹{$pricing['subtotal']}</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>GST (18%):</span>
                    <span class='info-value'>₹{$pricing['gst']}</span>
                </div>
                <div class='total-price'>
                    Total Monthly Cost: ₹{$pricing['total']}
                </div>
                <p style='text-align:center;color:#666;font-size:12px;margin-top:15px'>
                    💡 Full Elite Plan (4 categories) = ₹50,000/month
                </p>
            </div>
            
            <div style='margin-top:25px;padding:20px;background:#f8f9fa;border-radius:8px;text-align:center'>
                <p style='margin:0;color:#666;font-size:14px'>
                    <strong>Submitted:</strong> " . date('d M Y, h:i A') . "
                </p>
            </div>
        </div>
        
        <div class='footer'>
            <p><strong>HackersHaven</strong></p>
            <p>Elite IT & Networking AMC Services</p>
            <p>This is an automated notification from your AMC Quote Form</p>
        </div>
    </div>
</body>
</html>
";

    // ============================================
    // SEND EMAILS
    // ============================================
    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: HackersHaven Haven AMC <noreply@hackershaven.com>',
        'Reply-To: ' . $formData['contactEmail'],
        'X-Mailer: PHP/' . phpversion()
    ];

    $headers_string = implode("\r\n", $headers);

    // Try to send emails (will work on production, may fail on localhost)
    $email_sent = false;
    $failed_emails = [];

    foreach ($to_emails as $to_email) {
        if (@mail($to_email, $subject, $emailBody, $headers_string)) {
            $email_sent = true;
        } else {
            $failed_emails[] = $to_email;
        }
    }

    // ============================================
    // SEND RESPONSE
    // ============================================
    // Always return success since we saved to file
    echo json_encode([
        'success' => true,
        'message' => 'Quote request saved successfully! ' .
            ($email_sent ? 'Email notifications sent to Shriya & Lilesh.' : 'Check amc-quotes.log for details.'),
        'saved_to_file' => true,
        'email_sent' => $email_sent,
        'reference' => $referenceNumber
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
