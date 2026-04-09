
<style>
/* Carousel Image Sizing */
.product_carousel .product_items img {
    width: 100%; 
    height: auto; 
    object-fit: cover; 
    max-height: 300px; 
}




</style>



  <!--slider area start-->
  <section class="slider_section slider_s_four">
        <div class="container-fluid">
            <div class="row">
                <div class="slider_four_area owl-carousel">
                    <div class="col-12">
                        <div class="single_slider_list">
                            <div class="slider_thumb">
                                <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/slider/slider7.png" alt=""></a>
                            </div>
                            <div class="slider_c_four">
                                <h2>In Cosmetics</h2>
                                <h1>Model skin care</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="single_slider_list">
                            <div class="slider_thumb">
                                <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/slider/slider8.png" alt=""></a>
                            </div>
                            <div class="slider_c_four">
                                <h2>In Cosmetics</h2>
                                <h1>Model skin care</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="single_slider_list">
                            <div class="slider_thumb">
                                <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/slider/slider9.png" alt=""></a>
                            </div>
                            <div class="slider_c_four">
                                <h2>In Cosmetics</h2>
                                <h1>Model skin care</h1>
                            </div>
                        </div>
                    </div><div class="col-12">
                        <div class="single_slider_list">
                            <div class="slider_thumb">
                                <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/slider/slider10.png" alt=""></a>
                            </div>
                            <div class="slider_c_four">
                                <h2>In Cosmetics</h2>
                                <h1>Model skin care</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="single_slider_list">
                            <div class="slider_thumb">
                                <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/slider/slider11.png" alt=""></a>
                            </div>
                            <div class="slider_c_four">
                                <h2>In Cosmetics</h2>
                                <h1>Model skin care</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="single_slider_list">
                            <div class="slider_thumb">
                                <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/slider/slider12.png" alt=""></a>
                            </div>
                            <div class="slider_c_four">
                                <h2>2020 Trending</h2>
                                <h1>Cosmetics Make-UP</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--slider area end-->



    <!--banner area start-->
    <div class="banner_aera banner_style_three banner_style_four">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="banner_thumb">
                        <a href="customer.php?form=shop&page=shop&search=Skin+Care"><img src="../../assets/img/bg/banner13.png" alt=""></a>
                        <div class="banner_text">
                            <h3>Skin Care</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur cing elit. Suspe ndissesuscipit sagittis</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="banner_thumb">
                        <a href="customer.php?form=shop&page=shop&search=Make+up"><img src="../../assets/img/bg/banner14.png" alt=""></a>
                        <div class="banner_text">
                            <h3>Cosmetics</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur cing elit. Suspe ndissesuscipit sagittis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--banner area end-->


    <!--banner static area start-->
    <div class="product_banner_static p_banner_static4 mb-95">
        <div class="container">
            <div class="banner_static4_inner">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6">
                        <div class="banner_static_content">
                            <h3>MJ Beauty deals</h3>
                            <h2>Business Packages <br> Rebranding</h2>
                            <a href="customer.php?form=shop&page=shop">+ Shop Now</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="banner_static_thumb2">
                            <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/bg/banner.jpg" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--banner static area end-->

      <!-- Product Area Start -->
    <div class="product_area mb-95">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="product_header">
                        <div class="section_title">
                            <h2>New Arrivals</h2>
                            <p>Add our new arrivals to your weekly lineup</p>
                        </div>

                        <!-- Navigation Items (Dynamic Categories) -->
                        <div class="product_tab_btn">
                            <ul class="nav" role="tablist">
                                <?php
                                $categoriesQuery = "SELECT main_category_id, category_name FROM categories_main";
                                $categoriesResult = $con->query($categoriesQuery);
                                $isFirst = true;
                                while ($category = $categoriesResult->fetch_assoc()) {
                                    $activeClass = $isFirst ? 'active' : '';
                                    echo '<li>
                                            <a class="' . $activeClass . '" data-bs-toggle="tab" href="#category_' . $category['main_category_id'] . '"
                                               role="tab" aria-controls="category_' . $category['main_category_id'] . '"
                                               aria-selected="' . ($isFirst ? 'true' : 'false') . '">
                                                ' . $category['category_name'] . '
                                            </a>
                                          </li>';
                                    $isFirst = false;
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="product_container">
                <div class="tab-content">
                    <?php
                    $categoriesResult->data_seek(0); // Reset result pointer to fetch again for tab panes
                    $isFirstPane = true;

                    while ($category = $categoriesResult->fetch_assoc()) {
                        $activeClassPane = $isFirstPane ? 'show active' : '';
                        echo '<div class="tab-pane fade ' . $activeClassPane . '" id="category_' . $category['main_category_id'] . '" role="tabpanel">
                                <div class="row">
                                    <div class="product_carousel product_column4 owl-carousel">';

                        $productsQuery = "SELECT products.*, products_image.product_image_name, products_image.product_image_name_alt,
                                                 products_price.product_price, products_price.product_stock
                                          FROM products
                                          LEFT JOIN products_image ON products.product_id = products_image.product_id
                                          LEFT JOIN products_price ON products.product_id = products_price.product_id
                                          WHERE products.sub_category IN (
                                              SELECT sub_category_id
                                              FROM categories_sub
                                              WHERE main_category_id = " . $category['main_category_id'] . "
                                          ) AND products_price.product_stock > 0 AND products.product_status != 0
                                          GROUP BY products.product_id";

                        $productsResult = $con->query($productsQuery);

                        while ($product = $productsResult->fetch_assoc()) {
                            echo '<div class="col-lg-3">
                                    <div class="product_items">
                                        <article class="single_product">
                                            <figure>
                                                <div class="product_thumb">
                                                    <a class="primary_img" href="customer.php?form=shop&page=productView&product=' . $product['product_id'] . '">
                                                        <img src="../../images/' . $product['product_image_name'] . '" alt="">
                                                    </a>
                                                    <a class="secondary_img" href="customer.php?form=shop&page=productView&product=' . $product['product_id'] . '">
                                                        <img src="../../images/' . $product['product_image_name_alt'] . '" alt="">
                                                    </a>

                                                    <div class="action_links">
                                                      <ul>
                                                        <li class="wishlist">
                                                            <a href="javascript:void(0);"
                                                              class="product-link"
                                                              data-product-id="' . $product['product_id'] . '"
                                                              data-product-price="' . $product['product_price'] . '"
                                                              onclick="addToWishlist(this)"
                                                              title="Add to Wishlist">
                                                                <i class="icon-heart icons">
                                                                </i>
                                                            </a>
                                                          </li>
                                                       </ul>
                                                    </div>
                                                </div>
                                                <figcaption class="product_content">
                                                    <h4 class="product_name">
                                                        <a href="customer.php?form=shop&page=productView&product=' . $product['product_id'] . '">
                                                            ' . $product['product_name'] . '
                                                        </a>
                                                    </h4>
                                                    <div class="price_box">
                                                        <span class="current_price">₱' . $product['product_price'] . '</span>
                                                    </div>
                                                    <div class="add_to_cart">
                                                        <a href="javascript:void(0);"
                                                           onclick="addToCart(this)"
                                                           class="product-link"
                                                           data-product-id="' . $product['product_id'] . '"
                                                           data-product-price="' . $product['product_price'] . '">
                                                           + Add to Cart
                                                        </a>
                                                    </div>
                                                </figcaption>
                                            </figure>
                                        </article>
                                    </div>
                                  </div>';
                        }

                        echo '      </div>
                                </div>
                              </div>';

                        $isFirstPane = false;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Product Area End -->


<?php
// Fetch testimonials from the database, including profile image
$feedbackQuery = "
    SELECT feedbacks.rating, feedbacks.comment, users.user_name, accounts_customer.profile_image_name
    FROM feedbacks
    INNER JOIN users ON feedbacks.user_id = users.user_id
    INNER JOIN accounts_customer ON feedbacks.user_id = accounts_customer.user_id
    ORDER BY feedbacks.feedback_id DESC

"; // Adjust the query as needed

$feedbackResults = $con->query($feedbackQuery);
?>

    <!--  </div> testimonial area start-->
    <div class="testimonial_area testimonial_two mb-95">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title testi_title">
                        <i class="fa fa-quote-left" aria-hidden="true"></i>
                        <h2>Client Feedbacks</h2>
                    </div>
                </div>
            </div>
            <div class="testimonial_container">
                <div class="row">
                    <div class="testimonial_carousel testimonial_column3 owl-carousel">

                        <!--
                        <div class="col-lg-4">
                            <div class="single_testimonial">
                                <div class="testimonial_thumb">
                                    <img src="../../assets/img/about/testimonial.png" alt="">
                                </div>
                                <div class="testimonial_content">
                                    <h3>User 1</h3>
                                    <a href="#">@username</a>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                       sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
                                       enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                                       ut aliquip ex ea commodo consequat.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single_testimonial">
                                <div class="testimonial_thumb">
                                    <img src="../../assets/img/about/testimonial.png" alt="">
                                </div>
                                <div class="testimonial_content">
                                    <h3>5 Stars</h3>
                                    <a href="#">@username</a>
                                    <p>Comment</p>
                                </div>
                            </div>
                        </div>
                      -->

                      <?php
                        // Loop through the fetched testimonials
                        if ($feedbackResults->num_rows > 0) {
                            while ($feedback = $feedbackResults->fetch_assoc()) {
                                // Check if the profile image exists, if not, use a placeholder
                                $profileImage = !empty($feedback['profile_image_name']) ? '../../images/' . $feedback['profile_image_name'] : '../../assets/img/about/testimonial.png';


                                echo '
                                <div class="col-lg-4" style="text-align: center;">
                                    <div class="single_testimonial" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <div class="testimonial_thumb" style="text-align: center;">
                                            <img src="' . htmlspecialchars($profileImage) . '" alt="User Profile Image" style="width: 300px; height: 300px; border-radius: 50%; margin-bottom: 10px;">
                                            <div class="testimonial_content" style="text-align: center;">

                                                <div class="rating" style="margin-bottom: 10px;">
                                      ';
                                                  // Generate stars for the rating
                                                  for ($i = 0; $i < $feedback['rating']; $i++) {
                                                    echo '<i class="ion-android-star" style="color: gold; margin: 0 2px; font-size: 24px;"></i>';
                                                  }

                                echo '          </div>
                                                <a href="#">@' . htmlspecialchars($feedback['user_name']) . '</a>
                                                <p>' . htmlspecialchars($feedback['comment']) . '</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '<p>No feedback available.</p>';
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--testimonial area end-->

    <!--blog area start-->

    <!--blog area end-->
