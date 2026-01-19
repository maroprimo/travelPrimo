<?php
add_action('wp_enqueue_scripts', function() {
  wp_enqueue_style(
    'primotravelchild-css',
    get_stylesheet_directory_uri() . '/assets/css/custom.css',
    ['primotravel-style'],
    '1.0'
  );
});
