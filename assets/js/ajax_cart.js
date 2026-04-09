
   // function addToCart(product_id, product_price) {
    function addToCart(element) {
        console.log("add to cart on shops");

        var product_id = $(element).data('product-id');
      var product_price = $(element).data('product-price');

        console.log(product_price);
        console.log(product_id);
        $.ajax({
            url: '../ajax_handler/handler_cart.php',
            type: 'POST',
            data: {action: 'add_to_cart',
					productId: product_id,
					productPrice: product_price
            },
            success: function(response) {
                // vital checker
                //alert(response);
                var result = JSON.parse(response);
                if (result.status === 'success') {
                    showCustomModal();
				            verifyCart();
                } else {
                    alert('Cannot use this feature');
                    //console.log("ERROR IN HERE");
                }
            },
            error: function(xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    }

    function verifyCart(){
        $.ajax({
            url: '../ajax_handler/handler_cart.php',
            type: 'POST',
            data: {action: 'verify_cart'
            },
            success: function(response) {
                //alert(response);
                var result = JSON.parse(response);
                $('#countValue').text(result.cartNum);
                $('#priceValue').text(result.totalPrice);
                $('#countValueMob').text(result.cartNum);
                $('#priceValueMob').text(result.totalPrice);
            },
            error: function(xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    }

	    function showCustomModal() {
          Swal.fire({
            html: `
              <div>
                <img class="custom-image" src="../../assets/img/modal/check.png" alt="Check Icon">
                <div class="custom-message">Cart Updated <br> Successfully!</div>
              </div>
              `,
          showCloseButton: true,
          showConfirmButton: false,
          customClass: {
          popup: 'swal2-popup',
          closeButton: 'swal2-close'
        },
       // didClose: () => {
        //  const btn = document.getElementById('addToCartBtn');
      //    btn.classList.add('btn-custom-success');
      //    btn.textContent = 'Added to Cart';
      //  }
      });
    }







    $(document).ready(function() {
    verifyCart();
    });

   // $('.button-cart').click(function() {
      //  var product_id = $(this).data('product-id');
     //   var product_price = $(this).data('product-price');

    //    addToCart(product_id, product_price);
    //});
