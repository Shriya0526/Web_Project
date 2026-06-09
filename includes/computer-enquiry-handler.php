<?php
// computer-enquiry-handler.php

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
$count      = trim($_POST['count'] ?? '');
$usage      = trim($_POST['usage'] ?? '');
$budget     = trim($_POST['budget'] ?? '');
$details    = trim($_POST['details'] ?? '');

if ($name === '' || $email === '') {
    header('Location: /users/computers.php?status=error');
    exit;
}

$to      = $lileshEmail . ', ' . $shriyaEmail;
$subject = 'New Computer Enquiry from ' . $name;

$body  = "Haven IT Support Computer Enquiry\n\n";
$body .= "Name: {$name}\n";
$body .= "Email: {$email}\n";
$body .= "Company: {$company}\n";
$body .= "Phone / WhatsApp: {$phone}\n";
$body .= "Preferred type: {$formfactor}\n";
$body .= "Approx. quantity: {$count}\n";
$body .= "Main usage: {$usage}\n";
$body .= "Budget per device (approx.): {$budget}\n\n";
$body .= "Notes / software list:\n{$details}\n\n";
$body .= "This email was sent from the Computer Enquiry form on the website.\n";

$headers  = "From: HackersHaven <no-reply@hackershaven.in>\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

@mail($to, $subject, $body, $headers);

header('Location: /users/computers.php?status=sent');
exit;
