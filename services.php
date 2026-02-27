<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>services</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style.css">  
   <!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>
</head>
<body>



</header>


<?php
include "header.php"
?>



<!-- Out team one section  -->


<div class="our-teamsection-wrapper">
  <section class="our-teamsection-content">
    <h1>Main Services</h1>
    <p>Discover our case studies highlighting transformative SEO and IT solutions</p>
  </section>

  <aside class="our-teamsection-badge-container">
    <div class="our-teamsection-badge">
      <span class="our-teamsection-years">09+</span><br />
      <span class="our-teamsection-label">Professional top services</span>
    </div>
  </aside>
</div>




<!-- service two section -->

<section class="service-twosection">
  <div class="service-twosection-grid">
    <div class="service-twosection-card">
      <h3>Niche research</h3>
      <p>Niche research identifies a market segment to help tailor growth strategies.</p>
      <img src="./Images/research-1.png" alt="Niche Research" class="service-twosection-icon">
      <span class="service-twosection-arrow">→</span>
    </div>

    <div class="service-twosection-card">
      <h3>Link building</h3>
      <p>Link building hyperlinks from other sites to boost and improve search rankings.</p>
      <img src="./Images/link-img.png" alt="Link Building" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>International SEO</h3>
      <p>International SEO optimizes your site for global audiences and languages.</p>
      <img src="./Images/digital-tra-1.png" alt="International SEO" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>Enterprise SEO</h3>
      <p>Enterprise SEO optimizes large websites to improve visibility and drive traffic.</p>
      <img src="./Images/bus-img.png" alt="Enterprise SEO" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>SEO audit</h3>
      <p>An SEO audit evaluates a website to identify improvements for better rankings.</p>
      <img src="./Images/search-1.png" alt="SEO Audit" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>Penalty Recovery</h3>
      <p>Penalty recovery fixes issues that caused search engine penalties.</p>
      <img src="./Images/warning-1.png" alt="Penalty Recovery" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>Content Strategy</h3>
      <p>Plan and structure SEO-optimized content to improve visibility.</p>
      <img src="./Images/content-post..png" alt="Content Strategy" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>Technical SEO</h3>
      <p>Improve site infrastructure, speed, and crawling for better indexing.</p>
      <img src="./Images/tecnical-img.png" alt="Technical SEO" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>

    <div class="service-twosection-card">
      <h3>Local SEO</h3>
      <p>Optimize your website to rank better in local search results.</p>
      <img src="./Images/localsco-img.png" alt="Local SEO" class="service-twosection-icon">
      <span class="service-twosection-arrow">↗</span>
    </div>
  </div>

  <div class="service-twosection-button-wrapper">
    <a href="index.php" class="service-twosection-button">Book a free Consultation</a>
  </div>
</section>







<!-- services three section -->

<div class="servicethree-section-wrapper">
  <div class="servicethree-slider-content">
    <div class="servicethree-slide active">
      <h2>01. Research niche</h2>
      <p>Identify your target market and understand customer needs to find competitive.</p>
    </div>
    <div class="servicethree-slide">
      <h2>02. Set up your team</h2>
      <p>Assemble a skilled team aligned with your business goals and objectives..</p>
    </div>
    <div class="servicethree-slide">
      <h2>03. Create a game plan</h2>
      <p>Develop a detailed strategy objectives, audiences, and marketing approaches..</p>
    </div>
    <div class="servicethree-slide">
      <h2>04. Review and scale</h2>
      <p>Analyze performance metrics regularly to optimize and grow your strategy effectively..</p>
    </div>

    <div class="servicethree-nav-buttons">
      <button onclick="prevServicethreeSlide()">⟵ Prev</button>
      <button onclick="nextServicethreeSlide()">Next ⟶</button>
    </div>
  </div>

  <div class="servicethree-image-side">
    <img src="./Images/img-six.png" alt="SEO Graphic">
  </div>
</div>


<script>
  let servicethreeCurrentSlide = 0;
  const servicethreeSlides = document.querySelectorAll('.servicethree-slide');

  function showServicethreeSlide(index) {
    servicethreeSlides.forEach((slide, i) => {
      slide.classList.toggle('active', i === index);
    });
  }

  function nextServicethreeSlide() {
    servicethreeCurrentSlide = (servicethreeCurrentSlide + 1) % servicethreeSlides.length;
    showServicethreeSlide(servicethreeCurrentSlide);
  }

  function prevServicethreeSlide() {
    servicethreeCurrentSlide = (servicethreeCurrentSlide - 1 + servicethreeSlides.length) % servicethreeSlides.length;
    showServicethreeSlide(servicethreeCurrentSlide);
  }
</script>





<!-- service four seection  -->

<div class="foutservice-section-container">
  <div class="foutservice-section-header">
    <p>💬 99% positive feedback</p>
    <h2>Feedback That Speaks</h2>
  </div>

  <div class="foutservice-section-slider" id="foutSlider">
    <div class="foutservice-section-card">
      <p>"Since partnering with AI Technology, our website's performance has improved remarkably. Their data-driven approach and top-notch!</p>
      <div class="foutservice-section-profile">
        <img src="./Images/AAEO-IMG.png" alt="Jessica">
        <div class="foutservice-section-profile-info">
          <strong>Jessica Martinez</strong>
          <span>Project Manager at Kuda</span>
        </div>
      </div>
    </div>

    <div class="foutservice-section-card">
      <p>"Thanks to AI Technology, our organic search traffic has skyrocketed! Their comprehensive SEO solutions are and customized."</p>
      <div class="foutservice-section-profile">
        <img src="./Images/AAEO-IMG1.png" alt="Kevin">
        <div class="foutservice-section-profile-info">
          <strong>Kevin Johnson</strong>
          <span>Social Coordinator at GEMINI</span>
        </div>
      </div>
    </div>

    <div class="foutservice-section-card">
      <p>"Working with AI Technology was fantastic! Their strategies <br> improved our rankings and increased leads."</p>
      <div class="foutservice-section-profile">
        <img src="./Images/AAEO-IMG2.png" alt="Chris">
        <div class="foutservice-section-profile-info">
          <strong>Christopher Smith</strong>
          <span>Brand Strat at Near</span>
        </div>
      </div>
    </div>

    <div class="foutservice-section-card">
      <p>"AI Technology exceeded all our expectations! Their expertise in SEO helped us achieve a remarkable 150% "</p>
      <div class="foutservice-section-profile">
        <img src="./Images/AAEO-IMG3.png" alt="Sarah">
        <div class="foutservice-section-profile-info">
          <strong>Sarah Davis</strong>
          <span>Branding at Spinlet</span>
        </div>
      </div>
    </div>

    <div class="foutservice-section-card">
      <p>"Choosing AI Technology was a great decision. Their focus on trends helped us rank for competitive keywords, our success!"</p>
      <div class="foutservice-section-profile">
        <img src="./Images/AAEO-IMG4.png" alt="Robert">
        <div class="foutservice-section-profile-info">
          <strong>Robert Miller</strong>
          <span>Marketing Director at BUSD</span>
        </div>
      </div>
    </div>
  </div>

  <div class="foutservice-section-nav">
    <button onclick="foutSlide('left')">&#8592;</button>
    <button onclick="foutSlide('right')">&#8594;</button>
  </div>
</div>

<script>
  const foutSlider = document.getElementById('foutSlider');
  function foutSlide(direction) {
    const scrollAmount = 420;
    foutSlider.scrollBy({
      left: direction === 'left' ? -scrollAmount : scrollAmount,
      behavior: 'smooth'
    });
  }
</script>



<!-- Services six section  -->

<section class="ourfour-teamsection">
  <div class="ourfour-container">
    <div class="ourfour-banner-content">
      <div class="ourfour-text-content">
        <h1>Stop wasting money<br>on bad SEO.</h1>
        <p>Book a free consultation for the SEO results you need.</p>
        <a href="contact.php" class="ourfour-btn">Book a free consultation</a>
      </div>
      <div class="ourfour-image-content">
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
