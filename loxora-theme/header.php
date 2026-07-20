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
<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/favicon.svg">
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
      <svg width="28" height="28" viewBox="0 0 100 100" fill="#2563EB" aria-hidden="true">
        <!-- viền ngoài xanh (giữ nguyên) -->
        <path fill-rule="evenodd" d="M50 3 90.7 26.5 90.7 73.5 50 97 9.3 73.5 9.3 26.5Z M50 20 76 35 76 65 50 80 24 65 24 35Z"/>
        <!-- ruột trắng phủ toàn bộ phía trong viền -->
        <path fill="#FFFFFF" d="M50 20 76 35 76 65 50 80 24 65 24 35Z"/>
        <!-- vòng trong xanh (giữ nguyên) trên nền trắng -->
        <path fill-rule="evenodd" d="M50 28 69 39 69 61 50 72 31 61 31 39Z M50 37 61.3 43.5 61.3 56.5 50 63 38.7 56.5 38.7 43.5Z"/>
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
