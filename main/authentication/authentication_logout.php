<?php

session_start();
$_SESSION = array();
session_destroy();
header("Location: ../customer/customer.php?form=login&page=login");
die();

?>
