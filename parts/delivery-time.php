<?php 
$product_cat = artilab_get_product_category_ids();
print_r($product_cat);
if ( have_rows('delivery_time_сategory', 'product_cat_' . $product_cat) ) : ?>
<div class="popup" id="delivery-time">
  <div class="popup_window">
    <div class="popup_close"></div>

    <div class="popup_title">
      <img src="<?= esc_url( wpsl_list_plugin_url( 'assets/img/delivery.svg', WPSL_ADDRESS_PLUGIN_DIR ) ) ?>"
        alt="delivery">Lieferzeit
    </div>

    <div class="popup_sub-title">Einseitig bedruckte Wahlumschläge</div>

    <ul class="popup_info-list">
      <?php while( have_rows('delivery_time_сategory') ) : the_row(); ?>

      <li>
        <div class="title"><?php the_sub_field('title'); ?></div>
        <div class="text"><?php the_sub_field('description'); ?></div>
      </li>

      <?php endwhile; ?>
    </ul>
  </div>
</div>
<?php endif; ?>