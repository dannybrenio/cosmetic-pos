<?php
//database name
if($_SERVER['SERVER_NAME'] == "localhost")
{
  $dbhost = "localhost";
  $dbuser = "root";
  $dbpass = "";
  $dbname = "onlineshop";
}else {
  $dbhost = "localhost";
  $dbuser = "u227551606_root";
  $dbpass = "nM+bR^?2rI";
  $dbname = "u227551606_onlineshop";
}

/*
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "onlineshop";
*/
    try{
        $con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
    }catch(mysqli_sql_exception){
        //echo "Could not connect!";
    }
        if($con){
           // echo "connected!";
        }else{
            die("Could Not Connect to the Server.");
        }
    ?>
