<?php
 require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    $mail = new PHPMailer(true);

    try { 
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // $mail->Username   = 'tribalkiteschool@gmail.com';       // ✅ your Gmail
        // $mail->Password   = 'tthv ymrb plcj okli';
        
        $mail->Username   = 'generic.tribalsand@gmail.com';       // ✅ your Gmail
        $mail->Password   = 'cpozxrtucvldttmc';
        

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //$mail->setFrom($email, $name);
        $mail->setFrom('generic.tribalsand@gmail.com', 'Tribal Kite School');
        $mail->addReplyTo($email, $name); // user reply goes here

        // $mail->setFrom('random@gmail.com', 'Website');

        $mail->addAddress('san@sevamedcare.com'); // ✅ your receiving email
        $mail->addAddress('spandey@sevamedcare.com'); // ✅ your receiving email
        $mail->addAddress('kite@tribalsand.com'); // ✅ your receiving email
        $mail->addAddress('valentina@tribalsand.com'); // ✅ your receiving email
        $mail->isHTML(true);
        $mail->Subject = "New Contact Message from $name";
        $mail->Body = "
                    <h1>NEW ENQUIRY FROM TRIBAL KITE SCHOOL</h1>
                    <table cellpadding='10' cellspacing='0' border='1' style='border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 14px;'>
                         
                        <tr>
                            <td><strong>Name</strong></td>
                            <td>" . htmlspecialchars($name) . "</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>$email</td>
                        </tr>
                        <tr>
                            <td><strong>Phone</strong></td>
                            <td>$phone</td>
                        </tr>
                        <tr>
                            <td><strong>Message</strong></td>
                            <td>$message</td>
                        </tr>
                    </table>
                ";
        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message";
        $mail->send();
        echo "Thank you! Your message has been sent.";
    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}

?>
