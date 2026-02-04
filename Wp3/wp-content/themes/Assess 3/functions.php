<?php
function assess3_enqueue_styles() {
  wp_enqueue_style('assess3-main-style', get_template_directory_uri() . '/styles/main.css');
}
add_action('wp_enqueue_scripts', 'assess3_enqueue_styles');



// Wordpress AdminBar
function remove_edit_profile_from_admin_bar($wp_admin_bar) {
    // Remove the "Edit Profile" link from the user menu
    $wp_admin_bar->remove_node('edit-profile');
}
add_action('admin_bar_menu', 'remove_edit_profile_from_admin_bar', 999);


// Multisite main page access
function multisite_login_redirect($redirect_to, $request, $user) {
  if (isset($user->roles) && is_array($user->roles)) {
    // Redirect to the current site's homepage
    return get_site_url();
  }
  return $redirect_to;
}
add_filter('login_redirect', 'multisite_login_redirect', 100, 3);




// Access Control
function restrict_home_access_to_admin() {
  if (is_front_page()) {
    if (!is_user_logged_in()) {
      wp_redirect(wp_login_url());
      exit;
    }

    if (!current_user_can('administrator')) {
      wp_redirect(home_url('/Home')); 
      exit;
    }
  }
}
add_action('template_redirect', 'restrict_home_access_to_admin');
