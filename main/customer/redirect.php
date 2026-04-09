<?php

function isLoggedIn() {
  return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

function redirectIfNotLoggedIn() {
  if (!isLoggedIn()) {
    header("Location: customer.php?form=login&page=login");
    exit;
  }
}

?>