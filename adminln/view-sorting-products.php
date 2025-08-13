<?
function main() {
include '../includes/dbstring.php';

extract($_REQUEST);
$ID=$_GET['id'];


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
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;<a href="list-products.php" title="List Products" target="_parent" class="back_link">List Products</a>&nbsp;&raquo;&nbsp;View Products</td>
  </tr>
  <tr>
    <td height="30" align="center" ><table width="100%" cellspacing="0" cellpadding="0" class="table_border">
        <tr>
          <td colspan="3" height="20" align="right"><input type="button" value="Goback" onclick="location.href='list-products.php'" /></td>
        </tr>
          <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Menu</td>
          <td width="70%" ><?=stripslashes($pcat_name);?></td>
        <tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Category</td>
          <td width="70%" ><?=stripslashes($psubcat);?></td>

        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Name</td>
          <td ><?=stripslashes($product_name);?></td>
        </tr>
       <!--  <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Code</td>
          <td ><?=stripslashes($product_code)?></td>
        </tr> -->
        <!-- <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Size</td>
          <td ><?=$product_size_value?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Available Colors</td>
          <td ><?=$available_colors_value?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Price</td>
          <td >Rs. <?=$price_inr?></td>
        </tr> -->
        <?php /*?><tr>
          <td align="center" colspan="3">
          <table align="center" width="100%" cellpadding="0" cellspacing="0">
          <tr><td width="5%" height="40">&nbsp;</td><td width="25%" align="left"><strong>Weight</strong></td><td width="30%" align="left"><strong>Product Price</strong></td><td width="40%" align="left"><strong>Offer Price</strong></td></tr>
        <?
		if($weight_price!='')
				{
					$weight_price_arr = explode("|", $weight_price);
					if(count($weight_price_arr) > 0)
					{
						for($i = 0; $i < count($weight_price_arr); $i++)
						{
							$weight_price_deatils_arr = explode("~", $weight_price_arr[$i]);
							$addmore_value = count($weight_price_arr)-1;
							?>
                            <tr><td>&nbsp;</td><td align="left" height="40"><?=$weight_price_deatils_arr['0']?></td><td width="33%" align="left">Rs. <?=$weight_price_deatils_arr['1']?></td><td width="33%" align="left">Rs. <?=$weight_price_deatils_arr['2']?></td></tr>
                            <?
						}
					}
				}
				?>
                            </table>
          </td>
        </tr><?php */?>
        <?php /*?><tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Price</td>
          <td >Rs . <?=$prd_price_inr?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Weight</td>
          <td ><?=$weight?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Offer Applicable</td>
          <td ><? if($deal == '1') { echo 'Yes'; } else { echo 'No'; } ?></td>
        </tr>
        <? if($deal == '1') { ?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Offer Price</td>
          <td ><?=$offer_price?></td>
        </tr>
        <? } ?><?php */?>
        <?php /*?><tr>
          <td height="40">&nbsp;</td>
          <td class="field">Total Stock</td>
          <td ><?=$total_qty?></td>
        </tr><?php */?>
         
        <!-- <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Offer Applicable</td>
          <td ><? if($is_offer_available == '1') { echo 'Yes'; } else { echo 'No'; } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Offer Price</td>
          <td >Rs. <?=$offer_price?></td>
        </tr> -->

        <!-- <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Availability</td>
          <td ><? if($is_out_of_stock =='1') { ?> Available<? } else { ?>Not Available<? } ?></td>
        </tr>
         <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is New ?</td>
          <td ><? if($is_new =='1') { ?> Yes<? } else { ?>No<? } ?></td>
        </tr>
          <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Feature ?</td>
          <td ><? if($is_feature =='1') { ?> Yes<? } else { ?>No<? } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Fast Selling ?</td>
          <td ><? if($is_fast_selling =='1') { ?> Yes<? } else { ?>No<? } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Out of Stock ?</td>
          <td ><? if($is_new =='1') { ?> Yes<? } else { ?>No<? } ?></td>
        </tr> -->
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Featured image</td>
          <td ><? if($image1 !='') { if(file_exists('../uploads/'.$thumb_image1)) { $thumb_img_src1 = '../uploads/'.$thumb_image1; } else { $thumb_img_src1 = '../uploads/'.$image1; } ?><img src="<?=$thumb_img_src1?>" style=" max-height:100px;"><? } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Image2</td>
          <td ><? if($image2 !='') { if(file_exists('../uploads/'.$thumb_image2)) { $thumb_img_src2 = '../uploads/'.$thumb_image2; } else { $thumb_img_src2 = '../uploads/'.$image2; } ?><img src="<?=$thumb_img_src2?>" style=" max-height:100px;"><? } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Image3</td>
          <td ><? if($image3 !='') { if(file_exists('../uploads/'.$thumb_image3)) { $thumb_img_src3 = '../uploads/'.$thumb_image3; } else { $thumb_img_src3 = '../uploads/'.$image3; } ?><img src="<?=$thumb_img_src3?>" style=" max-height:100px;"><? } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Image4</td>
          <td ><? if($image4 !='') { if(file_exists('../uploads/'.$thumb_image4)) { $thumb_img_src4 = '../uploads/'.$thumb_image4; } else { $thumb_img_src4 = '../uploads/'.$image4; } ?><img src="<?=$thumb_img_src4?>" style=" max-height:100px;"><? } ?></td>
        </tr>
        <tr>
          <td height="58">&nbsp;</td>
          <td class="field">Description</td>
          <td ><?=stripslashes($product_description)?></td>
        </tr>
        <tr>
          <td height="58">&nbsp;</td>
          <td class="field">Technology</td>
          <td ><?=stripslashes($technology)?></td>
        </tr>
        <tr>
          <td height="58">&nbsp;</td>
          <td class="field">Technical Specification</td>
          <td ><?=stripslashes($technical_spec)?></td>
        </tr>
       <!-- <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Notes</td>
          <td ><?=stripslashes($product_notes)?></td>
        </tr>
         <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Fabric</td>
          <td ><?=stripslashes($product_fabric)?></td>
        </tr>
         <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Product Care</td>
          <td ><?=stripslashes($product_care)?></td>
        </tr> -->
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Meta Title</td>
          <td ><?=stripslashes($meta_title)?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Meta Keywords</td>
          <td ><?=stripslashes($meta_keywords)?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Meta Description</td>
          <td ><?=stripslashes($meta_description)?></td>
        </tr>
          <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Status</td>
          <td ><? if($status =='1') { ?>Active<? } else { ?>Inactive<? } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Added date</td>
          <td ><?=date('d-m-Y h:i A',strtotime($created_datetime))?></td>
        </tr>
        <? if($modified_datetime!='0000-00-00 00:00:00') { ?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Modified date</td>
          <td ><?=date('d-m-Y h:i A',strtotime($modified_datetime))?></td>
        </tr>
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
