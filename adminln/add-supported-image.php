<?
function main() {
include '../includes/dbstring.php';
extract($_REQUEST);
$ID=$_GET['id'];
$album_id=$_GET['album_id'];

$category_name = addslashes(clean($category_name));
$description = addslashes($description);
$size_chart = addslashes($size_chart);
$meta_title = addslashes($meta_title);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);

//image upload starts
$filename1 = $_FILES['image']['name'];
	$filesize1 = $_FILES['image']['size'];
	$ext1 = strtolower(substr(strrchr($filename1, "."), 1));
	$image_size1 = ($filesize1 / 1024);
	if($filename1 != '')
	{
		if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'gif' or $ext1 == 'png')
		{
			$path1 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename1);
			$image_path1 = "../uploads/category-images/".$path1;
			copy($_FILES['image']['tmp_name'],$image_path1);
			chmod($image_path1,0777);
		    $subQry .= ", image_upath = '".$path1."'";
			
			//create thumbnail image
			$max_width = '600';
			$max_height = '200';
			
			if($ext1=='jpg') $ext1 = 'jpeg';
			$t = 'imagecreatefrom'.$ext1;
			$t = str_replace('.','',$t);
			$img = $t($image_path1);
			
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
			
			$image_p = imagecreatetruecolor($width, $height);
			if($ext1 == "png")
			{
				imagealphablending($image_p, false);
            	$colorTransparent = imagecolorallocatealpha($image_p, 0, 0, 0, 127);
            	imagefill($image_p, 0, 0, $colorTransparent);
            	imagesavealpha($image_p, true);
			}
			if($ext1 == "gif")
			{
				$trnprt_indx = imagecolortransparent($img);
				if ($trnprt_indx >= 0)
				{
					//its transparent
                	$trnprt_color = imagecolorsforindex($img, $trnprt_indx);
                	$trnprt_indx = imagecolorallocate($image_p, $trnprt_color['red'], $trnprt_color['green'], $trnprt_color['blue']);
                	imagefill($image_p, 0, 0, $trnprt_indx);
                	imagecolortransparent($image_p, $trnprt_indx);
            	}
			}
			imagecopyresampled($image_p, $img, 0, 0, 0, 0, $width, $height, $orig_width, $orig_height);
			$pathToImages = '../uploads/category-images/';
			$fname = $max_width.'-'.$path1;
			if($ext1=="jpeg" || $ext1=="jpg")
			{
				imagejpeg( $image_p, "{$pathToImages}{$fname}" );
			}
			elseif($ext1=="png")
			{
				imagepng( $image_p, "{$pathToImages}{$fname}" );
			}
			elseif($ext1=="gif")
			{
				imagegif( $image_p, "{$pathToImages}{$fname}" );
			}
			
		}
	}
//image upload ends

//if add starts
if($Submit=='Add')
{
	$seo_title = 	strtolower($category_name);				 
	$slug_url  =  	str_replace(' ', '-', $seo_title);
	

	$rs_InsValues =mysqli_query($conn,"insert into support_image set album_id='$album_id', category_name='$category_name', is_featured = '$is_featured', status = '$status', description = '$description', size_chart='$size_chart', slug_url='$slug_url', meta_title = '$meta_title', meta_keywords = '$meta_keywords',  meta_description = '$meta_description', canonical_url ='$canonical_url', created_datetime = NOW() $subQry ");
	if($rs_InsValues)
	{
		$msg ='Image Added Successfully';
		header('Location:list-supported-image.php?album_id='.$album_id.' && msg='.$msg);
	}
	else
	{
		$msg = 'Could not able to add try once again!!!';
	}
}
//if add ends

//if update starts
if($Submit=='Update')
{
	$sel_rows=mysqli_query($conn,"select * from support_image where id='$ID' ");
    $img_rows=mysqli_fetch_object($sel_rows);
	if($path1 !='')
	{
		if($img_rows->image_upath !='')
		{
			unlink('../uploads/category-images/'.$img_rows->image_upath);
			unlink('../uploads/category-images/600-'.$img_rows->image_upath);
		}
    }
	
	$seo_title = 	strtolower($category_name);				 
$slug_url  =  	str_replace(' ', '-', $seo_title);
	
	$edit_values =mysqli_query($conn,"update support_image set album_id='$album_id', category_name='$category_name', is_featured = '$is_featured', status = '$status', description = '$description', size_chart='$size_chart', slug_url='$slug_url', meta_title = '$meta_title', meta_keywords = '$meta_keywords',  meta_description = '$meta_description', canonical_url ='$canonical_url', modified_datetime=NOW() $subQry where id='$ID'");
	if($edit_values)
	{
		$msg = 'Image Updated Successfully';
		header('Location:list-supported-image.php?album_id='.$album_id.' && msg='.$msg);
	}
	else
	{
		$msg = 'Could not able to update try once again!!!';
	}
}
//if update ends

//fetching data for editing starts
if($ID >0)
{
	$sel_rows=mysqli_query($conn,"select * from support_image where id='$ID' ");
	$rows_R = mysqli_fetch_object($sel_rows);
	foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
//ajax status activation starts

?>

<script src="https://cdn.ckeditor.com/4.7.3/full-all/ckeditor.js"></script>

<body onLoad="getcat_id(<?=$rcategory_id?>)">
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;<a href="#" target="_parent" class="back_link">Manage Sorting Menu & Category</a>&nbsp;&raquo;&nbsp;<a href="#" target="_parent" class="back_link">List Category</a>&nbsp;&raquo;&nbsp;<? if($ID >0) { ?>Edit<? } else { ?>Add<? } ?> Supported Image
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
            <td height="40" class="field">Title</td>
            <td height="40"><input type="text" name="category_name" id="category_name" class="big_textbox" value="<? echo stripslashes($category_name);?>" required></td>
          </tr>
          <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Image</td>
            <td>
              <? if($image_upath !='') { if(file_exists('../uploads/'.$image_upath)) { $thumb_img_src1 = '../uploads/'.$image_upath; } else { $thumb_img_src1 = '../uploads/category-images/'.$image_upath; } ?>
                    <img src="<?=$thumb_img_src1?>" style=" max-height:100px;margin-bottom: 10px;"><br>
                    <? } ?>
                  <input type="file" name="image" id="image" <? if($thumb_img_src1=='') { ?>required<? } ?>  ><span style="font-size:11px; color:#FF0000">Image dimension should be 100px * 90px (Width*Height)</span>
            </td>
          </tr>
          
          <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Status</td>
            <td ><input type="radio" name="status" id="status" value="1" <? if($status =='' || $status =='1' ) { echo 'checked'; } ?> required/>
              Active
              <input type="radio" name="status" id="status" value="0"  <? if($status =='0' ) { echo 'checked'; } ?>/>
              Inactive </td>
          </tr>

          <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Meta Title</td>
            <td height="40"><textarea  name="meta_title" id="meta_title"  class="textbox_fullwidth" maxlength="70" onkeyup ="checkLength(this)"><? echo stripslashes($meta_title);?></textarea></td>
          </tr>
          <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Meta description</td>
            <td height="40"><textarea  name="meta_description" id="meta_description"  class="textbox_fullwidth" maxlength="200"><? echo stripslashes($meta_description);?></textarea></td>
          </tr>
          <tr>
            <td height="40">&nbsp;</td>
            <td class="field">Meta Keywords</td>
            <td height="40"><textarea  name="meta_keywords" id="meta_keywords"  class="textbox_fullwidth" maxlength="200"><? echo stripslashes($meta_keywords);?></textarea></td>
          </tr>
           
          
          <tr>
            <td height="40">&nbsp;</td>
            <td height="40">&nbsp;</td>
            <td height="40"><input type="submit" name="Submit" class="submitbox" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" onClick="return checkForm(this);"></td>
          </tr>
          <tr>
            <td height="20" class="message">&nbsp;</td>
          </tr>
        </table>
      </form></td>
  </tr>
  <tr>
    <td height="30" valign="middle">&nbsp;</td>
  </tr>
</table>
<script>
	CKEDITOR.plugins.addExternal('texttransform', '<?=dirname($_SERVER['PHP_SELF'])?>/js/ckeditor/plugins/texttransform/', 'plugin.js');
	CKEDITOR.plugins.addExternal('youtube', '<?=dirname($_SERVER['PHP_SELF'])?>/js/ckeditor/plugins/youtube/', 'plugin.js');
		CKEDITOR.replace( 'editor1', {
			//extraPlugins: 'uploadimage,embed,autoembed,youtube,texttransform',
			height: 150,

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
		
		CKEDITOR.replace( 'editor2', {
			//extraPlugins: 'uploadimage,embed,autoembed,youtube,texttransform',
			height: 150,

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
<?
}
include 'template.php';

?>
