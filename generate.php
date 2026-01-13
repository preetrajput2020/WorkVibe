<?php
session_start(); 
require "config.php";
$userEmail = $_SESSION['user'] ?? null;
if (!$userEmail) {
    die("Unauthorized access");
}
$employee = $_POST['employee'] ?? '';
$type = $_POST['type'] ?? '';
$context = $_POST['context'] ?? '';

if ($employee === '' || $type === '' || $context === '') {
    die("Missing input");
}
$prompt = "
Write a professional, positive and motivating $type message
for an employee named $employee.
Context: $context
Tone:
- Corporate
- Encouraging
- Short and impactful
";
$payload = [
    "model" => "llama-3.1-8b-instant",
    "messages" => [
        [
            "role" => "user",
            "content" => $prompt
        ]
    ],
    "temperature" => 0.3
];
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.groq.com/openai/v1/chat/completions",
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . GROQ_API_KEY
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
if ($response === false) {
    die("Curl error: " . curl_error($ch));
}
curl_close($ch);
$data = json_decode($response, true);

if (!isset($data['choices'][0]['message']['content'])) {
    die("AI response error:<pre>" . htmlspecialchars($response) . "</pre>");
}

$message = trim($data['choices'][0]['message']['content']);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO messages (employee_name, message_type, message_text, user_email)
     VALUES (?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "ssss", $employee, $type, $message, $userEmail);
mysqli_stmt_execute($stmt);

echo $message;
