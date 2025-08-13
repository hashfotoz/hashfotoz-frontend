<?php 
session_start();
$dbase_host_name = 'localhost';
$dbase_user_name = 'root';
$dbase_pass_word = '';
$dbase_db_name = 'gowtham';

$conn = mysqli_connect($dbase_host_name,$dbase_user_name,$dbase_pass_word,$dbase_db_name);
if (!$conn) {
    die('connection failed:' .$mysqli_connect_error());
    
}


$site_path = "http://localhost/racky/gowtham/gowtham-10-08-2025/";
$site_image = "http://localhost/racky/gowtham/gowtham-10-08-2025/";
$site_name = "Arshavidyalaya";
?>