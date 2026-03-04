<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AddTools — Herramientas que potencian tu trabajo</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #0a0a0a;
    --paper: #f4f0e8;
    --accent: #e8380d;
    --accent2: #1a6bff;
    --muted: #8a8478;
    --border: #d4cfc3;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { scroll-behavior: smooth; }

  body {
    background: var(--paper);
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    font-size: 16px;
    line-height: 1.5;
    overflow-x: hidden;
  }

  /* GRAIN OVERLAY */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 999;
    opacity: 0.035;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
    background-size: 180px;
  }

  /* NAV */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 48px;
    border-bottom: 1.5px solid var(--border);
    background: rgba(244, 240, 232, 0.92);
    backdrop-filter: blur(12px);
  }

  .nav-logo {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 28px;
    letter-spacing: 2px;
    color: var(--ink);
    text-decoration: none;
  }
  .nav-logo span { color: var(--accent); }

  .nav-links {
    display: flex;
    gap: 36px;
    list-style: none;
  }
  .nav-links a {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    text-decoration: none;
    transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--ink); }

  .nav-cta {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--paper);
    background: var(--ink);
    border: none;
    padding: 10px 22px;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.2s;
  }
  .nav-cta:hover { background: var(--accent); }

  /* HERO */
  .hero {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    padding-top: 90px;
    border-bottom: 1.5px solid var(--border);
    overflow: hidden;
  }

  .hero-left {
    padding: 80px 48px 80px 48px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-right: 1.5px solid var(--border);
    position: relative;
  }

  .hero-tag {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 28px;
    opacity: 0;
    animation: fadeUp 0.7s 0.2s forwards;
  }

  .hero-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(72px, 8vw, 120px);
    line-height: 0.92;
    letter-spacing: 1px;
    color: var(--ink);
    margin-bottom: 32px;
    opacity: 0;
    animation: fadeUp 0.7s 0.35s forwards;
  }
  .hero-title .accent { color: var(--accent); }

  .hero-desc {
    font-size: 18px;
    font-weight: 300;
    color: #4a4640;
    max-width: 460px;
    line-height: 1.7;
    margin-bottom: 48px;
    opacity: 0;
    animation: fadeUp 0.7s 0.5s forwards;
  }

  .hero-actions {
    display: flex;
    gap: 16px;
    align-items: center;
    opacity: 0;
    animation: fadeUp 0.7s 0.65s forwards;
  }

  .btn-primary {
    font-family: 'JetBrains Mono', monospace;
    font-size: 12px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--paper);
    background: var(--accent);
    border: 2px solid var(--accent);
    padding: 14px 32px;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-block;
  }
  .btn-primary:hover {
    background: transparent;
    color: var(--accent);
  }

  .btn-secondary {
    font-family: 'JetBrains Mono', monospace;
    font-size: 12px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--ink);
    border-bottom: 1.5px solid var(--ink);
    text-decoration: none;
    padding-bottom: 2px;
    transition: color 0.2s, border-color 0.2s;
  }
  .btn-secondary:hover { color: var(--accent); border-color: var(--accent); }

  .hero-stat-row {
    display: flex;
    gap: 0;
    margin-top: 64px;
    border-top: 1.5px solid var(--border);
    padding-top: 32px;
    opacity: 0;
    animation: fadeUp 0.7s 0.8s forwards;
  }

  .hero-stat {
    flex: 1;
    padding-right: 24px;
  }
  .hero-stat + .hero-stat {
    padding-left: 24px;
    padding-right: 24px;
    border-left: 1.5px solid var(--border);
  }

  .stat-num {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 42px;
    letter-spacing: 1px;
    color: var(--ink);
    line-height: 1;
  }
  .stat-num span { color: var(--accent); }

  .stat-label {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-top: 4px;
  }

  /* HERO RIGHT */
  .hero-right {
    position: relative;
    background: var(--ink);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .hero-grid-bg {
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(244,240,232,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(244,240,232,0.04) 1px, transparent 1px);
    background-size: 40px 40px;
  }

  .hero-visual {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    padding: 48px;
    width: 100%;
    max-width: 480px;
    opacity: 0;
    animation: fadeIn 1s 0.9s forwards;
  }

  .tool-card {
    background: rgba(244,240,232,0.04);
    border: 1px solid rgba(244,240,232,0.1);
    padding: 20px;
    transition: all 0.3s;
    cursor: pointer;
    position: relative;
    overflow: hidden;
  }
  .tool-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--accent);
    opacity: 0;
    transition: opacity 0.3s;
  }
  .tool-card:hover::before { opacity: 0.08; }
  .tool-card:hover { border-color: rgba(232,56,13,0.4); transform: translateY(-2px); }

  .tool-card-icon {
    font-size: 24px;
    margin-bottom: 10px;
    display: block;
  }

  .tool-card-name {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(244,240,232,0.5);
    margin-bottom: 4px;
  }

  .tool-card-val {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 28px;
    color: var(--paper);
    line-height: 1;
  }
  .tool-card-val.red { color: var(--accent); }

  .tool-card-full {
    grid-column: span 2;
  }

  .pulse-dot {
    display: inline-block;
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #22c55e;
    margin-right: 8px;
    animation: pulse 2s infinite;
  }

  /* MARQUEE */
  .marquee-wrap {
    border-top: 1.5px solid var(--border);
    border-bottom: 1.5px solid var(--border);
    overflow: hidden;
    padding: 14px 0;
    background: var(--ink);
  }
  .marquee {
    display: flex;
    gap: 48px;
    animation: marquee 22s linear infinite;
    white-space: nowrap;
  }
  .marquee-item {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 20px;
    letter-spacing: 3px;
    color: rgba(244,240,232,0.3);
    flex-shrink: 0;
  }
  .marquee-item.lit { color: var(--accent); }

  /* FEATURES */
  .features {
    padding: 120px 48px;
    border-bottom: 1.5px solid var(--border);
  }

  .section-header {
    display: flex;
    align-items: baseline;
    gap: 24px;
    margin-bottom: 72px;
  }

  .section-num {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    color: var(--accent);
    letter-spacing: 2px;
  }

  .section-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(40px, 5vw, 72px);
    letter-spacing: 1px;
    line-height: 1;
  }

  .features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0;
    border: 1.5px solid var(--border);
  }

  .feature-item {
    padding: 48px 40px;
    border-right: 1.5px solid var(--border);
    position: relative;
    transition: background 0.3s;
  }
  .feature-item:last-child { border-right: none; }
  .feature-item:hover { background: rgba(10,10,10,0.03); }

  .feature-item::after {
    content: '';
    position: absolute;
    bottom: 0; left: 40px; right: 40px;
    height: 2px;
    background: var(--accent);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s;
  }
  .feature-item:hover::after { transform: scaleX(1); }

  .feature-icon {
    width: 48px; height: 48px;
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 28px;
    transition: border-color 0.3s, background 0.3s;
  }
  .feature-item:hover .feature-icon {
    border-color: var(--accent);
    background: var(--accent);
  }

  .feature-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 28px;
    letter-spacing: 1px;
    margin-bottom: 12px;
  }

  .feature-desc {
    font-size: 15px;
    font-weight: 300;
    color: var(--muted);
    line-height: 1.7;
  }

  /* TOOLS CATALOG */
  .catalog {
    padding: 120px 48px;
    background: var(--ink);
    border-bottom: 1.5px solid rgba(244,240,232,0.1);
  }

  .catalog .section-title { color: var(--paper); }
  .catalog .section-num { color: var(--accent); }

  .catalog-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5px;
    background: rgba(244,240,232,0.08);
    border: 1.5px solid rgba(244,240,232,0.08);
    margin-top: 0;
  }

  .catalog-item {
    background: var(--ink);
    padding: 32px 28px;
    transition: background 0.25s;
    cursor: pointer;
    position: relative;
  }
  .catalog-item:hover { background: #141414; }

  .catalog-item-num {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    color: rgba(244,240,232,0.2);
    letter-spacing: 1px;
    margin-bottom: 20px;
  }

  .catalog-item-icon { font-size: 28px; margin-bottom: 14px; display: block; }

  .catalog-item-name {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 22px;
    letter-spacing: 1px;
    color: var(--paper);
    margin-bottom: 8px;
  }

  .catalog-item-desc {
    font-size: 13px;
    color: rgba(244,240,232,0.4);
    line-height: 1.5;
    font-weight: 300;
  }

  .catalog-tag {
    display: inline-block;
    font-family: 'JetBrains Mono', monospace;
    font-size: 9px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--accent);
    border: 1px solid rgba(232,56,13,0.3);
    padding: 3px 8px;
    margin-top: 16px;
  }

  /* TESTIMONIAL */
  .testimonial {
    padding: 120px 48px;
    border-bottom: 1.5px solid var(--border);
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
  }

  .testimonial-quote {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(32px, 4vw, 52px);
    line-height: 1.1;
    letter-spacing: 1px;
  }
  .testimonial-quote em { color: var(--accent); font-style: normal; }

  .testimonial-source {
    margin-top: 32px;
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .testimonial-avatar {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: var(--ink);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--paper);
    font-family: 'Bebas Neue', sans-serif;
    font-size: 18px;
    flex-shrink: 0;
  }

  .testimonial-name {
    font-weight: 500;
    font-size: 15px;
  }
  .testimonial-role {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-top: 2px;
  }

  .testimonial-right {
    display: flex;
    flex-direction: column;
    gap: 1.5px;
    background: var(--border);
  }

  .mini-review {
    background: var(--paper);
    padding: 24px 28px;
    transition: background 0.2s;
  }
  .mini-review:hover { background: #ece8e0; }

  .mini-review-text {
    font-size: 14px;
    color: #4a4640;
    line-height: 1.6;
    margin-bottom: 12px;
    font-weight: 300;
  }

  .mini-review-author {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
  }

  .stars {
    color: var(--accent);
    font-size: 12px;
    margin-bottom: 8px;
  }

  /* PRICING */
  .pricing {
    padding: 120px 48px;
    border-bottom: 1.5px solid var(--border);
  }

  .pricing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0;
    border: 1.5px solid var(--border);
    margin-top: 72px;
  }

  .price-card {
    padding: 48px 40px;
    border-right: 1.5px solid var(--border);
    position: relative;
    transition: all 0.3s;
  }
  .price-card:last-child { border-right: none; }

  .price-card.featured {
    background: var(--ink);
    color: var(--paper);
  }

  .price-plan {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 24px;
  }
  .price-card.featured .price-plan { color: rgba(244,240,232,0.4); }

  .price-amount {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 64px;
    letter-spacing: 1px;
    line-height: 1;
    margin-bottom: 4px;
  }
  .price-period {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 1.5px;
    color: var(--muted);
    margin-bottom: 36px;
  }
  .price-card.featured .price-period { color: rgba(244,240,232,0.4); }

  .price-features {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 40px;
  }
  .price-features li {
    font-size: 14px;
    font-weight: 300;
    color: #4a4640;
    display: flex;
    gap: 10px;
    align-items: flex-start;
  }
  .price-card.featured .price-features li { color: rgba(244,240,232,0.6); }
  .price-features li::before {
    content: '→';
    color: var(--accent);
    font-family: 'JetBrains Mono', monospace;
    font-size: 12px;
    flex-shrink: 0;
    margin-top: 1px;
  }

  .price-btn {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 14px 24px;
    border: 1.5px solid var(--ink);
    background: transparent;
    cursor: pointer;
    transition: all 0.2s;
    width: 100%;
    text-align: center;
    text-decoration: none;
    display: block;
    color: var(--ink);
  }
  .price-btn:hover { background: var(--ink); color: var(--paper); }

  .price-card.featured .price-btn {
    border-color: var(--accent);
    background: var(--accent);
    color: var(--paper);
  }
  .price-card.featured .price-btn:hover { background: #c42d08; border-color: #c42d08; }

  .featured-badge {
    position: absolute;
    top: -1px; right: 32px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 9px;
    letter-spacing: 2px;
    text-transform: uppercase;
    background: var(--accent);
    color: var(--paper);
    padding: 4px 12px;
  }

  /* CTA */
  .cta-section {
    padding: 140px 48px;
    background: var(--ink);
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .cta-bg {
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 60% 60% at 50% 50%, rgba(232,56,13,0.1), transparent);
    pointer-events: none;
  }

  .cta-section .section-title {
    color: var(--paper);
    font-size: clamp(48px, 7vw, 100px);
    line-height: 0.95;
    max-width: 800px;
    margin: 0 auto 48px;
    position: relative;
  }
  .cta-section .accent { color: var(--accent); }

  .cta-desc {
    font-size: 18px;
    font-weight: 300;
    color: rgba(244,240,232,0.5);
    max-width: 480px;
    margin: 0 auto 56px;
    line-height: 1.7;
    position: relative;
  }

  .cta-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    position: relative;
  }

  .btn-big {
    font-family: 'JetBrains Mono', monospace;
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 18px 44px;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-block;
  }

  .btn-big-primary {
    background: var(--accent);
    color: var(--paper);
    border: 2px solid var(--accent);
  }
  .btn-big-primary:hover { background: #c42d08; border-color: #c42d08; }

  .btn-big-secondary {
    background: transparent;
    color: var(--paper);
    border: 2px solid rgba(244,240,232,0.2);
  }
  .btn-big-secondary:hover { border-color: var(--paper); }

  /* FOOTER */
  footer {
    border-top: 1.5px solid var(--border);
    padding: 40px 48px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .footer-logo {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 22px;
    letter-spacing: 2px;
    color: var(--ink);
    text-decoration: none;
  }
  .footer-logo span { color: var(--accent); }

  .footer-links {
    display: flex;
    gap: 28px;
    list-style: none;
  }
  .footer-links a {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    text-decoration: none;
    transition: color 0.2s;
  }
  .footer-links a:hover { color: var(--ink); }

  .footer-copy {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: 1px;
    color: var(--muted);
  }

  /* ANIMATIONS */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }

  @keyframes marquee {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(0.8); }
  }

  /* SCROLL REVEAL */
  .reveal {
    opacity: 0;
    transform: translateY(32px);
    transition: opacity 0.7s ease, transform 0.7s ease;
  }
  .reveal.visible { opacity: 1; transform: translateY(0); }

  /* RESPONSIVE */
  @media (max-width: 900px) {
    nav { padding: 16px 24px; }
    .nav-links { display: none; }
    .hero { grid-template-columns: 1fr; }
    .hero-right { min-height: 320px; }
    .hero-left { padding: 48px 24px; }
    .features-grid, .catalog-grid, .pricing-grid { grid-template-columns: 1fr; }
    .feature-item, .price-card { border-right: none; border-bottom: 1.5px solid var(--border); }
    .testimonial { grid-template-columns: 1fr; gap: 48px; }
    .features, .catalog, .pricing, .testimonial, .cta-section { padding: 80px 24px; }
    footer { flex-direction: column; gap: 20px; text-align: center; }
    .footer-links { flex-wrap: wrap; justify-content: center; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="#" class="nav-logo">ADD<span>TOOLS</span></a>
  <ul class="nav-links">
    <li><a href="#features">Características</a></li>
    <li><a href="#catalog">Herramientas</a></li>
    <li><a href="#pricing">Precios</a></li>
    <li><a href="#reviews">Reviews</a></li>
  </ul>
  <a href="#" class="nav-cta">Empezar gratis</a>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-left">
    <p class="hero-tag">↗ La suite definitiva de herramientas</p>
    <h1 class="hero-title">
      POTENCIA<br>
      TU <span class="accent">FLUJO</span><br>
      DE TRABAJO
    </h1>
    <p class="hero-desc">AddTools reúne todas las herramientas que necesitas en un solo lugar. Más velocidad, menos fricción, resultados extraordinarios.</p>
    <div class="hero-actions">
      <a href="#" class="btn-primary">Comenzar ahora</a>
      <a href="#catalog" class="btn-secondary">Ver herramientas →</a>
    </div>
    <div class="hero-stat-row">
      <div class="hero-stat">
        <div class="stat-num">50<span>+</span></div>
        <div class="stat-label">Herramientas</div>
      </div>
      <div class="hero-stat">
        <div class="stat-num">120<span>K</span></div>
        <div class="stat-label">Usuarios activos</div>
      </div>
      <div class="hero-stat">
        <div class="stat-num">4.<span>9</span></div>
        <div class="stat-label">Rating promedio</div>
      </div>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-grid-bg"></div>
    <div class="hero-visual">
      <div class="tool-card">
        <span class="tool-card-icon">📊</span>
        <div class="tool-card-name">Análisis</div>
        <div class="tool-card-val red">+38%</div>
      </div>
      <div class="tool-card">
        <span class="tool-card-icon">⚡</span>
        <div class="tool-card-name">Velocidad</div>
        <div class="tool-card-val">12ms</div>
      </div>
      <div class="tool-card">
        <span class="tool-card-icon">🔗</span>
        <div class="tool-card-name">Integraciones</div>
        <div class="tool-card-val">200<span style="font-size:16px;color:var(--accent)">+</span></div>
      </div>
      <div class="tool-card">
        <span class="tool-card-icon">🛡️</span>
        <div class="tool-card-name">Uptime</div>
        <div class="tool-card-val red">99.9%</div>
      </div>
      <div class="tool-card tool-card-full">
        <span class="tool-card-icon">🟢</span>
        <div style="display:flex;align-items:center;gap:8px;">
          <span class="pulse-dot"></span>
          <div>
            <div class="tool-card-name">Sistema operando</div>
            <div style="font-family:'JetBrains Mono',monospace;font-size:13px;color:rgba(244,240,232,0.7)">Todos los servicios en línea · 0 incidencias</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee">
    <span class="marquee-item">ADDTOOLS</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">PRODUCTIVIDAD</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">AUTOMATIZACIÓN</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">ANÁLISIS</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">COLABORACIÓN</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">INTEGRACIONES</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">ADDTOOLS</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">PRODUCTIVIDAD</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">AUTOMATIZACIÓN</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">ANÁLISIS</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">COLABORACIÓN</span>
    <span class="marquee-item lit">✦</span>
    <span class="marquee-item">INTEGRACIONES</span>
    <span class="marquee-item lit">✦</span>
  </div>
</div>

<!-- FEATURES -->
<section class="features" id="features">
  <div class="section-header reveal">
    <span class="section-num">01 /</span>
    <h2 class="section-title">POR QUÉ<br>ADDTOOLS</h2>
  </div>
  <div class="features-grid">
    <div class="feature-item reveal">
      <div class="feature-icon">⚡</div>
      <h3 class="feature-title">Velocidad extrema</h3>
      <p class="feature-desc">Cada herramienta está optimizada para responder en milisegundos. Sin esperas, sin fricciones. Tu flujo de trabajo al máximo rendimiento.</p>
    </div>
    <div class="feature-item reveal" style="transition-delay:0.1s">
      <div class="feature-icon">🔗</div>
      <h3 class="feature-title">Todo conectado</h3>
      <p class="feature-desc">Más de 200 integraciones nativas con las plataformas que ya usas: Slack, Notion, GitHub, Figma, Google Workspace y más.</p>
    </div>
    <div class="feature-item reveal" style="transition-delay:0.2s">
      <div class="feature-icon">🤖</div>
      <h3 class="feature-title">IA incorporada</h3>
      <p class="feature-desc">Automatizaciones inteligentes que aprenden de tu forma de trabajar y proponen mejoras antes de que las necesites.</p>
    </div>
  </div>
</section>

<!-- CATALOG -->
<section class="catalog" id="catalog">
  <div class="section-header reveal">
    <span class="section-num">02 /</span>
    <h2 class="section-title" style="color:var(--paper)">NUESTRAS<br>HERRAMIENTAS</h2>
  </div>
  <div class="catalog-grid">
    <div class="catalog-item reveal">
      <div class="catalog-item-num">001</div>
      <span class="catalog-item-icon">📝</span>
      <div class="catalog-item-name">Editor Pro</div>
      <p class="catalog-item-desc">Editor de texto colaborativo con IA, versiones en tiempo real y exportación a cualquier formato.</p>
      <span class="catalog-tag">Popular</span>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.07s">
      <div class="catalog-item-num">002</div>
      <span class="catalog-item-icon">📊</span>
      <div class="catalog-item-name">Analytics Hub</div>
      <p class="catalog-item-desc">Dashboards personalizables, métricas en tiempo real e informes automáticos para tu equipo.</p>
      <span class="catalog-tag">Nuevo</span>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.14s">
      <div class="catalog-item-num">003</div>
      <span class="catalog-item-icon">🗓️</span>
      <div class="catalog-item-name">Scheduler</div>
      <p class="catalog-item-desc">Gestión de tareas y proyectos con vistas Kanban, Gantt y listas. Sincronizado con tu calendario.</p>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.21s">
      <div class="catalog-item-num">004</div>
      <span class="catalog-item-icon">🔐</span>
      <div class="catalog-item-name">Vault</div>
      <p class="catalog-item-desc">Almacenamiento seguro de credenciales y documentos sensibles con cifrado de extremo a extremo.</p>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.07s">
      <div class="catalog-item-num">005</div>
      <span class="catalog-item-icon">🎨</span>
      <div class="catalog-item-name">Design Kit</div>
      <p class="catalog-item-desc">Generador de assets visuales, paletas de colores, iconografía y exportación a múltiples formatos.</p>
      <span class="catalog-tag">Beta</span>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.14s">
      <div class="catalog-item-num">006</div>
      <span class="catalog-item-icon">💬</span>
      <div class="catalog-item-name">Connect</div>
      <p class="catalog-item-desc">Comunicación unificada: chat, videollamadas y canal de actualizaciones en una sola interfaz.</p>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.21s">
      <div class="catalog-item-num">007</div>
      <span class="catalog-item-icon">⚙️</span>
      <div class="catalog-item-name">Automator</div>
      <p class="catalog-item-desc">Constructor visual de flujos de trabajo automáticos. Sin código, solo lógica clara y resultados rápidos.</p>
      <span class="catalog-tag">Popular</span>
    </div>
    <div class="catalog-item reveal" style="transition-delay:0.28s">
      <div class="catalog-item-num">008</div>
      <span class="catalog-item-icon">📦</span>
      <div class="catalog-item-name">API Builder</div>
      <p class="catalog-item-desc">Crea y despliega APIs personalizadas en minutos. Documentación automática incluida.</p>
      <span class="catalog-tag">Dev</span>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonial" id="reviews">
  <div class="reveal">
    <blockquote class="testimonial-quote">
      "AddTools <em>cambió por completo</em> la manera en que mi equipo trabaja cada día."
    </blockquote>
    <div class="testimonial-source">
      <div class="testimonial-avatar">MR</div>
      <div>
        <div class="testimonial-name">María Rodríguez</div>
        <div class="testimonial-role">CTO · Startup fintech, CDMX</div>
      </div>
    </div>
  </div>
  <div class="testimonial-right reveal" style="transition-delay:0.15s">
    <div class="mini-review">
      <div class="stars">★★★★★</div>
      <p class="mini-review-text">"La integración con nuestras herramientas existentes fue cuestión de minutos. Increíble."</p>
      <div class="mini-review-author">Carlos V. · Product Manager</div>
    </div>
    <div class="mini-review">
      <div class="stars">★★★★★</div>
      <p class="mini-review-text">"El soporte es impecable. Resolvieron nuestra duda en menos de 2 horas un domingo."</p>
      <div class="mini-review-author">Laura S. · Freelance Designer</div>
    </div>
    <div class="mini-review">
      <div class="stars">★★★★★</div>
      <p class="mini-review-text">"Pasamos de 7 apps diferentes a solo AddTools. Ahorramos tiempo y dinero desde el primer mes."</p>
      <div class="mini-review-author">Andrés M. · Fundador · Agencia digital</div>
    </div>
  </div>
</section>

<!-- PRICING -->
<section class="pricing" id="pricing">
  <div class="section-header reveal">
    <span class="section-num">03 /</span>
    <h2 class="section-title">PLANES &<br>PRECIOS</h2>
  </div>
  <div class="pricing-grid">
    <div class="price-card reveal">
      <div class="price-plan">Starter</div>
      <div class="price-amount">$0</div>
      <div class="price-period">/ mes · para siempre gratis</div>
      <ul class="price-features">
        <li>5 herramientas incluidas</li>
        <li>1 usuario</li>
        <li>2 GB de almacenamiento</li>
        <li>Soporte por email</li>
      </ul>
      <a href="#" class="price-btn">Empezar gratis</a>
    </div>
    <div class="price-card featured reveal" style="transition-delay:0.1s">
      <span class="featured-badge">Más popular</span>
      <div class="price-plan">Pro</div>
      <div class="price-amount">$19</div>
      <div class="price-period">/ mes · facturado anualmente</div>
      <ul class="price-features">
        <li>Todas las herramientas</li>
        <li>Hasta 10 usuarios</li>
        <li>100 GB de almacenamiento</li>
        <li>Integraciones avanzadas</li>
        <li>Soporte prioritario 24/7</li>
        <li>API access</li>
      </ul>
      <a href="#" class="price-btn">Comenzar ahora</a>
    </div>
    <div class="price-card reveal" style="transition-delay:0.2s">
      <div class="price-plan">Enterprise</div>
      <div class="price-amount">Custom</div>
      <div class="price-period">/ mes · a medida</div>
      <ul class="price-features">
        <li>Usuarios ilimitados</li>
        <li>Almacenamiento ilimitado</li>
        <li>SLA garantizado</li>
        <li>Onboarding dedicado</li>
        <li>Seguridad avanzada (SSO)</li>
      </ul>
      <a href="#" class="price-btn">Hablar con ventas</a>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-bg"></div>
  <h2 class="section-title reveal">
    EMPIEZA A<br><span class="accent">CONSTRUIR</span><br>HOY
  </h2>
  <p class="cta-desc reveal">Sin tarjeta de crédito. Sin compromisos. Solo herramientas que funcionan desde el primer día.</p>
  <div class="cta-actions reveal">
    <a href="#" class="btn-big btn-big-primary">Crear cuenta gratis</a>
    <a href="#" class="btn-big btn-big-secondary">Ver demo →</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <a href="#" class="footer-logo">ADD<span>TOOLS</span></a>
  <ul class="footer-links">
    <li><a href="#">Producto</a></li>
    <li><a href="#">Empresa</a></li>
    <li><a href="#">Blog</a></li>
    <li><a href="#">Privacidad</a></li>
    <li><a href="#">Términos</a></li>
  </ul>
  <span class="footer-copy">© 2025 AddTools · Todos los derechos reservados</span>
</footer>

<script>
  // Scroll reveal
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Duplicate marquee for seamless loop
  const marquee = document.querySelector('.marquee');
  marquee.innerHTML += marquee.innerHTML;
</script>
</body>
</html>
