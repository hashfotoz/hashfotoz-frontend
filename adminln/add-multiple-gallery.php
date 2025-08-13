<?
function main() {
extract($_REQUEST);
$Date=date('Y-m-d h:i:s',time());
$ID=$_GET['id'];
if (isset($_POST['Submit'])) {
  
if($Submit=='Add')
{
	$extension=array('jpeg','jpg','png','gif','JPG');
	foreach ($_FILES['image']['tmp_name'] as $key => $value) {
    $filename=$_FILES['image']['name'][$key];
    //echo "hii";
    $filename_tmp=$_FILES['image']['tmp_name'][$key];
    echo '<br>';
    $ext=pathinfo($filename,PATHINFO_EXTENSION);

    $finalimg='';
    if(in_array($ext,$extension))
    {
      if(!file_exists('../uploads/gallery/'.$filename))
      {
      move_uploaded_file($filename_tmp, '../uploads/gallery/'.$filename);
      $finalimg="gallery/".$filename;
      }else
      {
         $filename=str_replace('.','-',basename($filename,$ext));
         $newfilename=$filename.time().".".$ext;
         move_uploaded_file($filename_tmp, '../uploads/gallery/'.$newfilename);
         $finalimg="gallery/".$newfilename;
      }
      //$creattime=date('Y-m-d h:i:s');
   
      $rs_InsValues="INSERT INTO gallery_images set image='$finalimg',category_id='$category_id',sub_category_id='$sub_category_id',status='$status', adate = NOW()";
      
      mysqli_query($rs_InsValues,$conn);

    }
  }
	
	if($rs_InsValues)
	{
		$msg = 'Gallery Added Successfully';
		header('Location:add-gallery.php');
	}
	else
	{
		$msg = 'Could not able to add try once again!!!';
		header('Location:add-gallery.php');
	}
}
//if add ends

//if update starts
if($Submit=='Update')
{

    $filename = $_FILES['image']['name'];
	$filesize = $_FILES['image']['size'];
	$ext = strtolower(substr(strrchr($filename, "."), 1));
	$image_size = ($filesize / 1024);
	if($filename != '')
	{
		if($ext == 'jpg' or $ext == 'jpeg' or $ext == 'gif' or $ext == 'png')
		{		
			$path =date('d-m-Y_h-i-s').'_'.str_replace(" ","_",$filename);
			$image_path = "../uploads/gallery/".$path;
			$up_path = "gallery/".$path;
			copy($_FILES['image']['tmp_name'],$image_path);
			chmod($image_path,0777);
			
			$max_width = '400';
			$max_height = '300';
			
			if($ext=='jpg') $ext = 'jpeg';
			$t = 'imagecreatefrom'.$ext;
			$t = str_replace('.','',$t);
			$img = $t($image_path);
			
			$orig_width = imagesx( $img );
			$orig_height = imagesy( $img );
			$width = $orig_width;
			$height = $orig_height;
			
			# taller
			if ($height > $max_height) {
			$width = ($max_height / $height) * $width;
			$height = $max_height;
			}
			
			# wider
			if ($width > $max_width) {
			$height = ($max_width / $width) * $height;
			$width = $max_width;
			}	
			$SubQuery=" , image='$up_path'";
		}
	}
//image upload starts
 
	$edit_values =mysqli_query($conn,"update gallery_images set category_id='$category_id',sub_category_id='$sub_category_id', 
	  status='$status' $SubQuery where id='$ID'");
	if($edit_values)
	{
		$msg = 'Gallery Updated Successfully';
		header('Location:add-gallery.php');
	}
	else
	{
		$msg = 'Could not able to update try once again!!!';
		header('Location:add-gallery.php');
	}
}
}
//if update ends

//delete category images
if($act=='delete' && $ID>0)
{
	$select_image = mysqli_query($conn,"select * from gallery_images where id = '$ID'");
	$sel_res = mysqli_fetch_assoc($select_image);
	$delimg = $sel_res['image'];
	if($delimg!='')
	{
		$img_original='../uploads/'.$delimg;
		unlink($img_original);
	}
	
	$del_rows = mysqli_query($conn,"delete from gallery_images where id = '$ID'");
	if($del_rows)
	{
		$msg = 'Gallery Deleted Successfully';
		header('Location:add-gallery.php?msg='.$msg);
	
	}
	else
	{
		$msg = 'Could not able to delete try once again!!!';
		header('Location:add-gallery.php?msg='.$msg);
	}
}

//fetching data for editing starts
if($ID !='') {
$sel_rows=mysqli_query($conn,"select * from gallery_images where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
//fetching data for editing ends

//ajax status activation starts
if($_POST['act']=='ust')
{
	ob_clean();
	//echo $Status;
	if($id != '' && $status != '')
	{
		$rs_UpdReg = mysqli_query($conn,"update gallery_images set title='$title',status = '$status' where id = '$id'");
	}
	?>
	<?
    $rs_SelReg = mysqli_query($conn,"select * from gallery_images where id = '$id'");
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
		//alert(st);
	//alert(id);
			      $.ajax({
						url:'add-gallery.php',
						type: 'POST',
						data:'act=ust&id='+id+"&status="+st,		
						success:function(data){
							drwStatus(id, st)
						}			
					});
}//alert(act);
function drwStatus(id, St){

	//alert(St);
	//alert(id);
	if(St=='1'){
		$('#spSt'+id).html('<img src="images/green.gif" title="Active" />&nbsp;<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active"><img src="images/red1.gif" border="0" alt="Click To Change Inactive " title="Click To Change Inactive" /></span>');
	}
	else{
		$('#spSt'+id).html('<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive"><img src="images/green1.gif" border="0" alt="Click To change Active" title="Click To change Active"/></span>&nbsp;<img src="images/red.gif" border="0" title="Click To change Active"/>');
	}
}

	<!------------------------Status Activate End----------------------------!>
</script>

<!-- ajax admin status activation and inactivation start !-->

<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;gallery-images
      <?=$TYPE?></td>
  </tr>
  <?
	if($msg!='') {
	?>
  <tr>
    <td height="30" class="message"><?=$msg?></td>
  </tr>
  <? } ?>
  <tr>
    <td height="30" align="center" ><form action="" method="post" enctype="multipart/form-data" name="TheForm" onSubmit="return checkForm(this);">
        <table width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #736662">
          <tr>
            <td width="5%" height="40">&nbsp;</td>
            <td width="25%" height="40">&nbsp;</td>
            <td width="70%" height="40">&nbsp;</td>
          </tr>
          	  <tr>
          <td height="40">&nbsp;</td>
          <td height="40" class="field"> Category</td>
          <td height="40"><select name="category_id" class="big_textbox" onChange="getcategory(this.value);"   >
          	<option>Select Category</option>
          		<?php

          			$sel_rows1 = mysqli_query($conn,"select * from category");
          			while ($que_rows1 = mysqli_fetch_object($sel_rows1)) 
          			{
          		?>
          		
          	<option value="<?=$que_rows1->id;?>" <?php if($category_id==$que_rows1->id){?> selected <? } ?>><?=$que_rows1->category_name;?></option>
          <?php } ?>
          </select></td>
        </tr>
        	  <tr>
          <td height="40">&nbsp;</td>
          <td height="40" class="field"> Sub Category</td>
          <td height="40"><span id="Category_ID">
                    <select name="sub_category_id" id="sub_category_id" class="listbox" >
                      <option value="">Select Sub Category</option>
                    </select>
                    </span></td>
        </tr>
          
		

          <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Image</td>
            <td ><table align="left" width="100%">
                <tr>
                  <td align="left" width="50%">
                     <? if($id =='') { ?>
                    <input type="file" name="image[]" id="image" <? if($image =='') { ?> required  <? } ?> multiple>
                    <?php }else{?>
                    <input type="file" name="image" id="image" <? if($image =='') { ?> required  <? } ?> >
                    <?php } ?>
                    <br />
                    <span style="font-size:14px; color:#FF0000">(Please choose image of dimension 800px * 600px size should not exceed 200KB )</span></td>
                  <? if($image !='') { ?>
                  <td align="left" width="50%" height="110"><img src="../uploads/<?=$image?>" height="100" width="100" title="<?=$title?>" alt="<?=$title?>"></td>
                  <? } ?>
                </tr>
              </table></td>
          </tr>

         
          
		  <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Status</td>
            <td ><input type="radio" name="status" id="status" value="1" <? if($status =='1' ) { echo 'checked'; } ?> checked/>Active
            <input type="radio" name="status" id="status" value="0"  <? if($status =='0' ) { echo 'checked'; } ?>/>Inactive
            </td>
          </tr>
         
          <tr>
            <td height="40">&nbsp;</td>
            <td height="40">&nbsp;</td>
            <td height="40"><input type="submit" name="Submit" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" onClick="return checkForm(this);"></td>
          </tr>
        </table>
      </form></td>
  </tr>
  <tr>
    <td height="30" class="message">Gallery
  </tr>
  <?
    include "../pagination/type-pagination.php";
	
	$entries_per_page=10;

	$page = (isset($_GET['page'])?$_GET['page']:1);

	$result = mysqli_query($conn,"SELECT * from gallery_images order by id desc");          

	$num_rows = mysqli_num_rows($result);

	$total_pages = ceil($num_rows/$entries_per_page);

	$pagination = pagination_six($total_pages,$page);

	$offset = (($page * $entries_per_page) - $entries_per_page);
   
    $sel_values = mysqli_query($conn,"select * from gallery_images order by id desc limit $offset,$entries_per_page");
	
  if(mysqli_num_rows($sel_values)>0) {
  ?>
  
  <tr>
    <td height="30" align="center"><table width="100%"  border="0" cellpadding="2" cellspacing="2" class="table_border_list">
        <tr class="header_background">
          <td width="5%" height="30" align="center">S.No</td>
          <td width="5%" height="30" align="center">Category</td>
          <td width="5%" height="30" align="center">Sub Category</td>
         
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
	   
	  ?>
        <tr bgcolor="<? if($SNo%2==0) { ?>#ffe2f2<? } else { ?>#FFFFFF<? } ?>" class="listitem_text">
          <td height="30"><?=$SNo?></td>
           <?php 
          $sel_category = mysqli_fetch_object(mysqli_query($conn,"select * from gallery_category where id='$rows_values->category_id'"));
           $sel_sub_category = mysqli_fetch_object(mysqli_query($conn,"select * from gallery_sub_category where id='$rows_values->sub_category_id'"));

          ?>
          <td height="30"><?=$sel_category->category?></td>
          <td height="30"><?=$sel_sub_category->sub_category?></td>
          
		  
       
          
		  <td height="30" align="center">
          <? if($rows_values->image !='') {?>
            <img src="../uploads/<? echo $rows_values->image ?>" alt="<?=$rows_values->title?>" width="100" height="75" border="0">
            <? } else { ?> Not Found
			<? } ?></td>
			<td><div id="spSt<?=$rows_values->id?>"></div>
            <script>drwStatus('<?=$rows_values->id?>', '<?=$rows_values->status?>')</script></td>
           <td height="30"><a href="add-gallery.php?id=<?=$rows_values->id?>" ><img src="images/edit.gif" width="20" height="20" border="0"></a> <a href="#" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-gallery.php?act=delete&id=<?=$rows_values->id?>' }"><img src="images/delete.gif" width="20" height="20" border="0"></a></td>
         </tr>
        <? } ?>
      </table></td>
  </tr>
  <? } ?>
  <? if($num_rows > 10) { ?>
  <tr>
    <td height="50" valign="middle"><?=$pagination;?></td>
  </tr>
  <? } ?>
  <?   if($num_rows ==0) { ?>
  <tr>
    <td height="50" class="pagination_text">No Projects Found</td>
  </tr>
  <?
  }
  ?>
  <tr>
    <td height="30" valign="middle">&nbsp;</td>
  </tr>
</table>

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
	function getcategory(rcategory_id) {		
   //alert(rcategory_id);
		var strURL="fetch-category.php?rcategory_id="+rcategory_id;
			//alert(strURL);
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('Category_ID').innerHTML=req.responseText;		
						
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

<?
}
include 'template.php';

?>
