<?php
ini_set('display_errors',0);
require_once ('../BL/UserManager.php');
$objUserManager = new UserManager();

session_start();
$redirectPage='loginUser.php';
	

if(isset($_SESSION))
{

	//date('Y-m-d h:i:s')
	//$objUserManager->UpdateAccessTrackLog($intUserId,$_SESSION['USER_EMAIL_ID']);
	session_destroy();
	session_write_close();
	header("location:".$redirectPage); die;
}
else
{
	if (headers_sent()) 
	{
		die("Redirect failed. Please click on this link: <a href='".$redirectPage."'>");
	}
	else
	{
		//exit(header("Location: /user.php"));
		exit(header("location:".$redirectPage));
	}
}

?>