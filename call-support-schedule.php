<?php
session_start();
// ============================================
// IT SUPPORT CALL FORM HANDLER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $full_name      = htmlspecialchars(trim($_POST['full_name']));
    $email          = htmlspecialchars(trim($_POST['email']));
    $phone          = htmlspecialchars(trim($_POST['phone']));
    $company        = htmlspecialchars(trim($_POST['company']));
    $priority       = htmlspecialchars(trim($_POST['priority']));
    $issue_type     = htmlspecialchars(trim($_POST['issue_type']));
    $system_impact  = htmlspecialchars(trim($_POST['system_impact']));
    $preferred_time = htmlspecialchars(trim($_POST['preferred_time']));
    $description    = htmlspecialchars(trim($_POST['description']));
    $callback       = isset($_POST['callback']) ? 'Yes, call back user' : 'No, email only';

    // Recipients (one mail call, comma-separated)
    $to = 'shriyadixit56@gmail.com,lileshnimkar22@gmail.com';

    // Subject
    $subject = '📞 New IT Support Call Request from ' . $full_name;

    // Display mappings
    $priority_display = [
        'low'    => 'Low',
        'medium' => 'Medium',
        'high'   => 'High',
        'urgent' => 'Urgent / Outage'
    ];
    $issue_display = [
        'network' => 'Network / Internet',
        'server'  => 'Server / Hosting',
        'email'   => 'Email / Accounts',
        'security' => 'Security / Virus',
        'other'   => 'Other / Not Listed'
    ];
    $impact_display = [
        'single'  => 'Single User',
        'team'    => 'Team / Department',
        'company' => 'Entire Company'
    ];

    // HTML email body
    $email_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                line-height: 1.6;
                color: #1f2933;
                margin: 0;
                padding: 0;
                background-color: #0b1220;
            }
            .wrapper {
                max-width: 650px;
                margin: 30px auto;
                background: #ffffff;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 18px 45px rgba(0,0,0,0.4);
            }
            .header {
                background: linear-gradient(135deg, #13f29d 0%, #0ec47d 45%, #00d4ff 100%);
                padding: 32px 28px;
                color: #020617;
                text-align: center;
            }
            .header h1 {
                margin: 0 0 8px 0;
                font-size: 26px;
                font-weight: 800;
            }
            .badge {
                display: inline-block;
                padding: 6px 14px;
                border-radius: 999px;
                background: rgba(2,6,23,0.2);
                font-size: 11px;
                letter-spacing: 1px;
                text-transform: uppercase;
                font-weight: 700;
            }
            .content {
                padding: 28px 26px 30px 26px;
                background: #f9fafb;
            }
            .section-title {
                font-size: 14px;
                font-weight: 800;
                color: #0f172a;
                margin: 18px 0 8px 0;
                text-transform: uppercase;
                letter-spacing: .08em;
            }
            .row {
                display: flex;
                margin-bottom: 8px;
            }
            .label {
                width: 40%;
                font-size: 13px;
                font-weight: 600;
                color: #6b7280;
            }
            .value {
                width: 60%;
                font-size: 14px;
                font-weight: 600;
                color: #111827;
            }
            .description-box {
                margin-top: 8px;
                padding: 14px 16px;
                border-radius: 10px;
                background: #eef2ff;
                border-left: 3px solid #4f46e5;
                font-size: 14px;
                color: #111827;
                white-space: pre-line;
            }
            .footer {
                padding: 18px 24px 22px 24px;
                background: #020617;
                color: #9ca3af;
                font-size: 12px;
                text-align: center;
            }
            .footer strong {
                color: #e5e7eb;
            }
                
        </style>
    </head>
    <body>
        <div class='wrapper'>
            <div class='header'>
                <h1>New IT Support Call</h1>
                <div class='badge'>HackersHaven Support Desk</div>
            </div>
            <div class='content'>
                <div class='section-title'>Contact Details</div>
                <div class='row'><div class='label'>Full Name</div><div class='value'>{$full_name}</div></div>
                <div class='row'><div class='label'>Email</div><div class='value'><a href='mailto:{$email}' style='color:#2563eb;text-decoration:none;'>{$email}</a></div></div>
                <div class='row'><div class='label'>Phone</div><div class='value'>{$phone}</div></div>
                <div class='row'><div class='label'>Company</div><div class='value'>{$company}</div></div>

                <div class='section-title'>Issue Details</div>
                <div class='row'><div class='label'>Priority</div><div class='value'>" . ($priority_display[$priority] ?? $priority) . "</div></div>
                <div class='row'><div class='label'>Issue Type</div><div class='value'>" . ($issue_display[$issue_type] ?? $issue_type) . "</div></div>
                <div class='row'><div class='label'>Impact</div><div class='value'>" . ($impact_display[$system_impact] ?? $system_impact) . "</div></div>
                <div class='row'><div class='label'>Preferred Time</div><div class='value'>{$preferred_time}</div></div>
                <div class='row'><div class='label'>Callback</div><div class='value'>{$callback}</div></div>

                <div class='section-title'>User Description</div>
                <div class='description-box'>" . ($description ? nl2br($description) : 'No description provided.') . "</div>
            </div>
            <div class='footer'>
                <p><strong>HackersHaven IT Solutions</strong></p>
                <p>This ticket came from the IT Support Call form on the website.</p>
                <p>&copy; 2025 HackersHaven. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Headers
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: HackersHaven Support <no-reply@hackershaven.tech>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: no-reply@hackershaven.tech\r\n";

    // Send to both recipients
    $sent = mail($to, $subject, $email_body, $headers);

    if ($sent) {
        $success_message = "✅ Your support request has been submitted. Our team will contact you shortly.";
    } else {
        $error_message = "❌ There was an error sending your request. Please try again or contact us directly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>IT Support Call | HackersHaven</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ==== KEYFRAMES & GLOBAL EFFECTS (from your existing style) ==== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(60px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-80px)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(80px)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        @keyframes floatSoft {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-15px)
            }
        }

        @keyframes glowPulse {

            0%,
            100% {
                text-shadow: 0 0 10px rgba(19, 242, 157, .3)
            }

            50% {
                text-shadow: 0 0 20px rgba(19, 242, 157, .5)
            }
        }

        @keyframes scaleUpBounce {
            0% {
                opacity: 0;
                transform: scale(.7)
            }

            50% {
                transform: scale(1.05)
            }

            100% {
                opacity: 1;
                transform: scale(1)
            }
        }

        @keyframes heartbeat {

            0%,
            100% {
                transform: scale(1)
            }

            10% {
                transform: scale(1.1)
            }

            20% {
                transform: scale(1)
            }
        }

        @keyframes spinGlow {
            from {
                transform: rotate(0deg)
            }

            to {
                transform: rotate(360deg)
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(.3) translateY(-100px)
            }

            50% {
                transform: scale(1.05)
            }

            100% {
                transform: scale(1) translateY(0)
            }
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(0);
                opacity: 0
            }

            10% {
                opacity: 1
            }

            90% {
                opacity: 1
            }

            100% {
                transform: translateY(-100vh);
                opacity: 0
            }
        }

        @keyframes slideInFromRight {
            from {
                opacity: 0;
                transform: translateX(100%)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        @keyframes slideOutToLeft {
            from {
                opacity: 1;
                transform: translateX(0)
            }

            to {
                opacity: 0;
                transform: translateX(-100%)
            }
        }

        @keyframes checkmark {
            0% {
                stroke-dashoffset: 100
            }

            100% {
                stroke-dashoffset: 0
            }
        }

        @keyframes celebrate {

            0%,
            100% {
                transform: scale(1)
            }

            25% {
                transform: scale(1.1) rotate(-5deg)
            }

            75% {
                transform: scale(1.1) rotate(5deg)
            }
        }

        :root {
            --accent: #13f29d;
            --accent-soft: rgba(19, 242, 157, .08);
            --accent-border: rgba(19, 242, 157, .25);
            --bg-dark: #020617;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #0b1120 0%, #020617 45%, #020617 100%);
            color: #f9fafb;
            overflow-x: hidden;
        }

        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 4px;
            background: linear-gradient(90deg, #13f29d, #0ec47d);
            z-index: 9999;
            transition: width .1s ease;
            box-shadow: 0 0 10px rgba(19, 242, 157, .5);
        }

        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #13f29d;
            border-radius: 50%;
            animation: particleFloat linear infinite;
            opacity: 0;
        }

        .particle:nth-child(1) {
            left: 10%;
            animation-duration: 15s
        }

        .particle:nth-child(2) {
            left: 20%;
            animation-duration: 18s;
            animation-delay: 2s
        }

        .particle:nth-child(3) {
            left: 30%;
            animation-duration: 20s;
            animation-delay: 4s
        }

        .particle:nth-child(4) {
            left: 40%;
            animation-duration: 22s;
            animation-delay: 1s
        }

        .particle:nth-child(5) {
            left: 50%;
            animation-duration: 16s;
            animation-delay: 3s
        }

        .particle:nth-child(6) {
            left: 60%;
            animation-duration: 19s;
            animation-delay: 5s
        }

        .particle:nth-child(7) {
            left: 70%;
            animation-duration: 21s;
            animation-delay: 2s
        }

        .particle:nth-child(8) {
            left: 80%;
            animation-duration: 17s;
            animation-delay: 4s
        }

        .particle:nth-child(9) {
            left: 90%;
            animation-duration: 23s;
            animation-delay: 1s
        }

        .particle:nth-child(10) {
            left: 95%;
            animation-duration: 18s;
            animation-delay: 3s
        }

        .hero {
            min-height: 40vh;
            background: transparent;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 4rem 0 2rem 0;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 300%;
            height: 300%;
            background: conic-gradient(from 0deg at 50% 50%, transparent, rgba(19, 242, 157, .08), transparent 30%);
            animation: spinGlow 25s linear infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(19, 242, 157, .1) 0%, transparent 70%);
            animation: heartbeat 4s ease-in-out infinite;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            animation: fadeInUp 1.2s ease-out;
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            padding: 0 1.5rem;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 900;
            color: #fff;
            margin-bottom: 1rem;
            animation: glowPulse 4s infinite, bounceIn 1s ease-out;
        }

        .hero h1 span {
            color: var(--accent);
            display: inline-block;
            animation: floatSoft 3s ease-in-out infinite;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: #d1d5db;
            max-width: 720px;
            margin: 0 auto;
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto 3rem auto;
            padding: 3rem 2rem 4rem 2rem;
            position: relative;
            z-index: 2;
        }

        .progress-tracker {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            position: relative;
        }

        .progress-tracker::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(19, 242, 157, .2);
            z-index: 0;
        }

        .progress-line {
            position: absolute;
            top: 20px;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #13f29d, #0ec47d);
            z-index: 0;
            transform-origin: left;
            transition: width .4s ease-out;
            box-shadow: 0 0 10px rgba(19, 242, 157, .5);
            width: 33%;
        }

        .progress-step {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(19, 242, 157, .16);
            border: 3px solid rgba(19, 242, 157, .3);
            margin: 0 auto .5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #9ca3af;
            transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
        }

        .step-circle i {
            font-size: 1rem;
        }

        .progress-step.active .step-circle {
            background: linear-gradient(135deg, #13f29d, #0ec47d);
            border-color: #13f29d;
            color: #020617;
            transform: scale(1.15);
            box-shadow: 0 0 20px rgba(19, 242, 157, .6), 0 0 40px rgba(19, 242, 157, .3);
        }

        .progress-step.completed .step-circle {
            background: linear-gradient(135deg, #13f29d, #0ec47d);
            border-color: #13f29d;
            color: #020617;
        }

        .step-label {
            font-size: .85rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .progress-step.active .step-label,
        .progress-step.completed .step-label {
            color: #13f29d;
            font-weight: 700;
        }

        .form-card {
            background: radial-gradient(circle at top left, #111827 0%, #020617 60%, #020617 100%);
            border-radius: 20px;
            padding: 3rem;
            border: 2px solid rgba(19, 242, 157, .18);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .65);
            position: relative;
            overflow: hidden;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(19, 242, 157, .06), transparent 30%);
            animation: spinGlow 18s linear infinite;
            pointer-events: none;
        }

        .form-step {
            display: none;
            animation: slideInFromRight .45s ease-out;
            position: relative;
            z-index: 2;
        }

        .form-step.active {
            display: block;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #f9fafb;
            margin-bottom: 1.2rem;
        }

        .section-subtitle {
            font-size: .98rem;
            color: #9ca3af;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.35rem;
        }

        .form-label {
            display: block;
            color: #e5e7eb;
            font-weight: 600;
            margin-bottom: .5rem;
            font-size: .95rem;
        }

        .form-control {
            width: 100%;
            padding: .9rem 1.15rem;
            background: var(--accent-soft);
            border: 2px solid var(--accent-border);
            border-radius: 10px;
            color: #ffffff;
            font-size: 1rem;
            transition: all .25s ease;
            font-family: inherit;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-control:focus,
        textarea.form-control:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(19, 242, 157, .12);
            box-shadow: 0 0 15px rgba(19, 242, 157, .25);
            color: #ffffff;
        }

        .form-control::placeholder,
        textarea.form-control::placeholder {
            color: rgba(255, 255, 255, .55);
            opacity: 1;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2313f29d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px;
            padding-right: 3rem;
        }

        select.form-control option {
            background: #020617;
            color: #f9fafb;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            flex: 1;
            padding: .95rem 2rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            transform: translate(-50%, -50%);
            transition: width .5s ease, height .5s ease;
        }

        .btn:hover::before {
            width: 260px;
            height: 260px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #13f29d, #0ec47d);
            color: #020617;
            box-shadow: 0 4px 16px rgba(19, 242, 157, .35);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(19, 242, 157, .6);
        }

        .btn-secondary {
            background: rgba(19, 242, 157, .08);
            color: #13f29d;
            border: 2px solid rgba(19, 242, 157, .35);
        }

        .btn-secondary:hover {
            background: rgba(19, 242, 157, .12);
            transform: translateY(-3px);
        }

        .price-summary {
            background: linear-gradient(135deg, rgba(19, 242, 157, .12), rgba(19, 242, 157, .03));
            border: 2px solid rgba(19, 242, 157, .32);
            border-radius: 15px;
            padding: 1.6rem 1.5rem;
            margin-top: .5rem;
        }

        .summary-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #f9fafb;
            margin-bottom: 1.1rem;
            text-align: center;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: .55rem 0;
            border-bottom: 1px solid rgba(19, 242, 157, .14);
            color: #d1d5db;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-size: .96rem;
        }

        .summary-value {
            font-size: .96rem;
            font-weight: 600;
        }

        .success-animation {
            text-align: center;
            padding: 2.5rem 1.5rem;
            position: relative;
            z-index: 2;
        }

        .success-checkmark {
            width: 100px;
            height: 100px;
            margin: 0 auto 1.7rem;
            animation: scaleUpBounce .6s ease-out;
        }

        .success-checkmark svg {
            width: 100%;
            height: 100%;
        }

        .checkmark-circle {
            stroke: #13f29d;
            stroke-width: 3;
            fill: none;
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            animation: checkmark .8s .3s ease-out forwards;
        }

        .checkmark-check {
            stroke: #13f29d;
            stroke-width: 3;
            fill: none;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: checkmark .5s .8s ease-out forwards;
        }

        .success-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: #13f29d;
            margin-bottom: .8rem;
            animation: celebrate 1s ease-in-out infinite;
        }

        .success-message {
            font-size: 1.05rem;
            color: #d1d5db;
        }

        @media (max-width:768px) {
            .hero h1 {
                font-size: 2.1rem;
            }

            .hero-subtitle {
                font-size: .98rem;
            }

            .form-container {
                padding: 2.4rem 1.1rem 3rem 1.1rem;
            }

            .progress-tracker {
                flex-direction: column;
                align-items: flex-start;
                gap: .7rem;
                margin-bottom: 2rem;
            }

            .progress-tracker::before,
            .progress-line {
                display: none;
            }

            .progress-step {
                display: flex;
                flex-direction: row;
                align-items: center;
                text-align: left;
                width: 100%;
            }

            .step-circle {
                width: 30px;
                height: 30px;
                margin: 0;
            }

            .step-label {
                margin-left: .7rem;
                font-size: .9rem;
            }

            .form-card {
                padding: 1.7rem 1.2rem 2rem 1.2rem;
                border-radius: 18px;
            }

            .section-title {
                font-size: 1.45rem;
                margin-bottom: .9rem;
            }

            .section-subtitle {
                font-size: .93rem;
                margin-bottom: 1.4rem;
            }

            .form-control,
            textarea.form-control {
                font-size: .96rem;
                padding: .65rem .9rem;
            }

            textarea.form-control {
                min-height: 110px;
            }

            .btn-group {
                flex-direction: column;
                gap: .75rem;
                margin-top: 1.3rem;
            }
        }

        .back-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.65rem 1.6rem;
            border-radius: 999px;
            background: rgba(19, 242, 157, 0.12);
            border: 1px solid rgba(19, 242, 157, 0.45);
            color: #13f29d;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            margin-bottom: 1.8rem;
            box-shadow: 0 0 18px rgba(19, 242, 157, 0.28);
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .back-pill::before {
            content: "";
            position: absolute;
            top: 0;
            left: -40%;
            width: 40%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.18), transparent);
            transform: skewX(-20deg);
            opacity: 0;
            transition: transform 0.45s ease, opacity 0.45s ease;
        }

        .back-pill:hover {
            background: rgba(19, 242, 157, 0.18);
            transform: translateX(-2px);
            box-shadow: 0 0 26px rgba(19, 242, 157, 0.45);
        }

        .back-pill:hover::before {
            opacity: 1;
            transform: translateX(220%) skewX(-20deg);
        }

        .back-icon {
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>
    <div class="scroll-progress" id="scrollProgress"></div>

    <section class="hero">
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        <div class="hero-content">
            <h1>Request <span>IT Support</span> Now</h1>
            <p class="hero-subtitle">
                Network issues, server problems, email failures, or security incidents – raise an instant IT support call and our engineers will contact you.
            </p>
        </div>
    </section>

    <section class="form-container">
        <a href="/users/it-support.php#schedule" class="back-pill">
            <span class="back-icon">←</span>
            <span>Back to Page</span>
        </a>

        <div class="progress-tracker">
            <div class="progress-line" id="progressLine"></div>
            <div class="progress-step active" data-step="1">
                <div class="step-circle"><i class="fas fa-user-headset"></i></div>
                <div class="step-label">Contact</div>
            </div>
            <div class="progress-step" data-step="2">
                <div class="step-circle"><i class="fas fa-triangle-exclamation"></i></div>
                <div class="step-label">Issue</div>
            </div>
            <div class="progress-step" data-step="3">
                <div class="step-circle"><i class="fas fa-check"></i></div>
                <div class="step-label">Review</div>
            </div>
        </div>

        <div class="form-card">
            <?php if (!empty($success_message)): ?>
                <div class="success-animation">
                    <div class="success-checkmark">
                        <svg viewBox="0 0 52 52">
                            <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none" />
                            <path class="checkmark-check" fill="none" d="M14 27l7 7 16-16" />
                        </svg>
                    </div>
                    <div class="success-title">Request Submitted</div>
                    <p class="success-message"><?php echo $success_message; ?></p>
                </div>
            <?php else: ?>
                <?php if (!empty($error_message)): ?>
                    <div class="success-animation" style="animation:none;">
                        <div class="success-title" style="color:#f97373; animation:none;">Error</div>
                        <p class="success-message"><?php echo $error_message; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" id="supportForm" autocomplete="off">
                    <!-- STEP 1 -->
                    <div class="form-step active" data-step="1">
                        <h2 class="section-title">Your Contact Details</h2>
                        <p class="section-subtitle">So our support team can reach you with the fastest possible resolution.</p>

                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Work Email *</label>
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Mobile Number" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Company / Organization *</label>
                            <input type="text" name="company" class="form-control" placeholder="Your Company Pvt. Ltd." required>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-primary" id="nextToStep2">Next: Issue Details</button>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="form-step" data-step="2">
                        <h2 class="section-title">Issue Details</h2>
                        <p class="section-subtitle">Tell us what’s happening so we can route this to the right engineer.</p>

                        <div class="form-group">
                            <label class="form-label">Priority Level *</label>
                            <select name="priority" class="form-control" required>
                                <option value="">Select priority</option>
                                <option value="low">Low – Minor issue</option>
                                <option value="medium">Medium – Work affected</option>
                                <option value="high">High – Critical for team</option>
                                <option value="urgent">Urgent – Outage / Security incident</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Issue Type *</label>
                            <select name="issue_type" class="form-control" required>
                                <option value="">Select issue type</option>
                                <option value="network">Network / Internet</option>
                                <option value="server">Server / Hosting</option>
                                <option value="email">Email / Accounts</option>
                                <option value="security">Security / Virus</option>
                                <option value="other">Other / Not listed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">System Impact *</label>
                            <select name="system_impact" class="form-control" required>
                                <option value="">Who is affected?</option>
                                <option value="single">Single user</option>
                                <option value="team">Team / Department</option>
                                <option value="company">Entire company</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Preferred Contact Time</label>
                            <input type="text" name="preferred_time" class="form-control" placeholder="e.g., Today between 3–5 PM IST">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Issue Description *</label>
                            <textarea name="description" class="form-control" placeholder="Describe the error, when it started, any error messages or changes made..." required></textarea>
                        </div>

                        <div class="form-group" style="display:flex;align-items:center;gap:.5rem;">
                            <input type="checkbox" id="callback" name="callback" style="width:auto;">
                            <label for="callback" class="form-label" style="margin-bottom:0;">Request a phone call back</label>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-secondary" id="backToStep1">Back</button>
                            <button type="button" class="btn btn-primary" id="nextToStep3">Next: Review</button>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="form-step" data-step="3">
                        <h2 class="section-title">Review & Submit</h2>
                        <p class="section-subtitle">Confirm your details. A ticket will be created for our engineers.</p>

                        <div class="price-summary">
                            <div class="summary-title">Support Call Summary</div>
                            <div class="summary-item">
                                <span class="summary-label">Name</span>
                                <span class="summary-value" id="sumName">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Email</span>
                                <span class="summary-value" id="sumEmail">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Phone</span>
                                <span class="summary-value" id="sumPhone">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Priority</span>
                                <span class="summary-value" id="sumPriority">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Issue Type</span>
                                <span class="summary-value" id="sumIssue">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Impact</span>
                                <span class="summary-value" id="sumImpact">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Callback</span>
                                <span class="summary-value" id="sumCallback">—</span>
                            </div>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-secondary" id="backToStep2">Back</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane" style="margin-right:.4rem;"></i> Submit Support Call
                            </button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <script>
        // Scroll progress
        const scrollProgress = document.getElementById('scrollProgress');
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.body.scrollHeight - window.innerHeight;
            const width = docHeight ? (scrollTop / docHeight) * 100 : 0;
            scrollProgress.style.width = width + '%';
        });

        const steps = document.querySelectorAll('.form-step');
        const trackerSteps = document.querySelectorAll('.progress-step');
        const progressLine = document.getElementById('progressLine');

        function setStep(n) {
            steps.forEach(step => {
                step.classList.toggle('active', parseInt(step.dataset.step) === n);
            });
            trackerSteps.forEach(s => {
                const stepNum = parseInt(s.dataset.step);
                s.classList.toggle('active', stepNum === n);
                s.classList.toggle('completed', stepNum < n);
            });
            const widths = {
                1: '33%',
                2: '66%',
                3: '100%'
            };
            progressLine.style.width = widths[n] || '33%';
        }

        document.getElementById('nextToStep2')?.addEventListener('click', () => setStep(2));
        document.getElementById('backToStep1')?.addEventListener('click', () => setStep(1));

        document.getElementById('nextToStep3')?.addEventListener('click', () => {
            const f = document.forms.supportForm;
            document.getElementById('sumName').textContent =
                f.full_name.value || '—';
            document.getElementById('sumEmail').textContent =
                f.email.value || '—';
            document.getElementById('sumPhone').textContent =
                f.phone.value || '—';
            document.getElementById('sumPriority').textContent =
                f.priority.options[f.priority.selectedIndex]?.text || '—';
            document.getElementById('sumIssue').textContent =
                f.issue_type.options[f.issue_type.selectedIndex]?.text || '—';
            document.getElementById('sumImpact').textContent =
                f.system_impact.options[f.system_impact.selectedIndex]?.text || '—';
            document.getElementById('sumCallback').textContent =
                f.callback.checked ? 'Yes, please call back' : 'No, email is fine';
            setStep(3);
        });

        document.getElementById('backToStep2')?.addEventListener('click', () => setStep(2));

        // Phone validation
        document.getElementById('supportForm')?.addEventListener('submit', function(e) {
            const phone = this.phone.value.trim();
            const phoneRegex = /^[\+]?[(]?[0-9]{2,4}[)]?[-\s\.]?[0-9]{3,5}[-\s\.]?[0-9]{4,6}$/;
            if (!phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number');
            }
        });
    </script>
</body>

</html>