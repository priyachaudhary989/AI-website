<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = htmlspecialchars($_POST["name"]);
    $email   = htmlspecialchars($_POST["email"]);
    $phone   = htmlspecialchars($_POST["phone"]);
    $address = htmlspecialchars($_POST["address"]);
    $message = nl2br(htmlspecialchars($_POST["cover-letter"]));

    // File validation
    $allowedExt = ['pdf', 'doc', 'docx', 'jpg'];
    $file       = $_FILES["resume"];
    $fileName   = $file["name"];
    $fileTmp    = $file["tmp_name"];
    $fileSize   = $file["size"];
    $ext        = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        die("<script>alert('❌ Invalid file type.'); window.history.back();</script>");
    }

    if ($fileSize > 15 * 1024 * 1024) {
        die("<script>alert('❌ File size exceeds 15MB.'); window.history.back();</script>");
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'priyapss989@gmail.com'; // Replace with your Gmail
        $mail->Password   = 'atoz enxx aega ukzx';   // Use Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom($email, $name);
        $mail->addAddress('priyapss989@gmail.com', 'HR'); // Replace with your receiver email

        $mail->addAttachment($fileTmp, $fileName);

        $mail->isHTML(true);
        $mail->Subject = "New Job Application from $name";
        $mail->Body    = "
            <h2>Job Application Details</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Address:</strong> $address</p>
            <p><strong>Cover Letter:</strong><br>$message</p>
        ";

        $mail->send();
        echo "<script>alert('✅ Application sent successfully!'); window.location.href='career details.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('❌ Mail error: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Career Detail</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style.css">  
   <!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>

</head>
<body>

    <?php
include "header.php"
?>



<!-- career detail  one section -->

<!-- Career Details Hero Section -->
<section class="career-details-hero">
  <div class="career-details-overlay">
    <div class="career-details-content">
      <h2 class="career-details-subtitle">🚀 Career Opportunities</h2>
      <h1 class="career-details-heading">
        Discover Your Future<br>with AI
      </h1>
      <!-- <p class="career-details-description">
        Explore our job roles, growth paths, and the impact you can make by joining our team.
      </p> -->
      <!-- <a href="contact.php" class="career-details-btn">View Openings</a> -->
    </div>
  </div>
</section>






<!-- career detail two section -->



<div class="careertwi-container">
    <!-- Job Description -->
    <div class="careertwi-left">
      <h2 class="careertwi-title">Technical Project Manager - Full-time</h2>
      <p><strong>Department:</strong> Technical Project Manager</p>
      <p><strong>No. of Openings:</strong> 3</p>
      <p><strong>Job Type:</strong> Full-time</p>
      <p><strong>Location:</strong> Warsaw, Poland</p>
      <p><strong>Salary:</strong> $80k to $100k (Based on experience)</p>
      <p><strong>Deadline:</strong> December 10, 2024</p>
      <p><strong>Experience Required:</strong> 5+ Years</p>

      <p>We’re looking for a <strong>Technical Project Manager</strong> and knowledgeable <strong>Product Designer</strong> to join our technical team in Warsaw, Poland. You’ll be expected to utilize bleeding-edge technology and robust techniques.</p>

      <p>You should be an excellent communicator and comfortable managing multiple tasks. You also need to be a team player and have a problem-solving aptitude.</p>

      <p>Working quickly and creatively should come naturally to you, as well as being an innovative problem-solver who takes pride in producing logical, simple, and effective solutions to what are often very new and complex issues.</p>

    </div> 

    <!-- Application Form -->


    <div class="careertwi-right">
      <h2 class="careertwi-form-title">Apply for this job</h2>
      <p class="careertwi-form-note">
        AI Technology Services doesn’t accept unsolicited resumes from recruiters or employment agencies.
      </p>
<form class="careertwi-form" enctype="multipart/form-data" method="POST" action="career details.php">
    
        <div class="careertwi-form-grid">
          <div class="careertwi-form-group">
            <label for="name">Name*</label>
            <input type="text" id="name" name="name" required />
          </div>

          <div class="careertwi-form-group">
            <label for="email">Email*</label>
            <input type="email" id="email" name="email" required />
          </div>

          <div class="careertwi-form-group">
            <label for="phone">Phone*</label>
            <input type="tel" id="phone" name="phone" required />
          </div>

          <div class="careertwi-form-group">
            <label for="address">Address*</label>
            <input type="text" id="address" name="address" required />
          </div>

          <div class="careertwi-form-group careertwi-full-width">
            <label for="cover-letter">Cover Letter</label>
            <textarea id="cover-letter" name="cover-letter" rows="6"></textarea>
          </div>

          <div class="careertwi-form-row careertwi-full-width">
            <div class="careertwi-form-upload">
              <label for="resume">Upload your resume / CV</label>
              <input type="file" id="resume" name="resume" accept=".pdf, .doc, .jpg" required />
              <small class="careertwi-form-fileinfo">
                Accepted file types: pdf, doc, jpg. Max. file size: 15 MB.
              </small>
            </div>
            <div class="careertwi-form-submit-wrapper">
              <button type="submit" class="careertwi-form-submit">Submit Application</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>



  <div class="careertwi-multi-columns">
  <div class="careertwi-subsection"> 
    <h3>Experience:</h3>
    <ul>
      <li>5+ years in project management roles</li>
      <li>3+ years working with Agile methodologies</li>
      <li>Technical background in software or product development</li>
    </ul>
  </div>  

  <!-- Optional Skills -->
  <div class="careertwi-subsection"> 
    <h3>Optional Skills:</h3>
    <ul>
      <li>Scrum certification</li>
      <li>UI/UX understanding</li>
      <li>Basic knowledge of web technologies</li>
    </ul>
  </div> 

  <!-- Benefits -->
  <div class="careertwi-subsection"> 
    <h3>Benefits:</h3>
    <ul>
      <li>Health and wellness programs</li>
      <li>Flexible working hours</li>
      <li>Opportunities for professional development</li>
    </ul>
  </div> 
</div>




<!-- career details  three  section  -->


<section class="cardetail-section">
  <div class="cardetail-container">
    <div class="cardetail-banner-content">

      <div class="cardetail-text-content">
        <h1>Stop wasting money<br>on bad SEO.</h1>
        <p>Book a free consultation for the SEO results you need.</p>
        <a href="contact.php" class="cardetail-btn">Book a free consultation</a>
      </div>

      <div class="cardetail-image-content">
        <img src="./Images/co-4img.png" alt="SEO Consultation">
      </div>

    </div>
  </div>
</section>











<!-- footer section  -->


<?php
include "footer.php"
?>
 

</body>
</html>
