<?php
// switch-enquiry-handler.php

$lileshEmail = 'lileshnimkar22@gmail.com';
$shriyaEmail = 'shriyadixit56@gmail.com';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$company  = trim($_POST['company'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$model    = trim($_POST['model'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$details  = trim($_POST['details'] ?? '');

if ($name === '' || $email === '') {
    header('Location: /users/switches.php?status=error');
    exit;
}

$to      = $lileshEmail . ', ' . $shriyaEmail;
$subject = 'New Switch Enquiry from ' . $name;

$body  = "Haven IT Support Switch Enquiry\n\n";
$body .= "Name: {$name}\n";
$body .= "Email: {$email}\n";
$body .= "Company: {$company}\n";
$body .= "Phone / WhatsApp: {$phone}\n";
$body .= "Preferred model: {$model}\n";
$body .= "Approx. quantity: {$quantity}\n\n";
$body .= "Network details / notes:\n{$details}\n\n";
$body .= "This email was sent from the Switch Enquiry form on the website.\n";

$headers  = "From: HackersHaven <no-reply@hackershaven.in>\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

@mail($to, $subject, $body, $headers);

header('Location: /users/switches.php?status=sent');
exit;
