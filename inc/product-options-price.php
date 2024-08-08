<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}



// add custom field for variation product
add_action('woocommerce_variation_options_pricing', 'add_variation_design_options_price_field', 10, 3);

function add_variation_design_options_price_field($loop, $variation_data, $variation) {
    woocommerce_wp_text_input(
        array(
            'id' => 'design_options_price_' . $loop,
            'class' => 'short',
            'label' => __('Options Price', 'woocommerce'),
            'desc_tip' => true,
            'placeholder' => 'Default:0',
            'wrapper_class' => 'form-row form-row-first',
            'description' => __('Enter the options price here.', 'woocommerce'),
            'value' => get_post_meta($variation->ID, 'design_options_price', true),
            'data_type'=> 'price'
        )
    );
}

// Save custom field for variation product
add_action('woocommerce_save_product_variation', 'save_variation_design_options_price_field', 10, 2);

function save_variation_design_options_price_field($variation_id, $i) {
    $design_options_price = isset($_POST['design_options_price_' . $i]) ? $_POST['design_options_price_' . $i] : '';
    
    // Get current meta values
    $current_design_options_price = get_post_meta($variation_id, 'design_options_price', true);
    
    // Update or delete design_options_price meta
    if (!empty($design_options_price)) {
        update_post_meta($variation_id, 'design_options_price', esc_attr($design_options_price));
    } else {
        if (!empty($current_design_options_price)) {
            delete_post_meta($variation_id, 'design_options_price', $current_design_options_price);
        }
    }
    
}


add_filter( 'woocommerce_cart_item_subtotal', 'add_extra_amount_to_item_subtotal', 10, 3 );
function add_extra_amount_to_item_subtotal( $subtotal, $cart_item, $cart_item_key ) {
  $product_quantity = $cart_item['quantity'];
  $product_id = $cart_item['variation_id'] ?? 0;
  $design_options_price =  get_post_meta($product_id, 'design_options_price', true) ? get_post_meta($product_id, 'design_options_price', true) : null;
  // print_r($cart_item);
  if ( isset($design_options_price) ) {

      $extra_amount = get_post_meta($product_id, 'design_options_price', true) ? get_post_meta($product_id, 'design_options_price', true) : 0;

      $subtotal_numeric = wc_format_decimal( $subtotal );
      $subtotal_numeric += $extra_amount;
      $subtotal = wc_price( $subtotal_numeric );
  }

  return $subtotal;
}


// add summ to cart
function add_custom_fee_to_cart( $cart ) {
  if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;

  $options_summ = 0;

  foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
      $product_id = $cart_item['variation_id'] ? $cart_item['variation_id'] : $cart_item['product_id'];
      $design_options_price = get_post_meta( $product_id, 'design_options_price', true ) ? get_post_meta( $product_id, 'design_options_price', true ) : 0;

      if ( isset($design_options_price) ) {
          $options_summ += $design_options_price;
      }
  }
  
  if ( $options_summ > 0 ) {
      $cart->add_fee( __( 'Package price', 'postzustellungshuellen' ), $options_summ, true );
  }
}
add_action( 'woocommerce_cart_calculate_fees', 'add_custom_fee_to_cart', 10, 1 );

// change summ subtotal
function artilab_cart_subtotal( $cart_subtotal, $compound, $cart ) {
  $options_summ = 0;

  foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
      $product_id = $cart_item['variation_id'] ? $cart_item['variation_id'] : $cart_item['product_id'];
      $design_options_price = get_post_meta($product_id, 'design_options_price', true) ? get_post_meta($product_id, 'design_options_price', true) : 0;

      if ( isset($design_options_price) ) {
          $options_summ += $design_options_price;
      }
  }

  $cart_contents_total = $cart->get_cart_contents_total();
  $new_cart_subtotal = $cart_contents_total + $options_summ;

  return wc_price( $new_cart_subtotal );
}
add_filter( 'woocommerce_cart_subtotal', 'artilab_cart_subtotal', 10, 3 );