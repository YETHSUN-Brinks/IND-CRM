
<?php
ob_start();
ini_set('display_errors',0);
include_once ('../Includes/Functions.php');
include_once('../Common.php');
include_once ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/ProjectManager.php');
include_once ('../smsFiles/SendDirectEmails.php');
$objUserManager = new UserManager();
$objMasterManager = new MasterManager();
$intMasterUserId =  $_SESSION['MASTER_USER_ID'];
$intProjectUserId =  $_SESSION['PROJECT_USER_ID'];
$intProjectInsUserId =  $_SESSION['PROJECT_INSTITUTE_USER_ID'];
$intVenderUserId=$_SESSION['SERVICE_VENDOR_ID'];
$strUserType =  $_SESSION['USER_TYPE'];
$strUserName =  $_SESSION['USER_NAME'];
$strUserEmailId =  $_SESSION['USER_EMAIL_ID'];
$intUserMobileNo =  $_SESSION['USER_MOBILE_NO'];
$strUserStatus =  $_SESSION['USER_STATUS']; 
$isEmailVarified =  $_SESSION['IS_EMAIL_VERIFIED'];  

$paramArray = GetQueryStringParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
(isset($paramArray['msg']))? $msg=$paramArray['msg'] : $msg="";

switch($action)
{
	case 'SendOTP':
		$user_email_id=$_POST['user_email_id'];
		$email_otp=random_strings(6);
		$subject='OTP for Verification';
		$messageEmail='<body style="background-color: #f4f4f5;">
		<table cellpadding="0" cellspacing="0" style="width: 100%; height: 100%; background-color: #f4f4f5; text-align: center;">
		<tbody><tr>
		<td style="text-align: center;">
		<table align="center" cellpadding="0" cellspacing="0" id="body" style="background-color: #fff; width: 100%; max-width: 680px; height: 100%;">
		<tbody><tr>
		<td>
		<table align="center" cellpadding="0" cellspacing="0" class="page-center" style="text-align: left; padding-bottom: 88px; width: 100%; padding-left: 120px; padding-right: 120px;">
		<tbody><tr>
		
		</tr>
		<tr>
		<td colspan="2" style="padding-top: 72px; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #000000; font-size: 48px; font-smoothing: always; font-style: normal; font-weight: 600; letter-spacing: -2.6px; line-height: 52px; mso-line-height-rule: exactly; text-decoration: none;">Verify Email</td>
		</tr>
		<tr>
		<td style="padding-top: 48px; padding-bottom: 48px;">
		<table cellpadding="0" cellspacing="0" style="width: 100%">
		<tbody><tr>
		<td style="width: 100%; height: 1px; max-height: 1px; background-color: #d9dbe0; opacity: 0.81"></td>
		</tr>
		</tbody></table>
		</td>
		</tr>
		<tr>
		<td style="-ms-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #9095a2; font-family: font-size: 16px; font-smoothing: always; font-style: normal; font-weight: 400; letter-spacing: -0.18px; line-height: 24px; mso-line-height-rule: exactly; text-decoration: none; vertical-align: top; width: 100%;">
		You`re receiving this e-mail because you requested to verify your email.
		</td>
		</tr>
		<tr>
		<td style="padding-top: 24px; -ms-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #9095a2; font-size: 16px; font-smoothing: always; font-style: normal; font-weight: 400; letter-spacing: -0.18px; line-height: 24px; mso-line-height-rule: exactly; text-decoration: none; vertical-align: top; width: 100%;">
		Please use this OTP to verify your email ID.
		</td>
		</tr>
		<tr>
		<td> <span style="margin-top: 36px; -ms-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #ffffff; font-size: 25px; font-smoothing: always; font-style: normal; font-weight: 600; letter-spacing: 0.7px; line-height: 48px; mso-line-height-rule: exactly; text-decoration: none; vertical-align: top; width: 220px; background-color: #00cc99; border-radius: 28px; display: block; text-align: center;">'.$email_otp.'</span>
		</td>
		</tr>
		</tbody></table>
		</td>
		</tr>
		</tbody></table>
		</td>
		</tr>
		</tbody></table>
		</body>';
		
		
		$arrSrch=array('user_email_id'=>$user_email_id);
		//echo '<pre>'; print_r($arrSrch);die;
		$arrDuplicateEmailData=$objUserManager->GetDuplicateDataByEmailId($arrSrch);
		//echo '<pre>'; print_r($arrDuplicateEmailData);die;
		if(ApexCount($arrDuplicateEmailData)==0)
		{
			if($_POST['btnSubmit']=='verify')
			{
			
				$email_id_verify='Not-Verified';
				if($_POST['emailIdOtp']!='')
					$email_id_verify='Verified';
					
					
				$arrUpdateData=array('user_email_id'=>$user_email_id,'email_id_verify'=>$email_id_verify);
				
				//echo '<pre>'; print_r($arrUpdateData);die;
				
				$intUpdateId=$objUserManager->UpdateEmailIdVerification($arrUpdateData);
				if($intUpdateId>0)
				{
					?>
					<p style="text-align:center;color:green;padding-top:200px;">Email ID verification has been done successfully. Kindly login again <a href="https://mafatlaltrack.com/Website/loginPage.html">Click Here </a> </p>
					<?php
					die;
				}
				
	
			}
			else
			{
				$successMsg='Send';
				$sendEmailArray[] = array('EMAILID'=>$user_email_id,'EMAILSUBJECT'=>$subject,'MESSAGE'=>$messageEmail,'successMsg'=>$successMsg);
				if($isEmailVarified!='Verified' )
				{
					$sendEmail=sendDirectEmail($sendEmailArray);
				}	
			}
		}
		
	break;
}

$arrSrchData=array('intUserId'=>$intUserId);
//$arrUserData=$objUserManager->GetUserDataForVerification($arrSrchData);
//echo '<pre>'; print_r($arrUserData);die;
/*if($arrUserData[0]->EMAIL_ID_VERIFY=='Verified' || $intParentInsId=='948'  || $intParentInsId=='878')
{
	header("Location:../Dashboard/UserHome.php");
}*/
$verified="<span  style='color:green;font-weight:800px;'>&#10004;</span>";
$not_verified="<span  style='color:red;font-weight:800px;'>&#10006;</span>";
?>
<!-- Content Wrapper. Contains page content -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../images/favicon.ico">

    <title>Verification</title>

  	<!-- Bootstrap 4.0-->
	<link rel="stylesheet" href="../../assets/vendor_components/bootstrap/dist/css/bootstrap.min.css">

	<!-- Bootstrap 4.0-->
	<link rel="stylesheet" href="../../assets/vendor_components/bootstrap/dist/css/bootstrap-extend.css">

	<!-- Theme style -->
	<link rel="stylesheet" href="../../css/master_style_blue.css">
	<link rel="stylesheet" href="../../css/skins/_all-skins_blue.css">
	<link rel="stylesheet" href="../../css/tinystyle.css" />
	<script type="text/javascript" src="../../js/tinybox.js"></script>
</head>
<body class="hold-transition" style="background: linear-gradient(to bottom, #361763 0%, #7a777d 100%);">
    <div class="login-box" style="width:60%; ">
      <div class="login-box-body" style="height:60%;">
        <form action="EmailMobileVerify.php?urlstring=<?php echo EncryptURL("action=SendOTP"); ?>" method="post" class="form-element" name="myForm" enctype="multipart/form-data" >
			<div class="row">
				<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $headingColour;?>;text-align:center; padding:10px;" >						
					<h5 class="box-title"><font color="#333" >Please verify your Email ID.</font></h5>
				</div>
			</div>	
			<p style="text-align:center">Verfied  <?php echo $verified;?> Not-Verfied  <?php echo $not_verified;?></p>
			<?php
			if(ApexCount($arrDuplicateEmailData)>0)
			{
				//echo '<pre>'; print_r($arrDuplicateEmailData); die;
				?>
				<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
					<tr >
						<td colspan="100%" style="color:red; font-size:12px; white-space:nowrap" >OTP could not be send. <strong style="font-weight:800"><?php echo $user_email_id; ?></strong> already taken by following user.<br/>You try another email ID or request to them change email ID. </td>	
					</tr>
					<tr style="background-color:<?php echo $subHeadingColour;?>;color:#000000">
						<td> Name</td>	
						<td> Mobile Number</td>	
					</tr>	
				<?php
					foreach($arrDuplicateEmailData as $val)
					{
					?>	
					<tr >
						<td> <?php echo $val->USER_NAME;?></td>	
						<td> <?php echo $val->USER_MOBILE_NO;?></td>	
					</tr>											
					<?php
					}
				?>
				</table>
				<?php	
			}
			?>	
			<br/>
			<div class="row">
			
				<div class="col-10">
					<div class="row">
						<div class="colo-md-4 col-sm-4">
							  <div class="form-group has-feedback" >
								<br/>
								<label for="Objective">Name</label>
								<input type="text" name="name" id="name"  value="<?php echo $strUserName; ?>" disabled class="form-control"/>
							</div>
						</div> 
						<div class="colo-md-4 col-sm-4">
							  <div class="form-group has-feedback" >
								<br/>
								<label for="Objective">Mobile Number</label>
								<input type="number" name="mobile" id="mobile"  value="<?php echo ($intUserMobileNo); ?>" disabled class="form-control"/>
							</div>
						</div> 
						<div class="colo-md-4 col-sm-4">
							  <div class="form-group has-feedback" >
								<br/>
								<label for="Objective">Email Id  <?php if($isEmailVarified=='Verified') {echo $verified;}elseif($isEmailVarified=='Not-Verified') {echo $not_verified;} ?></label><span style="color:#FF0000">*</span>
								
								<input type='email' name="user_email_id" id="user_email_id"  value="<?php echo ($strUserEmailId); ?>" class="form-control"
								<?php
								if($action=='SendOTP' && ApexCount($arrDuplicateEmailData)==0 && $_POST['btnSubmit']!='verify')
								{
									echo 'readOnly';
								}
								?>
								
								/>
							</div>
						</div>  
					</div>	
					
					
					<?php
					if($action=='SendOTP' && ApexCount($arrDuplicateEmailData)==0 && $_POST['btnSubmit']!='verify')
					{
						?>
						<p style="color:green; text-align:center;font-size:12px" >OTP has been send .Please check your email Id/ Mobile Number</p>
						<div class="row">
							<input type="hidden" name="ooo" value="<?php echo $email_otp.'e-m'.$mobile_otp; ?>">
							<?php
							if($isEmailVarified!='Verified')
							{
							?>	
							<div class="colo-md-5 col-sm-5">
								  <div class="form-group has-feedback" >
									<input type="text" name="emailIdOtp" id="emailIdOtp"   class="form-control" placeholder="Enter Email ID  OTP" required onBlur="CheckOTP(this.value,'<?php echo $email_otp; ?>','email')"/>
									<p id="email" style="color:#FF0000"></p>
								</div>
							</div> 
							<?php
							}
							?>
							<div class="colo-md-2 col-sm-2">
							
							</div>
						</div>
						<?php
					}
					?>
				</div> 
        	</div>
			
			<div class="row">
				<div class="colo-md-12 col-sm-12">
					<div class="form-group has-feedback" style="float:right">
						<div id='generateOtpDiv'>
								<p class="box-title" ><font color="red" size="">Generate OTP (Email ID should be active.) &nbsp;&nbsp;<button type='submit' class="btn btn-submit btn-xs"   name='btnSubmit' value="generate" onClick="disabledOtpBox()"/> <?php if($action=='SendOTP') {echo 'Regenerate '; } else { echo 'Generate';}?> OTP</button> 
													
								<?php
								if($action=='SendOTP' && ApexCount($arrDuplicateEmailData)==0 && $_POST['btnSubmit']!='verify')
								{
								?>
									<button type='submit' class="btn btn-submit btn-xs"   name='btnSubmit' value="verify"/>Click To Verify OTP</button>
								<?php
			
								}
								?>
								</font></p>
							</div>
						</div>	
					</div>
				</div>
				
			</div>
        </form>

      </div>
      <!-- /.login-box-body -->
      <!-- /.login-logo -->
    </div>
	<script src="../../js/func_ajax.js"></script>	
	<script>
	function disabledOtpBox()
	{
		document.getElementById('emailIdOtp').required=false;
	}
	function CheckOTP(val,otp,type)
	{
		if(type=='email')
		{
			if(val!=otp)
			{	
				//alert('Please enter correct email OTP');
				document.getElementById(type).innerHTML='Please enter correct email OTP';
				document.getElementById('emailIdOtp').value='';
			}
			else
			{
				document.getElementById(type).innerHTML='';
			}
		}
		else if(type=='mobile')
		{
			if(val!=otp)
			{	
			
				document.getElementById(type).innerHTML='Please enter correct moblie number OTP';
				document.getElementById('mobileNoOtp').value='';
			}
			else
			{
				document.getElementById(type).innerHTML='';
			}

		}
	
	}
	
	
	function GenerateOtp()
	{
		var EmailId=document.getElementById('user_email_id').value;
		var  mobileNo=document.getElementById('user_mobile_no').value;
		
		if(mobileNo=='' || EmailId=='')
		{
			alert('Mobile number and Email Id should not be blank');
			document.getElementById('checkOtpButton').value='';
		}
		else
		{
			callAjax("generateOtpDiv", "../Ajax/GenerateOtp.php",  
			{
			params:"mobileNo="+mobileNo+"&EmailId="+EmailId+"&flag=Verify",
			meth:"get",
			async:true,
			startfunc:"s_function('generateOtp')",
			endfunc:"e_function()",
			errorfunc:"ajaxError()" 
			}
			);
			document.getElementById('checkOtpButton').value=1;	
		}
	
	
	}

	

	</script>
</body>
</html>
