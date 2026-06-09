<?php
// router-enquiry-handler.php

// TODO: replace with real addresses
$lileshEmail = 'lileshnimkar22@gmail.com';
$shriyaEmail = 'shriyadixit56@gmail.com';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /users/routers.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$model   = trim($_POST['model'] ?? '');
$users   = trim($_POST['users'] ?? '');
$wan     = trim($_POST['wan'] ?? '');
$details = trim($_POST['details'] ?? '');

if ($name === '' || $email === '') {
    header('Location: /users/routers.php?status=error');
    exit;
}

$to      = $lileshEmail . ', ' . $shriyaEmail;
$subject = 'New Router Enquiry from ' . $name;

$body  = "Haven IT Support Router Enquiry\n\n";
$body .= "Name: {$name}\n";
$body .= "Email: {$email}\n";
$body .= "Company: {$company}\n";
$body .= "Phone / WhatsApp: {$phone}\n";
$body .= "Preferred router model: {$model}\n";
$body .= "Approx. users: {$users}\n";
$body .= "Internet links: {$wan}\n\n";
$body .= "Network details / notes:\n{$details}\n\n";
$body .= "This email was sent from the Router Enquiry form on the website.\n";

$headers  = "From: HackersHaven <no-reply@hackershaven.in>\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

@mail($to, $subject, $body, $headers);

header('Location: /users/routers.php?status=sent');
exit;
