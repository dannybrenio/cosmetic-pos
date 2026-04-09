<style>




</style>

<?php 

$viewMode = isset($_GET['viewMode']) ? $_GET['viewMode'] : 'grid_4';

  if(isset($_POST['prodBtn'])){
    $product_id = $_POST['product_id'];
    header("Location: product_view.php?product=$product_id");
    die();
  }

  if (isset($_GET['prodpg']) && is_numeric($_GET['prodpg'])) {
      $currentPage = (int)$_GET['prodpg'];
  } else {
      $currentPage = 1;
  }




$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$whereClause = "WHERE products.product_status != 0 && products_price.product_stock > 0";

// Pagination 
$productsPerPage = 12;
$currentPage = isset($_GET['prodpg']) && is_numeric($_GET['prodpg']) ? (int)$_GET['prodpg'] : 1;
$offset = ($currentPage - 1) * $productsPerPage;

$searchSQL = $searchTerm ? "AND (products.product_name LIKE '%$searchTerm%' 
OR products.product_description LIKE '%$searchTerm%'
OR categories_main.category_name LIKE '%$searchTerm%')" : "";




$totalQuery = "SELECT 
    COUNT(*) AS total, 
    categories_main.category_name AS main_category_name, 
    categories_sub.category_name AS sub_category_name, 
    products_price.product_stock
FROM products 
LEFT JOIN products_price
    ON products.product_id = products_price.product_id
LEFT JOIN categories_sub 
    ON products.sub_category = categories_sub.sub_category_id
LEFT JOIN categories_main 
    ON categories_sub.main_category_id = categories_main.main_category_id
WHERE products.product_status != 0 
AND products_price.product_stock > 0 
$searchSQL";
//GROUP BY categories_main.category_name, categories_sub.category_name;";
$totalResult = $con->query($totalQuery);
$totalRow = $totalResult->fetch_assoc();
//$totalProducts = $totalRow['total'];


if (isset($totalRow['total'])) {
    $totalProducts = $totalRow['total'];
} else {
    $totalProducts = 0;
}



$totalPages = ceil($totalProducts / $productsPerPage);




?>
  <head>
    <meta charset="utf-8">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- <link rel="stylesheet" href="css\bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>-->
  </head>
<body>

    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                        <li><a href='customer.php?form=home&page=home'>home</a></li>
                        <li> Beauty & shop</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

      <!--shop  area start-->
      <div class="shop_area shop_fullwidth mb-60">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!--shop wrapper start-->

                    <!--shop toolbar start-->
                    <div class="shop_toolbar_wrapper">
                        <div class="shop_toolbar_btn">
                          <div class="shop_toolbar_btn">
                              <button data-role="grid_3" type="button" class="btn-grid-3 <?php echo ($viewMode == 'grid_3') ? 'active' : ''; ?>" data-bs-toggle="tooltip" title="3"></button>
                              <button data-role="grid_4" type="button" class="btn-grid-4 <?php echo ($viewMode == 'grid_4') ? 'active' : ''; ?>" data-bs-toggle="tooltip" title="4"></button>
                              <button data-role="grid_list" type="button" class="btn-list <?php echo ($viewMode == 'grid_list') ? 'active' : ''; ?>" data-bs-toggle="tooltip" title="List"></button>
                          </div>
                        </div>
                 <!--   cant impliment on time
                               <div class=" niceselect_option">
                            <form class="select_option" action="#">
                                <select name="orderby" id="short">
                                    <option selected value="1">Sort by newness</option>
                                    <option value="2">Sort by Cosmetics</option>
                                    <option value="3">Sort by Skin Care</option>
                                    <option value="4">Sort by price: low to high</option>
                                    <option value="5">Sort by price: high to low</option>
                                    <option value="6">YYYYYYYYYYYYYYYYYYYYYY: Z</option>
                                </select>
                            </form>
                        </div> -->
                        <div class="page_amount">
                          <p>
                              <?php 
                                  if ($totalProducts > 0) {
                                      $start = ($currentPage - 1) * $productsPerPage + 1;
                                      $end = min($start + $productsPerPage - 1, $totalProducts);
                                      echo "Showing $start – $end of $totalProducts results";
                                  } else {
                                      echo "No results found";
                                  }
                              ?>
                          </p>
                      </div>

                    </div>
                    <!--shop toolbar end-->

<!-- 5 bottom divs per product  -->

        <div class="row shop_wrapper grid_4">


      <?php 
     

      if (!empty($searchTerm)) {
        $searchTermEscaped = $con->real_escape_string($searchTerm);
        $whereClause .= " AND (products.product_name LIKE '%$searchTermEscaped%' OR products.product_description LIKE '%$searchTermEscaped%' OR categories_main.category_name LIKE '%$searchTermEscaped%')";
      }


      $fullwidthAll = '';


      $itemQuery = "SELECT products.*, 
      products_image.product_image_name, products_image.product_image_name_alt, 
      products_price.stock_id,  products_price.product_price, products_price.product_stock,
      categories_main.category_name AS main_category_name,
      categories_sub.category_name AS sub_category_name
      FROM products
      LEFT JOIN products_image
      ON products.product_id = products_image.product_id
      LEFT JOIN products_price
      ON products.product_id = products_price.product_id
      LEFT JOIN categories_sub 
      ON products.sub_category = categories_sub.sub_category_id
      LEFT JOIN categories_main 
      ON categories_sub.main_category_id = categories_main.main_category_id
      $whereClause
      GROUP BY product_id
      LIMIT $offset, $productsPerPage";

      $itemTable = $con->query($itemQuery);
        if ($itemTable->num_rows > 0) {
          while ($row = $itemTable->fetch_assoc()) {
  

        // Product Card (1)
            $fullwidth = '';
            $fullwidth .= '<div class="col-lg-3 col-md-4 col-sm-6 col-12">';
            $fullwidth .= '  <div class="single_product">';
            $fullwidth .= '    <div class="product_thumb">';
            $fullwidth .= '     <a class="primary_img" href=customer.php?form=shop&page=productView&product=' . $row['product_id'] .'><img src="../../images/' . $row['product_image_name'] . '" ></a>';
            $fullwidth .= '      <a class="secondary_img" href=customer.php?form=shop&page=productView&product=' . $row['product_id'] .'><img src="../../images/' . $row['product_image_name_alt'] . '" ></a>';
            $fullwidth .= '      <div class="action_links">';
            $fullwidth .= '        <ul>';

            $fullwidth.= '<li class="wishlist"><a href="javascript:void(0);"
                        class="product-link"
                        data-product-id="' . $row['product_id'] . '"
                        data-product-price="' . $row['product_price'] . '"
                        onclick="addToWishlist(this)"
                        title="Add to Wishlist">
                        <i class="icon-heart icons"></i>
                    </a></li>';

            // $fullwidth .= '          <li class="wishlist"><a href="wishlist.php" title="Add to Wishlist"><i class="icon-heart icons"></i></a></li>';
            $fullwidth .= '        </ul>';
            $fullwidth .= '      </div>';
            $fullwidth .= '    </div>';

            $fullwidth .= '    <div class="product_content grid_content">';
            $fullwidth .= '      <h4 class="product_name"><a href=customer.php?form=shop&page=productView&product=' . $row['product_id'] .'>' . $row['product_name'] .   '</a></h4>';
            $fullwidth .= '      <div class="price_box">';
            $fullwidth .= '       <span class="current_price">₱'.  $row['product_price'] . '</span>';
            $fullwidth .= '      </div>';
            $fullwidth .= '      <div class="add_to_cart">';

            $fullwidth .='<a href="javascript:void(0);"
                        class="product-link"
                        data-product-id="' . $row['product_id'] . '"
                        data-product-price="' . $row['product_price'] . '"
                        onclick="addToCart(this)">+
                        Add to Cart
                    </a>';
            //$fullwidth .= '        <a href="product-details.php">+ Add to cart</a>';

            $fullwidth .= '      </div>';
            $fullwidth .= '    </div>';

            $fullwidth .= '    <div class="product_content list_content">';
            $fullwidth .= '     <h4 class="product_name"><a href=customer.php?form=shop&page=productView&product=' . $row['product_id'] .'>' . $row['product_name'] .   '</a></h4>';
            $fullwidth .= '      <div class="price_box">';
            $fullwidth .= '        <span class="current_price">₱'.  $row['product_price'] . '</span>';
            $fullwidth .= '      </div>';
            $fullwidth .= '      <div class="product_desc">';
            $fullwidth .= '        <p>'.   $row['product_description']  .'</p>';
            $fullwidth .= '      </div>';
            $fullwidth .= '      <div class="list_action_wrapper">';
            $fullwidth .= '        <div class="list_cart_btn">';

            $fullwidth .='<a href="javascript:void(0);"
                        class="product-link"
                        data-product-id="' . $row['product_id'] . '"
                        data-product-price="' . $row['product_price'] . '"
                        onclick="addToCart(this)">+
                        Add to Cart
                    </a>';

            //$fullwidth .= '          <a href="product-details.php" title="Add to cart">+ Add to Cart</a>';
            $fullwidth .= '        </div>';
            $fullwidth .= '        <div class="action_links">';
            $fullwidth .= '          <ul>';

            $fullwidth.= '<li class="wishlist"><a href="javascript:void(0);"
                        class="product-link"
                        data-product-id="' . $row['product_id'] . '"
                        data-product-price="' . $row['product_price'] . '"
                        onclick="addToWishlist(this)"
                        title="Add to Wishlist">
                        <i class="icon-heart icons"></i>
                    </a></li>';

            // $fullwidth .= '            <li class="wishlist"><a href="wishlist.php" title="Add to Wishlist"><i class="icon-heart icons"></i></a></li>';
            $fullwidth .= '          </ul>';
            $fullwidth .= '        </div>';
            $fullwidth .= '      </div>';
            $fullwidth .= '    </div>';

            $fullwidth .= '  </div>'; // Close single_product
            $fullwidth .= '</div>';   // Close col

            $fullwidthAll .= $fullwidth;
          }
        } else {
            echo "<p>No products found for your search: " . htmlspecialchars($searchTerm) . "</p>";
        }
  

?>

<?php echo $fullwidthAll; ?>

</div>
<div class="shop_toolbar t_bottom">
<div class="pagination">
    <ul>
    <?php if ($currentPage > 1): ?>
        <li><a href="?form=shop&page=shop&prodpg=<?php echo $currentPage - 1; ?>&viewMode=<?php echo isset($_GET['viewMode']) ? $_GET['viewMode'] : 'grid_4'; ?>&search=<?php echo urlencode($searchTerm); ?>">Prev</a></li>
    <?php endif; ?>

    <?php for ($page = 1; $page <= $totalPages; $page++): ?>
        <li class="<?php if ($page == $currentPage) echo 'current'; ?>"> 
            <a href="?form=shop&page=shop&prodpg=<?php echo $page; ?>&viewMode=<?php echo isset($_GET['viewMode']) ? $_GET['viewMode'] : 'grid_4'; ?>&search=<?php echo urlencode($searchTerm); ?>">
                <?php echo $page; ?>
            </a>
        </li>
    <?php endfor; ?>

    <?php if ($currentPage < $totalPages): ?>
        <li><a href="?form=shop&page=shop&prodpg=<?php echo $currentPage + 1; ?>&viewMode=<?php echo isset($_GET['viewMode']) ? $_GET['viewMode'] : 'grid_4'; ?>&search=<?php echo urlencode($searchTerm); ?>">Next</a></li>
    <?php endif; ?>
    </ul>
</div>

</div>

</div>

<!--shop toolbar end-->
<!--shop wrapper end-->
          </div>
      </div>
    </div>
  </div>
<!--shop  area end-->


<script>

$(document).ready(function () {
    var urlParams = new URLSearchParams(window.location.search);
    var viewMode = urlParams.get('viewMode') || 'grid_4'; 
    var prodpg = urlParams.get('prodpg') || '1'; 
    var search = urlParams.get('search') || ''; 

    $('.shop_toolbar_btn > button').removeClass('active');
    $('.shop_toolbar_btn > button[data-role="' + viewMode + '"]').addClass('active');

    var parentsDiv = $('.shop_wrapper');

    parentsDiv.removeClass('grid_3 grid_4 grid_list').addClass(viewMode);

    if (viewMode == 'grid_3') {
        parentsDiv.children().addClass('col-lg-4 col-md-4 col-sm-6').removeClass('col-lg-3 col-cust-5 col-12');
    }

    if (viewMode == 'grid_4') {
        parentsDiv.children().addClass('col-lg-3 col-md-4 col-sm-6').removeClass('col-lg-4 col-cust-5 col-12');
    }

    if (viewMode == 'grid_list') {
        parentsDiv.children().addClass('col-12').removeClass('col-lg-3 col-lg-4 col-md-4 col-sm-6 col-cust-5');
    }

    $('.shop_toolbar_btn > button').on('click', function (e) {
        e.preventDefault();
        var viewMode = $(this).data('role');

        $('.shop_toolbar_btn > button').removeClass('active');
        $(this).addClass('active');

        parentsDiv.removeClass('grid_3 grid_4 grid_list').addClass(viewMode);

        if (viewMode == 'grid_3') {
            parentsDiv.children().addClass('col-lg-4 col-md-4 col-sm-6').removeClass('col-lg-3 col-cust-5 col-12');
        }

        if (viewMode == 'grid_4') {
            parentsDiv.children().addClass('col-lg-3 col-md-4 col-sm-6').removeClass('col-lg-4 col-cust-5 col-12');
        }

        if (viewMode == 'grid_list') {
            parentsDiv.children().addClass('col-12').removeClass('col-lg-3 col-lg-4 col-md-4 col-sm-6 col-cust-5');
        }

        window.history.pushState({}, '', '?form=shop&page=shop&prodpg=' + prodpg + '&viewMode=' + viewMode + '&search=' + encodeURIComponent(search));
        //location.reload();
    });
});

</script>

  </body>
</html>

