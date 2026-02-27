<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer Example</title>

  <!-- Font Awesome 5 CDN -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <style>
footer {
  width: 100%;
  padding: 20px 20px;
  background-color: #fff;
  color: #000;
  overflow-x: hidden;
}

.footer-container {
  /* max-width: 1200px; */
  /* margin: 0 auto; */
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  line-height: 1.6rem;
}

.footer-column {
  flex: 1 1 200px;
  margin: 10px 0;
}

.footer-column h3 {
  margin-bottom: 12px;
  font-size: 18px;
  text-transform: uppercase;
  color: #06a3ad;
}

.footer-column ul {
  list-style: none;
  padding: 0;
}

.footer-column ul li {
  margin-bottom: 8px;
}

.footer-column ul li a {
  text-decoration: none;
  color: #000;
  transition: color 0.3s;
}

.footer-column ul li a:hover {
  color: #f39c12;
}

.newsletter {
  margin-top: 15px;
}

.newsletter input[type="email"] {
  padding: 8px;
  border: 1px solid #ccc;
  width: 250px;
  max-width: 100%;
  margin-right: 8px;
  border-radius: 5px;
}

.newsletter button {
  padding: 8px 12px;
  border: none;
  background-color: #06a3ad;
  color: #000;
  cursor: pointer;
  border-radius: 5px;
}

.footer-social {
  margin-top: 20px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.footer-social span {
  margin-right: 8px;
  font-weight: bold;
  font-size: 15px;
  color: #06a3ad;
}

.footer-social a {
  color: #000;
  font-size: 18px;
  transition: color 0.3s;
}

.footer-social a:hover {
  color: #f39c12;
}

.footer-bottom {
  text-align: center;
  margin-top: 20px;
  font-size: 14px;
  color: #06a3ad;
}

/* ============================= Responsive Styles ============================= */

@media (max-width: 1014px) {
  .footer-column {
    flex: 1 1 30%;
  }
}


@media (max-width: 800px) {
  .footer-column {
    flex: 1 1 45%;
    margin: 10px 0;
  }
}


@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    /* align-items: center; */
    text-align: justify;
  }
  .footer-column {
    flex: 1 1 100%;
    max-width: 100%;
  }
  .newsletter {
    justify-content: center;
  }
  .footer-social {
    justify-content: center;
  }
}


@media (max-width: 360px) {
  .footer-column h3 {
    font-size: 16px;
  }
  .newsletter input[type="email"] {
    width: 100%;
    margin-right: 0;
    margin-bottom: 10px;
  }
  .newsletter button {
    width: 100%;
  }
  .footer-social {
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
  }
}
</style>
 
</head>

<body>

<!-- FOOTER STARTS -->
<footer>
  <div class="footer-container">

    <!-- ✅ About Company (LEFT side) -->
    <div class="footer-column">
      <h3>About Company</h3>
      <p>
        AI Technology Services delivers<br> smart software solutions,specializing in AI, cloud, DevOps, and
        digital transformation to help businesses innovate and grow.
      </p>
    </div>

    <!-- Main Links -->
    <div class="footer-column">
      <h3>Main Links</h3>
      <ul>  
         <!-- <li><a href="services.php">Services</a></li> -->
        <li><a href="AI_Solution.php">AI & Data Solutions</a></li>
          <li><a href="Art of the Possible.php">Art of the Possible</a></li>
            <li><a href="generative_ai.php">Generative AI</a></li>
              <li><a href="agentic._ai.php">Agentic AI</a></li>
               <li><a href="vision_guard_ai.php">Vision guard AI</a></li>
      </ul>
    </div>

    <!-- Company Links -->
    <div class="footer-column">
      <h3>Company</h3>
      <ul>
        <li><a href="about_us.php">About Us</a></li>
        <li><a href="our_pricing.php">Our Pricing</a></li>
        <li><a href="our_team.php">Our Team</a></li>
        <li><a href="career.php">Career</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="career details.php">Career Details</a></li>
      </ul>
    </div>

    <!-- Our Industries Links -->
    <div class="footer-column">
      <h3>Our Industries</h3>
      <ul>
        <li><a href="terms-conditions.php">Terms & Conditions</a></li>
        <li><a href="privacy_policy.php">Privacy Policy</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div class="footer-column">
      <h3>Contact Info</h3>
      <p><strong>📞</strong> +1 (123) 452 8597</p>
      <p><strong>📧</strong> aitechnology@services.com</p>
      <h4>Noida Office</h4>
      <p>SUITE NO. 105 H-73 SECTOR 63 Noida, Gautam Buddh Nagar Uttar Pradesh 201301</p>
      <div class="footer-social">
        <span>Follow Us :</span>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    &copy; 2025 AI Technology Services. All rights reserved.
  </div>
</footer>




<!-- FOOTER ENDS -->



</body>
</html>
