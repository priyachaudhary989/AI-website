<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Career</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style.css">  
   <!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>

</head>
<body>

    <?php
include "header.php"
?>



<!-- career one section -->
<!-- Career Hero Section with Background Image -->
<section class="career-hero-bg">
  <div class="career-hero-overlay">
    <div class="career-hero-content">
      <h2 class="career-hero-subtitle">Careers</h2>
      <h1 class="career-hero-heading">
        Join AI and Build <br>Impactful Solutions
      </h1>
        <!-- <p class="career-hero-description">
          Become part of a future-focused team shaping innovation. Let’s create real change together.
        </p> -->
      <!-- <a href="contact.php" class="career-hero-btn">Join the Team</a> -->
    </div>
  </div>
</section>



<!-- career two section  -->



<div class="careertwo-section-top">
  <!-- Content first -->
  <div class="careertwo-section-content">
    <div class="careertwo-section-tag">🎯 Hiring process</div>
    <h2>Our hiring process</h2>

    <div class="careertwo-section-accordion">
      <div class="accordion-item">
        <div class="accordion-header">01 _ Send your CV<span>+</span></div>
        <div class="accordion-content">Apply for a position by sending us your CV or providing a link to your LinkedIn profile,
             and take the first step toward joining our team....</div>
      </div>
      <div class="accordion-item">
        <div class="accordion-header">02 _ Initial screening <span>+</span></div>
        <div class="accordion-content">Our recruiter will get back to you if your resume meets our requirements in
             order to introduce you to the role.</div>
      </div>
      <div class="accordion-item">
        <div class="accordion-header">03 _ Job interview <span>+</span></div>
        <div class="accordion-content">You will meet a few of your potential colleagues to talk about your skills,
             background, and expectations in detail.</div>
      </div>
      <div class="accordion-item">
        <div class="accordion-header">04 _ Test task <span>+</span></div>
        <div class="accordion-content">If needed, we’ll arrange a small test task. Depending on the project and role,
             this may be followed by a client interview.</div>
      </div>

      <div class="accordion-item">
        <div class="accordion-header">05 _ You’re hired! <span>+</span></div>
        <div class="accordion-content">By deciding we are a good match for each other, we’ll 
            agree the terms of you starting your career at AI Technology.</div>
      </div>

    </div>
  </div>

  <!-- Image second -->
  <div class="careertwo-section-image">
    <img src="./Images/cccimg.png" alt="Happy Customer">
   
  </div>
</div>


<script>
  document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
      const item = header.parentElement;
      const isOpen = item.classList.contains('active');

      // Close all
      document.querySelectorAll('.accordion-item').forEach(i => {
        i.classList.remove('active');
        i.querySelector('span').textContent = '+';
      });

      // Open current
      if (!isOpen) {
        item.classList.add('active');
        header.querySelector('span').textContent = '−'; // change to minus
      }
    });
  });
</script>










<!-- career three section -->



 <div class="careerthree-section-button-row">
    <button data-category="all">View all</button>
    <button data-category="branding">Branding</button>
    <button data-category="design">Design</button>
    <button data-category="development">Development</button>
    <button data-category="marketing">Marketing</button>
    <button data-category="support">Support</button>
  </div>

  <!-- Job Cards Grid -->
  <div class="job-grid">
    <div class="job-card" data-category="marketing">
      <div class="job-info">
        <h3>Enterprise SEO Consultant</h3>
        <p>Remote, USA</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="support">
      <div class="job-info">
        <h3>AI Infrastructure Manager</h3>
        <p>Remote, Colombia</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="development">
      <div class="job-info">
        <h3>Technical Project Manager</h3>
        <p>Bangalore (Hybrid)</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="development">
      <div class="job-info">
        <h3>Cloud Solutions Architect</h3>
        <p>Bangalore (Hybrid)</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="support">
      <div class="job-info">
        <h3>AI Support Engineer</h3>
        <p>Remote, Argentina</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="branding">
      <div class="job-info">
        <h3>Global Benefits Manager</h3>
        <p>Remote, Canada</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="design">
      <div class="job-info">
        <h3>UX Designer</h3>
        <p>Remote, India</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="design">
      <div class="job-info">
        <h3>Product UI Designer</h3>
        <p>Remote, USA</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>

    <div class="job-card" data-category="branding">
      <div class="job-info">
        <h3>Creative Strategist</h3>
        <p>Remote, UK</p>
        <span>Full time</span>
      </div>
      <a href="career-details.php" class="job-btn">View Job</a>
    </div>
  </div>

  <!-- Filter Script -->
  <script>
    const buttons = document.querySelectorAll('.careerthree-section-button-row button');
    const jobs = document.querySelectorAll('.job-card');

    buttons.forEach(button => {
      button.addEventListener('click', () => {
        const category = button.getAttribute('data-category');
        jobs.forEach(job => {
          if (category === 'all' || job.getAttribute('data-category') === category) {
            job.style.display = 'flex';
          } else {
            job.style.display = 'none';
          }
        });
      });
    });
  </script>




















<!-- career four section -->



<section class="sectioncareer-four">
  <div class="sectioncareer-four-container">
    <h1>Why people work with us</h1>
    <div class="sectioncareer-four-row">
      <!-- Column 1 -->
      <div class="sectioncareer-four-column">
        <img src="./Images/ourskill-img2.png" alt="Career Growth Logo" class="sectioncareer-four-logo" />
        <h3 class="sectioncareer-four-title">Endless Career Growth</h3>
        <p class="sectioncareer-four-text">
          We provide lots of career growth opportunities to our employees, which is reflected both financially and reputably.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="sectioncareer-four-column">
        <img src="./Images/ourskill-img3.png" alt="Professional Development Logo" class="sectioncareer-four-logo" />
        <h3 class="sectioncareer-four-title">Professional Development</h3>
        <p class="sectioncareer-four-text">
          Our commitment to continuous learning empowers employees to enhance their skills and achieve their career goals.
        </p>
      </div>
    </div>

    <div class="sectioncareer-four-row">
      <!-- Column 1 -->
      <div class="sectioncareer-four-column">
        <img src="./Images/ourskill-img4.png" alt="Leadership Logo" class="sectioncareer-four-logo" />
        <h3 class="sectioncareer-four-title">Leadership Opportunities</h3>
        <p class="sectioncareer-four-text">
          We cultivate leadership qualities, providing platforms for employees to lead projects and teams effectively.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="sectioncareer-four-column">
        <img src="./Images/ourskill-img5.png" alt="Mentorship Logo" class="sectioncareer-four-logo" />
        <h3 class="sectioncareer-four-title">Mentorship Programs</h3>
        <p class="sectioncareer-four-text">
          Our mentorship initiatives connect employees with experienced professionals to guide their career trajectory.
        </p>
      </div>
    </div>

    <div class="sectioncareer-four-row">
      <!-- Column 1 -->
      <div class="sectioncareer-four-column">
        <img src="./Images/ourskill-img6.png" alt="Skill Enhancement Logo" class="sectioncareer-four-logo" />
        <h3 class="sectioncareer-four-title">Skill Enhancement</h3>
        <p class="sectioncareer-four-text">
          We offer workshops and training sessions aimed at enhancing both technical and soft skills.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="sectioncareer-four-column">
        <img src="./Images/ourskill-img7.png" alt="Recognition Logo" class="sectioncareer-four-logo" />
        <h3 class="sectioncareer-four-title">Recognition & Rewards</h3>
        <p class="sectioncareer-four-text">
          Acknowledging and rewarding employee achievements is integral to our culture of growth.
        </p>
      </div>
    </div>
  </div>
</section>





<!-- career five section -->

  <section class="careerfive-section">
    <h2 class="careerfive-heading">Watch Our Video</h2>
    <video class="careerfive-video" autoplay muted playsinline loop>
      <source src="https://videos.pexels.com/video-files/4629766/4629766-hd_1920_1080_25fps.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </section>




<!-- career six section -->

 <section id="sixcareer-gallery">
  <h2 class="sixcareer-title">Our Gallery</h2>
  <h1 class="sixcareer-subtitle">Explore stunning moments</h1>
  <img src="./Images/gallery_image.png" alt="Stunning Gallery" class="sixcareer-image">
</section>





<!-- career seven section  -->


<section class="careerseven-section">
  <div class="careerseven-container">
    <div class="careerseven-banner-content">
      <div class="careerseven-text-content">
        <h1>Stop wasting money<br>on bad SEO.</h1>
        <p>Book a free consultation for the SEO results you need.</p>
        <a href="contact.php" class="careerseven-btn">Book a free consultation</a>
      </div>
      <div class="careerseven-image-content">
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
