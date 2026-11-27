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

    /* Projects Header */
    .projects-hero {
      padding: 3.5rem 1rem 1.5rem;
      text-align: center;
      animation: slideUpFade 0.75s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .projects-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background-color: rgba(112, 47, 59, 0.28);
      border: 1px solid var(--burgundy);
      color: #FFFFFF;
      padding: 0.38rem 1rem;
      border-radius: 50px;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.7px;
      text-transform: uppercase;
      margin-bottom: 1rem;
    }

    .projects-badge i {
      color: var(--dark-red);
    }

    .projects-heading-rotate {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #FFFFFF;
      text-shadow: 0 4px 24px rgba(139, 0, 0, 0.45);
    }

    /* Project List Styling */
    .projects-container {
      max-width: 920px;
      margin: 0 auto;
      padding: 1.5rem 1rem 4rem;
    }

    .project-list-group {
      counter-reset: project-counter;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .project-item-link {
      text-decoration: none;
      display: block;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .project-item-link.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .project-row-card {
      counter-increment: project-counter;
      background-color: var(--card-surface);
      border: 1px solid var(--border-subtle);
      border-left: 4px solid var(--burgundy);
      border-radius: 14px;
      padding: 1.15rem 1.5rem;
      color: var(--text-light);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45);
    }

    .project-row-card::before {
      content: "0" counter(project-counter);
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: 1rem;
      color: #FFFFFF;
      background-color: var(--dark-red);
      border: 1px solid var(--burgundy);
      min-width: 38px;
      height: 38px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: transform 0.3s ease, background-color 0.3s ease;
    }

    .project-item-link:nth-child(n+10) .project-row-card::before {
      content: counter(project-counter);
    }

    .project-item-link:hover .project-row-card {
      background-color: var(--card-elevated);
      border-color: var(--dark-red);
      border-left-color: var(--dark-red);
      transform: translateX(6px);
      box-shadow: 0 14px 32px rgba(0, 0, 0, 0.7), 0 0 22px rgba(139, 0, 0, 0.25);
    }

    .project-item-link:hover .project-row-card::before {
      transform: scale(1.06);
      background-color: var(--burgundy);
    }

    .project-info {
      display: flex;
      flex-direction: column;
      gap: 0.2rem;
      flex-grow: 1;
    }

    .project-title-text {
      font-weight: 600;
      font-size: 1.05rem;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      gap: 0.55rem;
    }

    .project-type-badge {
      font-size: 0.74rem;
      font-weight: 600;
      padding: 0.18rem 0.6rem;
      border-radius: 6px;
      background-color: rgba(112, 47, 59, 0.28);
      border: 1px solid rgba(112, 47, 59, 0.55);
      color: #F5D0D6;
      letter-spacing: 0.3px;
    }

    .project-action-icons {
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
      color: var(--text-muted);
      font-size: 0.95rem;
      flex-shrink: 0;
      transition: transform 0.3s ease, color 0.3s ease;
    }

    .project-action-icons .fa-link {
      color: var(--dark-red);
    }

    .project-item-link:hover .project-action-icons {
      color: #FFFFFF;
      transform: translateX(4px);
    }

    .project-item-link:hover .project-action-icons .fa-link {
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

    /* Responsive Breakpoints */
    @media (max-width: 576px) {
      .project-row-card {
        padding: 1rem 1.05rem;
        gap: 0.75rem;
      }
      .project-title-text {
        font-size: 0.95rem;
        flex-wrap: wrap;
      }
      .projects-heading-rotate {
        font-size: 3rem !important;
      }
    }

    @media (max-width: 420px) {
      .premium-nav .nav-link {
        padding: 0.45rem 0.7rem !important;
        font-size: 0.84rem;
      }
      .projects-heading-rotate {
        font-size: 2.5rem !important;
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
      <a class="nav-link active d-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-semibold"
         aria-current="page" href="/project">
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

  <!-- Heading Section -->
  <div class="projects-hero">
    <div class="projects-badge">
      <i class="fa-solid fa-folder-open"></i>
      <span>Development &amp; UI/UX Showcase</span>
    </div>

    <h2 class="text-3xl/tight font-bold text-white sm:text-4xl">
      <span class="text-rotate text-5xl sm:text-7xl projects-heading-rotate">
        <span class="justify-items-center">
          <span>My</span>
          <span>Project</span>
          <span>My</span>
          <span>Project</span>
          <span>My</span>
          <span>Project</span>
        </span>
      </span>
    </h2>
  </div>

  <!-- Project Links List -->
  <div class="projects-container">
    <div class="project-list-group">

      <a href="https://github.com/asfaqislam165-art/Portfolio-Website" target="_blank" rel="noopener noreferrer" class="project-item-link is-visible">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Porfolio Website
              <span class="project-type-badge"><i class="fa-brands fa-github me-1"></i>GitHub</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://github.com/asfaqislam165-art/Fashion-Max-Ecommerce" target="_blank" rel="noopener noreferrer" class="project-item-link is-visible">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Fashion Max Ecommerce Website
              <span class="project-type-badge"><i class="fa-brands fa-github me-1"></i>GitHub</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://github.com/asfaqislam165-art/General-Hospital" target="_blank" rel="noopener noreferrer" class="project-item-link is-visible">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              General Hospital Website
              <span class="project-type-badge"><i class="fa-brands fa-github me-1"></i>GitHub</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://github.com/asfaqislam165-art/Turkish-Resturant" target="_blank" rel="noopener noreferrer" class="project-item-link">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Turkish Resturant Website
              <span class="project-type-badge"><i class="fa-brands fa-github me-1"></i>GitHub</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://github.com/asfaqislam165-art/Star-Hotel" target="_blank" rel="noopener noreferrer" class="project-item-link">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Star Hotel Website
              <span class="project-type-badge"><i class="fa-brands fa-github me-1"></i>GitHub</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://www.figma.com/design/ZZxKWmXm3WsqL3ZP4wNFuK/SuperAi?t=BhS07F343Fye192A-1" target="_blank" rel="noopener noreferrer" class="project-item-link">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Super Ai Design
              <span class="project-type-badge"><i class="fa-brands fa-figma me-1"></i>Figma</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://www.figma.com/design/RDKwBB5iLCVCZacaxqhX3D/Ecommerce?node-id=53-2&t=BhS07F343Fye192A-1" target="_blank" rel="noopener noreferrer" class="project-item-link">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Male-E-Shop Design
              <span class="project-type-badge"><i class="fa-brands fa-figma me-1"></i>Figma</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://www.figma.com/design/Ae3yqklhVW1lwSHyzRHr1I/WeatherNova?node-id=0-1&t=BhS07F343Fye192A-1" target="_blank" rel="noopener noreferrer" class="project-item-link">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              Weather Nova Design
              <span class="project-type-badge"><i class="fa-brands fa-figma me-1"></i>Figma</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

      <a href="https://www.figma.com/design/RDKwBB5iLCVCZacaxqhX3D/Ecommerce?node-id=53-2&t=BhS07F343Fye192A-1" target="_blank" rel="noopener noreferrer" class="project-item-link">
        <div class="project-row-card">
          <div class="project-info">
            <span class="project-title-text">
              AuraX Chat-App Design
              <span class="project-type-badge"><i class="fa-brands fa-figma me-1"></i>Figma</span>
            </span>
          </div>
          <span class="project-action-icons">
            <i class="fa-solid fa-arrow-right"></i>
            <i class="fa-solid fa-link"></i>
          </span>
        </div>
      </a>

    </div>
  </div>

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
      <span class="small" style="color: var(--burgundy); font-weight: 600;">Software Engineer</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const items = document.querySelectorAll('.project-item-link');
      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('is-visible');
            }, index * 50);
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08 });

      items.forEach(item => observer.observe(item));
    });
  </script>
</body>
</html>