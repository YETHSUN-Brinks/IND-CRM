<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
require_once ('../../BL/MasterManager.php');
$objMasterManager = new MasterManager();
$paramArray = GetQueryStringParameters();

$arrSrch=array();
$arrData=$objMasterManager->GetMasterSettingSearch($arrSrch);
$arrData=$arrData[0];

//echo '<pre>'; print_r($arrData); die;
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
isset($paramArray["msg"]) ? $msg=$paramArray["msg"] : $msg="";
switch($action)
{
	case "Update":
		//echo '<pre>'; print_r($_POST); die;
		
		
		$strHost=$_POST['strHost'];
		$strPort=$_POST['strPort'];
		$strSmtpSecure=$_POST['strSmtpSecure'];
		$strEmailFrom=$_POST['strEmailFrom'];
		$strEmailId=$_POST['strEmailId'];
		$strEmailUserName=$_POST['strEmailUserName'];
		$strEmailPassword=$_POST['strEmailPassword'];
	
		$arrUpdate=array('strHost'=>$strHost,
		'strPort'=>$strPort,
		'strSmtpSecure'=>$strSmtpSecure,
		'strEmailFrom'=>$strEmailFrom,
		'strEmailId'=>$strEmailId,
		'strEmailUserName'=>$strEmailUserName,
		'strEmailPassword'=>$strEmailPassword);
		
		$result= $objMasterManager->UpdateMasterDetails($arrUpdate);
		//echo '<pre>'; print_r($arrUpdate); die;
		if($result!='')
		{
		   header("location:MasterSetting.php?urlstring=".EncryptURL("msg=".$result));
		}
		else
		{
		   header("location:MasterSetting.php?urlstring=".EncryptURL("msg=errorUpdate"));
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
			  <strong>Setting updated successfully</strong>.
			</div>
	<?php
	}
	elseif($msg=='errorUpdate')
	{?>
			<div class="alert alert-danger ">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong>Failed to update setting</strong>.
		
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
    <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
        <h4 style="text-align:center">Master Setting</h4>
        <div class="heading-line"></div>
    </div>
    
    <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
        <aside class="db-info-block">
            <section class="db-info-title">
                <div style="min-height:150px;">
                    <div class="db-box-title">						
                        <h4><font color="#2a2a2a" size="3">E-Mail SMTP Details</font></h4>
                    </div>
                    <div class="box-body db-padding-5">
                        <form action="MasterSetting.php?urlstring=<?php echo EncryptURL("action=Update"); ?>" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">Host<span style="color:#FF0000">*</span></label>
                                        <input type="text" name="strHost" id="strHost" value="<?php echo $arrData->HOST;?>" class="form-control" onKeyPress="checkSpecialChar('strHost')">
                                    </div>
                                </div>
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">Port<span style="color:#FF0000">*</span></label>
                                        <input type="text" onKeyPress="return isNumberKey(event);" name="strPort" id="strPort" value="<?php echo $arrData->PORT;?>" class="form-control">
                                    </div>
                                </div>
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">TLS/SSL<span style="color:#FF0000">*</span></label>
                                        <input type="text" name="strSmtpSecure" id="strSmtpSecure" value="<?php echo $arrData->SMTP_SECURE;?>" class="form-control" onKeyPress="checkSpecialChar('strSmtpSecure')">
                                    </div>
                                </div>
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">Email From<span style="color:#FF0000">*</span></label>
                                        <input type="text" name="strEmailFrom" id="strEmailFrom" value="<?php echo $arrData->EMAIL_FROM;?>" class="form-control" onKeyPress="checkSpecialChar('strEmailFrom')">
                                    </div>
                                </div>
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">E-Mail ID<span style="color:#FF0000">*</span></label>
                                        <input type="text" name="strEmailId" id="strEmailId" value="<?php echo $arrData->EMAIL_ID;?>" class="form-control" onKeyPress="checkSpecialChar('strEmailId')">
                                    </div>
                                </div>
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">User Name<span style="color:#FF0000">*</span></label>
                                        <input type="text" name="strEmailUserName" id="strEmailPassword" value="<?php echo $arrData->USER_NAME;?>" class="form-control" onKeyPress="checkSpecialChar('strEmailPassword')">
                                    </div>
                                </div>
                                <div class="colo-md-3 col-sm-3">
                                    <div class="form-group has-feedback" >
                                        <label for="Objective">Password<span style="color:#FF0000">*</span></label>
                                        <input type="password" name="strEmailPassword" id="strEmailPassword" value="<?php echo $arrData->PASSWORD;?>" class="form-control" onKeyPress="checkSpecialChar('strEmailPassword')">
                                    </div>
                                </div>
                                <div class="colo-md-12 col-sm-12">
                                    <p style="float:right">
                                        <button type="submit" name="submitBtn" value="Submit" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')" >Continue</button>
                                        <button type="reset" class="btn btn-reset btn-xs" onClick="javascript:return confirm('Are you sure you want to reset It?\n Click OK to Continue, Cancel to Stop')">Reset</button>
                                        <button type="button" class="btn btn-cancel btn-xs" onClick="javascript:return confirm('Are you sure you want to back It?\n Click OK to Continue, Cancel to Stop'),history.back(-1)" >Back</button>
                                    </p>	
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</section>
</div>
<?php
$pagetitle = $title." : Change  Password ";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>