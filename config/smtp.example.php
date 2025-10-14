<?php
// Copy this file to config/smtp.php and fill in your SMTP provider details.
return [
    // Required
    'host' => 'smtp.example.com',
    'port' => 587,
    'user' => 'smtp-username@example.com',
    'pass' => 'smtp-password',

    // Optional
    // 'secure' => 'tls', // or 'ssl' or null
    // 'from' => 'no-reply@yourdomain.com',
    // 'reply_to' => 'info@yourdomain.com',
];
