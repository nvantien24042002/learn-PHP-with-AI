<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require APPPATH . '/PHPMailer/src/Exception.php';
require APPPATH . '/PHPMailer/src/PHPMailer.php';
require APPPATH . '/PHPMailer/src/SMTP.php';

function sendMail($to_email, $to_name, $subject, $body){
    global $email; // mảng cấu hình từ config/email.php

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $email['smtp_host'];              // lấy từ $email['...']
        $mail->SMTPAuth   = true;
        $mail->Username   = $email['smtp_user'];           // lấy từ $email['...']
        $mail->Password   = $email['smtp_pass'];              // lấy từ $email['...']
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port     = $email['smtp_port']  ;              // lấy từ $email['...']

        $mail->setFrom($email['smtp_user'], $email['from_name']);            // email gửi + tên hiển thị
        $mail->addAddress($to_email, $to_name);       // người nhận + tên người nhận
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>