<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
require_once ('../../BL/UserManager.php');
$objUserManager = new UserManager();
$paramArray = GetQueryStringParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
isset($paramArray["msg"]) ? $msg=$paramArray["msg"] : $msg="";
switch($action)
{
	case "changePassword":
	
		$current_password=$_POST['current_password'];
		$newPassword=$_POST['newPassword'];
		$confirm_password=$_POST['confirm_password'];
	
		$user_id='';
		$email_id=$_SESSION['USER_EMAIL_ID'];

		if($_SESSION['LOGIN_TYPE']=='MASTER')
		{
			$user_id=$_SESSION['MASTER_USER_ID'];
		}
		elseif($_SESSION['LOGIN_TYPE']=='PROJECT')
		{
			$user_id=$_SESSION['PROJECT_USER_ID'];
		}
		elseif($_SESSION['LOGIN_TYPE']=='INSTITUTE')
		{
			$user_id=$_SESSION['PROJECT_INSTITUTE_USER_ID'];
		}
		elseif($_SESSION['LOGIN_TYPE']=='SERVICE_PROVIDER')
		{
			$user_id=$_SESSION['SERVICE_VENDOR_ID'];
			
		}

		$arrChangePass=array(
		'current_password'=>$current_password,
		'newPassword'=>$newPassword,
		'confirm_password'=>$confirm_password,
		'user_id'=>$user_id,
		'loginType'=>$_SESSION['LOGIN_TYPE'],
		'email_id'=>$email_id
		);
		
		
		if($user_id>0 && $email_id!='' && ($_POST['current_password']!='' && $_POST['newPassword']!='' && $_POST['confirm_password']!='')  && ($_POST['current_password']!=$_POST['newPassword']) && ($_POST['newPassword']==$_POST['confirm_password'])  )
		{
			$result= $objUserManager->changePassword($arrChangePass);
			//echo '<pre>dsvsddsv'; print_r($result); die;
			if($result!='')
			{
			   header("location:ChangePassword.php?urlstring=".EncryptURL("msg=".$result));
			}
			else
			{
			   header("location:ChangePassword.php?urlstring=".EncryptURL("msg=errorUpdate"));
			}   
		}
		else
		{
			   header("location:ChangePassword.php?urlstring=".EncryptURL("msg=errorUpdate"));
		}
		$action='';
	break;
		
}
?>
<div class="content-wrapper">
<!-- Content Header (Page header) -->

<section class="content">
<?php
if($msg!="")
{
	if($msg=='Success')
	{
	?>
			<div class="alert alert-success">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
			  <strong>Password updated successfully</strong>.
			</div>
	<?php
	}
	elseif($msg=='errorUpdate')
	{?>
			<div class="alert alert-danger ">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong>Failed to update password</strong>.
		
			</div>
	<?php
	}
	elseif($msg=='OldPassNotMatch')
	{?>
			<div class="alert alert-danger ">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong>Current password not match</strong>.
		
			</div>
	<?php
	}
	else
	{?>
			<div class="alert alert-danger ">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong>Error Occured</strong>.
		
			</div>
	<?php
	}
}
?>
 <div class="login-box-body">
<form action="ChangePassword?urlstring=<?php echo EncryptURL("action=changePassword"); ?>" method="post" class="form-element">
      <div class="form-group has-feedback">
	  <label>Current Password</label>
        <input type="password" class="form-control" placeholder="Current Password" name="current_password" id="current_password">
        <span id="current_msg"  style="color:red;text-align:left"></span>
      </div>
      <div class="form-group has-feedback">
	  <label>New Password</label>
        <input type="password" class="form-control" onKeyUp="CheckPassword()" placeholder="New Password" name="newPassword" id="newPassword">
        <span id="new_pass_msg"  style="color:red;text-align:left"></span>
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
      <div class="form-group has-feedback">
	  <label>Confirm Password</label>
        <input type="password" class="form-control" onKeyUp="CheckPassword()" placeholder="Confirm Password" name="confirm_password" id="confirm_password">
        <span id="confirm_password_msg"  style="color:red;text-align:left"></span>
        <div class="row" style="padding-top:10px">
            <div class="col-sm-12" style="line-height:30px">
                <span id="pwmatch" class="glyphicon glyphicon-remove" style="color:#FF0004;"></span> Password Should Exactly Match
            </div>
        </div>
      </div>
      <div class="row">
        <div id="sbmtBtn" class="col-12 text-center" style="display:none">
        <span id="msg"  style="color:red;text-align:left"></span>
          <button type="submit" id="submit" disabled class="btn btn-warning pull-right" onClick="return validateResetPassword();">Change</button>
        </div>
      </div>
    </form>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script>
    function validateResetPassword()
    {
     var CurrentPass= document.getElementById("current_password").value;
     var newPassword= document.getElementById("newPassword").value;
     var ConfirmPass= document.getElementById("confirm_password").value;
     if(CurrentPass=="" || CurrentPass.trim()=="")
     {
       document.getElementById("current_msg").innerHTML="Current Password Can't Be Blank !!!";
       document.getElementById("current_password").focus();
       return false;
     }
     else
     {
       document.getElementById("current_msg").innerHTML="";
     }
     if(CurrentPass==newPassword)
     {
       document.getElementById("current_msg").innerHTML="Current Password & New Password Can't Be Same !!!";
       document.getElementById("current_password").focus();
       return false;
     }
     else
     {
       document.getElementById("current_msg").innerHTML="";
     }
     if(newPassword=="" || newPassword.trim()=="")
     {
       document.getElementById("new_pass_msg").innerHTML="New password Can't Be Blank !!!";
       document.getElementById("newPassword").focus();
       return false;
     }
     else
     {
       document.getElementById("new_pass_msg").innerHTML="";
     }
     if(ConfirmPass=="" || ConfirmPass.trim()=="")
     {
       document.getElementById("confirm_password_msg").innerHTML="Confirm Password Can't Be Blank !!!";
       document.getElementById("confirm_password").focus();
       return false;
     }
     else
     {
       document.getElementById("confirm_password_msg").innerHTML="";
     }
     if(newPassword!=ConfirmPass )
     {
       document.getElementById("msg").innerHTML="New Pasword & Confirm Password Does Not Match !!!";
       return false;
     }
     else
     {
       document.getElementById("msg").innerHTML="";
     }
     
    }
    </script>
    <script type="text/javascript">
    function CheckPassword(){
    var ucase = new RegExp("[A-Z]+");
    var lcase = new RegExp("[a-z]+");
    var num = new RegExp("[0-9]+");
    var special = new RegExp("[!@#$%\^&*)(+=._-]+");
    
    
    if($("#newPassword").val().length >= 8){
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
    
    if(special.test($("#newPassword").val())){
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
    
    if(ucase.test($("#newPassword").val())){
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
    
    if(lcase.test($("#newPassword").val())){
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
    
    if(num.test($("#newPassword").val())){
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
    
    if($("#newPassword").val() == $("#confirm_password").val() && $("#newPassword").val()!=''){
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
        document.getElementById('submit').disabled=false;
        document.getElementById("sbmtBtn").style.display = 'block';
    }
    else
    {
        document.getElementById('submit').disabled=true;
        document.getElementById("sbmtBtn").style.display = 'none';
    }
    };	
    </script>
	</div>
</section>
</div>
<?php
$pagetitle = $title." : Change  Password ";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>