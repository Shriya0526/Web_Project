<?php
session_start();

// ============================================
// FORM SUBMISSION HANDLER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $plan_type        = htmlspecialchars(trim($_POST['plan_type']));
    $first_name       = htmlspecialchars(trim($_POST['first_name']));
    $last_name        = htmlspecialchars(trim($_POST['last_name']));
    $email            = htmlspecialchars(trim($_POST['email']));
    $phone            = htmlspecialchars(trim($_POST['phone']));
    $company          = htmlspecialchars(trim($_POST['company']));
    $camera_count     = htmlspecialchars(trim($_POST['camera_count']));
    $nvr_storage      = htmlspecialchars(trim($_POST['nvr_storage']));
    $server_type      = htmlspecialchars(trim($_POST['server_type']));
    $remote_monitoring= htmlspecialchars(trim($_POST['remote_monitoring']));
    $location         = htmlspecialchars(trim($_POST['location']));
    $install_date     = htmlspecialchars(trim($_POST['install_date']));
    $message          = htmlspecialchars(trim($_POST['message']));
    
    // Email recipients (comma-separated)
    $to = 'shriyadixit56@gmail.com,lileshnimkar22@gmail.com';
    
    // Email subject
    $subject = '⭐ New Pro Plan Quote Request from ' . $first_name . ' ' . $last_name;
    
    // Display mappings
    $server_display = [
        'basic'       => 'Basic Server (File Storage)',
        'application' => 'Application Server',
        'database'    => 'Database Server',
        'custom'      => 'Custom Configuration'
    ];
    
    $monitoring_display = [
        'yes'   => 'Yes, Required',
        'no'    => 'No, Not Needed',
        'maybe' => 'Unsure, Need Consultation'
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
                background: linear-gradient(135deg, #00ff99 0%, #00cc7a 100%);
                padding: 40px 30px; 
                text-align: center; 
                color: #0a0a0a;
            }
            .header h1 { 
                margin: 0 0 10px 0; 
                font-size: 32px;
                font-weight: 700;
            }
            .plan-badge {
                display: inline-block;
                background: rgba(10, 10, 10, 0.2);
                padding: 8px 20px;
                border-radius: 20px;
                font-size: 14px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .popular-badge {
                display: inline-block;
                background: rgba(255, 215, 0, 0.9);
                color: #0a0a0a;
                padding: 6px 15px;
                border-radius: 15px;
                font-size: 12px;
                font-weight: 700;
                margin-left: 10px;
            }
            .content { padding: 40px 30px; }
            .section-title {
                font-size: 18px;
                font-weight: 700;
                color: #00ff99;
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
                background: linear-gradient(135deg, #00ff99, #00cc7a);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 15px;
                flex-shrink: 0;
                font-size: 18px;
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
                border-left: 3px solid #00ff99;
                color: #333;
                font-size: 15px;
                border-radius: 5px;
            }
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
                background: linear-gradient(135deg, #00ff99, #00cc7a);
                color: #0a0a0a;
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
                <h1>⭐ Pro Plan Quote Request</h1>
                <div class='plan-badge'>PRO PLAN <span class='popular-badge'>MOST POPULAR</span></div>
            </div>
            
            <div class='content'>
                <div class='highlight'>
                    📋 Quote Request from {$first_name} {$last_name}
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
                        <div class='field-value'><a href='mailto:{$email}' style='color:#00cc7a; text-decoration:none;'>{$email}</a></div>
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
                    <div class='field-icon'>📹</div>
                    <div class='field-content'>
                        <div class='field-label'>Number of Cameras</div>
                        <div class='field-value'>{$camera_count} Cameras</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>💾</div>
                    <div class='field-content'>
                        <div class='field-label'>NVR Storage Requirement</div>
                        <div class='field-value'>" . strtoupper($nvr_storage) . "</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>🖥️</div>
                    <div class='field-content'>
                        <div class='field-label'>Server Requirements</div>
                        <div class='field-value'>" . (isset($server_display[$server_type]) ? $server_display[$server_type] : $server_type) . "</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>📡</div>
                    <div class='field-content'>
                        <div class='field-label'>Remote Monitoring</div>
                        <div class='field-value'>" . (isset($monitoring_display[$remote_monitoring]) ? $monitoring_display[$remote_monitoring] : $remote_monitoring) . "</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>📍</div>
                    <div class='field-content'>
                        <div class='field-label'>Site Location</div>
                        <div class='field-value'>{$location}</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>📅</div>
                    <div class='field-content'>
                        <div class='field-label'>Preferred Installation Date</div>
                        <div class='field-value'>" . ($install_date ? date('F d, Y', strtotime($install_date)) : 'To be discussed') . "</div>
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
                <p>This email was sent from the Pro Plan Quote Request Form</p>
                <p>&copy; 2025 HackersHaven. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    // use a real mailbox on your domain
    $headers .= "From: HackersHaven <no-reply@hackershaven.tech>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: no-reply@hackershaven.tech\r\n";
    
    // Send single email to both recipients
    $sent = mail($to, $subject, $email_body, $headers);
    
    if ($sent) {
        $success_message = "✅ Your quote request has been sent successfully! We'll contact you within 24 hours.";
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
    <title>Get Quote - Pro Plan | HackersHaven</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --plan-color: #00ff99;
            --plan-color-light: #00ffcc;
            --plan-color-rgb: 0, 255, 153;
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
        
        /* Animated Grid Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(0, 255, 153, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 153, 0.03) 1px, transparent 1px);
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
            border: 3px solid rgba(var(--plan-color-rgb), 0.4);
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 255, 153, 0.3);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(50px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Rotating Border Effect */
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

        /* Shimmer Effect */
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
            background: linear-gradient(135deg, var(--plan-color), #00cc77);
            color: #0a0a0a;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1.5px;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(var(--plan-color-rgb), 0.5);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 5px 20px rgba(var(--plan-color-rgb), 0.5); }
            50% { transform: scale(1.05); box-shadow: 0 8px 30px rgba(var(--plan-color-rgb), 0.7); }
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

        .btn-submit {
            background: linear-gradient(135deg, var(--plan-color), #00cc77);
            color: #0a0a0a;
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
            background: linear-gradient(135deg, var(--plan-color-light), var(--plan-color));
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
        
        /* Alert Messages */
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
            background: rgba(0, 255, 153, 0.15);
            border: 2px solid var(--plan-color);
            color: var(--plan-color);
        }
        
        .alert-danger {
            background: rgba(255, 51, 102, 0.15);
            border: 2px solid #ff3366;
            color: #ff3366;
        }
        
        /* Responsive */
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

                <span class="plan-badge"><i class="fas fa-star me-2"></i> Pro Plan - Most Popular</span>
                
                <h1>Request a Quote</h1>
                <p class="plan-description">
                    Our most popular plan for growing businesses. Get enterprise-level security and support.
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
                        <li>CCTV system up to 16 cameras</li>
                        <li>Professional NVR (Network Video Recorder)</li>
                        <li>Basic server installation</li>
                        <li>3-month technical support</li>
                        <li>Remote monitoring capability</li>
                    </ul>
                </div>

                <form method="POST" action="" id="quoteForm">
                    <input type="hidden" name="plan_type" value="pro">

                    <!-- Personal Information -->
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

                    <!-- Pro Plan Specific Fields -->
                    <div class="mb-3">
                        <label class="form-label">Number of Cameras Needed <span class="required">*</span></label>
                        <select class="form-select" name="camera_count" required>
                            <option value="">Select quantity</option>
                            <option value="5-8">5-8 Cameras</option>
                            <option value="9-12">9-12 Cameras</option>
                            <option value="13-16">13-16 Cameras</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NVR Storage Requirement <span class="required">*</span></label>
                        <select class="form-select" name="nvr_storage" required>
                            <option value="">Select storage</option>
                            <option value="1tb">1TB</option>
                            <option value="2tb">2TB</option>
                            <option value="4tb">4TB</option>
                            <option value="8tb">8TB or more</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Server Requirements <span class="required">*</span></label>
                        <select class="form-select" name="server_type" required>
                            <option value="">Select type</option>
                            <option value="basic">Basic Server (File Storage)</option>
                            <option value="application">Application Server</option>
                            <option value="database">Database Server</option>
                            <option value="custom">Custom Configuration</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Remote Monitoring Needed? <span class="required">*</span></label>
                        <select class="form-select" name="remote_monitoring" required>
                            <option value="">Select option</option>
                            <option value="yes">Yes, Required</option>
                            <option value="no">No, Not Needed</option>
                            <option value="maybe">Unsure, Need Consultation</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Site Location <span class="required">*</span></label>
                        <input type="text" class="form-control" name="location" placeholder="City, State/Country" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Installation Date</label>
                        <input type="date" class="form-control" name="install_date">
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
        const dateInput = document.querySelector('input[name="install_date"]');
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
        });
    </script>
</body>
</html>
