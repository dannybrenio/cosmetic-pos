
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href='Home.php'>home</a></li>
                            <li>product details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->


    <?php
//include("../../../config/connection.php");

if(isset($_GET['product'])){
    $product_id = $_GET['product'];

    $stmt = "SELECT products.*, products_image.product_image_name, products_image.product_image_name_alt, products_image.product_image_name_color, products_price.stock_id,  products_price.product_price, products_price.product_stock
    FROM products
    LEFT JOIN products_image
    ON products.product_id = products_image.product_id
    LEFT JOIN products_price
    ON products.product_id = products_price.product_id
    WHERE products_price.product_stock > 0 && products.product_status != 0 && products.product_id = $product_id
    GROUP BY product_id";

    $result = $con->query($stmt);
    if($result->num_rows > 0){
        $rows =  $result->fetch_assoc();
          $prod_id = $rows['product_id'];
          $prod_name = $rows['product_name'];
          $prod_unit = $rows['product_unit'];
          $prod_quantity = $rows['product_quantity'];
          $prod_description = $rows['product_description'];
          $prod_image_main = $rows['product_image_name'];
          $prod_image_alt = $rows['product_image_name_alt'];
          $prod_image_color = $rows['product_image_name_color'];
          $stock_id = $rows['stock_id'];
          $price = $rows['product_price'];
          $stock = $rows['product_stock'];
          $date = $rows['created_at'];
    }


}

?>


<?php
// Assuming you already have $prod_id, $prod_name, $prod_description, etc. from the previous query

// Fetch product reviews along with the user name
$review_stmt = "
    SELECT feedbacks.*, users.user_name
    FROM feedbacks
    LEFT JOIN users ON feedbacks.user_id = users.user_id
    WHERE feedbacks.product_id = '$prod_id'
";
$reviews_result = $con->query($review_stmt);
$reviews_count = $reviews_result->num_rows;
?>


    <!--product details start-->
    <div class="product_details mb-60">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-5">
                    <div class="product-details-tab">
                        <div id="img-1" class="zoomWrapper single-zoom">

                            <a href="#">
                                <img id="zoom1" src="../../images/<?php echo  $prod_image_main ?>"
                                    data-zoom-image="../../images/<?php echo   $prod_image_main ?>" alt="big-1">
                            </a>


                        </div>
                        <div class="single-zoom-thumb">
                            <ul class="s-tab-zoom owl-carousel single-product-active" id="gallery_01">
                                <!-- image main -->
                                <li class="active">
                                    <a href="#" class="elevatezoom-gallery" data-update=""
                                        data-image="../../images/<?php echo  $prod_image_main ?>"
                                        data-zoom-image="../../images/<?php echo  $prod_image_main ?>">
                                        <img src="../../images/<?php echo  $prod_image_main ?>" alt="can't load image" />
                                    </a>

                                </li>
                                  <!-- image alt -->
                                <li>
                                    <a href="#" class="elevatezoom-gallery" data-update=""
                                        data-image="../../images/<?php echo  $prod_image_alt ?>"
                                        data-zoom-image="../../images/<?php echo   $prod_image_alt ?>">
                                        <img src="../../images/<?php echo  $prod_image_alt ?>" alt="can't load image" />
                                    </a>

                                </li>
                                <!-- image color -->
                                <li>
                                    <a href="#" class="elevatezoom-gallery" data-update=""
                                        data-image="../../images/<?php echo   $prod_image_color ?>"
                                        data-zoom-image="../../images/<?php echo  $prod_image_color ?>">
                                        <img src="../../images/<?php echo  $prod_image_color ?>" alt="can't load image" />
                                    </a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-7">
                    <div class="product_d_right">

                            <div class="productd_title_nav">
                                <h1><a href="#"><?php echo $prod_name?></a></h1>
                            </div>

                            <div class=" product_ratting">
                                <ul>
                                    <li><a href="#"><i class="ion-android-star"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star"></i></a></li>
                                    <li><a href="#"><i class="ion-android-star"></i></a></li>
                                    <!-- <li class="review"><a href="#"> (customer review ) </a></li> -->
                                </ul>
                            </div>
                            <div class="price_box">
                                <span class="current_price">₱<?php echo $price?></span>

                            </div>
                            <div class="product_desc">
                                <p><?php echo $prod_description ?></p>
                            </div>
                            <div class="product_variant color">
                              <h3>Available Shades:</h3>
                            </div>

                                <div class="product_variant size">
                                <form id="productform">
                                    <input type="hidden" name="product_id" value="<?php echo $rows['product_id'] ?>">
                                    <input type="hidden" name="product_name" value="<?php echo $rows['product_name'] ?>">
                                    <input type="hidden" name="product_price" value="<?php echo $rows['product_price'] ?>">
                                    <input type="hidden" name="stock_id" value="<?php echo $rows['stock_id'] ?>">


                                    <label for="color2"></label>
                                    <select class="select_option" id="color2" name="product_disp_shade">
                                    <?php

                                        include("../../config/connection.php");

                                        $stmt = "SELECT products_shade.product_id, shades.shade_name
                                        FROM products_shade
                                        JOIN shades ON products_shade.shade_id = shades.shade_id
                                        WHERE products_shade.product_id = '$prod_id'";

                                            $result = $con->query($stmt);

                                            if($result->num_rows > 0){
                                                while($row = $result->fetch_assoc()){
                                            echo '<option value="' .htmlspecialchars($row['shade_name']). '"> ' .htmlspecialchars($row['shade_name']). '</option>';
                                                }
                                            } else {
                                            echo '<option value="">No ShadesFound</option>';
                                                }

                                            ?>
                                    </select>
                                    <br>
                                    </div>
                                            <div class="product_variant quantity">
                                            <label>quantity</label>
                                            <input min="1" max="100" value="1" type="number" name="product_quantity">
                                            <button class="button" type="submit">add to cart</button>
                                        </div>
                                        <div class=" product_d_action">
                                            <ul>
                                            <!-- <li><a href="#" id="wishlistButton" title="Add to wishlist">+ Add to Wishlist</a></li> -->
                                            </ul>
                                        </div>
                                    </form>

                        <div class="priduct_social">
                            <ul>
                                <li><a class="facebook" href="https://www.facebook.com/dalisaymaryjoyL" title="facebook"><i class="fa fa-facebook"></i>
                                        Like</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--product details end-->


    <!--product info start-->
    <div class="product_d_info mb-57">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="product_d_inner">
                        <div class="product_info_button">
                            <ul class="nav" role="tablist">
                                <li>
                                    <a class="active" data-bs-toggle="tab" href="#info" role="tab" aria-controls="info"
                                        aria-selected="false">Description</a>
                                </li>
                                <li>
                                    <a data-bs-toggle="tab" href="#reviews" role="tab" aria-controls="reviews"
                                        aria-selected="false">Reviews (<?php echo $reviews_count; ?>)</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="info" role="tabpanel">
                                <div class="product_info_content">
                                    <p><?php echo $prod_description ?></p>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="reviews" role="tabpanel">
                                <div class="reviews_wrapper">
                                    <h2><?php echo $reviews_count; ?> review(s) for <?php echo $prod_name; ?></h2>

                                    <?php while ($review = $reviews_result->fetch_assoc()): ?>
                                    <div class="reviews_comment_box">
                                        <div class="comment_thmb">
                                            <img src="" alt="">
                                        </div>
                                        <div class="comment_text">
                                            <div class="reviews_meta">
                                                <div class="star_rating">
                                                    <ul>
                                                      <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                                         <li><a href="#"><i class="ion-android-star"></i></a></li>
                                                     <?php endfor; ?>
                                                    </ul>
                                                </div>
                                                <p><strong><?php echo htmlspecialchars($review['user_name']); ?></strong> - <?php echo $review['feedback_date']; ?></p>
                                                <span><?php echo htmlspecialchars($review['comment']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>



                                    <!--
                                    <div class="comment_title">
                                        <h2>Add a review </h2>
                                        <p>Your email address will not be published. Required fields are marked </p>
                                    </div>
                                    <div class="product_ratting mb-10">
                                        <h3>Your rating</h3>
                                        <ul>
                                            <li><a href="#"><i class="ion-android-star"></i></a></li>
                                            <li><a href="#"><i class="ion-android-star"></i></a></li>
                                            <li><a href="#"><i class="ion-android-star"></i></a></li>
                                            <li><a href="#"><i class="ion-android-star"></i></a></li>
                                            <li><a href="#"><i class="ion-android-star"></i></a></li>
                                        </ul>
                                    </div>

                                    <div class="product_review_form">
                                        <form action="#">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label for="review_comment">Your review </label>
                                                    <textarea name="comment" id="review_comment"></textarea>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <label for="author">Name</label>
                                                    <input id="author" type="text">

                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <label for="email">Email </label>
                                                    <input id="email" type="text">
                                                </div>
                                            </div>
                                            <button type="submit">Submit</button>
                                        </form>
                                      -->








                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--product info end-->


    <!--product area start-->
    <!-- <section class="product_area related_products mb-57">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title psec_title">
                        <h2>Related Products</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="product_carousel product_column4 owl-carousel">
                    <div class="col-lg-3">
                        <article class="single_product">




                            <figure>
                              <div class="single_product">
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.php"><img
                                            src="assets/img/product/product6.png" alt=""></a>
                                    <a class="secondary_img" href="product-details.php"><img
                                            src="assets/img/product/product7.png" alt=""></a>
                                    <div class="action_links">
                                        <ul>
                                            <li class="wishlist"><a href="wishlist.php"
                                                    title="Add to Wishlist"><i
                                                        class="icon-heart icons"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <h4 class="product_name"><a href="product-details.html">Product Name</a>
                                    </h4>
                                    <div class="price_box">
                                        <span class="old_price">₱183.00</span>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">+ Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                      <article class="single_product">

                          <figure>
                            <div class="single_product">
                              <div class="product_thumb">
                                  <a class="primary_img" href="product-details.php"><img
                                          src="assets/img/product/product6.png" alt=""></a>
                                  <a class="secondary_img" href="product-details.php"><img
                                          src="assets/img/product/product7.png" alt=""></a>




                                  <div class="action_links">
                                      <ul>
                                          <li class="wishlist"><a href="wishlist.php"
                                                  title="Add to Wishlist"><i
                                                      class="icon-heart icons"></i></a></li>
                                      </ul>
                                  </div>

                              </div>
                                <figcaption class="product_content">
                                    <h4 class="product_name"><a href="product-details.html">Product Name</a>
                                    </h4>
                                    <div class="price_box">
                                        <span class="old_price">₱178.00</span>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">+ Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>




                        </article>
                    </div>


                    <div class="col-lg-3">


                      <article class="single_product">
                          <figure>
                            <div class="single_product">
                              <div class="product_thumb">
                                  <a class="primary_img" href="product-details.php"><img
                                          src="assets/img/product/product6.png" alt=""></a>
                                  <a class="secondary_img" href="product-details.php"><img
                                          src="assets/img/product/product7.png" alt=""></a>
                                  <div class="action_links">
                                      <ul>
                                          <li class="wishlist"><a href="wishlist.php"
                                                  title="Add to Wishlist"><i
                                                      class="icon-heart icons"></i></a></li>
                                      </ul>
                                  </div>
                              </div>

                                <figcaption class="product_content">
                                    <h4 class="product_name"><a href="product-details.html">Product Name</a></h4>
                                    <div class="price_box">
                                        <span class="old_price">₱180.00</span>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">+ Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>

                        </article>
                    </div>
                    <div class="col-lg-3">
                      <article class="single_product">

                          <figure>
                            <div class="single_product">
                              <div class="product_thumb">
                                  <a class="primary_img" href="product-details.php"><img
                                          src="assets/img/product/product6.png" alt=""></a>
                                  <a class="secondary_img" href="product-details.php"><img
                                          src="assets/img/product/product7.png" alt=""></a>
                                  <div class="action_links">
                                      <ul>
                                          <li class="wishlist"><a href="wishlist.php"
                                                  title="Add to Wishlist"><i
                                                      class="icon-heart icons"></i></a></li>
                                      </ul>
                                  </div>
                              </div>
                                <figcaption class="product_content">
                                    <h4 class="product_name"><a href="product-details.html">Product Name</a>
                                    </h4>
                                    <div class="price_box">
                                        <span class="old_price">₱176.00</span>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">+ Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>

                        </article>
                    </div>
                    <div class="col-lg-3">
                      <article class="single_product">

                          <figure>
                            <div class="single_product">
                              <div class="product_thumb">
                                  <a class="primary_img" href="product-details.php"><img
                                          src="assets/img/product/product6.png" alt=""></a>
                                  <a class="secondary_img" href="product-details.php"><img
                                          src="assets/img/product/product7.png" alt=""></a>
                                  <div class="action_links">
                                      <ul>
                                          <li class="wishlist"><a href="wishlist.php"
                                                  title="Add to Wishlist"><i
                                                      class="icon-heart icons"></i></a></li>

                                        </a></li>
                                      </ul>
                                  </div>
                              </div>
                                <figcaption class="product_content">
                                    <h4 class="product_name"><a href="product-details.html">Product Name</a>
                                    </h4>
                                    <div class="price_box">
                                        <span class="old_price">₱156.00</span>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">+ Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>

                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!--product area end-->
    <script>

$(document).on('submit', '#productform', function(e) {
    e.preventDefault(); // Prevent the form from submitting the default way

    var formData = $(this).serialize() + '&action=add_to_cart_variant';

    $.ajax({
        url: '../ajax_handler/handler_product_display.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            var result = JSON.parse(response);
            if (result.status === 'success') {
               // alert(response);
                   showCustomModal();
				   verifyCart();
                } else {
                  alert('User not logged in');
                }
        },
        error: function() {
           //$('#responseMessage').html('Error occurred while updating color.');
        }
    });
});

// $('#wishlistButton').on('click', function(e) {
//     e.preventDefault(); // Prevent the default anchor behavior

//     var formData = $('#productform').serialize() + '&action=add_to_wishlist';

//     $.ajax({
//         url: '../ajax_handler/handler_wishlist.php',
//         type: 'POST',
//         data: formData,
//         success: function(response) {
//             var result = JSON.parse(response);
//             if (result.status === 'success') {
//                 alert('Product added to wishlist successfully');
//             } else {
//                 alert('Failed to add product to wishlist');
//             }
//         },
//         error: function() {
//             alert('Error occurred while adding product to wishlist.');
//         }
//     });
// });


</script>
