<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receiver email (change this to your HR or test email)
    $to = "info@sunnylights.co.in";

    // Collect form data safely
    $fname = htmlspecialchars($_POST["fname"]);
    $lname = htmlspecialchars($_POST["lname"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $city = htmlspecialchars($_POST["current-city"]);
    $linkedin = htmlspecialchars($_POST["linkedIn-profile"]);
    $coverLetter = htmlspecialchars($_POST["Cover-Letter"]);
    $jobTitle = htmlspecialchars($_POST["Job_Title"] ?? $_POST["Job Title"]);

    // File upload handling
    $resume = $_FILES['resume']['tmp_name'];
    $resumeName = $_FILES['resume']['name'];

    if (!$email) {
        echo "Invalid email address.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP server configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@sunnylights.co.in'; // your real email
        $mail->Password = 'Info!@!#244';            // your real password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        // Sender and recipient
        $mail->setFrom('info@sunnylights.co.in', 'Sunny Light Career Form');
        $mail->addAddress($to);
        $mail->addReplyTo($email, $fname . ' ' . $lname);

        // Attach resume file if uploaded
        if (!empty($resume)) {
            $mail->addAttachment($resume, $resumeName);
        }

        // Email format and body
        $mail->isHTML(true);
        $mail->Subject = "Job Application - " . $jobTitle;
        $mail->Body = "
        <h2 style='text-align:center;'>New Job Application Received</h2>
        <table width='100%' cellspacing='5' cellpadding='8' style='border:1px solid #ccc;'>
            <tr bgcolor='#f2f2f2' ><td><strong>Job Title:</strong></td><td>$jobTitle</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>First Name:</strong></td><td>$fname</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>Last Name:</strong></td><td>$lname</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>Email:</strong></td><td>$email</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>Phone:</strong></td><td>$phone</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>Current City:</strong></td><td>$city</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>LinkedIn:</strong></td><td>$linkedin</td></tr>
            <tr bgcolor='#f2f2f2' ><td><strong>Cover Letter:</strong></td><td>$coverLetter</td></tr>
        </table>
        <p><strong>Resume attached with this email.</strong></p>
        ";

        $mail->AltBody = "
        Job Title: $jobTitle
        Name: $fname $lname
        Email: $email
        Phone: $phone
        City: $city
        LinkedIn: $linkedin
        Cover Letter: $coverLetter
        ";

        // Send email
        $mail->send();

        // SweetAlert Success Message
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                Swal.fire({
                    toast: true,
                    position: "center",
                    icon: "success",
                    title: "Application successfully submitted!",
                    showConfirmButton: false,
                    timer: 2500
                }).then(() => {
                    window.location.href = "career.php";
                });
            });
        </script>';
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
