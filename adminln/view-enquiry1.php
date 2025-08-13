<?
function main() {
include '../includes/dbstring.php';

extract($_REQUEST);
$ID=$_GET['id'];
$view_enquiry=mysqli_fetch_object(mysqli_query($conn,"select * from get_involve where id='$ID'"));

//fetching data to display starts
if($ID !='') {
$sel_rows=mysqli_query($conn,"select * from sorting_products where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows); 
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

//selecting product root category name from category table
	  $sel_menu=mysqli_query($conn,"select * from sorting_category where id='$rcategory_id'");
	  $fetch_menu_details=mysqli_fetch_object($sel_menu);
	  $pcat_name=$fetch_menu_details->category_name;
	  
	  //selecting product category name from subcategory table
	  $sel_cate=mysqli_query($conn,"select * from sorting_subcategory where rcategory_id='$rcategory_id' and category_id='0' and id='$category_id'");
	  $fetch_cat_details=mysqli_fetch_object($sel_cate);
	  $psubcat=$fetch_cat_details->category_name;
	  
	   //selecting product sub category name from subcategory table
	  $sel_subcat_name=mysqli_query($conn,"select * from sorting_subcategory where rcategory_id='$rcategory_id' and category_id='$category_id' and id='$subcategory_id'");
	  $fetch_subcat_name=mysqli_fetch_object($sel_subcat_name);
	  $subcat_name=$fetch_subcat_name->category_name;
	  
	  //for displaying size as comma separated value starts
		if($product_size)
		{
			$fetch_product_size=mysqli_query($conn,"select * from size where id in ($product_size)");
			$tot_product_size = mysqli_num_rows($fetch_product_size);
			if($tot_product_size > 0)
			{
				$i = 0;
				$product_size_value = '';
				while($product_size_details=mysqli_fetch_object($fetch_product_size))
				{
					$i= $i+1;
					$product_size_value .= stripslashes($product_size_details->size);
					if($i<= ($tot_product_size-1))
					{
						$product_size_value .= ', ';
					}
				}
			}
		}
		else
		{
			$product_size_value = '';
		}
		//for displaying size as comma separated value ends
		
		//for displaying color as comma separated value starts
		if($available_colors)
		{
			$fetch_available_colors=mysqli_query($conn,"select * from color where id in ($available_colors)");
			$tot_available_colors = mysqli_num_rows($fetch_available_colors);
			if($tot_available_colors > 0)
			{
				$j = 0;
				$available_colors_value = '';
				while($available_colors_details=mysqli_fetch_object($fetch_available_colors))
				{
					$j= $j+1;
					$available_colors_value .= stripslashes($available_colors_details->color);
					if($j<= ($tot_available_colors-1))
					{
						$available_colors_value .= ', ';
					}
				}
			}
		}
		else
		{
			$available_colors_value = '';
		}
		//for displaying color as comma separated value ends
}
?>

<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;<a href="list-get.php" title="List Products" target="_parent" class="back_link">List Get & Involed</a>&nbsp;&raquo;&nbsp;View Get & Involed</td>
  </tr>
  <tr>
    <td height="30" align="center" ><table width="100%" cellspacing="0" cellpadding="0" class="table_border">
        <tr>
          <td colspan="3" height="20" align="right"><input type="button" value="Goback" onclick="location.href='list-get.php'" /></td>
        </tr>
          <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Name</td>
          <td width="70%" ><?php echo $view_enquiry->name;?></td>
        <tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">E-mail</td>
          <td width="70%" ><?php echo $view_enquiry->email;?></td>
        </tr>
        
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Mobile</td>
          <td ><?php echo $view_enquiry->mobile;?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">PAN</td>
          <td ><?php echo $view_enquiry->pan;?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Address</td>
          <td ><?php echo $view_enquiry->address;?></td>
        </tr>

        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Added date</td>
          <td ><?php echo $view_enquiry->adate;?></td>
        </tr>
        <? if($modified_datetime!='0000-00-00 00:00:00') { ?>

        <? } ?>
        <tr>
          <td height="30" colspan="3">&nbsp;</td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td height="30" colspan="3">&nbsp;</td>
  </tr>
</table>
<?
}
include 'template.php';

?>
