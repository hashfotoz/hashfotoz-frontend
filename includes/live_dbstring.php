<?php session_start();
$dbase_host_name = 'localhost';
$dbase_user_name = 'root';
$dbase_pass_word = '';
$dbase_db_name = 'hooters_fox';

$_SESSION['user_id']	=	session_id();
$suser_id = $_SESSION['user_id'];
$price_type = 'USD';
if($price_type == 'INR')
{
	$price_field = 'prd_price_inr';	
	$price_class = '<span class="WebRupee">Rs.</span>';
}
else
{
	$price_field = 'prd_price_usd';
	$price_class = '$';
}
?>