<?php
/* Template Name: page article */
get_header();
?>

<?php while ( have_posts() ) : the_post(); 
  $slogan = get_post_meta(get_the_ID(), 'slogan', true);
  $title = get_post_meta(get_the_ID(), 'title', true);
  $hero = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

 <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('<?php echo esc_url($hero); ?>');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
       <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i class="fa fa-chevron-right"></i></a></span> <span><?php echo esc_html($title); ?> <i class="fa fa-chevron-right"></i></span></p>
       <h1 class="mb-0 bread"><?php echo esc_html($title); ?></h1>
     </div>
   </div>
 </div>
</section>
<section class="ftco-section ftco-no-pt ftco-no-pb">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 ftco-animate py-md-5 mt-md-5">
    <h2 class="mb-3"><?php the_title(); ?></h2>   
    <p><?php the_content(); ?></p>
        <div class="tag-widget post-tag-container mb-5 mt-5">
          <div class="tagcloud">
            <a href="#" class="tag-cloud-link"><?php the_tags(); ?></a>
          </div>
        </div>
        
<div class="about-author d-flex p-4 bg-light">

  <div class="bio mr-5">
    <?php echo get_avatar(get_the_author_meta('ID'), 120, '', get_the_author()); ?>
  </div>

  <div class="desc">
    <h3><?php the_author(); ?></h3>

    <p>
      <?php
        $description = get_the_author_meta('description');
        echo $description ? esc_html($description) : 'Cet auteur n’a pas encore de biographie.';
      ?>
    </p>
  </div>

</div>






  <?php comments_template(); ?>


      </div> <!-- .col-md-8 -->
      <div class="col-lg-4 sidebar ftco-animate bg-light py-md-5">
        <div class="sidebar-box pt-md-5">
        <?php get_search_form(); ?>
        </div>
<div class="sidebar-box ftco-animate">
  <div class="categories">
    <h3>Categories</h3>


      <?php
        $categories = get_categories([
          'orderby' => 'name',
          'order'   => 'ASC',
          'hide_empty' => true
        ]);

        foreach ($categories as $category) :
      ?>
        <li>
          <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
            <?php echo esc_html($category->name); ?>
            <span>(<?php echo $category->count; ?>)</span>
          </a>
        </li>
      <?php endforeach; ?>


  </div>
</div>


<div class="sidebar-box ftco-animate">
  <h3>Recent Blog</h3>

  <?php
    $recent_posts = new WP_Query([
      'post_type'      => 'post',
      'posts_per_page' => 4,
      'post_status'    => 'publish'
    ]);

    if ($recent_posts->have_posts()) :
      while ($recent_posts->have_posts()) : $recent_posts->the_post();
  ?>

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
            <a href="<?php the_permalink(); ?>">
              <span class="fa fa-calendar"></span>
              <?php echo get_the_date(); ?>
            </a>
          </div>

          <div>
            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
              <span class="fa fa-user"></span>
              <?php the_author(); ?>
            </a>
          </div>

          <div>
            <a href="<?php comments_link(); ?>">
              <span class="fa fa-comment"></span>
              <?php comments_number('0', '1', '%'); ?>
            </a>
          </div>
        </div>
      </div>
    </div>

  <?php
      endwhile;
      wp_reset_postdata();
    endif;
  ?>

</div>


<div class="sidebar-box ftco-animate">
  <h3>Tags</h3>

  <div class="tagcloud">
    <?php
      $tags = get_tags([
        'orderby'    => 'name',
        'order'      => 'ASC',
        'hide_empty' => true
      ]);

      foreach ($tags as $tag) :
    ?>
      <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
         class="tag-cloud-link">
        <?php echo esc_html($tag->name); ?>
      </a>
    <?php endforeach; ?>
  </div>

</div>


<?php if (is_active_sidebar('sidebar-blog')) : ?>
  <?php dynamic_sidebar('sidebar-blog'); ?>
<?php endif; ?>

      </div>

    </div>
  </div>
</section> <!-- .section -->	


<?php if (is_active_sidebar('cta-blog')) : ?>
    <?php dynamic_sidebar('cta-blog'); ?>
<?php endif; ?>










<?php endwhile; ?>

<?php get_footer(); ?>