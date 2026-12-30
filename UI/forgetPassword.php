<?php
ob_start();
ini_set('display_errors',0);
//error_reporting(E_ALL);
include ('Includes/Functions.php');
include ('smsFiles/SendDirectEmails.php');
require_once('../BL/InstituteManager.php');
require_once('../BL/UserManager.php');
$objInstituteManager = new InstituteManager();
$objUserManager = new UserManager();
//echo "<pre>";print_r($_POST); die;
//print_r($_SERVER);
function GetQueryStringParameters()
{
	$paramArray = array();
	if(isset($_GET['urlstring']))
	{
		$urlParams = DecryptURL($_GET['urlstring']);
		$params = explode('&', $urlParams);
		$paramArray = array();
		foreach($params as $param)
		{
			list($key, $value) = explode('=',$param);
			$paramArray[$key] = $value;
		}
	}

	return $paramArray;
}
$paramArray = GetQueryStringParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
(isset($paramArray['msg']))? $msg=$paramArray['msg'] : $msg="";
(isset($paramArray['flag']))? $flag=$paramArray['flag'] : $flag="";

if($flag=="")
{
	echo "Opps !! Something went wrong. Please go back and try again."; die;
}
//echo "<pre>";print_r($flag);
switch($action)
{
	case 'SendOTP':
	if($_POST['ReverifyCaptcha']==$_POST['cpatchaTextBox'])
	{
		if(isset($_POST['strUserName']))
		{
			$otp=random_strings(6);
			$userName=$_POST['strUserName'];
			$arrSearch=array("flag"=>$flag,"otp"=>$otp,"userName"=>$userName);
			$arrUserData=$objUserManager->CheckUserForForgetPassword($arrSearch);
			//echo "<pre>";print_r($arrUserData); die;
			if(ApexCount($arrUserData)>0)
			{
				if($arrUserData[0]->USER_STATUS=='Active')
				{
					$subject='OTP To Reset Password';
					$message='<body style="background-color: #f4f4f5;">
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
					<td colspan="2" style="padding-top: 72px; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #000000; font-size: 48px; font-smoothing: always; font-style: normal; font-weight: 600; letter-spacing: -2.6px; line-height: 52px; mso-line-height-rule: exactly; text-decoration: none;">Reset your password</td>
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
					You`re receiving this e-mail because you requested a password reset for your account.
					</td>
					</tr>
					<tr>
					<td style="padding-top: 24px; -ms-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #9095a2; font-size: 16px; font-smoothing: always; font-style: normal; font-weight: 400; letter-spacing: -0.18px; line-height: 24px; mso-line-height-rule: exactly; text-decoration: none; vertical-align: top; width: 100%;">
					Please Use This OTP to Reset Your Password.
					</td>
					</tr>
					<tr>
					<td> <span style="margin-top: 36px; -ms-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: 100%; color: #ffffff; font-size: 25px; font-smoothing: always; font-style: normal; font-weight: 600; letter-spacing: 0.7px; line-height: 48px; mso-line-height-rule: exactly; text-decoration: none; vertical-align: top; width: 220px; background-color: #00cc99; border-radius: 28px; display: block; text-align: center;">'.$otp.'</span>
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
					$successMsg='Send';
					$sendEmailArray[] = array('EMAILID'=>$userName,'EMAILSUBJECT'=>$subject,'MESSAGE'=>$message,'successMsg'=>$successMsg);
				
					$sendEmail=sendDirectEmail($sendEmailArray);
					//echo "<pre>";print_r($sendEmail);die;
					header("location:forgetPassword.php?urlstring=".EncryptURL("action=VerifyOTP&email=".$userName."&&flag=".$flag));
				}
				else
				{
					echo "<script>alert('Account is in-active. Kindly contact admin.')</script>";
				}
			}
			else
			{
				header("location:forgetPassword.php?urlstring=".EncryptURL("action=&msg=User not found with this E-mail. Kindly contact admin.&&flag=".$flag));
			}
		}
		else
		{
			header("location:forgetPassword.php?urlstring=".EncryptURL("action=&msg=Email ID Cannot Be Blank&&flag=".$flag));
		}
	}
	else
	{
		header("location:forgetPassword.php?urlstring=".EncryptURL("action=&msg=Invalid Captcha. Try Again&&flag=".$flag));
	}
	break;
	case 'Verify':
		$strUserName=$_POST['strUserName'];
		$strOTP=$_POST['strOTP'];
		$arrSearch=array("flag"=>$flag,"strUserName"=>$strUserName);
		$arrReturnData=$objUserManager->GetUserOTPDetailsForVerification($arrSearch);
		//echo "<pre>";print_r($arrReturnData); die;
		if($arrReturnData[0]->PASSWORD_CHANGED_OTP==$strOTP)
		{
			header("location:forgetPassword.php?urlstring=".EncryptURL("action=GeneratePassword&email=".$strUserName."&msg=&intUserId=".$arrReturnData[0]->USER_ID."&&flag=".$flag));
		}
		else
		{
			header("location:forgetPassword.php?urlstring=".EncryptURL("action=VerifyOTP&email=".$strUserName."&msg=Invalid OTP Try Again&&flag=".$flag));
		}
	break;
	
	case 'Change':
		$strUserName=$_POST['strUserName'];
		$intUserId=$_POST['intUserId'];
		$password=$_POST['password'];
		$conPassword=$_POST['confirm_password'];
		$arrData=array("flag"=>$flag,"strUserName"=>$strUserName,"intUserId"=>$intUserId,"password"=>$password);
		if($password==$conPassword)
		{
			$arrReturnData=$objUserManager->UpdateUserPasswordFromForgetPassword($arrData);
		}
		//echo "<pre>";print_r($_POST); die;
		if($arrReturnData>0 || $arrReturnData==0)
		{
			header("location:forgetPassword.php?urlstring=".EncryptURL("action=&msg=success&&flag=".$flag));
		}
	break;
}
?>
<link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css' rel='stylesheet'>
<link href='../assets/vendor_components/glyphicons/glyphicon.css' rel='stylesheet'>
<style>
body {
     background-position: center;
     background-color: #eee;
     background-repeat: no-repeat;
     background-size: cover;
     color: #505050;
     font-family: "Rubik", Helvetica, Arial, sans-serif;
     font-size: 14px;
     font-weight: normal;
     line-height: 1.5;
     text-transform: none
 }

 .forgot {
     background-color: #fff;
     padding: 12px;
     border: 1px solid #dfdfdf
 }

 .padding-bottom-3x {
     padding-bottom: 72px !important
 }

 .card-footer {
     background-color: #fff
 }

 .btn {
     font-size: 13px
 }

 .form-control:focus {
     color: #495057;
     background-color: #fff;
     border-color: #76b7e9;
     outline: 0;
     box-shadow: 0 0 0 0px #28a745
 }
 </style>
<!DOCTYPE html>
<head>
    <link rel="icon" href="../images/minilogo.PNG">
    <title>HTS Forget Password</title>
</head>
<body oncontextmenu='return false' class='snippet-body' onLoad="createCaptcha()">
<?php 
if($action=='')
{
	//echo "<pre>";print_r($paramArray); die;
	$msg=$paramArray['msg'];
?>
    <div class="container padding-bottom-3x mb-2 mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="forgot">
                	<?php 
					$loginURL='';
					
					if($flag=="Master")
						$loginURL='loginMaster';
						
					elseif($flag=="ProjectUser")
						$loginURL='loginProject';
						
					elseif($flag=="InstituteUser")
						$loginURL='loginInstitute';
						
					elseif($flag=="ServiceProvider")
						$loginURL='loginServiceProvider';					
					
					if($msg=='success')
					{
					?>
                    <h4 style="text-align:center; color:#FFFFFF;background:#0BAA30">Password Have Been Changed</h4>
                    <h5>Click here to <a href="<?php echo $loginURL; ?>">Login</a></h5>
                    <br>
                    <?php
					}
					else
					{
					?>
                    <h4 style="text-align:center; color:#FFFFFF;background:#FF0206"><?php echo $msg; ?></h4>
                    <br>
                    <?php
					}
					?>
                    <h2>Forgot your password?</h2>
                    <p>Change your password in three easy steps.</p>
                    <ol class="list-unstyled">
                        <li><span class="text-primary text-medium">1. </span>Enter your email address below.</li>
                        <li><span class="text-primary text-medium">2. </span>System will send an OTP to the given Email address.</li>
                        <li><span class="text-primary text-medium">3. </span>Use the OTP to reset your password</li>
                    </ol>
                </div>
                <form class="card mt-4" action="forgetPassword.php?urlstring=<?php echo EncryptURL("action=SendOTP&&flag=".$flag) ?>" method="post" onSubmit="validateCaptcha()" enctype="multipart/form-data"
				name="myForm">
                	<?php 
					if($msg!='success')
					{
					?>
                    <input type="hidden" id="ReverifyCaptcha" name="ReverifyCaptcha" value="">
                    <div class="card-body">
                        <div class="form-group"> 
							<label for="email-for-pass">Enter your Email ID</label> 
                            <input class="form-control" type="email" id="email-for-pass" name="strUserName" required="">
						</div>
                        <div class="form-group"> 
                        	<table width="50%" border="0" cellpadding="0" cellspacing="0">
                            	<tr>
                                	<td width="5%"><div id="captcha" style="text-align:left;"></div></td>
                                	<td valign="middle"><div style="text-align:left;"><i style="font-size: 24px;" title="Reload Captcha" onClick="createCaptcha()" class="fa-solid fa-repeat"></i></div></td>
                                	<td style="padding-left:20px;"><input type="text" required placeholder="Enter Captcha" name="cpatchaTextBox" id="cpatchaTextBox" class="form-control"/></td>
                                </tr>
                            </table>
                        </div>
					</div>	
                    <div class="card-footer"> 
						<button class="btn btn-success" type="submit">Send OTP</button>
					</div>
                    <?php
					}	
					?>
                </form>
            </div>
        </div>
    </div>
    </body>
    <script src="https://kit.fontawesome.com/b2712c704b.js" crossorigin="anonymous"></script>
	<script>
    var code;
    function createCaptcha() {
      //clear the contents of captcha div first 
      document.getElementById('captcha').innerHTML = "";
      var charsArray =
      "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#%";
      var lengthOtp = 6;
      var captcha = [];
      for (var i = 0; i < lengthOtp; i++) {
        //below code will not allow Repetition of Characters
        var index = Math.floor(Math.random() * charsArray.length + 1); //get the next character from the array
        if (captcha.indexOf(charsArray[index]) == -1)
          captcha.push(charsArray[index]);
        else i--;
      }
      
      var canv = document.createElement("canvas");
      canv.id = "captcha";
      canv.width = 120;
      canv.height = 50;
      var ctx = canv.getContext("2d");
      ctx.font = "25px Georgia";
      ctx.strokeText(captcha.join(""), 0, 30);
      //storing captcha so that can validate you can save it somewhere else according to your specific requirements
      code = captcha.join("");
        
      document.getElementById("captcha").appendChild(canv); // adds the canvas to the body element
    }
    
    function validateCaptcha() {
      
      if (document.getElementById("cpatchaTextBox").value == code) {
        document.getElementById("ReverifyCaptcha").value=code;
        return true
      }
      else{
        alert("Invalid Captcha. Try Again");
        createCaptcha();
        document.getElementById("cpatchaTextBox").value='';
        event.preventDefault();
      }
    }
    
    </script>
<?php
}
if($action=='VerifyOTP')
{
	//echo "<pre>";print_r($paramArray); die;
	$msg=$paramArray['msg'];

	?>
    <div class="container padding-bottom-3x mb-2 mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="forgot">
                    <h2>Enter OTP to Reset Password</h2>
					<h5>OTP has been sent, check your registered Email Id.</h5>
                </div>
                <form class="card mt-4" action="forgetPassword.php?urlstring=<?php echo EncryptURL("action=Verify&&flag=".$flag) ?>" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                    <input type="hidden" name="strUserName" id="strUserName" value="<?php echo $paramArray['email']; ?>">
                        <div class="form-group"> <label for="email-for-pass">OTP</label> <input class="form-control" type="text" maxlength="6" id="email-for-pass" name="strOTP" required=""></div>
                    </div>
                    <div class="card-footer"> <button class="btn btn-success" type="submit">Verify</button>
                	<?php
					if($msg!='')
					{
					?>
                    <p style="color:#A60000"><br><?php echo $msg; ?></p>
                    <?php
					}
					?>
                  </div>
                </form>
            </div>
        </div>
    </div>
    </body>
<?php
}
if($action=='GeneratePassword')
{
	//echo "<pre>";print_r($paramArray); die;
	?>
    <div class="container padding-bottom-3x mb-2 mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="forgot">
                    <h2>Enter New Password</h2>
                </div>
                <form class="card mt-4" action="forgetPassword.php?urlstring=<?php echo EncryptURL("action=Change&&flag=".$flag) ?>" method="post" enctype="multipart/form-data"
				name="myForm">
                    <div class="card-body">
                    <input type="hidden" name="strUserName" id="strUserName" value="<?php echo $paramArray['email']; ?>">
                    <input type="hidden" name="intUserId" id="intUserId" value="<?php echo $paramArray['intUserId']; ?>">
                        <div class="form-group"><label for="email-for-pass">New Password</label> <input class="form-control" onKeyUp="CheckPassword()" type="password" id="password" name="password" required>
                        <div class="row" style="padding-top:10px">
                            <div class="col-sm-6" style="line-height:30px">
                                <span id="8char" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> At Least 8 Characters<br>
                                <span id="ucase" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> At Least 1 Uppercase Character
                            </div>
                            <div class="col-sm-6" style="line-height:30px">
                                <span id="lcase" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> At Least 1 Lowercase Character<br>
                                <span id="num" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> At Least 1 Number Character
                            </div>
                            <div class="col-sm-6" style="line-height:30px">
                                <span id="special" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> At Least 1 Special Character<br>
                            </div>
                        </div>
                        </div>
                        <div class="form-group"> <label for="email-for-pass">Confirm Password</label> <input class="form-control" onKeyUp="CheckPassword()" type="password" id="confirm_password" name="confirm_password" required>
                        <div class="row" style="padding-top:10px">
                            <div class="col-sm-12" style="line-height:30px">
                                <span id="pwmatch" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> Password Should Exactly Match
                            </div>
                        </div>
                        </div>
                    </div>
					
                    <div class="card-footer" id="sbmtBtn" style="display:none"> <button disabled class="btn btn-success" disabled id="submit_button" type="submit">Change</button>
<!--                    <p>Invalid OTP</p>
-->                    </div>
                </form>
            </div>
        </div>
    </div>
<script src="../js/jquery.min.js"></script>
<script type="text/javascript">
	function CheckPassword()
	{
		var ucase = new RegExp("[A-Z]+");
		var lcase = new RegExp("[a-z]+");
		var num = new RegExp("[0-9]+");
		var special = new RegExp("[!@#$%\^&*)(+=._-]+");
		
		
		if($("#password").val().length >= 8){
			$("#8char").removeClass("glyphicon-remove");
			$("#8char").addClass("glyphicon-ok");
			$("#8char").css("color","#00A41E");
			var isMaxChar='true';
		}else{
			$("#8char").removeClass("glyphicon-ok");
			$("#8char").addClass("glyphicon-remove");
			$("#8char").css("color","#FF0004");
			var isMaxChar='false';
		}
		
		if(special.test($("#password").val())){
			$("#special").removeClass("glyphicon-remove");
			$("#special").addClass("glyphicon-ok");
			$("#special").css("color","#00A41E");
			var isSpecialChar='true';
		}else{
			$("#special").removeClass("glyphicon-ok");
			$("#special").addClass("glyphicon-remove");
			$("#special").css("color","#FF0004");
			var isSpecialChar='false';
		}
		
		if(ucase.test($("#password").val())){
			$("#ucase").removeClass("glyphicon-remove");
			$("#ucase").addClass("glyphicon-ok");
			$("#ucase").css("color","#00A41E");
			var isUpperCase='true';
		}else{
			$("#ucase").removeClass("glyphicon-ok");
			$("#ucase").addClass("glyphicon-remove");
			$("#ucase").css("color","#FF0004");
			var isUpperCase='false';
		}
		
		if(lcase.test($("#password").val())){
			$("#lcase").removeClass("glyphicon-remove");
			$("#lcase").addClass("glyphicon-ok");
			$("#lcase").css("color","#00A41E");
			var isLowerCase='true';
		}else{
			$("#lcase").removeClass("glyphicon-ok");
			$("#lcase").addClass("glyphicon-remove");
			$("#lcase").css("color","#FF0004");
			var isLowerCase='false';
		}
		
		if(num.test($("#password").val())){
			$("#num").removeClass("glyphicon-remove");
			$("#num").addClass("glyphicon-ok");
			$("#num").css("color","#00A41E");
			var isNumber='true';
		}else{
			$("#num").removeClass("glyphicon-ok");
			$("#num").addClass("glyphicon-remove");
			$("#num").css("color","#FF0004");
			var isNumber='false';
		}
		
		if($("#password").val() == $("#confirm_password").val() && $("#password").val()!=''){
			$("#pwmatch").removeClass("glyphicon-remove");
			$("#pwmatch").addClass("glyphicon-ok");
			$("#pwmatch").css("color","#00A41E");
			var isConfirm='true';
		}else{
			$("#pwmatch").removeClass("glyphicon-ok");
			$("#pwmatch").addClass("glyphicon-remove");
			$("#pwmatch").css("color","#FF0004");
			var isConfirm='false';
		}
		if(isMaxChar=='true' && isSpecialChar=='true' && isUpperCase=='true' && isLowerCase=='true' && isNumber=='true' && isConfirm=='true')
		{
			document.getElementById('submit_button').disabled=false;
			document.getElementById("sbmtBtn").style.display = 'block';
		}
		else
		{
			document.getElementById('submit_button').disabled=true;
			document.getElementById("sbmtBtn").style.display = 'none';
		}
	};	
</script>
<?php
}
?>
 </body>