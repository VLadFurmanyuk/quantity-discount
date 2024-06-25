<?php 
$product_cats = artilab_get_product_category_ids();
$product_cat = $product_cats ? $product_cats[0] : '';
if ( have_rows('delivery_time_сategory', 'product_cat_' . $product_cat) && is_product() ) : 
?>
<div class="popup" id="delivery-time">
  <div class="popup_window">
    <div class="popup_close"></div>

    <div class="popup_title">
      <img src="<?= esc_url( artilab_discount_plugin_url( 'assets/img/delivery.svg', ARTILAB_DISCOUNT_PLUGIN_DIR ) ) ?>"
        alt="delivery">Lieferzeit
    </div>

    <div class="popup_sub-title">Einseitig bedruckte Wahlumschläge</div>

    <ul class="popup_info-list">
      <?php while( have_rows('delivery_time_сategory', 'product_cat_' . $product_cat[0]) ) : the_row(); ?>

      <li>
        <div class="title"><?php the_sub_field('title'); ?></div>
        <div class="text"><?php the_sub_field('description'); ?></div>
      </li>

      <?php endwhile; ?>
    </ul>
  </div>
</div>
<?php endif; ?>