<?php
// includes/slot-email-handler.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /Request-slot.php?status=error');
    exit;
}

$preferredDate = trim($_POST['preferred_date'] ?? '');
$timeWindow    = trim($_POST['time_window'] ?? '');
$topic         = trim($_POST['topic'] ?? '');
$notes         = trim($_POST['notes'] ?? '');
$contact       = trim($_POST['contact'] ?? '');   // name – company – phone
$userEmail     = trim($_POST['email']  ?? '');    // add an email input if you want this

if ($preferredDate === '' || $timeWindow === '' || $contact === '') {
    header('Location: /Request-slot.php?status=error');
    exit;
}

// 1) main email to team
$teamTo  = 'lileshnimkar22@gmail.com, shriyadixit56@gmail.com';
$subject = 'New strategy slot request - ' . $preferredDate;

$lines   = [];
$lines[] = 'A new slot request was submitted from the website.';
$lines[] = '';
$lines[] = 'Preferred date: ' . $preferredDate;
$lines[] = 'Time window (IST): ' . $timeWindow;
$lines[] = 'Topic: ' . ($topic !== '' ? $topic : 'Not specified');
$lines[] = '';
$lines[] = 'Notes:';
$lines[] = $notes !== '' ? $notes : 'No extra notes provided.';
$lines[] = '';
$lines[] = 'Contact details:';
$lines[] = $contact;

$bodyTeam = implode("\n", $lines);

$fromAddress = 'no-reply@havenithub.com';
$headersTeam  = 'From: Haven IT Hub <' . $fromAddress . ">\r\n";
$headersTeam .= 'Reply-To: ' . $fromAddress . "\r\n";
$headersTeam .= 'X-Mailer: PHP/' . phpversion();

$okTeam = function_exists('mail')
  ? @mail($teamTo, $subject, $bodyTeam, $headersTeam)
  : false;

// 2) auto-reply to user (only if you collect an email)
if ($userEmail !== '' && filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
    $userSubject = 'We received your strategy slot request';
    $userBody    =
        "Hi,\n\n" .
        "Thanks for requesting a strategy slot with Haven IT Hub.\n" .
        "Here is what we received:\n\n" .
        "Date:  " . $preferredDate . "\n" .
        "Time:  " . $timeWindow . "\n" .
        "Topic: " . ($topic !== '' ? $topic : 'Not specified') . "\n\n" .
        "Our team will review your request and send a calendar invite or " .
        "propose a nearby slot within one working day.\n\n" .
        "If anything is urgent, you can also reach us on WhatsApp at +91 76663 49952.\n\n" .
        "— Haven IT Hub";

    $headersUser  = 'From: Haven IT Hub <' . $fromAddress . ">\r\n";
    $headersUser .= 'Reply-To: ' . $fromAddress . "\r\n";
    $headersUser .= 'X-Mailer: PHP/' . phpversion();

    if (function_exists('mail')) {
        @mail($userEmail, $userSubject, $userBody, $headersUser); // best‑practice double send [web:448][web:493]
    }
}

header('Location: /Request-slot.php?status=' . ($okTeam ? 'sent' : 'error'));
exit;
