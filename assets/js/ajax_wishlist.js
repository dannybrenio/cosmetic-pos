
   // function addToCart(product_id, product_price) {
    function addToWishlist(element) {

        var product_id = $(element).data('product-id');
      var product_price = $(element).data('product-price');

       // console.log(product_price);
       // console.log(product_id);
        $.ajax({
            url: '../ajax_handler/handler_wishlist.php',
            type: 'POST',
            data: {action: 'add_to_wishlist',
					product_id: product_id,
					product_price: product_price
            },
            success: function(response) {
                // vital checker
                //alert(response);
               // alert(product_price);
                var result = JSON.parse(response);
                console.log(result.status);
                if (result.status === 'success') {

                     showWishlistModal();
				             verifyWishlist();
                } else if(result.status === 'exists') {
                 // alert(result.status);

                 confirmationWishList(product_id, product_price);
                     verifyWishlist();
                }else{
                  alert("Cannot use this feature");
                }
            },
            error: function(xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    }

    function verifyWishlist(){
        $.ajax({
            url: '../ajax_handler/handler_wishlist.php',
            type: 'POST',
            data: {action: 'verify_wishlist'
            },
            success: function(response) {
                var result = JSON.parse(response);
               // alert(response);
                var wishlistTxt = 'WISHLIST:';
                $('#wishlistCountValue').text(wishlistTxt + " " + result.wishlistCount);
                $('#wishlistCountValueMob').text(wishlistTxt + " " + result.wishlistCount);
            },
            error: function(xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    }

	    function showWishlistModalExists() {
          Swal.fire({
            html: `
              <div>
                <img class="custom-image" src="../../assets/img/modal/warning.png" alt="Check Icon">
                <div class="custom-message">Product Already In  <br> Wishlist</div>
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

    function showWishlistModal() {
        Swal.fire({
          html: `
            <div>
              <img class="custom-image" src="../../assets/img/modal/check.png" alt="Check Icon">
              <div class="custom-message">Wishlist Added <br> Successfully!</div>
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

  function confirmationWishList(product_id, product_price) {
    Swal.fire({
        title: 'Product Already in Wishlist?',
        text: "Do you want to add it to your cart?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // AJAX request to update order status
            $.ajax({
              url: '../ajax_handler/handler_wishlist.php',
              type: 'POST',
              data: {
                  action: 'exists_then_add_cart',
                  product_id: product_id,
                  product_price: product_price
              },
                success: function(response) {
                  //alert(response);
                    try {
                        var check = JSON.parse(response); // Safely parse JSON response

                        if (check.status === 'success') {
                           // Swal.fire('Success!', 'Wishlist Added to Cart!', 'success');
                            console.log('Response:', response);


                            window.location.href = "customer.php?form=cart&page=cart";
                        } else {
                            Swal.fire('Failed!', check.message || 'Operation failed.', 'error');
                            console.log('Response:', response);
                        }
                    } catch (error) {
                        Swal.fire('Error!', 'Invalid response from server.', 'error');
                        console.error('JSON Parse Error:', error);
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error!', 'An error occurred while processing your request.', 'error');
                    console.error('AJAX Error:', status, error);
                }
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            //Swal.fire('Cancelled', 'Your action has been cancelled.', 'info');
        }
    });
}

  $(document).ready(function() {
    verifyWishlist();
    });

   // $('.button-cart').click(function() {
      //  var product_id = $(this).data('product-id');
     //   var product_price = $(this).data('product-price');

    //    addToCart(product_id, product_price);
    //});
