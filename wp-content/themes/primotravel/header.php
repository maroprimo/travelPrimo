<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Arizonia&display=swap" rel="stylesheet">
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["LocalBusiness", "TravelAgency"],
  "name": "Primo Travel",
  "description": "Agence de voyage locale à Madagascar spécialisée dans les circuits sur mesure et voyages authentiques.",
  "url": "https://www.primotravel.mg",
  "logo": "https://www.primotravel.mg/logo.png",
  "telephone": "+261XXXXXXXX",
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "MG",
    "addressLocality": "Madagascar"
  },
  "areaServed": {
    "@type": "Country",
    "name": "Madagascar"
  },
  "sameAs": [
    "https://www.facebook.com/primotravel",
    "https://www.instagram.com/primotravel"
  ]
}
</script>

	
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>



<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
  <div class="container">
    <a class="navbar-brand" href="<?php echo home_url(); ?>">
      Primo Travel<span>Agence de voyage</span>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav">
      <span class="oi oi-menu"></span> Menu
    </button>

    <div class="collapse navbar-collapse" id="ftco-nav">
      <?php
wp_nav_menu([
  'theme_location' => 'main-menu',
  'container'      => false,
  'menu_class'     => 'navbar-nav ml-auto',
  'depth'          => 2,
  'walker'         => new Bootstrap_NavWalker(),
]);

      ?>
    </div>
  </div>
</nav>


