<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Mahin Portfolio Website</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    :root {
      --dark-red: #8B0000;
      --burgundy: #702F3B;
      --premium-black: #0A0A0A;
      --card-surface: #121011;
      --card-elevated: #171315;
      --text-light: #F5F5F5;
      --text-muted: #A8A2A5;
      --border-subtle: rgba(112, 47, 59, 0.38);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      overflow-x: hidden;
    }

    body {
      background-color: var(--premium-black);
      color: var(--text-light);
      font-family: 'Inter', sans-serif;
      overflow-x: hidden;
      line-height: 1.65;
      animation: pageFadeIn 0.65s ease-out;
    }

    h1, h2, h3, h4, .brand-font {
      font-family: 'Playfair Display', serif;
    }

    /* Navigation Bar */
    .premium-nav {
      background-color: rgba(10, 10, 10, 0.94);
      border-bottom: 1px solid var(--border-subtle);
      backdrop-filter: blur(12px);
      position: sticky;
      top: 0;
      z-index: 1030;
    }

    .premium-nav .nav-link {
      color: var(--text-light) !important;
      border: 1px solid transparent;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      font-size: 0.92rem;
      letter-spacing: 0.3px;
    }

    .premium-nav .nav-link i {
      color: var(--dark-red);
      transition: color 0.3s ease, transform 0.3s ease;
    }

    .premium-nav .nav-link:hover {
      background-color: rgba(112, 47, 59, 0.25);
      border-color: var(--burgundy);
      transform: translateY(-2px);
      color: #FFFFFF !important;
    }

    .premium-nav .nav-link:hover i {
      color: #FFFFFF;
      transform: scale(1.12);
    }

    .premium-nav .nav-link.active {
      background-color: var(--dark-red);
      border-color: var(--burgundy);
      color: #FFFFFF !important;
      box-shadow: 0 4px 16px rgba(139, 0, 0, 0.45);
    }

    .premium-nav .nav-link.active i {
      color: #FFFFFF;
    }

    /* Hero Section */
    .hero-split {
      background-color: var(--premium-black);
      border-bottom: 1px solid var(--border-subtle);
      position: relative;
    }

    .hero-name-rotate {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #FFFFFF;
      text-shadow: 0 4px 24px rgba(139, 0, 0, 0.45);
    }

    .hero-point {
      display: flex;
      align-items: flex-start;
      gap: 0.85rem;
      color: var(--text-light);
      font-size: 0.98rem;
      font-weight: 400;
      line-height: 1.65;
      padding: 0.65rem 0.9rem;
      border-radius: 10px;
      background-color: rgba(18, 16, 17, 0.85);
      border: 1px solid rgba(112, 47, 59, 0.28);
      transition: all 0.3s ease;
    }

    .hero-point:hover {
      border-color: var(--dark-red);
      transform: translateX(4px);
    }

    .hero-point i {
      color: var(--dark-red);
      font-size: 1.05rem;
      margin-top: 0.25rem;
      flex-shrink: 0;
    }

    .btn-dark-red {
      background-color: var(--dark-red);
      color: #FFFFFF;
      border: 1px solid var(--burgundy);
      padding: 0.85rem 2.25rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.95rem;
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      box-shadow: 0 8px 24px rgba(139, 0, 0, 0.42);
    }

    .btn-dark-red:hover {
      background-color: var(--burgundy);
      border-color: var(--dark-red);
      color: #FFFFFF;
      transform: translateY(-3px);
      box-shadow: 0 12px 28px rgba(112, 47, 59, 0.55);
    }

    .hero-image-container {
      position: relative;
      overflow: hidden;
      background-color: var(--card-surface);
      border-left: 1px solid var(--border-subtle);
    }

    .hero-image-container img {
      transition: transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .hero-image-container:hover img {
      transform: scale(1.03);
    }

    .hero-image-vignette {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(10, 10, 10, 0.15) 0%, rgba(10, 10, 10, 0.65) 100%);
      pointer-events: none;
    }

    /* About Me Section */
    .about-card {
      background-color: var(--card-surface);
      border: 1px solid var(--border-subtle);
      border-top: 3px solid var(--dark-red);
      border-radius: 16px;
      padding: 2rem 1.75rem;
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      height: 100%;
    }

    .about-card:hover {
      transform: translateY(-6px);
      border-color: var(--dark-red);
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.65), 0 0 24px rgba(139, 0, 0, 0.2);
    }

    .about-icon-badge {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background-color: rgba(112, 47, 59, 0.24);
      border: 1px solid var(--burgundy);
      color: var(--dark-red);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      transition: all 0.3s ease;
    }

    .about-card:hover .about-icon-badge {
      background-color: var(--dark-red);
      color: #FFFFFF;
    }

    /* My Mission Section */
    .mission-section {
      background-color: var(--card-surface);
      border-top: 1px solid var(--border-subtle);
      border-bottom: 1px solid var(--border-subtle);
    }

    .mission-badge {
      background-color: rgba(112, 47, 59, 0.28);
      border: 1px solid var(--burgundy);
      color: #FFFFFF;
      font-weight: 600;
    }

    .mission-badge i {
      color: var(--dark-red);
    }

    .mission-icon {
      min-width: 46px;
      height: 46px;
      background-color: var(--premium-black);
      border: 1px solid var(--burgundy);
      color: var(--dark-red);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 19px;
      transition: all 0.3s ease;
    }

    .mission-feature-item:hover .mission-icon {
      background-color: var(--dark-red);
      color: #FFFFFF;
      transform: scale(1.06);
    }

    .mission-card {
      background: linear-gradient(145deg, var(--dark-red), var(--burgundy) 55%, var(--premium-black) 100%);
      border: 1px solid var(--burgundy);
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.7);
      transition: transform 0.35s ease;
    }

    .mission-card:hover {
      transform: translateY(-5px);
    }

    .mission-main-icon {
      width: 75px;
      height: 75px;
      background: rgba(10, 10, 10, 0.45);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: #FFFFFF;
      border-radius: 22px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      animation: floatGentle 5s ease-in-out infinite;
    }

    /* Chat Section */
    .chat-section-box {
      background-color: var(--card-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      max-width: 720px;
      margin: 0 auto;
    }

    .chat-avatar-badge {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: var(--premium-black);
      border: 1px solid var(--burgundy);
      color: var(--dark-red);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .chat-bubble-stranger {
      background-color: var(--burgundy) !important;
      color: #FFFFFF !important;
      border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .chat-bubble-me {
      background-color: var(--dark-red) !important;
      color: #FFFFFF !important;
      border: 1px solid var(--burgundy);
      box-shadow: 0 6px 18px rgba(139, 0, 0, 0.35);
    }

    /* Footer */
    .premium-footer {
      background-color: var(--card-surface);
      border-top: 2px solid var(--burgundy);
      color: var(--text-light);
    }

    .footer-logo-box {
      width: 54px;
      height: 54px;
      border-radius: 14px;
      background-color: var(--premium-black);
      border: 1px solid var(--burgundy);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--dark-red);
      box-shadow: 0 6px 18px rgba(139, 0, 0, 0.25);
      transition: transform 0.35s ease;
    }

    .footer-logo-box:hover {
      transform: rotate(8deg) scale(1.05);
    }

    .footer-heading {
      color: #FFFFFF;
      font-weight: 700;
      letter-spacing: 0.6px;
      font-size: 0.95rem;
      text-transform: uppercase;
      position: relative;
      display: inline-block;
      padding-bottom: 0.4rem;
      margin-bottom: 1rem;
    }

    .footer-heading::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 32px;
      height: 2px;
      background-color: var(--dark-red);
    }

    .social-icon-link {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      background-color: var(--premium-black);
      border: 1px solid var(--burgundy);
      color: var(--text-light);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .social-icon-link:hover {
      background-color: var(--dark-red);
      border-color: var(--dark-red);
      color: #FFFFFF;
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(139, 0, 0, 0.45);
    }

    .footer-copyright {
      background-color: var(--premium-black);
      border-top: 1px solid rgba(112, 47, 59, 0.3);
      color: var(--text-muted);
      font-size: 0.875rem;
    }

    /* Scroll Reveal & Keyframe Animations */
    .reveal-up {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal-up.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    @keyframes pageFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes floatGentle {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-7px); }
    }

    /* Responsive Breakpoints */
    @media (max-width: 767.98px) {
      .hero-image-container {
        border-left: none;
        border-top: 1px solid var(--border-subtle);
      }
      .hero-name-rotate {
        font-size: 3rem !important;
      }
    }

    @media (max-width: 420px) {
      .premium-nav .nav-link {
        padding: 0.45rem 0.7rem !important;
        font-size: 0.84rem;
      }
      .hero-name-rotate {
        font-size: 2.5rem !important;
      }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <ul class="nav premium-nav justify-content-center align-items-center flex-wrap gap-2 py-3 px-2 shadow">
    <li class="nav-item">
      <a class="nav-link active d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         aria-current="page" href="/">
        <i class="fa-solid fa-house"></i> Home
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         href="/skill">
        <i class="fa-solid fa-code"></i> Skills
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         href="/project">
        <i class="fa-solid fa-laptop-code"></i> Projects
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         href="/cv">
        <i class="fa-solid fa-user-tie"></i> CV
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         href="/contact">
        <i class="fa-solid fa-paper-plane"></i> Contact
      </a>
    </li>
  </ul>

  <!-- Hero Section -->
  <section class="hero-split overflow-hidden grid grid-cols-1 lg:grid-cols-2">
    <div class="p-6 sm:p-10 md:p-14 lg:px-16 lg:py-20 flex items-center reveal-up is-visible">
      <div class="mx-auto max-w-xl w-full text-center lg:text-left">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full mb-4 text-xs font-semibold uppercase tracking-wider" style="background-color: rgba(112, 47, 59, 0.28); border: 1px solid var(--burgundy); color: #FFFFFF;">
          <i class="fa-solid fa-code" style="color: var(--dark-red);"></i>
          <span>Full-Stack Engineer &amp; UI/UX Designer</span>
        </div>

        <div class="mb-6">
          <span class="text-rotate text-5xl sm:text-6xl lg:text-7xl hero-name-rotate">
            <span class="justify-items-center lg:justify-items-start">
              <span>Asfaq</span>
              <span>Islam</span>
              <span>Mahin</span>
              <span>Asfaq</span>
              <span>Islam</span>
              <span>Mahin</span>
            </span>
          </span>
        </div>

        <div class="d-flex flex-column gap-3 text-left mt-4">
          <div class="hero-point">
            <i class="fa-solid fa-code"></i>
            <span>I'm a Full-Stack Engineer who builds complete software solutions, from frontend to backend.</span>
          </div>

          <div class="hero-point">
            <i class="fa-brands fa-laravel"></i>
            <span>I work with Laravel, PHP, MySQL, JavaScript, Tailwind CSS and modern web technologies.</span>
          </div>

          <div class="hero-point">
            <i class="fa-solid fa-palette"></i>
            <span>I create modern UI/UX designs and clean, responsive websites for all devices.</span>
          </div>

          <div class="hero-point">
            <i class="fa-solid fa-shield-halved"></i>
            <span>I focus on secure coding, fast performance, SEO-friendly development and smooth deployment.</span>
          </div>
        </div>

        <div class="mt-6 md:mt-8 d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
          <a href="/skill" class="btn-dark-red">
            <i class="fa-solid fa-code"></i> <span>Explore Skills</span>
          </a>
          <a href="/project" class="btn-dark-red" style="background-color: transparent; border-color: var(--burgundy);">
            <i class="fa-solid fa-laptop-code" style="color: var(--dark-red);"></i> <span>Projects</span>
          </a>
        </div>
      </div>
    </div>

    <div class="hero-image-container min-h-[340px] sm:min-h-[460px] lg:min-h-full">
      <img
        alt="Asfaq Islam Mahin"
        src="Images/Home/Mahin.jpg"
        class="h-full w-full object-cover"
      />
      <div class="hero-image-vignette"></div>
    </div>
  </section>

  <!-- About Me Section -->
  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 reveal-up">
    <div class="mx-auto max-w-2xl text-center">
      <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider mb-3" style="background-color: rgba(112, 47, 59, 0.25); border: 1px solid var(--burgundy); color: #FFFFFF;">
        <i class="fa-solid fa-user-tie" style="color: var(--dark-red);"></i> Profile Overview
      </span>
      <h2 class="text-3xl/tight font-bold text-white sm:text-4xl">
        <i class="fa-solid fa-user-tie me-2" style="color: var(--dark-red);"></i>About Me
      </h2>

      <p class="mt-4 text-base sm:text-lg text-pretty" style="color: var(--text-muted);">
        I'm Asfaq Islam Mahin, a Computer Science and Engineering student passionate about Full Stack Development and UI/UX Design. I enjoy building responsive, user-friendly websites and creating clean, modern digital experiences.
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
      <div class="about-card">
        <div class="about-icon-badge">
          <i class="fa-solid fa-laptop"></i>
        </div>
        <h3 class="mt-4 text-xl font-semibold text-white">Full Stack Development</h3>
        <p class="mt-2 text-pretty" style="color: var(--text-muted);">
          Building responsive websites with modern frontend and backend technologies.
        </p>
      </div>

      <div class="about-card">
        <div class="about-icon-badge">
          <i class="fa-solid fa-brush"></i>
        </div>
        <h3 class="mt-4 text-xl font-semibold text-white">UI/UX Design</h3>
        <p class="mt-2 text-pretty" style="color: var(--text-muted);">
          Designing clean, intuitive, and user-friendly digital experiences.
        </p>
      </div>

      <div class="about-card">
        <div class="about-icon-badge">
          <i class="fa-solid fa-truck-fast"></i>
        </div>
        <h3 class="mt-4 text-xl font-semibold text-white">Continuous Learning</h3>
        <p class="mt-2 text-pretty" style="color: var(--text-muted);">
          Always learning new technologies and improving my development and design skills.
        </p>
      </div>
    </div>
  </section>

  <!-- My Mission Section -->
  <section class="py-5 mission-section reveal-up">
    <div class="container py-lg-4">
      <div class="row align-items-center g-4 g-lg-5">

        <!-- Left Content -->
        <div class="col-lg-7">
          <span class="badge mission-badge px-3 py-2 rounded-pill mb-3">
            <i class="fa-solid fa-bullseye me-2"></i> My Mission
          </span>

          <h2 class="fw-bold text-white mb-3">
            My Vision Is to Build
            <span style="color: #D94E67;">Meaningful Digital Experiences.</span>
          </h2>

          <p class="lh-lg mb-4" style="color: var(--text-muted);">
            My mission is to become a skilled Full-Stack Engineer who can turn
            creative ideas into real-world software solutions. I love combining
            technology, problem-solving and design to build useful, modern
            and user-friendly digital experiences.
          </p>

          <div class="row g-4">
            <div class="col-sm-6">
              <div class="d-flex align-items-start gap-3 mission-feature-item">
                <div class="mission-icon">
                  <i class="fa-solid fa-code"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-white mb-1">Full-Stack Development</h6>
                  <p class="small mb-0" style="color: var(--text-muted);">
                    Building complete websites with frontend and backend technologies.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="d-flex align-items-start gap-3 mission-feature-item">
                <div class="mission-icon">
                  <i class="fa-solid fa-palette"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-white mb-1">UI/UX Design</h6>
                  <p class="small mb-0" style="color: var(--text-muted);">
                    Designing clean, creative and user-friendly interfaces.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="d-flex align-items-start gap-3 mission-feature-item">
                <div class="mission-icon">
                  <i class="fa-solid fa-brain"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-white mb-1">Continuous Learning</h6>
                  <p class="small mb-0" style="color: var(--text-muted);">
                    Exploring new technologies and improving my technical skills.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="d-flex align-items-start gap-3 mission-feature-item">
                <div class="mission-icon">
                  <i class="fa-solid fa-lightbulb"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-white mb-1">Problem Solving</h6>
                  <p class="small mb-0" style="color: var(--text-muted);">
                    Turning complex challenges into simple and effective solutions.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Card -->
        <div class="col-lg-5">
          <div class="mission-card p-4 p-md-5 rounded-4 text-center">
            <div class="mission-main-icon mx-auto mb-4">
              <i class="fa-solid fa-laptop-code"></i>
            </div>

            <h4 class="fw-bold text-white mb-3">
              Engineer in Progress
            </h4>

            <p class="text-white-75 lh-lg mb-4" style="color: rgba(255,255,255,0.82);">
              Every day is an opportunity to learn, create and grow.
              I believe in building my skills through practical experience,
              real projects and continuous improvement.
            </p>

            <div class="border-top border-light border-opacity-25 pt-4">
              <h5 class="fw-bold text-white mb-1">
                Learn. Build. Innovate.
              </h5>
              <span class="small" style="color: rgba(255,255,255,0.72);">
                My journey as an Engineer.
              </span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Interactive Chat Section -->
  <section class="px-4 py-14 reveal-up">
    <div class="chat-section-box p-4 p-sm-5 shadow-lg">
      <div class="chat chat-start mb-3">
        <div class="chat-image avatar">
          <div class="chat-avatar-badge">
            <i class="fa-regular fa-user"></i>
          </div>
        </div>
        <div class="chat-header text-white mb-1">
          <i class="fa-regular fa-user me-1" style="color: var(--burgundy);"></i> Stranger
        </div>
        <div class="chat-bubble chat-bubble-stranger">Are You Ready ?</div>
      </div>

      <div class="chat chat-end">
        <div class="chat-image avatar">
          <div class="chat-avatar-badge" style="border-color: var(--dark-red);">
            <i class="fa-solid fa-user-tie"></i>
          </div>
        </div>
        <div class="chat-header text-white mb-1">
          <i class="fa-solid fa-user-tie me-1" style="color: var(--dark-red);"></i> Me
        </div>
        <div class="chat-bubble chat-bubble-me">Bring it on</div>
      </div>
    </div>
  </section>

  <!-- Main Footer -->
  <footer class="premium-footer py-5 px-3 px-md-5">
    <div class="container">
      <div class="row g-4 align-items-center justify-content-between">
        <div class="col-lg-5">
          <div class="d-flex align-items-center gap-3">
            <div class="footer-logo-box flex-shrink-0">
              <svg
                width="28"
                height="28"
                viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
                fill-rule="evenodd"
                clip-rule="evenodd"
                class="fill-current">
                <path
                  d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path>
              </svg>
            </div>
            <div>
              <p class="mb-0 fw-bold fs-5 text-white">Asfaq Islam Mahin</p>
              <p class="mb-0 small" style="color: var(--text-muted);">Working as a Software Engineer</p>
            </div>
          </div>
        </div>

        <div class="col-lg-3">
          <h5 class="footer-heading">Contact With Mahin</h5>
          <div>
            <a href="/contact" class="text-decoration-none small d-inline-flex align-items-center gap-2" style="color: var(--text-muted);">
              <i class="fa-solid fa-paper-plane" style="color: var(--dark-red);"></i> Reach Out Directly
            </a>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <h6 class="footer-heading">Mahin Social Media</h6>
          <div class="d-flex justify-content-lg-end gap-2 flex-wrap">
            <a href="#" class="social-icon-link" aria-label="Twitter">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334q.002-.211-.006-.422A6.7 6.7 0 0 0 16 3.542a6.7 6.7 0 0 1-1.889.518 3.3 3.3 0 0 0 1.447-1.817 6.5 6.5 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.32 9.32 0 0 1-6.767-3.429 3.29 3.29 0 0 0 1.018 4.382A3.3 3.3 0 0 1 .64 6.575v.045a3.29 3.29 0 0 0 2.632 3.218 3.2 3.2 0 0 1-.865.115 3 3 0 0 1-.614-.057 3.28 3.28 0 0 0 3.067 2.277A6.6 6.6 0 0 1 .78 13.58a6 6 0 0 1-.78-.045A9.34 9.34 0 0 0 5.026 15"/>
              </svg>
            </a>

            <a href="#" class="social-icon-link" aria-label="YouTube">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z"/>
              </svg>
            </a>

            <a href="#" class="social-icon-link" aria-label="Facebook">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
              </svg>
            </a>

            <a href="#" class="social-icon-link" aria-label="TikTok">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z"/>
              </svg>
            </a>

            <a href="#" class="social-icon-link" aria-label="LinkedIn">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z"/>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Copyright Bar -->
  <footer class="footer-copyright py-3 px-3">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-center">
      <p class="mb-0">Copyright &copy; Asfaq Islam Mahin - All rights reserved</p>
      <span class="small" style="color: var(--burgundy); font-weight: 600;">Full-Stack Engineer &amp; UI/UX Designer</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });

      document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
    });
  </script>
</body>
</html>