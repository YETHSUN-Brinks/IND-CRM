<?php
ob_start();
ini_set('display_errors','0');
//include_once('../Common.php');

if($_SESSION['DEFAULT_DASH']=='CRM')
{
	include_once('CRMHome.php');
}
elseif($_SESSION['DEFAULT_DASH']=='CRM')
{
	include_once('LegalHome.php');
}
elseif($_SESSION['DEFAULT_DASH']=='CRM')
{
	include_once('SalesHome.php');
}
else
{
	include_once('CRMHome.php');
}	


?>