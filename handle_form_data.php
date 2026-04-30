<?php
require 'vendor/autoload.php'; // PHPMailer installed via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

function redirectWithMessage(string $message, string $type = 'success'): void
{
    $_SESSION['SESSION_MESSAGE'] = $message;
    $_SESSION['SESSION_MESSAGE_TYPE'] = $type;
    header('Location: contact.php#contactForm');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('Invalid request method.', 'error');
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    redirectWithMessage('Please complete all fields.', 'error');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithMessage('Please provide a valid email address.', 'error');
}

$servername = 'localhost';
$username   = 'KundanPro';
$password   = 'Sujeet@3005';
$database   = 'KUNDANPRO@LIVE';

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    redirectWithMessage('Database connection failed: ' . $conn->connect_error, 'error');
}

$stmt = $conn->prepare('INSERT INTO Contact_info (NAME, EMAIL, MESSAGE) VALUES (?, ?, ?)');
if (!$stmt) {
    redirectWithMessage('Database error: ' . $conn->error, 'error');
}

$stmt->bind_param('sss', $name, $email, $message);
if (!$stmt->execute()) {
    redirectWithMessage('Failed to save message: ' . $stmt->error, 'error');
}

$stmt->close();
$conn->close();

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'mail.kundanpro.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact@kundanpro.com';
    $mail->Password   = 'Sujeet@3005';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('contact@kundanpro.com', 'KundanPro Website');
    $mail->addAddress('sswayam211@gmail.com', 'KundanPro Website');

    $mail->isHTML(true);
    $mail->Subject = 'New Contact Form Submission';
    $mail->Body    = "Name: <b>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</b><br>Email: <b>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</b><br>Phone no: <b>" . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</b><br>Message: <b>" . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "</b>";

    $mail->send();
    redirectWithMessage('Thanks for contacting us, we will reply soon!', 'success');
} catch (Exception $e) {
    redirectWithMessage('Your message was saved, but email could not be sent: ' . $mail->ErrorInfo, 'error');
}
