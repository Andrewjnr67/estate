<?php
use PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(isset($_POST["send"])){
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'ihesieneandrew3@gmail.com';// your gmail
    $mail->Password = 'ypoggnyzlgusyzcd';// your gmail app password
    $mail->SMTPSecure = 'ssl';
    $mail->port = 465;

    $mail->setFrom('ihesieneandrew3@gmail.com'); //your gmail

    $mail->addAddress($_POST["email"]);

    $mail->isHTML(true);

    $mail->subject = $_POST["subject"];
    $mail->send();

    echo 
    "
    <script>
    alert('Sent Successfully');
    document.location.href = 'index.php';
    </script>
    ";

}
?>