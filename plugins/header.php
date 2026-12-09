<!DOCTYPE html>
<html lang="en">
<head>
<?php require_once __DIR__ . '/google-tag.php'; ?>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Deep Tanzania - Tanzania Safaris, Kilimanjaro & Zanzibar</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icons/6.6.6/css/flag-icons.min.css">

  <style>
    :root {
      --primary: #2B211D;
      --secondary: #C89B3C;
      --accent: #C89B3C;
      --dark: #1B1715;
      --light: #F7F1E8;
      --white: #F7F1E8;
      --text: #444444;
      --heading: 'Mazzard H', 'Futura', 'Trebuchet MS', Arial, sans-serif;
      --body: 'Mazzard H', 'Futura', 'Trebuchet MS', Arial, sans-serif;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: var(--body);
      color: var(--text);
      line-height: 1.6;
      overflow-x: hidden;
      background-color: var(--light);
    }

    a { text-decoration: none; transition: all 0.3s ease; }
    img { max-width: 100%; height: auto; display: block; }

    .Travolo-container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 15px;
    }

    .Travolo-header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      transition: all 0.3s ease;
      background-color: var(--light);
      box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .Travolo-header.scrolled {
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .Travolo-header-top {
      background-color: #f3eeea;
      padding: 0;
      color: var(--text);
    }

    .Travolo-header-top-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 18px;
    }

    .Travolo-specialist-info {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .Travolo-specialist-tag {
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #444444;
      white-space: nowrap;
    }

    .Travolo-review-badges {
      display: flex;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    .Travolo-review-badge {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 500;
    }

    .Travolo-stars {
      display: flex;
      gap: 2px;
    }

    .Travolo-stars i {
      color: #FFC107;
      font-size: 12px;
    }

    .gtranslate_wrapper {
      display: flex;
      align-items: center;
      z-index: 1005;
    }

    .Travolo-header-main {
      padding: 15px 0;
    }

    .Travolo-header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .Travolo-logo {
      display: flex;
      align-items: center;
      flex-shrink: 0;
      line-height: 0;
    }

    .Travolo-logo img {
      width: 220px;
      height: auto;
      max-height: 74px;
      object-fit: contain;
      display: block;
    }

    .Travolo-nav ul {
      display: flex;
      list-style: none;
    }

    .Travolo-nav ul li {
      margin-left: 25px;
    }

    .Travolo-nav ul li a {
      color: #1a1a1a;
      font-weight: 700;
      position: relative;
      font-size: 15px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding: 8px 0;
    }

    .Travolo-nav ul li a:after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      background: var(--primary);
      bottom: 0;
      left: 0;
      transition: width 0.3s ease;
    }

    .Travolo-nav ul li a:hover {
      color: var(--primary);
    }

    .Travolo-nav ul li a:hover:after {
      width: 100%;
    }

    .Travolo-mobile-menu-btn {
      display: none;
      font-size: 24px;
      color: var(--dark);
      cursor: pointer;
      z-index: 1001;
      transition: all 0.3s ease;
      width: 30px;
      height: 30px;
      position: relative;
    }

    .Travolo-hamburger-icon,
    .Travolo-close-icon {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .Travolo-hamburger-icon {
      opacity: 1;
    }

    .Travolo-close-icon {
      opacity: 0;
    }

    .Travolo-mobile-menu-btn.active .Travolo-hamburger-icon {
      opacity: 0;
    }

    .Travolo-mobile-menu-btn.active .Travolo-close-icon {
      opacity: 1;
    }

    .Travolo-mobile-review-badges {
      display: none;
      background-color: #f3eeea;
      padding: 12px 0;
      color: var(--text);
    }

    .Travolo-mobile-review-container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 15px;
      flex-wrap: wrap;
    }

    .Travolo-mobile-review-badge {
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 13px;
      font-weight: 500;
    }

    .Travolo-mobile-stars {
      display: flex;
      gap: 1px;
    }

    .Travolo-mobile-stars i {
      color: #FFC107;
      font-size: 10px;
    }

    .Travolo-mobile-menu-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 998;
    }

    .Travolo-mobile-menu-overlay.active {
      display: block;
    }

    .Travolo-mobile-nav {
      position: fixed;
      top: 0;
      right: -100%;
      width: 300px;
      height: 100vh;
      background: var(--light);
      flex-direction: column;
      transition: all 0.5s ease;
      z-index: 999;
      padding-top: 80px;
      box-shadow: -5px 0 15px rgba(0,0,0,0.1);
      display: flex;
    }

    .Travolo-mobile-nav.active {
      right: 0;
    }

    .Travolo-mobile-nav ul {
      display: flex;
      flex-direction: column;
      width: 100%;
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .Travolo-mobile-nav ul li {
      margin: 0;
      width: 100%;
      text-align: left;
      position: relative;
    }

    .Travolo-mobile-nav ul li:not(:last-child):after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 20px;
      width: calc(100% - 40px);
      height: 1px;
      background: rgba(117, 104, 44, 0.2);
    }

    .Travolo-mobile-nav ul li a {
      display: block;
      color: #1a1a1a;
      font-weight: 700;
      font-size: 16px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding: 20px 30px;
      width: 100%;
      text-align: left;
      transition: all 0.3s ease;
    }

    .Travolo-mobile-nav ul li a:hover {
      color: var(--primary);
      background-color: rgba(117, 104, 44, 0.05);
      padding-left: 35px;
    }

    @media (max-width: 992px) {
      .Travolo-header-top {
        display: none;
      }

      .Travolo-mobile-review-badges {
        display: block;
      }

      .Travolo-nav ul {
        display: none;
      }

      .Travolo-mobile-menu-btn {
        display: block;
      }
    }

    @media (max-width: 768px) {
      .Travolo-logo img {
        width: 170px;
        max-height: 58px;
      }

      .Travolo-mobile-review-container {
        gap: 10px;
      }

      .Travolo-mobile-nav {
        width: 280px;
      }
    }

    @media (max-width: 576px) {
      .Travolo-logo img {
        width: 155px;
        max-height: 52px;
      }

      .Travolo-mobile-nav {
        width: 100%;
      }

      .Travolo-mobile-review-badge {
        font-size: 12px;
      }
    }
  </style>
<?php require_once __DIR__ . '/../style/font-loader.php'; ?>
</head>

<body>

  <header class="Travolo-header">

    <!-- Desktop top bar -->
    <div class="Travolo-header-top">
      <div class="Travolo-container Travolo-header-top-container">

        <div class="Travolo-specialist-info">
          <div class="Travolo-specialist-tag">#TRAVEL DEEP, GO BEYOND</div>
        </div>

        <div class="Travolo-review-badges">

          <div class="Travolo-review-badge">
            <div class="Travolo-stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <span>
              <a href="https://www.tripadvisor.com/Profile/deeptanzaniatours" target="_blank" rel="noopener">
                Tripadvisor
              </a>
            </span>
          </div>

          <div class="Travolo-review-badge">
            <div class="Travolo-stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <span>
              <a href="https://share.google/mC1Bc2n8hcHFs0iCq" target="_blank" rel="noopener">
                Google
              </a>
            </span>
          </div>

          <div class="gtranslate_wrapper"></div>

        </div>
      </div>
    </div>

    <!-- Mobile badges bar -->
    <div class="Travolo-mobile-review-badges">
      <div class="Travolo-container Travolo-mobile-review-container">

        <div class="Travolo-mobile-review-badge">
          <div class="Travolo-mobile-stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <span>
            <a href="https://www.tripadvisor.com/Profile/deeptanzaniatours" target="_blank" rel="noopener">
              Tripadvisor
            </a>
          </span>
        </div>

        <div class="Travolo-mobile-review-badge">
          <div class="Travolo-mobile-stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <span>
            <a href="https://share.google/mC1Bc2n8hcHFs0iCq" target="_blank" rel="noopener">
              Google
            </a>
          </span>
        </div>

      </div>
    </div>

    <!-- Main header -->
    <div class="Travolo-header-main">
      <div class="Travolo-container Travolo-header-container">

        <a href="index.php" class="Travolo-logo" aria-label="Deep Tanzania Home">
          <img src="img/deep-tanzania-logo.png" alt="Deep Tanzania Logo" width="220" height="73">
        </a>

        <nav class="Travolo-nav">
          <ul id="Travolo-nav-menu">
            <li><a href="index.php">HOME</a></li>
            <li><a href="best-tanzania-safari-package.php">SAFARIS</a></li>
            <li><a href="kilimanjaro-trekking.php">KILIMANJARO</a></li>
            <li><a href="zanzibar-holiday.php">ZANZIBAR</a></li>
            <li><a href="day-trips.php">DAYTRIPS</a></li>
            <li><a href="about-us.php">ABOUT US</a></li>
            <li><a href="contact-us.php">CONTACT US</a></li>
          </ul>

          <div class="Travolo-mobile-menu-btn" id="Travolo-mobile-menu-toggle">
            <div class="Travolo-hamburger-icon">
              <i class="fas fa-bars"></i>
            </div>
            <div class="Travolo-close-icon">
              <i class="fas fa-times"></i>
            </div>
          </div>
        </nav>

      </div>
    </div>

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1667955438455288');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1667955438455288&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

  </header>

  <!-- Mobile menu overlay -->
  <div class="Travolo-mobile-menu-overlay" id="Travolo-mobile-menu-overlay"></div>

  <!-- Mobile nav -->
  <div class="Travolo-mobile-nav" id="Travolo-mobile-nav">
    <ul>
      <li><a href="index.php">HOME</a></li>
      <li><a href="best-tanzania-safari-package.php">SAFARIS</a></li>
      <li><a href="kilimanjaro-trekking.php">KILIMANJARO</a></li>
      <li><a href="zanzibar-holiday.php">ZANZIBAR</a></li>
      <li><a href="day-trips.php">DAYTRIPS</a></li>
      <li><a href="about-us.php">ABOUT US</a></li>
      <li><a href="contact-us.php">CONTACT US</a></li>
    </ul>
  </div>

  <script>
    const TravoloMobileMenuToggle = document.getElementById('Travolo-mobile-menu-toggle');
    const TravoloMobileNav = document.getElementById('Travolo-mobile-nav');
    const TravoloMobileMenuOverlay = document.getElementById('Travolo-mobile-menu-overlay');

    if (TravoloMobileMenuToggle && TravoloMobileNav && TravoloMobileMenuOverlay) {
      TravoloMobileMenuToggle.addEventListener('click', function () {
        const isOpen = TravoloMobileNav.classList.contains('active');

        TravoloMobileNav.classList.toggle('active', !isOpen);
        TravoloMobileMenuOverlay.classList.toggle('active', !isOpen);
        TravoloMobileMenuToggle.classList.toggle('active', !isOpen);

        document.body.style.overflow = !isOpen ? 'hidden' : '';
      });

      TravoloMobileMenuOverlay.addEventListener('click', function () {
        TravoloMobileNav.classList.remove('active');
        TravoloMobileMenuOverlay.classList.remove('active');
        TravoloMobileMenuToggle.classList.remove('active');
        document.body.style.overflow = '';
      });

      document.querySelectorAll('.Travolo-mobile-nav a').forEach(link => {
        link.addEventListener('click', function () {
          TravoloMobileNav.classList.remove('active');
          TravoloMobileMenuOverlay.classList.remove('active');
          TravoloMobileMenuToggle.classList.remove('active');
          document.body.style.overflow = '';
        });
      });
    }

    window.addEventListener('scroll', function () {
      const header = document.querySelector('.Travolo-header');
      if (!header) return;

      header.classList.toggle('scrolled', window.scrollY > 50);
    });
  </script>

</body>
</html>