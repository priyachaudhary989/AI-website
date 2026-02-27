

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>cloud and devops</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    </head>
    <body>

    <?php
include "header.php"
?>

    <!--  cloud first-section -->

    <section class="cds-hero-section">
  <div class="cds-text-wrapper">
    <h1>
      <span class="cds-highlight-green">CLOUD & DEVOPS</span><br>
      <span class="cds-highlight-blue">SERVICES</span>
    </h1>
    <p class="cds-subtext">Seamlessly Develop And Deploy Applications In The Cloud</p>
    <div class="cds-button-wrapper">
      <a href="contact.php" class="cds-cta-button">BOOK A FREE CONSULTATION</a>
    </div>
  </div>
  <div class="cds-image-wrapper">
    <img src="./Images/cloud-img1.png" alt="Man holding laptop with DevOps graphic" class="cds-main-image">
  </div>
</section>



<!-- cloud second section  -->


<div class="cloudthird-one">
  <div class="testimonial-track">
    <div class="testimonial-item">
      <img src="./Images/cloud-devps1.png" alt="Client 1">
      <h3 class="xb-item--title">
         "Highly Recommended Cloud Solutions <span>(4.89 Rating)</span>"
      </h3>
    </div>
    <div class="testimonial-item">
      <img src="./Images/cloud-devps2.png" alt="Client 2">
      <h3 class="xb-item--title">
        - "Great AWS Cloud Support <span>(4.8 Rating)</span>"
      </h3>
    </div>
    <div class="testimonial-item">
      <img src="./Images/cloud-devps3.png" alt="Client 3">
      <h3 class="xb-item--title">
        - "Reliable and Scalable Services <span>(4.9 Rating)</span>"
      </h3>
    </div>
  
    <!-- Duplicate items for seamless loop -->

    <div class="testimonial-item">
      <img src="./Images/cloud-devps1.png" alt="Client 1">
      <h3 class="xb-item--title">
        - "Highly Recommended Cloud Solutions <span>(4.89 Rating)</span>"
      </h3>
    </div>
    <div class="testimonial-item">
      <img src="./Images/cloud-devps2.png" alt="Client 1">
      <h3 class="xb-item--title">
        - "Highly Recommended Cloud Solutions <span>(4.89 Rating)</span>"
      </h3>
    </div>
    <div class="testimonial-item">
      <img src="./Images/cloud-devps3.png" alt="Client 1">
      <h3 class="xb-item--title">
        - "Highly Recommended Cloud Solutions <span>(4.89 Rating)</span>"
      </h3>
    </div>
  </div>
</div>



  <!-- cloud third  section  -->


  <div class="cloudthird-onesection">
    <div class="cloudthird-para">
      <h1>seamlessly develop and deploy<br> applications in the cloud</h1>
      <p>Use our cloud DevOps consulting services to get the most value out of your<br> cloud infrastructure and DevOps initiatives.</p>
    </div>
  </div>



  <!-- cloud  fourth section  -->



  <div class="cloudstats-section">
  <div class="cloud-stat">
    <div class="number teal" data-target="99">01%</div>
    <div class="description">
      Of Businesses That Adopt Cloud Reduced Computing Costs
    </div>
  </div>
  <div class="cloud-stat">
    <div class="number orange" data-target="50">01%</div>
    <div class="description">
      Increase In Team Productivity Noted Among Organizations Adopting DevOps
    </div>
  </div>
  <div class="cloud-stat">
    <div class="number purple" data-target="30">01%</div>
    <div class="description">
      Faster Recovery From Failures Reported By Companies Implementing DevOps Practices
    </div>
  </div>
</div>

<div class="cloud-button">
<a href="contact.php" class="cloudcta-button">BOOK A FREE CONSULTATION</a>
</div>
<script>
  document.querySelectorAll('.number').forEach(el => {
    const target = +el.getAttribute('data-target');
    let count = 1;
    const update = () => {
      if (count < target) {
        count++;
        el.textContent = count.toString().padStart(2, '0') + '%';
        requestAnimationFrame(update);
      } else {
        el.textContent = target + '%';
      }
    };
    update();
  });
</script>


<!-- cloud five section  -->


<div class="cloudfive-grid">
  <div class="cloudfive-para">
    <h1>cloud & devops
Services</h1>
<p>Use our cloud DevOps consulting services to get the most value out of your
cloud infrastructure and DevOps initiatives.</p>
  </div>
<div class="cloud-grid">
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-network-wired"></i></div>
    <p class="cloud-description">INFRASTRUCTURE DESIGN</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-dollar-sign"></i></div>
    <p class="cloud-description">COSTS OPTIMIZATION</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-code"></i></div>
    <p class="cloud-description">INFRASTRUCTURE AS A CODE</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-sync-alt"></i></div>
    <p class="cloud-description">Continuous Integration</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-rocket"></i></div>
    <p class="cloud-description">Continuous Deployment</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-project-diagram"></i></div>
    <p class="cloud-description">Blue Green Deployment</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-database"></i></div>
    <p class="cloud-description">Data Consistency</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-shield-alt"></i></div>
    <p class="cloud-description">Data Integrity</p>
  </div>
  <div class="cloud-item" onclick="window.location.href='contact.php'">
    <div class="cloud-icon"><i class="fas fa-clone"></i></div>
    <p class="cloud-description">Redundancy</p>
  </div>
</div>
<div class="cloudfiv-butto">
<a href="services.php" class="cloudcta-fivebtn">VIEW MORE SERVICES</a>
</div>
</div>




<!-- clous six sectio  -->

<div class="closix-section">
  <h1>Improve your development <br>efficiency with managed Cloud<br> and DevOps services</h1>
  <div class="clopara-section">
    <div class="imagesix-container">
      <img src="./Images/cloud six.png" alt="cloud img" class="cloudsix-image">
      <div class="closix-button">
        <a href="contact.php" class="cloudcta-sixebtn">VIEW MORE SERVICES</a>
      </div>
    </div>
  </div>
</div>



<!-- cloud seven section  -->
 


<section class="timeline-section">
  <div class="timeline-container">
    <div class="timeline-left">
      <h2 class="timeline-heading">HOW WE GET IT <br> DONE QUICK.</h2>
    </div>
    <div class="timeline-right">
      <div class="timeline">
     <div class="timeline-row">
      <div class="timeline-marker">1</div>
      <div class="timeline-content">
        <h3>DISCOVERY & DESIGN</h3>
        <p>We gather requirements and design a system that optimizes resources, ensures reliability, and meets your project’s needs.</p>
        <img src="./Images/cloudseven1.jpg" alt="Step 1">
      </div>
    </div>
    <div class="timeline-row">
      <div class="timeline-marker orange">2</div>
      <div class="timeline-content">
        <h3>COST & APPROVAL</h3>
        <p>We offer a transparent cost estimate based on the project’s scope, complexity, and timeline for approval.</p>
        <img src="./Images/cloudseven2.jpg" alt="Step 2">
      </div>
    </div>

      <div class="timeline-row">
      <div class="timeline-marker orange">2</div>
      <div class="timeline-content">
        <h3>Deployment & CI/CD</h3>
        <p>We automate cloud resource setup and configure CI/CD pipelines for fast, error-free deployments.</p>
        <img src="./Images/cloudseven3.jpg" alt="Step 2">
      </div>
    </div>
    <div class="timeline-row">
      <div class="timeline-marker orange">2</div>
      <div class="timeline-content">
        <h3>Support & Maintenance</h3>
        <p>Post-launch, we handle bug fixes, optimizations, and updates to keep your cloud environment running smoothly.</p>
        <img src="./Images/cloudseven4.jpg" alt="Step 2">
      </div>
      </div>
    </div>
  </div>
</section>




<!-- cloud eight section  -->


<section class="cloudeight-section">
  <div class="cloudeight-icons">
    <img src="./Images/cta_icon_02.png" class="cloudeight-icon cloudeight-aws" alt="AWS">
    <img src="./Images/cta_icon_03.png" class="cloudeight-icon cloudeight-docker" alt="Docker">
    <img src="./Images/cta_icon_04.png" class="cloudeight-icon cloudeight-k8s" alt="Kubernetes">
    <img src="./Images/cta_icon_05.png" class="cloudeight-icon cloudeight-gcp" alt="GCP">
    <img src="./Images/cta_icon_06.png" class="cloudeight-icon cloudeight-azure" alt="Azure">
    <img src="./Images/cloudeight-img.png" class="cloudeight-iconbig" alt="Landing Page">
  </div>

  <div class="cloudeight-content">
    <h2>CLOUD & DEVOPS<br>TECH STACK</h2>
    <a href="contact.php" class="cloudeight-button">BOOK A FREE CONSULTATION</a>
  </div>
</section>



<!--  cloud nine section -->



<section class="modern-tech-section">
  <div class="modern-tech-content">
    <h2>Easily deploy your app in the cloud using<br>modern and efficient tech stack</h2>

    <a href="contact.php" class="modern-tech-button">
      
      <span class="text">LET’S DISCUSS<br>ABOUT THAT</span>
    </a>
  </div>
</section>


<!-- cloud ten section -->


<!-- 
<section class="cloudten-section">
  <h2 class="cloudten-heading">Latest News From<br>Our Experts</h2>
  <div class="cloudten-cards">

    
    <div class="cloudten-card">
      <img src="./Images/blog_img_01.jpg" alt="Blog 1" class="cloudten-card-img">
      <div class="cloudten-meta">admin</div>
      <h3 class="cloudten-title">DevOps for both Discontinuous and Continuous Improvements</h3>
      <a href="contact.php" class="cloudten-arrow">↗</a>
    </div>


    <div class="cloudten-card">
      <img src="./Images/cloudten-img2.jpg" alt="Blog 2" class="cloudten-card-img">
      <div class="cloudten-meta">admin</div>
      <h3 class="cloudten-title">Five Great DevOps Job Opportunities</h3>
      <a href="contact.php" class="cloudten-arrow">↗</a>
    </div>

    
    <div class="cloudten-card">
      <img src="./Images/cloudten-img3.jpg" alt="Blog 3" class="cloudten-card-img">
      <div class="cloudten-meta">admin</div>
      <h3 class="cloudten-title">Anthropic AI Model Automates Developer Mouse Movements</h3>
      <a href="contact.php" class="cloudten-arrow">↗</a>
    </div>

  </div>

  <div class="cloudten-readall">
    <a href="contact.php" class="cloudten-readall-btn">Read All Blog</a>
  </div>
</section> -->




<!-- cloud eleven section  -->

<!-- 
<section class="cloudten-newsletter">
  <div class="cloudten-newsletter-card">
  
    <div class="cloudten-shapes">
      <div class="shape square"></div>
      <div class="shape circle"></div>
      <div class="shape arch"></div>
      <div class="shape triangle"></div>
    </div>

  
    <h2>SUBSCRIBE OUR NEWSLETTER</h2>
    <p>Subscribe our newsletter for the future updates and insights</p>

    <form class="cloudten-newsletter-form">
      <input type="email" placeholder="info@example.com" required>
      <button type="submit">SUBSCRIBE</button>
    </form>

    <div class="cloudten-terms">
      <label>
        <input type="checkbox" required>
        I agree with <a href="#">Privacy Policy</a> and <a href="#">Terms</a>
      </label>
    </div>
  </div>
</section> -->







<?php
include "footer.php"
?>     
    </body>
</html>
