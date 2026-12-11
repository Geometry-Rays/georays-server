
<?php
require "./lib/connection.php";
require "./lib/auth-lib.php";

// Accept both JSON and form-encoded requests
$content_type = $_SERVER['CONTENT_TYPE'] ?? '';

if (str_contains($content_type, 'application/json')) {
    $data = json_decode(file_get_contents("php://input"), true) ?? [];
} else {
    $data = $_POST;
}

// Extract request data
$user = htmlspecialchars($data['user'] ?? '', ENT_QUOTES, 'UTF-8');
$pass = $data['pass'] ?? '';
$msg = htmlspecialchars($data['msg'] ?? '', ENT_QUOTES, 'UTF-8');

// Validate request
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($data['user'], $data['msg'])
) {
    if (
        strlen($msg) < 100
        && strlen($msg) > 0
        && strlen($user) < 20
    ) {
        // Authenticate user
        if (password_auth($user, $pass, $conn) === "valid") {
            $line = "$user: $msg\n";
        } else {
            $line = "$user (Unverified): $msg\n";
        }

        // Keep chat limited to 10 messages
        $chat_file = './data/chat.txt';
        $lines = file($chat_file, FILE_IGNORE_NEW_LINES);

        if ($lines === false) {
            http_response_code(500);
            exit('failed to read chat');
        }

        if (count($lines) >= 10) {
            array_shift($lines);

            if (file_put_contents(
                $chat_file,
                implode("\n", $lines) . (count($lines) > 0 ? "\n" : ''),
                LOCK_EX
            ) === false) {
                http_response_code(500);
                exit('failed to update chat');
            }
        }

        // Append new message
        if (file_put_contents($chat_file, $line, FILE_APPEND | LOCK_EX) !== false) {
            echo "message sent";
        } else {
            http_response_code(500);
            echo "failed to save message";
        }
    } else {
        http_response_code(400);
        echo 'invalid message';
    }
} else {
    http_response_code(400);
    echo 'invalid request';
}
?>
