<?
function main() {
extract($_REQUEST);
$ID=$_GET['id'];

$sel_plantrip = mysqli_query($conn,"select * from registration where id = '$ID'");
if(mysqli_num_rows($sel_plantrip) > 0)
{
	$rows_R = mysqli_fetch_object($sel_plantrip);
	foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
  <tr>
    <td height="30" class="backlink_text"><a href="home.php" title="Home" target="_parent" class="back_link">Home</a>&nbsp;&raquo;&nbsp;View Registered User</td>
  </tr>
  <tr>
    <td height="30" align="center" ><table width="100%" cellspacing="0" cellpadding="0" class="table_border">
        <tr>
          <td colspan="3" height="20" align="right"><input type="button" value="Back" onclick="location.href='list-users.php'" /></td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="25%" class="field">Name</td>
          <td width="70%" ><?=$name?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Gender</td>
          <td><? if($gender =='M') { echo 'Male'; } elseif($gender =='F') { echo 'Female'; } ?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Date of Birth </td>
          <td><? if($dob!='0000-00-00') { echo date('d/m/Y',strtotime($dob)); }?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Email Id</td>
          <td><?=$email?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Mobile No</td>
          <td><?=$mobile?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Door no & Street</td>
          <td><?=stripslashes($street)?></td>
        </tr>
          <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Area / Locality</td>
          <td><?=stripslashes($area)?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Landmark</td>
          <td><?=stripslashes($landmark)?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">City</td>
          <td><?=stripslashes($city)?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Pincode</td>
          <td><?=$zipcode?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">State</td>
          <td><?=$state?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Country</td>
          <td><?=$country?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Status</td>
          <td><? if($is_active =='1') { echo 'Active'; } else { echo 'Inactive'; } ?></td>
        </tr>
        <?php /*?><tr>
          <td height="40">&nbsp;</td>
          <td class="field">Is Admin Verified?</td>
          <td><? if($is_verified =='1') { echo 'Yes'; } else { echo 'No'; } ?></td>
        </tr><?php */?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Date Activated</td>
          <td><? if($date_activated!='0000-00-00 00:00:00') { echo date('d-m-Y h:i:s A',strtotime($date_activated)); } ?></td>
        </tr>
         <?php /*?><tr>
          <td height="40">&nbsp;</td>
          <td class="field">Date Verified</td>
          <td><? if($date_verified!='0000-00-00 00:00:00') { echo date('d-m-Y h:i:s A',strtotime($date_verified)); } ?></td>
        </tr><?php */?>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Created Date</td>
          <td ><? if($created_datetime!='0000-00-00 00:00:00') { echo date('d-m-Y h:i:s A',strtotime($created_datetime)); }?></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td class="field">Modified Date</td>
          <td ><? if($modified_datetime!='0000-00-00 00:00:00') { echo date('d-m-Y h:i:s A',strtotime($modified_datetime)); }?></td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td height="30">&nbsp;</td>
  </tr>
</table>
<?
}
include 'template.php';

?>
