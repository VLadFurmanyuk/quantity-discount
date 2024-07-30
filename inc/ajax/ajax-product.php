<?php
if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly
}



function artilab_get_single_product_price() {
  // Sanitize and validate input data
  $product_id = isset($_POST['product_id']) ? sanitize_text_field($_POST['product_id']) : null;
  $variation_id = isset($_POST['variation_id']) ? sanitize_text_field($_POST['variation_id']) : null;
  $quantity = isset($_POST['qty']) ? intval($_POST['qty']) : null;

  if (!$product_id || !$quantity || $quantity <= 0) {
      wp_send_json_error(array('error' => 'Invalid input data'));
      wp_die();
  }

  $product = wc_get_product($product_id);
  if( $variation_id ){
    $product = wc_get_product($variation_id);
  }

  if (!$product) {
      wp_send_json_error(array('error' => 'Product not found'));
      wp_die();
  }

  $product_price = $product->get_price();

  $discounts = array();
  if (have_rows('arti_product_discount', $product_id)) {
      while (have_rows('arti_product_discount', $product_id)) {
          the_row();
          $more = get_sub_field('more');
          $discount = get_sub_field('discount');

          // Ensure the values are numeric
          if (is_numeric($more) && is_numeric($discount)) {
              $discounts[] = array(
                  'more' => floatval($more),
                  'discount' => floatval($discount),
              );
          }
      }
  }

  $price = $product_price; // Use the sanitized $product_price

  if (!empty($discounts)) {
      $applicable_discount = 0;
      foreach ($discounts as $range) {
          if ($quantity >= $range['more']) {
              $applicable_discount = max($applicable_discount, $range['discount']);
          }
      }
      if ($applicable_discount > 0) {
          $price -= $applicable_discount;
      }
  }

  wp_send_json_success(array('product_price' => wc_price($price)));
  wp_die();
}

add_action('wp_ajax_artilab_get_single_product_price', 'artilab_get_single_product_price');
add_action('wp_ajax_nopriv_artilab_get_single_product_price', 'artilab_get_single_product_price');