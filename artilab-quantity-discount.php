<?php
/*
Plugin Name: Artilab Quantity Discount
Description: Apply custom fixed discounts based on the quantity of products in WooCommerce.
Version: 1.2
Author: Artilab
*/

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly
}

// Define path and URL to the ACF plugin.
// define( 'MY_ACF_PATH', plugin_dir_path( __FILE__ ) . '/includes/acf/' );
// define( 'MY_ACF_URL', plugin_dir_path( __FILE__ ) . '/includes/acf/' );
// define( 'MY_ACF_FIELDS', plugin_dir_path( __FILE__ ) . '/includes/acf-fields/' );
define( 'ARTILAB_PATH_TEMPLATE', plugin_dir_path( __FILE__ ) . '/parts/' );

define( 'ARTILAB_DISCOUNT_PLUGIN', __FILE__ );
define( 'ARTILAB_DISCOUNT_PLUGIN_DIR', untrailingslashit( dirname( ARTILAB_DISCOUNT_PLUGIN ) ) );
require_once ARTILAB_DISCOUNT_PLUGIN_DIR . '/inc/functions.php';
require_once ARTILAB_DISCOUNT_PLUGIN_DIR . '/inc/product-options-price.php';
require_once ARTILAB_DISCOUNT_PLUGIN_DIR . '/inc/enqueue-script-style.php';
require_once ARTILAB_DISCOUNT_PLUGIN_DIR . '/inc/ajax/ajax-product.php';



function artilab_delivery_time_popup_template() {
  artilab_get_template_part( 'delivery-time' );
}
add_action( 'wp_footer', 'artilab_delivery_time_popup_template' );

// Check if WooCommerce is active
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

  // Remove default WooCommerce price actions
  add_action( 'woocommerce_init', 'arti_remove_default_price_actions' );

  function arti_remove_default_price_actions() {
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
  }

  // Function to get the last discount row from ACF repeater field
  function get_last_discount_row( $product_id ) {
    $discount = 0;
    if ( have_rows('arti_product_discount', $product_id) ) {
        while ( have_rows('arti_product_discount', $product_id) ) {
            the_row();
            $discount = get_sub_field('discount') ?? 0;
        }
    }
    return $discount;
  }

  // Function to calculate minimum price after applying discount
  function get_min_price_with_discount( $product ) {
    $product_id = $product->get_id();
    $max_price = $product->get_regular_price() ?? 0;
    $discount = get_last_discount_row( $product_id );

    // Check if the product is variable
    if ( $product->is_type('variable') ) {
        $available_variations = $product->get_available_variations();
        if ( ! empty( $available_variations ) ) {
            $first_variation = $available_variations[0];
            $max_price = $first_variation['display_regular_price'] ;
        }
    }
    
    $min_price = (float)$max_price - (float)$discount;
    return array( 'min_price' => $min_price, 'max_price' => $max_price );
  }

  // Apply custom discounts based on quantity
  function arti_apply_custom_discounts() {
    if ( is_admin() ) {
        return;
    }

    // Check if the discount has already been applied to avoid double application
    if ( did_action('woocommerce_before_calculate_totals') >= 2 ) {
        return;
    }

    $cart = WC()->cart;
    foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
        $product_id = $cart_item['product_id'];

        // Get custom discount fields
        $discounts = array();
        if ( have_rows('arti_product_discount', $product_id) ) {
            while ( have_rows('arti_product_discount', $product_id) ) {
                the_row();
                $more = get_sub_field('more');
                $discount = get_sub_field('discount');
                $discounts[] = array(
                    'more' => $more,
                    'discount' => $discount,
                );
            }
        }

        if ( ! empty( $discounts ) ) {
            $quantity = $cart_item['quantity'];
            $applicable_discount = 0;
            foreach ( $discounts as $range ) {
                if ( $quantity >= $range['more'] ) {
                    $applicable_discount = max($applicable_discount, $range['discount']);
                }
            }
            if ($applicable_discount > 0) {
                $price = $cart_item['data']->get_price();
                $new_price = $price - $applicable_discount;
                $cart_item['data']->set_price( $new_price );
            }
        }
    }
  }
  add_action( 'woocommerce_before_calculate_totals', 'arti_apply_custom_discounts', 99 );

  // Display discount table list on the single product page
  add_action( 'woocommerce_single_product_summary', 'arti_discount_table_list', 7 );
  function arti_discount_table_list(){ 
    global $product;
    $product_id = $product->get_id();
    ?>
<div class="s-product_about__right">
  <?php if ( have_rows('arti_product_discount', $product_id) ) : ?>
  <div class="title">Staffelpreise:</div>
  <ul class="price-list">
    <?php while( have_rows('arti_product_discount', $product_id) ) : the_row(); ?>
    <li><?php the_sub_field('description_for_list'); ?></li>
    <?php endwhile; ?>
  </ul>
  <?php endif; ?>
</div>
<?php
  }

  // Display prices in the product loop
  add_action( 'woocommerce_after_shop_loop_item_title', 'wahlumschlaege_shop_loop_cart_price', 4 );
  function wahlumschlaege_shop_loop_cart_price() { 
    global $product;
    $prices = get_min_price_with_discount( $product );
    $min_price = $prices['min_price'];
    $max_price = $prices['max_price'];
    $product_cats = artilab_get_product_category_ids();
    $product_cat = $product_cats ? $product_cats[0] : '';
    ?>
<div class="product-card_inner">
  <div class="product-card_price">
    <div class="product-card_price__main">Ab <?= wc_price( $min_price ) ?></div>
    <?php if ( $max_price != $min_price ) { ?>
    <div class="product-card_price__unit">Stückpreis <?= wc_price( $max_price ) ?></div>
    <?php } ?>
  </div>
  <a href="<?= esc_url( get_the_permalink() ) ?>" class="button button--yellow"><span>Details</span></a>
</div>
<div class="product-card_foot">(zzgl. 19 % MwSt. zzgl. Versandkosten)
  <?= get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) ? ' / Lieferzeit: ' . get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) : '' ?>
</div>
<?php
  }

  // Display price on the single product page for simple products
  add_action( 'woocommerce_before_add_to_cart_button', 'wahlumschlaege_single_product_price', 5 );
  function wahlumschlaege_single_product_price() {
    global $product;
    $product_cats = artilab_get_product_category_ids();
    $product_cat = $product_cats ? $product_cats[0] : '';


      if ( $product->is_type( 'simple' ) ) {
        $prices = get_min_price_with_discount( $product );
        $min_price = $prices['min_price'];
        $max_price = $prices['max_price'];
        ?>
<div class="price-main">Ab <?= wc_price( $min_price ) ?></div>
<div class="s-product_about__inner">
  <div class="col">
    <div class="price-unit col-title">Stückpreis <?= wc_price( $max_price ) ?></div>
    <p>zzgl. 19 % MwSt. zzgl. Versandkosten</p>
  </div>
  <div class="col">
    <?= get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) ? '<div class="price-unit col-title">Lieferzeit: ' . get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) . '</div>' : '' ?>
    <?php if ( have_rows('delivery_time_сategory', 'product_cat_' . $product_cat)  ) { ?>
    <p><span class="button--popup" data-target="delivery-time">Einzelheiten</span></p>
    <?php } ?>
  </div>
</div>
<?php
      }
  }

  // Display price on the single product page for variable products
  add_action( 'woocommerce_before_variations_form', 'wahlumschlaege_single_product_variation_price', 5 );
  function wahlumschlaege_single_product_variation_price() {
    global $product;
    $product_cats = artilab_get_product_category_ids();
    $product_cat = $product_cats ? $product_cats[0] : '';
    if ( $product->is_type('variable') ) {
      $prices = get_min_price_with_discount( $product );
      $min_price = $prices['min_price'];
      $max_price = $prices['max_price'];
      ?>
<div class="price-main">Ab <?= wc_price( $min_price ) ?></div>
<div class="s-product_about__inner">
  <div class="col">
    <div class="price-unit col-title">Stückpreis <?= wc_price( $max_price ) ?></div>
    <p>zzgl. 19 % MwSt. zzgl. Versandkosten</p>
  </div>
  <div class="col">
    <?= get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) ? '<div class="price-unit col-title">Lieferzeit: ' . get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) . '</div>' : '' ?>
    <?php if ( have_rows( 'delivery_time_сategory', 'product_cat_' . $product_cat ) ) { ?>
    <p>
      <span class="button--popup" data-target="delivery-time">Einzelheiten</span>
    </p>
    <?php } ?>
  </div>
</div>
<?php
    }
  }

} else {
  add_action( 'admin_notices', 'arti_woocommerce_inactive_notice' );
  function arti_woocommerce_inactive_notice() {
    ?>
<div class="error">
  <p><?php _e( 'Artilab Quantity Discount requires WooCommerce to be installed and active.', 'arti' ); ?></p>
</div>
<?php
  }
}

add_action( 'woocommerce_after_add_to_cart_button', 'wahlumschlaege_single_product_delivery_popup_btn', 30 );
function wahlumschlaege_single_product_delivery_popup_btn(){ 
  $product_cats = artilab_get_product_category_ids();
  $product_cat = $product_cats ? $product_cats[0] : '';
  ?>
<div class="s-product_about__inner mob">

  <?= get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) ? '<div class="price-unit col-title">Lieferzeit: ' . get_field( 'delivery_time_preview', 'product_cat_' . $product_cat ) . '</div>' : '' ?>
  <?php if ( have_rows( 'delivery_time_сategory', 'product_cat_' . $product_cat ) ) { ?>
  <p><span class="button--popup" data-target="delivery-time">Einzelheiten</span></p>
  <?php } ?>
</div>
<?php }