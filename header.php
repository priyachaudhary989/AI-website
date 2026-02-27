<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Responsive Header</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    /* * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
    } */

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      background-color: #FBFBF8;
      padding: 10px 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .logo img {
      height: 85px;
      width: 170px;
    
  
    }

    .menu-toggle {
      display: none;
      font-size: 26px;
      background: none;
      border: none;
      color: #06a3ad;
      cursor: pointer;
    }

    .nav-container {
      display: flex;
      background: #06a3ad;
      border-radius: 25px;
      align-items: center;
      gap: 15px;
      padding: 6px 12px;
      flex-wrap: wrap;
      margin-right: 70px;
    }

    .nav-item {
      position: relative;
    }

    .nav-link {
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 30px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 5px;
      font: 30px;
    }

    .nav-link:hover {
      background: white;
      color: #06a3ad;
    }

    .arrow-icon {
      font-size: 12px;
      font-weight: 900;
      transition: transform 0.3s;
    }

    .nav-item:hover .arrow-icon {
      transform: rotate(180deg);
    }

    .dropdown {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: white;
      min-width: 220px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      border-radius: 8px;
      z-index: 999;
    }

    .dropdown a {
      display: block;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
      font-size: 14px;
    }

    .dropdown a:hover {
      background: #f2f2f2;
    }

    .nav-item:hover .dropdown {
      display: block;
    }

    .button-let {
      background-color: #06a3ad;
      color: white;
      padding: 10px 25px;
      border-radius: 50px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: background 0.3s;
    }

    .button-let:hover {
      background: #028b96;
    }

    @media (max-width: 768px) {
      .menu-toggle {
        display: block;
      
      }
      
    .header {
      padding: 40px 20px;

    }

      .nav-container {
        display: none;
        flex-direction: column;
        width: 100%;
        margin-top: 15px;
        background: #06a3ad;
        border-radius: 0;
      }

      .nav-container.open {
        display: flex;
        margin-top: 40px;
      }

      .nav-link {
        padding: 12px 20px;
      }

      .dropdown {
        position: static;
        display: none;
        box-shadow: none;
        border-radius: 0;
      }

      .nav-item:hover .dropdown {
        display: block;
      }

      .dropdown a {
        padding-left: 30px;
      }

    .logo {
    margin: 0 12px;
    max-height: 40px;
    padding-bottom: 45px;
  } 
    }
  </style>
</head>
<body>

<div class="header">
  <div class="logo">
    <a href="index.php">
      <img src="./Images/AI_SOFTWAREp.png" alt="AI Technology Services Logo">
    </a>
  </div>

  <button class="menu-toggle" onclick="toggleMenu()">☰</button>

  <div class="nav-container" id="navMenu">
    <div class="nav-item">
      <a href="index.php" class="nav-link">Home <i class="fa-solid fa-angle-down arrow-icon"></i></a>
      <div class="dropdown">
        <a href="index.php">IT Services</a>
      </div>
    </div>

    <div class="nav-item">
      <a href="AI_Solution.php" class="nav-link">Company <i class="fa-solid fa-angle-down arrow-icon"></i></a>
      <div class="dropdown">
        <!-- <a href="about_us.php">About Us</a> -->
        <a href="our_pricing.php">Our Pricing</a>
        <a href="our_team.php">Our Team</a>
        <a href="SEO_agency.php">SEO_agency</a>
        <a href="service details.php">Services Details</a>
        <a href="Casestudy.php">Casestudy</a>
        <a href="casestudy detail.php">Casestudy Details</a>
        <a href="career.php">Career</a>
        <a href="career details.php">Career Details</a>
        <a href="terms-conditions.php">Terms & Conditions</a>
        <a href="privacy_policy.php">Privacy Policy</a>
      </div>
    </div>

    <div class="nav-item">
      <a href="services.php" class="nav-link">Services <i class="fa-solid fa-angle-down arrow-icon"></i></a>
      <div class="dropdown">
        <!-- <a href="services.php">Services</a> -->
        <a href="service details.php">Service details</a>
        <a href="AI_Solution.php">AI & Data Solutions</a>
        <a href="cyber security.php">Cyber Security</a>
        <a href="cloud and devops.php">Cloud And Devops</a>
        <a href="help desk saas.php">Help Desk SaaS</a>
        <a href="Art of the Possible.php">Art of the Possible</a>
        <a href="generative_ai.php">Generative AI</a>
        <a href="agentic._ai.php">Agentic AI</a>
        <a href="vision_guard_ai.php">Vision_Guard_AI</a>
      </div>
    </div>

 <div class="nav-item">
      <a href="generative_ai.php" class="nav-link">Generative AI</a>
    </div>
    <div class="nav-item">
      <a href="about_us.php" class="nav-link">About Us</a>
    </div>
    <div class="nav-item">
      <a href="contact.php" class="nav-link">Contact</a>
    </div>
   
  </div>

  <!-- <div class="button-let">Let's Talk 💬</div> -->
</div>

<script>
  function toggleMenu() {
    const nav = document.getElementById('navMenu');
    nav.classList.toggle('open');
  } 
</script>

</body>
</html>
