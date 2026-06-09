<?php
// server-enquiry-handler.php

$lileshEmail = 'lileshnimkar22@gmail.com';
$shriyaEmail = 'shriyadixit56@gmail.com';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$name       = trim($_POST['name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$company    = trim($_POST['company'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$formfactor = trim($_POST['formfactor'] ?? '');
$role       = trim($_POST['role'] ?? '');
$users      = trim($_POST['users'] ?? '');
$storage    = trim($_POST['storage'] ?? '');
$details    = trim($_POST['details'] ?? '');

if ($name === '' || $email === '') {
    header('Location: /users/servers.php?status=error');
    exit;
}

$to      = $lileshEmail . ', ' . $shriyaEmail;
$subject = 'New Server Enquiry from ' . $name;

$body  = "Haven IT Support Server Enquiry\n\n";
$body .= "Name: {$name}\n";
$body .= "Email: {$email}\n";
$body .= "Company: {$company}\n";
$body .= "Phone / WhatsApp: {$phone}\n";
$body .= "Preferred form factor: {$formfactor}\n";
$body .= "Primary server role: {$role}\n";
$body .= "Approx. users / VMs: {$users}\n";
$body .= "Rough storage needed: {$storage}\n\n";
$body .= "Technical details / notes:\n{$details}\n\n";
$body .= "This email was sent from the Server Enquiry form on the website.\n";

$headers  = "From: HackersHaven <no-reply@hackershaven.in>\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

@mail($to, $subject, $body, $headers);

header('Location: /users/servers.php?status=sent');
exit;