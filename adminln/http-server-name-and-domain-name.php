<?
if($_SERVER['SERVER_NAME'] == 'localhost')
{
	$_SESSION['ckeditor_user_filepath'] = dirname(dirname($_SERVER['PHP_SELF']));
}
else
{
function siteURL() {
  $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || 
    $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
  $domainName = $_SERVER['HTTP_HOST'];
  return $protocol.$domainName;
}
$_SESSION['ckeditor_user_filepath'] = siteURL();
}
echo $_SESSION['ckeditor_user_filepath'];
echo siteURL();
echo '<br>';
echo $scheme = $_SERVER['REQUEST_SCHEME'] . '://';
echo '<br>';
echo $_SESSION['ckeditor_user_filepath'] = $_SERVER['SERVER_NAME'];
$_SESSION['ckeditor_user_filepath'] = dirname(dirname($_SERVER['PHP_SELF']));

?>
