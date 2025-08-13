<?
function main() {
$UID=$_SESSION['USER_ID'];
if(isset($_POST['Submit']))
{
function encryptIt( $q )
{
	$cryptKey  = 'AllisWEll-123CBE';
	$qEncoded      = base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $q, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
	return( $qEncoded );
}
function decryptIt( $q )
{
    $cryptKey  = 'AllisWEll-123CBE';
    $qDecoded      = rtrim( mcrypt_decrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), base64_decode( $q ), MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ), "\0");
    return( $qDecoded );
}
$oldpwd=$_POST['Password'];
$password=$_POST['password'];
$password2=$_POST['password2'];
$Password_encode = encryptIt( $oldpwd );
//echo $Password_encode1 = decryptIt( $oldpwd );
$status = "OK";
$msg=""; 
if($oldpwd !='')
{

$Password_decode = encryptIt( $password );

$password=mysqli_real_escape_string($password); 
$sel_userpwd=mysqli_query($conn,"select * from user where Password='$Password_encode' and Id='$UID'");
if(mysqli_num_rows($sel_userpwd)>0)
{
	if ( strlen($password) < 6 or strlen($password) > 20 )
{
$msg=$msg."Password must be more than 6 char legth and maximum 20 char length<BR>";
$status= "NOTOK";
} 

if ( $password <> $password2 )
{
$msg=$msg."Both passwords are not matching<BR>";
$status= "NOTOK";
} 

if($status<>"OK")
{
echo "<font face='Verdana' size='2' style='color:#003300;'><b>$msg</b></font>";
}else{ // if all validations are passed.
if(mysqli_query($conn,"update user set Password='$Password_decode', UpdatedDate = NOW() where Id='$UID'"))
{
echo "<font face='Verdana' size='2' style='color:#003300;'><b>Thanks  Your password changed successfully. Please keep changing your password for better security</b></font>";
}
} 
}
else
{
$msg=$msg."Enter Valid Password<BR>";
$status= "NOTOK";
if($status<>"OK")
{
echo "<font face='Verdana' size='2' style='color:#003300;'><b>$msg</b></font>";
}
}
}
else
{
$msg=$msg."Please Enter Current Password<BR>";
$status= "NOTOK";
echo "<font face='Verdana' size='2' style='color:#003300;'><b>$msg</b></font>";
}
}
?>
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;Change Password</td>
  </tr>
 
  <tr>
    <td height="30" align="center" ><form name="form1" method="post" action="">
       <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0" class="table_border">
         <tr>
           <td width="5%" height="65">&nbsp;</td>
           <td width="25%" height="65">Current Password </td>
           <td width="70%" height="65"><input name="Password" type="password" id="Password"></td>
         </tr>
         <tr>
           <td height="65">&nbsp;</td>
           <td height="65">New Password </td>
           <td height="65"><input name="password" type="password" id="password"></td>
         </tr>
         <tr>
           <td height="65">&nbsp;</td>
           <td height="65">Re Type New Password </td>
           <td height="65"><input name="password2" type="password" id="password2"></td>
         </tr>
         <tr>
           <td height="65">&nbsp;</td>
           <td height="65">&nbsp;</td>
           <td height="65"><input type="submit" name="Submit" value="Change Password"></td>
         </tr>
       </table>
     </form></td>
   </tr>
</table>
<?
}
include 'template.php';
?>