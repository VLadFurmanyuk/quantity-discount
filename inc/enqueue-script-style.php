<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}


function price_logic_enqueue_admin_scripts() {
  if ( ! is_product() ) return;
  
  wp_enqueue_script('single-product-script', artilab_discount_plugin_url('assets/js/single-product.js'), array(), null, true);
  wp_localize_script('single-product-script', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));


}
add_action('wp_enqueue_scripts', 'price_logic_enqueue_admin_scripts');