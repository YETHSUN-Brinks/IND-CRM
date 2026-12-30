<?php
ob_start();
ini_set('display_errors',0);
//error_reporting(E_ALL);
include ('../Includes/Functions.php');
require_once('../../BL/MasterManager.php');
$objMasterManager = new MasterManager();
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
(isset($paramArray['strEmailId']))? $strEmailId=$paramArray['strEmailId'] : $strEmailId="";

if($action=="Unsubscribe" && $strEmailId!='')
{
	$arrData=array("strEmailId"=>$strEmailId);
	$intUnsubscribeId=$objMasterManager->UpdateUnsubscribeEmailId($arrData);
	
	if($intUnsubscribeId)
	{
		if($intUnsubscribeId=="Exist")
		{
			echo '<p style="text-align:center"><span>Already Unsubscribed</span></p>';
		}
		else
		{
			echo '<p style="text-align:center"><span>Successfully Unsubscribed</span></p>';
		}
	}
}
else
{
	echo '<p style="text-align:center"><span style="color:red">!! Oops something went wrong please try again.</span></p>';
}
//echo "<pre>";print_r($paramArray);
?>