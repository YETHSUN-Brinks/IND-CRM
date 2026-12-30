<?php
set_time_limit(0);
ini_set('display_errors',0);
ini_set('max_execution_time', '300');
include "../../smtpmail/classes/class.phpmailer.php"; // include the class name
include "../../BL/MasterManager.php";
include ('../Includes/Functions.php');


$objMasterManager = new MasterManager();

$status=1;
$intNotificationId='';
$arrSrch=array("status"=>$status,"intNotificationId"=>$intNotificationId);
$notificationData=$objMasterManager->GetNotificationUndeliveredData($arrSrch);
	
	if(!empty($notificationData))
	{
		$strNotiIds='';
		foreach($notificationData as $val)
		{
			if($val->EMAIL_MESSAGE_COMPLETED=='1')
			{
				$strNotiIds=$strNotiIds.','.$val->NOTIFICATION_ID;
			}
		}
		$strNotiIds=ltrim($strNotiIds,',');
		
		$status='1';
		$arrData=array("status"=>$status,"strNotiIds"=>$strNotiIds);
		$updateSelectedNotification=$objMasterManager->UpdateSelectedNotification($arrData);
	
		$intNotificationId='';
		foreach($notificationData as $val)
		{
			//echo "<pre>";print_r($val);
			$intNotificationId=$val->NOTIFICATION_ID;
			
			$arrData=array("strEmailId"=>$val->TO_EMAIL_ID);
			//$arrCheckData=$objMasterManager->GetUnsubscribeEmailIdBySearch($arrData);
			
			if($val->EMAIL_MESSAGE_COMPLETED=='1' && $arrCheckData[0]->TOT_COUNT==0)
			{
				$notificationType='Email';	
						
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

				$emailBody=stripslashes($val->EMAIL_MESSAGE_BODY);
				$emailSubject=stripslashes($val->EMAIL_SUBJECT);
				$toEmailID=$val->TO_EMAIL_ID;
				$attachments=$val->EMAIL_ATTACHMENT;
				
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
				
				$imageSorouce="";
				
				if($attachments!="")
				{
					$attachments=ltrim($attachments,"(");
					$attachments=rtrim($attachments,")");
					
					list($firstPath,$secondPath)=explode("UI",$attachments);
					list($fileNamePath,$firstFileExt)=explode(".",$secondPath);
					$attachFile='http://mafatlaltrack.com/UI/'.$secondPath;
					list($blank, $docPath,$moduleName,$fileName)=explode("/",$fileNamePath);
					$imageSorouce="";
					if($firstFileExt=='jpg' || $firstFileExt=='JPG' || $firstFileExt=='GIF' || $firstFileExt=='gif' || $firstFileExt=='png')
					{
						$imageSoroce='<img src='.$attachFile.' name="displayImage" width="80%"/><br><br><br>';
					}
					else
					{
						$imageSorouce="";
					}
					$fotter = '<strong>Attachment:</strong> <a href='.$attachFile.' target="_blank">'.'Click here to download '.rtrim($moduleName,')').'</a>';
					$message=$emailBody.$imageSorouce.$fotter;
				}
				else
				{
					$message=$emailBody;
				}
				
				$strUnSubsURL="https://mafatlaltrack.com/UI/smsFiles/Unsubscribe.php?urlstring=".EncryptURL("action=Unsubscribe&strEmailId=".strtolower($toEmailID));
				//$strUnSubsMsg='<p style="text-align:center; padding-top:30px;"><a href="'.$strUnSubsURL.'" style="text-decoration:none; color:#848484">Unsubscribe</a></p>';
				$message=$message.$strUnSubsMsg;
				
				//echo $message; die;
				$mail->SetFrom("");
				$mail->Subject = $emailSubject;
				$mail->Body = $message;
				$mail->AddAddress($toEmailID);
				if(!$mail->Send())
				{
					echo "Mailer Error: " . $mail->ErrorInfo;
				}
				else
				{
					echo "<br/> Message has been sent ".$toEmailID."<br />";
					$status='2';
					$arrData=array("status"=>$status,"intNotificationId"=>$intNotificationId);
					$updateNotificationStatus=$objMasterManager->UpdateNotificationStatus($arrData);
				}
			}
			else
			{
				echo " Unsubscribed Email Id : ".$val->TO_EMAIL_ID."<br>";	
			}
		}
		echo " Success <br>";	
	}
	else
	{
		echo " No Data Found..!! <br>";	
	}
?>