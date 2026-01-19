<?php
/* Template Name: Destination */
get_header();
?>

<?php while ( have_posts() ) : the_post(); 
  $slogan = get_post_meta(get_the_ID(), 'slogan', true);
  $hero = get_the_post_thumbnail_url(get_the_ID(), 'full');
$btn_text_search_tour = get_post_meta(get_the_ID(), 'btn_text_search_tour', true);
$btn_link_search_tour = get_post_meta(get_the_ID(), 'btn_link_search_tour', true);
$btn_text_hotel = get_post_meta(get_the_ID(), 'btn_text_hotel', true);
$btn_link_hotel = get_post_meta(get_the_ID(), 'btn_link_hotel', true);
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

<section class="ftco-section img ftco-select-destination" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/bg_3.jpg);">
  <div class="container">
    <div class="row justify-content-center pb-4">
      <div class="col-md-12 heading-section text-center ftco-animate">
        <span class="subheading">Pacific Provide Places</span>
        <h2 class="mb-4">Select Your Destination</h2>
      </div>
    </div>
  </div>

  <div class="container container-2">
    <div class="row">
      <div class="col-md-12">
        <div class="carousel-destination owl-carousel ftco-animate">

          <?php
          $destinations = new WP_Query([
              'post_type' => 'destination',
              'posts_per_page' => -1,
              'orderby' => 'menu_order',
              'order' => 'ASC'
          ]);

          if ($destinations->have_posts()) :
            while ($destinations->have_posts()) : $destinations->the_post();
              $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
              $slogan = get_post_meta(get_the_ID(), 'philippine_tour', true);
          ?>

          <div class="item">
            <div class="project-destination">
              <a href="<?php the_permalink(); ?>" class="img" style="background-image: url('<?php echo esc_url($img); ?>');">
                <div class="text">
                  <h3><?php the_title(); ?></h3>
                  <?php if ($slogan): ?>
                    <span><?php echo esc_html($slogan); ?></span>
                  <?php endif; ?>
                </div>
              </a>
            </div>
          </div>

          <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>

        </div>
      </div>
    </div>
  </div>
</section>




<?php if (is_active_sidebar('cta-blog')) : ?>
    <?php dynamic_sidebar('cta-blog'); ?>
<?php endif; ?>
<?php endwhile; ?>

<?php get_footer(); ?>