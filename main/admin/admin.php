<?php
ob_start();
session_start();
include('../../config/connection.php');

if(isset($_SESSION['token'])){
  $id = $_SESSION['token'];
  $stmt = "SELECT access FROM users WHERE md5(user_id) = '$id'";
  if($result = $con->query($stmt)){
    if($result->num_rows > 0){
      while($rows = $result->fetch_assoc()){
        $access = $rows['access'];
        switch($access){
          case 'staff':
            header("Location: ../staff/staff.php?page=dashboard");
          die();
          break;
          case 'customer':
          header("Location: ../customer/customer.php?form=home&page=home");
          die();
          break;
        }
      }
    }else{
      header('Location: ../authentication/authentication_forms.php');
      die();
  }
}
}else{
  header('Location: ../authentication/authentication_logout.php');
  die();
}

$accountActive = "menu-item active";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" type="image/x-icon" href="../../assets/img/favicon.ico">

  <title>MJ Beauty - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
  <style>
    body {
      margin: 0;
      font-family: Work Sans, sans-serif;
    }

    #sidebar {
      width: 265px;
      height: 100vh;
      background: white;
      box-shadow: 0px 5px 5px rgba(0, 0, 0, 0.50);
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      padding: 20px 10px;
      position: fixed;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    #MjBeauty {
      font-size: 32px;
      font-family: 'Work Sans', sans-serif;
      font-weight: 600;
      color: black;
      text-align: left;
      margin-bottom: 30px;
      float: left;
      position: relative;
      left: 24%;
    }

    .menu {
      list-style: none;
      padding: 0;
    }

    .menu li {
      margin: 15px 0;
    }

    .menu li a {
      text-decoration: none;
      color: black;
      font-size: 18px;
      display: flex;
      align-items: center;
      padding: 6px;
      border-radius: 5px;
      transition: background 0.3s, color 0.3s;

    }

    .menu li a:hover,
    .menu li a.active {
      background: #ffffff;
      color: #D52121;
    }

    .menu li a.active {
      position: relative;
    }

    .menu li a.active::before {
      content: '';
      position: absolute;
      left: -10px;
      top: 0;
      bottom: 0;
      width: 7px;
      background: #D52121;
      border-radius: 5px;
    }

    .menu li a i {
      margin-right: 10px;
    }

    .logout {
      margin-top: auto;
    }

    #main_content {
      margin-left: 300px;
      padding: 20px;
    }

    @media screen and (max-width: 768px) {
      #sidebar {
        width: 200px;
      }

      #main_content {
        margin-left: 220px;
      }

    }
  </style>
</head>
<body>
  <div id="sidebar">
  </br>
  </br>
    <div id="MjBeauty">MJ </br> BEAUTY</div>
    <ul class="menu">
      <li><a href="admin.php?page=dashboard" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'dashboard') ? 'menu-item active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="admin.php?page=inventory" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'inventory') ? 'menu-item active' : ''; ?>"><i class="fas fa-box"></i> Inventory</a></li>
      <li><a href="admin.php?page=category_main" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'category_main') ? 'menu-item active' : ''; ?>"><i class="fas fa-tag"></i> Main Category</a></li>
      <li><a href="admin.php?page=category_sub" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'category_sub') ? 'menu-item active' : ''; ?>"><i class="fas fa-tags"></i> Sub Category</a></li>
      <li><a href="admin.php?page=shade" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'shade') ? 'menu-item active' : ''; ?>"><i class="fas fa-paint-brush"></i> Shades</a></li>
      <li><a href="admin.php?page=orders" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'orders') ? 'menu-item active' : ''; ?>"><i class="fas fa-shopping-cart"></i> Orders</a></li>
      <li><a href="admin.php?page=sales" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'sales') ? 'menu-item active' : ''; ?>"><i class="fas fa-chart-line"></i> Sales</a></li>
      <li><a href="admin.php?page=accounts" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'accounts') ? 'menu-item active' : ''; ?>"><i class="fas fa-user"></i> Accounts</a></li>
    </ul>
    <ul class="menu logout">
      <li><a href="../authentication/authentication_logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
    </ul>
  </div>

  <div id="main_content">

    <?php
                if(isset($_GET['page'])){
                $page = $_GET['page'];
                switch ($page){
                        case 'dashboard':
                        include("dashboard/dashboard.php");
                        break;
                        case 'orders':
                        include("orders_manage/orders_manage_table.php");
                        break;
                        case 'orders_detail':
                        include("orders_manage/orders_detail_table.php");
                        break;
                        case 'sales':
                        include("sales/sales_report.php");
                        break;
                        case 'accounts':
                        include("accounts/account_table.php");
                        break;
                        case 'accEdit':
                        include("accounts/account_edit_form.php");
                        break;
                        case 'inventory':
                        include("inventory/inventory_table.php");
                        break;
                        case 'add':
                        include("inventory/inventory_add_form.php");
                        break;
                        case 'edit':
                        include("inventory/inventory_edit_form.php");
                        break;
                        case 'editPicture':
                        include("inventory/inventory_edit_picture_form.php");
                        break;
                        case 'stock':
                        include("stocks/stock_table.php");
                        break;
                        case 'stock_add':
                        include("stocks/stock_add_form.php");
                        break;
                        case 'category_main':
                        include("categories/category_main_table.php");
                        break;
                        case 'category_main_add':
                        include("categories/category_main_add_form.php");
                        break;
                        case 'category_main_edit':
                        include("categories/category_main_edit_form.php");
                        break;
                        case 'category_sub':
                        include("categories/category_sub_table.php");
                        break;
                        case 'category_sub_add':
                        include("categories/category_sub_add_form.php");
                        break;
                        case 'category_sub_edit':
                        include("categories/category_sub_edit_form.php");
                        break;
                        case 'shade':
                        include("shades/shade_table.php");
                        break;
                        case 'shade_add':
                        include("shades/shade_add.php");
                        break;
                        case 'shade_edit':
                        include("shades/shade_edit_form.php");
                        break;
                        case 'shade_product':
                        include("shades/shade_product_table.php");
                        break;
                        case 'shade_product_add':
                        include("shades/shade_product_add.php");
                        break;
                        default:
                        header("Location: admin.php");
                        break;
                }
            }

            ?>

  </div>

  <script>

    const menuItems = document.querySelectorAll('.menu-item');

    menuItems.forEach(item => {
      item.addEventListener('click', function () {
        menuItems.forEach(i => i.classList.remove('active'));
        this.classList.add('active');
      });
    });
  </script>
</body>
</html>
