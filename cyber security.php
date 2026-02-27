<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Initialize message variables
$successMessage = "";
$errorMessage = "";

// Check if form is submitted
if (isset($_POST['submit'])) {
    // Sanitize input
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $phone   = htmlspecialchars(trim($_POST['phone']));
    $company = htmlspecialchars(trim($_POST['company']));
    $message = nl2br(htmlspecialchars(trim($_POST['message'])));

    // Load PHPMailer
    require 'phpmailer/Exception.php';
    require 'phpmailer/SMTP.php';
    require 'phpmailer/PHPMailer.php';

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
        $mail->addAddress('priyapss989@gmail.com', 'priyaji');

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
        $successMessage = "✅ Message has been sent successfully.";
    } catch (Exception $e) {
        $errorMessage = "❌ Message could not be sent. Error: {$mail->ErrorInfo}";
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
        <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
        <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>

    </head>
    <body>

    <?php
include "header.php"
?>

<!-- CYBER FRIST SECTION -->


  <section class="cyberhero">
  <div class="shield"></div>
  <h1>SECURING</h1>
  <div class="cyberhero-content">
    <div class="text">
      Your Organization's Digital Landscape<br>
      From Cyber Risks
    </div>
    <a href="cyber security.php" class="cybercta-button">Explore solutions</a>
  </div>
</section>


<!-- cyber secont section -->

<div class="full-screen-container">
  <div class="top-image"></div>
  <div class="bottom-image"></div>
</div>



<!-- CYBER -THIRD SECTION -->

<div class="cyber-slidercont">
<div class="slider-container">
    <div class="slider-track">
      <img src="./Images/da-brand1.png" class="cycyberlogo" alt="cyberlogo2">
      <img src="./Images/da-brand2.png" class="cyberlogo" alt="cyberlogo3">
      <img src="./images/da-brand03.png" class="cyberlogo" alt="cyberlogo1">
      <img src="./Images/da-brand04.png" class="cyberlogo" alt="cyberlogo2">
      <img src="./Images/da-brand05.png" class="cyberlogo" alt="cyberlogo3">
      <img src="./Images/da-brand1.png" class="cyberlogo" alt="cyberlogo1">
      <img src="./Images/da-brand04.png" class="cyberlogo" alt="cyberlogo2">
      <img src="./Images/da-brand2.png" class="cyberlogo" alt="cyberlogo3">
    </div>
  </div>
  <div class="cyber-threepara">
  <h1><span>300K clients worldwide</span></h1>
</div>
  <div class="slider-container">
    <div class="slider-track reverse">
    <img src="./Images/da-brand1.png" class="cyberlogo" alt="cyberlogo2">
      <img src="./Images/da-brand2.png" class="cyberlogo" alt="cyberlogo3">
      <img src="./images/da-brand03.png" class="cyberlogo" alt="cyberlogo1">
      <img src="./Images/da-brand04.png" class="cyberlogo" alt="cyberlogo2">
      <img src="./Images/da-brand05.png" class="cyberlogo" alt="cyberlogo3">
      <img src="./Images/da-brand1.png" class="cyberlogo" alt="cyberlogo1">
      <img src="./Images/da-brand04.png" class="cyberlogo" alt="cyberlogo2">
      <img src="./Images/da-brand2.png" class="cyberlogo" alt="cyberlogo3">
    </div>
  </div>
  </div>


  <!-- cyber section four section  -->



  <section class="features-section">
  <div class="features-headding">
  <h1><span>Our recent SEO work</span></h1>
</div>
<div class="features-grid">
    <div class="feature-card">
      <div class="icon">🔒</div>
      <h3>Secure Your Network</h3>
      <ul>
        <li>Consistently Secure the Enterprise.</li>
        <li>Apply AI inline to prevent evasive.</li>
        <li>Simplify network security operations.</li>
        <li>Adopt Zero Trust across the network.</li>
        <li>Simplify with AI-Powered SASE.</li>
      </ul>
    </div>
    <div class="feature-card">
      <div class="icon">☁️</div>
      <h3>Secure Your Cloud</h3>
      <ul>
        <li>End-to-End Cloud Security.</li>
        <li>Real-Time Threat Detection.</li>
        <li>Identity & Access Management.</li>
        <li>Data Encryption & Privacy.</li>
        <li>Compliance & Governance.</li>
      </ul>
    </div>
    <div class="feature-card">
      <div class="icon">📊</div>
      <h3>Data Source Identification</h3>
      <ul>
        <li>Accelerate Threat Detection.</li>
        <li>Automate Security Processes.</li>
        <li>Streamline Incident Response.</li>
        <li>Attack Surface Management.</li>
        <li>Integrated Security Monitoring.</li>
      </ul>
    </div>
    <div class="feature-card">
      <div class="icon">🧠</div>
      <h3>Threat Intel & Response</h3>
      <ul>
        <li>Let our experts be part of your team.</li>
        <li>Move from reactive to proactive.</li>
        <li>Get world-class threat intelligence.</li>
        <li>Every second counts when attacked.</li>
        <li>Make our experience your experience.</li>
      </ul>
    </div>
    <div class="feature-image">
    <img src="./Images/cyberfour-section.png" alt="Security Illustration" />
  </div>
    <div class="feature-card">
      <div class="icon">🏢</div>
      <h3>Solutions By Industry</h3>
      <ul>
        <li>Public sector</li>
        <li>Financial services</li>
        <li>Manufacturing</li>
        <li>SMBs</li>
        <li>Healthcare</li>
      </ul>
    </div>
  </div>
  <div class="center-glow">
    <div class="glow-circle"></div>
  </div>
  <div class="cta-container">
    <a href="Casestudy.php" class="cta-button">Get started now</a>
  </div>
</section>



<!-- CYBER FIVE SECTION -->


<section class="cyber-section">
  <div class="cyber-container">
    <div class="cyber-text">
      <button class="about-btn">About us</button>
      <h1>Trusted Cybersecurity <br>Solutions Over 35 Years</h1>
      <p>
      With over 35 years of experience, innomax is a trusted leader in cybersecurity solutions, providing customized strategies to protect sensitive data.
       Our commitment to innovation and customer satisfaction makes us a reliable in safeguarding your digital assets.
      </p>
      <a href="#" class="get-started-btn">Get started now</a>
    </div>
    <div class="cyber-visual-wrapper">
      <img src="./Images/cyberfive-img.png" alt="Team Member" class="cyber-image">
      <div class="info-box">
        <h2>120+</h2>
        <p>Our honest specialist <br>team member</p>
      </div>
    </div>
  </div>
</section>



<!-- CYBER SIX SECTION  -->


<section class="cybersix-features-section">
  <div class="cybersix-feature-box">
    <img src="./Images/frature-icon01-1.png" alt="Icon" class="cybersix-feature-icon">
    <h3>Proactive Detection</h3>
    <p>We catch threats early to keep your systems safe.</p>
  </div>
  <div class="cybersix-feature-box">
    <img src="./Images/frature-icon02-1.png" alt="Icon" class="cybersix-feature-icon">
    <h3>Real-Time Response</h3>
    <p>We respond instantly minimizing to protect your systems.</p>
  </div>
  <div class="cybersix-feature-box">
    <img src="./Images/frature-icon03-1.png" alt="Icon" class="cybersix-feature-icon">
    <h3>AI-Powered Security</h3>
    <p>We use AI to enhance and ensuring detection and automate protection.</p>
  </div>
  <div class="cybersix-feature-box">
    <img src="./Images/frature-icon04-1.png" alt="Icon" class="cybersix-feature-icon">
    <h3>Risk & Compliance</h3>
    <p>We help you meet regulations and manage security risks effectively.</p>
  </div>
</section>


<!-- CYBER SEVEN SECTION -->

<section class="cyberseven-workflow-section">
  <h2 class="cyberseven-title">Our Security Workflow</h2>
  <div class="cyberseven-workflow-steps">
    
    <div class="cyberseven-step">
      <div class="cyberseven-circle-border cyberseven-yellow">
        <div class="cyberseven-circle">
          <i class="cyberseven-icon">🔒</i>
          <p>Risk Assessment &<br>Consultation</p>
        </div>
      </div>
      <span class="cyberseven-step-number">01</span>
    </div>

    <div class="cyberseven-step">
      <div class="cyberseven-circle-border cyberseven-cyan cyberseven-large">
        <div class="cyberseven-circle cyberseven-large">
          <i class="cyberseven-icon">💾</i>
          <p>Solution Design and<br>Implementation</p>
        </div>
      </div>
      <span class="cyberseven-step-number">02</span>
    </div>

    <div class="cyberseven-step">
      <div class="cyberseven-circle-border cyberseven-orange">
        <div class="cyberseven-circle">
          <i class="cyberseven-icon">🎧</i>
          <p>Monitoring and<br>Support</p>
        </div>
      </div>
      <span class="cyberseven-step-number">03</span>
    </div>

  </div>
</section>


<!-- cyber eight section -->


<section class="cyberseven-slider-section">
  <h2 class="cyberseven-slider-title">Industries We Serve</h2>

  <div class="cyberseven-slider-container">
    <div class="cyberseven-slider-track">
      <!-- Original Cards -->
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">📘</div><div class="cyberseven-slider-label">Education</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🏭</div><div class="cyberseven-slider-label">Manufacturing</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">💰</div><div class="cyberseven-slider-label">Crypto</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🏥</div><div class="cyberseven-slider-label">Healthcare</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🛒</div><div class="cyberseven-slider-label">Retail</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">⚖️</div><div class="cyberseven-slider-label">Legal</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🚚</div><div class="cyberseven-slider-label">Logistics</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">💻</div><div class="cyberseven-slider-label">Technology</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🏦</div><div class="cyberseven-slider-label">Finance</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🌍</div><div class="cyberseven-slider-label">Environment</div></div>

      <!-- Duplicate Cards for seamless loop -->
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">📘</div><div class="cyberseven-slider-label">Education</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🏭</div><div class="cyberseven-slider-label">Manufacturing</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">💰</div><div class="cyberseven-slider-label">Crypto</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🏥</div><div class="cyberseven-slider-label">Healthcare</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🛒</div><div class="cyberseven-slider-label">Retail</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">⚖️</div><div class="cyberseven-slider-label">Legal</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🚚</div><div class="cyberseven-slider-label">Logistics</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">💻</div><div class="cyberseven-slider-label">Technology</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🏦</div><div class="cyberseven-slider-label">Finance</div></div>
      <div class="cyberseven-slider-card"><div class="cyberseven-slider-icon">🌍</div><div class="cyberseven-slider-label">Environment</div></div>
    </div>
  </div>

  <div class="cyberseven-button-wrapper">
    <a href="contact.php" class="cyberseven-button">Explore solutions</a>
  </div>
</section>



<!-- cyber nine section  -->


      <!-- Slide 1 -->
    
<div class="cybernine-section">
  <h1>Our amazing customers.</h1>
  <div class="swiper cybernine-slider">
    <div class="swiper-wrapper">

      <div class="swiper-slide">
        <div class="cybernine-slide-inner">
          <div class="cybernine-left" style="background-image: url('./Images/cybernine-img1.png');">
            <div class="cybernine-left-content">
              <h3>Madrid</h3>
              <p>Luminous enhances data security</p>
            </div>
          </div>
          <div class="cybernine-right">
            <blockquote>
              “Thanks to Innomax, we’ve greatly reduced our vulnerability to cyberattacks. 
              Their advanced solutions give us confidence in our security strategy,
              ensuring robust protection against threats.”
            </blockquote>
            <p><strong>Sophia Turner</strong><br>Founder at Madrid</p>

            <hr />

            <div class="cybernine-kpis">
              <div class="kpi">
                <span class="kpi-number">27 min</span>
                <p class="kpi-text">to detect and prevent threats,<br>down from 90 minutes.</p>
              </div>
              <div class="kpi">
                <span class="kpi-number">97.7%</span>
                <p class="kpi-text">uptime ensured through<br>secure systems integration.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="swiper-slide">
        <div class="cybernine-slide-inner">
          <div class="cybernine-left" style="background-image: url('./Images/cybernine-img2.png');">
            <div class="cybernine-left-content">
              <h3>Luminous</h3>
              <p>Luminous enhances data security</p>
            </div>
          </div>
          <div class="cybernine-right">
            <blockquote>
            “With Innomax's real-time threat detection, our sensitive data is more secure than ever. 
            Their team implemented advanced security measures, ensuring we meet all compliance requirements.”
            <p><strong>Mike Davis</strong><br>CTO at Luminous</p>

            <hr />

            <div class="cybernine-kpis">
              <div class="kpi">
                <span class="kpi-number">27 min</span>
                <p class="kpi-text">to detect and prevent threats,<br>down from 90 minutes.</p>
              </div>
              <div class="kpi">
                <span class="kpi-number">97.7%</span>
                <p class="kpi-text">uptime ensured through<br>secure systems integration.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="swiper-slide">
        <div class="cybernine-slide-inner">
          <div class="cybernine-left" style="background-image: url('./Images/cybernine-img3.png');">
            <div class="cybernine-left-content">
              <h3>Bitstamp</h3>
              <p>Bitstamp secures customer.</p>
            </div>
          </div>
          <div class="cybernine-right">
            <blockquote>
            "Thanks to innomax, we have a strong <br> security framework that protects our data <br>
             and ensures compliance with industry regulations. Their solutions provide real- 
            <br>time threat detection, with confidence."
            </blockquote>
            <p><strong>John Lee</strong><br>CEO at Bitstamp</p>

            <hr />

            <div class="cybernine-kpis">
              <div class="kpi">
                <span class="kpi-number">27 min</span>
                <p class="kpi-text">to detect and prevent threats,<br>down from 90 minutes.</p>
              </div>
              <div class="kpi">
                <span class="kpi-number">97.7%</span>
                <p class="kpi-text">uptime ensured through<br>secure systems integration.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Slide 4 -->

      <div class="swiper-slide">
        <div class="cybernine-slide-inner">
          <div class="cybernine-left" style="background-image: url('./Images/cybernine-img4.png');">
            <div class="cybernine-left-content">
              <h3>Santander</h3>
              <p>Luminous enhances data security.</p>
            </div>
          </div>
          <div class="cybernine-right">
            <blockquote>
            “Innomax’s proactive solutions have greatly reduced our risk exposure. Their expert team implemented strong defenses,
             helping us stay ahead of evolving cyber threats and keep our business secure.”
            </blockquote>
            <p><strong>Sophia Turner</strong><br>Founder at Santander</p>

            <hr />

            <div class="cybernine-kpis">
              <div class="kpi">
                <span class="kpi-number">45 min</span>
                <p class="kpi-text">To detect and respond, <br> down from 2+ hours..</p>
              </div>
              <div class="kpi">
                <span class="kpi-number">99.9%</span>
                <p class="kpi-text">Protection Near-total visibility ,<br> against cyber threats..</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 5 -->
      <div class="swiper-slide">
        <div class="cybernine-slide-inner">
          <div class="cybernine-left" style="background-image: url('./Images/cybernine-img5.png');">
            <div class="cybernine-left-content">
              <h3>FirstQuadrant</h3>
              <p>FirstQuadrant mitigates risk.</p>
            </div>
          </div>
          <div class="cybernine-right">
            <blockquote>
              “Thanks to Innomax, we’ve greatly reduced our vulnerability to cyberattacks. 
              Their advanced solutions give us confidence in our security strategy,
              ensuring robust protection against threats.”
            </blockquote>
            <p><strong>Laura Chen</strong><br>Founder at Firstquadrant</p>

            <hr />

            <div class="cybernine-kpis">
              <div class="kpi">
                <span class="kpi-number">15 min</span>
                <p class="kpi-text">average detection time, <br> a 70% improvement.</p>
              </div>
              <div class="kpi">
                <span class="kpi-number">98.9%</span>
                <p class="kpi-text">threat mitigation security <br> success rate.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
     
    </div>
  </div>

  <!-- Slider Nav -->
  <div class="cybernine-slider-nav">
    <button data-slide="0" class="active">Madrid</button>
    <button data-slide="0" class="active">Luminous</button>
    <button data-slide="0" class="active">Bitstamp</button>
    <button data-slide="0" class="active">Santander</button>
    <button data-slide="0" class="active">FirstQuadrant</button>
    <!-- More buttons for other slides -->
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
  const cybernineSwiper = new Swiper(".cybernine-slider", {
    loop: false,
    speed: 600,
  });

  const navButtons = document.querySelectorAll(".cybernine-slider-nav button");

  navButtons.forEach((btn, index) => {
    btn.addEventListener("click", () => {
      navButtons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      cybernineSwiper.slideTo(index);
    });
  });
</script>




<!-- CYBER TEN SECTION  -->


<section class="awards-section">
  <div class="cyberten-container">
    <div class="achievements-badge">✨ Our Achievements</div>
    <h2 class="section-title">Awards And Recognition</h2>
    <p class="section-description">
      We're proud of the awards we’ve earned, reflecting our dedication to delivering top-notch cybersecurity solutions and the trust our clients place in us.
    </p>

    <div class="awards-grid">
      <div class="award-card">
        <img src="./Images/cyberten-img1.png" alt="Best Network Security 2023" />
        <p class="award-title">Best Network Security 2023</p>
      </div>
      <div class="award-card">
        <img src="./Images/cyberten-img2.png" alt="Cyber Defense Leader 2022" />
        <p class="award-title">Cyber Defense Leader 2022</p>
      </div>
      <div class="award-card">
        <img src="./Images/cyberten-img3.png" alt="Data Protection Awards 2020" />
        <p class="award-title">Data Protection Awards 2020</p>
      </div>
      <div class="award-card">
        <img src="./Images/cyberten-img4.png" alt="Innovator in Security 2023" />
        <p class="award-title">Innovator in Security 2023</p>
      </div>
    </div>
  </div>
</section>



<!-- CYBER ELEVEN SECTION -->


<!-- remove this section -->

<!-- CYBER TWELVE SECTION -->


<section class="cyber-twelve-section">
  <div class="cyber-twelve-box">
    <div class="cyber-twelve-info">
      <span class="cyber-twelve-tag">📍 You are here</span>
      <h2>Let's Start</h2>
      <p>Initiating Your Journey to Success and Growth.</p>
      <ul class="cyber-twelve-details">
        <li><span>📞</span> +(1) 1230 452 8597</li>
        <li><span>📧</span> innomax@gmail.com</li>
        <li><span>📍</span> Sunshine example road</li>
      </ul>
      <img src="./Images/cybertwelve-img.png" alt="Contact illustration" style="max-width:100%;">
    </div>
    <div class="cyber-twelve-form">
      <span class="cyber-twelve-tag">🤝 Let's connect!</span>
      <h3>Send Us A Message, And We'll Promptly Discuss Your Project With You.</h3>

      <!-- Success or error message -->
      <?php if ($successMessage): ?>
        <div class="message success"><?= $successMessage ?></div>
      <?php elseif ($errorMessage): ?>
        <div class="message error"><?= $errorMessage ?></div>
      <?php endif; ?>

      <form action="" method="post">
        <div class="cyber-twelve-grid">
          <input type="text" name="name" placeholder="Your name" required>
          <input type="email" name="email" placeholder="Email" required>
          <input type="text" name="phone" placeholder="Phone">
          <input type="text" name="company" placeholder="Company name">
        </div>
        <textarea name="message" rows="4" placeholder="How can we help you today?" required></textarea>
        <button type="submit" name="submit">Submit now ➤</button>
      </form>
    </div>
  </div>
</section>



<!-- CYBER 13 SECTION -->

<div class="cyberheadding">
<div style="text-align: center;">
  <div class="social-heading">✨ Join the Innomax Community</div>
</div>
<div class="social-row">
  <a href="cyber security.php" class="social-link">
    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111370.png" alt="Discord">
    <span>Discord</span>
  </a>
  <a href="cyber security.php" class="social-link">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter">
    <span>Twitter</span>
  </a>
  <a href="cyber security.php" class="social-link">
    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111646.png" alt="Telegram">
    <span>Telegram</span>
  </a>
  <a href="cyber security.php" class="social-link">
    <img src="https://cdn-icons-png.flaticon.com/512/145/145807.png" alt="LinkedIn">
    <span>LinkedIn</span>
  </a>
  <a href="cyber security.php" class="social-link">
    <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube">
    <span>YouTube</span>
  </a>
</div>
</div>





<?php
include "footer.php"
?>

         
    </body>
</html>
