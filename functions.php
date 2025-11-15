<?php

    function my_custom_post_type() {
        register_nav_menus(
            array(
                'main-menu' =>__( 'Main menu' ),
            )
        );

        register_post_type('baking',
            array(
                'labels'      => array(
                    'name'          => __('Baking pics', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-buddicons-community',
            )
        );

        register_post_type('portrait',
            array(
                'labels'      => array(
                    'name'          => __('Portrait pics', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-format-gallery',
            )
        );

        register_post_type('dirkfunction',
            array(
                'labels'      => array(
                    'name'          => __('Functions pics', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-buddicons-tracking',
            )
        );

        register_post_type('landscape',
            array(
                'labels'      => array(
                    'name'          => __('Landscapes pics', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-palmtree',
            )
        );

        register_post_type('art',
            array(
                'labels'      => array(
                    'name'          => __('Art pics', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-art',
            )
        );

        register_post_type('videos',
            array(
                'labels'      => array(
                    'name'          => __('Videos', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-format-video',
            )
        );

        register_post_type('slideshow',
            array(
                'labels'      => array(
                    'name'          => __('Slideshow pics', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-update',
            )
        );

        register_post_type('profile',
            array(
                'labels'      => array(
                    'name'          => __('Profile pic', 'textdomain'),
                ),
                    'public'      => true,
                    'has_archive' => true,
                    'menu_icon' => 'dashicons-buddicons-replies',
            )
        );

        register_post_type('contact',
        array(
            'labels'      => array(
                'name'          => __('Email', 'textdomain'),
            ),
                'public'      => true,
                'has_archive' => true,
                'menu_icon' => 'dashicons-email-alt',
        )
    );
    }

    add_action('init', 'my_custom_post_type');

    function load_my_scripts() {
        if (!is_admin()) {
            wp_enqueue_style( 'style', get_stylesheet_uri() );
            wp_register_script('myscript', get_stylesheet_directory_uri().'/assets/js/mainjs.js',false, '1.0', true );
            wp_enqueue_script('myscript');
            wp_register_script('mixitup', get_stylesheet_directory_uri().'/assets/js/img_slider_new.js',false, '1.0', true );
            wp_enqueue_script('mixitup');
        }
    }

    add_action( 'wp_enqueue_scripts', 'load_my_scripts' );


    function my_login_logo() { ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/assets/img/about/DIRK_Logo.png);
		height: 385px;
		width: 316px;
		background-size: 316px 385px;
		background-repeat: no-repeat;
        }
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_logo' );

?>
