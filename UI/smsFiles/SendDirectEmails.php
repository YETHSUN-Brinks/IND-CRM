<?php
ini_set('display_errors',0);
include_once "../../smtpmail/classes/class.phpmailer.php";
include_once "../../BL/MasterManager.php";
require_once "../Includes/Functions.php";
///// if move to lms then change the path

function sendDirectEmail($sendEmailArray)
{
	$objMasterManager = new MasterManager();
	
	$arrSrch=array();
	$arrData=$objMasterManager->GetMasterSettingSearch($arrSrch);
	$arrData=$arrData[0];
	
	$host = $arrData->HOST;
	$userName=$arrData->USER_NAME;
	$password=$arrData->PASSWORD;
	$fromname = $arrData->EMAIL_FROM;
	$from = $arrData->EMAIL_ID;
	$port = $arrData->PORT;
	$smtpSecure=$arrData->SMTP_SECURE;
	
	
	$return="";
	foreach($sendEmailArray as $EmailArray)
	{
		$arrData=array("strEmailId"=>$EmailArray['EMAILID']);
		$arrCheckData=$objMasterManager->GetUnsubscribeEmailIdBySearch($arrData);
		//echo '<pre>'; print_r($arrCheckData);
		
		if($arrCheckData[0]->TOT_COUNT==0)
		{
			
			$strUnSubsURL="https://mafatlaltrack.com/UI/smsFiles/Unsubscribe.php?urlstring=".EncryptURL("action=Unsubscribe&strEmailId=".strtolower($EmailArray['EMAILID']));
			//$strUnSubsMsg='<p style="text-align:center; padding-top:30px;"><a href="'.$strUnSubsURL.'" style="text-decoration:none; color:#848484">Unsubscribe</a></p>';
			
			$mail = new PHPMailer(); // create a new object
			$mail->IsSMTP(); // enable SMTP
			$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
			$mail->SMTPAuth = true; // authentication enabled
			$mail->SMTPSecure =$smtpSecure; // secure transfer enabled REQUIRED for GMail
			$mail->Host =$host;
			$mail->Port = $port; // 465 or 587
			$mail->IsHTML(true);
			$mail->Username = $userName;
			$mail->Password = $password;
			$mail->FromName = $fromname;
			$mail->From = $from;
			$mail->Timeout=50;
			$mail->SetFrom("");
			$mail->Subject = $EmailArray['EMAILSUBJECT'];
			$mail->Body = $EmailArray['MESSAGE'].$strUnSubsMsg;
			$mail->AddAddress($EmailArray['EMAILID']);//send to mail id
			
			if(!$mail->Send())
			{
				$return.="<br> Error : ".$EmailArray['EMAILID'];
				//echo 'Mail error: Mail could not be sent';
			}
			else
			{
				$return.="<br> Sent : ".$EmailArray['EMAILID'];
				//echo $EmailArray['EMAILID'];
			}
		}
	}
	return $return;
}
?>