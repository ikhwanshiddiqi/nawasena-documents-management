<?php

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// // send email function using PHPMailer Library

// if (!function_exists('sendEmail')) {
//     function sendEmail($mailConfig)
//     {
//         require 'PHPMailer/src/Exception.php';
//         require 'PHPMailer/src/PHPMailer.php';
//         require 'PHPMailer/src/SMTP.php';

//         $mail = new PHPMailer(true);
//         $mail->SMTPDebug = 0;
//         $mail->isSMTP();
//         $mail->Host = env('EMAIL_HOST');
//         $mail->SMTPAuth = true;
//         $mail->Username = env('EMAIL_USERNAME');
//         $mail->Password = env('EMAIL_PASSWORD');
//         $mail->SMTPSecure = env('EMAIL_ENCRYPTION');
//         $mail->Port = env('EMAIL_PORT');
//         $mail->setFrom($mailConfig['mail_from_email'], $mailConfig['mail_from_name']);
//         $mail->addAddress($mailConfig['mail_recipient_email'], $mailConfig['mail_recipient_name']);
//         $mail->isHTML(true);
//         $mail->Subject = $mailConfig['mail_subject'];
//         $mail->Body = $mailConfig['mail_body'];
//         if ($mail->send()) {
//             return true;
//         } else {
//             return false;
//         }
//     }
// }
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!function_exists('sendEmail')) {
    function sendEmail($mailConfig)
    {
        require 'PHPMailer/src/Exception.php';
        require 'PHPMailer/src/PHPMailer.php';
        require 'PHPMailer/src/SMTP.php';

        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host = env('EMAIL_HOST');
            $mail->SMTPAuth = true;
            $mail->Username = env('EMAIL_USERNAME');
            $mail->Password = env('EMAIL_PASSWORD');
            $mail->SMTPSecure = env('EMAIL_ENCRYPTION');
            $mail->Port = env('EMAIL_PORT');
            $mail->setFrom(env('EMAIL_FROM_ADDRESS'), env('EMAIL_FROM_NAME'));
            $mail->addAddress($mailConfig['mail_recipient_email'], $mailConfig['mail_recipient_name']);
            $mail->isHTML(true);
            $mail->Subject = $mailConfig['mail_subject'];
            $mail->Body = $mailConfig['mail_body'];

            if ($mail->send()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            return false;
        }
    }
}
