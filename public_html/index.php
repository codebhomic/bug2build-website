<!DOCTYPE html>
<html lang="en">
<?php include_once "../components/settings.php" ?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>
    Bug2Build - Open Source, Not for Profit, Student-led Community
  </title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.assets/css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/sidebar.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/header.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/about.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/teams-section.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/upcoming-events.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/collabs.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/footer.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/join.css" />
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/hero.css">
</head>

<body>
  <?php include_once '../components/header.php'; ?>

  <div class="container">
    <!-- Animated Background -->
    <div class="bg-animation">
      <div class="orb orb1"></div>
      <div class="orb orb2"></div>
      <div class="orb orb3"></div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
      <div class="hero-content">
        <div class="badge">🚀 Open-Source • Student-Led • Impact-Driven</div>

        <h1>
          Where <span class="highlight glow-text">Bugs Become</span>
          <br />
          <span class="highlight">Innovation</span>
        </h1>

        <p>
          Join a thriving community of students, developers, and professionals
          building impactful open-source projects that drive technological
          growth and foster innovation.
        </p>

        <!-- <div class="hero-buttons">
            <button class="btn-primary">Get Started</button>
          </div> -->
        <a href="#about-wrapper" class="started-btn">
          Get Started <i class="fas fa-arrow-right"> </i>
          <span class="btn-shine"></span>
        </a>
      </div>
    </div>

    <!-- Floating Cards -->
    <div class="floating-card card1">
      <strong>750+</strong> Active Members
    </div>
    <div class="floating-card card2">
      <strong>50+</strong> Open-Source Projects
    </div>

    <!-- Parallax Stars -->
    <svg class="parallax-star star1" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <polygon points="50,10 61,39 90,39 67,57 78,86 50,68 22,86 33,57 10,39 39,39" fill="#00ff88" />
    </svg>
    <svg class="parallax-star star2" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <polygon points="50,10 61,39 90,39 67,57 78,86 50,68 22,86 33,57 10,39 39,39" fill="#0088ff" />
    </svg>
    <svg class="parallax-star star3" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <polygon points="50,10 61,39 90,39 67,57 78,86 50,68 22,86 33,57 10,39 39,39" fill="#ff0088" />
    </svg>
    <svg class="parallax-star star4" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <polygon points="50,10 61,39 90,39 67,57 78,86 50,68 22,86 33,57 10,39 39,39" fill="#00ff88" />
    </svg>
  </div>

  <!-- About Us Start -->
  <section class="about-wrapper" id="about-wrapper">
    <div class="main-content">
      <div class="page-header" data-aos="fade-down" data-aos-delay="100">
        <h2 class="main-title">
          About Bug2Build
          <div class="title-underline"></div>
        </h2>
        <p class="intro-text" data-aos="fade-up" data-aos-delay="200">
          Bug2Build is an open-source, not-for-profit, student-led community
          that brings together students, developers, and professionals to
          learn, share knowledge, and collaborate on impactful projects. We
          aim to foster research and innovation that contribute to the
          technological growth and self-reliance of the nation.
        </p>
      </div>
      <!-- Features -->
      <div class="features-grid">
        <div class="feature-card" data-aos="zoom-in" data-aos-delay="100">
          <div class="card-overlay"></div>
          <i class="fas fa-bolt card-icon" data-aos="zoom-in" data-aos-delay="250"></i>
          <h3 class="card-title">Learn & Grow</h3>
          <p class="card-description">
            Bug2Build provides real world, technical and research experience
            through our workshops, bootcamps, and mentorship programs. We
            helps students learning by collaborating, and experimenting with
            ideas that matter.
          </p>
        </div>
        <div class="feature-card" data-aos="zoom-in" data-aos-delay="200">
          <div class="card-overlay"></div>
          <i class="fa-solid fa-lightbulb card-icon" data-aos="zoom-in" data-aos-delay="250"></i>
          <h3 class="card-title">Build & Innovate</h3>
          <p class="card-description">
            Turn your ideas into impactful projects. Whether it's open-source
            development, hackathons, or community-driven initiatives, We
            provides the ecosystem to create, test, and launch innovations
            that solve real-world problems.
          </p>
        </div>
        <div class="feature-card" data-aos="zoom-in" data-aos-delay="300">
          <div class="card-overlay"></div>
          <i class="fas fa-users card-icon" data-aos="zoom-in" data-aos-delay="250"></i>
          <h3 class="card-title">Connect & Lead</h3>
          <p class="card-description">
            Join a vibrant network of students, developers, and professionals
            united by curiosity and purpose. Through teamwork, leadership
            opportunities, and national-level collaborations, We empowers you
            to grow into a future-ready leader.
          </p>
        </div>
      </div>
      <div class="numbers-section">
        <div class="stat-box" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
          <span class="big-number" data-target="850">0+</span>
          <span class="number-label">Active Members</span>
        </div>
        <div class="stat-box" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
          <span class="big-number" data-target="5">0+</span>
          <span class="number-label">Events Hosted</span>
        </div>
        <div class="stat-box" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
          <span class="big-number" data-target="15">0+</span>
          <span class="number-label">Collaborations!</span>
        </div>
        <div class="stat-box" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
          <span class="big-number" data-target="50">0+</span>
          <span class="number-label">College/Universities</span>
        </div>
      </div>

      <div class="bottom-join" data-aos="fade-up" data-aos-delay="500">
        <a href="https://linktree.bug2build.in/" target="_blank" class="join-btn">
          <div class="btn-shine"></div>
          Join Our Community
        </a>
      </div>
    </div>
    </div>
  </section>
  <!-- About Us end -->
  <section class="team">
    <h2 class="main-title">Meet Executive Council Members</h2>
    <p class="intro-text">
      The Executive Council Members that runs Bug2Build
    </p>
    <br />
    <br />
    <div class="team-container">
      <div class="team-member">
        <div class="card-overlay"></div>
        <div class="img-box">
          <img src="<?= ASSETS_URL ?>images/teams/board/KASTAB.jpg" alt="photo" />
        </div>
        <div class="member-info">
          <h3>Kastab Garai</h3>
          <p class="role">Founder, Board Member and Community Head</p>
          <div class="socials">
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <div class="team-member">
        <div class="card-overlay"></div>
        <div class="img-box">
          <img src="<?= ASSETS_URL ?>images/teams/board/bhoumicgarg.jpg" alt="photo" />
        </div>
        <div class="member-info">
          <h3>Bhoumic Garg</h3>
          <p class="role">Co-Founder, Board Member, Research & Tech Head</p>
          <div class="socials">
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <div class="team-member">
        <div class="card-overlay"></div>
        <div class="img-box">
          <img src="<?= ASSETS_URL ?>images/teams/board/Saransh.jpg" alt="photo" />
        </div>
        <div class="member-info">
          <h3>Saransh Gupta</h3>
          <p class="role">
            Board Member, Marketing, Graphic Design & Social Media Head
          </p>
          <div class="socials">
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <div class="team-member">
        <div class="card-overlay"></div>
        <div class="img-box">
          <img src="<?= ASSETS_URL ?>images/teams/board/sakshi.jpg" alt="photo" />
        </div>
        <div class="member-info">
          <h3>Sakshi</h3>
          <p class="role">Sponsorship Head</p>
          <div class="socials">
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <div class="team-member">
        <div class="card-overlay"></div>
        <div class="img-box">
          <img src="<?= ASSETS_URL ?>images/teams/hr/Prince 2420806 Btech AI&DS.jpeg" alt="photo" />
        </div>
        <div class="member-info">
          <h3>Prince Sagwal</h3>
          <p class="role">Human Resource Head</p>
          <div class="socials">
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!-- collaborations Start -->
  <section class="collaboration-section">

    <!-- Content -->
    <div class="content-container">
      <h2 class="main-title">Our Collaborations</h2>
      <p class="intro-text" style="margin-bottom: 2em">
        Building the future together
      </p>
      <div class="solar-system">
        <div class="sun">
          <img src="https://dummyimage.com/300/667eea/ffffff?text=Bug2Build" alt="Bug2Build" />
        </div>

        <div class="orbit-system">
          <!-- Orbit 1 - 2 planets -->
          <div class="orbit orbit-1">
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/cgc.jpg" alt="University 1" />
              </div>
            </div>
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/banasthali_vidyapith.jpg" alt="University 2" />
              </div>
            </div>
          </div>

          <!-- Orbit 2 - 3 planets -->
          <div class="orbit orbit-2">
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/chitkara.png" alt="University 3" />
              </div>
            </div>
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/CU logo.jpg" alt="University 4" />
              </div>
            </div>
          </div>

          <!-- Orbit 3 - 2 planets -->
          <div class="orbit orbit-3">
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/IIT_Ropar.png" alt="University 6" />
              </div>
            </div>
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/Nit_jal.png" alt="University 7" />
              </div>
            </div>
          </div>

          <!-- Orbit 4 - 3 planets -->
          <div class="orbit orbit-4">
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/Nit_patna.png" alt="University 8" />
              </div>
            </div>
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/pu-logo.png" alt="University 9" />
              </div>
            </div>
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/thapar.jpeg" alt="University 10" />
              </div>
            </div>
          </div>

          <!-- Orbit 5 - 2 planets -->
          <div class="orbit orbit-5">
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/banasthali_vidyapith.jpg" alt="University 1" />
              </div>
            </div>
            <div class="planet">
              <div class="planet-inner">
                <img src="<?= ASSETS_URL ?>images/colleges/IIT_roorkee.png" alt="University 5" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- collaborations End -->

  <!-- Events and Happenings start -->
  <section class="events-section style1-cards">
    <h2 class="main-title">Events and Happenings</h2>
    <br /><br />
    <div class="events-list">
      <div class="event-card highlight-event">
        <div class="event-date">September 13, 2025</div>
        <div class="event-info">
          <h3>Online SIH Masterclass: Journey from Idea to Victory</h3>
          <p>
            An Online SIH Masterclass: Journey from Idea to Victory, led by an
            ex-SIH winner. The session will guide students through
            problem-solving, mentorship, and doubt-clearing, preparing them to
            participate effectively in internal hackathons and turn their
            ideas into impactful projects.
          </p>
        </div>
        <div class="event-overlay">
          <a href="#" class="read-more-btn">
            Read More <i class="fas fa-arrow-right"> </i>
            <span class="btn-shine"></span>
          </a>
        </div>
      </div>

      <div class="event-card highlight-event">
        <div class="event-date">Oct 18, 2025</div>
        <div class="event-info">
          <h3>
            Digital & Cyber Awareness Workshop For Rural Government School
          </h3>
          <p>
            A Digital & Cyber Awareness Workshop for 250+ students of a rural
            government school, promoting digital literacy and safe internet
            use. The session aligns with Digital India and various state
            government initiatives to empower youth with essential cyber
            safety and technology awareness.
          </p>
        </div>
        <div class="event-overlay">
          <a href="events/awareness.html" class="read-more-btn">
            Read More <i class="fas fa-arrow-right"> </i>
            <span class="btn-shine"></span>
          </a>
        </div>
      </div>

      <div class="event-card highlight-event">
        <div class="event-date">November 8, 2025</div>
        <div class="event-info">
          <h3>IIT Ropar Workshop & Exploring AI, ML & Data Science</h3>
          <p>
            Facilitating a group of enthusiastic students to attend One-Day
            Offline Workshop at IIT Ropar on AI & Machine Learning, Data
            Science with Power BI, and AI with ChatGPT on 9th November.
            Through this initiative, we aim to provide hands-on exposure to
            emerging technologies and support students in connecting with
            national-level learning opportunities.
          </p>
        </div>
        <div class="event-overlay">
          <a href="events/iit_ropar.html" class="read-more-btn">
            Read More <i class="fas fa-arrow-right"> </i>
            <span class="btn-shine"></span>
          </a>
        </div>
      </div>
    </div>
    <div class="bottom-join" data-aos="fade-up" data-aos-delay="500">
      <a href="./events.html" target="_blank" class="join-btn">
        <div class="btn-shine" class="event-btn"></div>
        More Events
      </a>
    </div>
  </section>
  <!-- Events and Happenings end -->

  <!-- Sponsors Start -->
  <section class="sponsors-section" style="position: relative;">
    <div>
      <div class="bgsponsor">
      </div>

      <h2 class="sponsors-title" style="z-index: 1; position: relative;" data-aos="fade-up">Brands That Trusts Us</h2>
      <!-- Tubes -->
      <div class="centertubes"></div>
      <div class="tubes-wrapper">
        <div class="radial-grd"></div>
        <div class="left-tube"></div>
        <div class="right-tube"></div>
      </div>
    </div>
    <!-- Glow Effect -->
    <div class="sponsor-carousel" style="z-index: 1; position: relative;" data-aos="fade-up" data-aos-delay="200">
      <div class="sponsor-track">
        <!-- Original logos -->
        <div class="sponsor-logo">
          <img loading="lazy"
            src="https://cdn.brandfetch.io/idfd7rN6Yx/w/400/h/400/theme/dark/icon.jpeg?c=1bxid64Mup7aczewSAYMX&t=1757374256969"
            style="border-radius: 10rem;" height="80" width="80" alt="Give My Certificate" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="https://hunter.cambo.in/assests/logo-mid.webp" style="border-radius: 10rem;"
            height="80" width="80" alt="Hunter Cambo" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy"
            src="https://frontends.udemycdn.com/frontends-homepage/staticx/udemy/images/v7/logo-udemy.svg"
            style="border-radius: 10rem; background-color: white;" height="80" width="80" alt="Udemy" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/codecrafters2.png" style="border-radius: 10rem;" height="80"
            width="80" alt="CodeCrafters2" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/genesis.png"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="CodeCrafters2" />
        </div>
        <!-- Duplicated logos for seamless loop -->
        <div class="sponsor-logo">
          <img loading="lazy"
            src="https://cdn.brandfetch.io/idfd7rN6Yx/w/400/h/400/theme/dark/icon.jpeg?c=1bxid64Mup7aczewSAYMX&t=1757374256969"
            style="border-radius: 10rem;" height="80" width="80" alt="Give My Certificate" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="https://hunter.cambo.in/<?= ASSETS_URL ?>logo-mid.webp" style="border-radius: 10rem;"
            height="80" width="80" alt="Hunter Cambo" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy"
            src="https://frontends.udemycdn.com/frontends-homepage/staticx/udemy<?= ASSETS_URL ?>images/v7/logo-udemy.svg"
            style="border-radius: 10rem; background-color: white;" height="80" width="80" alt="Udemy" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/codecrafters2.png" style="border-radius: 10rem;" height="80"
            width="80" alt="CodeCrafters2" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/genesis.png"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="CodeCrafters2" />
        </div>
      </div>
      <div class="sponsor-trackltr">
        <!-- Original logos -->

        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/genesis.png"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="CodeCrafters2" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/acmcgc.jpg"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="acm" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/cur8.jpg"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="cur8" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/interview_buddy.png"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="interview buddy" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/slido_logo.webp"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="slido_logo" />
        </div>
        <!-- Duplicated logos for seamless loop -->

        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/genesis.png"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="CodeCrafters2" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/acmcgc.jpg"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="acm" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/cur8.jpg"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="cur8" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/interview_buddy.png"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="interview buddy" />
        </div>
        <div class="sponsor-logo">
          <img loading="lazy" src="<?= ASSETS_URL ?>images/sponsors/slido_logo.webp"
            style="background-color:white; border-radius: 10rem;" height="80" width="80" alt="slido_logo" />
        </div>
      </div>
    </div>
  </section>
  <!-- Sponsors end -->

  <?php include_once '../components/footer.php'; ?>