<?
$dbase_host_name = 'localhost';
$dbase_user_name = 'root';
$dbase_pass_word = '';
$dbase_db_name = 'energy_new';

$conn = mysqli_connect($dbase_host_name,$dbase_user_name,$dbase_pass_word,$dbase_db_name);
if (!$conn) {
    die('connection failed:' .$mysqli_connect_error());
    
}
?>