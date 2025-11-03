<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "info@sunnylights.co.in"; // you can change this to your domain email for testing
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $serviceNeeded = htmlspecialchars($_POST["serviceNeeded"]);
    $message = htmlspecialchars($_POST["message"]);

    if (!$email) {
        echo "Invalid email address.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@sunnylights.co.in'; // must exist
        $mail->Password = 'Info!@!#244';                    // real password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        // Recipients
        $mail->setFrom('info@sunnylights.co.in', 'Website Get A Quote Inquiry Form');
        $mail->addAddress($to);
        $mail->addReplyTo($email, $name); // important to avoid spam detection

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Get A Quote Form Received";
        $mail->Body = "
        <table width='100%' cellspacing='5' cellpadding='5' style='border:2px solid #000;'>
            <tr><td colspan='2' align='center' style='font-size:20px;'>Get A Quote Form</td></tr>
            <tr bgcolor='#f2f2f2'><td><strong>Name</strong></td><td>$name</td></tr>
            <tr bgcolor='#f2f2f2'><td><strong>Email</strong></td><td>$email</td></tr>
            <tr bgcolor='#f2f2f2'><td><strong>ServiceNeeded</strong></td><td>$serviceNeeded</td></tr>
            <tr bgcolor='#f2f2f2'><td><strong>Message</strong></td><td>$message</td></tr>
        </table>";
        $mail->AltBody = "Get A Quote Form Received:\nName: $name\nEmail: $email\nServiceNeeded: $serviceNeeded\nMessage: $message";

        // Send email
        $mail->send();
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
              <script>
                  document.addEventListener("DOMContentLoaded", function () {
                      Swal.fire({
                          toast: true,
                          position: "center",
                          icon: "success",
                          title: "Form successfully submitted!",
                          showConfirmButton: false,
                          timer: 2000
                      }).then(() => {
                          window.location.href = "index.php";
                      });
                  });
              </script>';
    } catch (Exception $e) {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
    }
}
?>
