<?php
session_start();

// ============================================
// FORM SUBMISSION HANDLER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $plan_type = htmlspecialchars(trim($_POST['plan_type']));
    $first_name = htmlspecialchars(trim($_POST['first_name']));
    $last_name = htmlspecialchars(trim($_POST['last_name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $company = htmlspecialchars(trim($_POST['company']));
    $camera_count = htmlspecialchars(trim($_POST['camera_count']));
    $installation_type = htmlspecialchars(trim($_POST['installation_type']));
    $location = htmlspecialchars(trim($_POST['location']));
    $install_date = htmlspecialchars(trim($_POST['install_date']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Email recipients
    $to_shriya = 'shriyadixit56@gmail.com';
    $to_lilesh = 'lileshnimkar22@gmail.com'; // ⚠️ REPLACE WITH ACTUAL EMAIL
    
    // Email subject
    $subject = '💼 New Quote Request - ' . ucfirst($plan_type) . ' Plan from ' . $first_name . ' ' . $last_name;
    
    // Installation type display
    $installation_display = [
        'cctv' => 'CCTV Installation Only',
        'lan' => 'LAN Setup Only',
        'both' => 'Both CCTV & LAN'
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
                background: linear-gradient(135deg, #00ff99 0%, #00bfff 100%);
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
            .content { 
                padding: 40px 30px;
            }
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
                background: linear-gradient(135deg, #00ff99, #00bfff);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 15px;
                flex-shrink: 0;
                font-size: 18px;
            }
            .field-content {
                flex: 1;
            }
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
            .footer p {
                margin: 5px 0;
            }
            .highlight {
                background: linear-gradient(135deg, #00ff99, #00bfff);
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
                <h1>💼 New Quote Request</h1>
                <div class='plan-badge'>" . strtoupper($plan_type) . " PLAN</div>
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
                        <div class='field-value'>" . ($company ? $company : 'Not provided') . "</div>
                    </div>
                </div>
                
                <div class='section-title'>🛠️ Service Requirements</div>
                
                <div class='field-row'>
                    <div class='field-icon'>📹</div>
                    <div class='field-content'>
                        <div class='field-label'>Number of Cameras</div>
                        <div class='field-value'>{$camera_count} Camera(s)</div>
                    </div>
                </div>
                
                <div class='field-row'>
                    <div class='field-icon'>🔧</div>
                    <div class='field-content'>
                        <div class='field-label'>Installation Type</div>
                        <div class='field-value'>" . $installation_display[$installation_type] . "</div>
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
                <p>This email was sent from the Quote Request Form</p>
                <p>&copy; 2025 HackersHaven. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: HackersHaven <noreply@hackershaven.tech>" . "\r\n";
    $headers .= "Reply-To: {$email}" . "\r\n";
    
    // Send emails
    $sent_shriya = mail($to_shriya, $subject, $email_body, $headers);
    $sent_lilesh = mail($to_lilesh, $subject, $email_body, $headers);
    
    if ($sent_shriya && $sent_lilesh) {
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
    <title>Get Quote - Basic Plan | HackersHaven</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --plan-color: #00ff99;
            --plan-color-light: #00bfff;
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
            border: 2px solid rgba(var(--plan-color-rgb), 0.3);
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 255, 153, 0.2);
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
        .quote-container .content::before {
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
            color: #0a0a0a;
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

        .btn-submit {
            background: linear-gradient(135deg, var(--plan-color), var(--plan-color-light));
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

                <span class="plan-badge"><i class="fas fa-rocket me-2"></i> Basic Plan</span>
                
                <h1>Request a Quote</h1>
                <p class="plan-description">
                    Perfect for small businesses and startups. Get a customized quote for your Basic plan requirements.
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
                        <li>Single-site CCTV (up to 4 cameras)</li>
                        <li>Small office LAN setup</li>
                        <li>One-time professional installation</li>
                        <li>30 days support included</li>
                    </ul>
                </div>

                <form method="POST" action="" id="quoteForm">
                    <input type="hidden" name="plan_type" value="basic">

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
                        <label class="form-label">Company Name</label>
                        <input type="text" class="form-control" name="company" placeholder="Your Company Ltd.">
                    </div>

                    <!-- Basic Plan Specific Fields -->
                    <div class="mb-3">
                        <label class="form-label">Number of Cameras Needed <span class="required">*</span></label>
                        <select class="form-select" name="camera_count" required>
                            <option value="">Select quantity</option>
                            <option value="1">1 Camera</option>
                            <option value="2">2 Cameras</option>
                            <option value="3">3 Cameras</option>
                            <option value="4">4 Cameras</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Installation Type <span class="required">*</span></label>
                        <select class="form-select" name="installation_type" required>
                            <option value="">Select type</option>
                            <option value="cctv">CCTV Installation Only</option>
                            <option value="lan">LAN Setup Only</option>
                            <option value="both">Both CCTV & LAN</option>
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
