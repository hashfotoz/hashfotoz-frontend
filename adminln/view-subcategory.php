<?
function main() {
include '../includes/dbstring.php';
extract($_REQUEST);
$ID=$_GET['id'];


//fetching data to display starts
if($ID > 0) {

$get_cat_name=mysqli_query($conn,"select * from classes where id='$ID'");
$rows_R=mysqli_fetch_object($get_cat_name);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

//get category name from category table
$get_menu_name=mysqli_query($conn,"select * from category where id='$rcategory_id'");
$fetch_menu_details=mysqli_fetch_object($get_menu_name);

$get_category_name = mysqli_query($conn,"select * from subcategory where id='$category_id'");
$category_name_details = mysqli_fetch_object($get_category_name);
}
//fetching data to display ends

?>

<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;<a href="#"target="_parent" class="back_link">Manage Menu & Category</a>&nbsp;&raquo;&nbsp;<a href="list-category.php" target="_parent" class="back_link">List Category</a>&nbsp;&raquo;&nbsp;View Sub Category </td>
  </tr>
  <tr>
    <td height="30" align="center" ><table width="100%" cellspacing="0" cellpadding="0" class="table_border">
        <tr>
          <td colspan="3" height="20" align="right"><input type="button" value="Goback" onclick="location.href='list-subcategory.php'" /></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Category</td>
          <td width="70%" ><?=stripslashes($fetch_menu_details->category_name)?></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Sub Category</td>
          <td width="70%" ><?=stripslashes($category_name_details->category_name)?></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Title</td>
          <td width="70%" ><?=stripslashes($category_name)?></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Description</td>
          <td width="70%" ><?=stripslashes($description)?></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Image</td>
          <td width="70%" ><img src="../uploads/<?=stripslashes($brochure)?>" style="width: 20%;"></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Priority</td>
          <td width="70%" ><?=$sorting_order?></td>
        </tr>
       <!--  <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Image</td>
          <td ><? if($image_upath !='') { if(file_exists('../uploads/category-images/600-'.$image_upath)) { $thumb_img_src1 = '../uploads/category-images/600-'.$image_upath; } else { $thumb_img_src1 = '../uploads/category-images/'.$image_upath; } ?>
                    <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
                    <? } ?></td>
        </tr> -->
      <!--   <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Featured?</td>
          <td ><? if($is_featured =='1' ) { echo 'Yes'; } else { echo 'No'; } ?></td>
        </tr> -->
       
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Status</td>
          <td ><? if($status =='1' ) { echo 'Active'; } else { echo 'Inactive'; } ?></td>
        </tr>
     <!--     <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Description</td>
          <td ><?=stripslashes($description) ?></td>
        </tr> -->
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Meta Title</td>
          <td width="70%" ><?=stripslashes($meta_title)?></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Meta Keywords</td>
          <td width="70%" ><?=stripslashes($meta_keywords)?></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Meta Description</td>
          <td width="70%" ><?=stripslashes($meta_description)?></td>
        </tr>
        <?php /*?><tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Canonical url</td>
          <td width="70%" ><?=$canonical_url?></td>
        </tr><?php */?>
        <? if($created_by >0) { ?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Created By</td>
          <td ><?=$member_name?></td>
        </tr>
        <? } ?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Created Date & Time</td>
          <td ><? if($created_datetime!='0000-00-00 00:00:00') { echo date('d-m-Y h:i:s A',strtotime($created_datetime)); }?></td>
        </tr>
        <? if($modified_by >0) { ?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Modified  By</td>
          <td ><?=$member_name?></td>
        </tr>
        <? } ?>
        <? if($modified_datetime !='0000-00-00 00:00:00') { ?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Modified Date & Time</td>
          <td ><? if($modified_datetime!='0000-00-00 00:00:00') { echo date('d-m-Y h:i:s A',strtotime($modified_datetime)); }?></td>
        </tr>
        <? } ?>
        <tr>
          <td height="30" colspan="3">&nbsp;</td>
        </tr>
      </table></td>
  <tr>
    <td height="30" colspan="3">&nbsp;</td>
  </tr>
    </tr>
  
</table>
<?
}
include 'template.php';

?>
