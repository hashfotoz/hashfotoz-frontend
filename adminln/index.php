<?
ob_start();
ob_clean();
session_start();
include '../includes/dbstring.php';
//include 'mysql-connect.php';
include 'global-functions.php';
extract($_REQUEST);
//echo encrypt_decrypt('encrypt', 'hf@123cbe');
if($Submit=='Login')
{
	$Password_encode = encrypt_decrypt('encrypt', $Password);
	
	//chk for existance
	$rs_SelUser = mysqli_query($conn,"select * from user where UserName = '$UserName' and Password = '$Password_encode'");
	if(mysqli_num_rows($rs_SelUser)>0)
	{
		$rows_SelUser = mysqli_fetch_object($rs_SelUser);
		$_SESSION['USER_ID'] = $rows_SelUser->Id;
		header('Location:home.php');
	}
	else
	{
		$msg = "Incorrect Username or Password";
	}
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title><?php echo $site_name;?> -  Admin Panel</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="<?php echo $site_path;?>images/pick/favicon.png" rel="shortcut icon">
<!--stylesheet for admin style starts -->
<link href="css/admin-style.css" rel="stylesheet" type="text/css">
<!--stylesheet for admin style ends -->
</head>
<body>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="100" align="center" class="admin_heading" valign="bottom"><img src="<?php echo $site_path;?>assets/img/logo/logo.png" alt="<?php echo $site_name;?> Logo" title="<?php echo $site_name;?> Logo" width="200px"></td>
  </tr>
  <tr>
    <td height="50" align="center" class="admin_heading"><?php echo $site_name;?> - Admin Panel</td>
  </tr>
  <tr>
    <td align="center"><form name="form1" method="post" action="">
        <table align="center" width="30%" border="0" cellpadding="0" cellspacing="0" class="login_table_border">
          <tr>
            <td colspan="2" align="center" height="30" class="login_message"><? if($msg!='') { ?>
              <?=$msg;?>
              <? } ?></td>
          </tr>
          <tr>
            <td width="50%" align="left" height="50" class="login_field">User Name</td>
            <td width="50%" align="left"><input type="text" name="UserName" id="UserName" placeholder="Username" value="<?=$UserName?>" class="login_textbox"></td>
          </tr>
          <tr>
            <td height="50" align="left" class="login_field">Password</td>
            <td align="left"><input type="password" name="Password" id="Password" placeholder="Password"  maxlength="25" class="login_textbox" ></td>
          </tr>
          <tr>
            <td height="50" align="left">&nbsp;</td>
            <td align="left"><input type="submit" name="Submit"  value="Login" class="submitbox" style="background:#252422  !important;"></td>
          </tr>
        </table>
      </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="copyright" align="center">Copyright &copy; <?php echo $site_name;?>. All Rights Reserved.</td>
  </tr>
</table>
</body>
</html>
