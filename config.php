<?php
// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'u707244021_hackershaven'); // your real database name
define('DB_USER', 'u707244021_Admin');        // your real mysql username
define('DB_PASS', '#HackerHaven1');           // your real mysql password

// Define SITE_URL dynamically based on current domain and protocol
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443)
    ? "https://"
    : "http://";

$domainName = $_SERVER['HTTP_HOST'];
$siteUrl = $protocol . $domainName . '/'; // Add subfolder path if your project is in a subfolder

define('SITE_URL', $siteUrl);
