<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['submit'])) {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $contact = $_POST['contact'];
    $company = $_POST['company'];
    $message = $_POST['message'];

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

        $mail->setFrom('priyapss989@gmail.com', 'Contact Form');
        $mail->addAddress('priyapss989@gmail.com', 'Priya');

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Message';
        $mail->Body    = "Name: $name <br>Email: $email <br>Phone: $contact <br>Company: $company <br>Message: $message";

        $mail->send();
        $successMessage = "✅ Message has been sent successfully.";
    } catch (Exception $e) {
        $errorMessage = "❌ Message could not be sent. Please try again.";
    }
}
?>


<?php
include "header.php"
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-Fo3rlrZj/k7ujTTXREp2VUY8O3U9c3kV6Ge9dZc5tbQbqTFfZDxWj0tJZgAtcJ7L5lV7KMI3svNnFvKxvZb+ig=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

</head>
<script src="js/index.js"></script>

<body>



    <!-- CLOSE HEADER -->

    <!--  index  first-section -->

    <div class="hero-section">
        <div class="hero-content">
            <h1>Transform Business with Reliable AI Solutions That Scale</h1>
            <p>Tailored AI solutions designed to enhance your business efficiency, security, and performance.</p>

            <a href="contact.php" class="hero-button">
                Get Started Now <span class="arrow-circle">→</span>
            </a>
        </div>

        <div class="hero-image">
            <img src="./Images/hero-img.png" alt="Hero Image">
        </div>
    </div>





    <!--index  second-section -->


    <div class="container-section1">
        <div class="column-sec1">
            <div class="logo-left">
                <i class="fas fa-star"></i>
            </div>
            <div class="text-content">
                <h3>Expert Team Members</h3>
                <p>We take pride in assembling a diverse and highly skilled team of professionals.</p>
            </div>
        </div>
        <div class="column-sec1">
            <div class="logo-left">
                <i class="fas fa-star"></i>
            </div>
            <div class="text-content">
                <h3>Fastest Customer Service</h3>
                <p>We pride ourselves on providing the fastest customer service in the industry.</p>
            </div>
        </div>

        <div class="column-sec1">
            <div class="logo-left">
                <i class="fas fa-star"></i>
            </div>
            <div class="text-content">
                <h3>Reasonable Pricing</h3>
                <p>We believe in providing reasonable pricing that offers exceptional value.</p>
            </div>
        </div>
    </div>



    <!-- index  third-section -->



    <div class="container-mission">
        <!-- Column 1 -->
        <div class="container-mission-column">
            <div class="icon-heading">
                <i class="icon">💼</i>
                <h3>About Us</h3>
            </div>
            <div class="content">
                Technology AI Services provides innovative, scalable solutions to drive business growth and efficiency. Our expert team ensures your business remains competitive with tailored AI Services and reliable support for long-term success.
            </div>
            <img src="./Images/about-img.png" alt="About Us Image" />
        </div>

        <!-- Column 2 -->
        <div class="container-mission-column">
            <div class="icon-heading">
                <i class="icon">🚀</i>
                <h3>Our Mission</h3>
            </div>
            <div class="content">
                To deliver cutting-edge AI solutions that drive business growth, boost productivity, and ensure long-term helping competitiveness. We are dedicated to scalable, reliable technology and exceptional support.
            </div>
            <img src="./Images/OurMission-img.png" alt="Mission Image" />
        </div>

        <!-- Column 3 -->
        <div class="container-mission-column">
            <div class="icon-heading">
                <i class="icon">🌟</i>
                <h3>Our Vision</h3>
            </div>
            <div class="content">
                Our Vision is to empower businesses with innovative AI solutions that drive growth, efficiency, and long-term success. We deliver scalable technology to keep you competitive and ready for the future.
            </div>
            <img src="./Images/OurVision-img.png" alt="Vision Image" />
        </div>

    </div>




    <!--index  four section   -->


    <div class="full-width-image" id="bgSection" style="background-image: url('./Images/new3.jpg');">
        <div class="container-bg-img">
            <div class="left">
                <h2 class="left-h2">Core expertise</h2>

                <div class="expertise-item active" onclick="showImage('it', event)">
                    <span><span class="icon">📚</span> AI management</span>
                    <span>↗</span>
                </div>

                <div class="expertise-item" onclick="showImage('data', event)">
                    <span><span class="icon">📚</span> Data tracking & security</span>
                    <span>↗</span>
                </div>

                <div class="expertise-item" onclick="showImage('crm', event)">
                    <span><span class="icon">📚</span> Custom CRM services</span>
                    <span>↗</span>
                </div>

                <div class="expertise-item" onclick="showImage('web', event)">
                    <span><span class="icon">📚</span> Website development</span>
                    <span>↗</span>
                </div>
            </div>

            <div class="right">
                <img id="smallImage" src="./Images/new4.png" alt="Expertise Image">
            </div>
        </div>
    </div>



   <script>
        function showImage(type, event) {
            const imageMap = {
                it: "./Images/new3.jpg",
                data: "./Images/new1.jpg",
                crm: "./Images/new2.jpg",
                web: "./Images/new4.png"
            };

            document.getElementById("bgSection").style.backgroundImage = `url('${imageMap[type]}')`;
            document.getElementById("smallImage").src = imageMap[type];

            document.querySelectorAll(".expertise-item").forEach(item => {
                item.classList.remove("active");
            });

            event.currentTarget.classList.add("active");
        }
    </script>



    <!--index five-section -->


    <section class="brand-section">
        <h3>✶ BRAND WE WORK WITH ✶</h3>
        <div class="brand-grid">
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand1.png" alt="Shopify"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand2.png" alt="Umbraco"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand3.png" alt="Kentico"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand4.png" alt="Microsoft .NET"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand5.png" alt="React JS"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand6.png" alt="Apple"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand7.png" alt="Sitefinity"></a>
            </div>
            <div class="brand-item">
                <a href="index.php"><img src="./Images/brand8.png" alt="Magento"></a>
            </div>
        </div>
    </section>



    <!-- index six -section -->



    <section class="section-stats">
        <div class="stats-row">

            <!-- Card 1 -->
            <div class="card-stats">
                <div class="popup-img popup-img-top">
                    <img src="./Images/popimg1.png" alt="Top">
                </div>
                <div class="popup-img popup-img-bottom">
                    <img src="./Images/popimg2.png" alt="Bottom">
                </div>
                <h4 class="card-heading">Managing</h4>
                <p class="card-description">We're already helping to manage 56K+ of companies in the world.</p>
                <h2 class="card-number">56K+</h2>
                <p class="card-description">Companies trust us</p>
            </div>

            <!-- Card 2 -->
            <div class="card-stats">
                <div class="popup-img popup-img-top">
                    <img src="./Images/popimg3.png" alt="Top">
                </div>
                <div class="popup-img popup-img-bottom">
                    <img src="./Images/popimg4.png" alt="Bottom">
                </div>
                <h4 class="card-heading">Supported by over</h4>
                <p class="card-description">Available worldwide, we're currently active in 30 countries.</p>
                <h2 class="card-number">1200+</h2>
                <p class="card-description">Companies trust us</p>
            </div>

            <!-- Card 3 -->
            <div class="card-stats">
                <div class="popup-img popup-img-top">
                    <img src="./Images/popimg5.png" alt="Top">
                </div>
                <div class="popup-img popup-img-left">
                    <img src="./Images/popimg6.png" alt="Left">
                </div>
                <div class="popup-img popup-img-bottom">
                    <img src="./Images/popimg3.png" alt="Bottom">
                </div>
                <h4 class="card-heading">Working in</h4>
                <p class="card-description">We're assures clients of live successful outcomes, our confidence and reliability.</p>
                <h2 class="card-number">100%</h2>
                <p class="card-description">Results Guaranteed</p>
            </div>

        </div>
    </section>




    <!--index seven section -->


    <div class="swiper-main">
        <div class="swiper-header">
            <div class="left-content">
                <h1>Recent works</h1>
                <p>Recent Works showcases our latest projects.</p>
            </div>
            <div class="right-content">
                <a href="Casestudy.php" class="view-r-button">View Case Study</a>
            </div>
        </div>
    </div>


    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide">
                <div class="slidepara-content">
                    <img src="./Images/six-img.png" alt="Slide 1" />
                    <div class="textsli-content">
                        <h2>Delivering remote solutions</h2>
                        <p>Delivering Remote Solutions provides teams with tools for effective and productivity from anywhere.</p>
                        <div class="tags">
                            <a href="index.php" class="tag">LOGO</a>
                            <a href="index.php" class="tag">PRODUCT DESIGN</a>
                            <a href="index.php" class="tag">VISUAL IDENTITY</a>
                        </div>
                        <a href="index.php" class="view-button">View Case Study</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide">
                <div class="slidepara-content">
                    <img src="./Images/six1-img.png" alt="Slide 2" />
                    <div class="textsli-content">
                        <h2>Real-time health monitoring..</h2>
                        <p>Real-Time Health Monitoring via Mobile App tracks logo vital signs, enabling early detection.</p>
                        <div class="tags">
                            <a href="index.php" class="tag">APP</a>
                            <a href="index.php" class="tag">PRODUCT DESIGN</a>
                            <a href="index.php" class="tag">VISUAL IDENTITY</a>
                        </div>
                        <a href="index.php" class="view-button">View Case Study</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide">
                <div class="slidepara-content">
                    <img src="./Images/six2-img.png" alt="Slide 3" />
                    <div class="textsli-content">
                        <h2>Simple time management..</h2>
                        <p>Simple Time Management boosts productivity by prioritizing tasks and reducing distractions.</p>
                        <div class="tags">
                            <a href="index.php" class="tag">3D</a>
                            <a href="index.php" class="tag">visual identity</a>
                            <a href="index.php" class="tag">visual identity</a>
                        </div>
                        <a href="index.php" class="view-button">View Case Study</a>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="swiper-slide">
                <div class="slidepara-content">
                    <img src="./Images/six3-img.png" alt="Slide 4" />
                    <div class="textsli-content">
                        <h2>Real-time health monitoring..</h2>
                        <p>Real-Time Health Monitoring via Mobile App tracks logo vital signs, enabling early detection.</p>
                        <div class="tags">
                            <a href="index.php" class="tag">APP</a>
                            <a href="index.php" class="tag">DESIGN SYSTEM</a>
                            <a href="index.php" class="tag">visual identity</a>
                        </div>
                        <a href="index.php" class="view-button">View Case Study</a>
                    </div>
                </div>
            </div>

        </div>
        <div class="custom-pagination"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    


    <!--index  eight-section -->



    <div class="workflow-wrapper">
        <div class="workflow-container">
            <div class="workflow-left">
                <h2>Our 5-step workflow</h2>
                <p>Our Technology Efficient Workflow in 5 Steps ensures streamlined AI solutions. We start by understanding your needs, then plan the project, design intuitive interfaces, build robust systems, and thoroughly test.</p>
                <a href="about_us.php" class="workflow-button">View Case Study</a>
            </div>

            <div class="workflow-right">
                <div class="image-stack" id="imageStack">
                    <div class="image-container">
                        <img src="./Images/seve1-img.png" alt="Step 1">
                        <div class="step-number">01</div>
                        <div class="step-caption">
                            <strong>Consultation & needs analysis</strong><br>
                            We first understand your challenges to tailor a solution that fits your needs.
                        </div>
                    </div>
                    <div class="image-container">
                        <img src="./Images/seve2-img.png" alt="Step 2">
                        <div class="step-number">02</div>
                        <div class="step-caption">
                            <strong> Planning & strategy development</strong><br>
                            Our team crafts a strategic plan, defining the project roadmap and setting timelines.
                        </div>
                    </div>
                    <div class="image-container">
                        <img src="./Images/seven3-img.png" alt="Step 3">
                        <div class="step-number">03</div>
                        <div class="step-caption">
                            <strong>Design & development</strong><br>
                            Our designers create intuitive interfaces, while developers build scalable, robust systems
                        </div>
                    </div>
                    <div class="image-container">
                        <img src="./Images/seve4-img.png" alt="Step 4">
                        <div class="step-number">04</div>
                        <div class="step-caption">
                            <strong>Testing & quality assurance</strong><br>
                            We rigorously test for security, performance resolving any issues before deployment.
                        </div>
                    </div>
                    <div class="image-container">
                        <img src="./Images/seven5-img.png" alt="Step 5">
                        <div class="step-number">05</div>
                        <div class="step-caption">
                            <strong>Deployment & ongoing support</strong><br>
                            We first understand your challenges to tailor a solution that fits your needs.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- nine-section  -->




    <section class="custom-video-section">
        <div class="custom-video-overlay">
            <a href="https://www.youtube.com/watch?v=cRXm1p-CNyk" class="popup-video play-button">
                <span class="play-icon"></span>
            </a>
        </div>
    </section>




    <!--index ten----section -->

    <div class="testimonial-section">
        <div class="testimonial-swiper-box">
            <div class="swiper testimonialSwiper">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="profile-section">
                                <img src="./Images/nin-img.png" alt="James Edward" class="profile-pic" />
                                <div class="profile-info">
                                    <h3>James Edward</h3>
                                    <p>CEO of BrightTech</p>
                                </div>

                                <!-- Rating moved here -->
                                <div class="rating">
                                    <img src="./Images/nine-star.png" alt="5 stars" />
                                    <span>5.0</span>
                                </div>
                            </div>

                            <div class="testimonial-content">
                                <p>We’ve worked with Technology for over a year, and their AI Services have been nothing short of excellent.
                                    They are quick to respond, reliable, and have helped us avoid several critical issues.</p>
                            </div>
                        </div>
                    </div>


                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="profile-section">
                                <img src="./Images/nin1-img.png" alt="James Edward" class="profile-pic" />
                                <div class="profile-info">
                                    <h3>James Edward</h3>
                                    <p>CEO of BrightTech</p>
                                </div>

                                <!-- Rating moved here -->
                                <div class="rating">
                                    <img src="./Images/nine-star.png" alt="5 stars" />
                                    <span>5.0</span>
                                </div>
                            </div>

                            <div class="testimonial-content">
                                <p>We’ve worked with Technology for over a year, and their AI Services have been nothing short of excellent.
                                    They are quick to respond, reliable, and have helped us avoid several critical issues.</p>
                            </div>
                        </div>
                    </div>


                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="profile-section">
                                <img src="./Images/nin2-img.png" alt="James Edward" class="profile-pic" />
                                <div class="profile-info">
                                    <h3>James Edward</h3>
                                    <p>CEO of BrightTech</p>
                                </div>

                                <!--Rating moved here -->
                                <div class="rating">
                                    <img src="./Images/nine-star.png" alt="5 stars" />
                                    <span>5.0</span>
                                </div>
                            </div>

                            <div class="testimonial-content">
                                <p>We’ve worked with Technology for over a year, and their AI Services have been nothing short of excellent.
                                    They are quick to respond, reliable, and have helped us avoid several critical issues.</p>
                            </div>
                        </div>
                    </div>


                    <!-- Slide 4 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="profile-section">
                                <img src="./Images/nin1-img.png" alt="James Edward" class="profile-pic" />
                                <div class="profile-info">
                                    <h3>James Edward</h3>
                                    <p>CEO of BrightTech</p>
                                </div>

                                <!--  Rating moved here -->
                                <div class="rating">
                                    <img src="./Images/nine-star.png" alt="5 stars" />
                                    <span>5.0</span>
                                </div>
                            </div>

                            <div class="testimonial-content">
                                <p>We’ve worked with Technology for over a year, and their AI Services have been nothing short of excellent.
                                    They are quick to respond, reliable, and have helped us avoid several critical issues.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
       const testimonialSwiper = new Swiper(".testimonialSwiper", {
  slidesPerView: 1.2,
  spaceBetween: 20,
  loop: true,
  centeredSlides: true,
  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    480: {
      slidesPerView: 1.1,
    },
    768: {
      slidesPerView: 1.5,
    },
    1024: {
      slidesPerView: 2.2,
    },
  },
});

    </script>


    <!-- eleven--section -->


    <div class="team-section">
        <div class="heading-container">
            <h2>Our team</h2>
            <img src="./Images/ten-img.png" class="avatar top-icon icon1">
            <img src="./Images/ten1-img.png" class="avatar top-icon icon2">
            <img src="./Images/ten2-img.png" class="avatar top-icon icon3">
        </div>
        <div class="bottom-content">
            <div class="left-list">
                <ul>
                    <li>Skilled and Experienced Team.</li>
                    <li>Comprehensive AI Support.</li>
                    <li>Expertise Across Technologies.</li>
                    <li>24/7 Support and Monitoring.</li>
                </ul>
            </div>

            <div class="middle-button">
                <a href="our_team.php"class="meet-team-btn-link">Meet our team</a>
            </div>

            <div class="right-text">
                <h3>Our dedicated AI experts team committed to your success</h3>
                <p>
                    Our dedicated AI experts are committed to your success, delivering tailored,
                    scalable solutions that drive growth and efficiency. Your success is our focus.
                </p>
            </div>
        </div>
    </div>




    <!-- tweal-section -->


    <div class="contact-wrapper">
        <div class="ratings-row">
            <div class="rating-box">⭐ 4.8 <span>Clutch</span></div>
            <div class="rating-box">⭐ 5.0 <span>GoodFirms</span></div>
            <div class="rating-box">⭐ 5.0 <span>DESIGNRUSH</span></div>
        </div>

        <div class="main-content">
            <div class="form-section">
                <h4>📨 Let's connect!</h4>
                <p>Send us a message, and we'll promptly discuss your project with you.</p>

                <?php if (isset($successMessage)) echo "<p style='color: green; font-weight:bold;'>$successMessage</p>"; ?>
                <?php if (isset($errorMessage)) echo "<p style='color: red; font-weight:bold;'>$errorMessage</p>"; ?>

                <form method="POST" action="">
                    <input type="text" name="name" placeholder="Your Name" required />
                    <input type="email" name="email" placeholder="Email" required />
                    <input type="tel" name="contact" placeholder="Phone" />
                    <input type="text" name="company" placeholder="Company Name" />
                    <textarea name="message" placeholder="How can we help you?" required></textarea>
                    <button type="submit" name="submit" class="indexsubmit-btn">Let's talk</button>
                </form>
            </div>

         
            <div class="profimg-section">
                <img src="./Images/cont-img11.jpg" alt="Niko Rockensub" class="profi-pic" />
                <h3>Niko Rockensub</h3>
                <p>Chief Operating Officer (COO)</p>
                <div class="indexsocial-icons">
                    <a href="#" class="indexsocial-link facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="indexsocial-link twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="indexsocial-link linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="indexsocial-link instagram"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>





    <!-- nine section  javascript -->

    <script>
        $(document).ready(function() {
            $('.popup-video').magnificPopup({
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 300,
                preloader: false,
                fixedContentPos: false,
                iframe: {
                    patterns: {
                        youtube: {
                            index: 'youtube.com/',
                            id: function(url) {
                                var match = url.match(/[?&]v=([^?&]+)/);
                                return match && match[1] ? match[1] : null;
                            },
                            src: 'https://www.youtube.com/embed/%id%?autoplay=1'
                        }
                    },
                    srcAction: 'iframe_src',
                },
                callbacks: {
                    open: function() {
                        $('html').css('overflow', 'hidden');
                    },
                    close: function() {
                        $('html').css('overflow', 'auto'); 
                    }
                }
            });
        });
    </script>




    <!-- eight-section script -->

     
    <script>
        const imageStack = document.getElementById('imageStack');
        const containers = imageStack.querySelectorAll('.image-container');
        let currentIndex = 0;
        const totalImages = containers.length;
        let isScrolling = false;

        function scrollToImage(index) {
            const height = containers[0].clientHeight;
            imageStack.style.transform = `translateY(-${height * index}px)`;
        }

        function handleScroll(e) {
            if (isScrolling) return;
            isScrolling = true;

            if (e.deltaY > 0) {
                currentIndex = Math.min(currentIndex + 1, totalImages - 1);
            } else {
                currentIndex = Math.max(currentIndex - 1, 0);
            }

            scrollToImage(currentIndex);

            setTimeout(() => {
                isScrolling = false;
            }, 600);
        }

        document.querySelector('.workflow-right').addEventListener('wheel', handleScroll);
    </script> 




    <!-- this is seven-section Csript -->

    <script>
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            centeredSlides: true,
            slidesPerView: 1.3,
            spaceBetween: 30,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".custom-pagination",
                clickable: true,
            },
        });
    </script>

    <!-- FOOTER -->


    <?php
    include "footer.php"
    ?>

</body>

</html>