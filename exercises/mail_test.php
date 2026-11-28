<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mailer.php';

echo "<h2>Exercise 14.1 & 14.3: Mail Test & Password Reset Token</h2>";

// Exercise 14.1: Send test email
$testRecipient = 'test.student@campus.edu';
$testName = 'Test Student';
$subject = 'Campus Hub Mail Verification Test';
$body = '<h3>Campus Hub Verification</h3><p>This is a test notification verifying that the outgoing mail dispatcher is functioning correctly.</p>';

$sent = send_mail($testRecipient, $testName, $subject, $body);

echo "Dispatched mail to {$testRecipient}: " . ($sent ? '<strong style="color:green;">SUCCESS</strong>' : '<strong style="color:orange;">LOGGED (Simulated)</strong>') . "<br>";

// Exercise 14.3: Generate secure 32-byte cryptographic token for password reset
$rawToken = bin2hex(random_bytes(32));
$tokenHash = hash('sha256', $rawToken);
$resetLink = "http://localhost/campushub/reset_password.php?token={$rawToken}";

echo "<h3>Exercise 14.3: Generated Password Reset Credentials</h3>";
echo "Raw Token sent in email: <code>{$rawToken}</code><br>";
echo "SHA-256 Hash stored in DB: <code>{$tokenHash}</code><br>";
echo "Simulated Reset Link: <a href='#'>{$resetLink}</a><br>";
