<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "info@sunnylights.co.in"; // your email
    $model_number = htmlspecialchars($_POST["model_number"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $requirement = htmlspecialchars($_POST["requirement"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@sunnylights.co.in';
        $mail->Password = 'Info!@!#244';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('info@sunnylights.co.in', 'Website Product Query');
        $mail->addAddress($to);
        $mail->addReplyTo($email);

        $mail->isHTML(true);
        $mail->Subject = "Product Query Received";
        $mail->Body = "
        <table width='100%' cellspacing='5' cellpadding='5' style='border:2px solid #000;'>
            <tr><td colspan='2' align='center' style='font-size:20px;'><strong>Product Query Form</strong></td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Model Number</strong></td><td>$model_number</td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Email</strong></td><td>$email</td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Phone</strong></td><td>$phone</td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Requirement</strong></td><td>$requirement</td></tr>
        </table>";

        $mail->AltBody = "Product Query Form:\nModel Number: $model_number\nEmail: $email\nPhone: $phone\nRequirement: $requirement";

        $mail->send();

        // Store status in session and redirect (PRG pattern)
        session_start();
        $_SESSION['query_success'] = true;

        $currentPage = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $currentPage");
        exit;

    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}

// After redirect, show SweetAlert only once
session_start();
if (!empty($_SESSION['query_success'])) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
          <script>
              document.addEventListener("DOMContentLoaded", function () {
                  Swal.fire({
                      icon: "success",
                      title: "Your query has been submitted!",
                      text: "We will get back to you shortly.",
                      confirmButtonText: "OK"
                  });
              });
          </script>';
    unset($_SESSION['query_success']); // remove flag
}
?>
