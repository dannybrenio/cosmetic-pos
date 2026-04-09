$(document).ready(function() {

    $('.orderReceivedConfirm').on('click', function() {
        var orderId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you confirm that you received the order?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
            reverseButtons: true,
            popup: 'swal2-popup',
            closeButton: 'swal2-close'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../ajax_handler/handler_order_table.php', 
                    type: 'POST',
                    data: { action: 'confimed_update_order_status', 
                    order_id: orderId 
                    },
                    success: function(response) {
                      //alert(response);
                      var check = JSON.parse(response); 
                          if (check.status === 'success') {           
                            // Swal.fire('Success!', 'Your Order is complete.', 'success');
                            console.log('Response:', response);
                            window.location.href = "customer.php?form=orders&page=orders";
                          } else {
                              alert('Failed');
                          }

                    },
                    error: function() {
                        Swal.fire('Error!', 'An error occurred while calling the function.', 'error');
                    }
                });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
              // Swal.fire('Cancelled', 'Your action for button ' + orderId + ' has been cancelled.', 'info');
            }   
        });
    });

  document.querySelectorAll('.review-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id'); 
            openReviewModal(productId);
        });
    });

    function openReviewModal(productId) {
        Swal.fire({
            title: 'Rate this Product',
            html: `
                <div class="star-rating">
                    <i class="star far fa-star" data-index="1"></i>
                    <i class="star far fa-star" data-index="2"></i>
                    <i class="star far fa-star" data-index="3"></i>
                    <i class="star far fa-star" data-index="4"></i>
                    <i class="star far fa-star" data-index="5"></i>
                </div>
                <textarea id="reviewText" placeholder="Write your review..." rows="4" cols="50"></textarea>
            `,
            showCancelButton: true,
            confirmButtonText: 'Submit Review',
            preConfirm: () => {
                const rating = document.querySelectorAll('.star.selected').length;
                const reviewText = document.getElementById('reviewText').value.trim();

                if (rating === 0) {
                    Swal.showValidationMessage('Please select a rating.');
                    return false;
                }

                if (reviewText === '') {
                    Swal.showValidationMessage('Review text cannot be empty.');
                    return false;
                }

                return fetch('../ajax_handler/handler_order_table.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=submit_review&productId=${productId}&rating=${rating}&reviewText=${encodeURIComponent(reviewText)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        return { rating: rating, reviewText: reviewText };
                    } else {
                        Swal.showValidationMessage(data.message || 'There was an error submitting your review.');
                        return false;
                    }
                })
                .catch(error => {
                    Swal.showValidationMessage('There was an error submitting your review.');
                    return false;
                });
            }
        });

       
        const stars = document.querySelectorAll('.star');
        stars.forEach((star, idx) => {
            star.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));

                stars.forEach((s, i) => {
                    if (i < index) {
                        s.classList.add('selected');
                        s.classList.remove('far');  
                        s.classList.add('fas');    
                    } else {
                        s.classList.remove('selected');
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });
    }
    
});