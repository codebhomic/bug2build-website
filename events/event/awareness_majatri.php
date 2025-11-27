<!DOCTYPE html>
<?php include_once '../../components/settings.php' ?>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bug2Build | Workshop at Govt. School, Vill. Majatri</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/masonry/4.2.2/masonry.pkgd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/imagesloaded/5.0.0/imagesloaded.pkgd.min.js"></script>
    <link rel="stylesheet" href="style/iit_ropar.css " />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://bug2build.in/css/header.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/events-page.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/footer.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/header.css">
  <link rel="apple-touch-icon" sizes="180x180" href="https://bug2build.in/images/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://bug2build.in/images/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://bug2build.in/images/favicon-16x16.png">
<link rel="manifest" href="https://bug2build.in/images/site.webmanifest">
</head>

<body>

    <header class="header">
        <a href="./" class="logo">
          <img src="<?= ASSETS_URL ?>images/logo_dark_transparent.png" height="50" width="50" alt="Website Logo"/>
       </a>
        <nav class="nav">
            <a href="https://bug2build.in/">Home</a>
            <a href="https://bug2build.in/about_us.html">About</a>
            <a href="https://events.bug2build.in">Events</a>
            <a href="https://teams.bug2build.in/">Team</a>
            <a href="https://contributors.bug2build.in/">Contributors</a>
            <a href="https://partnership.bug2build.in/">Partnership</a>
            <a href="https://bug2build.in/index.html#contact">Contact</a>
        </nav>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </header>
      
    <div class="container">
      <header>
        <a href="https://events.bug2build.in/" class="back-btn">
          <i class="fas fa-arrow-left"></i> Back to Events
        </a>

        <div class="logo">
          <i class="fas fa-bug"></i>
        </div>
        <h1>Digital & Cyber Awareness Workshop For Rural Government School</h1>

        <div class="event-info">
          <div class="info-item">
            <i class="far fa-calendar"></i>
            <span>October 18, 2025</span>
          </div>
          <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <span>Govt. School, Vill. Majatri</span>
          </div>
          <div class="info-item">
            <i class="fas fa-users"></i>
            <span>200+ Students</span>
          </div>
        </div>

        <p class="event-description">
          Our team conducted an enlightening workshop and awareness session at
          the Government School in Village Majatri, where we introduced school
          students to the fascinating world of technology. The session covered
          computer fundamentals, web development basics, and exciting IoT
          projects that sparked their curiosity. We also conducted crucial cyber
          safety awareness training, educating students about common cyber
          threats and practical steps to stay safe online. The enthusiastic
          participation and bright-eyed curiosity of these young minds made this
          initiative truly rewarding.
        </p>
      </header>

      <section class="gallery">
        <div class="grid" id="photoGrid">
          <!-- Photos will be dynamically added here -->
        </div>
      </section>

      <footer>
        <div class="social-links">
          <a href="#"><i class="fab fa-github"></i></a>
          <a href="#"><i class="fab fa-linkedin"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
        <p>&copy; 2023 Bug2Build Community. All rights reserved.</p>
        <p>Building together, fixing together, growing together.</p>
      </footer>
    </div>

    <script src="js/awareness_majatri.js">
      
    </script>
  </body>
</html>