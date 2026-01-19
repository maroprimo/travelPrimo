<?php
function primotravel_assets() {
// CSS
  wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
  wp_enqueue_style('primotravel-style', get_template_directory_uri() . '/assets/css/style.css', ['bootstrap']);
  wp_enqueue_style('primotravel-animate', get_template_directory_uri() . '/assets/css/animate.css');
  //wp_enqueue_style('primotravel-bootstrap-min', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
  wp_enqueue_style('primotravel-bootstrap-datepicker', get_template_directory_uri() . '/assets/css/bootstrap-datepicker.css');
  wp_enqueue_style('primotravel-flaticon', get_template_directory_uri() . '/assets/css/flaticon.css');
  wp_enqueue_style('primotravel-jquery.timepicker', get_template_directory_uri() . '/assets/css/jquery.timepicker.css');
  wp_enqueue_style('primotravel-magnific-popup', get_template_directory_uri() . '/assets/css/magnific-popup.css');
  wp_enqueue_style('primotravel-owl.carousel.min', get_template_directory_uri() . '/assets/css/owl.carousel.min.css');
  wp_enqueue_style('primotravel-owl.theme.default.min', get_template_directory_uri() . '/assets/css/owl.theme.default.min.css');
  wp_enqueue_style('primotravel-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap/bootstrap-grid.css');
  wp_enqueue_style('primotravel-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap/bootstrap-reboot.css');

// Charger jQuery natif WordPress
wp_enqueue_script('jquery');

// Plugins
wp_enqueue_script('waypoints', get_template_directory_uri() . '/assets/js/jquery.waypoints.min.js', ['jquery'], '4.0', true);
wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', ['jquery'], '2.3', true);
wp_enqueue_script('scrollax', get_template_directory_uri() . '/assets/js/scrollax.min.js', ['jquery'], '1.0', true);
wp_enqueue_script('magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', ['jquery'], '1.0', true);
wp_enqueue_script('easing', get_template_directory_uri() . '/assets/js/jquery.easing.1.3.js', ['jquery'], '1.0', true);
wp_enqueue_script('animate-number', get_template_directory_uri() . '/assets/js/jquery.animateNumber.min.js', ['jquery'], '1.0', true);
wp_enqueue_script('stellar', get_template_directory_uri() . '/assets/js/jquery.stellar.min.js', ['jquery'], '1.0', true);
// Bootstrap Datepicker (dépend de jQuery + Bootstrap)
wp_enqueue_script(
    'bootstrap-datepicker',
    get_template_directory_uri() . '/assets/js/bootstrap-datepicker.js',
    ['jquery', 'bootstrap'],
    '1.9.0',
    true
);
// Bootstrap (dépend de Popper)
wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/popper.min.js', [], '1.0', true);
wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', ['jquery', 'popper'], '5.0', true);

// Ton script principal en dernier
wp_enqueue_script('primotravel-main', get_template_directory_uri() . '/assets/js/main.js', [
  'jquery',
  'waypoints',
  'owl-carousel',
  'scrollax',
  'magnific-popup',
  'easing',
  'animate-number',
  'stellar'
], '1.0', true);

}
add_action('wp_enqueue_scripts', 'primotravel_assets');
function primotravel_enqueue_accordion_script() {
    wp_enqueue_script(
        'primotravel-accordion',
        get_template_directory_uri() . '/assets/js/accordion.js',
        [],
        '1.0',
        true // dans le footer
    );
}
add_action('wp_enqueue_scripts', 'primotravel_enqueue_accordion_script');


function primotravel_register_menus() {
  register_nav_menus([
    'main-menu' => 'Menu principal',
    'footer-information' => 'Footer - Information',
    'footer-experience'  => 'Footer - Experience',
  ]);
}
add_action('after_setup_theme', 'primotravel_register_menus');


add_filter('nav_menu_css_class', function($classes) {

  $classes[] = 'nav-item';

  if (in_array('current-menu-item', $classes) || in_array('current_page_item', $classes)) {
    $classes[] = 'active';
  }

  return $classes;
}, 10);

add_filter('nav_menu_link_attributes', function($atts) {
  $atts['class'] = trim(($atts['class'] ?? '') . ' nav-link');
  return $atts;
}, 10);

add_theme_support('post-thumbnails');
add_post_type_support('page', 'thumbnail');


function primotravel_register_destination() {
    register_post_type('destination', [
        'label' => 'Destinations',
        'public' => true,
        'menu_icon' => 'dashicons-location-alt',
        'supports' => ['title', 'thumbnail', 'editor', 'custom-fields'],
        'has_archive' => false,
        'rewrite' => ['slug' => 'destination'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'primotravel_register_destination');


function primotravel_register_tours() {
    register_post_type('tours', [
        'label' => 'Tours',
        'public' => true,
        'menu_icon' => 'dashicons-location-alt',
        'supports' => ['title', 'thumbnail', 'editor', 'custom-fields'],
        'has_archive' => false,
        'rewrite' => ['slug' => 'tours'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'primotravel_register_tours');

function primotravel_testimonials() {
    register_post_type('testimonials', [
        'label' => 'Testimonials',
        'public' => true,
        'menu_icon' => 'dashicons-location-alt',
        'supports' => ['title', 'thumbnail', 'editor', 'custom-fields'],
        'has_archive' => false,
        'rewrite' => ['slug' => 'testimonials'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'primotravel_testimonials');




function primotravel_footer_settings($wp_customize) {

    $wp_customize->add_section('footer_section', [
        'title' => 'Footer',
        'priority' => 160,
    ]);

    $wp_customize->add_setting('footer_about', ['default' => '']);
    $wp_customize->add_control('footer_about', [
        'label' => 'Texte About',
        'section' => 'footer_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('footer_address');
    $wp_customize->add_control('footer_address', [
        'label' => 'Adresse',
        'section' => 'footer_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('footer_phone');
    $wp_customize->add_control('footer_phone', [
        'label' => 'Téléphone',
        'section' => 'footer_section',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_email');
    $wp_customize->add_control('footer_email', [
        'label' => 'Email',
        'section' => 'footer_section',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_facebook');
    $wp_customize->add_control('footer_facebook', [
        'label' => 'Facebook',
        'section' => 'footer_section',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_insta');
    $wp_customize->add_control('footer_insta', [
        'label' => 'Instagram',
        'section' => 'footer_section',
        'type' => 'text'
    ]);

    $wp_customize->add_setting('footer_linkdin');
    $wp_customize->add_control('footer_linkdin', [
        'label' => 'Linkdin',
        'section' => 'footer_section',
        'type' => 'text'
    ]);
}
add_action('customize_register', 'primotravel_footer_settings');


function primotravel_customize_register($wp_customize) {

  $wp_customize->add_section('footer_contact', [
    'title' => 'Footer - Contact',
    'priority' => 30,
  ]);

  $wp_customize->add_setting('footer_address', ['default' => '']);
  $wp_customize->add_setting('footer_phone', ['default' => '']);
  $wp_customize->add_setting('footer_email', ['default' => '']);

  $wp_customize->add_control('footer_address', [
    'label' => 'Adresse',
    'section' => 'footer_contact',
    'type' => 'textarea',
  ]);

  $wp_customize->add_control('footer_phone', [
    'label' => 'Téléphone',
    'section' => 'footer_contact',
    'type' => 'text',
  ]);

  $wp_customize->add_control('footer_email', [
    'label' => 'Email',
    'section' => 'footer_contact',
    'type' => 'email',
  ]);

}
add_action('customize_register', 'primotravel_customize_register');


function primotravel_accordion_shortcode($atts, $content = null) {
    return '<div class="horizontal-accordion">'.do_shortcode($content).'</div>';
}
add_shortcode('accordion', 'primotravel_accordion_shortcode');

function primotravel_panel_shortcode($atts, $content = null) {
    $atts = shortcode_atts(['title' => 'Title'], $atts);

    return '
    <div class="tab">
      <div class="tab-title">'.esc_html($atts['title']).'</div>
      <div class="tab-content">'.wpautop(do_shortcode($content)).'</div>
    </div>';
}
add_shortcode('panel', 'primotravel_panel_shortcode');

function primotravel_comment($comment, $args, $depth) {
?>
<li <?php comment_class('comment'); ?> id="comment-<?php comment_ID(); ?>">

  <div class="vcard bio">
    <?php echo get_avatar($comment, 80); ?>
  </div>

  <div class="comment-body">
    <h3><?php comment_author(); ?></h3>

    <div class="meta">
      <?php comment_date(); ?> à <?php comment_time(); ?>
    </div>

    <?php if ($comment->comment_approved == '0') : ?>
      <em>Votre commentaire est en attente de validation.</em>
    <?php endif; ?>

    <?php comment_text(); ?>

    <p>
      <?php
        comment_reply_link(array_merge($args, [
          'reply_text' => 'Reply',
          'depth'      => $depth,
          'max_depth'  => $args['max_depth']
        ]));
      ?>
    </p>
  </div>
<?php
}


function primotravel_register_sidebars() {
  register_sidebar([
    'name'          => 'Sidebar Blog',
    'id'            => 'sidebar-blog',
    'description'   => 'Widgets affichés dans la sidebar du blog',
    'before_widget' => '<div class="sidebar-box ftco-animate">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3>',
    'after_title'   => '</h3>',
  ]);
}
add_action('widgets_init', 'primotravel_register_sidebars');

 /*function primotravel_register_cta() {
  register_sidebar([
    'name'          => 'Cta Blog',
    'id'            => 'cta-blog',
    'description'   => 'Widgets affichés en bas du blog',
    'before_widget' => '<div class="overlay">',
    'after_widget'  => '</div>',
    'before_title'  => '<h2>',
    'after_title'   => '</h2>',
  ]);
}
add_action('widgets_init', 'primotravel_register_cta');
*/


// 1️⃣ Créer un widget personnalisé pour le CTA
class Primotravel_CTA_Widget extends WP_Widget {

    // Constructeur
    public function __construct() {
        parent::__construct(
            'primotravel_cta', // ID du widget
            __('CTA Blog', 'primotravel'), // Nom affiché dans l'admin
            ['description' => __('Call To Action en bas du blog', 'primotravel')]
        );
    }

    // 2️⃣ Formulaire dans l'admin
    public function form($instance) {
        $title       = !empty($instance['title']) ? $instance['title'] : 'We Are Pacific A Travel Agency';
        $text        = !empty($instance['text']) ? $instance['text'] : 'We can manage your dream building A small river named Duden flows by their place';
        $button_text = !empty($instance['button_text']) ? $instance['button_text'] : 'Ask For A Quote';
        $button_link = !empty($instance['button_link']) ? $instance['button_link'] : '#';
        $bg_image    = !empty($instance['bg_image']) ? $instance['bg_image'] : '';

        ?>
        <p>
            <label><?php _e('Title:'); ?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   value="<?php echo esc_attr($title); ?>" />
        </p>

        <p>
            <label><?php _e('Text:'); ?></label>
            <textarea class="widefat" rows="4" name="<?php echo esc_attr($this->get_field_name('text')); ?>"><?php echo esc_textarea($text); ?></textarea>
        </p>

        <p>
            <label><?php _e('Button Text:'); ?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('button_text')); ?>" 
                   value="<?php echo esc_attr($button_text); ?>" />
        </p>

        <p>
            <label><?php _e('Button Link:'); ?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('button_link')); ?>" 
                   value="<?php echo esc_attr($button_link); ?>" />
        </p>

        <p>
            <label><?php _e('Background Image URL:'); ?></label>
            <input class="widefat" name="<?php echo esc_attr($this->get_field_name('bg_image')); ?>" 
                   value="<?php echo esc_attr($bg_image); ?>" placeholder="Ex: https://…/image.jpg" />
        </p>
        <?php
    }

    // 3️⃣ Sauvegarde des données
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['title']       = sanitize_text_field($new_instance['title']);
        $instance['text']        = sanitize_textarea_field($new_instance['text']);
        $instance['button_text'] = sanitize_text_field($new_instance['button_text']);
        $instance['button_link'] = esc_url_raw($new_instance['button_link']);
        $instance['bg_image']    = esc_url_raw($new_instance['bg_image']);
        return $instance;
    }

    // 4️⃣ Affichage frontend
    public function widget($args, $instance) {
        $title       = !empty($instance['title']) ? $instance['title'] : '';
        $text        = !empty($instance['text']) ? $instance['text'] : '';
        $button_text = !empty($instance['button_text']) ? $instance['button_text'] : '';
        $button_link = !empty($instance['button_link']) ? $instance['button_link'] : '';
        $bg_image    = !empty($instance['bg_image']) ? $instance['bg_image'] : '';

        echo '<section class="ftco-intro ftco-section ftco-no-pt">';
        echo '<div class="container"><div class="row justify-content-center"><div class="col-md-12 text-center">';
        echo '<div class="img" style="background-image: url(' . esc_url($bg_image) . ');">';
        echo '<div class="overlay"></div>';
        echo '<h2>' . esc_html($title) . '</h2>';
        echo '<p>' . esc_html($text) . '</p>';
        echo '<p class="mb-0"><a href="' . esc_url($button_link) . '" class="btn btn-primary px-4 py-3">' . esc_html($button_text) . '</a></p>';
        echo '</div></div></div></div></section>';
    }
}

// 5️⃣ Enregistrer le widget
function primotravel_register_cta_widget() {
    register_widget('Primotravel_CTA_Widget');
}
add_action('widgets_init', 'primotravel_register_cta_widget');

// 6️⃣ Créer une sidebar pour le widget
function primotravel_cta_sidebar() {
    register_sidebar([
        'name'          => 'CTA Blog',
        'id'            => 'cta-blog',
        'description'   => 'Zone pour le CTA en bas du blog',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '',
        'after_title'   => '',
    ]);
}
add_action('widgets_init', 'primotravel_cta_sidebar');


// traitement formulaire

// Traitement du formulaire de contact
function primotravel_handle_contact_form() {

    // Sécurité
    if (
        !isset($_POST['primotravel_nonce']) ||
        !wp_verify_nonce($_POST['primotravel_nonce'], 'primotravel_contact_nonce')
    ) {
        wp_die('Security check failed');
    }

    // Nettoyage des données
    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);

    // Email de destination (admin WordPress)
    $to = get_option('admin_email');

    // Sujet de l’email
    $email_subject = $subject ? $subject : 'Nouveau message depuis le site';

    // Corps du message
    $body = "Nom: $name\n";
    $body .= "Email: $email\n\n";
    $body .= "Message:\n$message";

    // En-têtes
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>'
    ];

    // Envoi
    wp_mail($to, $email_subject, $body, $headers);

    // Redirection après succès
    wp_redirect(add_query_arg('success', '1', wp_get_referer()));
    exit;
}

// Pour utilisateurs connectés
add_action('admin_post_primotravel_contact_form', 'primotravel_handle_contact_form');

// Pour visiteurs non connectés
add_action('admin_post_nopriv_primotravel_contact_form', 'primotravel_handle_contact_form');


require get_template_directory() . '/inc/class-bootstrap-navwalker.php';


// navigation

function primotravel_scripts() {

  wp_enqueue_script('jquery');

  wp_enqueue_script(
    'primotravel-navigation',
    get_template_directory_uri() . '/assets/js/navigation.js',
    ['jquery'],
    '1.0',
    true
  );
}
add_action('wp_enqueue_scripts', 'primotravel_scripts');



// 1️⃣ Créer un widget personnalisé pour le Content
class Primotravel_Content_Widget extends WP_Widget {

    // Constructeur
    public function __construct() {
        parent::__construct(
            'primotravel_content', // ID du widget
            __('Content home', 'primotravel'), // Nom affiché dans l'admin
            ['description' => __('Content et service home', 'primotravel')]
        );
    }

    // 2️⃣ Formulaire dans l'admin
    public function form($instance) {
        $content       = !empty($instance['content']) ? $instance['content'] : 'Contenu';

        ?>
        <p>
            <label><?php _e('Content:'); ?></label>
            <textarea class="widefat" rows="8" name="<?php echo esc_attr($this->get_field_name('content')); ?>"><?php echo esc_textarea($content); ?></textarea>
        </p>
        <?php
    }

    // 3️⃣ Sauvegarde des données
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['content']       = sanitize_text_field($new_instance['content']);
        return $instance;
    }

    // 4️⃣ Affichage frontend
    public function widget($args, $instance) {
        $content       = !empty($instance['content']) ? $instance['content'] : '';
        echo '<p>' . esc_html($content) . '</p>';
    }
}

// 5️⃣ Enregistrer le widget
function primotravel_register_content_widget() {
    register_widget('Primotravel_Content_Widget');
}
add_action('widgets_init', 'primotravel_register_content_widget');

// 6️⃣ Créer une sidebar pour le widget
function primotravel_content_sidebar() {
    register_sidebar([
        'name'          => 'Content Home',
        'id'            => 'content-home',
        'description'   => 'Zone pour le CONTENT home',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '',
        'after_title'   => '',
    ]);
}
add_action('widgets_init', 'primotravel_content_sidebar');



// 1️⃣ Créer un widget personnalisé pour le Content
class Primotravel_Othercontent_Widget extends WP_Widget {

    // Constructeur
    public function __construct() {
        parent::__construct(
            'primotravel_othercontent', // ID du widget
            __('Other content', 'primotravel'), // Nom affiché dans l'admin
            ['description' => __('Autre contenu home', 'primotravel')]
        );
    }

    // 2️⃣ Formulaire dans l'admin
    public function form($instance) {
        $othercontent       = !empty($instance['othercontent']) ? $instance['othercontent'] : 'Othercontent';

        ?>
        <p>
            <label><?php _e('Other:'); ?></label>
            <textarea class="widefat" rows="8" name="<?php echo esc_attr($this->get_field_name('othercontent')); ?>"><?php echo esc_textarea($othercontent); ?></textarea>
        </p>
        <?php
    }

    // 3️⃣ Sauvegarde des données
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['othercontent']       = sanitize_text_field($new_instance['othercontent']);
        return $instance;
    }

    // 4️⃣ Affichage frontend
    public function widget($args, $instance) {
        $othercontent       = !empty($instance['othercontent']) ? $instance['othercontent'] : '';
        echo '<p>' . esc_html($othercontent) . '</p>';
    }
}

// 5️⃣ Enregistrer le widget
function primotravel_register_othercontent_widget() {
    register_widget('Primotravel_Othercontent_Widget');
}
add_action('widgets_init', 'primotravel_register_othercontent_widget');

// 6️⃣ Créer une sidebar pour le widget
function primotravel_othercontent_sidebar() {
    register_sidebar([
        'name'          => 'Other Content',
        'id'            => 'other-content',
        'description'   => 'Zone pour le CONTENT home',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '',
        'after_title'   => '',
    ]);
}
add_action('widgets_init', 'primotravel_othercontent_sidebar');



// 1️⃣ Créer un widget personnalisé pour le About
class Primotravel_About_Widget extends WP_Widget {

    // Constructeur
    public function __construct() {
        parent::__construct(
            'primotravel_othercontent', // ID du widget
            __('About content', 'primotravel'), // Nom affiché dans l'admin
            ['description' => __('Autre about home', 'primotravel')]
        );
    }

    // 2️⃣ Formulaire dans l'admin
    public function form($instance) {
        $about       = !empty($instance['about']) ? $instance['about'] : 'About';

        ?>
        <p>
            <label><?php _e('About:'); ?></label>
            <textarea class="widefat" rows="8" name="<?php echo esc_attr($this->get_field_name('about')); ?>"><?php echo esc_textarea($about); ?></textarea>
        </p>
        <?php
    }

    // 3️⃣ Sauvegarde des données
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['about']       = sanitize_text_field($new_instance['about']);
        return $instance;
    }

    // 4️⃣ Affichage frontend
    public function widget($args, $instance) {
        $about       = !empty($instance['about']) ? $instance['about'] : '';
        echo '<p>' . esc_html($about) . '</p>';

    }
}

// 5️⃣ Enregistrer le widget
function primotravel_register_about_widget() {
    register_widget('Primotravel_About_Widget');
}
add_action('widgets_init', 'primotravel_register_about_widget');

// 6️⃣ Créer une sidebar pour le widget
function primotravel_about_sidebar() {
    register_sidebar([
        'name'          => 'About content',
        'id'            => 'about',
        'description'   => 'Zone pour le CONTENT About',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '',
        'after_title'   => '',
    ]);
}
add_action('widgets_init', 'primotravel_about_sidebar');

// activation title
add_theme_support('title-tag');
