<?php
session_start();

// ============================================
// FORM SUBMISSION HANDLER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $plan_type     = htmlspecialchars(trim($_POST['plan_type']));
    $first_name    = htmlspecialchars(trim($_POST['first_name']));
    $last_name     = htmlspecialchars(trim($_POST['last_name']));
    $email         = htmlspecialchars(trim($_POST['email']));
    $phone         = htmlspecialchars(trim($_POST['phone']));
    $company       = htmlspecialchars(trim($_POST['company']));
    $device_count  = htmlspecialchars(trim($_POST['device_count']));
    $services      = isset($_POST['services']) ? $_POST['services'] : [];
    $sla_time      = htmlspecialchars(trim($_POST['sla_time']));
    $infrastructure= htmlspecialchars(trim($_POST['infrastructure']));
    $budget        = htmlspecialchars(trim($_POST['budget']));
    $start_date    = htmlspecialchars(trim($_POST['start_date']));
    $message       = htmlspecialchars(trim($_POST['message']));
    
    // Format services array
    $services_list = empty($services) ? 'None selected' : implode(', ', array_map('htmlspecialchars', $services));
    
    // Email recipients (comma-separated string)
    $to = 'shriyadixit56@gmail.com,lileshnimkar22@gmail.com';
    
    // Email subject
    $subject = '🛡️ New Managed Services Quote Request from ' . $first_name . ' ' . $last_name;
    
    // SLA Display mapping
    $sla_display = [
        '1-hour'    => '1 Hour Response',
        '4-hours'   => '4 Hours Response',
        '8-hours'   => '8 Hours (Business Day)',
        '24-hours'  => '24 Hours Response'
    ];
    
    // Infrastructure Display mapping
    $infra_display = [
        'on-premise' => 'On-Premise Infrastructure',
        'cloud'      => 'Cloud-based Infrastructure',
        'hybrid'     => 'Hybrid (On-Premise + Cloud)',
        'none'       => 'No Infrastructure Yet'
    ];
    
    // Email body (HTML)
    $email_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { 
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                line-height: 1.6; 
                color: #333; 
                margin: 0;
                padding: 0;
                background-color: #f5f5f5;
            }
            .container { 
                max-width: 650px; 
                margin: 30px auto; 
                background: #ffffff;
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            }
            .header { 
                background: linear-gradient(135deg, #00bfff 0%, #38d9ff 100%);
                padding: 40px 30px; 
                text-align: center; 
                color: #ffffff;
            }
            .header h1 { 
                margin: 0 0 10px 0; 
                font-size: 32px;
                font-weight: 700;
            }
            .plan-badge {
                display: inline-block;
                background: rgba(255, 255, 255, 0.2);
                padding: 8px 20px;
                border-radius: 20px;
                font-size: 14px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .content { 
                padding: 40px 30px;
            }
            .section-title {
                font-size: 18px;
                font-weight: 700;
                color: #00bfff;
                margin: 30px 0 15px 0;
                padding-bottom: 10px;
                border-bottom: 2px solid #e0e0e0;
            }
            .field-row { 
                margin-bottom: 20px;
                display: flex;
                align-items: flex-start;
            }
            .field-icon {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, #00bfff, #38d9ff);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 15px;
                flex-shrink: 0;
                font-size: 18px;
                color: #fff;
            }
            .field-content { flex: 1; }
            .field-label { 
                font-weight: 700;
                color: #666;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 5px;
            }
            .field-value { 
                padding: 12px 15px;
                background: #f8f8f8;
                border-left: 3px solid #00bfff;
                color: #333;
                font-size: 15px;
                border-radius: 5px;
            }
            .services-list {
                padding: 12px 15px;
                background: #e3f7ff;
                border-left: 3px solid #00bfff;
                border-radius: 5px;
            }
            .service-item {
                padding: 8px 0;
                border-bottom: 1px solid #c2ebff;
                color: #333;
            }
            .service-item:last-child { border-bottom: none; }
            .footer { 
                background: #f8f8f8;
                padding: 25px 30px;
                text-align: center; 
                color: #666; 
                font-size: 13px;
                border-top: 1px solid #e0e0e0;
            }
            .footer p { margin: 5px 0; }
            .highlight {
                background: linear-gradient(135deg, #00bfff, #38d9ff);
                color: #ffffff;
                padding: 15px 20px;
                border-radius: 10px;
                text-align: center;
                font-weight: 700;
                margin: 20px 0;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🛡️ Managed Services Quote</h1>
                <div class='plan-badge'>MANAGED SERVICES PLAN</div>
            </div>
            
            <div class='content'>
                <div class='highlight'>
                    📋 Enterprise Quote Request from {$first_name} {$last_name}
                </div>
                
                <div class='section-title'>📞 Contact Information</div>
                
                <div class='field-row'>
                    <div class='field-icon'>👤</div>
                    <div class='field-content'>
                        <div class='field-label'>Full Name</div>
                        <div class='field-value'>{$first_name} {$last_name}</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>📧</div>
                    <div class='field-content'>
                        <div class='field-label'>Email Address</div>
                        <div class='field-value'><a href='mailto:{$email}' style='color:#00bfff; text-decoration:none;'>{$email}</a></div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>📱</div>
                    <div class='field-content'>
                        <div class='field-label'>Phone Number</div>
                        <div class='field-value'>{$phone}</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>🏢</div>
                    <div class='field-content'>
                        <div class='field-label'>Company Name</div>
                        <div class='field-value'>{$company}</div>
                    </div>
                </div>
                
                <div class='section-title'>🛠️ Service Requirements</div>
                
                <div class='field-row'>
                    <div class='field-icon'>💻</div>
                    <div class='field-content'>
                        <div class='field-label'>Number of Devices</div>
                        <div class='field-value'>{$device_count} Devices</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>✅</div>
                    <div class='field-content'>
                        <div class='field-label'>Services Required</div>
                        <div class='services-list'>{$services_list}</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>⏱️</div>
                    <div class='field-content'>
                        <div class='field-label'>SLA Response Time</div>
                        <div class='field-value'>" . (isset($sla_display[$sla_time]) ? $sla_display[$sla_time] : $sla_time) . "</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>🖥️</div>
                    <div class='field-content'>
                        <div class='field-label'>Current IT Infrastructure</div>
                        <div class='field-value'>" . (isset($infra_display[$infrastructure]) ? $infra_display[$infrastructure] : $infrastructure) . "</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>💰</div>
                    <div class='field-content'>
                        <div class='field-label'>Estimated Monthly Budget</div>
                        <div class='field-value'>" . ($budget ? $budget : 'Not specified') . "</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>📅</div>
                    <div class='field-content'>
                        <div class='field-label'>Preferred Start Date</div>
                        <div class='field-value'>" . date('F d, Y', strtotime($start_date)) . "</div>
                    </div>
                </div>
                
                " . ($message ? "
                <div class='section-title'>💬 Additional Information</div>
                <div class='field-row'>
                    <div class='field-icon'>💭</div>
                    <div class='field-content'>
                        <div class='field-value'>{$message}</div>
                    </div>
                </div>
                " : "") . "
            </div>
            
            <div class='footer'>
                <p><strong>HackersHaven IT Solutions</strong></p>
                <p>This email was sent from the Managed Services Quote Request Form</p>
                <p>&copy; 2025 HackersHaven. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    // IMPORTANT: no-reply@hackershaven.tech should be a real mailbox on your domain
    $headers .= "From: HackersHaven <no-reply@hackershaven.tech>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: no-reply@hackershaven.tech\r\n";
    
    // Send one email to both recipients
    $sent = mail($to, $subject, $email_body, $headers);
    
    if ($sent) {
        $success_message = "✅ Your quote request has been sent successfully! Our team will contact you within 24 hours.";
    } else {
        $error_message = "❌ Sorry, there was an error sending your request. Please try again or contact us directly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Quote - Managed Plan | HackersHaven</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --plan-color: #00bfff;
            --plan-color-light: #38d9ff;
            --plan-color-rgb: 0, 191, 255;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(0, 191, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 191, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
            pointer-events: none;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .quote-container {
            max-width: 700px;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(24, 24, 27, 0.95), rgba(35, 39, 47, 0.92));
            border-radius: 25px;
            border: 2px solid rgba(var(--plan-color-rgb), 0.3);
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 191, 255, 0.2);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(50px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .quote-container::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: conic-gradient(from 0deg, var(--plan-color), var(--plan-color-light), var(--plan-color));
            border-radius: 25px;
            z-index: -1;
            animation: borderRotate 6s linear infinite;
            filter: blur(10px);
        }
        
        @keyframes borderRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .quote-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(145deg, rgba(24, 24, 27, 0.98), rgba(35, 39, 47, 0.95));
            border-radius: 25px;
            z-index: -1;
        }

        .content::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(var(--plan-color-rgb), 0.1), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { left: -100%; }
            100% { left: 150%; }
        }

        .content {
            position: relative;
            z-index: 1;
        }

        .plan-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--plan-color), var(--plan-color-light));
            color: #ffffff;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1.5px;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(var(--plan-color-rgb), 0.4);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        h1 {
            color: var(--plan-color);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 0 20px rgba(var(--plan-color-rgb), 0.5);
        }

        .plan-description {
            color: #bbb;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .plan-features {
            background: rgba(var(--plan-color-rgb), 0.1);
            border: 1px solid rgba(var(--plan-color-rgb), 0.3);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }
        
        .plan-features:hover {
            background: rgba(var(--plan-color-rgb), 0.15);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(var(--plan-color-rgb), 0.2);
        }

        .plan-features h3 {
            color: var(--plan-color);
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .plan-features ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .plan-features li {
            padding: 0.6rem 0;
            color: #ddd;
            position: relative;
            padding-left: 35px;
            transition: all 0.3s ease;
        }
        
        .plan-features li:hover {
            color: var(--plan-color);
            transform: translateX(5px);
        }

        .plan-features li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--plan-color);
            position: absolute;
            left: 0;
        }

        .form-label {
            color: #ddd;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(var(--plan-color-rgb), 0.3);
            color: #fff;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--plan-color);
            box-shadow: 0 0 20px rgba(var(--plan-color-rgb), 0.3);
            color: #fff;
            outline: none;
        }

        .form-control::placeholder {
            color: #888;
        }

        .form-select option {
            background: #2a2a2a;
            color: #fff;
        }
        
        .form-check {
            padding-left: 2rem;
        }
        
        .form-check-input {
            width: 1.5rem;
            height: 1.5rem;
            margin-top: 0.1rem;
            background-color: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(var(--plan-color-rgb), 0.3);
            cursor: pointer;
        }
        
        .form-check-input:checked {
            background-color: var(--plan-color);
            border-color: var(--plan-color);
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(var(--plan-color-rgb), 0.2);
            border-color: var(--plan-color);
        }
        
        .form-check-label {
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .form-check-label:hover {
            color: var(--plan-color);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--plan-color), var(--plan-color-light));
            color: #ffffff;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 5px 20px rgba(var(--plan-color-rgb), 0.4);
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-submit:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-submit:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(var(--plan-color-rgb), 0.6);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            color: var(--plan-color);
            text-decoration: none;
            margin-bottom: 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border-radius: 25px;
            background: rgba(var(--plan-color-rgb), 0.1);
        }

        .btn-back:hover {
            color: var(--plan-color-light);
            transform: translateX(-5px);
            background: rgba(var(--plan-color-rgb), 0.2);
        }

        .required {
            color: var(--plan-color);
            font-weight: 700;
        }
        
        .alert {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-weight: 600;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            0% { opacity: 0; transform: translateX(-50px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        
        .alert-success {
            background: rgba(0, 191, 255, 0.15);
            border: 2px solid var(--plan-color);
            color: var(--plan-color);
        }
        
        .alert-danger {
            background: rgba(255, 51, 102, 0.15);
            border: 2px solid #ff3366;
            color: #ff3366;
        }
        
        @media (max-width: 768px) {
            .quote-container {
                padding: 2rem 1.5rem;
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="quote-container">
            <div class="content">
                <a href="index.php#pricing" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i> Back to Pricing
                </a>

                <span class="plan-badge"><i class="fas fa-shield-alt me-2"></i> Managed Services Plan</span>
                
                <h1>Request a Quote</h1>
                <p class="plan-description">
                    Complete managed IT services with 24/7 monitoring and priority support. Let us handle your entire IT infrastructure.
                </p>

                <!-- Success/Error Messages -->
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <div class="plan-features">
                    <h3><i class="fas fa-check-circle me-2"></i> What's Included</h3>
                    <ul>
                        <li>24/7 system monitoring</li>
                        <li>Monthly security patching</li>
                        <li>Weekly automated backups</li>
                        <li>SLA response time guarantee</li>
                        <li>Priority technical support</li>
                        <li>Dedicated account manager</li>
                    </ul>
                </div>

                <form method="POST" action="" id="quoteForm">
                    <input type="hidden" name="plan_type" value="managed">

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name <span class="required">*</span></label>
                            <input type="text" class="form-control" name="first_name" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name <span class="required">*</span></label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last Name" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="tel" class="form-control" name="phone" placeholder="Mobile Number" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Company Name <span class="required">*</span></label>
                        <input type="text" class="form-control" name="company" placeholder="Your Company Ltd." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Number of Devices to Monitor <span class="required">*</span></label>
                        <select class="form-select" name="device_count" required>
                            <option value="">Select range</option>
                            <option value="1-10">1-10 Devices</option>
                            <option value="11-25">11-25 Devices</option>
                            <option value="26-50">26-50 Devices</option>
                            <option value="50+">50+ Devices</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Services Required <span class="required">*</span></label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="services[]" value="24/7 Monitoring" id="monitoring">
                            <label class="form-check-label" for="monitoring">24/7 Monitoring</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="services[]" value="Security Patching" id="patching">
                            <label class="form-check-label" for="patching">Security Patching</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="services[]" value="Backup & Recovery" id="backup">
                            <label class="form-check-label" for="backup">Backup & Recovery</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="services[]" value="Helpdesk Support" id="helpdesk">
                            <label class="form-check-label" for="helpdesk">Helpdesk Support</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred SLA Response Time <span class="required">*</span></label>
                        <select class="form-select" name="sla_time" required>
                            <option value="">Select response time</option>
                            <option value="1-hour">1 Hour</option>
                            <option value="4-hours">4 Hours</option>
                            <option value="8-hours">8 Hours (Business Day)</option>
                            <option value="24-hours">24 Hours</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current IT Infrastructure <span class="required">*</span></label>
                        <select class="form-select" name="infrastructure" required>
                            <option value="">Select type</option>
                            <option value="on-premise">On-Premise</option>
                            <option value="cloud">Cloud-based</option>
                            <option value="hybrid">Hybrid (On-Premise + Cloud)</option>
                            <option value="none">No Infrastructure Yet</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estimated Monthly Budget</label>
                        <select class="form-select" name="budget">
                            <option value="">Select range</option>
                            <option value="<₹50,000">Under ₹50,000/month</option>
                            <option value="₹50,000-₹1,00,000">₹50,000 - ₹1,00,000/month</option>
                            <option value="₹1,00,000-₹2,50,000">₹1,00,000 - ₹2,50,000/month</option>
                            <option value="₹2,50,000+">₹2,50,000+/month</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Start Date <span class="required">*</span></label>
                        <input type="date" class="form-control" name="start_date" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Additional Requirements or Questions</label>
                        <textarea class="form-control" name="message" rows="4" placeholder="Tell us about your specific needs..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane me-2"></i> Request Quote
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date to today
        const dateInput = document.querySelector('input[name="start_date"]');
        if (dateInput) {
            dateInput.setAttribute('min', new Date().toISOString().split('T')[0]);
        }
        
        // Form validation
        document.getElementById('quoteForm').addEventListener('submit', function(e) {
            const phone = document.querySelector('input[name="phone"]').value;
            const phoneRegex = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
            
            if (!phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number');
                return false;
            }
            
            const checkboxes = document.querySelectorAll('input[name="services[]"]:checked');
            if (checkboxes.length === 0) {
                e.preventDefault();
                alert('Please select at least one service');
                return false;
            }
        });
    </script>
</body>
</html>
