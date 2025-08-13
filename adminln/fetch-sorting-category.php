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
$rcategory_id=$_GET['rcategory_id'];
$category_id=$_GET['category_id'];
$callsubcatfunction=$_GET['callsubcatfunction'];
?>

<select name="category_id" id="category_id" class="listbox" <? if($callsubcatfunction == 1) { ?>onChange="getsubcategory(document.form1.rcategory_id.value, this.value);" <? } ?> >
  <option value="" <? if($category_id == '') { ?>selected<? } ?>>Select Category</option>
  <? $fetch_pcat_id=mysqli_query($conn,"select * from sorting_subcategory where rcategory_id='$rcategory_id' and category_id = '0' order by sorting_order asc");
						if(mysqli_num_rows($fetch_pcat_id)>0)
						{
						while($pcat_id_details=mysqli_fetch_array($fetch_pcat_id))
						{
						?>
  <option value="<?=$pcat_id_details['id']?>" <? if($pcat_id_details['id'] == $category_id) { ?>selected<? } ?> >
  <?=stripslashes($pcat_id_details['category_name']);?>
  </option>
  <? } 
	}
						else
						{
							?>
  <option value=""> No Category Found</option>
  <?
	}
?>
</select>
