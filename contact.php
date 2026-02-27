<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/PHPMailer.php';

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $phone   = htmlspecialchars(trim($_POST['phone']));
    $company = htmlspecialchars(trim($_POST['company']));
    $message = nl2br(htmlspecialchars(trim($_POST['message'])));

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'priyapss989@gmail.com';
        $mail->Password   = 'atoz enxx aega ukzx'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom($email, $name);
        $mail->addAddress('priyapss989@gmail.com', 'priya');

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Message';
        $mail->Body    = "
            <h3>New Contact Message</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Company:</strong> $company</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

        $mail->send();
        echo "<script>alert(' Message has been sent successfully.'); window.history.back();</script>";
    } catch (Exception $e) {
        echo "<script>alert(' Message could not be sent. Error: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
    </head>
    <body>

    <?php
include "header.php"
?>

    <!-- first-section -->

<section class="contact-section">
  <div class="contactone-container">
    <div class="contact-left">
      <a href="contact.php" class="contact-link">
        <img src="https://cdn-icons-png.flaticon.com/512/726/726623.png" alt="Headset Icon" class="contact-icon">
        Contact us
      </a>
      <h1 class="contact-heading">
        Connect with our team for<br>
        innovative solutions and<br>
        your digital success
      </h1>
    </div>

    <div class="contact-right">
      <img src="./Images/it-img.png" alt="Support Agent" class="agent-img">
    </div>
  </div>
</section>


<!-- Second-section -->

<section class="contact-form-section">
  <div class="contact-form-container">
    <div class="form-box">
      <h2>Send us a message</h2>
      <p>Give us a chance to serve and bring magic to your brand.</p>

      <form action="" method="POST" class="contact-form">
  <div class="form-row">
    <input type="text" name="name" placeholder="Name*" required>
    <input type="email" name="email" placeholder="Email*" required>
  </div>
  <div class="form-row">
    <input type="text" name="phone" placeholder="Phone*" required>
    <input type="text" name="company" placeholder="Company">
  </div>
  <div class="form-row">
    <textarea name="message" placeholder="Message" rows="5"></textarea>
  </div>
  <button type="submit" name="submit" class="submit-p-btn">
    Send message ➔
  </button>
</form>

    </div>

    <div class="contact-info-box">
      <h3>Contact Info</h3>
      <p><strong>📞</strong> +1 (123) 452 8597</p>
      <p><strong>📧</strong> aitechnology@Services.com</p>

      <div class="social-ico">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>

      <div class="office-info">
        <h4>Gautam Buddh Nagar Uttar Pradesh 201301 Office</h4>
        <p>SUITE NO. 105 H-73 SECTOR 63 Noida, Gautam Buddh Nagar Uttar Pradesh 201301</p>

        <h4>Noida Office</h4>
        <p>SUITE NO. 105 H-73 SECTOR 63 Noida, Gautam Buddh Nagar Uttar Pradesh 201301</p>

        <h4>Our Office Open Time</h4>
        <p>Mon - Sat: 8.am - 7.pm<br>Sunday: Closed</p>
      </div>
    </div>
  </div>
</section>






<!-- Third-section -->


<div class="map-section">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d112141.90793948292!2d77.28367132275393!3d28.556708890483343!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1740047137545!5m2!1sen!2sin"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>




<!-- four-section -->


<section class="consultation-banner">
  <div class="contact-container">
    <div class="banner-content">
      <div class="textpara-content">
        <h1>Stop wasting money<br>on bad SEO.</h1>
        <p>Book a free consultation for the SEO results you need.</p>
        <a href="contact.php" class="btn-consult">Book a free consultation</a>
      </div>
      <div class="image-content">
        <img src="./Images/co-4img.png" alt="SEO Consultation">
      </div>
    </div>
  </div>
</section>

<?php
include "footer.php"
?>

         
    </body>
</html>
