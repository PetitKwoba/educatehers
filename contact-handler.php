<?php
// contact-handler.php
// Simple contact form handler. Expects POST: name, email, subject, message
// Sends mail to info@educateherskenya.net and returns JSON.

header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = [];
// If JSON body, decode; otherwise use $_POST
$decoded = json_decode($raw, true);
if (is_array($decoded)) {
    $data = $decoded;
} else {
    $data = $_POST;
}

// Basic validation
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$subject = trim($data['subject'] ?? 'Contact from website');
$message = trim($data['message'] ?? '');

$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if ($message === '') $errors[] = 'Message cannot be empty.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// Prepare email
$to = 'info@educateherskenya.net';
$subjectLine = '[Website Contact] ' . $subject;
$body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";

$headers = [];
$headers[] = 'From: ' . $name . ' <' . $email . '>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/plain; charset=utf-8';

$ok = false;
try {
    // Use mail() - requires server support. If unavailable, return an error with guidance.
    $ok = mail($to, $subjectLine, $body, implode("\r\n", $headers));
} catch (Exception $e) {
    $ok = false;
}

if ($ok) {
    echo json_encode(['ok' => true, 'message' => 'Message sent. Thank you! (sent via mail())']);
    exit;
}

// If mail() failed or is disabled, attempt SMTP fallback if config is present
// Load SMTP configuration from environment variables or config/smtp.php
$smtpConfig = [
    'host' => getenv('SMTP_HOST') ?: null,
    'port' => getenv('SMTP_PORT') ?: null,
    'user' => getenv('SMTP_USER') ?: null,
    'pass' => getenv('SMTP_PASS') ?: null,
    'secure' => getenv('SMTP_SECURE') ?: null, // 'tls' or 'ssl' or null
    'from' => getenv('SMTP_FROM') ?: null,
];

// If there's a config file, include and merge
$cfgFile = __DIR__ . '/config/smtp.php';
if (file_exists($cfgFile)) {
    $cfg = include $cfgFile;
    if (is_array($cfg)) $smtpConfig = array_merge($smtpConfig, $cfg);
}

// Basic check for SMTP config
$hasSmtp = !empty($smtpConfig['host']) && !empty($smtpConfig['user']) && !empty($smtpConfig['pass']);

function smtp_send($smtpConfig, $to, $subject, $body, $fromHeader) {
    $host = $smtpConfig['host'];
    $port = !empty($smtpConfig['port']) ? (int)$smtpConfig['port'] : 587;
    $secure = strtolower($smtpConfig['secure'] ?? '') === 'ssl' ? 'ssl' : null;
    $timeout = 30;

    $remote = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
    $fp = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT);
    if (!$fp) return ['ok' => false, 'error' => "SMTP connect failed: $errstr ($errno)"];

    $get = function() use ($fp) {
        $data = '';
        while (($line = fgets($fp, 515)) !== false) {
            $data .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $data;
    };

    $resp = $get();
    // EHLO
    fwrite($fp, "EHLO localhost\r\n");
    $resp = $get();

    // STARTTLS if requested (and not SSL already)
    if (strtolower($smtpConfig['secure'] ?? '') === 'tls') {
        fwrite($fp, "STARTTLS\r\n");
        $start = $get();
        if (strpos($start, '220') === 0) {
            stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            // EHLO again after TLS
            fwrite($fp, "EHLO localhost\r\n");
            $resp = $get();
        }
    }

    // AUTH LOGIN
    fwrite($fp, "AUTH LOGIN\r\n");
    $auth1 = $get();
    fwrite($fp, base64_encode($smtpConfig['user']) . "\r\n");
    $auth2 = $get();
    fwrite($fp, base64_encode($smtpConfig['pass']) . "\r\n");
    $auth3 = $get();
    if (strpos($auth3, '235') !== 0) {
        fwrite($fp, "QUIT\r\n");
        fclose($fp);
        return ['ok' => false, 'error' => 'SMTP auth failed'];
    }

    // MAIL FROM
    $from = $smtpConfig['from'] ?: $smtpConfig['user'];
    fwrite($fp, "MAIL FROM:<" . addcslashes($from, '\\') . ">\r\n");
    $get();

    // RCPT TO
    fwrite($fp, "RCPT TO:<" . addcslashes($to, '\\') . ">\r\n");
    $get();

    // DATA
    fwrite($fp, "DATA\r\n");
    $get();

    $headers = "From: " . $fromHeader . "\r\n";
    $headers .= "Reply-To: " . ($smtpConfig['reply_to'] ?? $from) . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n";

    $data = $headers . "\r\n" . $body . "\r\n.\r\n";
    fwrite($fp, $data);
    $dresp = $get();

    fwrite($fp, "QUIT\r\n");
    fclose($fp);

    if (strpos($dresp, '250') === 0 || strpos($dresp, '354') === 0) {
        return ['ok' => true];
    }
    return ['ok' => false, 'error' => 'SMTP send failed: ' . trim($dresp)];
}

if ($hasSmtp) {
    $fromHeader = $name . ' <' . $email . '>';
    $smtpResult = smtp_send($smtpConfig, $to, $subjectLine, $body, $fromHeader);
    if ($smtpResult['ok']) {
        echo json_encode(['ok' => true, 'message' => 'Message sent via SMTP. Thank you!']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => ['Failed to send message via SMTP: ' . ($smtpResult['error'] ?? 'unknown')]]);
        exit;
    }
}

// No SMTP configured and mail() failed
http_response_code(500);
echo json_encode(['ok' => false, 'errors' => ['Failed to send message. Please try again later or email info@educateherskenya.net']]);


?>
