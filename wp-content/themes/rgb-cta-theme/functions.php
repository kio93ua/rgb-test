<?php
if (!defined('ABSPATH')) exit;

require get_template_directory() . '/inc/assets.php';


add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  register_nav_menus([
    'primary' => __('Primary Menu', 'rgb'),
  ]);
});


add_filter('upload_mimes', function ($mimes) {
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
});
