$(document).ready(function() {
    $('.shade-dropdown').on('change', function() {
        console.log("dropdown func");
        var shadeId = $(this).val();
        var productId = $(this).data('product-id');
        var cartId = $(this).data('cart-id');
        var selectedShadeText = $(this).find('option:selected').text();
        console.log(shadeId);
        console.log(productId);
        console.log(cartId);
        console.log(selectedShadeText);
        $.ajax({
          url: '../ajax_handler/handler_cart_table.php', 
            type: 'POST',
            data: {
                action: "variant_swap",
                product_id: productId,
                cart_id: cartId,
                shade_id: shadeId
            },
            success: function(response) {
               // alert(response);
             var result = JSON.parse(response); 
                if (result.status === 'success') {           
                    let cartIdTrimed = cartId.trim();
                     let variantClass = 'td.variant-' + cartIdTrimed;
                    $(variantClass).text(selectedShadeText);
                } else {
                    alert('Failed to update shade');
                }
            },
            error: function() {
                alert('Error updating shade');
            }
        });
    });


    function updateTotalPrice() {
        let totalPrice = 0;
     
        $('.product-checkbox:checked').each(function() {
            console.log("checkbox function");
            let price = parseFloat($(this).data('price')); 
            let id = $(this).data('id'); 
            var checkbox = document.getElementById('quantitycart-' + id);
            let quantity = checkbox.value; 
            //alert('Checkbox value: ' + checkbox.value); 

          //  console.log(price);
          //  console.log(id);
           // console.log(quantity);
            totalPrice += price * quantity; 
        });
        $('#totalPrice').text(totalPrice.toFixed(2)); // Update the total price
    }


    $('.product-checkbox').on('change', function() {
        updateTotalPrice();
    });

    $('.product-quantity').on('input', function() {
        updateTotalPrice();
    });

    function updateQuantity(id, action) {
        $.ajax({
            url: '../ajax_handler/handler_cart.php',
            type: 'POST',
            data: { cart_id: id, action: action },
            success: function(response) {
                $('#quantity-' + id).html(response);
                $('#quantitycart-' + id).val(response);
                updateTotalPrice();
                //$(this).val(response);
                verifyCart();
            }
        });
    }
    

    $(document).on('click', '.increment', function() {
        var id = $(this).data('id');
        updateQuantity(id, 'increment');
    });
    
    $(document).on('click', '.decrement', function() {
        var id = $(this).data('id');
        updateQuantity(id, 'decrement');

});

});
































