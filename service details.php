
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Service Details</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
    </head>
    <body>

    <?php
include "header.php"
?>

    <!-- service detail  first-section -->

<section class="service-one-detail-section">
  <div class="service-one-detail-container">
    <div class="service-one-detail-left">
      <a href="contact.php" class="service-one-detail-link">
        <img src="https://cdn-icons-png.flaticon.com/512/726/726623.png" alt="Headset Icon" class="service-one-detail-icon">
        Service details
      </a>
      <h1 class="service-one-detail-heading">
        Discover our comprehensive
        SEO services to boost your
        online presence
      </h1>
    </div>

    <div class="service-one-detail-right">
      <img src="./Images/service detail-img.png" alt="Support Agent" class="service-one-detail-img">
    </div>
  </div>
</section>



<!--service detail  Second-section -->


<section class="servicetwo-detail-section">
  <div class="servicetwo-detail-overlay">
    <a href="https://youtu.be/7e90gBu4pas" class="popup-video servicetwo-detail-button">
      <span class="servicetwo-detail-icon"></span>
    </a>
  </div>
</section>


<script>
  $(document).ready(function () {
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
            id: function (url) {
              var match = url.match(/[?&]v=([^?&]+)/);
              return match && match[1] ? match[1] : null;
            },
            src: 'https://www.youtube.com/embed/%id%?autoplay=1'
          }
        },
        srcAction: 'iframe_src',
      },
      callbacks: {
        open: function () {
          $('html').css('overflow', 'hidden');
        },
        close: function () {
          $('html').css('overflow', 'auto');
        }
      }
    });
  });
</script>



<!-- service detail three section -->

<div class="servicedetail-three">
<div class="serdetail-para1">
    <h1>Boost your authority with link building</h1>
    <p>In today’s competitive digital landscape, link building is essential for enhancing your website’s authority and visibility. By acquiring high-quality backlinks from reputable sources, you not only improve your search engine rankings but also establish credibility within your industry. This strategic approach involves identifying relevant opportunities, fostering relationships with influential websites, and creating valuable content that encourages organic links. As your backlink profile grows, so does your domain authority, leading to increased organic
     traffic and greater trust from both users and search engines
     <br><br>

      Finally, consistently monitor your progress through analytics, adjusting your tactics as needed to maximize results. By focusing on quality over quantity, you can cultivate a robust network of backlinks that significantly boosts your site’s authority and enhances its overall performance in search engine results.Implement a targeted outreach campaign to connect with
       relevant websites and industry influencers, emphasizing the value your content brings.
</p>

</div>

<div class="serdetail.para2">
    <h1>Service process</h1>
    <p> Our service process begins with a thorough consultation and website audit, followed by competitor analysis to inform a tailored marketing campaign. We maintain regular communication and provide
         comprehensive reporting to ensure optimal results and continuous improvement.</p>
</div>
</div>


<!-- service detail four section  -->

 <div class="servicedetail-foursection-row">
    <div class="servicedetail-foursection-column">
      <img src="./Images/service detail-img1.jpg" alt="Audit Icon">
      <h3>Initial website audit</h3>
      <p>Assess your website's SEO performance and backlink profile.</p>
    </div>
    <div class="servicedetail-foursection-column">
      <img src="./Images/sd-img.png" alt="Audit Icon">
      <h3>Competitor analysis</h3>
      <p>Analyze link strategies to find valuable opportunities..</p>
    </div>
    <div class="servicedetail-foursection-column">
      <img src="./Images/sd-img1.png" alt="Audit Icon">
      <h3>Targeted campaign</h3>
      <p>Connect with relevant sites to secure quality backlinks.</p>
    </div>

     <div class="servicedetail-foursection-column">
      <img src="./Images/sd-img2.png" alt="Audit Icon">
      <h3>Reporting</h3>
      <p>Track performance and provide regular progress updates.</p>
    </div>


  </div>




  <!-- service detail five section -->


   <div class="servicefive-detail-wrapper">
    <div class="servicefive-detail-container">
      <h1 class="servicefive-detail-heading">Boost Your Authority with Link Building</h1>

      <div class="servicefive-detail-point">
        <h3 class="servicefive-detail-title">1. Enhance Credibility and Trust</h3>
        <p class="servicefive-detail-description">Earn high-quality backlinks from reputable sources to reinforce your brand’s authority and reliability in the digital transformation and risk management space.</p>
      </div>

      <div class="servicefive-detail-point">
        <h3 class="servicefive-detail-title">2. Improve Search Engine Rankings</h3>
        <p class="servicefive-detail-description">Increase your visibility in search results by leveraging authoritative links that signal value and relevance to search engines.</p>
      </div>

      <div class="servicefive-detail-point">
        <h3 class="servicefive-detail-title">3. Foster Strategic Partnerships</h3>
        <p class="servicefive-detail-description">Build meaningful relationships with industry leaders and influencers, opening doors to collaboration and expanded reach.</p>
      </div>

      <div class="servicefive-detail-point">
        <h3 class="servicefive-detail-title">4. Showcase Thought Leadership</h3>
        <p class="servicefive-detail-description">Position your brand as an expert by earning backlinks from respected publications that highlight your insights and innovations.</p>
      </div>

      <div class="servicefive-detail-point">
        <h3 class="servicefive-detail-title">5. Drive Targeted Traffic</h3>
        <p class="servicefive-detail-description">Attract a more qualified audience by placing your content in front of those actively seeking digital transformation and risk management solutions.</p>
      </div>

      <div class="servicefive-detail-point">
        <h3 class="servicefive-detail-title">6. Support Long-Term Growth</h3>
        <p class="servicefive-detail-description">Establish a sustainable digital presence through consistent link building that compounds in value over time, aligning with long-term business objectives.</p>
      </div>

    </div>
  </div>


  <!-- service detail six section  -->



  <section class="servicedetail-six-section">
  <h2>Take a look at how we're different</h2>
  <div class="servicedetail-six-table">
    <div class="servicedetail-six-header">
      <div class="servicedetail-six-feature">Features</div>
      <div class="servicedetail-six-brand">innomaX</div>
      <div class="servicedetail-six-other">Other SEO agencies</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Take on projects only if confident in delivery.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">❌</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Tailor-made, revenue-boosting strategy.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">❌</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">100% focus on your project.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">❌</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Transparent about meeting goals and deadlines.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">✅</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Cares about long-term SEO success.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">❌</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Knows that ROI is the most important metric.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">❌</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Feels like an extension of your marketing team.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">✅</div>
    </div>

    <div class="servicedetail-six-row">
      <div class="servicedetail-six-feature">Crafts a results-driven strategy.</div>
      <div class="servicedetail-six-brand">✅</div>
      <div class="servicedetail-six-other">✅</div>
    </div>

  </div>
</section>

















<section class="serviceseven-detail-banner">
  <div class="serviceseven-detail-container">
    <div class="serviceseven-detail-content">
      <div class="serviceseven-detail-text">
        <h1>Stop wasting money<br>on bad SEO.</h1>
        <p>Book a free consultation for the SEO results you need.</p>
        <a href="contact.php" class="serviceseven-detail-btn">Book a free consultation</a>
      </div>
      <div class="serviceseven-detail-image">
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
