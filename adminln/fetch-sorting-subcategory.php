<?
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');
date_default_timezone_set("Asia/Kolkata");
include '../includes/dbstring.php';
//include 'mysql-connect.php';
include 'global-functions.php';
extract($_REQUEST);
$Pagename=basename($_SERVER['PHP_SELF']); 
$rcategory_id=$_GET['rcategory_id'];
$category_id=$_GET['category_id'];
$subcategory_id=$_GET['subcategory_id'];
?>
<select name="subcategory_id" id="subcategory_id" class="listbox">
 <option value="" <? if($subcategory_id == '') { ?>selected<? } ?>>Select Sub Category</option>
 
  <? $fetch_scat_id=mysqli_query($conn,"select * from sorting_subcategory where rcategory_id='$rcategory_id' and category_id = '$category_id' order by category_name asc");
						if(mysqli_num_rows($fetch_scat_id)>0)
						{
						while($scat_id_details=mysqli_fetch_array($fetch_scat_id))
						{
						?>
  <option value="<?=$scat_id_details['id']?>" <? if($scat_id_details['id'] == $subcategory_id) { ?>selected<? } ?> ><?=stripslashes($scat_id_details['category_name']);?></option>
  <? } 
	}
						else
						{
							?>
  <option value=""> No Subcategory Found</option>
  <?
	}
?>
</select>
