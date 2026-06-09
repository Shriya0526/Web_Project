<?php
session_start();

// ============================================
// HEALTHCARE IT REVIEW SESSION HANDLER
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $full_name        = htmlspecialchars(trim($_POST['full_name']));
    $email            = htmlspecialchars(trim($_POST['email']));
    $phone            = htmlspecialchars(trim($_POST['phone']));
    $company          = htmlspecialchars(trim($_POST['company']));
    $role             = htmlspecialchars(trim($_POST['role']));
    $segment          = htmlspecialchars(trim($_POST['segment']));
    $locations        = htmlspecialchars(trim($_POST['locations']));
    $user_scale       = htmlspecialchars(trim($_POST['user_scale']));
    $clinical_systems = htmlspecialchars(trim($_POST['clinical_systems']));
    $patient_journey  = htmlspecialchars(trim($_POST['patient_journey']));
    $data_flows       = htmlspecialchars(trim($_POST['data_flows']));
    $compliance       = htmlspecialchars(trim($_POST['compliance']));
    $pain_points      = htmlspecialchars(trim($_POST['pain_points']));
    $goals            = htmlspecialchars(trim($_POST['goals']));
    $security_focus   = htmlspecialchars(trim($_POST['security_focus']));
    $preferred_date   = htmlspecialchars(trim($_POST['preferred_date']));
    $preferred_slot   = htmlspecialchars(trim($_POST['preferred_slot']));
    $meeting_mode     = htmlspecialchars(trim($_POST['meeting_mode']));
    $message          = htmlspecialchars(trim($_POST['message']));

    // Multiple recipients, comma-separated. [web:499]
    $to = 'shriyadixit56@gmail.com,lileshnimkar22@gmail.com';

    $subject = '🏥 New Healthcare IT Review Request from ' . $full_name;

    $mode_display = [
        'online'  => 'Online (Teams / Meet)',
        'onsite'  => 'Onsite Hospital / Clinic Visit',
        'hybrid'  => 'Hybrid (Online + Onsite)'
    ];

    $nice_date = $preferred_date ? date('F d, Y', strtotime($preferred_date)) : 'Flexible';

    // HTML email body. [web:546][web:462]
    $email_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
                line-height: 1.6;
                color: #111827;
                margin: 0;
                padding: 0;
                background-color: #020617;
            }
            .wrapper {
                max-width: 740px;
                margin: 30px auto;
                background: #ffffff;
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 20px 50px rgba(15,23,42,0.6);
            }
            .header {
                background: linear-gradient(135deg,#22c55e 0%,#0ea5e9 40%,#6366f1 100%);
                padding: 30px 28px;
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
                background: rgba(15,23,42,0.22);
                font-size: 11px;
                letter-spacing: 1px;
                text-transform: uppercase;
                font-weight: 700;
            }
            .content {
                padding: 26px 26px 30px 26px;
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
            .row { display: flex; margin-bottom: 6px; }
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
                background: #ecfdf5;
                border-left: 3px solid #22c55e;
                font-size: 14px;
                color: #0f172a;
                white-space: pre-line;
            }
            .footer {
                padding: 18px 24px 22px 24px;
                background: #020617;
                color: #9ca3af;
                font-size: 12px;
                text-align: center;
            }
            .footer strong { color: #e5e7eb; }
        </style>
    </head>
    <body>
        <div class='wrapper'>
            <div class='header'>
                <h1>New Healthcare IT Review</h1>
                <div class='badge'>HackersHaven Healthcare IT</div>
            </div>
            <div class='content'>
                <div class='section-title'>Contact & Organization</div>
                <div class='row'><div class='label'>Full Name</div><div class='value'>{$full_name}</div></div>
                <div class='row'><div class='label'>Email</div><div class='value'><a href='mailto:{$email}' style='color:#2563eb;text-decoration:none;'>{$email}</a></div></div>
                <div class='row'><div class='label'>Phone</div><div class='value'>{$phone}</div></div>
                <div class='row'><div class='label'>Organization</div><div class='value'>{$company}</div></div>
                <div class='row'><div class='label'>Role</div><div class='value'>{$role}</div></div>
                <div class='row'><div class='label'>Healthcare Segment</div><div class='value'>{$segment}</div></div>
                <div class='row'><div class='label'>Locations / Sites</div><div class='value'>{$locations}</div></div>
                <div class='row'><div class='label'>Users / Staff</div><div class='value'>{$user_scale}</div></div>

                <div class='section-title'>Clinical & IT Systems</div>
                <div class='row'><div class='label'>Clinical / Hospital Systems</div><div class='value'>{$clinical_systems}</div></div>
                <div class='row'><div class='label'>Patient Journey & Channels</div><div class='value'>{$patient_journey}</div></div>
                <div class='row'><div class='label'>Data Flows</div><div class='value'>{$data_flows}</div></div>
                <div class='row'><div class='label'>Compliance / Standards</div><div class='value'>{$compliance}</div></div>

                <div class='section-title'>Pain Points & Goals</div>
                <div class='description-box'>
Current pain points:
" . ($pain_points ?: 'Not specified.') . "

Healthcare IT goals:
" . ($goals ?: 'Not specified.') . "

Security / patient data protection:
" . ($security_focus ?: 'Not specified.') . "
                </div>

                <div class='section-title'>Session Preference</div>
                <div class='row'><div class='label'>Preferred Date</div><div class='value'>{$nice_date}</div></div>
                <div class='row'><div class='label'>Preferred Time Slot</div><div class='value'>{$preferred_slot}</div></div>
                <div class='row'><div class='label'>Meeting Mode</div><div class='value'>" . ($mode_display[$meeting_mode] ?? $meeting_mode) . "</div></div>

                " . ($message ? "
                <div class='section-title'>Additional Notes</div>
                <div class='description-box'>" . nl2br($message) . "</div>
                " : "") . "
            </div>
            <div class='footer'>
                <p><strong>HackersHaven IT Solutions</strong></p>
                <p>This request came from the Healthcare IT Review form.</p>
                <p>&copy; 2025 HackersHaven. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // HTML email headers. [web:577][web:462]
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: Haven IT Hub Healthcare Desk <no-reply@hackershaven.tech>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: no-reply@hackershaven.tech\r\n";

    $sent = mail($to, $subject, $email_body, $headers);

    if ($sent) {
        $success_message = "✅ Your healthcare IT review request has been submitted. Our team will confirm the walkthrough slot.";
    } else {
        $error_message = "❌ There was an error sending your request. Please try again or contact us directly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Healthcare IT Review | Haven IT Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Animations & theme */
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
                text-shadow: 0 0 10px rgba(34, 197, 94, .6)
            }

            50% {
                text-shadow: 0 0 18px rgba(34, 197, 94, 1)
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

        :root {
            --accent: #22c55e;
            --accent-soft: rgba(34, 197, 94, .1);
            --accent-border: rgba(34, 197, 94, .3);
            --accent-blue: #0ea5e9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #020617 0%, #020617 50%, #020617 100%);
            color: #f9fafb;
            overflow-x: hidden;
        }

        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #0ea5e9);
            z-index: 9999;
            transition: width .1s ease;
            box-shadow: 0 0 10px rgba(34, 197, 94, .7);
        }

        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
            pointer-events: none
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #22c55e;
            border-radius: 50%;
            animation: particleFloat linear infinite;
            opacity: 0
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
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 4rem 0 2rem 0;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 320%;
            height: 320%;
            background: conic-gradient(from 0deg at 50% 50%, transparent, rgba(34, 197, 94, .16), transparent 30%);
            animation: spinGlow 26s linear infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 620px;
            height: 620px;
            background: radial-gradient(circle, rgba(34, 197, 94, .28) 0%, transparent 70%);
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
            animation: glowPulse 4s infinite, scaleUpBounce 1s ease-out;
        }

        .hero h1 span {
            color: #22c55e;
            display: inline-block;
            animation: floatSoft 3s ease-in-out infinite
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: #d1d5db;
            max-width: 720px;
            margin: 0 auto
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto 3rem auto;
            padding: 3rem 2rem 4rem 2rem;
            position: relative;
            z-index: 2;
        }

        .back-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .65rem 1.6rem;
            border-radius: 999px;
            background: rgba(34, 197, 94, .15);
            border: 1px solid rgba(34, 197, 94, .6);
            color: #22c55e;
            font-weight: 600;
            font-size: .95rem;
            text-decoration: none;
            margin-bottom: 1.8rem;
            box-shadow: 0 0 18px rgba(34, 197, 94, .45);
            position: relative;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
        }

        .back-pill::before {
            content: '';
            position: absolute;
            top: 0;
            left: -40%;
            width: 40%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, .22), transparent);
            transform: skewX(-20deg);
            opacity: 0;
            transition: transform .45s ease, opacity .45s ease;
        }

        .back-pill:hover {
            background: rgba(34, 197, 94, .22);
            transform: translateX(-2px);
            box-shadow: 0 0 26px rgba(34, 197, 94, .8);
        }

        .back-pill:hover::before {
            opacity: 1;
            transform: translateX(220%) skewX(-20deg);
        }

        .back-icon {
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center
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
            background: rgba(34, 197, 94, .25);
            z-index: 0;
        }

        .progress-line {
            position: absolute;
            top: 20px;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #22c55e, #0ea5e9);
            z-index: 0;
            transform-origin: left;
            transition: width .4s ease-out;
            box-shadow: 0 0 10px rgba(34, 197, 94, .7);
            width: 33%;
        }

        .progress-step {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(34, 197, 94, .18);
            border: 3px solid rgba(34, 197, 94, .3);
            margin: 0 auto .5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #9ca3af;
            transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
        }

        .step-circle i {
            font-size: 1rem
        }

        .progress-step.active .step-circle,
        .progress-step.completed .step-circle {
            background: linear-gradient(135deg, #22c55e, #0ea5e9);
            border-color: #22c55e;
            color: #020617;
            box-shadow: 0 0 20px rgba(34, 197, 94, .8), 0 0 40px rgba(14, 165, 233, .45);
        }

        .progress-step.active .step-circle {
            transform: scale(1.15)
        }

        .step-label {
            font-size: .85rem;
            color: #9ca3af;
            font-weight: 500
        }

        .progress-step.active .step-label,
        .progress-step.completed .step-label {
            color: #22c55e;
            font-weight: 700
        }

        .form-card {
            background: radial-gradient(circle at top left, #111827 0%, #020617 60%, #020617 100%);
            border-radius: 20px;
            padding: 3rem;
            border: 2px solid rgba(34, 197, 94, .3);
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
            background: conic-gradient(from 0deg, transparent, rgba(34, 197, 94, .12), transparent 30%);
            animation: spinGlow 18s linear infinite;
            pointer-events: none;
        }

        .form-step {
            display: none;
            animation: slideInFromRight .45s ease-out;
            position: relative;
            z-index: 2
        }

        .form-step.active {
            display: block
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #f9fafb;
            margin-bottom: 1.2rem
        }

        .section-subtitle {
            font-size: .98rem;
            color: #9ca3af;
            margin-bottom: 2rem
        }

        .form-group {
            margin-bottom: 1.35rem
        }

        .form-label {
            display: block;
            color: #e5e7eb;
            font-weight: 600;
            margin-bottom: .5rem;
            font-size: .95rem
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
            resize: vertical
        }

        .form-control:focus,
        textarea.form-control:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(34, 197, 94, .18);
            box-shadow: 0 0 15px rgba(34, 197, 94, .4);
            color: #ffffff;
        }

        .form-control::placeholder,
        textarea.form-control::placeholder {
            color: rgba(255, 255, 255, .55);
            opacity: 1;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2322c55e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px;
            padding-right: 3rem;
        }

        select.form-control option {
            background: #020617;
            color: #f9fafb
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem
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
            height: 260px
        }

        .btn-primary {
            background: linear-gradient(135deg, #22c55e, #0ea5e9);
            color: #020617;
            box-shadow: 0 4px 16px rgba(34, 197, 94, .45);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(34, 197, 94, .9)
        }

        .btn-secondary {
            background: rgba(15, 23, 42, .9);
            color: #22c55e;
            border: 2px solid rgba(34, 197, 94, .4);
        }

        .btn-secondary:hover {
            background: rgba(15, 23, 42, 1);
            transform: translateY(-3px)
        }

        .summary {
            background: linear-gradient(135deg, rgba(34, 197, 94, .16), rgba(15, 23, 42, .9));
            border: 2px solid rgba(34, 197, 94, .4);
            border-radius: 15px;
            padding: 1.6rem 1.5rem;
            margin-top: .5rem;
        }

        .summary-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #f9fafb;
            margin-bottom: 1.1rem;
            text-align: center
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: .55rem 0;
            border-bottom: 1px solid rgba(34, 197, 94, .25);
            color: #d1d5db
        }

        .summary-item:last-child {
            border-bottom: none
        }

        .summary-label {
            font-size: .96rem
        }

        .summary-value {
            font-size: .96rem;
            font-weight: 600
        }

        .success-animation {
            text-align: center;
            padding: 2.5rem 1.5rem;
            position: relative;
            z-index: 2
        }

        .success-checkmark {
            width: 100px;
            height: 100px;
            margin: 0 auto 1.7rem;
            animation: scaleUpBounce .6s ease-out
        }

        .success-checkmark svg {
            width: 100%;
            height: 100%
        }

        .checkmark-circle {
            stroke: var(--accent-blue);
            stroke-width: 3;
            fill: none;
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            animation: checkmark .8s .3s ease-out forwards
        }

        .checkmark-check {
            stroke: var(--accent-blue);
            stroke-width: 3;
            fill: none;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: checkmark .5s .8s ease-out forwards
        }

        .success-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--accent-blue);
            margin-bottom: .8rem;
            animation: celebrate 1s ease-in-out infinite
        }

        .success-message {
            font-size: 1.05rem;
            color: #d1d5db
        }

        @media (max-width:768px) {
            .hero h1 {
                font-size: 2.1rem
            }

            .hero-subtitle {
                font-size: .98rem
            }

            .form-container {
                padding: 2.4rem 1.1rem 3rem 1.1rem
            }

            .progress-tracker {
                flex-direction: column;
                align-items: flex-start;
                gap: .7rem;
                margin-bottom: 2rem
            }

            .progress-tracker::before,
            .progress-line {
                display: none
            }

            .progress-step {
                display: flex;
                flex-direction: row;
                align-items: center;
                text-align: left;
                width: 100%
            }

            .step-circle {
                width: 30px;
                height: 30px;
                margin: 0
            }

            .step-label {
                margin-left: .7rem;
                font-size: .9rem
            }

            .form-card {
                padding: 1.7rem 1.2rem 2rem 1.2rem;
                border-radius: 18px
            }

            .section-title {
                font-size: 1.45rem;
                margin-bottom: .9rem
            }

            .section-subtitle {
                font-size: .93rem;
                margin-bottom: 1.4rem
            }

            .form-control,
            textarea.form-control {
                font-size: .96rem;
                padding: .65rem .9rem
            }

            textarea.form-control {
                min-height: 110px
            }

            .btn-group {
                flex-direction: column;
                gap: .75rem;
                margin-top: 1.3rem
            }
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
            <h1>Schedule a <span>Healthcare IT</span> Review</h1>
            <p class="hero-subtitle">
                Share how your clinical systems, patient journey, and data flows are set up so HackersHaven can recommend a safer, more compliant healthcare IT posture.
            </p>
        </div>
    </section>

    <section class="form-container">
        <a href="/users/healthcare.php" class="back-pill">
            <span class="back-icon">←</span>
            <span>Back to Page</span>
        </a>

        <div class="progress-tracker">
            <div class="progress-line" id="progressLine"></div>
            <div class="progress-step active" data-step="1">
                <div class="step-circle"><i class="fas fa-user-nurse"></i></div>
                <div class="step-label">Contact</div>
            </div>
            <div class="progress-step" data-step="2">
                <div class="step-circle"><i class="fas fa-hospital"></i></div>
                <div class="step-label">Healthcare IT</div>
            </div>
            <div class="progress-step" data-step="3">
                <div class="step-circle"><i class="fas fa-calendar-check"></i></div>
                <div class="step-label">Goals & Session</div>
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
                        <div class="success-title" style="color:#f97373;animation:none;">Error</div>
                        <p class="success-message"><?php echo $error_message; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" id="healthcareForm" autocomplete="off">
                    <!-- STEP 1: Contact -->
                    <div class="form-step active" data-step="1">
                        <h2 class="section-title">Your Details</h2>
                        <p class="section-subtitle">Who owns IT / clinical systems and will join the review?</p>

                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Dr. Name" required>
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
                            <label class="form-label">Organization *</label>
                            <input type="text" name="company" class="form-control" placeholder="Hospital / Clinic / Diagnostics / Telehealth brand" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Your Role *</label>
                            <input type="text" name="role" class="form-control" placeholder="IT Head, Medical Director, Admin, CIO, etc." required>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-primary" id="nextToStep2">Next: Healthcare IT</button>
                        </div>
                    </div>

                    <!-- STEP 2: Healthcare IT -->
                    <div class="form-step" data-step="2">
                        <h2 class="section-title">Healthcare & Clinical IT</h2>
                        <p class="section-subtitle">Describe your sites, systems, and patient journey.</p>

                        <div class="form-group">
                            <label class="form-label">Healthcare Segment *</label>
                            <input type="text" name="segment" class="form-control" placeholder="e.g., multi‑speciality hospital, diagnostics, clinic chain, telehealth, etc." required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Locations / Sites *</label>
                            <textarea name="locations" class="form-control" placeholder="e.g., 1 main hospital, 2 branches, 3 collection centers, etc." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Users / Staff *</label>
                            <input type="text" name="user_scale" class="form-control" placeholder="e.g., 60 doctors, 120 nurses, 25 admin, 5 IT" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Clinical / Hospital Systems *</label>
                            <textarea name="clinical_systems" class="form-control" placeholder="e.g., HIS/HMS, EMR/EHR, LIS/RIS, PACS, pharmacy, billing, etc." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Patient Journey & Channels *</label>
                            <textarea name="patient_journey" class="form-control" placeholder="e.g., website, call center, walk‑in, mobile app, WhatsApp, teleconsult, etc." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Data Flows *</label>
                            <textarea name="data_flows" class="form-control" placeholder="e.g., registration → consultation → lab/radiology → pharmacy → billing; on‑prem / cloud, backups, etc." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Compliance / Standards *</label>
                            <textarea name="compliance" class="form-control" placeholder="e.g., patient consent, medical records retention, HIPAA‑like practices, local regulations, etc." required></textarea>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-secondary" id="backToStep1">Back</button>
                            <button type="button" class="btn btn-primary" id="nextToStep3">Next: Goals & Session</button>
                        </div>
                    </div>

                    <!-- STEP 3: Goals & Session -->
                    <div class="form-step" data-step="3">
                        <h2 class="section-title">Goals & Session Details</h2>
                        <p class="section-subtitle">Share your pain points, goals, and preferred slot.</p>

                        <div class="form-group">
                            <label class="form-label">Top Healthcare IT Pain Points *</label>
                            <textarea name="pain_points" class="form-control" placeholder="e.g., slow HIS, system downtime, unmanaged PCs, integrations missing, manual steps, etc." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Healthcare IT Goals *</label>
                            <textarea name="goals" class="form-control" placeholder="e.g., stable systems, better uptime, smoother OPD/IPD flow, better reporting, etc." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Security / Patient Data Focus</label>
                            <textarea name="security_focus" class="form-control" placeholder="e.g., EMR access control, device security, audit logs, backups, etc."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Preferred Date</label>
                            <input type="date" name="preferred_date" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Preferred Time Slot</label>
                            <input type="text" name="preferred_slot" class="form-control" placeholder="e.g., Weekdays 3–7 PM IST">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Meeting Mode *</label>
                            <select name="meeting_mode" class="form-control" required>
                                <option value="">Select mode</option>
                                <option value="online">Online (Teams / Google Meet)</option>
                                <option value="onsite">Onsite hospital / clinic visit</option>
                                <option value="hybrid">Hybrid (online + onsite)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Anything Else We Should Prepare?</label>
                            <textarea name="message" class="form-control" placeholder="Existing diagrams, vendor list, audits, or reports you want to review."></textarea>
                        </div>

                        <div class="summary">
                            <div class="summary-title">Healthcare IT Review Summary</div>
                            <div class="summary-item">
                                <span class="summary-label">Name</span>
                                <span class="summary-value" id="sumName">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Organization</span>
                                <span class="summary-value" id="sumCompany">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Segment</span>
                                <span class="summary-value" id="sumSegment">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Mode</span>
                                <span class="summary-value" id="sumMode">—</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Preferred Date</span>
                                <span class="summary-value" id="sumDate">—</span>
                            </div>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-secondary" id="backToStep2">Back</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane" style="margin-right:.4rem;"></i> Request Healthcare IT Review
                            </button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <script>
        // scroll progress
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
                const num = parseInt(s.dataset.step);
                s.classList.toggle('active', num === n);
                s.classList.toggle('completed', num < n);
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
            const f = document.forms.healthcareForm;
            if (!f) return;
            document.getElementById('sumName').textContent =
                f.full_name.value || '—';
            document.getElementById('sumCompany').textContent =
                f.company.value || '—';
            document.getElementById('sumSegment').textContent =
                f.segment.value || '—';
            document.getElementById('sumMode').textContent =
                f.meeting_mode.options[f.meeting_mode.selectedIndex]?.text || '—';
            document.getElementById('sumDate').textContent =
                f.preferred_date.value || 'Flexible';
            setStep(3);
        });

        document.getElementById('backToStep2')?.addEventListener('click', () => setStep(2));

        // basic phone validation. [web:577]
        document.getElementById('healthcareForm')?.addEventListener('submit', function(e) {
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