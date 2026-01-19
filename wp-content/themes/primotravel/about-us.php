<?php
/* Template Name: About */
get_header();
?>

<?php while ( have_posts() ) : the_post(); 
  $slogan = get_post_meta(get_the_ID(), 'slogan', true);
  $hero = get_the_post_thumbnail_url(get_the_ID(), 'full');
  $adresse = get_post_meta(get_the_ID(), 'adresse', true);
  $phone = get_post_meta(get_the_ID(), 'phone', true);
  $email = get_post_meta(get_the_ID(), 'email', true);
  $website = get_post_meta(get_the_ID(), 'website', true);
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


<?php
$about = get_page_by_path('about-us'); // slug de la page
if ($about) :
    $about_img = get_the_post_thumbnail_url($about->ID, 'large');
    $about_title = get_the_title($about->ID);
    $about_content = wp_trim_words($about->post_content, 40);
    $about_link = get_permalink($about->ID);
?>

<section class="ftco-section ftco-about ftco-no-pt img">
  <div class="container">
    <div class="row d-flex">
      <div class="col-md-12 about-intro">
        <div class="row">

          <div class="col-md-6 d-flex align-items-stretch">
            <div class="img d-flex w-100 align-items-center justify-content-center"
                 style="background-image:url('<?php echo esc_url($about_img); ?>');">
            </div>
          </div>

          <div class="col-md-6 pl-md-5 py-5">
            <div class="row justify-content-start pb-3">
              <div class="col-md-12 heading-section ftco-animate">
                <span class="subheading">About Us</span>
                <h2 class="mb-4"><?php echo esc_html($about_title); ?></h2>
                <p><?php echo esc_html($about_content); ?></p>
                <p>
                  <a href="<?php echo esc_url($about_link); ?>" class="btn btn-primary">
                    En savoir plus
                  </a>
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<?php endif; ?>
<section class="ftco-section testimony-section bg-bottom" style="background-image: url(images/bg_1.jpg);">
			<div class="overlay"></div>
			<div class="container">
				<div class="row justify-content-center pb-4">
					<div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
						<span class="subheading">Testimonial</span>
						<h2 class="mb-4">Tourist Feedback</h2>
					</div>
				</div>
				<div class="row ftco-animate">
					<div class="col-md-12">
						<div class="carousel-testimony owl-carousel">
						<?php
						$tours = new WP_Query([
							'post_type' => 'testimonials',
							'posts_per_page' => -1,
							'orderby' => 'menu_order',
							'order' => 'ASC'
						]);

						if ($tours->have_posts()) :
							while ($tours->have_posts()) : $tours->the_post();
							$img = get_the_post_thumbnail_url(get_the_ID(), 'large');
							$profession = get_post_meta(get_the_ID(), 'profession', true);
						?>							
							<div class="item">
								<div class="testimony-wrap py-4">
									<div class="text">
										<p class="star">
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
										</p>
										<p class="mb-4"><?php the_content(); ?></p>
										<div class="d-flex align-items-center">
											<div class="user-img" style="background-image: url(<?php echo esc_url($img); ?>)"></div>
											<div class="pl-3">
												<p class="name"><?php the_title(); ?></p>
												<span class="position"><?php echo esc_html($profession); ?></span>
											</div>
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
					</div>
				</div>
			</div>
		</section>

<?php if (is_active_sidebar('cta-blog')) : ?>
    <?php dynamic_sidebar('cta-blog'); ?>
<?php endif; ?>
<?php endwhile; ?>

<?php get_footer(); ?>