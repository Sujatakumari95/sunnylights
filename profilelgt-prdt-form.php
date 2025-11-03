<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "sydv4348@gmail.com"; // Your email
    $product_code = htmlspecialchars($_POST["productCode"]);
    $customer_name = htmlspecialchars($_POST["customerName"]);
    $customer_email = htmlspecialchars($_POST["customerEmail"]);
    $customer_message = htmlspecialchars($_POST["customerMessage"]);

    if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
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
        $mail->addReplyTo($customer_email, $customer_name);

        $mail->isHTML(true);
        $mail->Subject = "New Product Query Received";
        $mail->Body = "
        <table width='100%' cellspacing='5' cellpadding='5' style='border:2px solid #000;'>
            <tr><td colspan='2' align='center' style='font-size:20px;'><strong>Product Query Form</strong></td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Product Code</strong></td><td>$product_code</td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Name</strong></td><td>$customer_name</td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Email</strong></td><td>$customer_email</td></tr>
            <tr bgcolor='#f9f9f9'><td><strong>Message</strong></td><td>$customer_message</td></tr>
        </table>";

        $mail->AltBody = "Product Query Form:\nProduct Code: $product_code\nName: $customer_name\nEmail: $customer_email\nMessage: $customer_message";

        $mail->send();

        session_start();
        $_SESSION['query_success'] = true;

        $currentPage = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $currentPage");
        exit;

    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}

// SweetAlert after redirect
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
    unset($_SESSION['query_success']);
}
?>
