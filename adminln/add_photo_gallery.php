<?
function main() {
include '../includes/dbstring.php';
extract($_REQUEST);
$ID=$_GET['id'];
$page=$_GET['page'];


include "image-upload-script.php";

if(isset($_POST['Submit']))
{
  $brand = addslashes($brand);
	$product_name = addslashes($product_name);
	$url = addslashes($url);
	$product_code = addslashes($product_code);
	$product_description = addslashes($product_description);
	$product_notes = addslashes($product_notes);
	$product_fabric = addslashes($product_fabric);
	$sorting_order = addslashes($sorting_order);
	$meta_title = addslashes($meta_title);
	$meta_keywords = addslashes($meta_keywords);
	$meta_description = addslashes($meta_description);
	$product_notes = addslashes($product_notes);
	$product_fabric = addslashes($product_fabric);
	$product_care = addslashes($product_care);
if($url !='')
{
$video_urlvalue=explode("v=", $url);
$videoid=$video_urlvalue[1];
}

	
	//$total_price = round(($prdprice_inr - $discount_price),2);
	
	//if add starts

if($Submit=='Add')
{
	$seo_title = 	strtolower($product_name);				 
 	$slug_url  =  	str_replace(' ', '-', $seo_title);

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
      if(!file_exists('../uploads/photo_gallery/'.$filename))
      {
      move_uploaded_file($filename_tmp, '../uploads/photo_gallery/'.$filename);
      $finalimg="photo_gallery/".$filename;
      }else
      {
         $filename=str_replace('.','-',basename($filename,$ext));
         $newfilename=$filename.time().".".$ext;
         move_uploaded_file($filename_tmp, '../uploads/photo_gallery/'.$newfilename);
         $finalimg="photo_gallery/".$newfilename;
      }
      //$creattime=date('Y-m-d h:i:s');
   
      $insert_values =mysqli_query($conn,"insert into photo_gallery set `rcategory_id`='$rcategory_id', `product_name` = '$product_name',`sorting_order` = '$sorting_order',`status` = '$status',`image`='$finalimg',`created_datetime` = NOW()");
      
      

    }
  }

	
	 if($insert_values)
		{
			$msg ='Image Added Successfully';
			header('Location:list_photo_gallery.php?msg='.$msg);
		}
		else
		{
			$msg = 'Could not able to add try once again!!!';
		}
}

	
	//if add ends

if($Submit=='Update')
	{
		$seo_title = 	strtolower($product_name);				 
	 	$slug_url  =  	str_replace(' ', '-', $seo_title);
		$file_name = $_FILES["image"]["name"];
      	$type = $_FILES["image"]["type"];
      
	
if($file_name!=''){
if($type == "image/jpg" || $type == "image/png" || $type == "image/jpeg")
      {
      $tmp_name = $_FILES["image"]["tmp_name"]; 
      $path =date('d-m-Y_h-i-s').'_'.str_replace(" ","_",$file_name);  
  
      $up_path1 = "../uploads/photo_gallery/".$path;
      $up_path = "photo_gallery/".$path;
      move_uploaded_file($tmp_name, $up_path1);
      $edit_values =mysqli_query($conn,"update photo_gallery set `rcategory_id`='$rcategory_id',product_name = '$product_name',`sorting_order` = '$sorting_order',status = '$status',`image`='$up_path', modified_datetime=NOW() where id='$ID'");
      if($edit_values)
		{
			if($page !=''){
			$msg = 'Image Updated Successfully';
			header('Location:list_photo_gallery.php?msg='.$msg.'&page='.$page);
			}else{
			$msg = 'Image Updated Successfully';
			header('Location:list_photo_gallery.php?msg='.$msg);
			}
		}
		else
		{
			$msg = 'Could not able to add try once again!!!';
		}


    }
    else{
    	echo "<script>alert('Please upload Jpg, Jpeg, Png file Format')</script>";
    }

  }
  else{
  	 $edit_values =mysqli_query($conn,"update photo_gallery set `rcategory_id`='$rcategory_id',product_name = '$product_name',`sorting_order` = '$sorting_order',status = '$status',modified_datetime=NOW() where id='$ID'");
  	 if($edit_values)
		{
			if($page !=''){
			$msg = 'Image Updated Successfully';
			header('Location:list_photo_gallery.php?msg='.$msg.'&page='.$page);
			}else{
			$msg = 'Image Updated Successfully';
			header('Location:list_photo_gallery.php?msg='.$msg);
			}
		}
		else
		{
			$msg = 'Could not able to add try once again!!!';
		}

  }
	}
	//if update ends
	
	//if update ends
}

//fetching data for editing starts
if($ID !='')
{
	$sel_rows=mysqli_query($conn,"select * from photo_gallery where id='$ID' ");
	$rows_R = mysqli_fetch_object($sel_rows);
	foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
<!--java script for rich text box starts-->
<script src="https://cdn.ckeditor.com/4.7.3/full-all/ckeditor.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js" ></script>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../js/bootstrap-select/bootstrap-select.css" />
<script src="../js/bootstrap-select/bootstrap-select.js"></script>
<style type="text/css">

#menu>ul {
	margin-top:16px !important;
}
.textbox, .big_textbox, .video_url, .textbox_fullwidth {
	height:27px !important;
}
.dropdown-toggle
{
	width:300px !important;
    text-overflow: ellipsis !important;
}

</style>
<body onLoad="<? if($ID > 0) { ?>getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>); <? } ?>">
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;
      <? if($ID > 0) { echo "Edit"; } else echo "Add";?>
      Image </td>
  </tr>
  <?
	if($msg!='') {
	?>
  <tr>
    <td height="30" class="message"><?=$msg?></td>
  </tr>
  <? } ?>
  <tr>
    <td height="30" align="center" ><form action="" method="post" enctype="multipart/form-data" name="form1">
        <table width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #ccd5df">
          <tr>
            <td width="50%" valign="top"><table align="center" width="90%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="36%" height="40">&nbsp;</td>
                  <td width="64%" height="40">&nbsp;</td>
                </tr>
                <tr>
                	<td height="40">&nbsp;</td>
                  <td  height="50" class="field">Title<span class="red">*</span></td>
                  <td><input type="text" name="product_name" id="product_name" value="<?=stripslashes($product_name);?>" class="textbox_fullwidth" required></td>
                </tr>
                <tr>
                	<td height="40">&nbsp;</td>
                  <td  height="50" class="field">Display Order<span class="red">*</span></td>
                  <td><input type="number" name="sorting_order" id="sorting_order" value="<?=stripslashes($sorting_order);?>" class="textbox_fullwidth" required></td>
                </tr>
                <tr>
                	<td height="40">&nbsp;</td>
                  <td class="field"  height="60">Featured Image</td>
                  <td>
                    <span style="font-size:12px; color:#FF0000">Please upload upto 200kb each image<br> Attach Your File ( jpg, png, jpeg )</span><br>
                    <? if($image !='') { if(file_exists('../uploads/'.$image)) { $image = '../uploads/'.$image; } else { $image = '../uploads/'.$image; } ?>
                    <img src="<?=$site_path;?>uploads/<?php echo $image; ?>" style=" max-height:80px;">
                    <? } ?>
                    <?php if($id =='') { ?>
                  <input type="file" name="image[]" id="image" value="<?=stripslashes($image);?>" required multiple>
                  <?php } else { ?>
                    <input type="file" name="image" id="image" <? if($image =='') { ?> required  <? } ?> >
                    <?php } ?>
                </td>
                </tr>
               
              </table></td>
            <td width="50%" valign="top"><table align="center" width="90%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="35%" height="40">&nbsp;</td>
                  <td width="65%" height="40">&nbsp;</td>
                </tr>
             
                <tr>
                  <td class="field" height="50">Status</td>
                  <td ><input type="radio" name="status" id="status" value="1" <? if($status =='' || $status =='1' ) { echo 'checked'; } ?> required/>
                    Active
                    <input type="radio" name="status" id="status" value="0"  <? if($status =='0' ) { echo 'checked'; } ?>/>
                    Inactive </td>
                </tr>
                

</table>
</td></tr>

         
          
          <tr>
            <td height="40">&nbsp;</td>
            <td height="80"><input type="submit" name="Submit" class="submitbox" value="<? if($ID > 0) {   echo  "Update"; } else echo "Add";?>" ></td>
            <td width="0%" height="80">&nbsp;</td>
          </tr>
        </table>
      </form></td>
  <tr>
    <td height="30" colspan="3">&nbsp;</td>
  </tr>
    </tr>
  
</table>
<script>
	CKEDITOR.plugins.addExternal('texttransform', '<?=dirname($_SERVER['PHP_SELF'])?>/js/ckeditor/plugins/texttransform/', 'plugin.js');
	CKEDITOR.plugins.addExternal('youtube', '<?=dirname($_SERVER['PHP_SELF'])?>/js/ckeditor/plugins/youtube/', 'plugin.js');
		CKEDITOR.replace( 'editor1', {
			//extraPlugins: 'uploadimage,embed,autoembed,youtube,texttransform',
			height: 100,

			// Upload images to a CKFinder connector (note that the response type is set to JSON).
			//uploadUrl: 'js/ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files&responseType=json',
			
			// Configure your file manager integration. This example uses CKFinder 3 for PHP.
			/*filebrowserBrowseUrl: 'js/ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl: 'js/ckeditor/ckfinder/ckfinder.html?type=Images',*/
			//filebrowserUploadUrl: 'js/ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			//filebrowserImageUploadUrl: 'js/ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			
			image_previewText : CKEDITOR.tools.repeat( ' ', 1 ),
			
			toolbarGroups: [
				{ name: 'basicstyles', groups: [ 'basicstyles' ] },
				{ name: 'others', groups: [ 'others' ] },
				
		{ name: 'clipboard', groups: [ 'undo' ] },
		{ name: 'forms', groups: [ 'forms' ] },
		{ name: 'colors', groups: [ 'colors' ] },
		{ name: 'links', groups: [ 'links' ] },
		{ name: 'clipboard', groups: [ 'clipboard'] },
		{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
		
		
		{ name: 'paragraph', groups: [ 'align', 'list', 'indent', 'blocks', 'bidi', 'paragraph' ] },
		{ name: 'insert', groups: [ 'insert' ] },
		
		{ name: 'tools', groups: [ 'tools' ] },
		{ name: 'styles', groups: [ 'styles' ] },
		
		{ name: 'about', groups: [ 'about' ] },
		{ name: 'document', groups: [ 'document', 'doctools', 'mode' ] },
		{ name: 'basicstyles', groups: [ 'cleanup' ] },
			],
			// Remove the redundant buttons from toolbar groups defined above.
			removeButtons: 'Save,NewPage,Print,Cut,Copy,Paste,PasteText,PasteFromWord,SelectAll,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,Flash,PageBreak,About,SelectAll,Language'
			
		} );
	</script> 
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
    // alert(rcategory_id);
		var strURL="fetch-category.php?rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id=<?=$category_id?>";
			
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
	function getsubcategory(rcategory_id, category_id) {		
     //alert(rcategory_id);
		var strURL="fetch-subcategory.php?rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id=<?=$subcategory_id?>";
			
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('Subcategory_ID').innerHTML=req.responseText;		
						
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
