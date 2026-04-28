<?php

function wptheme_script_enqueue() {

    wp_enqueue_style(
        'customstyle',
        get_template_directory_uri() . '/css/app.css',
        array(),
        '1.0',
        'all'
    );

    wp_enqueue_script(
        'customjs',
        get_template_directory_uri() . '/js/app.js',
        array(),
        '1.0',
        true
    );

}

add_action('wp_enqueue_scripts', 'wptheme_script_enqueue');

function my_register_cakes_post_type() {
    register_post_type('cake', [
        'labels' => [
            'name' => 'Cakes',
            'singular_name' => 'Cake',
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true, // important for Gutenberg + REST API
        'menu_icon' => 'dashicons-buddicons-community',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite' => ['slug' => 'cakes'],
    ]);
}
add_action('init', 'my_register_cakes_post_type');


// 1. Redirect users after login
add_filter('login_redirect', function ($redirect_to, $request, $user) {

    if (!($user instanceof WP_User)) {
        return $redirect_to;
    }

    // Users who can edit posts (admin, editor, author)
    if (user_can($user, 'edit_posts')) {
        return admin_url();
    }

    // Subscribers go to homepage (change if needed)
    return home_url('/');
}, 10, 3);



// 2. Redirect after login
add_filter('login_redirect', function ($redirect_to, $request, $user) {

    if (!($user instanceof WP_User)) {
        return $redirect_to;
    }

    // Subscribers go to homepage after login
    if (in_array('subscriber', (array) $user->roles, true)) {
        return home_url('/');
    }

    // Admins/editors/authors go to dashboard
    return admin_url();

}, 10, 3);


// 3. Dynamic menu: Login / Dashboard / Logout
add_filter('wp_nav_menu_items', function ($items, $args) {

    if (is_user_logged_in()) {

        $items .= '<li><a href="' . esc_url(admin_url()) . '">Dashboard</a></li>';
        $items .= '<li><a href="' . esc_url(wp_logout_url(home_url('/'))) . '">Logout</a></li>';

    } else {

        $items .= '<li><a href="' . esc_url(wp_login_url(home_url('/'))) . '">Login</a></li>';
    }

    return $items;

}, 10, 2);


?>

