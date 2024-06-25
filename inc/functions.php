<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Returns the URL to a plugin file.
 *
 * @param string $path File path relative to the plugin root directory.
 * @return string URL.
 */
// Check if the function 'artilab_discount_plugin_url' already exists to avoid redeclaration.
if ( ! function_exists( 'artilab_discount_plugin_url' ) ) {

    // Define the function 'artilab_discount_plugin_url' with an optional parameter '$path'.
    function artilab_discount_plugin_url( $path = '' ) {
        // Get the plugin URL using the 'plugins_url' 
        $url = plugins_url( $path, ARTILAB_DISCOUNT_PLUGIN );

        // Check if the site is accessed over SSL and if the URL starts with 'http:'.
        if ( is_ssl() && 'http:' == substr( $url, 0, 5 ) ) {
            // Replace 'http:' with 'https:' to ensure the URL uses SSL.
            $url = 'https:' . substr( $url, 5 );
        }

        // Return the possibly modified URL.
        return $url;
    }
    
}


function artilab_get_product_category_ids() {
  if ( is_product() ) {
      global $post;
      $terms = get_the_terms( $post->ID, 'product_cat' );
      if ( $terms && ! is_wp_error( $terms ) ) {
          $category_ids = wp_list_pluck( $terms, 'term_id' );
          return $category_ids;
      }
  }
  return [];
}


function artilab_get_template_part( $slug, $name = null ) {
    // Виконуємо перевірку, чи файл шаблону знаходиться в темі
    $template = '';
    if ( $name ) {
        $template = locate_template( array( "{$slug}-{$name}.php", "{$slug}.php" ) );
    }

    // Якщо файл не знайдено в темі, підключаємо файл з плагіна
    if ( ! $template && $name && file_exists( ARTILAB_PATH_TEMPLATE  . "{$slug}-{$name}.php" ) ) {
        $template = ARTILAB_PATH_TEMPLATE . "{$slug}-{$name}.php";
    } elseif ( ! $template && file_exists( ARTILAB_PATH_TEMPLATE  . "{$slug}.php" ) ) {
        $template = ARTILAB_PATH_TEMPLATE. "{$slug}.php";
    }

    // Підключаємо файл шаблону
    if ( $template ) {
        load_template( $template, false );
    }
}