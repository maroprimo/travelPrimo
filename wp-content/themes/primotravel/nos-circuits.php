<?php
/* Template Name: Tours */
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

<section class="ftco-section ftco-no-pb">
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
<section class="ftco-section content-section">
  <div class="container">
    <?php the_content(); ?>
  </div>
</section>
		<section class="ftco-section">
			<div class="container">
				<div class="row justify-content-center pb-4">
					<div class="col-md-12 heading-section text-center ftco-animate">
						<span class="subheading">Destination</span>
						<h2 class="mb-4">Tour Destination</h2>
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
							<a href="#" class="img" style="background-image: url(<?php echo esc_url($img); ?>);">
								<span class="price"><?php echo esc_html($price); ?></span>
							</a>
							<div class="text p-4">
								<span class="days"><?php echo esc_html($nbrjours); ?></span>
								<h3><a href="#"><?php the_title(); ?></a></h3>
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
                    <div class="row mt-5">
                    <div class="col text-center">
                        <div class="block-27">
                        <ul>
                            <li><a href="#">&lt;</a></li>
                            <li class="active"><span>1</span></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li><a href="#">5</a></li>
                            <li><a href="#">&gt;</a></li>
                        </ul>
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