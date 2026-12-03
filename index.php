<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- SEO de base -->
  <title>Création de sites web à Valence (Drôme) | Corentin Vallet</title>
  <meta name="description" content="Sites web clé en main pour indépendants et petites entreprises à Valence et dans la Drôme/Ardèche. Design sur-mesure, livraison rapide, accompagnement de A à Z." />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://corentinvallet.fr/" />
  <link rel="stylesheet" href="nav.css">
  <!-- Favicon -->
  <link rel="icon" type="image/ico" href="Photos/Favicon_transp48.png">

  <!-- Open Graph (partage Facebook/LinkedIn) -->
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="fr_FR" />
  <meta property="og:title" content="Création de site web à Valence (Drôme) | Corentin Vallet" />
  <meta property="og:description" content="Sites web clé en main pour indépendants et petites entreprises à Valence et dans la Drôme/Ardèche." />
  <meta property="og:url" content="https://corentinvallet.fr/" />
  <meta property="og:image" content="https://corentinvallet.fr/Photos/og-image.png" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Création de site web à Valence (Drôme) | Corentin Vallet" />
  <meta name="twitter:description" content="Sites web clé en main pour indépendants et petites entreprises à Valence et dans la Drôme/Ardèche." />
  <meta name="twitter:image" content="https://corentinvallet.fr/Photos/og-image.png" />

  <!-- Polices -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,600;1,9..144,300;1,9..144,400&family=DM+Mono:wght@300;400&family=Syne:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Données structurées : activité locale -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "Corentin Vallet",
    "description": "Création de sites web clé en main pour indépendants et petites entreprises.",
    "url": "https://corentinvallet.fr/",
    "image": "https://corentinvallet.fr/Photos/og-image.png",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Valence",
      "addressRegion": "Auvergne-Rhône-Alpes",
      "addressCountry": "FR"
    },
    "areaServed": ["Valence", "Drôme", "Ardèche"],
    "priceRange": "€€"
  }
  </script>
  <style>
    /* ── TOKENS ── */
    :root {
      --bg:       #f5f2ec;
      --bg2:      #eee9df;
      --surface:  #ffffff;
      --border:   rgba(0,0,0,0.10);
      --text:     #1a1714;
      --text2:    #5a5046;
      --accent:   #a84a1e;
      --accent-hover: #8a3c18;
      --on-accent: #ffffff;
      --accent2:  #e8a97e;
      --tag-bg:   #ecdfd3;
      --tag-text: #7a3d1e;
      --hero-line:#d4c9bc;
      --nav-bg:   rgba(245,242,236,0.85);
      --card-shadow: 0 2px 24px rgba(0,0,0,0.07);
      --transition: 0.35s cubic-bezier(.4,0,.2,1);
      --forest:   #1b3a24;
      --deep:     #0f2216;
      --moss:     #2e5e3a;
      --gold-dk:  #9a7530;
      --cream:    #faf6ee;
    }
    [data-theme="dark"] {
      --bg:       #141210;
      --bg2:      #1e1b17;
      --surface:  #272320;
      --border:   rgba(255,255,255,0.09);
      --text:     #f0ebe3;
      --text2:    #9e9080;
      --accent:   #e07848;
      --accent-hover: #e8a97e;
      --on-accent: #141210;
      --accent2:  #c45c2a;
      --tag-bg:   #2e2319;
      --tag-text: #e0a070;
      --hero-line:#3a342c;
      --nav-bg:   rgba(20,18,16,0.88);
      --card-shadow: 0 2px 24px rgba(0,0,0,0.4);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }

    body {
      font-family: 'Syne', sans-serif;
      background: var(--bg);
      color: var(--text);
      overflow-x: hidden;
      transition: background var(--transition), color var(--transition);
    }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: var(--accent2); border-radius: 3px; }

    .toggle-wrap {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: 'DM Mono', monospace;
      font-size: 0.7rem;
      letter-spacing: 0.08em;
      color: var(--text2);
      text-transform: uppercase;
    }
    .toggle-btn {
      position: relative;
      width: 44px; height: 24px;
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: 12px;
      cursor: pointer;
      transition: background var(--transition);
    }
    [data-theme="dark"] .toggle-btn { background: var(--accent); }
    .toggle-btn::after {
      content: '';
      position: absolute;
      top: 3px; left: 3px;
      width: 16px; height: 16px;
      background: var(--accent);
      border-radius: 50%;
      transition: transform 0.3s cubic-bezier(.4,0,.2,1), background 0.3s;
    }
    [data-theme="dark"] .toggle-btn::after {
      transform: translateX(20px);
      background: #fff;
    }
    .sun-icon, .moon-icon { font-size: 0.95rem; }

    /* ── NAV ── */
    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 999;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 40px;
      background: var(--nav-bg);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      transition: background var(--transition);
    }
    .nav-logo {
      font-family: 'Fraunces', serif;
      font-size: 1.15rem;
      font-weight: 400;
      color: var(--text);
      letter-spacing: -0.02em;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .nav-logo-img {
      height: 32px;
      width: auto;
      display: block;
    }
    .nav-logo span { color: var(--accent); font-style: italic; }
    .nav-links {
      display: flex;
      align-items: center;
      gap: 32px;
      list-style: none;
    }
    .nav-links a {
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text2);
      text-decoration: none;
      transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--accent); }

    /* ── HERO ── */
    .hero {
      min-height: 100vh;
      padding: 160px 40px 80px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      align-items: center;
      gap: 60px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .hero-left { position: relative; }
    .hero-eyebrow {
      font-family: 'DM Mono', monospace;
      font-size: 0.72rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 22px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .hero-eyebrow::before {
      content: '';
      display: block;
      width: 32px; height: 1px;
      background: var(--accent);
    }
    .hero-title {
      font-family: 'Fraunces', serif;
      font-size: clamp(2.8rem, 5.5vw, 5rem);
      font-weight: 300;
      line-height: 1.06;
      letter-spacing: -0.03em;
      color: var(--text);
      margin-bottom: 28px;
    }
    .hero-title em {
      font-style: italic;
      color: var(--accent);
    }
    .hero-desc {
      font-size: 1.05rem;
      line-height: 1.7;
      color: var(--text2);
      max-width: 440px;
      margin-bottom: 40px;
    }
    .hero-cta {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: var(--accent);
      color: var(--on-accent);
      padding: 14px 28px;
      border-radius: 2px;
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      text-decoration: none;
      transition: background 0.2s, transform 0.2s;
    }
    .hero-cta:hover { background: var(--accent-hover); transform: translateY(-2px); }
    .hero-cta svg { width: 16px; height: 16px; }
    .hero-ctas {
      display: flex;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }
    .hero-cta-secondary {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: transparent;
      color: var(--text);
      border: 1px solid var(--border);
      padding: 13px 27px;
      border-radius: 2px;
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      text-decoration: none;
      transition: border-color 0.2s, color 0.2s, transform 0.2s;
    }
    .hero-cta-secondary:hover {
      border-color: var(--accent);
      color: var(--accent);
      transform: translateY(-2px);
    }
    .hero-cta-secondary svg { width: 16px; height: 16px; }
    .hero-right {
      position: relative;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .hero-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 4px;
      padding: 24px 28px;
      box-shadow: var(--card-shadow);
      transition: background var(--transition), border var(--transition);
    }
    .hero-card-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 8px;
    }
    .hero-card-value {
      font-family: 'Fraunces', serif;
      font-size: 1.6rem;
      font-weight: 300;
      color: var(--text);
      letter-spacing: -0.02em;
    }
    .hero-card-sub {
      font-size: 0.82rem;
      color: var(--text2);
      margin-top: 4px;
      line-height: 1.5;
    }
    .hero-cards-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    /* ── SECTION BASE ── */
    section { padding: 100px 40px; }
    .section-inner { max-width: 1200px; margin: 0 auto; }
    .section-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.7rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .section-label::before {
      content: '';
      display: block;
      width: 24px; height: 1px;
      background: var(--accent);
    }
    .section-title {
      font-family: 'Fraunces', serif;
      font-size: clamp(2rem, 3.5vw, 3rem);
      font-weight: 300;
      letter-spacing: -0.03em;
      line-height: 1.15;
      color: var(--text);
      margin-bottom: 20px;
    }
    .section-title em { font-style: italic; color: var(--accent); }
    .section-intro {
      font-size: 1rem;
      color: var(--text2);
      line-height: 1.75;
      max-width: 580px;
    }

    /* ── DIVIDER ── */
    .divider {
      border: none;
      border-top: 1px solid var(--border);
      max-width: 1200px;
      margin: 0 auto;
    }

    /* ── APPROACH ── */
    .approach { background: var(--bg2); transition: background var(--transition); }
    .approach-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2px;
      margin-top: 60px;
      background: var(--border);
    }
    .approach-item {
      background: var(--bg2);
      padding: 40px 36px;
      transition: background var(--transition);
    }
    .approach-number {
      font-family: 'Fraunces', serif;
      font-size: 3rem;
      font-weight: 300;
      color: var(--accent);
      opacity: 0.85;
      line-height: 1;
      margin-bottom: 18px;
      letter-spacing: -0.05em;
    }
    .approach-title {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 10px;
      letter-spacing: 0.01em;
    }
    .approach-text {
      font-size: 0.88rem;
      color: var(--text2);
      line-height: 1.75;
    }

    /* ── SERVICES ── */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin-top: 56px;
    }
    .service-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 4px;
      padding: 36px 36px 32px;
      position: relative;
      overflow: hidden;
      transition: background var(--transition), border var(--transition), transform 0.2s;
      cursor: default;
    }
    .service-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 3px; height: 0;
      background: var(--accent);
      transition: height 0.4s cubic-bezier(.4,0,.2,1);
    }
    .service-card:hover::before { height: 100%; }
    .service-card:hover { transform: translateY(-3px); }
    .service-icon {
      font-size: 1.8rem;
      margin-bottom: 18px;
      display: block;
    }
    .service-icon img {
      width: 48px;
      height: 48px;
      display: block;
      object-fit: contain;
    }
    .service-name {
      font-family: 'Fraunces', serif;
      font-size: 1.35rem;
      font-weight: 400;
      color: var(--text);
      margin-bottom: 10px;
      letter-spacing: -0.02em;
    }
    .service-desc {
      font-size: 0.88rem;
      color: var(--text2);
      line-height: 1.75;
      margin-bottom: 18px;
    }
    .service-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }
    .tag {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      background: var(--tag-bg);
      color: var(--tag-text);
      padding: 4px 10px;
      border-radius: 2px;
      transition: background var(--transition);
    }

    /* ── RÉALISATIONS ── */
    .portfolio { background: var(--bg2); transition: background var(--transition); }
    .portfolio-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 24px;
      margin-top: 56px;
    }
    @media (max-width: 900px) {
      .portfolio-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 560px) {
      .portfolio-grid { grid-template-columns: 1fr; }
    }
    .portfolio-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 4px;
      overflow: hidden;
      transition: background var(--transition), border var(--transition), transform 0.25s, box-shadow 0.25s;
      box-shadow: var(--card-shadow);
    }
    .portfolio-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 40px rgba(0,0,0,0.12);
    }
    .portfolio-preview {
      height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }
    .portfolio-preview .preview-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s;
    }
    .portfolio-card:hover .preview-overlay { background: rgba(0,0,0,0.45); }
    .preview-btn svg { pointer-events: none; }
    .preview-btn {
      opacity: 0;
      background: #fff;
      color: #a84a1e;
      border: none;
      padding: 10px 22px;
      font-family: 'Syne', sans-serif;
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      border-radius: 2px;
      cursor: pointer;
      transform: translateY(8px);
      transition: opacity 0.3s, transform 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .portfolio-card:hover .preview-btn {
      opacity: 1;
      transform: translateY(0);
    }
    .portfolio-preview.blue    { background: linear-gradient(135deg, #0a1628 0%, #2563b8 100%); }
    .portfolio-preview.wood    { background: linear-gradient(135deg, #3d1a0e 0%, #b85c38 100%); }
    .portfolio-preview.warm    { background: linear-gradient(135deg, #2a1200 0%, #c8792a 100%); }
    .portfolio-preview.slate   { background: linear-gradient(135deg, #1a2332 0%, #3d6080 100%); }
    .portfolio-preview.night   { background: linear-gradient(135deg, #0d0d14 0%, #3b2d6e 100%); }
    .portfolio-preview.sage    { background: linear-gradient(135deg, #0f2418 0%, #4a8c5c 100%); }
    .portfolio-preview.rose    { background: linear-gradient(135deg, #2a1020 0%, #b0446a 100%); }
    .portfolio-preview.stone   { background: linear-gradient(135deg, #1c1610 0%, #7a6a50 100%); }
    .portfolio-preview.zinc    { background: linear-gradient(135deg, #141414 0%, #505050 100%); }
    .portfolio-preview-img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: top;
      display: block;
      transition: transform 0.4s cubic-bezier(.4,0,.2,1);
    }
    .portfolio-card:hover .portfolio-preview-img { transform: scale(1.05); }
    .portfolio-body {
      padding: 24px 28px;
    }
    .portfolio-type {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 6px;
    }
    .portfolio-name {
      font-family: 'Fraunces', serif;
      font-size: 1.2rem;
      font-weight: 400;
      color: var(--text);
      margin-bottom: 8px;
      letter-spacing: -0.01em;
    }
    .portfolio-desc {
      font-size: 0.84rem;
      color: var(--text2);
      line-height: 1.65;
    }

    /* ── SECTOR TABBED CARDS ── */
    .sector-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
      margin-top: 56px;
    }
    @media (max-width: 1000px) {
      .sector-cards { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 800px) {
      .sector-cards { grid-template-columns: 1fr; }
    }

    .sector-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 6px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      transition: background var(--transition), border var(--transition), box-shadow 0.25s;
      display: flex;
      flex-direction: column;
    }
    .sector-card:hover { box-shadow: 0 8px 40px rgba(0,0,0,0.12); }

    .sector-card-header {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 20px 24px 16px;
      border-bottom: 1px solid var(--border);
    }
    .sector-card-icon { display: block; }
    .sector-card-icon img { width: 48px; height: 48px; object-fit: contain; display: block; }
    .sector-card-title {
      font-family: 'Fraunces', serif;
      font-size: 1.1rem;
      font-weight: 400;
      color: var(--text);
      letter-spacing: -0.01em;
      line-height: 1.2;
    }
    .sector-card-sub {
      font-family: 'DM Mono', monospace;
      font-size: 0.62rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text2);
      margin-top: 3px;
    }

    /* Tab bar */
    .tab-bar {
      display: flex;
      gap: 0;
      padding: 0 24px;
      border-bottom: 1px solid var(--border);
      background: var(--bg2);
    }
    .tab-btn {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 10px 16px;
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text2);
      background: none;
      border: none;
      border-bottom: 2px solid transparent;
      cursor: pointer;
      transition: color 0.2s, border-color 0.2s;
      position: relative;
      margin-bottom: -1px;
    }
    .tab-btn:hover { color: var(--accent); }
    .tab-btn.active {
      color: var(--accent);
      border-bottom-color: var(--accent);
      background: var(--surface);
    }
    .tab-admin-dot {
      width: 5px; height: 5px;
      background: var(--accent);
      border-radius: 50%;
      display: inline-block;
      margin-left: 2px;
      opacity: 0.7;
    }

    /* Tab panels */
    .tab-panel { display: none; flex-direction: column; flex: 1; }
    .tab-panel.active { display: flex; flex-direction: column; }

    .tab-preview {
      height: 190px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      cursor: pointer;
      flex-shrink: 0;
    }
    .tab-preview-emoji {
      font-size: 3.5rem;
      opacity: 0.2;
      position: absolute;
    }
    .tab-preview .preview-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s;
      pointer-events: none;
    }
    .tab-preview .preview-overlay .preview-btn {
      pointer-events: auto;
    }
    .sector-card:hover .tab-preview .preview-overlay { background: rgba(0,0,0,0.45); }
    .sector-card:hover #zinc-vitrine .preview-overlay,
    .sector-card:hover #zinc-admin .preview-overlay,
    .sector-card:hover #macon-vitrine .preview-overlay,
    .sector-card:hover #macon-admin .preview-overlay,
    .sector-card:hover #ferret-vitrine .preview-overlay,
    .sector-card:hover #immo-vitrine .preview-overlay { background: rgba(255,255,255,0.18); }
    .sector-card:hover .preview-btn { opacity: 1; transform: translateY(0); }

    .tab-body {
      padding: 18px 24px 22px;
    }
    .tab-desc {
      font-size: 0.84rem;
      color: var(--text2);
      line-height: 1.7;
    }
    .sector-preview-link {
      text-decoration: none;
      color: inherit;
    }
    .sector-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 14px;
      font-family: 'DM Mono', monospace;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--accent);
      text-decoration: none;
      transition: gap 0.2s, color 0.2s;
    }
    .sector-link:hover { gap: 12px; color: var(--accent-hover); }

    /* ── MODAL ── */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.75);
      z-index: 2000;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s;
      backdrop-filter: blur(4px);
    }
    .modal-overlay.open {
      opacity: 1;
      pointer-events: all;
    }
    .modal-box {
      background: var(--bg);
      border-radius: 4px;
      width: 92vw;
      max-width: 1100px;
      height: 85vh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      transform: scale(0.97) translateY(10px);
      transition: transform 0.3s;
      box-shadow: 0 20px 80px rgba(0,0,0,0.35);
    }
    .modal-overlay.open .modal-box {
      transform: scale(1) translateY(0);
    }
    .modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
      border-bottom: 1px solid var(--border);
      background: var(--surface);
      flex-shrink: 0;
    }
    .modal-title {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--text2);
      letter-spacing: 0.04em;
    }
    .modal-close {
      background: none;
      border: none;
      cursor: pointer;
      font-size: 1.4rem;
      color: var(--text2);
      line-height: 1;
      padding: 4px 8px;
      transition: color 0.2s;
    }
    .modal-close:hover { color: var(--accent); }
    .modal-iframe {
      flex: 1;
      border: none;
      width: 100%;
    }

    /* ── ABOUT / PROFIL ── */
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: 80px;
      align-items: start;
      margin-top: 56px;
    }
    .about-sidebar {
      position: sticky;
      top: 120px;
    }
    .about-avatar {
      width: 100%;
      aspect-ratio: 3/4;
      background-image: url('Photos/Photo.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      border-radius: 2px;
      border-bottom : none;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 5rem;
    }
    
    .about-name {
      font-family: 'Fraunces', serif;
      font-size: 1.4rem;
      font-weight: 400;
      letter-spacing: -0.02em;
      color: var(--text);
      margin-bottom: 4px;
    }
    .about-role {
      font-size: 0.82rem;
      color: var(--text2);
      margin-bottom: 18px;
    }
    .about-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      background: var(--tag-bg);
      color: var(--tag-text);
      padding: 5px 12px;
      border-radius: 2px;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }
    .about-content { display: flex; flex-direction: column; gap: 32px; }
    .about-block-title {
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 12px;
    }
    .about-text {
      font-size: 0.95rem;
      color: var(--text2);
      line-height: 1.8;
    }
    .about-text + .about-text { margin-top: 14px; }
    .skills-list {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 4px;
    }

    /* ── CONTACT ── */
    .contact { background: var(--bg2); transition: background var(--transition); }
    .contact-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
      margin-top: 56px;
    }
    .contact-left .section-title { margin-bottom: 16px; }
    .contact-left p {
      font-size: 0.95rem;
      color: var(--text2);
      line-height: 1.8;
      margin-bottom: 32px;
    }
    .contact-link {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px 0;
      border-bottom: 1px solid var(--border);
      text-decoration: none;
      color: var(--text);
      transition: color 0.2s, gap 0.2s;
    }
    .contact-link:hover { color: var(--accent); gap: 20px; }
    .contact-link-icon { font-size: 1.1rem; }
    .contact-link-text { font-size: 0.9rem; font-weight: 500; }
    .contact-form {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 4px;
      padding: 36px;
      box-shadow: var(--card-shadow);
      transition: background var(--transition), border var(--transition);
    }
    .form-group { margin-bottom: 20px; }
    .form-label {
      display: block;
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text2);
      margin-bottom: 6px;
    }
    .form-input, .form-textarea {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 2px;
      padding: 12px 14px;
      font-family: 'Syne', sans-serif;
      font-size: 0.9rem;
      color: var(--text);
      transition: border 0.2s, background var(--transition), color var(--transition);
      outline: none;
    }
    .form-input:focus, .form-textarea:focus { border-color: var(--accent); }
    .form-textarea { resize: vertical; min-height: 110px; }
    .form-select {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 2px;
      padding: 12px 14px;
      font-family: 'Syne', sans-serif;
      font-size: 0.9rem;
      color: var(--text);
      cursor: pointer;
      outline: none;
      transition: border 0.2s, background var(--transition), color var(--transition);
      appearance: none;
    }
    .form-select:focus { border-color: var(--accent); }
    .form-btn {
      width: 100%;
      background: var(--accent);
      color: var(--on-accent);
      border: none;
      padding: 14px;
      border-radius: 2px;
      font-family: 'Syne', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.2s;
    }
    .form-btn:hover { background: var(--accent-hover); }

    /* ── FOOTER ── */
    footer {
      padding: 40px;
      border-top: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
      flex-wrap: wrap;
      gap: 16px;
    }
    .footer-logo {
      font-family: 'Fraunces', serif;
      font-size: 1rem;
      font-weight: 400;
      color: var(--text2);
    }
    .footer-logo span { color: var(--accent); font-style: italic; }
    .footer-copy {
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      color: var(--text2);
      letter-spacing: 0.04em;
    }

    /* ── ANIMATIONS ── */
    .fade-up {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .fade-up.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .fade-up:nth-child(2) { transition-delay: 0.1s; }
    .fade-up:nth-child(3) { transition-delay: 0.2s; }
    .fade-up:nth-child(4) { transition-delay: 0.3s; }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      .hero { grid-template-columns: 1fr; padding-top: 100px; }
      .hero-right { display: none; }
      .approach-grid { grid-template-columns: 1fr; }
      .services-grid { grid-template-columns: 1fr; }
      .about-grid { grid-template-columns: 1fr; }
      .about-sidebar { position: static; }
      .contact-inner { grid-template-columns: 1fr; }
      nav { padding: 14px 20px; }
      .nav-links { gap: 18px; }
      section { padding: 70px 24px; }
      footer { padding: 32px 24px; }
    }/* ── BURGER (caché sur desktop) ── */
    .nav-burger {
      display: none;
      flex-direction: column;
      justify-content: center;
      gap: 5px;
      width: 32px;
      height: 32px;
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
    }
    .nav-burger span {
      display: block;
      width: 100%;
      height: 2px;
      background: var(--text);
      transition: transform 0.3s ease, opacity 0.3s ease;
    }
    .nav-burger[aria-expanded="true"] span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .nav-burger[aria-expanded="true"] span:nth-child(2) { opacity: 0; }
    .nav-burger[aria-expanded="true"] span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    @media (max-width: 900px) {
      .nav-burger { display: flex; }
      .nav-links {
        position: fixed;
        top: 60px; /* hauteur theme-bar + nav, ajuste si besoin */
        left: 0;
        right: 0;
        flex-direction: column;
        gap: 0;
        background: var(--nav-bg);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s ease;
      }
      .nav-links.open {
        max-height: 400px;
      }
      .nav-links li {
        width: 100%;
        text-align: center;
      }
      .nav-links a {
        display: block;
        padding: 16px 24px;
      }
    }
  </style>
</head>
<body>
<svg style="display: none;">
  <symbol id="cle-molette" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
    <rect x="1" y="1" width="14" height="14" rx="1"/>
    <path d="M4 5h8M4 8h5"/>
  </symbol>
  <symbol id="admin-dashboard" viewBox="0 0 320 190">
    <!-- Fond -->
    <rect width="320" height="190" fill="#12141a"/>
    <!-- Barre de nav top -->
    <rect width="320" height="28" fill="#1a1d26"/>
    <circle cx="16" cy="14" r="4" fill="#e05252" opacity="0.8"/>
    <circle cx="30" cy="14" r="4" fill="#e0a852" opacity="0.8"/>
    <circle cx="44" cy="14" r="4" fill="#52c278" opacity="0.8"/>
    <rect x="70" y="10" width="60" height="8" rx="2" fill="#2a2f3d"/>
    <rect x="240" y="9" width="24" height="10" rx="2" fill="#3a4060" opacity="0.8"/>
    <circle cx="305" cy="14" r="7" fill="#2a2f3d"/>
    <!-- Sidebar -->
    <rect x="0" y="28" width="52" height="162" fill="#161820"/>
    <rect x="8" y="40" width="36" height="6" rx="2" fill="#2a2f3d"/>
    <rect x="8" y="54" width="36" height="6" rx="2" fill="#4a6cf7" opacity="0.8"/>
    <rect x="8" y="68" width="36" height="6" rx="2" fill="#2a2f3d"/>
    <rect x="8" y="82" width="36" height="6" rx="2" fill="#2a2f3d"/>
    <rect x="8" y="96" width="36" height="6" rx="2" fill="#2a2f3d"/>
    <!-- Zone contenu principale -->
    <!-- Stat cards ligne 1 -->
    <rect x="62" y="36" width="60" height="36" rx="3" fill="#1e2130"/>
    <rect x="130" y="36" width="60" height="36" rx="3" fill="#1e2130"/>
    <rect x="198" y="36" width="60" height="36" rx="3" fill="#1e2130"/>
    <rect x="266" y="36" width="46" height="36" rx="3" fill="#1e2130"/>
    <!-- Valeurs stat -->
    <rect x="70" y="44" width="24" height="4" rx="1" fill="#3a4060" opacity="0.7"/>
    <rect x="70" y="54" width="36" height="8" rx="2" fill="#4a6cf7" opacity="0.6"/>
    <rect x="138" y="44" width="24" height="4" rx="1" fill="#3a4060" opacity="0.7"/>
    <rect x="138" y="54" width="36" height="8" rx="2" fill="#52c278" opacity="0.6"/>
    <rect x="206" y="44" width="24" height="4" rx="1" fill="#3a4060" opacity="0.7"/>
    <rect x="206" y="54" width="36" height="8" rx="2" fill="#e0a852" opacity="0.6"/>
    <rect x="274" y="44" width="24" height="4" rx="1" fill="#3a4060" opacity="0.7"/>
    <rect x="274" y="54" width="28" height="8" rx="2" fill="#e05252" opacity="0.5"/>
    <!-- Graphique en barres -->
    <rect x="62" y="82" width="160" height="82" rx="3" fill="#1e2130"/>
    <rect x="70" y="90" width="50" height="4" rx="1" fill="#3a4060" opacity="0.7"/>
    <!-- Barres -->
    <rect x="72" y="138" width="12" height="22" rx="1" fill="#4a6cf7" opacity="0.5"/>
    <rect x="90" y="126" width="12" height="34" rx="1" fill="#4a6cf7" opacity="0.6"/>
    <rect x="108" y="118" width="12" height="42" rx="1" fill="#4a6cf7" opacity="0.7"/>
    <rect x="126" y="130" width="12" height="30" rx="1" fill="#4a6cf7" opacity="0.6"/>
    <rect x="144" y="110" width="12" height="50" rx="1" fill="#4a6cf7" opacity="0.8"/>
    <rect x="162" y="122" width="12" height="38" rx="1" fill="#4a6cf7" opacity="0.65"/>
    <rect x="180" y="132" width="12" height="28" rx="1" fill="#4a6cf7" opacity="0.5"/>
    <!-- Ligne base graphique -->
    <line x1="68" y1="160" x2="212" y2="160" stroke="#2a2f3d" stroke-width="0.8"/>
    <!-- Tableau liste -->
    <rect x="230" y="82" width="82" height="82" rx="3" fill="#1e2130"/>
    <rect x="238" y="90" width="40" height="4" rx="1" fill="#3a4060" opacity="0.7"/>
    <line x1="230" y1="100" x2="312" y2="100" stroke="#2a2f3d" stroke-width="0.6"/>
    <rect x="238" y="106" width="64" height="3" rx="1" fill="#2a2f3d"/>
    <rect x="290" y="105" width="14" height="5" rx="1" fill="#52c278" opacity="0.5"/>
    <line x1="230" y1="116" x2="312" y2="116" stroke="#2a2f3d" stroke-width="0.6"/>
    <rect x="238" y="122" width="50" height="3" rx="1" fill="#2a2f3d"/>
    <rect x="290" y="121" width="14" height="5" rx="1" fill="#e0a852" opacity="0.5"/>
    <line x1="230" y1="132" x2="312" y2="132" stroke="#2a2f3d" stroke-width="0.6"/>
    <rect x="238" y="138" width="58" height="3" rx="1" fill="#2a2f3d"/>
    <rect x="290" y="137" width="14" height="5" rx="1" fill="#52c278" opacity="0.5"/>
    <line x1="230" y1="148" x2="312" y2="148" stroke="#2a2f3d" stroke-width="0.6"/>
    <rect x="238" y="154" width="44" height="3" rx="1" fill="#2a2f3d"/>
    <rect x="290" y="153" width="14" height="5" rx="1" fill="#e05252" opacity="0.4"/>
  </symbol>
</svg>


<svg style="display: none;" xmlns="http://www.w3.org/2000/svg">
  <symbol id="icon-click" viewBox="0 0 100 100">
    <g stroke="none">
      
      <circle cx="50" cy="50" r="15" fill="#CD5426" opacity="0.5">
        <animate attributeName="opacity"
                 from="0.6" to="0"
                 dur="1.5s"
                 begin="0s"
                 repeatCount="indefinite" />
        <animate attributeName="r"
                 from="15" to="35"
                 dur="1.5s"
                 begin="0s"
                 repeatCount="indefinite" />
      </circle>

      <circle cx="50" cy="50" r="8" fill="#CD5426" />

      <path d="M60,60 L75,90 L82,87 L75,70 L90,70 Z" 
            fill="#CD5426"
            transform="rotate(-15 60 60) translate(-5, -5)">
        <animateTransform attributeName="transform"
                          attributeType="XML"
                          type="translate"
                          from="-5 -5" to="0 0"
                          dur="0.5s"
                          begin="0s"
                          repeatCount="1"
                          fill="freeze"
                          calcMode="spline"
                          keySplines="0.42 0 0.58 1" />
      </path>
    </g>
  </symbol>
</svg>
<?php $home = true; include __DIR__ . '/inc/nav.php'; ?>
<main>
<!-- HERO -->
<div class="hero">
  <div class="hero-left">
    <div class="hero-eyebrow" id="hero-eyebrow">Concepteur de sites web</div>
    <h1 class="hero-title">
      <span id="hero-title1">Votre site web</span><br>
      <em id="hero-title2">clé en main</em><br>
      <span id="hero-title3">à Valence</span>
    </h1>
    <p class="hero-desc" id="hero-desc">Je conçois des sites clé en main à Valence pour les artistes, commerçants et artisans — avec une vraie réflexion sur votre communication, pas seulement du code.</p>
    <div class="hero-ctas">
      <a href="#contact" class="hero-cta">
        <span id="hero-cta-text"></span>
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
      </a>
      <a href="#projets-clients" class="hero-cta-secondary">
        Réalisations
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
      </a>
    </div>
  </div>

  <div class="hero-right">
    <div class="hero-card">
      <div class="hero-card-label" id="hero-c1-label"></div>
      <div class="hero-card-value" id="hero-c1-value"></div>
      <div class="hero-card-sub" id="hero-c1-sub"></div>
    </div>
    <div class="hero-cards-row">
      <div class="hero-card">
        <div class="hero-card-label" id="hero-c2-label"></div>
        <div class="hero-card-value" id="hero-c2-value"></div>
        <div class="hero-card-sub" id="hero-c2-sub"></div>
      </div>
      <div class="hero-card">
        <div class="hero-card-label" id="hero-c3-label"></div>
        <div class="hero-card-value" id="hero-c3-value"></div>
        <div class="hero-card-sub" id="hero-c3-sub"></div>
      </div>
    </div>
    <div class="hero-card">
      <div class="hero-card-label" id="hero-c4-label"></div>
      <div class="hero-card-value" id="hero-c4-value"></div>
      <div class="hero-card-sub" id="hero-c4-sub"></div>
    </div>
  </div>
</div>

<!-- APPROCHE -->
<section id="approche" class="approach">
  <div class="section-inner">
    <div class="section-label" id="approche-label"></div>
    <h2 class="section-title"><span id="approche-title1"></span> <em id="approche-title2"></em>.</h2>
    <p class="section-intro" id="approche-intro"></p>

    <div class="approach-grid">
      <div class="approach-item fade-up">
        <div class="approach-number">01</div>
        <div class="approach-title" id="approche-step1-title"></div>
        <p class="approach-text" id="approche-step1-desc"></p>
      </div>
      <div class="approach-item fade-up">
        <div class="approach-number">02</div>
        <div class="approach-title" id="approche-step2-title"></div>
        <p class="approach-text" id="approche-step2-desc"></p>
      </div>
      <div class="approach-item fade-up">
        <div class="approach-number">03</div>
        <div class="approach-title" id="approche-step3-title"></div>
        <p class="approach-text" id="approche-step3-desc"></p>
      </div>
    </div>
  </div>
</section>

<hr class="divider" />

<!-- SERVICES -->
<section id="services">
  <div class="section-inner">
    <div class="section-label">Ce que je propose</div>
    <h2 class="section-title">Des <em>prestations claires</em>,<br>sans jargon technique.</h2>

    <div class="services-grid">
      <div class="service-card fade-up">
        <span class="service-icon" id="svc1-icon"></span>
        <div class="service-name" id="svc1-name"></div>
        <p class="service-desc" id="svc1-desc"></p>
        <div class="service-tags" id="svc1-tags"></div>
      </div>

      <div class="service-card fade-up">
        <span class="service-icon" id="svc2-icon"></span>
        <div class="service-name" id="svc2-name"></div>
        <p class="service-desc" id="svc2-desc"></p>
        <div class="service-tags" id="svc2-tags"></div>
      </div>

      <div class="service-card fade-up">
        <span class="service-icon" id="svc3-icon"></span>
        <div class="service-name" id="svc3-name"></div>
        <p class="service-desc" id="svc3-desc"></p>
        <div class="service-tags" id="svc3-tags"></div>
      </div>

      <div class="service-card fade-up">
        <span class="service-icon" id="svc4-icon"></span>
        <div class="service-name" id="svc4-name"></div>
        <p class="service-desc" id="svc4-desc"></p>
        <div class="service-tags" id="svc4-tags"></div>
      </div>
    </div>
  </div>
</section>

<!-- RÉALISATIONS CLIENTS (vrais projets livrés) -->
<section id="projets-clients" class="portfolio">
  <div class="section-inner">
    <div class="section-label fade-up">Réalisations clients</div>
    <h2 class="section-title fade-up">Des projets <em>livrés</em><br>pour de vrais clients.</h2>
    <p class="section-intro fade-up">Voici un aperçu de sites que j'ai conçus et mis en ligne. Cliquez sur un aperçu pour découvrir le site final.</p>

    <div class="portfolio-grid">
      <div class="portfolio-card fade-up">
        <a href="realisation-francisferret.php" class="portfolio-preview" aria-label="Voir la réalisation pour Francis Ferret">
          <img src="Photos/Realisations/francis-ferret.jpg" alt="Site de Francis Ferret, sculpteur sur bois" class="portfolio-preview-img">
          <div class="preview-overlay">
            <span class="preview-btn">
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
              Voir la réalisation
            </span>
          </div>
        </a>
        <div class="portfolio-body">
          <div class="portfolio-type">Artisan d'art · Sculpteur sur bois</div>
          <div class="portfolio-name">Francis Ferret</div>
          <p class="portfolio-desc">Site vitrine pour un sculpteur sur bois formé à Moirans-en-Montagne : portrait, savoir-faire, galerie d'œuvres, agenda d'événements et prise de contact — pensé pour mettre en valeur un travail d'artisanat d'art.</p>
        </div>
      </div>

      <div class="portfolio-card fade-up">
        <a href="realisation-libellules.php" class="portfolio-preview" aria-label="Voir la réalisation pour l'Abri des Libellules">
          <img src="Photos/Realisations/libellules.png" alt="Site de l'Abri des Libellules, éco gîte" class="portfolio-preview-img">
          <div class="preview-overlay">
            <span class="preview-btn">
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
              Voir la réalisation
            </span>
          </div>
        </a>
        <div class="portfolio-body">
          <div class="portfolio-type">Éco gîte · Ardèche</div>
          <div class="portfolio-name">L'abri des Libellules</div>
          <p class="portfolio-desc">Un site pour mettre en évidence l'intégration du gîte dans son environnement. Galerie, infos pratiques, règlement intérieur.</p>
        </div>
      </div>
      <div class="portfolio-card fade-up">
        <a href="realisation-betaconstruction.php" class="portfolio-preview" aria-label="Voir la réalisation pour B&A Construction">
          <img src="Photos/Realisations/ba-identite.png" alt="Site de B&A Construction, maçonnerie générale" class="portfolio-preview-img">
          <div class="preview-overlay">
            <span class="preview-btn">
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
              Voir la réalisation
            </span>
          </div>
        </a>
        <div class="portfolio-body">
          <div class="portfolio-type">Maçon · Drôme</div>
          <div class="portfolio-name">B&A Construction</div>
          <p class="portfolio-desc">Un site pour mettre en avant les prestations de qualité d'un maçon, sans pour autant oublier les ouvrages traditionnels.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<hr class="divider" />

<!-- DÉMONSTRATIONS -->
<section id="realisations" class="portfolio">
  <div class="section-inner">
    <div class="section-label">Exemples de réalisations</div>
    <h2 class="section-title">Ce que je peux <em>concevoir</em><br>pour votre secteur.</h2>
        <p class="section-intro">Ces démos illustrent ce que je conçois pour chaque secteur — site vitrine et espace d'administration inclus. Cliquez sur une démo pour explorer le projet complet.</p>
      <div class="sector-cards">
      <!-- ══ RESTAURATEURS ══ -->
      <div class="sector-card fade-up">
        <div class="sector-card-header">
          <span class="sector-card-icon"><img src="Photos/restaurant.png" alt=""></span>
          <div>
            <div class="sector-card-title">Restaurateurs</div>
            <div class="sector-card-sub">Le Zinc — Bistrot parisien</div>
          </div>
        </div>

        <a href="demo/demo-zinc.php" class="tab-preview night sector-preview-link" aria-label="Voir la démo Le Zinc">
          <svg viewBox="0 0 320 190" width="100%" height="100%" style="position:absolute;inset:0;" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="190" fill="#0e0e0e"/>
            <line x1="24" y1="38" x2="296" y2="38" stroke="#c8a96e" stroke-width="0.5" opacity="0.5"/>
            <text x="160" y="82" text-anchor="middle" font-family="Georgia, serif" font-size="34" font-weight="400" fill="#f0ebe3" letter-spacing="6">LE ZINC</text>
            <line x1="120" y1="95" x2="200" y2="95" stroke="#c8a96e" stroke-width="0.8"/>
            <text x="160" y="115" text-anchor="middle" font-family="Georgia, serif" font-size="10" fill="#c8a96e" letter-spacing="3">BISTROT PARISIEN</text>
            <text x="160" y="138" text-anchor="middle" font-family="sans-serif" font-size="8" fill="#6b6460" letter-spacing="1">12 rue de la Roquette · Paris 11e</text>
            <line x1="24" y1="155" x2="296" y2="155" stroke="#c8a96e" stroke-width="0.5" opacity="0.5"/>
            <circle cx="24" cy="38" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="296" cy="38" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="24" cy="155" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="296" cy="155" r="2" fill="#c8a96e" opacity="0.5"/>
          </svg>
          <div class="preview-overlay">
            <span class="preview-btn">
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
              Voir la démo
            </span>
          </div>
        </a>

        <div class="tab-body">
          <p class="tab-desc">Identité visuelle forte, carte du jour mise en avant, réservation intégrée côté client ; mise à jour de la carte, gestion des réservations et suivi des avis côté admin. Atmosphère conviviale et authentique, pensée pour donner envie de pousser la porte.</p>
          <a href="demo/demo-zinc.php" class="sector-link" aria-label="Découvrir la démo complète Le Zinc">
            Découvrir la démo complète
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
          </a>
        </div>
      </div>

      <!-- ══ ARTISANS ══ -->
      <div class="sector-card fade-up">
        <div class="sector-card-header">
          <span class="sector-card-icon"><img src="Photos/macon.png" alt=""></span>
          <div>
            <div class="sector-card-title">Artisans</div>
            <div class="sector-card-sub">Pierrard Maçonnerie</div>
          </div>
        </div>

        <a href="demo/demo-pierrard.php" class="tab-preview stone sector-preview-link" aria-label="Voir la démo Pierrard Maçonnerie">
          <svg viewBox="0 0 320 190" width="100%" height="100%" style="position:absolute;inset:0;" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="190" fill="#ECE4D1"/>
            <line x1="24" y1="38" x2="296" y2="38" stroke="#c8a96e" stroke-width="0.5" opacity="0.5"/>
            <text x="160" y="82" text-anchor="middle" font-family="Georgia, serif" font-size="34" font-weight="400" fill="#6E552A" letter-spacing="6">PIERRARD</text>
            <line x1="120" y1="95" x2="200" y2="95" stroke="#c8a96e" stroke-width="0.8"/>
            <text x="160" y="115" text-anchor="middle" font-family="Georgia, serif" font-size="10" fill="#C4AD82" letter-spacing="3">MACONNERIE</text>
            <text x="160" y="138" text-anchor="middle" font-family="sans-serif" font-size="8" fill="#C4AD82" letter-spacing="1">Artisan · Depuis 1987 · Saint-Étienne</text>
            <line x1="24" y1="155" x2="296" y2="155" stroke="#c8a96e" stroke-width="0.5" opacity="0.5"/>
            <circle cx="24" cy="38" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="296" cy="38" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="24" cy="155" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="296" cy="155" r="2" fill="#c8a96e" opacity="0.5"/>
          </svg>
          <div class="preview-overlay">
            <span class="preview-btn">
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
              Voir la démo
            </span>
          </div>
        </a>

        <div class="tab-body">
          <p class="tab-desc">Galerie de chantiers, devis en ligne, témoignages clients et labels mis en avant côté client ; ajout de réalisations, suivi des demandes de devis et mise à jour des services côté admin. Un site qui inspire confiance avant même le premier appel.</p>
          <a href="demo/demo-pierrard.php" class="sector-link" aria-label="Découvrir la démo complète Pierrard Maçonnerie">
            Découvrir la démo complète
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
          </a>
        </div>
      </div>

      <!-- ══ COMMERCES ══ -->
      <div class="sector-card fade-up">
        <div class="sector-card-header">
          <span class="sector-card-icon"><img src="Photos/commerce.png" alt=""></span>
          <div>
            <div class="sector-card-title">Commerces</div>
            <div class="sector-card-sub">TerraLoc — Location de matériel</div>
          </div>
        </div>

        <a href="demo/demo-terraloc.php" class="tab-preview sage sector-preview-link" aria-label="Voir la démo TerraLoc">
          <svg viewBox="0 0 320 190" width="100%" height="100%" style="position:absolute;inset:0;" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="190" fill="#1b3a24"/>
            <line x1="24" y1="38" x2="296" y2="38" stroke="#c8a96e" stroke-width="0.5" opacity="0.5"/>
            <text x="160" y="82" text-anchor="middle" font-family="Georgia, serif" font-size="24" font-weight="400" fill="#9a7530" letter-spacing="6">TERRALOC</text>
            <line x1="120" y1="95" x2="200" y2="95" stroke="#e0c472" stroke-width="0.8"/>
            <text x="160" y="115" text-anchor="middle" font-family="Georgia, serif" font-size="10" fill="#e0c472" letter-spacing="3">LOCATION DE MATERIEL</text>
            <text x="160" y="138" text-anchor="middle" font-family="sans-serif" font-size="8" fill="#9a7530" letter-spacing="1">Drôme · Ardèche</text>
            <line x1="24" y1="155" x2="296" y2="155" stroke="#e0c472" stroke-width="0.5" opacity="0.5"/>
            <circle cx="24" cy="38" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="296" cy="38" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="24" cy="155" r="2" fill="#c8a96e" opacity="0.5"/>
            <circle cx="296" cy="155" r="2" fill="#c8a96e" opacity="0.5"/>
          </svg>
          <div class="preview-overlay">
            <span class="preview-btn">
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="1" width="14" height="14" rx="1"/><path d="M5 8h6M8 5l3 3-3 3"/></svg>
              Voir la démo
            </span>
          </div>
        </a>

        <div class="tab-body">
          <p class="tab-desc">Catalogue de location filtrable, avis clients, formulaire de réservation côté client ; gestion du catalogue, des photos et des avis côté admin. Un site conçu pour simplifier la prise de contact.</p>
          <a href="demo/demo-terraloc.php" class="sector-link" aria-label="Découvrir la démo complète TerraLoc">
            Découvrir la démo complète
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROFIL -->
<section id="profil">
  <div class="section-inner">
    <div class="section-label">Qui suis-je</div>
    <h2 class="section-title">Un profil <em>concret</em>,<br>un vrai avantage pour vous.</h2>

    <div class="about-grid">
      <div class="about-sidebar">
        
        <div class="about-avatar"></div>
        <div class="about-name" id="display-name"></div>
        <div class="about-role">Indépendant · né en 1992</div>
        <br>
        <span class="about-badge">🎓 Diplômé INSA</span>
      </div>

      <div class="about-content">
        <div>
          <div class="about-block-title">Parcours</div>
          <p class="about-text">
            Ingénieur de formation (INSA, promotion 2015), je travaille en avant-ventes dans l'informatique depuis bientôt 10 ans. J'ai ainsi appris à comprendre mes clients, à me projeter dans leur activité et leurs besoins.
          </p>
          <p class="about-text">
            Mon rôle est à la fois de garantir une base technique solide et fiable, tout en présentant simplement des fonctionnalités à des publics peu formés à l'informatique.
          </p>
          <p class="about-text">
            J'applique ces compétences à la création de sites web. Je prends en charge toute la partie technique, pour permettre à mes clients de ne parler que de résultats et du message qu'ils veulent porter.
          </p>
        </div>

        <div>
          <div class="about-block-title">Ce qui me différencie</div>
          <p class="about-text">
            Je ne vends pas des heures de travail, je vends un résultat. Un site robuste, support à votre communication, qui vous aide à trouver des clients. Les conditions tarifaires sont claires, et fixées avant engagement.
          </p>
          <p class="about-text">
            Je ne me contente pas de concevoir un site, je m'appuie sur mon expérience avant-ventes pour vous aider à trouver votre angle pour vous adresser à votre public. Je ne fais pas qu'exécuter votre demande, je vous fais aussi des propositions pour structurer ensemble votre message.
          </p>
        </div>

        <div>
          <div class="about-block-title">Compétences</div>
          <div class="skills-list">
            <span class="tag">HTML / CSS / JS</span>
            <span class="tag">Design UI/UX</span>
            <span class="tag">Référencement local</span>
            <span class="tag">Rédaction web</span>
            <span class="tag">Stratégie de contenu</span>
            <span class="tag">Hébergement</span>
            <span class="tag">Identité visuelle</span>
            <span class="tag">Accompagnement client</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="contact">
  <div class="section-inner">
    <div class="contact-inner">
      <div class="contact-left">
        <div class="section-label" id="contact-label"></div>
        <h2 class="section-title"><span id="contact-title1"></span> <em id="contact-title2"></em></h2>
        <p id="contact-intro"></p>
        <a href="mailto:contact@corentinvallet.fr" class="contact-link" id="contact-email">
          <span class="contact-link-icon">✉️</span>
          <span class="contact-link-text">contact@corentinvallet.fr</span>
        </a>
        <a href="tel:+33663694008" class="contact-link" id="contact-tel">
          <span class="contact-link-icon">📞</span>
          <span class="contact-link-text">06 63 69 40 08</span>
        </a>
      </div>

      <div class="contact-form" id="contact-form-wrap">
        <div class="form-group">
          <label class="form-label" for="f-name">Votre nom</label>
          <input type="text" name="name" id="f-name" class="form-input" placeholder="Marie Dupont" required />
        </div>
        <div class="form-group">
          <label class="form-label" for="f-email">Email</label>
          <input type="email" name="email" id="f-email" class="form-input" placeholder="marie@exemple.fr" required />
        </div>
        <div class="form-group">
          <label class="form-label" for="f-activite">Votre activité</label>
          <select name="activite" id="f-activite" class="form-select">
            <option value="">Choisissez…</option>
            <option>Artiste / Créatif</option>
            <option>Artisan</option>
            <option>Commerçant</option>
            <option>Profession libérale</option>
            <option>Autre indépendant</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="f-message">Votre message</label>
          <textarea name="message" id="f-message" class="form-textarea" placeholder="Parlez-moi de votre projet, de ce que vous faites, de vos besoins…" required></textarea>
        </div>
        <button class="form-btn" id="form-submit-btn" type="button" onclick="submitForm()">Envoyer le message →</button>
        <p id="form-success" style="display:none;margin-top:14px;color:var(--green,#2a7a4b);font-family:'DM Mono',monospace;font-size:0.78rem;letter-spacing:0.04em;">✓ Message envoyé ! Je vous réponds très vite.</p>
        <p id="form-error" style="display:none;margin-top:14px;color:#c0392b;font-family:'DM Mono',monospace;font-size:0.78rem;letter-spacing:0.04em;">✗ Une erreur est survenue, veuillez réessayer.</p>
      </div>
    </div>
  </div>
</section>

</main>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">Corentin <span>Vallet</span></div>
  <div class="footer-copy" id="footer-copy"></div>
</footer>

<!-- MODAL IFRAME -->
<div class="modal-overlay" id="previewModal">
  <div class="modal-box">
    <div class="modal-header">
      <span class="modal-title" id="modalTitle">Aperçu</span>
      <button class="modal-close" onclick="closeModal()" aria-label="Fermer">✕</button>
    </div>
    <iframe class="modal-iframe" id="modalFrame" src="" title="Aperçu du site"></iframe>
  </div>
</div>

<script>
  /* ── Applique le contenu (content.json) au DOM ── */
  function applyData(data) {
    const set    = (id, val) => { const el = document.getElementById(id); if (el && val !== undefined) el.textContent = val; };
    const setHtml = (id, val) => { const el = document.getElementById(id); if (el && val) el.innerHTML = val; };

    /* — Hero — */
    set('hero-eyebrow',  data.hero_eyebrow);
    set('hero-title1',   data.hero_title1);
    set('hero-title2',   data.hero_title2);
    set('hero-title3',   data.hero_title3);
    set('hero-desc',     data.hero_desc);
    set('hero-cta-text', data.hero_cta);

    /* — Hero cards — */
    set('hero-c1-label', data.hero_c1_label); set('hero-c1-value', data.hero_c1_value); set('hero-c1-sub', data.hero_c1_sub);
    set('hero-c2-label', data.hero_c2_label); set('hero-c2-value', data.hero_c2_value); set('hero-c2-sub', data.hero_c2_sub);
    set('hero-c3-label', data.hero_c3_label); set('hero-c3-value', data.hero_c3_value); set('hero-c3-sub', data.hero_c3_sub);
    set('hero-c4-label', data.hero_c4_label); set('hero-c4-value', data.hero_c4_value); set('hero-c4-sub', data.hero_c4_sub);

    /* — Approche — */
    set('approche-label',       data.approche_label);
    set('approche-title1',      data.approche_title1);
    set('approche-title2',      data.approche_title2);
    set('approche-intro',       data.approche_intro);
    set('approche-step1-title', data.approche_step1_title); set('approche-step1-desc', data.approche_step1_desc);
    set('approche-step2-title', data.approche_step2_title); set('approche-step2-desc', data.approche_step2_desc);
    set('approche-step3-title', data.approche_step3_title); set('approche-step3-desc', data.approche_step3_desc);

    /* — Services — */
    ['1','2','3','4'].forEach(n => {
      setHtml('svc'+n+'-icon', data['svc'+n+'_icon']);
      set('svc'+n+'-name', data['svc'+n+'_name']);
      set('svc'+n+'-desc', data['svc'+n+'_desc']);
      if (data['svc'+n+'_tags']) {
        setHtml('svc'+n+'-tags', data['svc'+n+'_tags'].split(',').map(t => `<span class="tag">${t.trim()}</span>`).join(''));
      }
    });

    /* — Contact — */
    set('contact-label',  data.contact_label);
    set('contact-title1', data.contact_title1);
    set('contact-title2', data.contact_title2);
    set('contact-intro',  data.contact_intro);
    if (data.contact_email) {
      const el = document.getElementById('contact-email');
      if (el) { el.querySelector('.contact-link-text').textContent = data.contact_email; el.href = 'mailto:' + data.contact_email; }
    }
    if (data.contact_tel) {
      const el = document.getElementById('contact-tel');
      if (el) { el.querySelector('.contact-link-text').textContent = data.contact_tel; el.href = 'tel:' + data.contact_tel.replace(/\s/g,''); }
    }

    /* — Footer — */
    set('footer-copy', data.footer_copy);

    /* — Profil — */
    set('display-name', data['profil__Nom_complet']);
  }

  /* ── Cache localStorage : applique immédiatement le contenu de la visite précédente ── */
  const CACHE_KEY = 'cva_content_cache';
  try {
    const cached = localStorage.getItem(CACHE_KEY);
    if (cached) applyData(JSON.parse(cached));
  } catch(e) {}

  /* ── Chargement du contenu depuis content.json (réécrit par l'admin via save.php) ── */
  (async function loadContent() {
    try {
      const res = await fetch('./content.json?t=' + Date.now(), { cache: 'no-store' });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      applyData(data);
      /* Met à jour le cache pour la prochaine visite */
      try { localStorage.setItem(CACHE_KEY, JSON.stringify(data)); } catch(e) {}
    } catch (e) {
      console.warn('content.json introuvable — affichage du cache si disponible.', e);
    }
  })();

  /* ── THEME TOGGLE ── */
  const html = document.documentElement;
  const btn = document.getElementById('themeToggle');
  btn.addEventListener('click', () => {
    html.dataset.theme = html.dataset.theme === 'dark' ? 'light' : 'dark';
    localStorage.setItem('theme', html.dataset.theme);
  });
  const saved = localStorage.getItem('theme');
  if (saved) html.dataset.theme = saved;

  /* ── FORMSPREE ── */
  async function submitForm() {
    const btn  = document.getElementById('form-submit-btn');
    const ok   = document.getElementById('form-success');
    const err  = document.getElementById('form-error');
    const name = document.getElementById('f-name').value.trim();
    const email= document.getElementById('f-email').value.trim();
    const msg  = document.getElementById('f-message').value.trim();

    if (!name || !email || !msg) {
      err.textContent = '✗ Merci de remplir les champs obligatoires.';
      err.style.display = 'block';
      setTimeout(() => err.style.display = 'none', 3000);
      return;
    }

    btn.disabled = true;
    btn.textContent = 'Envoi en cours…';
    ok.style.display = 'none';
    err.style.display = 'none';

    try {
      const res = await fetch('https://formspree.io/f/xbdbdykj', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({
          name:    document.getElementById('f-name').value,
          email:   document.getElementById('f-email').value,
          activite:document.getElementById('f-activite').value,
          message: document.getElementById('f-message').value
        })
      });
      if (res.ok) {
        ok.style.display = 'block';
        document.getElementById('f-name').value = '';
        document.getElementById('f-email').value = '';
        document.getElementById('f-activite').value = '';
        document.getElementById('f-message').value = '';
        btn.textContent = 'Envoyer le message →';
        btn.disabled = false;
      } else {
        throw new Error('Formspree error');
      }
    } catch(e) {
      err.style.display = 'block';
      btn.textContent = 'Envoyer le message →';
      btn.disabled = false;
    }
  }
  window.submitForm = submitForm;

  /* ── TABS ── */
  function switchTab(btn, panelId) {
    const card = btn.closest('.sector-card');
    card.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    card.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(panelId).classList.add('active');
  }
  window.switchTab = switchTab;

  /* ── MODAL ── */
  function openModal(file, title) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalFrame').src = file;
    document.getElementById('previewModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    document.getElementById('previewModal').classList.remove('open');
    document.getElementById('modalFrame').src = '';
    document.body.style.overflow = '';
  }
  window.openModal  = openModal;
  window.closeModal = closeModal;
  document.getElementById('previewModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  /* ── SCROLL ANIMATIONS ── */
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>

<script src="nav.js"></script>
<script defer src="https://suivi.corentinvallet.fr/t.js" data-site="d8e51bc47ed570be"></script>
</body>
</html>