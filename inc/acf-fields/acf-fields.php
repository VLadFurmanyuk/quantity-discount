<?php

if ( ! defined( 'ABSPATH' ) ) {
	// @codeCoverageIgnoreStart
	exit;
	// @codeCoverageIgnoreEnd
}

function arti_discount_acf_add_local_field_groups() {
    
  if( function_exists('acf_add_local_field_group') ):

    add_action( 'acf/include_fields', function() {
      if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
      }
    
      acf_add_local_field_group( array(
      'key' => 'group_666c07e39e3c4',
      'title' => 'Product discount',
      'fields' => array(
        array(
          'key' => 'field_666c07e31e53b',
          'label' => 'Product discount',
          'name' => 'arti_product_discount',
          'aria-label' => '',
          'type' => 'repeater',
          'instructions' => '',
          'required' => 0,
          'conditional_logic' => 0,
          'wrapper' => array(
            'width' => '',
            'class' => '',
            'id' => '',
          ),
          'layout' => 'table',
          'pagination' => 0,
          'min' => 0,
          'max' => 0,
          'collapsed' => '',
          'button_label' => 'Add Row',
          'rows_per_page' => 20,
          'sub_fields' => array(
            array(
              'key' => 'field_666c080a1e53c',
              'label' => 'More >',
              'name' => 'more',
              'aria-label' => '',
              'type' => 'number',
              'instructions' => '',
              'required' => 0,
              'conditional_logic' => 0,
              'wrapper' => array(
                'width' => '',
                'class' => '',
                'id' => '',
              ),
              'default_value' => '',
              'min' => '',
              'max' => '',
              'placeholder' => '',
              'step' => '',
              'prepend' => '',
              'append' => '',
              'parent_repeater' => 'field_666c07e31e53b',
            ),
            array(
              'key' => 'field_666c082b1e53d',
              'label' => 'Discount',
              'name' => 'discount',
              'aria-label' => '',
              'type' => 'number',
              'instructions' => '',
              'required' => 0,
              'conditional_logic' => 0,
              'wrapper' => array(
                'width' => '',
                'class' => '',
                'id' => '',
              ),
              'default_value' => '',
              'min' => '',
              'max' => '',
              'placeholder' => '',
              'step' => '',
              'prepend' => '',
              'append' => '',
              'parent_repeater' => 'field_666c07e31e53b',
            ),
            array(
              'key' => 'field_666c08441e53e',
              'label' => 'Description for list',
              'name' => 'description_for_list',
              'aria-label' => '',
              'type' => 'text',
              'instructions' => '',
              'required' => 0,
              'conditional_logic' => 0,
              'wrapper' => array(
                'width' => '',
                'class' => '',
                'id' => '',
              ),
              'default_value' => '',
              'maxlength' => '',
              'placeholder' => '',
              'prepend' => '',
              'append' => '',
              'parent_repeater' => 'field_666c07e31e53b',
            ),
          ),
        ),
      ),
      'location' => array(
        array(
          array(
            'param' => 'post_type',
            'operator' => '==',
            'value' => 'product',
          ),
        ),
      ),
      'menu_order' => 0,
      'position' => 'normal',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'hide_on_screen' => '',
      'active' => true,
      'description' => '',
      'show_in_rest' => 0,
    ) );
    } );
    
    
      
    
    endif;						
}

add_action('acf/init', 'arti_discount_acf_add_local_field_groups');