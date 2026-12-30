<?php

$headingColor="#e41f26";
$subHeadingColor="#9c3e3e";

$maxlifetime=0;
$secure = true; // if you only want to receive the cookie over HTTPS
$httponly = true; // prevent JavaScript access to session cookie
$samesite = 'lax';
$intCountryId='1';
if(PHP_VERSION_ID < 70300) {
	session_set_cookie_params($maxlifetime, '/; samesite='.$samesite, $_SERVER['HTTP_HOST'], $secure, $httponly);
} 
else 
{
	session_set_cookie_params([
		'lifetime' => $maxlifetime,
		'path' => '/',
		'domain' => $_SERVER['HTTP_HOST'],
		'secure' => $secure,
		'httponly' => $httponly,
		'samesite' => $samesite
	]);
}


@session_start();
set_time_limit(0);

if($_SESSION['EMAIL']=='')
{
	?>
	<p style="color:#FF0000; text-align:center; font:'Courier New', Courier, monospace; font-weight:900;">Session timeout please login again</p>
	<?php
	die;
}

$blMasterFile = "/var/www/html/http:/brinks.vridhee.com:85/BL/MasterManager.php";
$blCommonFile = "/var/www/html/brinks.vridhee.com:85/BL/CommonManager.php";
if(file_exists($blMasterFile)) 
{
	require_once ("/var/www/html/brinks.vridhee.com:85/BL/MasterManager.php"); //If path not defined the crontab will fail
} 
else 
{
	require_once("../../BL/MasterManager.php");
}

if(file_exists($blCommonFile)) 
{
	require_once ("/var/www/html/brinks.vridhee.com:85/BL/CommonManager.php"); //If path not defined the crontab will fail
} 
else 
{
	require_once("../../BL/CommonManager.php");
}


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


function debugPrint($variable, $die=false)
{
	echo "<pre>";
	print_r($variable);
	echo "</pre>";
	if($die)
	die;
}

function CheckPermission()
{
	if(!class_exists('MasterManager'))
	{
		include("../../BL/MasterManager.php");	
	}
	$intUserTypeId =  $_SESSION['USER_TYPE_ID'];
	$strUserType = $_SESSION['TYPE'];
	//echo $intUserTypeId.' -- '.$strUserType;	die;
	$URL = $_SERVER['PHP_SELF'];
	$folders = explode('/', $URL);
	$CURRENT_URL = $folders[count($folders) - 1];
	$menuLinkUrl = $folders[count($folders) - 2].'/'.$folders[count($folders) - 1];
	
	$objMasterManager = new MasterManager();
	$moduleDetail = $objMasterManager->GetModuleDetailByLink($menuLinkUrl);
	//echo "<pre>"; print_r($_SESSION); die;
	if(count($moduleDetail) > 0)
	{
		if($strUserType=='SuperAdmin')
		{
			$_SESSION['MODULE_ID'] = $moduleDetail[0]->MODULE_ID;
			$_SESSION['MENU_ID'] = $moduleDetail[0]->MENU_ID;
			$_SESSION['Add'] = 'Yes';
			$_SESSION['Edit'] = 'Yes';
			$_SESSION['Delete'] = 'Yes';			
		}
		else
		{
			$_SESSION['MODULE_ID'] = $moduleDetail[0]->MODULE_ID;
			$_SESSION['MENU_ID'] = $moduleDetail[0]->MENU_ID;
			$arrCheckPermission = $objMasterManager->CheckUserModulePermission($moduleDetail[0]->MENU_ID, $_SESSION['USER_ID']);
			
			//echo "<pre>"; print_r($arrCheckPermission); die;
			if(count($arrCheckPermission)>0)
			{
				foreach($arrCheckPermission as $arrCheckPermVal)
				{
					$_SESSION[$arrCheckPermVal->BUTTON_NAME] = 'Yes';
				}
			}
			else
			{
				$_SESSION['Add'] = 'No';
				$_SESSION['Edit'] = 'No';
				$_SESSION['Delete'] = 'No';			
			}
		}	
	}
	
	//
}

function RemoveSpecialChar($string="")
{
	$string=str_replace('"','`',$string);
	$string=str_replace("'",'`',$string);
	
	//$objMasterManager = new CommonManager();
	//$string = $objMasterManager->RemoveSpecialChar($string);
	return $string;
}

function array2csv(array &$array)
{
   if (count($array) == 0) {
     return null;
   }
   ob_start();
   $df = fopen("php://output", 'w');
   fputcsv($df, array_keys(reset($array)));
   foreach ($array as $row) {
      fputcsv($df, $row);
   }
   fclose($df);
   return ob_get_clean();
}
function download_send_headers($filename) {
    // disable caching
    $now = gmdate("D, d M Y H:i:s");
    header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
    header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
    header("Last-Modified: {$now} GMT");
    // force download  
    header("Content-Type: application/force-download");
    header("Content-Type: application/octet-stream");
    header("Content-Type: application/download");
    // disposition / encoding on response body
    header("Content-Disposition: attachment;filename={$filename}");
    header("Content-Transfer-Encoding: binary");
	ob_end_clean();
}
?>