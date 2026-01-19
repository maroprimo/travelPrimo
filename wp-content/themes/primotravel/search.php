<?php get_header(); ?>

<section class="ftco-section">
  <div class="container">

    <h2 class="mb-5">
      Résultats pour :
      <strong><?php echo get_search_query(); ?></strong>
    </h2>

    <?php if (have_posts()) : ?>

      <?php while (have_posts()) : the_post(); ?>

        <div class="block-21 mb-4 d-flex">

          <a href="<?php the_permalink(); ?>"
             class="blog-img mr-4"
             style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')); ?>');">
          </a>

          <div class="text">
            <h3 class="heading">
              <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
              </a>
            </h3>

            <div class="meta">
              <div>
                <span class="fa fa-calendar"></span>
                <?php echo get_the_date(); ?>
              </div>

              <div>
                <span class="fa fa-user"></span>
                <?php the_author(); ?>
              </div>
            </div>

            <p>
              <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
            </p>
          </div>

        </div>

      <?php endwhile; ?>

      <!-- Pagination -->
      <div class="mt-5">
        <?php the_posts_pagination(); ?>
      </div>

    <?php else : ?>

      <p>Aucun résultat trouvé.</p>
      <?php get_search_form(); ?>

    <?php endif; ?>

  </div>
</section>

<?php get_footer(); ?>
