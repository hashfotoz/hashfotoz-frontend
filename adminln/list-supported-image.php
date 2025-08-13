<?
function main() {
include '../includes/dbstring.php';
extract($_REQUEST);
$ID=$_GET['id'];
$album_id=$_GET['album_id'];

$rcategory_id=$_REQUEST['rcategory_id'];

//search starts
if($submit=='Search')
{ 
	if($rcategory_id >0)
	{
		$subQry .= " AND rcategory_id = '$rcategory_id' ";
	}
	
}
if(isset($_REQUEST['sub_x']))
 	{
  	$del=$_REQUEST[ch];
  	//echo count($del);
  		
		if(count($del)>0)
  		{
			for($i=0;$i<count($del);$i++)
			{
				
			$qu="delete from `support_image` where `id`='$del[$i]'";
			mysqli_query($conn,$qu);
			}

		}
 		$msg = 'Image Details Deleted Successfully';
		header('Location:list-supported-image.php?album_id='.$album_id.' && msg='.$msg);
 	}
//echo $subQry;
//pagination starts

   include "../pagination/menu-category-pagination.php";
	
	$entries_per_page=20;

	$page = (isset($_GET['page'])?$_GET['page']:1);

	$result = mysqli_query($conn,"SELECT * from support_image where album_id=$album_id $subQry order by id desc");          

	$num_rows = mysqli_num_rows($result);

	$total_pages = ceil($num_rows/$entries_per_page);

	$pagination = pagination_six($total_pages,$page);

	$offset = (($page * $entries_per_page) - $entries_per_page);
//pagination Ends

//deleting starts
if($act=='delete' && $ID>0)
{
	$sel_rows=mysqli_query($conn,"select * from support_image where id='$ID' ");
    $img_rows=mysqli_fetch_object($sel_rows);
	if($img_rows->image_upath !='')
	{
		unlink('../uploads/category-images/'.$img_rows->image_upath);
		unlink('../uploads/category-images/600-'.$img_rows->image_upath);
	}
	
	//deleting rows from table
	$del_rows = mysqli_query($conn,"delete from support_image where id = '$ID'");
	if($del_rows)
	{
		$msg = 'Image Deleted Successfully';
		header('Location:list-supported-image.php?album_id='.$album_id.' && msg='.$msg);
	
	}
	else
	{
		$msg = 'Could not able to delete try once again!!!';
		header('Location:list-supported-image.php?album_id='.$album_id.' && msg='.$msg);
	}
}
//deleting ends

//ajax status activation starts
if($_POST['act']=='ust')
{
	ob_clean();
	//echo $Status;
	if($id != '' && $status != '')
	{
		$rs_UpdReg = mysqli_query($conn,"update support_image set status = '$status' where id = '$id'");
	}
	?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from support_image where id = '$id'");
	if(mysqli_num_rows($rs_SelReg)>0)
	{
		$rows_Reg = mysqli_fetch_object($rs_SelReg);
	}			
	?>
<script>drwStatus('<?=$rows_Reg->id?>', '<?=$rows_Reg->status?>')</script>
<?
	exit();
	}
//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
		//alert(id);
			    $.ajax({
				url:'list-supported-image.php',
				data:'act=ust&id='+id+"&status="+st,		
				type:'POST',
				success:function(data){
				//alert(data)	
				drwStatus(id, st)
				}			
			});
}//alert(act);
function drwStatus(id, St){

	//alert(St);
	if(St=='1'){
		$('#spSt'+id).html('<img src="images/green.gif" title="Active" />&nbsp;<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active"><img src="images/red1.gif" border="0" alt="Click To Change Inactive " title="Click To Change Inactive" /></span>');
	} 
	else{
		$('#spSt'+id).html('<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive"><img src="images/green1.gif" border="0" alt="Click To change Active" title="Click To change Active"/></span>&nbsp;<img src="images/red.gif" border="0" title="Click To change Active"/>');
	}
}
</script>
<!-- ajax admin status activation and inactivation start !-->

<body onLoad="getcat_id(<?=$rcategory_id?>)">
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;<a href="#" target="_parent" class="back_link">Manage Sorting Menu & Category</a>&nbsp;&raquo;&nbsp;<a href="#" target="_parent" class="back_link">List Category</a>&nbsp;&raquo;&nbsp;Supported Image</td>
  </tr>
  <tr>
    <td height="30" class="backlink_text"><a href="add-supported-image.php?album_id=<?php echo $album_id;?>" class="back_link" style="color:#008dd2;">Add Image Here...</a></td>
  </tr>
  <?php /*?><tr>
    <td height="30"><form action="#" name="form2" method="post" enctype="multipart/form-data" >
        <table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td width="40%" height="40" ><select name="rcategory_id" id="rcategory_id" class="listbox">
                <option value="0">Select Category</option>
                <? $sql=mysql_query("SELECT * FROM category where status = '1' ORDER BY sorting_order asc ");
				while ($row = mysql_fetch_assoc($sql))
				{
					?>
                <option value="<?=$row['id']?>" <? if($row['id'] == $rcategory_id) { ?>selected<? } ?> ><? echo $row['category_name'];?></option>
                <?
				}
				?>
              </select></td>
            <td width="40%" height="40"><input type="submit" name="submit" value="Search" class="submitbox" > &nbsp;&nbsp; <input type="button" name="View All" value="View All" onClick="window.location.href='list-sorting-category.php'" class="submitbox" /></td>
            <td width="20%" height="40"></td>
          </tr>
        </table>
      </form></td>
  </tr><?php */?>
  <tr>
    <td height="20" class="message">&nbsp;</td>
  </tr>
  <?
	if($msg!='') {
	?>
  <tr>
    <td height="30" class="message"><?=$msg?></td>
  </tr>
  <? } ?>
  <?
  //fetching starts
   $sel_values = mysqli_query($conn,"select * from support_image where album_id=$album_id $subQry order by id desc limit $offset,$entries_per_page");
   
  if(mysqli_num_rows($sel_values)>0) {
  ?>
  <form action="" method="post" name="form2" enctype="multipart/form-data">
  <tr>

    <td height="30" align="left">

    	<table width="100%"  border="0" cellpadding="2" cellspacing="2" class="table_border_list">
    		<input type="image" name="sub" src="images/delete_but.png" alt="Delete" title="Delete" border="0" onclick="javascript: return confirm_del1();" />
        <tr class="header_background">
        	<td width="5%" height="30" align="center"><input type="checkbox" name="checkall" value="1" onclick="javascript:return check();"/></td>
          <td width="5%" height="30" align="center">S.No</td>
          <td width="25%" height="30" align="center">Category</td>
          <td width="25%" height="30" align="center">Title</td>
          <td width="15%" height="30" align="center">Image</td>
          <td width="10%" height="30" align="center">Status</td>
          <td width="10%" height="30" align="center">Actions</td>
        </tr>
        <?
	 $SNo = 0;
	 if($offset ==0)
	 {
		 $SNo = 0;
	 }
	 else
	 {
		 $SNo = $offset;
	 }
	 
	  while($rows_values = mysqli_fetch_object($sel_values)) {
	  $SNo = $SNo + 1;
	  $rcategory_id=$rows_values->rcategory_id;
	  $category_id=$rows_values->category_id;
	  $category_name=$rows_values->category_name;
	  $get_menu_name=mysqli_query($conn,"select * from sorting_category where id='$rows_values->album_id'");
	  $fetch_menu_details=mysqli_fetch_object($get_menu_name);

	
	  ?>
        <tr bgcolor="<? if($SNo%2==0) { ?>#ffe2f2<? } else { ?>#FFFFFF<? } ?>" class="listitem_text">
        	<td height="30"><input type="checkbox" name="ch[]" id="ckbox" value="<?php echo $rows_values->id;?>"/></td>
          <td height="30"><?=$SNo?></td>
          <td height="30"><?=stripslashes($fetch_menu_details->category_name)?></td>
          <td height="30"><?=stripslashes($category_name);?></td> 
          <td><? 
			$image1=$rows_values->image_upath;
			if($image1 !='') { if(file_exists('../uploads/category-images/'.$image1)) { $thumb_img_src1 = '../uploads/category-images/'.$image1; } else { $thumb_img_src1 = '../uploads/category-images/'.$image1; } ?><img src="../uploads/category-images/<?=$image1?>" style="height:100px;"><? } ?></td>
          <td><div id="spSt<?=$rows_values->id?>"></div>
            <script>drwStatus('<?=$rows_values->id?>', '<?=$rows_values->status?>')</script></td>
          <td height="30"><a href="add-supported-image.php?id=<?=$rows_values->id?>&&album_id=<?=$rows_values->album_id?>" ><img src="images/edit.gif" width="20" height="20" border="0"></a> <a href="#" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-supported-image.php?act=delete&id=<?=$rows_values->id?>' }"><img src="images/delete.gif" width="20" height="20" border="0"></a></td>
        </tr>
        <? } ?>
      </table>

    </td>
  <tr>
    <td height="20" class="message">&nbsp;</td>
  </tr>
    </tr>
  
  <? } ?>
  <? if($num_rows > 20) { ?>
  <tr>
    <td height="50" valign="middle"><?=$pagination;?></td>
  </tr>
  <? } ?>
    </tr>
  
  <?   if($num_rows ==0) { ?>
  <tr>
    <td height="50" class="pagination_text">No Supported Image Found</td>
  </tr>
  <?
  }
  ?>
    </tr>
  
</table>
</form>
<?
}
include 'template.php';
?>

<script>
function confirm_del()
{
	if (confirm("Are you sure you want to remove?")==true)
		return true;
	else
		return false;	
}
</script>

<script>
function confirm_del1()
{
	var value="0";
	var q	=	document.form2.ckbox.length;
	var v	=	document.form2.ckbox.checked;
	for(var k=0; k < q; k++)
	{
		if(document.form2.ckbox[k].checked)
		{	
			value="1";
			//alert(value);
			if (confirm("Are you sure you want to remove?")==true)
			return true;
			else
			return false;	
		}
		
	}
	if(v==true)
	 {
		if (confirm("Are you sure you want to remove?")==true)
			return true;
			else
			return false;	

	 }
	 if(value=="0")
	 {
		alert("Please Check Any Checkbox");
		 return false;
	 }
	
}
</script>

<script>
function check()
{
   var t	=	document.form2.ckbox.length;
	//alert("hai");
	if(document.form2.checkall.checked)
	{
	  
		if(t!='')
		{
			if(t==undefined)
			{
			 for(var s=1; s <= 1; s++)
			{
				document.form2.ckbox.checked=true;
			}
			 
			}
			else
			{
			for(var s=0; s <= document.form2.ckbox.length; s++)
			{
				document.form2.ckbox[s].checked=true;
			}
			}
		}
	}
	if(!document.form2.checkall.checked)
	{
	   if(t!='')
	   {
			if(t==undefined)
			{
				for(var s=1; s <= 1; s++)
				{
				  document.form2.ckbox.checked=false;
				}
			}
			else
			{
			   for(var i=0; i < document.form2.ckbox.length; i++)
			   {
			     document.form2.ckbox[i].checked=false;
			   }
			}
	   }
	   
	}
			
}
</script>

