<?php
session_start();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $phone   = htmlspecialchars(trim($_POST['phone']));
    $company = htmlspecialchars(trim($_POST['company']));
    $date    = htmlspecialchars(trim($_POST['date']));
    $time    = htmlspecialchars(trim($_POST['time']));
    $service = htmlspecialchars(trim($_POST['service']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Email recipients (comma-separated)
    $to = 'shriyadixit56@gmail.com,lileshnimkar22@gmail.com';

    // Email subject
    $subject = '🗓️ New Schedule Request from ' . $name;

    // Email body (HTML)
    $email_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
            .header { background: linear-gradient(135deg, #00ff99, #00bfff); padding: 30px; text-align: center; color: #0a0a0a; border-radius: 10px 10px 0 0; }
            .header h1 { margin: 0; font-size: 28px; }
            .content { background: #fff; padding: 30px; border-radius: 0 0 10px 10px; }
            .field { margin-bottom: 20px; }
            .field-label { font-weight: bold; color: #00ff99; margin-bottom: 5px; }
            .field-value { padding: 10px; background: #f5f5f5; border-left: 3px solid #00ff99; }
            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>📅 New Schedule Request</h1>
                <p>HackersHaven Consultation Booking</p>
            </div>
            <div class='content'>
                <div class='field'>
                    <div class='field-label'>👤 Name:</div>
                    <div class='field-value'>{$name}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>📧 Email:</div>
                    <div class='field-value'>{$email}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>📱 Phone:</div>
                    <div class='field-value'>{$phone}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>🏢 Company:</div>
                    <div class='field-value'>{$company}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>📅 Preferred Date:</div>
                    <div class='field-value'>{$date}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>🕐 Preferred Time:</div>
                    <div class='field-value'>{$time}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>💼 Service Interest:</div>
                    <div class='field-value'>{$service}</div>
                </div>
                <div class='field'>
                    <div class='field-label'>💬 Message:</div>
                    <div class='field-value'>{$message}</div>
                </div>
            </div>
            <div class='footer'>
                <p>This email was sent from HackersHaven Schedule Form</p>
                <p>&copy; 2025 HackersHaven. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Email headers
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    // IMPORTANT: use a real mailbox on your domain that exists
    $headers .= "From: HackersHaven <no-reply@hackershaven.tech>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: no-reply@hackershaven.tech\r\n";

    // Send one email to both recipients
    $sent = mail($to, $subject, $email_body, $headers);

    if ($sent) {
        $success_message = "✅ Your schedule request has been sent successfully! We'll contact you soon.";
    } else {
        $error_message = "❌ Sorry, there was an error sending your request. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Schedule - HackersHaven</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* === BOOK SCHEDULE PAGE - HACKERSHAVEN STYLE === */
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0f0f0f 100%);
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: #00ff99;
            border-radius: 50%;
            opacity: 0.6;
            animation: float 15s linear infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }

            10% {
                opacity: 0.8;
            }

            90% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        .particle:nth-child(1) {
            left: 10%;
            animation-duration: 15s;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            left: 20%;
            animation-duration: 18s;
            animation-delay: 2s;
        }

        .particle:nth-child(3) {
            left: 30%;
            animation-duration: 20s;
            animation-delay: 4s;
        }

        .particle:nth-child(4) {
            left: 40%;
            animation-duration: 22s;
            animation-delay: 1s;
        }

        .particle:nth-child(5) {
            left: 50%;
            animation-duration: 16s;
            animation-delay: 3s;
        }

        .particle:nth-child(6) {
            left: 60%;
            animation-duration: 19s;
            animation-delay: 5s;
        }

        .particle:nth-child(7) {
            left: 70%;
            animation-duration: 21s;
            animation-delay: 2s;
        }

        .particle:nth-child(8) {
            left: 80%;
            animation-duration: 17s;
            animation-delay: 4s;
        }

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
        }

        .booking-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            padding: 60px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .booking-card {
            max-width: 900px;
            width: 100%;
            background: linear-gradient(145deg, rgba(24, 24, 27, 0.95), rgba(35, 39, 47, 0.92));
            border-radius: 30px;
            padding: 50px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 255, 153, 0.2);
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(50px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .booking-card::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: conic-gradient(from 0deg, #00ff99, #00bfff, #00ff99);
            border-radius: 30px;
            z-index: -1;
            animation: borderRotate 6s linear infinite;
            filter: blur(10px);
        }

        @keyframes borderRotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .booking-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(24, 24, 27, 0.98), rgba(35, 39, 47, 0.95));
            border-radius: 30px;
            z-index: -1;
        }

        .booking-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .back-button {
            position: absolute;
            top: 30px;
            left: 30px;
            background: rgba(0, 255, 153, 0.1);
            border: 2px solid rgba(0, 255, 153, 0.3);
            color: #00ff99;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .3s;
            text-decoration: none;
        }

        .back-button:hover {
            background: #00ff99;
            color: #0a0a0a;
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(0, 255, 153, 0.6);
        }

        .booking-title {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(90deg, #fff 0%, #00ff99 50%, #00bfff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            font-family: 'Orbitron', sans-serif;
        }

        .booking-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #00ff99;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        label i {
            margin-right: 8px;
        }

        .form-control,
        .form-select {
            background: rgba(0, 255, 153, 0.05);
            border: 2px solid rgba(0, 255, 153, 0.2);
            color: #fff;
            padding: 15px 20px;
            font-size: 1rem;
            border-radius: 12px;
            transition: all .3s;
        }

        .form-control:focus,
        .form-select:focus {
            background: rgba(0, 255, 153, 0.1);
            border-color: #00ff99;
            box-shadow: 0 0 20px rgba(0, 255, 153, 0.3);
            color: #fff;
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .form-select option {
            background: #1a1a1a;
            color: #fff;
        }

        .submit-btn {
            background: linear-gradient(135deg, #00ff99, #00bfff);
            color: #0a0a0a;
            padding: 18px 50px;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: all .4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 255, 153, 0.4);
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width .6s, height .6s;
        }

        .submit-btn:hover::before {
            width: 400px;
            height: 400px;
        }

        .submit-btn:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 15px 50px rgba(0, 255, 153, 0.6);
        }

        .submit-btn i {
            margin-right: 10px;
        }

        .alert {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-weight: 600;
            animation: slideIn .5s ease-out;
        }

        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateX(-50px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-success {
            background: rgba(0, 255, 153, 0.15);
            border: 2px solid #00ff99;
            color: #00ff99;
        }

        .alert-danger {
            background: rgba(255, 51, 102, 0.15);
            border: 2px solid #ff3366;
            color: #ff3366;
        }

        @media (max-width:768px) {
            .booking-card {
                padding: 30px 20px;
            }

            .booking-title {
                font-size: 2rem;
            }

            .back-button {
                top: 20px;
                left: 20px;
                width: 45px;
                height: 45px;
            }
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="bg-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Main Container -->
    <div class="booking-container">
        <div class="booking-card">
            <a href="/index.php#schedule" class="back-button" title="Back to Home">
                <i class="fas fa-arrow-left"></i>
            </a>

            <div class="booking-header">
                <h1 class="booking-title">📅 Book Your Schedule</h1>
                <p class="booking-subtitle">Let's discuss your IT needs and find the perfect solution</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="bookingForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name"><i class="fas fa-user"></i> Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Name" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone"><i class="fas fa-phone"></i> Phone Number *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Mobile Number" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="company"><i class="fas fa-building"></i> Company Name</label>
                            <input type="text" class="form-control" id="company" name="company" placeholder="Your Company">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="date"><i class="fas fa-calendar"></i> Preferred Date *</label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="time"><i class="fas fa-clock"></i> Preferred Time *</label>
                            <select class="form-select" id="time" name="time" required>
                                <option value="">Select Time</option>
                                <option value="09:00 AM">09:00 AM</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="12:00 PM">12:00 PM</option>
                                <option value="01:00 PM">01:00 PM</option>
                                <option value="02:00 PM">02:00 PM</option>
                                <option value="03:00 PM">03:00 PM</option>
                                <option value="04:00 PM">04:00 PM</option>
                                <option value="05:00 PM">05:00 PM</option>
                                <option value="06:00 PM">06:00 PM</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="service"><i class="fas fa-briefcase"></i> Service Interest *</label>
                    <select class="form-select" id="service" name="service" required>
                        <option value="">Select Service</option>
                        <option value="IT Support & Helpdesk">IT Support & Helpdesk</option>
                        <option value="Network Solutions">Network Solutions</option>
                        <option value="Cybersecurity">Cybersecurity</option>
                        <option value="Cloud Solutions">Cloud Solutions</option>
                        <option value="Hardware & Software">Hardware & Software</option>
                        <option value="AMC Services">AMC Services</option>
                        <option value="General Consultation">General Consultation</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message"><i class="fas fa-comment"></i> Tell Us About Your Needs</label>
                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="Describe your IT challenges or what you'd like to discuss..."></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Submit Schedule Request
                </button>
            </form>
        </div>
    </div>

    <script>
        // Set minimum date to today
        document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);

        // Simple phone validation
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const phoneRegex = /^[0-9+\-\s()]{7,20}$/;
            if (!phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number');
            }
        });
    </script>
</body>

</html>