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
      --card-elevated: #181416;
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

    /* CV Container */
    .cv-container {
      max-width: 980px;
      margin: 2.75rem auto 3.5rem;
      padding: 0 1rem;
    }

    .cv-sheet {
      background-color: var(--card-surface);
      border: 1px solid var(--border-subtle);
      border-top: 4px solid var(--dark-red);
      border-radius: 20px;
      padding: 3rem 2.75rem;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75), 0 0 32px rgba(139, 0, 0, 0.14);
      animation: slideUpFade 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cv-header {
      text-align: center;
      padding-bottom: 2rem;
      margin-bottom: 2.25rem;
      border-bottom: 1px solid var(--border-subtle);
    }

    .cv-role-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background-color: rgba(112, 47, 59, 0.28);
      border: 1px solid var(--burgundy);
      color: #FFFFFF;
      padding: 0.35rem 1rem;
      border-radius: 50px;
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      margin-bottom: 0.85rem;
    }

    .cv-role-badge i {
      color: var(--dark-red);
    }

    .cv-name {
      font-size: clamp(2rem, 4.5vw, 3rem);
      font-weight: 700;
      color: #FFFFFF;
      margin-bottom: 1.25rem;
      letter-spacing: 0.3px;
    }

    .cv-contact-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 0.75rem 1rem;
      font-size: 0.9rem;
    }

    .cv-contact-item {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      color: var(--text-light);
      text-decoration: none;
      background-color: var(--premium-black);
      border: 1px solid rgba(112, 47, 59, 0.35);
      padding: 0.42rem 0.85rem;
      border-radius: 8px;
      transition: all 0.28s ease;
    }

    .cv-contact-item i {
      color: var(--dark-red);
    }

    a.cv-contact-item:hover {
      border-color: var(--dark-red);
      background-color: rgba(112, 47, 59, 0.22);
      color: #FFFFFF;
      transform: translateY(-2px);
    }

    /* CV Sections */
    .cv-section {
      margin-bottom: 2.35rem;
      opacity: 0;
      transform: translateY(18px);
      transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cv-section.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .cv-section:last-child {
      margin-bottom: 0;
    }

    .cv-section-title {
      font-size: 1.35rem;
      font-weight: 700;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      gap: 0.65rem;
      padding-bottom: 0.65rem;
      margin-bottom: 1.25rem;
      border-bottom: 1px solid var(--border-subtle);
    }

    .cv-section-title i {
      color: var(--dark-red);
      font-size: 1.1rem;
    }

    .cv-objective-box {
      background-color: var(--premium-black);
      border-left: 3px solid var(--dark-red);
      border-top: 1px solid rgba(112, 47, 59, 0.28);
      border-right: 1px solid rgba(112, 47, 59, 0.28);
      border-bottom: 1px solid rgba(112, 47, 59, 0.28);
      border-radius: 0 12px 12px 0;
      padding: 1.25rem 1.5rem;
      color: var(--text-muted);
      font-size: 0.96rem;
    }

    /* Skills Grid */
    .skill-row-card {
      background-color: var(--premium-black);
      border: 1px solid rgba(112, 47, 59, 0.3);
      border-radius: 12px;
      padding: 1rem 1.25rem;
      height: 100%;
      transition: all 0.3s ease;
    }

    .skill-row-card:hover {
      border-color: var(--dark-red);
      transform: translateY(-2px);
    }

    .skill-category-label {
      color: #FFFFFF;
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.45rem;
    }

    .skill-category-label i {
      color: var(--dark-red);
    }

    .skill-badge {
      display: inline-block;
      background-color: rgba(112, 47, 59, 0.24);
      border: 1px solid rgba(112, 47, 59, 0.45);
      color: var(--text-light);
      font-size: 0.8rem;
      padding: 0.25rem 0.65rem;
      border-radius: 6px;
      margin: 0.18rem;
      transition: all 0.25s ease;
    }

    .skill-badge:hover {
      background-color: var(--dark-red);
      border-color: var(--dark-red);
      color: #FFFFFF;
    }

    /* Project Cards */
    .cv-project-card {
      background-color: var(--premium-black);
      border: 1px solid rgba(112, 47, 59, 0.32);
      border-radius: 14px;
      padding: 1.35rem 1.5rem;
      margin-bottom: 1rem;
      transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cv-project-card:last-child {
      margin-bottom: 0;
    }

    .cv-project-card:hover {
      border-color: var(--dark-red);
      transform: translateX(4px);
      box-shadow: 0 10px 26px rgba(0, 0, 0, 0.5);
    }

    .cv-project-header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.6rem;
    }

    .cv-project-name {
      font-family: 'Playfair Display', serif;
      font-size: 1.15rem;
      font-weight: 700;
      color: #FFFFFF;
      margin: 0;
    }

    .cv-tech-tag {
      background-color: rgba(139, 0, 0, 0.22);
      border: 1px solid var(--burgundy);
      color: #FFFFFF;
      font-size: 0.78rem;
      font-weight: 500;
      padding: 0.22rem 0.7rem;
      border-radius: 6px;
    }

    .cv-project-desc {
      color: var(--text-muted);
      font-size: 0.93rem;
      margin: 0;
    }

    /* Education & Certifications */
    .edu-card {
      background-color: var(--premium-black);
      border: 1px solid rgba(112, 47, 59, 0.32);
      border-left: 3px solid var(--burgundy);
      border-radius: 12px;
      padding: 1.15rem 1.4rem;
      margin-bottom: 0.85rem;
      transition: border-color 0.3s ease;
    }

    .edu-card:last-child {
      margin-bottom: 0;
    }

    .edu-card:hover {
      border-left-color: var(--dark-red);
    }

    .cert-pill {
      background-color: var(--premium-black);
      border: 1px solid rgba(112, 47, 59, 0.38);
      border-radius: 10px;
      padding: 0.7rem 1rem;
      font-size: 0.88rem;
      color: var(--text-light);
      display: flex;
      align-items: center;
      gap: 0.6rem;
      height: 100%;
      transition: all 0.28s ease;
    }

    .cert-pill i {
      color: var(--dark-red);
      flex-shrink: 0;
    }

    .cert-pill:hover {
      border-color: var(--dark-red);
      transform: translateY(-2px);
    }

    /* Languages */
    .lang-pill {
      background-color: rgba(112, 47, 59, 0.22);
      border: 1px solid var(--burgundy);
      color: #FFFFFF;
      padding: 0.5rem 1.25rem;
      border-radius: 10px;
      font-weight: 500;
      font-size: 0.92rem;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.28s ease;
    }

    .lang-pill i {
      color: var(--dark-red);
    }

    .lang-pill:hover {
      background-color: var(--dark-red);
      border-color: var(--dark-red);
      transform: translateY(-2px);
    }

    .lang-pill:hover i {
      color: #FFFFFF;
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

    /* Animations */
    @keyframes pageFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUpFade {
      from {
        opacity: 0;
        transform: translateY(24px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive Adjustments */
    @media (max-width: 767.98px) {
      .cv-sheet {
        padding: 2rem 1.35rem;
      }
      .cv-contact-item {
        font-size: 0.83rem;
        padding: 0.38rem 0.7rem;
      }
    }

    @media (max-width: 420px) {
      .premium-nav .nav-link {
        padding: 0.45rem 0.7rem !important;
        font-size: 0.84rem;
      }
      .cv-sheet {
        padding: 1.65rem 1.1rem;
      }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <ul class="nav premium-nav justify-content-center align-items-center flex-wrap gap-2 py-3 px-2 shadow">
    <li class="nav-item">
      <a class="nav-link d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         href="/">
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
      <a class="nav-link active d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         aria-current="page" href="/cv">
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

  <!-- CV Document Container -->
  <main class="cv-container">
    <div class="cv-sheet">

      <!-- Header -->
      <div class="cv-header">
        <div class="cv-role-badge">
          <i class="fa-solid fa-code"></i>
          <span>Software Engineer</span>
        </div>
        <h1 class="cv-name">Asfaq Islam Mahin</h1>

        <div class="cv-contact-bar">
          <span class="cv-contact-item">
            <i class="fa-solid fa-location-dot"></i>
            <span>Dhaka, Bangladesh</span>
          </span>

          <a href="tel:01643977847" class="cv-contact-item">
            <i class="fa-solid fa-phone"></i>
            <span>01643977847</span>
          </a>

          <a href="mailto:asfaqislam165@gmail.com" class="cv-contact-item">
            <i class="fa-regular fa-envelope"></i>
            <span>asfaqislam165@gmail.com</span>
          </a>

          <a href="https://github.com/asfaqislam165-art" target="_blank" rel="noopener noreferrer" class="cv-contact-item">
            <i class="fa-brands fa-github"></i>
            <span>github.com/asfaqislam165-art</span>
          </a>

          <a href="https://linkedin.com/in/asfaq-islam-mahin" target="_blank" rel="noopener noreferrer" class="cv-contact-item">
            <i class="fa-brands fa-linkedin"></i>
            <span>linkedin.com/in/asfaq-islam-mahin</span>
          </a>
        </div>
      </div>

      <!-- Career Objective -->
      <section class="cv-section is-visible">
        <h2 class="cv-section-title">
          <i class="fa-solid fa-bullseye"></i> Career Objective
        </h2>
        <div class="cv-objective-box">
          CSE student with a strong interest in software development and a passion for building practical and user-focused digital solutions. A motivated and adaptable learner with a strong foundation in modern web technologies and UI/UX design. Interested in continuously improving technical skills, solving real-world problems, and gaining hands-on industry experience. Seeking an internship opportunity to contribute, learn from experienced professionals, and grow as a software developer.
        </div>
      </section>

      <!-- Skills -->
      <section class="cv-section is-visible">
        <h2 class="cv-section-title">
          <i class="fa-solid fa-layer-group"></i> Skills
        </h2>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="skill-row-card">
              <div class="skill-category-label"><i class="fa-solid fa-desktop"></i> Frontend</div>
              <div>
                <span class="skill-badge">HTML</span>
                <span class="skill-badge">CSS</span>
                <span class="skill-badge">JavaScript</span>
                <span class="skill-badge">Bootstrap</span>
                <span class="skill-badge">Tailwind CSS</span>
                <span class="skill-badge">React JS</span>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="skill-row-card">
              <div class="skill-category-label"><i class="fa-solid fa-server"></i> Backend</div>
              <div>
                <span class="skill-badge">PHP</span>
                <span class="skill-badge">Laravel (Learning)</span>
                <span class="skill-badge">MySQL</span>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="skill-row-card">
              <div class="skill-category-label"><i class="fa-solid fa-cubes"></i> UI Libraries</div>
              <div>
                <span class="skill-badge">Hyper UI</span>
                <span class="skill-badge">Preline UI</span>
                <span class="skill-badge">Daisy</span>
              </div>
            </div>
          </div>

          <div class="col-md-5">
            <div class="skill-row-card">
              <div class="skill-category-label"><i class="fa-solid fa-pen-nib"></i> Design Tools</div>
              <div>
                <span class="skill-badge">Figma</span>
                <span class="skill-badge">Adobe Photoshop</span>
                <span class="skill-badge">Adobe Illustrator</span>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="skill-row-card">
              <div class="skill-category-label"><i class="fa-brands fa-git-alt"></i> Version Control</div>
              <div>
                <span class="skill-badge">Git &amp; GitHub</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Projects -->
      <section class="cv-section">
        <h2 class="cv-section-title">
          <i class="fa-solid fa-laptop-code"></i> Projects
        </h2>

        <div class="cv-project-card">
          <div class="cv-project-header">
            <h3 class="cv-project-name">FashionAura</h3>
            <span class="cv-tech-tag">HTML, CSS, Bootstrap, JavaScript</span>
          </div>
          <p class="cv-project-desc">
            Built a fashion e-commerce platform offering clothing collections for men, women, and children with a fully responsive and user-friendly shopping experience.
          </p>
        </div>

        <div class="cv-project-card">
          <div class="cv-project-header">
            <h3 class="cv-project-name">Mahin General Hospital</h3>
            <span class="cv-tech-tag">Tailwind CSS, React JS</span>
          </div>
          <p class="cv-project-desc">
            Developed a hospital management website featuring doctor profiles, appointment booking, doctor schedules, departments, and hospital facilities — designed to be fully responsive across devices.
          </p>
        </div>

        <div class="cv-project-card">
          <div class="cv-project-header">
            <h3 class="cv-project-name">Turkish Restaurant</h3>
            <span class="cv-tech-tag">Tailwind CSS, React JS</span>
          </div>
          <p class="cv-project-desc">
            Designed and built a Turkish restaurant website featuring an interactive food menu with pagination, table reservations, online delivery, a customer complaint system, and user login functionality.
          </p>
        </div>

        <div class="cv-project-card">
          <div class="cv-project-header">
            <h3 class="cv-project-name">Personal Portfolio</h3>
            <span class="cv-tech-tag">Tailwind CSS, React JS</span>
          </div>
          <p class="cv-project-desc">
            Created a modern personal portfolio website to showcase professional skills, expertise, and creative work, with a clean, responsive, and engaging user experience.
          </p>
        </div>

        <div class="cv-project-card">
          <div class="cv-project-header">
            <h3 class="cv-project-name">SuperAi (Figma Project)</h3>
            <span class="cv-tech-tag">Figma UI/UX Design</span>
          </div>
          <p class="cv-project-desc">
            Designed a web and mobile app focused on productivity and communication, featuring smart note-taking, easy access to previous messages, customizable exam countdowns, and multiple color modes.
          </p>
        </div>
      </section>

      <!-- Education -->
      <section class="cv-section">
        <h2 class="cv-section-title">
          <i class="fa-solid fa-graduation-cap"></i> Education
        </h2>

        <div class="edu-card">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
            <h3 class="h6 fw-bold text-white mb-0">BSc in Computer Science &amp; Engineering</h3>
            <span class="cv-tech-tag">Running</span>
          </div>
          <p class="mb-0 small" style="color: var(--text-muted);">Northern University of Bangladesh</p>
        </div>

        <div class="edu-card">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
            <h3 class="h6 fw-bold text-white mb-0">Higher Secondary Certificate (HSC)</h3>
            <span class="cv-tech-tag">GPA: 5.00 (A+) — 2022</span>
          </div>
          <p class="mb-0 small" style="color: var(--text-muted);">Kurmitola High School &amp; College, Khilkhet, Dhaka</p>
        </div>
      </section>

      <!-- Certifications -->
      <section class="cv-section">
        <h2 class="cv-section-title">
          <i class="fa-solid fa-certificate"></i> Certifications
        </h2>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="cert-pill">
              <i class="fa-solid fa-award"></i>
              <span>Web Development Fundamentals – IBM</span>
            </div>
          </div>
          <div class="col-md-6">
            <div class="cert-pill">
              <i class="fa-solid fa-award"></i>
              <span>EF SET English Certificate (C1 – Advanced)</span>
            </div>
          </div>
          <div class="col-md-6">
            <div class="cert-pill">
              <i class="fa-solid fa-award"></i>
              <span>Foundations of Prompt Engineering – AWS</span>
            </div>
          </div>
          <div class="col-md-6">
            <div class="cert-pill">
              <i class="fa-solid fa-award"></i>
              <span>Effective Business Websites – HP LIFE</span>
            </div>
          </div>
          <div class="col-md-6">
            <div class="cert-pill">
              <i class="fa-solid fa-award"></i>
              <span>Basics of UI/UX – SimpleLearn</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Language -->
      <section class="cv-section">
        <h2 class="cv-section-title">
          <i class="fa-solid fa-language"></i> Language
        </h2>
        <div class="d-flex flex-wrap gap-3">
          <span class="lang-pill"><i class="fa-solid fa-comments"></i> Bangla</span>
          <span class="lang-pill"><i class="fa-solid fa-comments"></i> Hindi</span>
          <span class="lang-pill"><i class="fa-solid fa-comments"></i> Urdu</span>
          <span class="lang-pill"><i class="fa-solid fa-comments"></i> English</span>
        </div>
      </section>

    </div>
  </main>

  <!-- Main Footer -->
  <footer class="premium-footer py-5 px-3 px-md-5">
    <div class="container">
      <div class="row g-4 align-items-center justify-content-between">
        <div class="col-lg-6">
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

        <div class="col-lg-6 text-lg-end">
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
      <span class="small" style="color: var(--burgundy); font-weight: 600;">Software Engineer</span>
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
      }, { threshold: 0.1 });

      document.querySelectorAll('.cv-section').forEach(sec => observer.observe(sec));
    });
  </script>
</body>
</html>