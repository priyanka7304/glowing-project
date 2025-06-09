<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sell On Glowing</title>
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.svg">
  <meta name="description" content="Access new markets and grow your business internationally with our powerful platform trusted by 1.4 million+ sellers worldwide">
  
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
  :root {
  --primary: #3b82f6;
  --primary-hover: #2563eb;
  --foreground: #1e293b;
  --muted-foreground: #64748b;
  --background: #ffffff;
  --secondary: #f1f5f9;
  --border: #e2e8f0;
  --success: #10b981;
  --radius: 0.75rem;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
  color: var(--foreground);
  background-color: var(--background);
  line-height: 1.6;
  overflow-x: hidden;
}

.container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 2rem;
}

img {
  max-width: 100%;
  height: auto;
}

a {
  text-decoration: none;
  color: inherit;
  transition: color 0.3s ease;
}

a:hover {
  color: var(--primary);
}

ul {
  list-style: none;
}

.hidden {
  display: none !important;
}

.text-primary {
  color: var(--primary);
}

.text-success {
  color: var(--success);
}

/* Section Headings */
.section-heading {
  text-align: center;
  margin-bottom: 4rem;
}

.section-heading h2 {
  font-size: 2.25rem;
  font-weight: 700;
  margin-bottom: 1rem;
  color: var(--foreground);
}

.section-heading p {
  font-size: 1.125rem;
  color: var(--muted-foreground);
  max-width: 36rem;
  margin: 0 auto;
}

/* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.625rem 1.25rem;
  border-radius: 0.5rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  border: none;
  outline: none;
}

.btn i {
  transition: transform 0.3s ease;
}

.btn:hover i.fa-arrow-right {
  transform: translateX(3px);
}

.btn-primary {
  background-color: var(--primary);
  color: white;
}

.btn-primary:hover {
  background-color: var(--primary-hover);
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.btn-outline {
  background-color: transparent;
  border: 1px solid var(--border);
  color: var(--foreground);
}

.btn-outline:hover {
  background-color: var(--secondary);
}

.btn-lg {
  padding: 0.75rem 2rem;
  font-size: 1rem;
  border-radius: 9999px;
}

/* Badge */
.badge {
  display: inline-block;
  padding: 0.375rem 1rem;
  border-radius: 9999px;
  background-color: rgba(59, 130, 246, 0.1);
  color: var(--primary);
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 1.5rem;
}

/* Cards */
.card {
  padding: 1.5rem;
  border-radius: var(--radius);
  background-color: rgba(255, 255, 255, 0.7);
  backdrop-filter: blur(12px);
  box-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.1);
}

/* Navbar */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  transition: all 0.3s ease;
  padding: 1rem 0;
}

.navbar.scrolled {
  background-color: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(12px);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  padding: 0.75rem 0;
}

.navbar-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
}

.logo {
  font-size: 1.5rem;
  font-weight: 600;
  letter-spacing: -0.025em;
  color: var(--primary);
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.nav-link {
  color: var(--muted-foreground);
  font-weight: 500;
}

.nav-link:hover {
  color: var(--foreground);
}

.nav-buttons {
  display: flex;
  gap: 1rem;
}

.mobile-menu-btn {
  display: none;
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: var(--foreground);
}

/* Hero Section */
.hero {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  padding: 8rem 0;
}

.hero-bg {
  position: absolute;
  inset: 0;
  background-image: linear-gradient(to bottom, rgba(219, 234, 254, 0.8), rgba(255, 255, 255, 0.8));
  z-index: -2;
}

.hero-bg::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: linear-gradient(rgba(128, 128, 128, 0.05) 1px, transparent 1px),
                    linear-gradient(to right, rgba(128, 128, 128, 0.05) 1px, transparent 1px);
  background-size: 14px 24px;
  z-index: -1;
}

.hero-decoration {
  position: absolute;
  z-index: -1;
  border-radius: 9999px;
  filter: blur(50px);
  opacity: 0.7;
  mix-blend-mode: multiply;
}

.hero-blob-1 {
  width: 20rem;
  height: 20rem;
  background-color: rgba(186, 230, 253, 0.7);
  top: 20%;
  right: 10%;
  animation: float 6s ease-in-out infinite;
}

.hero-blob-2 {
  width: 16rem;
  height: 16rem;
  background-color: rgba(199, 210, 254, 0.6);
  bottom: 20%;
  left: 10%;
  animation: float 6s ease-in-out infinite 3s;
}

.hero-content {
  text-align: center;
  max-width: 48rem;
  margin: 0 auto;
  z-index: 1;
}

.hero-title {
  font-size: 3.5rem;
  font-weight: 800;
  line-height: 1.2;
  margin-bottom: 1.5rem;
  letter-spacing: -0.025em;
}

.hero-subtitle {
  font-size: 1.25rem;
  color: var(--muted-foreground);
  margin-bottom: 2rem;
  max-width: 36rem;
  margin-left: auto;
  margin-right: auto;
}

.hero-buttons {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-bottom: 4rem;
}

.hero-brands {
  margin-top: 4rem;
}

.hero-brands p {
  font-size: 0.875rem;
  color: var(--muted-foreground);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-weight: 500;
  margin-bottom: 1.5rem;
}

.brand-logos {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 2rem;
}

.brand-logos img {
  height: 2.5rem;
  opacity: 1;
  filter: grayscale(0);
  transition: opacity 0.3s ease, filter 0.3s ease;
}



/* Features Section */
.features {
  padding: 6rem 0;
  background-color: white;
}

.feature-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
}

.feature-card {
  padding: 1.5rem;
  border-radius: var(--radius);
  background-color: white;
  box-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border: 1px solid var(--border);
}

.feature-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.1);
}

.feature-icon {
  width: 3rem;
  height: 3rem;
  border-radius: 0.75rem;
  background-color: rgba(59, 130, 246, 0.1);
  color: var(--primary);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  margin-bottom: 1.5rem;
}

.feature-card h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 0.75rem;
}

.feature-card p {
  color: var(--muted-foreground);
}

/* Journey Section */
.journey {
  padding: 6rem 0;
  background-color: white;
  position: relative;
  overflow: hidden;
}

.journey-bg {
  position: absolute;
  inset: 0;
  background-image: linear-gradient(to right, rgba(219, 234, 254, 0.3), rgba(199, 210, 254, 0.3));
  z-index: -2;
}

.journey-bg::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: linear-gradient(rgba(128, 128, 128, 0.05) 1px, transparent 1px),
                    linear-gradient(to right, rgba(128, 128, 128, 0.05) 1px, transparent 1px);
  background-size: 14px 24px;
  z-index: -1;
  opacity: 0.2;
}

.journey-steps {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  justify-items: center;
}

.journey-step {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  max-width: 18rem;
}

.step-image {
  margin-bottom: 1.5rem;
  background-color: rgba(219, 234, 254, 0.5);
  border-radius: var(--radius);
  padding: 1.5rem;
  width: 100%;
  aspect-ratio: 1 / 1;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.step-image img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
}

.step-icon {
  width: 3.5rem;
  height: 3.5rem;
  border-radius: 9999px;
  background-color: rgba(59, 130, 246, 0.1);
  color: var(--primary);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  margin-bottom: 1rem;
}

.journey-step h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.journey-step p {
  color: var(--muted-foreground);
  max-width: 16rem;
}

/* CTA Section */
.cta {
  padding: 6rem 0;
  position: relative;
  overflow: hidden;
}

.cta-bg {
  position: absolute;
  inset: 0;
  background-image: linear-gradient(to right, rgba(186, 230, 253, 0.9), rgba(199, 210, 254, 0.9));
  z-index: -2;
}

.cta-bg::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: linear-gradient(rgba(128, 128, 128, 0.05) 1px, transparent 1px),
                    linear-gradient(to right, rgba(128, 128, 128, 0.05) 1px, transparent 1px);
  background-size: 14px 24px;
  z-index: -1;
  opacity: 0.3;
}

.cta-card {
  max-width: 48rem;
  margin: 0 auto;
  padding: 4rem 2rem;
  border-radius: var(--radius);
  background-color: rgba(255, 255, 255, 0.6);
  backdrop-filter: blur(12px);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  text-align: center;
}

.cta-card h2 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 1.5rem;
}

.cta-card p {
  font-size: 1.25rem;
  color: var(--muted-foreground);
  margin-bottom: 2.5rem;
  max-width: 36rem;
  margin-left: auto;
  margin-right: auto;
}

.cta-buttons {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 1.5rem;
  margin-bottom: 2.5rem;
}

.cta-contact {
  padding-top: 1.5rem;
  border-top: 1px solid var(--border);
}

.cta-contact p {
  font-size: 0.875rem;
  margin-bottom: 0;
  color: var(--muted-foreground);
}

.cta-contact span {
  font-weight: 500;
  color: var(--primary);
  cursor: pointer;
}

/* Footer */
.footer {
  background-color: white;
  border-top: 1px solid var(--border);
  padding: 4rem 0 2rem;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  margin-bottom: 3rem;
}

.footer-column:first-child {
  grid-column: span 2;
}

.footer-column h4 {
  font-size: 1rem;
  font-weight: 600;
  margin-bottom: 1.25rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.footer-column p {
  color: var(--muted-foreground);
  margin: 1rem 0 1.5rem;
  max-width: 25rem;
}

.footer-social {
  display: flex;
  gap: 1rem;
}

.footer-social a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 9999px;
  background-color: var(--secondary);
  color: var(--muted-foreground);
  transition: all 0.3s ease;
}

.footer-social a:hover {
  background-color: var(--primary);
  color: white;
  transform: translateY(-3px);
}

.footer-column ul {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.footer-column ul li a {
  color: var(--muted-foreground);
  transition: all 0.2s ease;
}

.footer-column ul li a:hover {
  color: var(--primary);
  padding-left: 0.25rem;
}

.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 2rem;
  border-top: 1px solid var(--border);
  font-size: 0.875rem;
  color: var(--muted-foreground);
}

.footer-links {
  display: flex;
  gap: 1.5rem;
}

.footer-links a {
  color: var(--muted-foreground);
}

.footer-links a:hover {
  color: var(--primary);
}

/* Scroll to top button */
.scroll-top-btn {
  position: fixed;
  bottom: 2rem;
  right: 2rem;
  width: 3rem;
  height: 3rem;
  border-radius: 9999px;
  background-color: var(--primary);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  opacity: 0;
  transform: translateY(10px);
  transition: opacity 0.3s ease, transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
  z-index: 50;
  border: none;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.scroll-top-btn:hover {
  background-color: var(--primary-hover);
  transform: translateY(-4px) !important;
  box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
}

.scroll-top-btn.visible {
  opacity: 1;
  transform: translateY(0);
}

/* Animation Classes */
.fade-up {
  opacity: 0;
  transform: translateY(20px);
}

.visible {
  opacity: 1;
  transform: translateY(0);
  transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.delay-100 {
  transition-delay: 100ms;
}

.delay-200 {
  transition-delay: 200ms;
}

.delay-300 {
  transition-delay: 300ms;
}

.delay-400 {
  transition-delay: 400ms;
}

.delay-500 {
  transition-delay: 500ms;
}

/* Animations */
@keyframes float {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

/* Media queries */
@media (max-width: 1024px) {
  .container {
    padding: 0 1.5rem;
  }
  
  .hero-title {
    font-size: 3rem;
  }
}

@media (max-width: 768px) {
  .nav-links {
    position: fixed;
    top: 4rem;
    left: 0;
    right: 0;
    background-color: white;
    padding: 1.5rem;
    flex-direction: column;
    gap: 1rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-100%);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.3s ease, opacity 0.3s ease;
  }
  
  .nav-links.active {
    transform: translateY(0);
    opacity: 1;
    pointer-events: auto;
  }
  
  .mobile-menu-btn {
    display: block;
  }
  
  .hero-title {
    font-size: 2.5rem;
  }
  
  .hero-buttons, .cta-buttons {
    flex-direction: column;
  }
  
  .section-heading h2 {
    font-size: 1.875rem;
  }
  
  .footer-column:first-child {
    grid-column: span 1;
  }
  
  .footer-bottom {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }
}

@media (max-width: 640px) {
  .hero {
    padding-top: 6rem;
    padding-bottom: 4rem;
  }
  
  .hero-title {
    font-size: 2rem;
  }
  
  .feature-grid, .journey-steps {
    grid-template-columns: 1fr;
  }
  
  .journey-step {
    max-width: 100%;
  }
  
  .cta-card {
    padding: 2rem 1.5rem;
  }
  
  .cta-card h2 {
    font-size: 1.875rem;
  }
}
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav id="navbar" class="navbar">
    <div class="container">
      <div class="navbar-content">
        <h1 class="main__logo--title"><a class="main__logo--link" href="index.php">
            <img class="main__logo--img" src="assets/img/logo.png" alt="logo-img" style="width:45%;margin-left: -22%;">
        </a></h1>
        <div class="nav-links" id="navLinks">
          <a href="#features" class="nav-link">Features</a>
          <a href="#journey" class="nav-link">Journey</a>
          
          
          <div class="nav-buttons">
            <button class="btn btn-outline" id="btn1" onClick="window.location.href='./brand';">Sign In</button>
            <button class="btn btn-primary" id="btn2" onClick="window.location.href='http://127.0.0.1:8000/brand/register';">Create Account</button>
          </div>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
          <i class="fa-solid fa-bars open-icon"></i>
          <i class="fa-solid fa-xmark close-icon hidden"></i>
        </button>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-decoration hero-blob-1"></div>
    <div class="hero-decoration hero-blob-2"></div>

    <div class="container">
      <div class="hero-content">

        <h1 class="hero-title fade-up delay-100" style="font-size: 52px;">
          Sell Nationwide,
          <span class="text-primary">Grow Rapidly</span>
        </h1>

        <p class="hero-subtitle fade-up delay-200">
          Access new markets and grow your business across the nation with our powerful platform trusted by popular brands
        </p>

        <div class="hero-buttons fade-up delay-300">
          <button class="btn btn-primary btn-lg" onClick="window.location.href='http://127.0.0.1:8000/brand/register';">
            Start Selling
            <i class="fa-solid fa-arrow-right"></i>
          </button>
          <button id="downloadPdfButton" class="btn btn-outline btn-lg">Seller Rules</button>
        </div>

        <div class="hero-brands fade-up delay-400">
          <p>OUR TOP BRANDS WHO TRUST US</p>
          <div class="brand-logos">
          <?php
            include 'conn.php';
            $str = "select * from brand_tbl limit 8";
            $data = mysqli_query($conn, $str);
            while ($row = mysqli_fetch_array($data)) {
          ?>
            <img src="<?php echo $laravelBaseUrl . $row['brand_logo']; ?>" alt="Brand logo" width="100px" height="50px">
          <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features">
    <div class="container">
      <div class="section-heading">
        <h2>Everything You Need to Succeed</h2>
        <p>Our comprehensive suite of tools and features helps you manage and grow your business efficiently</p>
      </div>

      <div class="feature-grid">
        <div class="feature-card fade-up delay-100">
          <div class="feature-icon">
            <i class="fa-solid fa-globe"></i>
          </div>
          <h3>Nationwide Reach</h3>
          <p>Access customers across the nation with localized experiences</p>
        </div>

        <div class="feature-card fade-up delay-200">
          <div class="feature-icon">
            <i class="fa-solid fa-chart-bar"></i>
          </div>
          <h3>Growth Tools</h3>
          <p>Advanced analytics and marketing tools to boost sales and conversion</p>
        </div>

        <div class="feature-card fade-up delay-300">
          <div class="feature-icon">
            <i class="fa-solid fa-shield"></i>
          </div>
          <h3>Secure Platform</h3>
          <p>Enhance security with protected transactions</p>
        </div>

        <div class="feature-card fade-up delay-400">
          <div class="feature-icon">
            <i class="fa-solid fa-clock"></i>
          </div>
          <h3>24/7 Support</h3>
          <p>We provide chat system functionality where you can solve your issue</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Seller Journey Section -->
<section id="journey" class="journey">
    <div class="journey-bg"></div>
    <div class="container">
      <div class="section-heading">
        <h2>Your Journey as a Glowing Seller</h2>
        <p>Starting your online business with Glowing is easy.</p>
      </div>

      <div class="journey-steps">
        <div class="journey-step fade-up delay-100">
          <div class="step-image">
            <img src="assets/img/create.jpg" alt="Create">
          </div>
          <div class="step-icon">
            <i class="fa-solid fa-user-plus"></i>
          </div>
          <h3>Create</h3>
          <p>Register in just 10 minutes with valid business details</p>
        </div>

        <div class="journey-step fade-up delay-200">
          <div class="step-image">
            <img src="assets/img/group.jpg" alt="List">
          </div>
          <div class="step-icon">
            <i class="fa-solid fa-file-lines"></i>
          </div>
          <h3>List</h3>
          <p>List your products that you want to sell nationwide</p>
        </div>

        <div class="journey-step fade-up delay-300">
          <div class="step-image">
            <img src="assets/img/orders.jpg" alt="Orders">
          </div>
          <div class="step-icon">
            <i class="fa-solid fa-box"></i>
          </div>
          <h3>Orders</h3>
          <p>Receive orders from millions of customers across the nation</p>
        </div>

        <div class="journey-step fade-up delay-400">
          <div class="step-image">
            <img src="assets/img/shipment.jpg" alt="Shipment">
          </div>
          <div class="step-icon">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <h3>Shipment</h3>
          <p>We ensure stress-free delivery of your products nationwide</p>
        </div>

        <div class="journey-step fade-up delay-500">
          <div class="step-image">
            <img src="assets/img/payment.jpg" alt="Payment">
          </div>
          <div class="step-icon">
            <i class="fa-solid fa-wallet"></i>
          </div>
          <h3>Payment</h3>
          <p>Receive payment on weekly bases</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  
  <!-- Scroll to top button -->
  <button id="scrollTopBtn" class="scroll-top-btn" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
  </button>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
  // Update copyright year
  
     const downloadPdfButton = document.getElementById('downloadPdfButton');

      downloadPdfButton.addEventListener('click', function () {
        fetch('contract.html')
          .then((response) => response.text())
          .then((html) => {
            const container = document.createElement('div');
            container.innerHTML = html;

            html2pdf()
              .from(container)
              .set({
                margin: 10,
                filename: 'Seller_Rules.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
              })
              .save();
          })
          .catch((error) => {
            console.error('Error fetching contract.html:', error);
          });
      });
  
  // Navbar scroll effect
  const navbar = document.getElementById('navbar');
  const scrollTopBtn = document.getElementById('scrollTopBtn');
  
  function handleScroll() {
    // Navbar scroll effect
    if (window.scrollY > 10) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    
    // Scroll to top button visibility
    if (window.scrollY > 300) {
      scrollTopBtn.classList.add('visible');
    } else {
      scrollTopBtn.classList.remove('visible');
    }
    
    // Animate elements when they come into view
    document.querySelectorAll('.fade-up').forEach(element => {
      const elementTop = element.getBoundingClientRect().top;
      const windowHeight = window.innerHeight;
      
      if (elementTop < windowHeight - 100 && !element.classList.contains('visible')) {
        element.classList.add('visible');
      }
    });
  }
  
  // Initialize scroll handler
  window.addEventListener('scroll', handleScroll);
  // Trigger initially to set correct states
  handleScroll();
  
  // Mobile menu toggle
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const navLinks = document.getElementById('navLinks');
  const openIcon = document.querySelector('.open-icon');
  const closeIcon = document.querySelector('.close-icon');
  
  mobileMenuBtn.addEventListener('click', function() {
    navLinks.classList.toggle('active');
    openIcon.classList.toggle('hidden');
    closeIcon.classList.toggle('hidden');
  });
  
  // Close mobile menu when a link is clicked
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function() {
      navLinks.classList.remove('active');
      openIcon.classList.remove('hidden');
      closeIcon.classList.add('hidden');
    });
  });
  
  // Scroll to top button functionality
  scrollTopBtn.addEventListener('click', function() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  
  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      // Skip if it's just "#" (no target)
      if(this.getAttribute('href') === '#') return;
      
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop - 80, // Offset for navbar
          behavior: 'smooth'
        });
      }
    });
  });
  
  // Add hover effects to buttons
  document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('mouseenter', function() {
      if (this.querySelector('.fa-arrow-right')) {
        this.querySelector('.fa-arrow-right').style.transform = 'translateX(3px)';
      }
    });
    
    button.addEventListener('mouseleave', function() {
      if (this.querySelector('.fa-arrow-right')) {
        this.querySelector('.fa-arrow-right').style.transform = 'translateX(0)';
      }
    });
  });
});

  </script>
</body>
</html>
