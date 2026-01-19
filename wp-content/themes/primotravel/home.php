<?php
get_header();
?>

<?php 
// Récupère l'objet de la page actuelle
$page = get_queried_object(); 

// Image à la une de la page
$hero = get_the_post_thumbnail_url($page->ID, 'full');

// Titre de la page
$title = get_the_title($page->ID);

// Slogan (si tu as un champ personnalisé)
$slogan = get_post_meta($page->ID, 'slogan', true);
?>

<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('<?php echo esc_url($hero); ?>');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
        <p class="breadcrumbs">
          <span class="mr-2"><a href="<?php echo home_url(); ?>">Home <i class="fa fa-chevron-right"></i></a></span> 
          <span><?php echo esc_html($title); ?> <i class="fa fa-chevron-right"></i></span>
        </p>
        <h1 class="mb-0 bread"><?php echo esc_html($title); ?></h1>
        <?php if($slogan) : ?>
          <p class="slogan"><?php echo esc_html($slogan); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>



<section class="ftco-section">
  <div class="container">
    <div class="row d-flex">

      <?php 
      // WP Query pour récupérer les articles
      $blog_query = new WP_Query([
          'post_type' => 'post', // articles blog
          'posts_per_page' => 6, // nombre d'articles à afficher
      ]);

      if($blog_query->have_posts()) : 
          while($blog_query->have_posts()) : $blog_query->the_post(); ?>

      <div class="col-md-4 d-flex ftco-animate">
        <div class="blog-entry justify-content-end">
          <a href="<?php the_permalink(); ?>" class="block-20" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(),'medium'); ?>');">
          </a>
          <div class="text">
            <div class="d-flex align-items-center mb-4 topp">
              <div class="one">
                <span class="day"><?php echo get_the_date('d'); ?></span>
              </div>
              <div class="two">
                <span class="yr"><?php echo get_the_date('Y'); ?></span>
                <span class="mos"><?php echo get_the_date('F'); ?></span>
              </div>
            </div>
            <h3 class="heading"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p><?php echo wp_trim_words(get_the_content(), 20, '...'); ?></p>
            <p><a href="<?php the_permalink(); ?>" class="btn btn-primary">Read more</a></p>
          </div>
        </div>
      </div>

      <?php 
          endwhile; 
          wp_reset_postdata(); 
      else: ?>
        <p>No posts found</p>
      <?php endif; ?>

    </div>

    <!-- Pagination -->
    <div class="row mt-5">
      <div class="col text-center">
        <div class="block-27">
          <?php
          echo paginate_links([
              'total' => $blog_query->max_num_pages
          ]);
          ?>
        </div>
      </div>
    </div>
  </div>
</section>


<?php get_footer(); ?>