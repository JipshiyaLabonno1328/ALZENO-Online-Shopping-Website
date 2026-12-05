                                                                      
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

function sendEmail($toEmail, $toName, $subject, $message, $attachment = null, $attachmentName = 'ALZENO-Invoice.pdf')
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'jipshiya@gmail.com';
        $mail->Password = 'gtavzhqytusxgqnc';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom('jipshiya@gmail.com', 'ALZENO');
        $mail->addAddress($toEmail, $toName);

        // Attach PDF invoice
        if ($attachment !== null) {
            if (!file_exists($attachment)) {
                error_log("ALZENO: Invoice PDF not found: " . $attachment);
                return false;
            }

            $mail->addAttachment($attachment, $attachmentName);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;

        $mail->Body = "
            <div style='background:#faf8f4;padding:25px;font-family:Arial'>
                <h1 style='color:#801f32'>ALZENO</h1>
                <h2>$subject</h2>
                $message
                <p>Elegance in Every Detail</p>
            </div>
        ";

        $mail->AltBody = strip_tags($message);

        $mail->send();

        return true;

    } catch (\Throwable $e) {
        error_log("ALZENO EMAIL ERROR: " . $e->getMessage());
        error_log("PHPMailer Error: " . $mail->ErrorInfo);

        return false;
    }
}
?>
                                                                                                                    

