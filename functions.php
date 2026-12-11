<?php

// Aktivera menyer
add_action("init", "register_my_menus");

function register_my_menus() {
    register_nav_menus(
        array(
            "main-menu" => __("Huvudmeny")
        )
    );
}

// Aktivera utvald bild
add_theme_support("post-thumbnails");

// Aktivera widget area i sidfoten
add_action('widgets_init', 'footer_widget_init');

function footer_widget_init() {
    register_sidebar(array(
        'name'          => 'Sidfot info',
        'id'            => 'footer-info',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}