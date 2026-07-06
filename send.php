<?php
header('Content-Type: application/json; charset=utf-8');

// Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Carrega credenciais
$config = require __DIR__ . '/config.php';

// Coleta e sanitiza os dados
$name       = trim(strip_tags($_POST['name']        ?? ''));
$email      = trim($_POST['email']             ?? '');
$phone      = trim(strip_tags($_POST['phone']      ?? ''));
$service    = trim(strip_tags($_POST['service']    ?? ''));
$instrument = trim(strip_tags($_POST['instrument'] ?? ''));
$lessonType = trim(strip_tags($_POST['lesson_type'] ?? ''));
$duration   = trim(strip_tags($_POST['duration']   ?? ''));
$date       = trim(strip_tags($_POST['date']       ?? ''));
$message    = trim(strip_tags($_POST['message']    ?? ''));

// Validação básica
if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Dados inválidos']);
    exit;
}

// PHPMailer via Composer
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $config['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['smtp_user'];
    $mail->Password   = $config['smtp_password'];
    $mail->SMTPSecure = $config['smtp_secure'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $config['smtp_port'];
    $mail->CharSet    = 'UTF-8';

    // Remetente e destinatário
    $mail->setFrom($config['smtp_user'], $config['mail_from_name']);
    $mail->addAddress($config['mail_to'], $config['mail_to_name']);
    $mail->addReplyTo($email, $name);

    // Conteúdo
    $mail->Subject = "Nouveau message de $name — edumachadomusic.ch";
    $lines = [
        "Nom / Name   : $name",
        "Email        : $email",
        "Téléphone    : $phone",
        "Demande      : $service",
    ];
    if ($instrument) $lines[] = "Instrument   : $instrument";
    if ($lessonType) $lines[] = "Modalité     : $lessonType";
    if ($duration)   $lines[] = "Durée        : $duration";
    if ($date)       $lines[] = "Date souhait : $date";
    $lines[] = "";
    $lines[] = "Message :";
    $lines[] = $message;

    $mail->Body = implode("\n", $lines);

    $mail->send();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Échec de l\'envoi']);
}
