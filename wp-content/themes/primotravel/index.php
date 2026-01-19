<?php
/* Template Name: Accueil personnalisée */
get_header();
?>
<?php
// ID de la page courante
$page_id = get_queried_object_id();

// Image de fond = image mise en avant
$hero_bg = get_the_post_thumbnail_url($page_id, 'full');

// Champs personnalisés
$hero_subtitle = get_post_meta($page_id, 'hero_subtitle', true);
$hero_title = get_post_meta($page_id, 'hero_title', true);
$hero_text = get_post_meta($page_id, 'hero_text', true);
$hero_video = get_post_meta($page_id, 'hero_video', true);
$accroche = get_post_meta($page_id, 'accroche', true);

// Valeur par défaut si pas d'image
if (!$hero_bg) {
    $hero_bg = get_template_directory_uri() . '/assets/images/bg_5.JPG';
}
?>
<div class="hero-wrap js-fullheight" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-center">
      <div class="col-md-7 ftco-animate">

        <?php if ($hero_subtitle): ?>
          <span class="subheading"><?php echo esc_html($hero_subtitle); ?></span>
        <?php endif; ?>

        <?php if ($hero_title): ?>
          <h1 class="mb-4 hero_title"><?php echo esc_html($hero_title); ?></h1>
        <?php endif; ?>

        <?php if ($hero_text): ?>
          <p class="caps"><?php echo esc_html($hero_text); ?></p>
        <?php endif; ?>

      </div>

      <?php if ($hero_video): ?>
        <a href="<?php echo esc_url($hero_video); ?>" class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
          <span class="fa fa-play"></span>
        </a>
      <?php endif; ?>

    </div>
  </div>
</div>
<?php
$btn_text_search_tour = get_post_meta(get_the_ID(), 'btn_text_search_tour', true);
$btn_link_search_tour = get_post_meta(get_the_ID(), 'btn_link_search_tour', true);
$btn_text_hotel = get_post_meta(get_the_ID(), 'btn_text_hotel', true);
$btn_link_hotel = get_post_meta(get_the_ID(), 'btn_link_hotel', true);
$img_section = get_post_meta(get_the_ID(), 'img_section', true);
$img_section2 = get_post_meta(get_the_ID(), 'img_section2', true);
$vide_section = get_post_meta(get_the_ID(), 'video_section', true);
?>
	<section class="ftco-section ftco-no-pb ftco-no-pt">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="ftco-search d-flex justify-content-center">
						<div class="row">
							<div class="col-md-12 nav-link-wrap">
								<div class="nav nav-pills text-center" id="v-pills-tab" role="tablist" aria-orientation="vertical">
									    <?php if ($btn_text_search_tour && $btn_link_search_tour): ?>
									<a class="nav-link active mr-md-1" id="v-pills-1-tab" data-toggle="pill" href="<?php echo esc_html($btn_link_search_tour); ?>" role="tab" aria-controls="v-pills-1" aria-selected="true">
										<?php echo esc_html($btn_text_search_tour); ?>
									</a>
										<?php endif; ?>		
										<?php if ($btn_text_hotel && $btn_link_hotel ): ?>
									<a class="nav-link" id="v-pills-2-tab" data-toggle="pill" href="<?php echo esc_html($btn_link_hotel); ?>" role="tab" aria-controls="v-pills-2" aria-selected="false">
										<?php echo esc_html($btn_text_hotel); ?>
									</a>
										<?php endif; ?>	
								</div>
							</div>
							<div class="col-md-12 tab-wrap">
								
								<div class="tab-content" id="v-pills-tabContent">

									<div class="tab-pane fade show active" id="v-pills-1" role="tabpanel" aria-labelledby="v-pills-nextgen-tab">
										<form action="#" class="search-property-1">
											<div class="row no-gutters">
												<div class="col-md d-flex">
													<div class="form-group p-4 border-0">
														<label for="#">Destination</label>
														<div class="form-field">
															<div class="icon"><span class="fa fa-search"></span></div>
															<input type="text" class="form-control" placeholder="Search place">
														</div>
													</div>
												</div>
												<div class="col-md d-flex">
													<div class="form-group p-4">
														<label for="#">Check-in date</label>
														<div class="form-field">
															<div class="icon"><span class="fa fa-calendar"></span></div>
															<input type="text" class="form-control checkin_date" placeholder="Check In Date">
														</div>
													</div>
												</div>
												<div class="col-md d-flex">
													<div class="form-group p-4">
														<label for="#">Check-out date</label>
														<div class="form-field">
															<div class="icon"><span class="fa fa-calendar"></span></div>
															<input type="text" class="form-control checkout_date" placeholder="Check Out Date">
														</div>
													</div>
												</div>
												<div class="col-md d-flex">
													<div class="form-group p-4">
														<label for="#">Price Limit</label>
														<div class="form-field">
															<div class="select-wrap">
																<div class="icon"><span class="fa fa-chevron-down"></span></div>
																<select name="" id="" class="form-control">
																	<option value="">$100</option>
																	<option value="">$10,000</option>
																	<option value="">$50,000</option>
																	<option value="">$100,000</option>
																	<option value="">$200,000</option>
																	<option value="">$300,000</option>
																	<option value="">$400,000</option>
																	<option value="">$500,000</option>
																	<option value="">$600,000</option>
																	<option value="">$700,000</option>
																	<option value="">$800,000</option>
																	<option value="">$900,000</option>
																	<option value="">$1,000,000</option>
																	<option value="">$2,000,000</option>
																</select>
															</div>
														</div>
													</div>
												</div>
												<div class="col-md d-flex">
													<div class="form-group d-flex w-100 border-0">
														<div class="form-field w-100 align-items-center d-flex">
															<input type="submit" value="Search" class="align-self-stretch form-control btn btn-primary">
														</div>
													</div>
												</div>
											</div>
										</form>
									</div>

									<div class="tab-pane fade" id="v-pills-2" role="tabpanel" aria-labelledby="v-pills-performance-tab">
										<form action="#" class="search-property-1">
											<div class="row no-gutters">
												<div class="col-lg d-flex">
													<div class="form-group p-4 border-0">
														<label for="#">Destination2</label>
														<div class="form-field">
															<div class="icon"><span class="fa fa-search"></span></div>
															<input type="text" class="form-control" placeholder="Search place">
														</div>
													</div>
												</div>
												<div class="col-lg d-flex">
													<div class="form-group p-4">
														<label for="#">Check-in date</label>
														<div class="form-field">
															<div class="icon"><span class="fa fa-calendar"></span></div>
															<input type="text" class="form-control checkin_date" placeholder="Check In Date">
														</div>
													</div>
												</div>
												<div class="col-lg d-flex">
													<div class="form-group p-4">
														<label for="#">Check-out date</label>
														<div class="form-field">
															<div class="icon"><span class="fa fa-calendar"></span></div>
															<input type="text" class="form-control checkout_date" placeholder="Check Out Date">
														</div>
													</div>
												</div>
												<div class="col-lg d-flex">
													<div class="form-group p-4">
														<label for="#">Price Limit</label>
														<div class="form-field">
															<div class="select-wrap">
																<div class="icon"><span class="fa fa-chevron-down"></span></div>
																<select name="" id="" class="form-control">
																	<option value="">$100</option>
																	<option value="">$10,000</option>
																	<option value="">$50,000</option>
																	<option value="">$100,000</option>
																	<option value="">$200,000</option>
																	<option value="">$300,000</option>
																	<option value="">$400,000</option>
																	<option value="">$500,000</option>
																	<option value="">$600,000</option>
																	<option value="">$700,000</option>
																	<option value="">$800,000</option>
																	<option value="">$900,000</option>
																	<option value="">$1,000,000</option>
																	<option value="">$2,000,000</option>
																</select>
															</div>
														</div>
													</div>
												</div>
												<div class="col-lg d-flex">
													<div class="form-group d-flex w-100 border-0">
														<div class="form-field w-100 align-items-center d-flex">
															<input type="submit" value="Search" class="align-self-stretch form-control btn btn-primary p-0">
														</div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
<main class="home">
		<section class="ftco-section services-section">
			<div class="container">
				<div class="row d-flex">
					<div class="col-md-6 order-md-last heading-section pl-md-5 ftco-animate d-flex align-items-center">
						<div class="w-100">
							<?php while ( have_posts() ) : the_post(); ?>
							<span class="subheading accroche"><?php echo esc_html($accroche); ?></span>
							<h2 class="mb-4"><?php the_title(); ?></h2>
							
						<p><?php the_content(); ?></p>
						</div>
					</div>
					<div class="col-md-6">
						<?php
							$service1_title = get_post_meta(get_the_ID(), 'service1-title', true);
							$service2_title = get_post_meta(get_the_ID(), 'service2-title', true);
							$service3_title = get_post_meta(get_the_ID(), 'service3-title', true);
							$service4_title = get_post_meta(get_the_ID(), 'service4-title', true);
							$service_desc1 = get_post_meta(get_the_ID(), 'service_desc1', true);
							$service_desc2 = get_post_meta(get_the_ID(), 'service_desc2', true);
							$service_desc3 = get_post_meta(get_the_ID(), 'service_desc3', true);
							$service_desc4 = get_post_meta(get_the_ID(), 'service_desc4', true);
							$service_img1 = get_post_meta(get_the_ID(), 'service_img1', true);
							$service_img2 = get_post_meta(get_the_ID(), 'service_img2', true);
							$service_img3 = get_post_meta(get_the_ID(), 'service_img3', true);
							$service_img4 = get_post_meta(get_the_ID(), 'service_img4', true);
							?>
						<div class="row">
							<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
								<div class="services services-1 color-1 d-block img" style="background-image: url(<?php echo esc_url($service_img1); ?>);">
									<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-paragliding"></span></div>
									<div class="media-body">
										<h3 class="heading mb-3"><?php echo esc_html($service1_title); ?></h3>
										<p><?php echo esc_html($service_desc1); ?></p>
									</div>
								</div>      
							</div>
							<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
								<div class="services services-1 color-2 d-block img" style="background-image: url(<?php echo esc_url($service_img2); ?>);">
									<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-route"></span></div>
									<div class="media-body">
										<h3 class="heading mb-3"><?php echo esc_html($service2_title); ?></h3>
										<p><?php echo esc_html($service_desc2); ?></p>
									</div>
								</div>    
							</div>
							<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
								<div class="services services-1 color-3 d-block img" style="background-image: url(<?php echo esc_url($service_img3); ?>);">
									<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-tour-guide"></span></div>
									<div class="media-body">
										<h3 class="heading mb-3"><?php echo esc_html($service3_title); ?></h3>
										<p><?php echo esc_html($service_desc3); ?></p>
									</div>
								</div>      
							</div>
							<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
								<div class="services services-1 color-4 d-block img" style="background-image: url(<?php echo esc_url($service_img4); ?>);">
									<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-map"></span></div>
									<div class="media-body">
										<h3 class="heading mb-3"><?php echo esc_html($service4_title); ?></h3>
										<p><?php echo esc_html($service_desc4); ?></p>
									</div>
								</div>      
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

<section class="ftco-section ftco-about ftco-no-pt img">
  <div class="container">
    <div class="row d-flex">
      <div class="col-md-12 about-intro">
        <div class="row">
          <div class="col-md-6 pl-md-5 py-5">
            <div class="row justify-content-start pb-3">
              <div class="col-md-12 heading-section ftco-animate">
<?php
						$circuit_title = get_post_meta(get_the_ID(), 'circuit_title', true);
						$circuit_text = get_post_meta(get_the_ID(), 'circuit_text', true);
?>
                <span class="subheading"><?php echo esc_html($circuit_text); ?></span>
                <h2 class="mb-4"><?php echo esc_html($circuit_title); ?></h2>
                <p>
					<?php if (is_active_sidebar('other-content')) : ?>
						<?php dynamic_sidebar('other-content'); ?>
					<?php endif; ?>
			</p>
                  <a href="#" class="btn btn-primary">
                    En savoir plus
                  </a>
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 d-flex align-items-stretch">
            <div class="img d-flex w-100 align-items-center justify-content-center"
                 style="background-image:url('http://localhost/primo-travel/wp-content/uploads/2026/01/services-4.jpg');">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
		<section class="ftco-section sectionmargin">
			<div class="container">
				<div class="row justify-content-center pb-4">
					<div class="col-md-12 heading-section text-center ftco-animate">
						<?php
						$circuit_text = get_post_meta(get_the_ID(), 'circuit_text', true);
						?>
						<span class="subheading"><?php echo esc_html($circuit_text); ?></span>
					</div>
				</div>
				<div class="row">
						<?php
						$tours = new WP_Query([
							'post_type' => 'tours',
							'posts_per_page' => -1,
							'orderby' => 'menu_order',
							'order' => 'ASC'
						]);

						if ($tours->have_posts()) :
							while ($tours->have_posts()) : $tours->the_post();
							$img = get_the_post_thumbnail_url(get_the_ID(), 'large');
							$nbrjours = get_post_meta(get_the_ID(), 'nbrjours', true);
							$price = get_post_meta(get_the_ID(), 'price', true);
							$map = get_post_meta(get_the_ID(), 'map', true);
							$infos1 = get_post_meta(get_the_ID(), 'infos1', true);
						?>
					<div class="col-md-4 ftco-animate">

						<div class="project-wrap">
							<a href="<?php the_permalink(); ?>" class="img" style="background-image: url(<?php echo esc_url($img); ?>);">
								<span class="price"><?php echo esc_html($price); ?></span>
							</a>
							<div class="text p-4">
								<span class="days"><?php echo esc_html($nbrjours); ?></span>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="location"><span class="fa fa-map-marker"></span> <?php echo esc_html($map); ?></p>
								<ul>
									<li><span class="flaticon-shower"></span>2</li>
									<li><span class="flaticon-king-size"></span>3</li>
									<li><span class="flaticon-mountains"></span><?php echo esc_html($infos1); ?></li>
								</ul>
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
		</section>

<section class="ftco-section img ftco-select-destination" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/bg_3.jpg);">
  <div class="container">
    <div class="row justify-content-center pb-4">
      <div class="col-md-12 heading-section text-center ftco-animate">
					<?php
											$dest_title = get_post_meta(get_the_ID(), 'dest_title', true);
											$dest_text = get_post_meta(get_the_ID(), 'dest_text', true);
					?>
        <span class="subheading"><?php echo esc_html($dest_text); ?></span>
        <h2 class="mb-4"><?php echo esc_html($dest_title); ?></h2>
		<p>
		<?php if (is_active_sidebar('content-home')) : ?>
			<?php dynamic_sidebar('content-home'); ?>
		<?php endif; ?>
		</p>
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
                  <p><?php the_title(); ?></p>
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

		<section class="ftco-section ftco-about img"style="background-image: url(<?php echo esc_url($img_section); ?>);">
			<div class="overlay"></div>
			<div class="container py-md-5">
				<div class="row py-md-5">
					<div class="col-md d-flex align-items-center justify-content-center">
						<a href="<?php echo esc_url($vide_section); ?>" class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
							<span class="fa fa-play"></span>
						</a>
					</div>
				</div>
			</div>
		</section>

<?php
$about = get_page_by_path('l-agence'); // slug de la page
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
                <span class="subheading">A propos de l'agence Primo travel</span>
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
<section class="ftco-intro ftco-section ftco-no-pt">
 <div class="container">
  <div class="row justify-content-center">
   <div class="col-md-12 text-center">
     <span class="para">
		<?php if (is_active_sidebar('about')) : ?>
			<?php dynamic_sidebar('about'); ?>
		<?php endif; ?>
	 </span>
 </div>
</div>
</div>
</section>

<section class="ftco-section testimony-section bg-bottom" style="background-image: url(images/bg_1.jpg);">
			<div class="overlay"></div>
			<div class="container">
				<div class="row justify-content-center pb-4">
					<div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
						<span class="subheading">Testimonial</span>
						<?php
						$testimonial_title = get_post_meta(get_the_ID(), 'testimonial_title', true);
						?>
						<h2 class="mb-4"><?php echo esc_html($testimonial_title); ?></h2>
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


    <?php endwhile; ?>

<section class="ftco-section">
  <div class="container">
    <div class="row justify-content-center pb-4">
      <div class="col-md-12 heading-section text-center ftco-animate">

		<?php
		$articleblog_title = get_post_meta(get_the_ID(), 'articleblog_title', true);
		$accroche_blog = get_post_meta(get_the_ID(), 'accroche_blog', true);
		$small_text = get_post_meta(get_the_ID(), 'small_text', true);
		?>
        <span class="subheading"><?php echo esc_html($accroche_blog); ?></span>
        <h2 class="mb-4"><?php echo esc_html($articleblog_title); ?></h2>
		<p><?php echo esc_html($small_text); ?></p>
      </div>
    </div>

    <div class="row d-flex">
      <?php
      $recent_posts = new WP_Query([
          'post_type' => 'post',
          'posts_per_page' => 3,
          'orderby' => 'date',
          'order' => 'DESC'
      ]);

      if ($recent_posts->have_posts()) :
        while ($recent_posts->have_posts()) : $recent_posts->the_post();
          $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
      ?>

      <div class="col-md-4 d-flex ftco-animate">
        <div class="blog-entry justify-content-end">

          <a href="<?php the_permalink(); ?>" class="block-20" style="background-image: url('<?php echo esc_url($img); ?>');"></a>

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

            <h3 class="heading">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <p>
              <a href="<?php the_permalink(); ?>" class="btn btn-primary">Read more</a>
            </p>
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
</section>
<?php if (is_active_sidebar('cta-blog')) : ?>
    <?php dynamic_sidebar('cta-blog'); ?>
<?php endif; ?>
</main>

<?php get_footer(); ?>
