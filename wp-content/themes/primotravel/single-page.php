<?php
/* Template Name: page personnalisée */
get_header();
?>

<?php while ( have_posts() ) : the_post(); 
  $slogan = get_post_meta(get_the_ID(), 'slogan', true);
  $hero = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

 <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('<?php echo esc_url($hero); ?>');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
       <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i class="fa fa-chevron-right"></i></a></span> <span><?php the_title(); ?> <i class="fa fa-chevron-right"></i></span></p>
       <h1 class="mb-0 bread"><?php the_title(); ?></h1>
     </div>
   </div>
 </div>
</section>
<section class="ftco-section">
  <div class="container">
    <?php the_content(); ?>
  </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>