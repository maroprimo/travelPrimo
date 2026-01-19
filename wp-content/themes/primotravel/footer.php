<?php wp_footer(); ?>
<footer class="ftco-footer bg-bottom ftco-no-pt" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg_3.jpg');">
  <div class="container">
    <div class="row mb-5">

      <!-- ABOUT -->
<div class="col-md pt-5">
  <div class="ftco-footer-widget pt-md-5 mb-4">
    <h2 class="ftco-heading-2">L'agence</h2>
    <p><?php echo esc_html(get_theme_mod('footer_about')); ?></p>
							<ul class="ftco-footer-social list-unstyled float-md-left float-lft">
								<li class="ftco-animate fadeInUp ftco-animated">
                  <a href="<?php echo esc_html(get_theme_mod('footer_facebook')); ?>">
                    <span class="fa fa-linkedin"></span></a></li>
								<li class="ftco-animate fadeInUp ftco-animated">
                  <a href="<?php echo esc_html(get_theme_mod('footer_linkdin')); ?>">
                    <span class="fa fa-facebook"></span></a></li>
								<li class="ftco-animate fadeInUp ftco-animated">
                  <a href="<?php echo esc_html(get_theme_mod('footer_insta')); ?>">
                    <span class="fa fa-instagram"></span></a></li>
							</ul>
  </div>
</div>


      <!-- INFORMATION -->
      <div class="col-md pt-5 border-left">
        <div class="ftco-footer-widget pt-md-5 mb-4 ml-md-5">
          <h2 class="ftco-heading-2">Notre blog</h2>
            <?php
            $args = array( 'posts_per_page' => 4 );
            $the_query = new WP_Query( $args );

            if ( $the_query->have_posts() ) :
              while ( $the_query->have_posts() ) : $the_query->the_post();
            ?>
                <li class="foot">
                  <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                  </a>
                </li>
            <?php
              endwhile;
            else :
              echo 'Aucun article trouvé';
            endif;

            wp_reset_postdata();
            ?>

        </div>
      </div>

      <!-- EXPERIENCE -->
      <div class="col-md pt-5 border-left">
        <div class="ftco-footer-widget pt-md-5 mb-4">
          <h2 class="ftco-heading-2">Infos utiles</h2>
          <?php
          wp_nav_menu([
            'theme_location' => 'footer-experience',
            'container' => false,
            'menu_class' => 'list-unstyled',
            'depth' => 1,
          ]);
          ?>
        </div>
      </div>

      <!-- CONTACT -->
      <div class="col-md pt-5 border-left">
        <div class="ftco-footer-widget pt-md-5 mb-4">
          <h2 class="ftco-heading-2">Des questions? </h2>
          <div class="block-23 mb-3">
            <ul>
              <li><span class="icon fa fa-map-marker"></span>
                <span class="text"><?php echo esc_html(get_theme_mod('footer_address')); ?></span>
              </li>
              <li>
                <a href="tel:<?php echo esc_attr(get_theme_mod('footer_phone')); ?>">
                  <span class="icon fa fa-phone"></span>
                  <span class="text"><?php echo esc_html(get_theme_mod('footer_phone')); ?></span>
                </a>
              </li>
              <li>
                <a href="mailto:<?php echo esc_attr(get_theme_mod('footer_email')); ?>">
                  <span class="icon fa fa-paper-plane"></span>
                  <span class="text"><?php echo esc_html(get_theme_mod('footer_email')); ?></span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>

    </div>
 <div class="row">
  <div class="col-md-12 text-center">

    <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
      Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://numerigasy.com" target="_blank">Numerigasy</a>
      <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
    </div>
  </div>
  </div>
</footer>

			

			<!-- loader -->
		


</body>
</html>
