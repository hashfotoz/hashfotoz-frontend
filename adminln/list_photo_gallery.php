<?
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');
date_default_timezone_set("Asia/Kolkata");
include '../includes/dbstring.php';

include 'global-functions.php';
extract($_REQUEST);
if($_SESSION['USER_ID']=='') header('Location:index.php');
extract($_REQUEST);
if($_SESSION['USER_ID']=='') header('Location:index.php');
$ID=$_GET['id'];
$page=$_GET['page'];

$Category=$_REQUEST['category'];
$Subcategory = $_REQUEST['subcategory'];
$Prd_name = $_REQUEST['prd_name'];
$Prd_code = $_REQUEST['prd_code'];
//search starts
if($rcategory_id > 0)
{
	$subQry = " AND category_id = '$rcategory_id' ";
}
if($subcategory_id > 0)
{
	$subQry .= " AND subcategory_id = '$subcategory_id'  ";
}
if($Prd_name !='')
{
	
	$subQry .= " AND product_name LIKE '%$Prd_name%'";
}
if($Prd_code !='')
{
	
	$subQry .= " AND product_code LIKE '%$Prd_code%'";
}

	
//echo $subQry;
//pagination starts

    include "../pagination/products-pagination.php";
	
	$entries_per_page=20;

	$page = (isset($_GET['page'])?$_GET['page']:1);

	$result = mysqli_query($conn,"SELECT * from photo_gallery where 1=1 $subQry order by id desc");          

	$num_rows = mysqli_num_rows($result);

	$total_pages = ceil($num_rows/$entries_per_page);

	$pagination = pagination_six($total_pages,$page);

	$offset = (($page * $entries_per_page) - $entries_per_page);
	
//pagination Ends

//deleting starts
if($act=='delete' && $ID > 0)
{
	$sel_rows=mysqli_query($conn,"select * from photo_gallery where id='$ID' ");
    $img_rows=mysqli_fetch_object($sel_rows);
    if($img_rows->image1 !='')
	{
		unlink('../uploads/'.$img_rows->image1);
		unlink('../uploads/'.$img_rows->thumb_image1);
	}
	if($img_rows->image2 !='')
	{
		unlink('../uploads/'.$img_rows->image2);
		unlink('../uploads/'.$img_rows->thumb_image2);
	}
	if($img_rows->image3 !='')
	{
		unlink('../uploads/'.$img_rows->image3);
		unlink('../uploads/'.$img_rows->thumb_image3);
	}
	if($img_rows->image4 !='')
	{
		unlink('../uploads/'.$img_rows->image4);
		unlink('../uploads/'.$img_rows->thumb_image4);
	}
	//deleting rows starts
	$del_stock=mysqli_query($conn,"delete from size_stock where p_id='$ID'");
	$del_rows = mysqli_query($conn,"delete from photo_gallery where id='$ID'");
	if($del_rows)
	{
		$msg = 'Image Deleted Successfully';
		header('Location:list_photo_gallery.php?msg='.$msg);
	}
	else
	{
		$msg = 'Could not able to delete try once again!!!';
		
	}
	//deleting rows ends
}

if(isset($_REQUEST['sub_x']))
 	{
  	$del=$_REQUEST[ch];
  	//echo count($del);
  		
		if(count($del)>0)
  		{
			for($i=0;$i<count($del);$i++)
			{
				
			$qu="delete from `photo_gallery` where `id`='$del[$i]'";
			mysqli_query($conn,$qu);
			}

		}
 		$msg = 'Image Deleted Successfully';
		header('Location:list_photo_gallery.php?msg='.$msg);
 	}	
//deleting ends

//ajax status activation starts
if($_POST['act']=='ust')
{
	ob_clean();
	//echo $Status;
	if($id != '' && $status != '')
	{
		$rs_UpdReg = mysqli_query($conn,"update photo_gallery set status = '$status' where id = '$id'");
	}
	?>
<?
    $rs_SelReg =mysqli_query($conn,"select * from photo_gallery where id = '$id'");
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
				url:'list_photo_gallery.php',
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
<!DOCTYPE HTML>
<html>
<head>
<title><?php echo $site_name;?> -  Admin Panel</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="<?php echo $site_path;?>images/pick/favicon.png" rel="shortcut icon">
<!--stylesheet for admin style starts -->
<link href="css/admin-style.css" rel="stylesheet" type="text/css">
<!--stylesheet for admin style ends -->
<!--stylesheet for pagination starts -->
<link href="css/stylesheet.css" rel="stylesheet" type="text/css">
<link href="css/style2.css" rel="stylesheet" type="text/css">
<!--stylesheet for pagination ends-->
<!-- ajax admin status activation and inactivation starts !-->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<!-- ajax admin status activation and inactivation end !-->
<!--java script for date picker starts-->
<link  href="js/date-picker/datepicker.css" rel="stylesheet" type="text/css" media="screen" />
<link  href="js/date-picker/datepicker_dashboard/datepicker_dashboard.css" rel="stylesheet" type="text/css" media="screen" />
<link  href="js/date-picker/datepicker_vista/datepicker_vista.css" rel="stylesheet" type="text/css" media="screen" />
<script src="js/date-picker/mootools-core.js" type="text/javascript"></script>
<script src="js/date-picker/mootools-more1.js" type="text/javascript"></script>
<script src="js/date-picker/Locale.en-US.DatePicker.js" type="text/javascript"></script>
<script src="js/date-picker/Picker.js" type="text/javascript"></script>
<script src="js/date-picker/Picker.Attach.js" type="text/javascript"></script>
<script src="js/date-picker/Picker.Date.js" type="text/javascript"></script>
<script>
	window.addEvent('domready', function(){
		new Picker.Date('dashboard', {
			pickerClass: 'datepicker_dashboard'
		});
	new Picker.Date('vista', {
			pickerClass: 'datepicker_vista'
		});


	});
</script>
<!--java script for date picker ends-->
<!--stylesheet for pagination starts -->
<link href="css/stylesheet.css" rel="stylesheet" type="text/css">
<!--stylesheet for pagination ends-->
<link rel="stylesheet" type="text/css" href="css/style.css" />
<script type="text/javascript" src="js/jquery.prettyPhoto.js"></script>
<script type="text/javascript" src="js/main.js"></script>
</head>
<body onLoad="getpcat_id(<?=$rcategory_id?>);">
	<form action="" method="post" name="form2" enctype="multipart/form-data">
<table width="100%"  border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td width="6%">&nbsp;</td>
    <td width="88%" align="center" valign="top"><table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" class="table_layout">
        <tr>
          <td align="center" valign="top"><table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="37%" align="center" height="70" valign="middle" class="admin_heading"><img src="<?php echo $site_image;?>" alt="<?php echo $site_name;?> Logo" title="<?php echo $site_name;?> Logo" align="absmiddle" style=" margin:10px;width: 200px;"> <?php echo $site_name;?> -  Admin Panel</td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td align="center" valign="top"><? include "menu.php";?></td>
        </tr>
        <tr>
          <td height="440" align="center" valign="top">

<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;List Image </td>
  </tr>

 
  <?
	if($msg!='') {
	?>
  <tr>
    <td height="30" class="message"><?=$msg?></td>
  </tr>
  <? } ?>
  <tr>
    <td height="30" class="message">
<input type="image" name="sub" src="images/delete_but.png" alt="Delete" title="Delete" border="0" onclick="javascript: return confirm_del1();"/></td>
</tr>
<?
  //fetching starts
  $sel_values = mysqli_query($conn,"select * from photo_gallery where 1=1 $subQry order by id desc limit $offset,$entries_per_page");
 //echo "select * from products where 1=1 $subQry order by id desc limit $offset,$entries_per_page";
   
  if(mysqli_num_rows($sel_values)>0) {
  ?>

<tr>
  <td height="30" align="center"><table width="100%"  border="0" cellpadding="2" cellspacing="2" class="table_border_list">
      <tr class="header_background">
      	<td width="5%" height="30" align="center"><input type="checkbox" name="checkall" value="1" onclick="javascript:return check();"/></td>
        <td width="2%" height="30" align="center">S.No</td>
        <td width="28%" height="30" align="center">Title</td>
        <td width="15%" height="30" align="center">Image</td>
        <td width="5%" height="30" align="center">Priority</td>
        <td width="10%" height="30" align="center">Status</td>
        <td width="15%" height="30" align="center">Actions</td>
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
      $rcategory_id=$rows_values->rcategory_id;//menu
	  $category_id=$rows_values->category_id;//category
	  $subcategory_id=$rows_values->subcategory_id;// subcategory
	  $product_name=$rows_values->product_name;
	  $sorting_order=$rows_values->sorting_order;
	  
	  //selcting product category name from category table
	  $sel_menu=mysqli_query($conn,"select * from photo_gallery_category where id='$rcategory_id'");
	  $fetch_menu_details=mysqli_fetch_object($sel_menu);
	  $pcat_name=$fetch_menu_details->category_name;
	  
	  //selcting product sub category name from subcategory table
	  $sel_cate=mysqli_query($conn,"select * from subcategory where id='$category_id' and category_id='0'");
	  $fetch_cat_details=mysqli_fetch_object($sel_cate);
	  $psubcat=$fetch_cat_details->category_name;
	  
	   //selcting product sub category name from subcategory table
	  $sel_subcat_name=mysqli_query($conn,"select * from subcategory where id='$subcategory_id'");
	  $fetch_subcat_name=mysqli_fetch_object($sel_subcat_name);
	  $subcat_name=$fetch_subcat_name->category_name;
	 
	  ?>
      <tr bgcolor="<? if($SNo%2==0) { ?>#fce1ec<? } else { ?>#FFFFFF<? } ?>" class="listitem_text">
      	<td height="30"><input type="checkbox" name="ch[]" id="ckbox" value="<?php echo $rows_values->id ;?>"/></td>
        <td height="30"><?=$SNo?></td>
        <td><?=stripslashes($product_name)?></td>
        <td>
					<?$image=$rows_values->image;
					 if($rows_values->image !='') {?>
					<a href="../uploads/<?=$rows_values->image?>" target="_blank"><img src="<?=$site_path;?>uploads/<?php echo $image;?>" alt="<?=stripslashes($product_name)?>" title="<?=stripslashes($product_name)?>"  height="80" width="80" ></a>
					<? } ?>
		</td>
		<td><?=stripslashes($sorting_order)?></td>

        <td><div id="spSt<?=$rows_values->id?>"></div>
          <script>drwStatus('<?=$rows_values->id?>', '<?=$rows_values->status?>')</script></td>

        <td height="30">
        	<!-- <a href="view-products.php?id=<?=$rows_values->id?>" ><img src="images/View_icon.png" width="20" height="20" border="0"></a> -->
        	<a href="add_photo_gallery.php?<? if($page != '') { ?>page=<?=$page?>&<? } ?><? if($Category > 0) { ?>category=<?=$Category?>&<? } ?><? if($Subcategory > 0) { ?>subcategory=<?=$Subcategory?>&<? } ?><? if($Prd_name > 0) { ?>prd_name=<?=$Prd_name?>&<? } ?>id=<?=$rows_values->id?>" ><img src="images/edit.gif" width="20" height="20" border="0"></a>
        	<a href="#" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list_photo_gallery.php?act=delete&<? if($Category > 0) { ?>category=<?=$Category?>&<? } ?><? if($Subcategory > 0) { ?>subcategory=<?=$Subcategory?>&<? } ?><? if($Prd_name > 0) { ?>prd_name=<?=$Prd_name?>&<? } ?>id=<?=$rows_values->id?>' }"><img src="images/delete.gif" width="20" height="20" border="0"></a>
        </td>

      </tr>
      <? } ?>
    </table></td>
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
  <td height="50" class="pagination_text">No Image Found</td>
</tr>
<?
  }
  ?>
</tr>
</table>
</form>
<script type="text/javascript">
function getXMLHTTP() { //fuction to return the xml http object
		var xmlhttp=false;
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}
		 	
		return xmlhttp;
    }
	function getpcat_id(rcategory_id) {		
    //alert(rcategory_id);
		var strURL="fetch-subcategory.php?rcategory_id="+rcategory_id+"&subcategory_id=<?=$subcategory_id?>";
			
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subcat_id').innerHTML=req.responseText;		
						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}
</script>
</td>
        </tr>
      </table></td>
    <td width="6%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td height="30" align="center" class="copyright">Copyright &copy; <?php echo $site_name;?> . All Rights Reserved.</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>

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