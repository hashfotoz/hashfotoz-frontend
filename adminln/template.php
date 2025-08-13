<?
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');
date_default_timezone_set("Asia/Kolkata");

//include 'mysql-connect.php';
include 'global-functions.php';
include '../includes/dbstring.php';

?>
<!DOCTYPE HTML >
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
</head>
<body>
<table width="100%"  border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td width="6%">&nbsp;</td>
    <td width="88%" align="center" valign="top"><table width="100%" align="center" border="0" cellpadding="0" cellspacing="0" class="table_layout">
        <tr>
          <td align="center" valign="top"><table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
              <tr >
                <td width="37%" align="center" height="70" valign="middle" class="admin_heading"><img src="<?php echo $site_image;?>" alt="<?php echo $site_name;?> Logo" title="<?php echo $site_name;?> Logo" align="absmiddle" style=" margin:10px;width: 200px;"> <?php echo $site_name;?> -  Admin Panel</td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td align="center" valign="top"><?php include 'menu.php'; ?></td>
        </tr>
        <tr>
          <td height="440" align="center" valign="top"><? main(); ?></td>
        </tr>
      </table></td>
    <td width="6%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td height="30" align="center" class="copyright">Copyright &copy;  <?php echo $site_name;?> All Rights Reserved.</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
