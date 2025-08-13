<?
function seo_url($vp_string)

   {

       $vp_string = trim($vp_string);

       $vp_string = html_entity_decode($vp_string);

       $vp_string = strip_tags($vp_string);

       $vp_string = strtolower($vp_string);

       $vp_string = preg_replace('~[^ a-z0-9_.]~', '', $vp_string);

       $vp_string = preg_replace('~ ~', '-', $vp_string);

	   $vp_string = preg_replace('~_~', '-', $vp_string);

       $vp_string = preg_replace('~-+~', '-', $vp_string);

       //$vp_string .= "/";

       return $vp_string;

   }



function UniqueSlugGenerator($table_name, $slug_string, $row_edit_id)
{
	
	$slug_url = seo_url($slug_string); 
	if($row_edit_id >0)
	{
		$check_slug_exist= mysqli_query($conn,"select slug_url from $table_name where slug_url like '$slug_url%' and id!='$row_edit_id' "); 
	}
	else
	{
		$check_slug_exist= mysqli_query($conn,"select slug_url from $table_name where slug_url like '$slug_url%'");
	}
	$total_slugs = mysqli_num_rows($check_slug_exist); 
	if($total_slugs >0) 
	{
		$slug = $slug_url.'-'.(++$total_slugs);
	}
	else
	{
		$slug = $slug_url; 
	}
	$slug = seo_url($slug); 
	$slug = $slug."/"; 
	
	return $slug;
}

//function for pwd encryption & decryption starts
function encrypt_decrypt($action, $string) {
    $output = false;
    $encrypt_method = "AES-256-CBC";
    $secret_key = 'AllisWEll-123CBE';
    $secret_iv = 'AllisWEll-123CBE';
    // hash
    $key = hash('sha256', $secret_key);
    
    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    if ( $action == 'encrypt' ) {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } else if( $action == 'decrypt' ) {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }
    return $output;
}
//function for pwd encryption & decryption ends

//function for removing spaces and special characters starts
function clean($string)
{
	//$string_without_space = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   
	$string_without_special_chars = preg_replace("/[^A-Za-z0-9\-' ]/", '', $string); // Removes special chars.
   
	//$string_as_all_lowercase = strtolower($string_without_special_chars);

	return preg_replace("/[^A-Za-z0-9\-' ]/", '', $string_without_special_chars); // Removes special chars.
}
//function for removing spaces and special characters ends

//function for removing tags and slashes
function remove_slash_other_tags($text) {
	$stripslashes_result=stripslashes($text);
	$final_result=strip_tags($stripslashes_result,"<p><a><i><span><b><strong><li><ul><h1><h2><h3><h4><h5><h6><address><area><blockquote><br><center><button><caption><em><fieldset><figure><font><form><frame><frameset><head><hr><iframe><img><label><link><map><ol><optgroup><option><pre><select><small><source><style><sub><sup><col><textarea><u><video><wbr><canvas><figcaption><audio><track><nav><meta><head><base><script>");
	//$final_result = preg_replace('/<[\/]*div[^>]*>/i', '', $stripslashes_result);
		return( $final_result );
}
//function for removing tags and slashes ends
?>