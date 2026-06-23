<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once "vendor/autoload.php";

$mail = new PHPMailer;

try {
    $AWS_SES_HOST = getenv("AWS_SES_HOST");
    $AWS_SES_PORT = getenv("AWS_SES_PORT");
    #$AWS_SES_SMTP_AUTH = getenv("AWS_SES_SMTP_AUTH");
    $AWS_SES_SMTP_AUTH = getenv('AWS_SES_SMTP_AUTH') === 'true';
    $AWS_SES_USER = getenv("AWS_SES_USER");
    $AWS_SES_KEY = getenv("AWS_SES_KEY");
    $CONTACT_SEND_MAIL_FROM = getenv("CONTACT_SEND_MAIL_FROM");
    $CONTACT_ADD_ADDRESS = getenv("CONTACT_ADD_ADDRESS");


    $mail->isSMTP(); //Send using SMTP
    $mail->Host = $AWS_SES_HOST; //Set the SMTP server to send through
   // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
    $mail->Port = $AWS_SES_PORT;
    $mail->SMTPAuth = $AWS_SES_SMTP_AUTH;
    $mail->Username = $AWS_SES_USER;
    $mail->Password = $AWS_SES_KEY;
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    //$mail->AddCC($email);
    $mail->From = $CONTACT_SEND_MAIL_FROM;
   // $mail->FromName = $name;
    $mail->addReplyTo($email, $name);
    $mail->addAddress($CONTACT_ADD_ADDRESS);

    $mail->isHTML(true);

    $mail->Subject = $subject;
    $mail->Body = "
        <p>Nom Pr      nom: " . $name . "</p>
        <p>T      l      phone: " . $phone . "</p>
        <p>Email: " . $email . "<br/></p>
        <p>Message: " . $message . "</p>"
    ;
    $mail->AltBody = $message;

    $mail->send();
    echo '<script language="javascript" type="text/javascript">';
    echo 'window.location.replace("succes.php");';
    echo '</script>';
} catch (Exception $e) {
    echo '<script language="javascript" type="text/javascript">';
    echo 'window.location.replace("error.php");';
    echo '</script>';
}

?>
