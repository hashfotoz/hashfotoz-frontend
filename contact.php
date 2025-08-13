<?php 
extract($_REQUEST);
include "includes/dbstring.php";
if(isset($_POST['submit']))
{

  if(empty($_SESSION['letters_code'] ) ||
    strcasecmp($_SESSION['letters_code'], $_POST['letters_code']) != 0)
  {
     $errors = "\n The Captcha Verification does not match!!!";
  }

  if(empty($errors))
  {
    //storing enquiry msg to admin starts
    $ins_enquiry =mysqli_query($conn,"insert into enquiry set name='$name', email='$email', mobile='$mobile',message='$message', adate=NOW()");

    $messages= '<table width="900"  align="left" cellpadding="0" cellspacing="0" style="font-family:Georgia, "Times New Roman", Times, serif; font-size:12px; ">
  <tr>
    <td><table width="900" border="0" align="left" cellpadding="0" cellspacing="0">
        <tr>
          <td align="center" colspan="3"><table align="center" width="100%">
              <tr>
                <td align="left" height="50" style="font-size:22px; font-weight:bold;font-family:Poppins, sans-serif; color:#cb7030;">ArshaVidyalaya</td>
                
              </tr>
            </table></td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" colspan="2" style=" font-size:13px; font-weight:bold;">Enquiry details from '.$name.'</td>
        </tr>
        <tr>
          <td width="5%" height="40">&nbsp;</td>
          <td width="30%" align="left" style=" font-size:12px; font-weight:bold;">Name</td>
          <td width="65%" align="left">'.$name.'</td>
        </tr>
        <tr>
          <td height="40" >&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Email id</td>
          <td align="left">'.$email.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Mobile number</td>
          <td align="left">'.$mobile.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Subject</td>
          <td align="left">'.$subject.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left" style=" font-size:12px; font-weight:bold;">Message</td>
          <td align="left">'.$message.'</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left">Warm Regards, </td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td align="left">ArshaVidyalaya</td>
          <td>&nbsp;</td>
        </tr>
        
      </table></td>
  </tr>
</table>';
// echo $messages;
// exit;

$subject="Enquiry details from ".$name;
$to="arshavidyalaya@gmail.com,racky123cbe@gmail.com";
//$to="neethu@123tws.com";

// Additional headers

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@arshavidyalaya.org>' . "\r\n";
$headers .= 'From: '.$name.' <'.$email.'>' . "\r\n";
$headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";
    
$res1=mail($to , $subject, $messages, $headers, '-fnoreply@arshavidyalaya.org');

  $msg="Your Details Are Mailed Successfully. We Will Contact You As Soon As Possible!!!";
  // echo "<script>window.location='".$site_path."thank/'</script>";
  // exit;

}

}
?>
<?php include"header-link.php";?>
<body>
<?php include"header.php";?>


    <div class="container mt-">
        <div class="row margin-lg-110b margin-lg-100t margin-sm-60b margin-xs-40b">
            <div class="col-sm-12 ">
                <div class="contacts-info-wrap info_with_form over">


                        <div class="container no-padd">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4">
                                    <div class="content-wrap">
                                        <div class="content-item">
                                            <h5 class="title">
                                                Address: </h5>
                                            <div class="address">14 Tottenham Road,
                                                London, England
                                            </div>
                                        </div>
                                        <div class="content-item">
                                            <h5 class="title">
                                                Information: </h5>
                                            <div class="address"><a
                                                    href="#"><span
                                                    class="__cf_email__"
                                                    data-cfemail="99f0f7fff6d9e0f6ecebfdf6f4f8f0f7b7faf6f4"><span class="__cf_email__" data-cfemail="553c3b333a152c3a2027313a38343c3b7b363a38">[email&#160;protected]</span></span></a>
                                                <a href="tel:+6812004509">(+68) 12004509</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-8">
                                    <div class="form btn-style-1 padding-xs-25b">
                                        <div role="form" class="wpcf7" id="wpcf7-f3290-p3444-o1" lang="en" dir="ltr">
                                            <div class="screen-reader-response"></div>
                                            <form method="post" class="wpcf7-form" action="">
                                                <? if($errors!='') { ?>
                                                    
                                                    <div class="alert alert-warning">
                                                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                      <?=$errors?>
                                                    </div>
                                                <? } ?>
                                                <? if($msg!='') { ?>
                                                    <div class="alert alert-success" role="alert">
                                                        <?=$msg?>
                                                    </div>
                                                <? } ?>
                                                <p>
                                                    <span class="wpcf7-form-control-wrap name">
                                                    <input type="text" name="name" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your name" required="" /></span>

                                                    <span class="wpcf7-form-control-wrap email">
                                                        <input type="email" name="email" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Your e-mail"/></span><br/>

                                                        <span class="wpcf7-form-control-wrap email">
                                                        <input type="tel" name="mobile" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-mobile" aria-required="true" aria-invalid="false" placeholder="Your mobile" pattern="^\d{10}$" title="Kindly give proper 10 digit number" required="" /></span><br/>

                                                    <span class="wpcf7-form-control-wrap textarea"><textarea name="message" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your message"></textarea></span><br/>

                                                    <span class="wpcf7-form-control-wrap name">
                                                    <input type="text" name="letters_code" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Enter Captchaa" required="" /></span>

                                                    <span class="wpcf7-form-control-wrap email">
                                                        <label class="field prepend-icon" style="padding-top: 0px">
                                                            <img src="<?php echo $site_path;?>captcha_code_file.php?rand()" id="captchaimg" style="width:170px ;height: 60px; border:1px solid #e3e9f4;padding: 0px 24px; float:left;" class="captcha_img form-control">&nbsp;
                                                            <a href="javascript:refreshCaptcha();" class="ss">
                                                            <i class="fa fa-refresh referesh_icon" style="padding:22px 10px;"></i></a> 
                                                        </label>
                                                    </span><br/>


                                                    <input type="submit" value="Send" class="wpcf7-form-control wpcf7-submit" name="submit" /></p>
                                                <div class="wpcf7-response-output wpcf7-display-none"></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
            </div>
        </div>
    </div>
</div>
<script language='JavaScript' type='text/javascript'>
    function refreshCaptcha()
    {
    var img = document.images['captchaimg'];
    img.src = img.src.substring(0,img.src.lastIndexOf("?"))+"?rand="+Math.random()*1000;
    }
</script>
<?php include"footer.php";?>