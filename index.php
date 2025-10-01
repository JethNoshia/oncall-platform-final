<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OnCall - Connect. Work. Succeed.</title>
  <link rel="icon" href="assets/images/favicon.jpg" type="image/x-icon">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <style>
    html {
      scroll-behavior: smooth;
    }

    .reveal {
      opacity: 0;
      transform: translateY(50px);
      transition: all 0.9s ease;
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    .hero h1,
    .hero p,
    .hero-buttons {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease forwards;
    }

    .hero h1 {
      animation-delay: 0.3s;
    }

    .hero p {
      animation-delay: 0.6s;
    }

    .hero-buttons {
      animation-delay: 0.9s;
    }

    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>

  <header class="main-header">
    <nav class="navbar">
      <div class="nav-container">
        <div class="nav-logo">
          <h2>OnCall</h2>
        </div>
        <div class="nav-menu">
          <a href="#home">Home</a>
          <a href="#how-it-works">How It Works</a>
          <a href="#jobsection">Categories</a>
          <a href="auth/login.php" class="btn-login">Login</a>
          <a href="auth/registerMain.php" class="btn-register">Register</a>
        </div>
        <div class="mobile-menu-toggle">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </nav>
  </header>

  <main>

<section class="hero reveal" id="home">
  <div class="hero-overlay"></div>
  <div class="hero-container">
    <div class="hero-content">
      <h1>Find the Right Skills for Your Project</h1>
      <p>Connect with skilled workers and professionals to bring your project to life. 
         Whether it’s technical expertise, creative solutions, or manual labor — we got you.</p>
      <div class="hero-buttons">
        <a href="auth/registerMain.php" class="btn-secondary">Find Work</a>
      </div>
    </div>
  </div>
</section>


    <section class="why-join">
      <div class="container">
        <h2>Why OnCall?</h2>
        <div class="join-content">
          <div class="join-group">
            <h3>Hybrid Platform</h3>
            <p>Unlike typical job portals, OnCall combines White Collar and Blue Collar opportunities in one sysytem.</p>
          </div>
          <div class="join-group">
            <h3>Build a Career, Not a Gig</h3>
            <p>Designed for a long-term professional growth, not just short task.</p>
          </div>
          <div class="join-group">
            <h3>Local and Community Centered</h3>
            <p>Focused on Sorsogon and nearby areas, not diluted like other Job Portals. </p>
          </div>
          <div class="join-group">
            <h3>Better Hiring = Better Pay</h3>
            <p>No salary cuts. Workers keep 100% of what they earn.</p>
          </div>
        </div>
      </div>
    </section>
      
     <section class="build-sorsoganon">
  <div class="build-sorsoganon-container">
   
    <div class="build-text">
      <h2>Built for Sorsoganons</h2>
      <p>Find jobs and opportunities suited for your skills and ambitions.</p>
      <ul>
        <li>Easy access to job listings</li>
        <li>Direct connection with employers</li>
        <li>Secure and reliable platform</li>
      </ul>
    </div>

 
    <div class="build-image">
      <img src="assets/images/Hero.jpg" alt="Opportunities for Sorsoganons">
    </div>
  </div>
</section>

    
    <section class="how-it-works reveal" id="how-it-works">
      <div class="container">
        <h2>Using Oncall is Simple</h2>
        <div class="steps-container">
          <div class="step">
            <div class="step-icon">1</div>
            <h3>Sign Up</h3>
            <p>Create Account as a Job Seeker or Client</p>
          </div>
          <div class="step">
            <div class="step-icon">2</div>
            <h3>Complete Your Profile</h3>
            <p>For Job Seekers: add job title, skills, location, pay preference. For Clients: verify your account, post
              jobs, or browse directory.</p>
          </div>
          <div class="step">
            <div class="step-icon">3</div>
            <h3>Pay</h3>
            <p>Job Seekers pay via Gcash to unlock portal (annual fee).</p>
          </div>
          <div class="step">
            <div class="step-icon">4</div>
            <h3>Get Connected</h3>
            <p>Job Seekers browse or receive matches. Clients review applicants or contact workers.</p>
          </div>
          <div class="step">
            <div class="step-icon">5</div>
            <h3>Engage & Hire</h3>
            <p>Job Seekers apply, Clients shortlist and hire.</p>
          </div>
        </div>
      </div>
    </section>

 
    <section class="jobs-section " id="jobsection">
      <h2 class="jobs-title">What kind of jobs are available</h2>
      <p class="jobs-subtitle">Explore opportunities tailored to your skills and ambitions</p>
      <div class="jobs-container">
        <div class="job-column">
          <h3>White Collar Jobs</h3>
          <p>Professional and office-based work requiring specialized knowledge.</p>
          <ul>
            <li>Software Development</li>
            <li>Marketing & Sales</li>
            <li>Finance & Accounting</li>
            <li>Management Roles</li>
            <li>Remote Opportunities</li>
          </ul>
        </div>
        <div class="job-column">
          <h3>Blue Collar Jobs</h3>
          <p>Hands-on jobs and skilled trades offering stability and growth.</p>
          <ul>
            <li>Construction & Building</li>
            <li>Electrical & Plumbing</li>
            <li>Manufacturing</li>
            <li>Transportation</li>
            <li>Skilled Trades</li>
          </ul>
        </div>
      </div>
    </section>


  
    <section class="payment-guide reveal" id="payment">
      <div class="container">
        <h2>Payments</h2>
        <div class="payment-boxes">
          <div class="payment-card">
            <h3>Blue Collar - ₱1000/year</h3>
            <ul>
              <li>Affordable annual Acces</li>
              <li>Pay Via Gcash</li>
              <li>1-Year Job Access</li>
            </ul>
          </div>
          <div class="payment-card">
            <h3>White Collar - ₱1500/year </h3>
            <ul>
              <li>Affordable annual Acces</li>
              <li>Better visibility in search results</li>
              <li>More job recommendation</li>
            </ul>
          </div>
        </div>
      </div>
    </section>




 
  <footer class="main-footer reveal">
    <div class="footer-container">
      <div class="footer-content">
        <div class="footer-section">
          <h3>OnCall</h3>
          <p>Connecting skilled workers and clients in Sorsogon City</p>
        </div>
        <div class="footer-section">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#how-it-works">How It Works</a></li>
            <li><a href="#categories">Categories</a></li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Contact</h4>
          <p>Email: info@oncall.ph</p>
          <p>Phone: +63 966 041 9984</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 OnCall Platform. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const reveals = document.querySelectorAll(".reveal");
      function revealOnScroll() {
        const windowHeight = window.innerHeight;
        const revealPoint = 120;
        reveals.forEach((el) => {
          const revealTop = el.getBoundingClientRect().top;
          if (revealTop < windowHeight - revealPoint) {
            el.classList.add("active");
          }
        });
      }
      window.addEventListener("scroll", revealOnScroll);
      revealOnScroll();
    });
  </script>
</body>
</html>
