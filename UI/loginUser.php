<?php
ob_start();
//ini_set('display_errors',0);
set_time_limit(0);
//session_start();
//session_destroy()
include ('Includes/Functions.php');
register_shutdown_function("shutdownHandler");
require_once ('../BL/UserManager.php');
$objUserManager = new UserManager();
function GetQueryParameters()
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

$paramArray = GetQueryParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
switch($action)
{
	case 'Login':
	
		$arrUserData=array();
		$strEmailId=$_POST['strEmailId'];
		$strPassword=$_POST['strPassword'];
		$arrUserData=array('strEmailId'=>$strEmailId,'strPassword'=>$strPassword);
		
		
		$arrUserData=$objUserManager->LoginUser($arrUserData);
		//echo '<pre>Aki'; print_r($arrUserData);die;
		if(!empty($arrUserData))
		{
			if($arrUserData[0]->USER_ID>0)
			{
				//$_SESSION = array();
				session_start();
				$sessionId = session_id();
				
				//echo '<pre>Aki'; print_r($arrUserData);die;
				$_SESSION['USER_ID']=$arrUserData[0]->USER_ID;
				$_SESSION['USER_TYPE']=$arrUserData[0]->USER_TYPE;
				$_SESSION['USER_NAME']=$arrUserData[0]->USER_NAME;
				$_SESSION['EMAIL']=$arrUserData[0]->EMAIL;
				$_SESSION['MOBILE']=$arrUserData[0]->MOBILE;
				$_SESSION['DESIGNATION_ID']=$arrUserData[0]->DESIGNATION_ID;
				$_SESSION['DEPARTMENT_ID']=$arrUserData[0]->DEPARTMENT_ID;
				$_SESSION['USER_STATUS']=$arrUserData[0]->USER_STATUS;
				$_SESSION['IS_EMAIL_VERIFIED']=$arrUserData[0]->IS_EMAIL_VERIFIED;
				$_SESSION['USER_IMAGE']=$arrUserData[0]->USER_IMAGE;
				$_SESSION['IS_ADMIN']=$arrUserData[0]->IS_ADMIN;
				$_SESSION['IS_ADMIN']=$arrUserData[0]->IS_ADMIN;
				$_SESSION['ZONE']=$arrUserData[0]->ZONE;
				$_SESSION['DEFAULT_DASH']=$arrUserData['DEFAULT_DASH'];
				$_SESSION['AD_MSG']=$arrUserData['strResMsg'];
				$_SESSION['AD_STATUS']=$arrUserData['strResStatus'];
				
				
				
				$insertArray = array('USER_ID'=>$arrUserData[0]->USER_ID, 'USER_EMAIL_ID'=>$arrUserData[0]->EMAIL,'LOGIN_TYPE'=>$arrUserData[0]->USER_TYPE, 'ACCESS_TIME'=>date('Y-m-d h:i:s'),'SESSION_ID'=>$sessionId);
		//echo '<pre>'; print_r($_SESSION);
				//echo '<pre>'; print_r($insertArray);die;
				//$result1= $objUserManager->InsertAccessTrackLog($insertArray);
				
				
				if($arrUserData[0]->IS_EMAIL_VERIFIED=='Not-Verified')
				{
					//header('Location:Dashboard/EmailMobileVerify.php');die;
				}
				
				//echo '<pre>'; print_r($result1);die;
				header('Location:Dashboard/UserHome.php');
				
				
			}
			else
			{
				echo "<script>alert('".$arrUserData."');</script>";
			}
		}
		else
		{
			echo "<script>alert('Your account is In-Active OR you have entered incorrect ID or Password');</script>";
		}
		break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="description" content="">
    <meta name="author" content="">
   <link rel="icon" href="../images/favicon.ico">

    <title>Brinks</title>

  	<!-- Bootstrap 4.0-->
	<link rel="stylesheet" href="../assets/vendor_components/bootstrap/dist/css/bootstrap.min.css">

	<!-- Bootstrap 4.0-->
	<link rel="stylesheet" href="../assets/vendor_components/bootstrap/dist/css/bootstrap-extend.css">

	<!-- Theme style -->
	<link rel="stylesheet" href="../css/master_style_blue.css">
	<link rel="styslesheet" href="../css/skins/_all-skins_blue.css">
	<link rel="stylesheet" href="../css/tinystyle.css" />
	<script type="text/javascript" src="../js/tinybox.js"></script>
	<style>
	
	@import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');
	
	* {
		box-sizing: border-box;
	}
	
	body {
		background: #f6f5f7;
		display: flex;
		justify-content: center;
		align-items: center;
		flex-direction: column;
		font-family: 'Montserrat', sans-serif;
		height: 100vh;
		margin: -20px 0 50px;
	}
	
	h1 {
		font-weight: bold;
		margin: 0;
	}
	
	h2 {
		text-align: center;
	}
	
	p {
		font-size: 14px;
		font-weight: 100;
		line-height: 20px;
		letter-spacing: 0.5px;
		margin: 20px 0 30px;
	}
	
	span {
		font-size: 12px;
	}
	
	a {
		color: #333;
		font-size: 14px;
		text-decoration: none;
		margin: 15px 0;
	}
	
	button {
		border-radius: 20px;
		border: 1px solid #00539b;
		background-color: #00539b;
		color: #FFFFFF;
		font-size: 12px;
		font-weight: bold;
		padding: 12px 45px;
		letter-spacing: 1px;
		text-transform: uppercase;
		transition: transform 80ms ease-in;
	}
	
	button:active {
		transform: scale(0.95);
	}
	
	button:focus {
		outline: none;
	}
	
	button.ghost {
		background-color: transparent;
		border-color: #FFFFFF;
	}
	
	form {
		background-color: #FFFFFF;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-direction: column;
		padding: 0 50px;
		height: 100%;
		text-align: center;
	}
	
	input {
		background-color: #eee;
		border: none;
		padding: 12px 15px;
		margin: 8px 0;
		width: 100%;
		
	}
	
	.container {
		background-color: #fff;
		border-radius: 10px;
		box-shadow: 0 14px 28px rgba(0,0,0,0.25), 
				0 10px 10px rgba(0,0,0,0.22);
		position: relative;
		overflow: hidden;
		width: 768px;
		max-width: 100%;
		min-height: 500px;
	}
	
	.form-container {
		position: absolute;
		top: 0;
		height: 100%;
		transition: all 0.6s ease-in-out;
	}
	
	.sign-in-container {
		left: 0;
		width: 50%;
		z-index: 2;
	}
	
	.container.right-panel-active .sign-in-container {
		transform: translateX(100%);
	}
	
	.sign-up-container {
		left: 0;
		width: 50%;
		opacity: 0;
		z-index: 1;
	}
	
	.container.right-panel-active .sign-up-container {
		transform: translateX(100%);
		opacity: 1;
		z-index: 5;
		animation: show 0.6s;
	}
	
	@keyframes show {
		0%, 49.99% {
			opacity: 0;
			z-index: 1;
		}
		
		50%, 100% {
			opacity: 1;
			z-index: 5;
		}
	}
	
	.overlay-container {
		position: absolute;
		top: 0;
		left: 50%;
		width: 50%;
		height: 100%;
		overflow: hidden;
		transition: transform 0.6s ease-in-out;
		z-index: 100;
	}
	
	.container.right-panel-active .overlay-container{
		transform: translateX(-100%);
	}
	
	.overlay {
		background: #00539b;
		background: -webkit-linear-gradient(to right, #00539b, #5896cc);
		background: linear-gradient(to right, #00539b, #5896cc);
		background-repeat: no-repeat;
		background-size: cover;
		background-position: 0 0;
		color: #FFFFFF;
		position: relative;
		left: -100%;
		height: 100%;
		width: 200%;
		transform: translateX(0);
		transition: transform 0.6s ease-in-out;
	}
	
	.container.right-panel-active .overlay {
		transform: translateX(50%);
	}
	
	.overlay-panel {
		position: absolute;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-direction: column;
		padding: 0 40px;
		text-align: center;
		top: 0;
		height: 100%;
		width: 50%;
		transform: translateX(0);
		transition: transform 0.6s ease-in-out;
	}
	
	.overlay-left {
		transform: translateX(-20%);
	}
	
	.container.right-panel-active .overlay-left {
		transform: translateX(0);
	}
	
	.overlay-right {
		right: 0;
		transform: translateX(0);
	}
	
	.container.right-panel-active .overlay-right {
		transform: translateX(20%);
	}
	
	</style>	
</head>
	<body onLoad="createCaptcha()">
		<div class="container" id="container">
			<div class="form-container sign-in-container">
				<form action="loginUser.php?urlstring=<?php echo EncryptURL("action=Login"); ?>" method="post" onSubmit="validateCaptcha()" name="signIn">
					<img src="../images/brinks_logo.png" style="margin:20px;">
					<br>
					<br>
					<input type="text" placeholder="User Name"  name='strEmailId' id="strEmailId" style="border-radius: 1rem;"  required/>
					<input type="password" placeholder="Password"  name="strPassword" id="strPassword" style="border-radius: 1rem;"  required/>
					<br>
					<br>
                    <button type="submit">Sign In</button>
				</form>
			</div>
			<div class="overlay-container">
				<div class="overlay">
					<div class="overlay-panel overlay-right">
						<h1>User Login !</h1>
						<p>Welcome Back to keep connected with us please login with your credentials </p>
						
					</div>
					
				</div>
			</div>
		</div>
	</body>	
</html>
