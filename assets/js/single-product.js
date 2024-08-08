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
          
          timeout = setTimeout(function() {
            getProductPrice(product_id, variation_id, qty);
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