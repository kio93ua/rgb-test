<?php
if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
  // стилі теми
  wp_enqueue_style('rgb-theme', get_template_directory_uri() . '/assets/css/theme.css', [], '1.0');
  // скрипт теми (для дрібних взаємодій)
  wp_enqueue_script('rgb-theme', get_template_directory_uri() . '/assets/js/theme.js', [], '1.0', true);
});
