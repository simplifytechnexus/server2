<?php
$data = json_decode(file_get_contents('php://input'), true);
$sender = $data['sender'] ?? '';
$message = strtolower($data['message'] ?? '');

$reply = "Hello! You said: $message";

if (strpos($message, 'hi') !== false) {
    $reply = "Hi $sender, how can I help you?";
}
echo json_encode(["reply" => $reply]);
?>
