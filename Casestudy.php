<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Casustudy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style.css">  
   <!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>
</head>
<body>

<!-- <div class="helpdesk-banner">
  Get 15% Off Annual Plans Until December 30! Join Innomax in Transforming Support 🚀
  <a href="#">Learn more →</a>
</div> -->

<!-- <header class="helpdesk-header">
  <div class="helpdesk-logo">innoma<span>x</span></div>
 <div class="button-let">Let's Talk 💬</div>
</header> -->
<?php

include "header.php"
?>




<!-- Out team one section  -->


<div class="casestudyone-section-wrapper">
  <section class="casestudyone-section-content">
    <h1>Casestudy</h1>
    <p>
      Discover our comprehensive<br>
      SEO services to boost your,<br>
      online presence
    </p>
  </section>

  <aside class="casestudyone-section-badge-container">
    <div class="casestudyone-section-badge">
      <span class="casestudyone-section-years">10+</span><br />
      <span class="casestudyone-section-label">Our most popular casestudy</span>
    </div>
  </aside>
</div>




<!-- casustudy two section -->

<div class="casestudytwo-section-button-row">
  <button data-filter="all">View all</button>
  <button data-filter="Branding">Branding</button>
  <button data-filter="Design">Design</button>
  <button data-filter="Development">Development</button>
  <button data-filter="Marketing">Marketing</button>
  <button data-filter="Support">Support</button>
</div>

<div class="casestudytwo-section-grid">
  <div class="casestudytwo-section-card" data-category="Branding" style="background-image: url('./Images/casestudy3.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Cloud infrastructure..</h3>
      <span class="brand">Branding</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Marketing" style="background-image: url('./Images/casestudy2.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Online media management</h3>
      <span class="brand">Marketing</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Design" style="background-image: url('./Images/casestudy4.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Design system & Ul kit</h3>  
      <span class="brand">Design</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Development" style="background-image: url('./Images/casestudy5.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Online media management..</h3>
      <span class="brand">Development</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Support" style="background-image: url('./Images/casestudy6.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>IT security enhancement..</h3>
      <span class="brand">Support</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Design" style="background-image: url('./Images/casestudy7.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Minimalistic bottle logo concept..</h3>
      <span class="brand">Design</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Development" style="background-image: url('./Images/casestudy8.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Advanced Link Building..</h3>
      <span class="brand">Development</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Support" style="background-image: url('./Images/casestudy10.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Keyword Research..</h3>
      <span class="brand">Support</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Marketing" style="background-image: url('./Images/casestudy11.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Creative Logo Design..</h3>
      <span class="brand">Marketing</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Development" style="background-image: url('./Images/casestudy12.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>Delivering remote solution</h3>
      <span class="brand">Development</span>
    </div>
  </div>
  <div class="casestudytwo-section-card" data-category="Support" style="background-image: url('./Images/casestudy13.jpg');">
    <div class="casestudytwo-section-overlay">
      <h3>How greenish achieved eco-friendly</h3>
      <span class="brand">Support</span>
    </div>
  </div>
   <div class="casestudytwo-section-card" data-category="Support" style="background-image: url('./Images/casestudy14.png');">
    <div class="casestudytwo-section-overlay">
      <h3>SEO Tracking analysis</h3>
      <span class="brand">Branding</span>
    </div>
  </div>
</div>



<script>
  const buttons = document.querySelectorAll('.casestudytwo-section-button-row button');
  const cards = document.querySelectorAll('.casestudytwo-section-card');

  buttons.forEach(button => {
    button.addEventListener('click', e => {
      const filter = e.target.getAttribute('data-filter');
      cards.forEach(card => {
        const category = card.getAttribute('data-category');
        if (filter === 'all' || category === filter) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
</script>






<!-- casestudy three section  -->

   

<section class="casestudythree-section">
  <div class="casestudythree-section-container">
    <div class="casestudythree-section-banner-content">
      <div class="casestudythree-section-text-content">
        <h1>Stop wasting money<br>on bad SEO.</h1>
        <p>Book a free consultation for the SEO results you need.</p>
        <a href="contact.php" class="casestudythree-section-btn">Book a free consultation</a>
      </div>
      <div class="casestudythree-section-image-content">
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
