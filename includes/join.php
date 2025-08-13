<?
$mysql_Conn = mysql_connect('localhost','root','');
if(!$mysql_Conn) echo 'mysql failed';
$db_Conn = mysql_select_db('energy_fitness');
if(!$db_Conn) echo 'db failed';


?>