<?php
require_once "vendor/autoload.php";

use Omnipay\Omnipay;

define('CLIENT_ID', 'ARtlZSGTm8tglQRyA1eEoDzQKpCxou6QMuIWdyeQ2vUtf_GG0KQPiqajZlY3SlrsRBNxUuo3VGIoiG2h');
define('CLIENT_SECRET', 'EIkXnwvZxEKpMlkHikNb575ecXseW1Zkovjm60vnZx9E4Q6CRMB-_IUbZGqFD-8XNfgzNxo-zfiB9iJf');
define('PAYPAL_CURRENCY', 'USD'); // set your currency here




if($_SERVER['SERVER_NAME'] == "localhost")
{
  define('PAYPAL_RETURN_URL', 'http://localhost/beautyshop/main/payment/success.php');
  define('PAYPAL_CANCEL_URL', 'http://localhost/beautyshop/main/payment/cancel.php');
  $dbhost = "localhost";
  $dbuser = "root";
  $dbpass = "";
  $dbname = "onlineshop";
}else {
  define('PAYPAL_RETURN_URL', 'https://cs-devops.com//beautyshop/main/payment/success.php');
  define('PAYPAL_CANCEL_URL', 'https://cs-devops.com//beautyshop/main/payment/cancel.php');
  $dbhost = "localhost";
  $dbuser = "u227551606_root";
  $dbpass = "nM+bR^?2rI";
  $dbname = "u227551606_onlineshop";
}

// Connect with the database
$db = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

if ($db->connect_errno) {
    die("Connect failed: ". $db->connect_error);
}

$gateway = Omnipay::create('PayPal_Rest');
$gateway->setClientId(CLIENT_ID);
$gateway->setSecret(CLIENT_SECRET);
$gateway->setTestMode(true); //set it to 'false' when go live

?>
