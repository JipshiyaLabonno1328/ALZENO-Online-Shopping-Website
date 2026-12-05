
<?php
require_once 'mailer.php';

$result = sendEmail(
    'jipshiya@gmail.com',
    'ALZENO Customer',
    'Welcome to ALZENO',
    'Thank you for joining our fashion family!'
);

if ($result) {
    echo "ALZENO Email Sent Successfully!";
} else {
    echo "Email Failed! Please check your settings.";
}
?>
