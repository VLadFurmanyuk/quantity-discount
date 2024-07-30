jQuery(document).ready(function($) {

  let timeout;
  $(document).on('change', '.woocommerce .qty', function() {
      if (timeout !== undefined) {
          clearTimeout(timeout);
      }
  
  
          let thisEl = $(this);
          let qty = thisEl.val();
          let variation_id = $('form.cart [name="variation_id"]') ? $('form.cart [name="variation_id"]').val() : null ;
          let product_id =  $('form.cart [name="product_id"]') ? $('form.cart [name="product_id"]').val() : null;
          // let hash = thisEl.parents('.order_product').find('.remove').data('cart_item_key'); // Get the product hash
          
          timeout = setTimeout(function() {
            getProductPrice(product_id, variation_id, qty);
            // console.log( getProductPrice(hash, thisEl) );
            //  alert(11);
             
          }, 500);
  
      
  });
  function getProductPrice(product_id, variation_id, qty) {
  
    $.ajax({
        url: ajax_object.ajax_url,
        type: 'POST',
        data: {
            action: 'artilab_get_single_product_price',
            product_id: product_id,
            variation_id: variation_id,
            qty: qty
        },
        success: function(response) {
            // console.log(response);
            if (response.success) {
                let productPrice = response.data.product_price;
                $('.price-unit.col-title span').html(productPrice);
  
                // thisEl.parents('.order_product').find('.order_product__total .row:first-child .val').html(productPrice);
                // thisEl.parents('.order_product').find('.order_product__total .row .val.summa').html(productSum);
            } else {
                console.log('Error retrieving product price');
            }
        },
        error: function() {
            console.log('Ajax error retrieving product price');
        }
    });
  }
  });