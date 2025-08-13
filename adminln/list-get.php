<?
function main() {
include '../includes/dbstring.php';

extract($_REQUEST);
$ID=$_GET['id'];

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
				
			$qu="delete from `get_involve` where `id`='$del[$i]'";
			mysqli_query($conn,$qu);
			}

		}
 		$msg = 'Get involved Details Deleted Successfully';
		header('Location:list-get.php?msg='.$msg);
 	}
//echo $subQry;
//pagination starts

   include "../pagination/menu-category-pagination.php";
	
	$entries_per_page=20;

	$page = (isset($_GET['page'])?$_GET['page']:1);

	$result = mysqli_query($conn,"SELECT * from get_involve where 1=1  $subQry order by id desc");          

	$num_rows = mysqli_num_rows($result);

	$total_pages = ceil($num_rows/$entries_per_page);

	$pagination = pagination_six($total_pages,$page);

	$offset = (($page * $entries_per_page) - $entries_per_page);
//pagination Ends

//deleting starts
if($act=='delete' && $ID>0)
{
	$sel_rows=mysqli_query($conn,"select * from get_involve where id='$ID' ");
    $img_rows=mysqli_fetch_object($sel_rows);
	if($img_rows->image_upath !='')
	{
		unlink('../uploads/category-images/'.$img_rows->image_upath);
		unlink('../uploads/category-images/600-'.$img_rows->image_upath);
	}
	
	//deleting rows from table
	$del_rows = mysqli_query($conn,"delete from get_involve where id = '$ID'");
	if($del_rows)
	{
		$msg = 'Get involve Deleted Successfully';
		header('Location:list-get.php?msg='.$msg);
	
	}
	else
	{
		$msg = 'Could not able to delete try once again!!!';
		header('Location:list-get.php?msg='.$msg);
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
		$rs_UpdReg = mysqli_query($conn,"update get_involve set status = '$status' where id = '$id'");
	}
	?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from get_involve where id = '$id'");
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
				url:'list-get.php',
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
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;List Get Involve </td>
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
            <td width="40%" height="40"><input type="submit" name="submit" value="Search" class="submitbox" > &nbsp;&nbsp; <input type="button" name="View All" value="View All" onClick="window.location.href='list-category.php'" class="submitbox" /></td>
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
   $sel_values = mysqli_query($conn,"select * from get_involve order by id desc ");
   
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
          <td width="15%" height="30" align="center">Name</td>
          <td width="15%" height="30" align="center">Email</td>
          <td width="15%" height="30" align="center">Mobile</td>
          <td width="15%" height="30" align="center">PAN</td>
          
          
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
	  $id=$rows_values->id;
	  $interest=$rows_values->interest;
	  $name=$rows_values->name;
	  $email=$rows_values->email;
	  $request_product=$rows_values->request_product;
	  $mobile=$rows_values->mobile;
	  $pan=$rows_values->pan;
	  $get_menu_name=mysqli_query($conn,"select * from category where id='$rcategory_id'");
	  $fetch_menu_details=mysqli_fetch_object($get_menu_name);
	
	  ?>
        <tr bgcolor="<? if($SNo%2==0) { ?>#ffe2f2<? } else { ?>#FFFFFF<? } ?>" class="listitem_text">
        	<td height="30"><input type="checkbox" name="ch[]" id="ckbox" value="<?php echo $rows_values->id;?>"/></td>
          <td height="30"><?=$SNo?></td>
          <td height="30"><?=stripslashes($name)?></td>
          <td height="30"><?=stripslashes($email);?></td>
          <td height="30"><?=stripslashes($mobile);?></td>
          <td height="30"><?=stripslashes($pan);?></td>
       	  
          
          <td height="30">
          	<a href="view-enquiry1.php?id=<?=$rows_values->id?>" >
        		<img src="images/View_icon.png" width="20" height="20" border="0">
        	</a>
          	<a href="#" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-get.php?act=delete&id=<?=$rows_values->id?>' }"><img src="images/delete.gif" width="20" height="20" border="0"></a>
          </td>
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
    <td height="50" class="pagination_text">No Get involve Found</td>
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

