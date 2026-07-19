<?php
/**
 * Header — Luxora marketing site (FP&A + Operating Automation)
 * @package loxora
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,400..600&family=Archivo:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="wrap nav">
    <a href="#home" class="logo" data-link aria-label="Luxora home">
      <svg width="28" height="28" viewBox="0 0 26 26" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="lxHex" x1="3" y1="2" x2="23" y2="24" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1E40AF"/><stop offset="1" stop-color="#38BDF8"/>
          </linearGradient>
        </defs>
        <path d="M13 1.4 23 7.2 23 18.8 13 24.6 3 18.8 3 7.2Z" stroke="url(#lxHex)" stroke-width="2.3" stroke-linejoin="round"/>
        <path d="M13 8 17.3 10.5 17.3 15.5 13 18 8.7 15.5 8.7 10.5Z" fill="url(#lxHex)"/>
      </svg>
      Luxora
    </a>
    <nav class="nav-links" id="navLinks" aria-label="Primary">
      <a href="#home" data-link>Home</a>
      <a href="#about" data-link>About</a>
      <a href="#services" data-link>Services</a>
      <a href="#listings" data-link>Listings</a>
      <a href="#contact" data-link>Contact</a>
    </nav>
    <div class="nav-right">
      <a href="https://app.luxorasystem.com/" class="btn btn-primary" target="_blank" rel="noopener">Open the app <span class="arr">→</span></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
