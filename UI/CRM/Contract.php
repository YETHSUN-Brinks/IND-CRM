<?php
ob_start();
ini_set('display_errors',0);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include ('../Includes/Functions.php');
register_shutdown_function("shutdownHandler");
include_once('../Common.php');
include ('../Config/inc_path.php');
include ('../Includes/ConstantArray.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/CRMManager.php');
require_once ('../../BL/SalesManager.php');
$objSalesManager=new SalesManager();
//$tmp_dir = ini_get('upload_tmp_dir') ? ini_get('upload_tmp_dir') : sys_get_temp_dir();
//print_r($tmp_dir);die;
// Contract Matrix Status 0=>Pending , 1=>Completed, 2=>Approved, 3=>Rejected

$objUserManager = new UserManager();
$objMasterManager=new MasterManager();
$objCRMManager=new CRMManager();

$pageName="Contract";
$intUserId=$_SESSION['USER_ID'];
$strUserType=$_SESSION['USER_TYPE'];
$strUserName=$_SESSION['USER_NAME'];
$strUserEmailId=$_SESSION['EMAIL'];
$intUserMobileNo=$_SESSION['MOBILE'];
$strUserStatus=$_SESSION['USER_STATUS']; 
$isEmailVarified=$_SESSION['IS_EMAIL_VERIFIED'];  
$strImg=$_SESSION['USER_IMAGE'];
$isAdmin=$_SESSION['IS_ADMIN'];

$paramArray = GetQueryStringParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
(isset($paramArray['msg']))? $msg=$paramArray['msg'] : $msg="";

$IsSuperAdmin = false;
if($strUserType=='SuperAdmin')
{
	$IsSuperAdmin = true; 
	$_SESSION['Add'] = 'Yes';
	$_SESSION['Edit'] = 'Yes';
	$_SESSION['Delete'] = 'Yes';
}
else
{
	$currentPagePerm = CheckPermission();
}

$arrSerch=array();
$arrMasterData=	$objMasterManager->GetUserDataBySearch($arrSerch);

if($action=='')
{
	$arrSrchCont=array('intContractId'=>$intContractId,'intUserId'=>$intUserId,'strContractType'=>'Customer','flag'=>'Details');
	$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
}
//echo '<pre>'; print_r($paramArray);die;
switch($action)
{

	case "Search":
	$intDivisionId=(isset($_POST['intDivisionId']))? $_POST['intDivisionId'] : $paramArray['intDivisionId'];
	$intNatureOfContractId=(isset($_POST['intNatureOfContractId']))? $_POST['intNatureOfContractId'] : $paramArray['intNatureOfContractId'];
	$intCompanyId=(isset($_POST['intCompanyId']))? $_POST['intCompanyId'] : $paramArray['intCompanyId'];
	$strContractType=(isset($_POST['strContractType']))? $_POST['strContractType'] : $paramArray['strContractType'];
	$strStatus=(isset($_POST['strStatus']))? $_POST['strStatus'] : $paramArray['strStatus'];
	$strSUNNumber=(isset($_POST['strSUNNumber']))? $_POST['strSUNNumber'] : $paramArray['strSUNNumber'];
	$strStartMonth=(isset($_POST['strStartMonth']))? $_POST['strStartMonth'] : $paramArray['strStartMonth'];
	$strEndMonth=(isset($_POST['strEndMonth']))? $_POST['strEndMonth'] : $paramArray['strEndMonth'];
	$intContractId=(isset($_POST['intContractId']))? $_POST['intContractId'] : $paramArray['intContractId'];

	$arrSrchCont=array('intDivisionId'=>$intDivisionId,'intNatureOfContractId'=>$intNatureOfContractId,'intCompanyId'=>$intCompanyId,
	'strContractType'=>'Customer','strStatus'=>$strStatus,'strSUNNumber'=>$strSUNNumber,
	'strStartMonth'=>$strStartMonth,'strEndMonth'=>$strEndMonth,'flag'=>'Details','intContractId'=>$intContractId);

	$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
	

	$action='';
	break;
	
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		//echo '<pre>'; print_r($_POST);
		//echo '<pre>'; print_r($_FILES);
		$arrCompanyDetails=array();
		$arrContractDetails=array();
		$arrMatrixDetails=array();
		$arrDocumentDetails=array();
		
		$arrDocCatIds=$_POST['arrDocCatIds'];
		
		$intEnquirySalesId=$paramArray['intEnquirySalesId'];
		
		$submitBtn=$_POST['submitBtn'];
		
		if($_POST['intCompanyId']=="AddNew")
		{
			$arrCompanyDetails=array("strCompanyName"=>$_POST['strCompanyName'],"strCompanyCode"=>$_POST['strCompanyCode'],
			"strCompanyWebsite"=>$_POST['strCompanyWebsite'],"strCompanyType"=>$_POST['strCompanyType'],"strCompanyAddress"=>$_POST['strCompanyAddress'],
			"strCompanyEmail"=>$_POST['strCompanyEmail'],"strCompanyPhone"=>$_POST['strCompanyPhone'],"strPincode"=>$_POST['strPincode'],
			"strCountry"=>$_POST['strCountry'],"strState"=>$_POST['strState'],"strDistrict"=>$_POST['strDistrict'],
			"strLocality"=>$_POST['strLocality']);
		}
		$arrContractDetails=array("strContractFor"=>$_POST['strContractFor'],"intDivisionId"=>$_POST['intDivisionId'],
		"intNatureOfContractId"=>$_POST['intNatureOfContractId'],"strContractType"=>$_POST['strContractType'],
		"strContactPersonName"=>$_POST['strContactPersonName'],"strContactPersonEmail"=>$_POST['strContactPersonEmail'],
		"strContactPersonMobile"=>$_POST['strContactPersonMobile'],"strSUNAccNo"=>$_POST['strSUNAccNo'],
		"strContractSumm"=>$_POST['strContractSumm'],"strContractStartDate"=>$_POST['strContractStartDate'],
		"strContractEndDate"=>$_POST['strContractEndDate'],
		"strAutoRenewal"=>$_POST['strAutoRenewal'],"strAutoContractValue"=>$_POST['strAutoContractValue'],
		"strAutoContractTotValue"=>$_POST['strAutoContractTotValue'],
		"strAutoContractMargin"=>$_POST['strAutoContractMargin'],"intCompanyId"=>$_POST['intCompanyId'],"intContractId"=>$_POST['intContractId']
		,"strServiceGivenToName"=>$_POST['strServiceGivenToName'],"flag"=>$_POST['flag'],'intEnquirySalesId'=>$intEnquirySalesId);
		
		//$arrCount=4; strServiceGivenToName
		$arrCount=$_POST['matrixCount'];
		$intDivisionId=$_POST['intDivisionId'];
		for($i=1;$i<=$arrCount;$i++)
		{
			
			$strOrder=$_POST['strOrder_'.$i];
			$intRole=$_POST['intRole_'.$i];
			$intDepartmentId=$_POST['intDepartmentId_'.$i];
			$arrUsers=$_POST['arrUsers_'.$i];
			$intMatrixId=$_POST['intMatrixId_'.$i];
			
			$strUsers='';
			foreach($arrUsers as $intUsers)
			{
				$arrMatrixDetails[]=array("strOrder"=>$strOrder,"intRole"=>$intRole,"intDivisionId"=>$intDivisionId,"intDepartmentId"=>$intDepartmentId,
				"strUsers"=>$intUsers,'intMatrixId'=>$intMatrixId);	
			}
		}
		
		foreach($arrDocCatIds as $docCat)
		{
			if(isset($_FILES['strContractFile_'.$docCat]))	
			{
				if($_FILES['strContractFile_'.$docCat]['name']!='' && $_FILES['strContractFile_'.$docCat]['tmp_name']!='')
				{
					$path_parts=pathinfo($_FILES['strContractFile_'.$docCat]['name']);
					
					$arrDocumentDetails[]=array("intDocumentId"=>$_POST['intDocumentId_'.$docCat],"intDocCatId"=>$docCat,
					"strDocExt"=>$path_parts['extension'],"strDocFileName"=>$path_parts['filename'],
					"strDocTempName"=>$_FILES['strContractFile_'.$docCat]['tmp_name']);
				}
			}
		}
		
		foreach ($_FILES as $key => $file) {
			if ($file["error"] == 0) {
				$fileName = $file["name"];
				
				// Regular expression to allow only letters, numbers, underscores, and dots
				if (!preg_match('/^[a-zA-Z0-9_. ]+$/', $fileName)) {
					echo "<script>alert('File name contains special characters. Please rename and try again.');</script>";
					exit; // Stop further execution
				}
			}
		}		
		
		//echo '<pre>'; print_r($arrContractDetails); die;
		$intId=$objCRMManager->InsertUpdateContractDetails($arrCompanyDetails,$arrContractDetails,$arrMatrixDetails,$arrDocumentDetails);
		
		if($intId)
		{
			if(ApexCount($intId)>0)
			{
				foreach($intId as $arrContData)
				{	
					$message='';				
					$message.="Dear ".$arrContData->USER_NAME.",
					<br>As of ".date('Y-m-d').", the mentioned contract has been added.";
					$message.='
							<table border="1" cellpadding="0" cellspacing="5" >
								<tr>
									<td>Contract Id :'.$arrContData->CONTRACT_ID.'</td>
									<td>Company :'.$arrContData->COMPANY_NAME.'</td>
									<td>Sun Account :'.$arrContData->SUN_ACCOUNT_CODE.'</td>
									<td>Divison :'.$arrContData->DIVISION_NAME.'</td>
									<td>Nature :'.$arrContData->NATURE_OF_CONT.'</td>
								</tr>
								<tr>
									<td>Contract Type :'.$arrContData->TYPE.'</td>
									<td>Given To :'.$arrContData->CONTRACT_GIVEN_TO.'</td>
									<td>Contact Person :'.$arrContData->CONTACT_PERSON_NAME.'</td>
									<td>Mobile :'.$arrContData->CONTACT_PERSON_PHONE.'</td>
									<td>Email :'.$arrContData->CONTACT_PERSON_EMAIL.'</td>
								</tr>
							</table>';
							
						$message.='<br/>
						<br/>
						<a href="https://crm.brinksindia.com/ui/loginuser.php" target="blank">Click here to login</a><br/>
						<p>Thanks & Regrads.</p>';
							
					$subject="Contract Status Update: [".$arrContData->CONTRACT_ID."/".$arrContData->SUN_ACCOUNT_CODE."]";
					$to_email=$arrContData->EMAIL;
					
					//echo $message;die;
					
					
					$arrInsertNoti=array("TO_MAIL"=>$to_email,"SUBJECT"=>$subject,"MESSAGE"=>$message,);
					$intNotiId=$objMasterManager->InsertDirectNotifications($arrInsertNoti);
				}
				$intContractId=$intId[0]->CONTRACT_ID;
			}
			else
			{
				$intContractId=$intId;
			}
			
			if($submitBtn=='Draft')
			$msgType='Contract added as draft successfully.';
			else
			$msgType='Contract added successfully.';
			
			header("location:Contract.php?urlstring=".EncryptURL("action=AddEditContinue&msg=".$msgType."&intContractId=".$intContractId."&strContractFor=".$_POST['strContractFor']."&intDivisionId=".$_POST['intDivisionId']."&intNatureOfContractId=".$_POST['intNatureOfContractId']));
		}
		else
		{
			header("location:Contract.php?urlstring=".EncryptURL("action=Search&msg=error"));
		}
	}
	else
	{
		?>
			<p style="color:red; text-align:center"> Sorry you do not have permission !</p>
		<?php
		die;
	}
	break;
	
	case "UpdateInputFields":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		

		$intContractId=$_POST['intContractId'];
		$intDivisionId=$_POST['intDivisionId'];
		$intNatureOfContractId=$_POST['intNatureOfContractId'];
		$strContractType=$_POST['strContractType'];
		$arrInputFieldIds=$_POST['intInputFieldId'];
	
		$arrInputFields=array();
		foreach($arrInputFieldIds as $val)
		{
			$arrInputFields[]=array("intInputFieldId"=>$val,"strChecKInput"=>$_POST['strInputCheck_'.$val],
			"strInputRemarks"=>$_POST['strInputRemarks_'.$val]);	
		}
		
		$arrJsonData=json_encode($arrInputFields);
		$arrInsertData=array("intContractId"=>$intContractId,"arrInputFields"=>$arrJsonData);
		
		//echo '<pre>'; print_r($arrInsertData);die;
		$intId=$objCRMManager->UpdateContractInputFields($arrInsertData);
		//echo '<pre>jjjj='; print_r($intId);die;
		//echo '<pre>'; print_r($arrModuleMenu);die;
			
		if($intId)
		{
			header("location:Contract.php?urlstring=".EncryptURL("action=Search&msg=Contract added successfully"));
		}
		else
		{
			header("location:Contract.php?urlstring=".EncryptURL("action=Search&msg=error".'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status));
		}
	}
	else
	{
		?>
			<p style="color:red; text-align:center"> Sorry you do not have permission !</p>
		<?php
		die;
	}
	break;

	case "UpdateReviewApprove":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		

		$intContractId=$_POST['intContractId'];
		$strObComment=$_POST['strObComment'];
		$intContractMatrixId=$_POST['intContractMatrixId'];
		$SubmitBtn=$_POST['SubmitBtn'];
		
		$arrInputs=array("intContractId"=>$intContractId,"intContractMatrixId"=>$intContractMatrixId,
		"strObComment"=>$strObComment,"SubmitBtn"=>$SubmitBtn);	
				
		//echo '<pre>'; print_r($_POST);
		//echo '<pre>'; print_r($arrInputs);die;
		$intId=$objCRMManager->UpdateContractReviewUpdate($arrInputs);
		//echo '<pre>'; print_r($intId); die;
		
		if($intId)
		{
			$arrSrchCont=array('intContractId'=>$intContractId,'flag'=>'Mail');
			$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
			
			$message="Dear ".$arrContData['arrNextStep']->USER_NAME.",
			<br>As of ".date('Y-m-d').", the contract is progressing according to the agreed-upon terms and conditions.<br>Currently contact is <strong>Under-Review</strong> in <strong>".$arrContData['arrNextStep']->DEPT_NAME." Department</strong> please move it for futher process. <br>We are on track to meet the established timelines.";
			$message.='<br/>
						<br/>
						<a href="https://crm.brinksindia.com/ui/loginuser.php" target="blank">Click here to login</a><br/>
						<p>Thanks & Regrads.</p>';

			
			$subject="Contract Status Update: [".$arrContData['arrContract']->CONTRACT_ID."/".$arrContData['arrContract']->SUN_ACCOUNT_CODE."]";
			$to_email=$arrContData['arrNextStep']->EMAIL;
			
			$arrInsertNoti=array("TO_MAIL"=>$to_email,"SUBJECT"=>$subject,"MESSAGE"=>$message,);
			$intNotiId=$objMasterManager->InsertDirectNotifications($arrInsertNoti);
			
			header("location:Contract.php?urlstring=".EncryptURL("action=Search&msg=Contract updated successfully"));
		}
		else
		{
			header("location:Contract.php?urlstring=".EncryptURL("action=Search&msg=error".'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status));
		}
	}
	else
	{
		?>
			<p style="color:red; text-align:center"> Sorry you do not have permission !</p>
		<?php
		die;
	}
	break;
	case "ExportData":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		$arrSrchContJson=json_decode($paramArray['arrSrchContJson'],true);
		$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchContJson);
		
		
		$body='';
		$body.='
		<table border="1" cellpadding="2" cellspacing="0">
			<tr>
				<td>#</td>
				<td>Contract Id</td>
				<td>Division</td>
				<td>Nature Of Contact</td>
				<td>Company</td>
				<td>Sun Account No</td>
				<td>Contart Given To</td>
				<td>Contract Person Name</td>
				<td>Contract Person E-mail</td>
				<td>Contract Person Mobile</td>
				<td>Summery</td>
				<td>Start Date</td>
				<td>End Date</td>
				<td>Value Per Annum</td>
				<td>Total Contract Value</td>
				<td>Margin</td>
				<td>Status</td>
			</tr>
		';
		if(ApexCount($arrContData['arrContract'])>0)
		{
			$i=1;
			foreach($arrContData['arrContract'] as $arrLevel1)
			{
				foreach($arrLevel1 as $arrLevel2)
				{
					$body.='<tr>
							<td>'.$i++.'</td>
							<td>'.$arrLevel2->CONTRACT_ID.'</td>
							<td>'.$arrLevel2->DIVISION_NAME.'</td>
							<td>'.$arrLevel2->NATURE_OF_CONTRACT_NAME.'</td>
							<td>'.$arrLevel2->COMPANY_NAME.'</td>
							<td>'.$arrLevel2->SUN_ACCOUNT_CODE.'</td>
							<td>'.$arrLevel2->CONTRACT_GIVEN_TO.'</td>
							<td>'.$arrLevel2->CONTACT_PERSON_NAME.'</td>
							<td>'.$arrLevel2->CONTACT_PERSON_EMAIL.'</td>
							<td>'.$arrLevel2->CONTACT_PERSON_PHONE.'</td>
							<td>'.$arrLevel2->SUMMARY.'</td>
							<td>'.$arrLevel2->START_DATE.'</td>
							<td>'.$arrLevel2->END_DATE.'</td>
							<td>'.$arrLevel2->VALUE_PER_ANUM.'</td>
							<td>'.$arrLevel2->TOTAL_CONTRACT_VALUE.'</td>
							<td>'.$arrLevel2->MARGIN.'</td>
							<td>'.$arrLevel2->STATUS.'</td>
					</tr>
					';
				}
			}
		}
		//echo '<pre>'; print_r($arrContData['arrContract']);
		$fileName='CustomerContractList.xls';
		excelReport($body,$fileName);
		exit();
		//echo '<pre>'; print_r($body); die;
	}
	else
	{
		?>
			<p style="color:red; text-align:center"> Sorry you do not have permission !</p>
		<?php
		die;
	}
	break;
}
$arrSrchContJson=json_encode($arrSrchCont);
?>

<div class="content-wrapper" >
	<section class="content-header">
		  <h1>  
		       <i class="fa fa-info-circle"> </i><small>Manage users</small>
		  </h1>
		  <ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="../Dashboard/UserHome"><i class="fa fa-solid fa-house"></i> Home</a></li>
			<li class="breadcrumb-item"><a href="#"> CRM</a></li>
			<li class="breadcrumb-item active">Add/Edit Contract</li>
		  </ol>
	</section>
	<section class="content-header">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong><?php echo $msg; ?></strong>.
				</div>
				<?php
			}
			else 
			{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured</strong>.
				</div>
				<?php
			}
		}
		if($action=='')
		{
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:60px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Search</font></h4>
								</div>
								<div class="box-body db-padding-5">
									<form action="Contract.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post"  id="srch" name="srch">
										<div class="row">
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                    <div id="DivisionDiv">
                                                    <select <?php echo $is_disable;?> name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value),GetMasterMatrixByDivisionId(this.value)" class="form-control" required>
                                                        <option value="">Select</option>
                                                        <?php 
                                                        $arrSerch=array('strContractFor'=>'Customer');
                                                        $arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
                                                        
                                                        if(ApexCount($arrDivisionData)>0)
                                                        {
                                                            foreach($arrDivisionData as $divi)
                                                            {
                                                            ?>
                                                            <option value="<?php echo $divi->DIVISION_ID; ?>" <?php if($divi->DIVISION_ID==$intDivisionId) echo 'selected'; ?>><?php echo $divi->NAME; ?></option>
                                                            <?php
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Nature of Contract<span style="color:#FF0000">*</span></label>
                                                    <div id="NatureOfContractDiv">
                                                    <select <?php echo $is_disable;?> name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" required>
                                                        <option value="">Select</option>
                                                        <?php 
                                                        if($arrContData[0]->DIVISION!='' && $arrContData[0]->DIVISION>0)
                                                        {
                                                            $arrSerch=array('intDivisionId'=>$arrContData[0]->DIVISION);
                                                            $arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
                                                        }
                                                        
                                                        if(ApexCount($arrNatureOfContractData)>0)
                                                        {
                                                            foreach($arrNatureOfContractData as $nature)
                                                            {
                                                                ?>
                                                                <option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$intNatureOfContractId) echo 'selected'; ?>><?php echo $nature->NAME; ?></option>
                                                                <?php
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                            $arrSerch=array('strContractFor'=>'Customer');
                                            $arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSerch);
                                            //echo "<pre>";print_r($arrCompanyData); die;
                                            ?>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Company<span style="color:#FF0000">*</span></label>
                                                    <div id="CompanyDiv">
                                                    <select <?php echo $is_disable;?> name="intCompanyId" id="intCompanyId" onChange="CheckAddNewCompany(this.value)" class="form-control custom-search" required>
                                                        <option value="">Select</option>
                                                        <option value="AddNew">Add New</option>
                                                        <?php 
                                                        if(ApexCount($arrCompanyData)>0)
                                                        {
                                                            foreach($arrCompanyData as $comp)
                                                            {
                                                                ?>
                                                                <option value="<?php echo $comp->COMPANY_ID; ?>" <?php if($comp->COMPANY_ID==$intCompanyId) echo 'selected'; ?>><?php echo $comp->COMPANY_NAME; ?></option>
                                                                <?php
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Type<span style="color:#FF0000">*</span></label>
                                                    <select <?php echo $is_disable;?> name="strContractType" id="strContractType" class="form-control" required>
                                                        <option value="">Select</option>
                                                        <option value="New" <?php if($strContractType=='New') echo 'selected'; ?>>New</option>
                                                        <option value="Renewal" <?php if($strContractType=='Renewal') echo 'selected'; ?>>Renewal</option>
                                                        <option value="Extension" <?php if($strContractType=='Extension') echo 'selected'; ?>>Extension</option>
                                                    </select>
                                                </div>
                                            </div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Status<span style="color:#FF0000">*</span></label>
													 <select name="strStatus" id="strStatus" class="form-control">
                                                    	<option value="">Select</option>
                                                    	<option value="Draft" <?php if($strStatus=='Draft'){echo 'selected';} ?>>Draft</option>
                                                    	<option value="Under-Review" <?php if($strStatus=='Under-Review'){echo 'selected';} ?>>Under-Review</option>
                                                    	<option value="Under-Approval" <?php if($strStatus=='Under-Approval'){echo 'selected';} ?>>Under-Approval</option>
                                                    	<option value="Approved" <?php if($strStatus=='Approved'){echo 'selected';} ?>>Approved</option>
                                                    	<option value="Rejected" <?php if($strStatus=='Rejected'){echo 'selected';} ?>>Rejected</option>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">SUN</label>
													<input type="text" name="strSUNNumber" id="strSUNNumber" class="form-control" value="<?php echo  $strSUNNumber; ?>"/>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Start Month</label>
													<input type="month" name="strStartMonth" id="strStartMonth" class="form-control" value="<?php echo  $strStartMonth; ?>"/>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">End Month</label>
													<input type="month" name="strEndMonth" id="strEndMonth" class="form-control" value="<?php echo $strEndMonth; ?>"/>
												</div>
											</div>
											
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" style="padding-top:25px;"  >
													<label for="Objective">&nbsp;</label>
													<button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
													</select>
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</section>
					</aside>
				</div>
				<script src="../../js/func_ajax.js"></script>
                <script>
                    function GetDivisionByContractType(value)
                    {
                        callAjax("DivisionDiv","../Ajax/getDivisionByContractType.php",{
                        params:"strContractFor="+value,
                        meth:"get",
                        async:true,
                        startfunc:"s_function('DivisionDiv')",
                        endfunc:"e_function('DivisionDiv')",
                        errorfunc:"ajaxerror()" }
                        );
                        
                        document.getElementById('strCompanyType').value=value;
                    }
                    function GetCompanyDetailsByContractType(value)
                    {
                        callAjax("CompanyDiv","../Ajax/getCompanyDetailsByContractType.php",{
                        params:"strContractFor="+value,
                        meth:"get",
                        async:true,
                        startfunc:"s_function('CompanyDiv')",
                        endfunc:"e_function('CompanyDiv')",
                        errorfunc:"ajaxerror()" }
                        );
                    }
                    function GetNatureOfContractByDivisionId(value)
                    {
                        callAjax("NatureOfContractDiv","../Ajax/getNatureOfContractByDivisionId.php",{
                        params:"intDivisionId="+value,
                        meth:"get",
                        async:true,
                        startfunc:"s_function('NatureOfContractDiv')",
                        endfunc:"e_function('NatureOfContractDiv')",
                        errorfunc:"ajaxerror()" }
                        );
                    }
                    </script>
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Customer Contract Details</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="Contract.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>" title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
                                    <a title="Export" href="Contract.php?urlstring=<?php echo EncryptURL('action=ExportData&arrSrchContJson='.$arrSrchContJson); ?>"><img src="../../images/excel.png" width="30" height="30" /></a>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Nature</th>
												<th>SUN</th>
												<th>Company&nbsp;Details</th>
												<th>Start&nbsp;-&nbsp;End</th>
												<th>Days&nbsp;Left</th>
												<th>Value</th>
												<th>Margin</th>
												<th>Type</th>
												<th>Status</th>
												<th>Created Date</th>
												<th width="10%">Action</th>
												
										  </tr>
										  <?php
										    //echo "<pre>";print_r($arrContData['arrContract']);
											$i=1;
											if(ApexCount($arrContData['arrContract'])>0)
											{
												foreach($arrContData['arrContract'] as $strDivisionIdName=>$value)
												{
													list($intDivisionId,$strDivisionName)=explode('@_@',$strDivisionIdName);
													?>
                                                    <tr class="table-subHeading">
                                                        <th colspan="12" ><?php echo $strDivisionName; ?></th>
                                                    </tr>
                                                    <?php
													foreach($value as $val)
													{
														?>
														<tr style="white-space:nowrap">
															<th><?php echo $i++;?></th>
															<th style="white-space:pre-wrap"><?php echo $val->NATURE_OF_CONTRACT_NAME;?></th>
															<th><?php echo $val->SUN_ACCOUNT_CODE;?></th>
															<th><span style="font-weight:700"><?php echo $val->COMPANY_NAME;?></span><br>
																<span style="font-weight:700">Person:</span> <?php echo $val->CONTACT_PERSON_NAME;?><br>
																<span style="font-weight:700">Email:</span> <?php echo $val->CONTACT_PERSON_EMAIL;?><br>
																<span style="font-weight:700">Phone:</span> <?php echo $val->CONTACT_PERSON_PHONE;?>
															</th>
															<th><?php echo $val->START_DATE;?><br><?php echo $val->END_DATE;?></th>
															<?php
															$dayleft=GetNoOfDaysbetweenDates($val->END_DATE,date('Y-m-d')); 
															?>
															<th><span class="<?php if($dayleft>0 && $dayleft<120) echo "blink"; ?>"><?php if($dayleft>0) echo $dayleft;?> Days</span></th>
															<th><span style="font-weight:700">Per Annum:</span> <?php echo $val->VALUE_PER_ANUM;?><br>
																<span style="font-weight:700">Total:</span> <?php echo $val->TOTAL_CONTRACT_VALUE;?>
															</th>
															<th><?php echo $val->MARGIN;?></th>
															<th><?php echo $val->CONTRACT_TYPE;?></th>
															<th style="white-space:pre-wrap"><?php echo $val->STATUS; ?> <?php 
															
															if(ApexCount($arrContData['arrNextStep'])>0 && $val->STATUS=="Under-Review")
															{
																$nextStep=$arrContData['arrNextStep'][$val->CONTRACT_ID];
															    //echo "<pre>";print_r($nextStep); die;
																if(!empty($nextStep))
																{
																	echo ' in '.$nextStep->DEPT_NAME.' Department <br><span style="font-weight:700">Resp Per:</span> '.$nextStep->USER_NAME;
																}
															} 
															?>
                                                            </th>
															<th><?php echo $val->CREATED_ON;?>
															
															<?php
																if($val->SALES_ENQUIRY_ID>0)
																{
																	?>
																	<br />
																	<span style="color:red">Contract Generated By Sales</span>
																	<?php
																}
																?>
															</th>
															<th>
																<?php
																if($nextStep->USER_ID==$_SESSION['USER_ID'] || $_SESSION['IS_ADMIN']=='Yes')
																{
																	if(($val->CREATED_BY==$_SESSION['USER_ID'] || $_SESSION['IS_ADMIN']=='Yes'  || $_SESSION['DEPARTMENT_ID']=='4') && ($val->STATUS=="Under-Review" || $val->STATUS=="Draft"))
																	{
																	?>
                                                                        <a class="btn btn-info btn-sm" href="Contract.php?urlstring=<?php echo EncryptURL('action=AddEdit&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS);?>" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
																	<?php
																	}
																	
																	if($val->STATUS=="Under-Review")
																	{
																	?>
                                                                        <a class="btn btn-info btn-sm" href="Contract.php?urlstring=<?php echo EncryptURL('action=AddEditReviewApprove&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS.'&intNextContractMatrixId='.$nextStep->CONTRACT_MATRIX_ID);?>" title="Review"><i class="fa-regular fa-eye"></i></a>
																	<?php
																	}
																	if($val->STATUS=="Approved" && ($dayleft>0 && $dayleft<120))
																	{
																	?>
                                                                        <a class="btn btn-info btn-sm" href="Contract.php?urlstring=<?php echo EncryptURL('action=AddEdit&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS.'&flag=Extend');?>" title="Extend"><i class="fa-solid fa-pen-to-square"></i></a>
																	<?php
																	}
																	?>
																	<?php
																}
																?>
                                                                <a class="btn btn-info btn-sm" href="Contract.php?urlstring=<?php echo EncryptURL('action=History&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS);?>" title="History"><i class="fa-solid fa-clock-rotate-left"></i></a>
																
																
																
															</th>
														</tr>	
													<?php
													}
												}
											}
										  ?>
										</table>
									</div>
								</div>
							</div>
						</section>
					</aside>
				</div>
			</div>
		<?php
		// echo '<pre>'; print_r($arrMasterData);
		}
		elseif($action=='AddEdit')
		{
			
			//echo '<pre>'; print_r($paramArray); 
			
			
			
			$intContractId=$paramArray['intContractId'];
			$flag=$paramArray['flag'];
			$intDivisionId=$paramArray['intDivisionId'];
			$intNatureOfContractId=$paramArray['intNatureOfContractId'];
			$strContractType=$paramArray['strContractFor'];
			$intEnquirySalesId=$paramArray['intEnquirySalesId'];
			
			if($intContractId!='')
			{
				$is_disable="disabled";
				$arrSrchCont=array('intContractId'=>$intContractId);
				$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
			}
			
			$arrSales=array();
			if($intEnquirySalesId!='')
			{
				$arrSearch = array("strEnquiryType"=>'',"intDivisionId"=>'','sales_enquiry_id'=>$intEnquirySalesId,'flag'=>'');
				$arrSalesData=$objSalesManager->GetSalesLeadsData($arrSearch);
				
				$arrSales=$arrSalesData[$intEnquirySalesId][0];
				
			}
			//echo '<pre>'; print_r($arrSalesData);
			?>
			
			<form action="Contract.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intUserId=".$intUserId.'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status'].'&intEnquirySalesId='.$intEnquirySalesId) ?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
            
				<?php
                if($is_disable=='disabled')
                {
                ?>
                    <input type="hidden" name="strContractFor" value="<?php echo $strContractType; ?>">
                    <input type="hidden" name="intDivisionId" value="<?php echo $arrContData[0]->DIVISION; ?>">
                    <input type="hidden" name="intNatureOfContractId" value="<?php echo $arrContData[0]->NATURE_OF_CONTRACT; ?>">
                <?php
                }
                ?>
				<input type="hidden" name="intContractId" value="<?php echo $intContractId; ?>">
				<input type="hidden" name="flag" value="<?php echo $flag; ?>">
				<div class="row">
					
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Customer Contract</h4>
						<div class="heading-line"></div>
					</div>
					
					<!----------------------------Contract Basic Info--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Basic Info</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract For<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractFor" id="strContractFor" onChange="GetDivisionByContractType(this.value),GetCompanyDetailsByContractType(this.value)" class="form-control" required>
                                                            <option value="Customer" <?php if($strContractType=="Customer") echo 'selected'; ?>>Customer</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                        <div id="DivisionDiv">
                                                        <select <?php echo $is_disable;?> name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value),GetMasterMatrixByDivisionId(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
															$arrSerch=array('strContractFor'=>'Customer');
															$arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
                                                            if(ApexCount($arrDivisionData)>0)
                                                            {
                                                                foreach($arrDivisionData as $divi)
                                                                {
                                                                ?>
                                                                <option value="<?php echo $divi->DIVISION_ID; ?>" <?php if($divi->DIVISION_ID==$arrContData[0]->DIVISION) echo 'selected'; ?> <?php if($divi->DIVISION_ID==$arrSales->DIVISION_ID) echo 'selected'; ?>><?php echo $divi->NAME; ?></option>
                                                                <?php
                                                                }
                                                            }
                                                            ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Nature of Contract<span style="color:#FF0000">*</span></label>
                                                        <div id="NatureOfContractDiv">
                                                        <select <?php echo $is_disable;?> name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" required onChange="GetDocumentsByDivisionId('<?php echo $_GET['intDivisionId']; ?>',this.value)">
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($arrContData[0]->DIVISION!='' && $arrContData[0]->DIVISION>0)
                                                            {
                                                                $arrSerch=array('intDivisionId'=>$arrContData[0]->DIVISION);
                                                                $arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
                                                            }
                                                            elseif($arrSales->DIVISION_ID>0)
															{
																$arrSerch=array('intDivisionId'=>$arrSales->DIVISION_ID);
                                                                $arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);

															}
                                                            if(ApexCount($arrNatureOfContractData)>0)
                                                            {
                                                                foreach($arrNatureOfContractData as $nature)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$arrContData[0]->NATURE_OF_CONTRACT) echo 'selected'; ?> <?php if($nature->NATURE_OF_CONTRACT_ID==$arrSales->NATURE_OF_CONTRACT_ID) echo 'selected'; ?>><?php echo $nature->NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Type<span style="color:#FF0000">*</span></label>
                                                        <select name="strContractType" id="strContractType" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="New" <?php if($arrContData[0]->CONTRACT_TYPE=='New') echo 'selected'; ?>>New</option>
                                                            <option value="Renewal" <?php if($arrContData[0]->CONTRACT_TYPE=='Renewal') echo 'selected'; ?>>Renewal</option>
                                                            <option value="Extension" <?php if($arrContData[0]->CONTRACT_TYPE=='Extension') echo 'selected'; ?>>Extension</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php
												$arrSerch=array('strContractFor'=>'Customer');
												$arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSerch);
                                                //echo "<pre>";print_r($arrCompanyData); die;
                                                ?>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Company<span style="color:#FF0000">*</span></label>
                                                        <div id="CompanyDiv">
                                                        <select name="intCompanyId" id="intCompanyId" onChange="CheckAddNewCompany(this.value)" class="form-control custom-search" required>
                                                            <option value="">Select</option>
                                                            <option value="AddNew">Add New</option>
                                                            <?php 
                                                            if(ApexCount($arrCompanyData)>0)
                                                            {
                                                                foreach($arrCompanyData as $comp)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $comp->COMPANY_ID; ?>" <?php if($comp->COMPANY_ID==$arrContData[0]->COMPANY_ID) echo 'selected'; ?> <?php if($comp->COMPANY_NAME==$arrSales->COMPANY_NAME) echo 'selected'; ?>><?php echo $comp->COMPANY_NAME; ?></option> 
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Service Given To<span style="color:#FF0000">*</span></label>
                                                        <input type="text" onKeyPress="checkSpecialChar('strServiceGivenToName')" name="strServiceGivenToName" id="strServiceGivenToName" class="form-control" required value="<?php echo $arrContData[0]->CONTRACT_GIVEN_TO; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Name<span style="color:#FF0000">*</span></label>
                                                        <input type="text" onKeyPress="checkSpecialChar('strContactPersonName')" name="strContactPersonName" id="strContactPersonName" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_NAME; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Email<span style="color:#FF0000">*</span></label>
                                                        <input type="email" onKeyPress="checkSpecialChar('strContactPersonEmail')" name="strContactPersonEmail" id="strContactPersonEmail" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_EMAIL; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Mobile #<span style="color:#FF0000">*</span></label>
                                                        <input maxlength="10" type="text" onKeyPress="return isNumberKey(event);" name="strContactPersonMobile" id="strContactPersonMobile" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_PHONE; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
					<!----------------------------Customer Company Details--------------------------->
                    <div id="CustomerInfoDiv" style="display:none">
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Customer Company Details</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                    	<?php
															$arrSrch=array('strType'=>'Customer');
															$arrCust=$objMasterManager->GetCompanyDetailsFromRowBySearch($arrSrch);
														?>
                                                        <label for="Objective">Company Name<span style="color:#FF0000">*</span></label>
                                                        <select name="strCompanyName" id="strCompanyName" class="form-control custom-search" >
                                                        	<option value="">Select</option>
                                                            <?php
															foreach($arrCust as $cust)
															{
															?>
                                                                <option value="<?php echo $cust->CUSTOMER_NAME;?>"><?php echo $cust->CUSTOMER_NAME." (".$cust->CUSTOMER_CODE.")"; ?></option>
                                                            <?php	
															}
															?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Company Code</label>
                                                        <input type="text" onKeyPress="checkSpecialChar('strCompanyCode')" name="strCompanyCode" id="strCompanyCode" class="form-control" value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Website</label>
                                                        <input type="text" onKeyPress="checkSpecialChar('strCompanyWebsite')" name="strCompanyWebsite" id="strCompanyWebsite" class="form-control"  value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Type<span style="color:#FF0000">*</span></label>
                                                        <input type="text" readonly onKeyPress="checkSpecialChar('strCompanyType')" name="strCompanyType" id="strCompanyType" class="form-control"  value="Customer"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Address</label>
                                                        <input type="text" onKeyPress="checkSpecialChar('strCompanyAddress')" name="strCompanyAddress" id="strCompanyAddress" class="form-control" value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Email Id</label>
                                                        <input type="email" onKeyPress="checkSpecialChar('strCompanyEmail')" name="strCompanyEmail" id="strCompanyEmail" class="form-control" value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contact #</label>
                                                        <input type="text" maxlength="10" onKeyPress="return isNumberKey(event)" name="strCompanyPhone" id="strCompanyPhone" class="form-control" value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Pincode<span style="color:#FF0000">*</span></label>
                                                        <input maxlength="6" type="text" onKeyPress="return isNumberKey(event)" onKeyUp="GetDetailsByPincode(this.value)" name="strPincode" id="strPincode" class="form-control" value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Country<span style="color:#FF0000">*</span></label>
                                                        <input type="text" readonly onKeyPress="checkSpecialChar('strCountry')" name="strCountry" id="strCountry" class="form-control"  value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">State<span style="color:#FF0000">*</span></label>
                                                        <input type="text" readonly onKeyPress="checkSpecialChar('strState')" name="strState" id="strState" class="form-control"  value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">District<span style="color:#FF0000">*</span></label>
                                                        <input type="text" readonly onKeyPress="checkSpecialChar('strDistrict')" name="strDistrict" id="strDistrict" class="form-control"  value=""/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Locality</label>
                                                        <input type="text" onKeyPress="checkSpecialChar('strLocality')" name="strLocality" id="strLocality" class="form-control" value=""/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                    </div>
					<!----------------------------Customer Contract Details--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <aside class="db-info-block">
                            <section class="db-info-title">
                                <div style="min-height:150px;">
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="3">Customer Contract Details</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div class="row">
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">SUN account Code<span style="color:#FF0000">*</span></label>
                                                    <input type="text" onKeyPress="checkSpecialChar('strSUNAccNo')" name="strSUNAccNo" id="strSUNAccNo" class="form-control" required value="<?php echo $arrContData[0]->SUN_ACCOUNT_CODE; ?>"/>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Contract Summary<span style="color:#FF0000">*</span></label>
                                                    <input type="text" onKeyPress="checkSpecialChar('strContractSumm')" name="strContractSumm" id="strContractSumm" class="form-control" required value="<?php echo $arrContData[0]->SUMMARY; ?>"/>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Start Date<span style="color:#FF0000">*</span></label>
                                                    <input type="date" name="strContractStartDate" id="strContractStartDate" class="form-control" required value="<?php echo $arrContData[0]->START_DATE; ?>"/>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">End Date<span style="color:#FF0000">*</span></label>
                                                    <input type="date" name="strContractEndDate" id="strContractEndDate" class="form-control" required value="<?php echo $arrContData[0]->END_DATE; ?>"/>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Auto Renewal<span style="color:#FF0000">*</span></label>
                                                    <select name="strAutoRenewal" id="strAutoRenewal" class="form-control" required>
                                                        <option value="No" <?php if($arrContData[0]->RENEWAL_TYPE=="No") echo 'selected'; ?>>No</option>
                                                        <option value="Yes" <?php if($arrContData[0]->RENEWAL_TYPE=="Yes") echo 'selected'; ?>>Yes</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Value of Contract/ Annum<span style="color:#FF0000">*</span></label>
                                                    <input type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractValue" id="strAutoContractValue" class="form-control" required value="<?php echo $arrContData[0]->VALUE_PER_ANUM; ?>"/>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Total Contract Value<span style="color:#FF0000">*</span></label>
                                                    <input type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractTotValue" id="strAutoContractTotValue" class="form-control" required value="<?php echo $arrContData[0]->TOTAL_CONTRACT_VALUE; ?>"/>
                                                </div>
                                            </div>
                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Margin<span style="color:#FF0000">*</span></label>
                                                    <input type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractMargin" id="strAutoContractMargin" class="form-control" required value="<?php echo $arrContData[0]->MARGIN; ?>"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
					<!----------------------------Documents Details--------------------------->
                    <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <aside class="db-info-block">
                            <section class="db-info-title">
                                <div style="min-height:150px;">
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="3">Document Details</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                    	<div id="DocumentsDiv">
                                            <div class="div-table">
                                                <!-- Table Header -->
                                                <div class="table-row">
                                                    <div class="table-header">Document</div>
                                                    <div class="table-header">File<span style="color:#FF0000">*</span></div>
                                                </div>
                                                <?php
                                                $arrSrchDoc=array('intDivisionId'=>$intDivisionId,'intNatureOfContractId'=>$intNatureOfContractId,
                                                'intContractId'=>$intContractId,'flag'=>'EditView');
                                                $arrDocCat=$objMasterManager->GetDocumentCategoryDataBySearch($arrSrchDoc);
                                                
                                                //echo "<pre>";print_r($arrDocCat); die;
												if (ApexCount($arrDocCat['Category']) > 0) 
												{
													foreach ($arrDocCat['Category'] as $docCat) 
													{
														$docData = $arrDocCat['Document'][$docCat->DOCUMENT_CATEGORY_ID];
												
														$filePath = CONTRACT_DOCS . $docData->CONTRACT_ID . '_' . $docData->DOCUMENT_ID . '.' . $docData->DOCUMENT_FILE_EXT;
														?>
														<input type="hidden" name="arrDocCatIds[]" value="<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>">
														<input type="hidden" name="intDocumentId_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" value="<?php echo $docData->DOCUMENT_ID; ?>">
														<div class="table-row">
															<div class="table-cell"><?php echo $docCat->DOCUMENT_NAME; ?></div>
															<div class="table-cell form-inline">
																<div class="form-group">
																	<input style="width:250px" type="file" name="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" id="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" class="form-control file-input" <?php echo (is_file($filePath) && file_exists($filePath)) ? '' : 'required'; ?> />
																	<?php if (is_file($filePath) && file_exists($filePath)) 
																	{
																	?>
																		<a style="margin-left:5%" title="View" class="btn btn-info btn-xs" target="_blank" href="<?php echo $filePath; ?>"><i class="fa-solid fa-eye"></i></a>
																	<?php 
																	}
																	?>
																</div>
															</div>
														</div>
													<?php
													}
												}
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
					<!----------------------------Matrix Details--------------------------->
                    <?php
					if($intContractId=='' || $flag=="Extend" || $intEnquirySalesId>0) 
					{
					?>
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Customer Contract Matrix</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div id="MatrixDiv">
                                        <?php
										if($arrContData[0]->DIVISION!='' && $arrContData[0]->DIVISION>0)
										{
											$arrSearch=array('intDivisionId'=>$_GET['intDivisionId']);
											$arrDivision=$objMasterManager->GetMatrixDataBySearch($arrSearch);
										}
										elseif($arrSales->DIVISION_ID>0)
										{
											$arrSearch=array('intDivisionId'=>$arrSales->DIVISION_ID);
											$arrDivision=$objMasterManager->GetMatrixDataBySearch($arrSearch);
										}
										//echo "<pre>"; print_r($_GET);
										//echo "<pre>"; print_r($arrDivision);
										if(ApexCount($arrDivision)>0)
										{
											$indexCount=0;
											foreach($arrDivision as $divi)
											{
												if($divi->MASTER_MATRIX_ID=='' || $divi->MASTER_MATRIX_ID==NULL)
												continue;
												
												$indexCount++;
												?>
												<input type="hidden" name="matrixCount" value="<?php echo $indexCount;?>">
												<input type="hidden" value="<?php echo $divi->MASTER_MATRIX_ID; ?>" name="intMatrixId_<?php echo $indexCount;?>">
												<div class="row">
													<div class="colo-md-1 col-sm-1">
														<div class="form-group has-feedback">
															<label for="Objective">Order #</label>
															<input type="text" maxlength="2" readonly onKeyPress="return isNumberKey(event)" name="strOrder_<?php echo $indexCount;?>" id="strOrder_<?php echo $indexCount;?>" value="<?php echo $divi->ORDER_NO; ?>" class="form-control">
														</div>
										
													</div>
													<div class="colo-md-2 col-sm-2">
														<div class="form-group has-feedback">
															<label for="Objective">Role</label>
															<select name="intRoles_<?php echo $indexCount;?>" disabled id="intRoles_<?php echo $indexCount;?>" class="form-control" required>
																<option value="">Select</option>
																<?php 
																if(ApexCount($roles)>0)
																{
																	foreach($roles as $intRoleID=>$role)
																	{
																		?>
																		<option value="<?php echo $intRoleID; ?>" <?php if($intRoleID==$divi->ROLE) echo 'selected'; ?>><?php echo $role; ?></option>
																		<?php
																	}
																}
																?>
															</select>
															<input type="hidden" name="intRole_<?php echo $indexCount;?>" value="<?php echo $divi->ROLE; ?>">
														</div>
													</div>
													<div class="colo-md-3 col-sm-3">
														<div class="form-group has-feedback">
															<label for="Objective">Department</label>
															<select name="intDepartmentIds_<?php echo $indexCount;?>" disabled id="intDepartmentIds_<?php echo $indexCount;?>" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv<?php echo $indexCount;?>','<?php echo $indexCount;?>')" required>
																<option value="">Select</option>
																<?php 
																$arrSearch=array();
																$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
																
																if(ApexCount($arrDeptData)>0)
																{
																	foreach($arrDeptData as $dept)
																	{
																		?>
																		<option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$divi->DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
																		<?php
																	}
																}
																?>
															</select>
															<input type="hidden" name="intDepartmentId_<?php echo $indexCount;?>" value="<?php echo $divi->DEPARTMENT_ID; ?>">
														</div>
													</div>
													<div class="colo-md-6 col-sm-6" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
														<div class="form-group has-feedback">
															<label for="Objective">Users<span style="color:#FF0000">*</span></label><br>
															<div id="usersDiv<?php echo $indexCount;?>">
																<?php
																$arrSerch=array('intDeptId'=>$divi->DEPARTMENT_ID,'flag'=>'List');
																$arrUsersData=	$objMasterManager->GetUserDataBySearch($arrSerch);
																if(ApexCount($arrUsersData)>0)
																{
																	foreach($arrUsersData as $user)
																	{
																		$arrUsersList=explode(',',$divi->RESPONSIBLE_PERSON_IDS);
																	?>
																		<input type="checkbox" name="arrUsers_<?php echo $indexCount; ?>[]" id="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>" <?php if(in_array($user->USER_ID,$arrUsersList)) echo "checked"; elseif($user->USER_ID==$intUserId) echo 'checked'; ?> value="<?php echo $user->USER_ID;?>" >
																		<label for="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>"><?php echo $user->USER_NAME.'('.$user->DESIGNATION.')';?>&nbsp;&nbsp;</label>
																	<?php
																	}
																}
																else
																{
																	echo "<font color='#FF0004'>Users Not Found..!! Please Add Users.</font>";
																}
																?>
															</div>
														</div>
													</div>
												</div>
												<?php
											}
											if($indexCount==0)
											{
											?>
											<span style="color:#FF0004">Matrix is not configured. please configured the matrix for selected division.</span>
											<?php
										}
									}
									else
									{
									?>
										<span style="color:#FF0004">Matrix is not configured. please configured the matrix for selected division.</span>
									<?php
									}
										?>
                                        </div>
									</div>
								</div>
							</section>
						</aside>
					</div>
					<?php
					}
					if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
					{
					?>	
					<div class="colo-md-12 col-sm-12">
						<p style="float:right">
							<?php
                            if($intContractId=='')
                            {
                            ?>
                            <button type="submit" name="submitBtn" value="Draft" class="btn btn-info btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')" >Save Draft</button>
                            <?php
							}
							?>
                            <button type="submit" name="submitBtn" value="Submit" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')" >Continue</button>
                            <button type="reset" class="btn btn-reset btn-xs" onClick="javascript:return confirm('Are you sure you want to reset It?\n Click OK to Continue, Cancel to Stop')">Reset</button>
                            <button type="button" class="btn btn-cancel btn-xs" onClick="javascript:return confirm('Are you sure you want to back It?\n Click OK to Continue, Cancel to Stop'),history.back(-1)" >Back</button>
						</p>	
					</div>
					<?php
					}
					?>
				</div>	
			</form>
			<script src="../../js/func_ajax.js"></script>
			<script>
			
				document.querySelectorAll(".file-input").forEach(input => {
					input.addEventListener("change", function(event) {
						let file = event.target.files[0];
						if (file) {
							let fileName = file.name;
							let invalidChars = /[^a-zA-Z0-9_. ]/g; // Allows letters, numbers, underscores, dots, and spaces
				
							if (invalidChars.test(fileName)) {
								alert("File name contains special characters. Please rename the file using only letters, numbers, underscores (_), or dots (.) and try again.");
								event.target.value = ""; // Reset file input
							}
						}
					});
				});
			
			    function GetDivisionByContractType(value)
				{
					callAjax("DivisionDiv","../Ajax/getDivisionByContractType.php",{
					params:"strContractFor="+value,
					meth:"get",
					async:true,
					startfunc:"s_function('DivisionDiv')",
					endfunc:"e_function('DivisionDiv')",
					errorfunc:"ajaxerror()" }
					);
					
					document.getElementById('strCompanyType').value=value;
				}
			    function GetCompanyDetailsByContractType(value)
				{
					callAjax("CompanyDiv","../Ajax/getCompanyDetailsByContractType.php",{
					params:"strContractFor="+value,
					meth:"get",
					async:true,
					startfunc:"s_function('CompanyDiv')",
					endfunc:"e_function('CompanyDiv')",
					errorfunc:"ajaxerror()" }
					);
				}
			    function GetNatureOfContractByDivisionId(value)
				{
					callAjax("NatureOfContractDiv","../Ajax/getNatureOfContractByDivisionId.php",{
					params:"intDivisionId="+value,
					meth:"get",
					async:true,
					startfunc:"s_function('NatureOfContractDiv')",
					endfunc:"e_function('NatureOfContractDiv')",
					errorfunc:"ajaxerror()" }
					);
				}
			    function GetDocumentsByDivisionId(value,intNatureOfContract)
				{
					if(value=="")
					{
						value=document.getElementById('intDivisionId').value;
					}
					callAjax("DocumentsDiv","../Ajax/getDocumentsByDivisionId.php",{
					params:"intDivisionId="+value+"&intNatureOfContractId="+intNatureOfContract,
					meth:"get",
					async:true,
					startfunc:"s_function('DocumentsDiv')",
					endfunc:"e_function('DocumentsDiv')",
					errorfunc:"ajaxerror()" }
					);
				}
			    function GetMasterMatrixByDivisionId(value)
				{
					callAjax("MatrixDiv","../Ajax/getMasterMatrixByDivisionId.php",{
					params:"intDivisionId="+value,
					meth:"get",
					async:true,
					startfunc:"s_function('MatrixDiv')",
					endfunc:"e_function('MatrixDiv')",
					errorfunc:"ajaxerror()" }
					);
				}
				function CheckAddNewCompany(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('CustomerInfoDiv').style.display="block";
					}
					else
					{
						document.getElementById('CustomerInfoDiv').style.display="none";
					}
				}
				
				function GetDetailsByPincode(pincode) 
				{
					var length=pincode.length;
					if(length>=5)
					{
						//alert(length+"=>"+pincode);
						$.ajax({
							url:"https://api.postalpincode.in/pincode/"+pincode,
							method:"GET",
							dataType:"json",
							data: "",
							mimeType: 'multipart/form-data',
							contentType: false,
							cache: false,
							processData: false,
							success: function(data) 
							{
								//alert(data);
								//console.log(data[0].PostOffice);
								document.getElementById('strCountry').value=data[0].PostOffice[0].Country;
								document.getElementById('strState').value=data[0].PostOffice[0].State;
								document.getElementById('strDistrict').value=data[0].PostOffice[0].District;
							},
						});
					}
				}
				
				</script>
			<?php
		}
		elseif($action=='AddEditContinue')
		{
			
			$is_disable="disabled";
			
			$intContractId=$paramArray['intContractId'];
			$intDivisionId=$paramArray['intDivisionId'];
			$intNatureOfContractId=$paramArray['intNatureOfContractId'];
			$strContractType=$paramArray['strContractFor'];
			
			$arrSrchCont=array('intContractId'=>$intContractId);
			$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
			
			$arrSrch=array('strContractType'=>$paramArray['strContractFor']);
			$arrInputFieldsData=$objMasterManager->GetInputFieldsData($arrSrch);
			$arrInputFields=$arrInputFieldsData[$paramArray['strContractFor']];
			
			$arrInputDetails=json_decode($arrContData[0]->INPUT_FIELDS_VALUE);
			
			$arrInputs=array();
			foreach($arrInputDetails as $data)
			{
				$arrInputs[$data->intInputFieldId]=$data;
			}
			//echo '<pre>'; print_r($arrContData);
			//echo '<pre>'; print_r($arrInputFields);
			?>
			
			<form action="Contract.php?urlstring=<?php echo EncryptURL("action=UpdateInputFields") ?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<input type="hidden" name="intContractId" value="<?php echo $intContractId; ?>">
				<input type="hidden" name="intDivisionId" value="<?php echo $intDivisionId; ?>">
				<input type="hidden" name="intNatureOfContractId" value="<?php echo $intNatureOfContractId; ?>">
				<input type="hidden" name="strContractType" value="<?php echo $strContractType; ?>">
				<div class="row">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Contract</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------Master  Information--------------------------->
                    <div>
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Basic Info</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract For<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractFor" id="strContractFor" onChange="GetDivisionByContractType(this.value),GetCompanyDetailsByContractType(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="Customer" <?php if($strContractType=="Customer") echo 'selected'; ?>>Customer</option>
                                                            <option value="Vendor" <?php if($strContractType=="Vendor") echo 'selected'; ?>>Vendor</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                        <div id="DivisionDiv">
                                                        <select <?php echo $is_disable;?> name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value),GetMasterMatrixByDivisionId(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($strContractType!='')
                                                            {
                                                                $arrSerch=array('strContractFor'=>$strContractType);
                                                                $arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
                                                            }
                                                            
                                                            if(ApexCount($arrDivisionData)>0)
                                                            {
                                                                foreach($arrDivisionData as $divi)
                                                                {
                                                                ?>
                                                                <option value="<?php echo $divi->DIVISION_ID; ?>" <?php if($divi->DIVISION_ID==$arrContData[0]->DIVISION) echo 'selected'; ?>><?php echo $divi->NAME; ?></option>
                                                                <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Nature of Contract<span style="color:#FF0000">*</span></label>
                                                        <div id="NatureOfContractDiv">
                                                        <select <?php echo $is_disable;?> name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($arrContData[0]->DIVISION!='' && $arrContData[0]->DIVISION>0)
                                                            {
                                                                $arrSerch=array('intDivisionId'=>$arrContData[0]->DIVISION);
                                                                $arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
                                                            }
                                                            
                                                            if(ApexCount($arrNatureOfContractData)>0)
                                                            {
                                                                foreach($arrNatureOfContractData as $nature)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$arrContData[0]->NATURE_OF_CONTRACT) echo 'selected'; ?>><?php echo $nature->NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Type<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractType" id="strContractType" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="New" <?php if($divi->CONTRACT_TYPE=='New') echo 'selected'; ?>>New</option>
                                                            <option value="Renewal" <?php if($divi->CONTRACT_TYPE=='Renewal') echo 'selected'; ?>>Renewal</option>
                                                            <option value="Extension" <?php if($divi->CONTRACT_TYPE=='Extension') echo 'selected'; ?>>Extension</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php
                                                $arrSearch=array();
                                                $arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSearch);
                                                
                                                //echo "<pre>";print_r($arrCompanyData); die;
                                                ?>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Company<span style="color:#FF0000">*</span></label>
                                                        <div id="CompanyDiv">
                                                        <select <?php echo $is_disable;?> name="intCompanyId" id="intCompanyId" onChange="CheckAddNewCompany(this.value)" class="form-control custom-search" required>
                                                            <option value="">Select</option>
                                                            <option value="AddNew">Add New</option>
                                                            <?php 
                                                            if(ApexCount($arrCompanyData)>0)
                                                            {
                                                                foreach($arrCompanyData as $comp)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $comp->COMPANY_ID; ?>" <?php if($comp->COMPANY_ID==$arrContData[0]->COMPANY_ID) echo 'selected'; ?>><?php echo $comp->COMPANY_NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Name<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="checkSpecialChar('user_name')" name="strContactPersonName" id="strContactPersonName" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_NAME; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Email<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="email" onKeyPress="checkSpecialChar('user_name')" name="strContactPersonEmail" id="strContactPersonEmail" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_EMAIL; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Mobile #<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> maxlength="10" type="text" onKeyPress="return isNumberKey(event);" name="strContactPersonMobile" id="strContactPersonMobile" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_PHONE; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Details</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">SUN account Code<span style="color:#FF0000">*</span></label>
                                                        <input type="text" <?php echo $is_disable;?> onKeyPress="checkSpecialChar('strSUNAccNo')" name="strSUNAccNo" id="strSUNAccNo" class="form-control" required value="<?php echo $arrContData[0]->SUN_ACCOUNT_CODE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Summary<span style="color:#FF0000">*</span></label>
                                                        <input type="text" <?php echo $is_disable;?> onKeyPress="checkSpecialChar('strContractSumm')" name="strContractSumm" id="strContractSumm" class="form-control" required value="<?php echo $arrContData[0]->SUMMARY; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Start Date<span style="color:#FF0000">*</span></label>
                                                        <input type="date" <?php echo $is_disable;?> name="strContractStartDate" id="strContractStartDate" class="form-control" required value="<?php echo $arrContData[0]->START_DATE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">End Date<span style="color:#FF0000">*</span></label>
                                                        <input type="date" <?php echo $is_disable;?> name="strContractEndDate" id="strContractEndDate" class="form-control" required value="<?php echo $arrContData[0]->END_DATE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Auto Renewal<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strAutoRenewal" id="strAutoRenewal" class="form-control" required>
                                                            <option value="No" <?php if($arrContData[0]->RENEWAL_TYPE=="No") echo 'selected'; ?>>No</option>
                                                            <option value="Yes" <?php if($arrContData[0]->RENEWAL_TYPE=="Yes") echo 'selected'; ?>>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Value of Contract/ Annum<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractValue" id="strAutoContractValue" class="form-control" required value="<?php echo $arrContData[0]->VALUE_PER_ANUM; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Total Contract Value<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractTotValue" id="strAutoContractTotValue" class="form-control" required value="<?php echo $arrContData[0]->TOTAL_CONTRACT_VALUE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Margin<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractMargin" id="strAutoContractMargin" class="form-control" required value="<?php echo $arrContData[0]->MARGIN; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                    </div>
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Check Lists</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="row">
                                            <div class="colo-md-6 col-sm-6">
                                                <label for="Objective"><span style="font-weight:700">Name</span></label>
                                            </div>
                                            <div class="colo-md-1 col-sm-1">
                                                <label for="Objective"><span style="font-weight:700">Yes/No</span></label>
                                            </div>
                                            <div class="colo-md-5 col-sm-5">
                                                <label for="Objective"><span style="font-weight:700">Comment</span></label>
                                            </div>
                                        </div>
                                    	<?php
										if(ApexCount($arrInputFields)>0)
										{ 
											$i=1;
											foreach($arrInputFields as $field)
											{
												$data=$arrInputs[$field->INPUT_FIELDS_ID];
											?>
                                            <input type="hidden" name="intInputFieldId[]" value="<?php echo $field->INPUT_FIELDS_ID;?>">
                                            <div class="row">
												<div class="colo-md-6 col-sm-6">
                                                    <label for="Objective"><?php echo $i++;?>.</label>
                                                    <label for="Objective"><?php echo  $field->FIELD_NAME;?></label>
												</div>
												<div class="colo-md-1 col-sm-1">
                                                    <select name="strInputCheck_<?php echo $field->INPUT_FIELDS_ID;?>" id="strInputCheck_<?php echo $field->INPUT_FIELDS_ID;?>" class="form-control" required>
                                                        <option value="Yes" <?php if($data->strChecKInput=="Yes") echo "selected"; ?>>Yes</option>
                                                        <option value="No" <?php if($data->strChecKInput=="No") echo "selected"; ?>>No</option>
                                                    </select>
												</div>
												<div class="colo-md-5 col-sm-5">
                                                    <textarea style="width:100%" name="strInputRemarks_<?php echo $field->INPUT_FIELDS_ID;?>" id="strInputRemarks_<?php echo $field->INPUT_FIELDS_ID;?>" placeholder=""><?php echo $data->strInputRemarks; ?></textarea>
												</div>
											</div>
											<?php
											}
										}
										?>
									</div>
								</div>
							</section>
						</aside>
					</div>
					<?php
					if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
					{
					?>	
					<div class="colo-md-12 col-sm-12">
						<p style="float:right">
                            <button type="submit" value="Submit" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')">Submit</button>
                            <button type="reset" class="btn btn-reset btn-xs" onClick="javascript:return confirm('Are you sure you want to reset It?\n Click OK to Continue, Cancel to Stop')">Reset</button>
                            <button type="button" class="btn btn-cancel btn-xs" onClick="javascript:return confirm('Are you sure you want to back It?\n Click OK to Continue, Cancel to Stop'),history.back(-1)" >Back</button>
						</p>	
					</div>
					<?php
					}
					?>
				</div>	
			</form>
			<?php
		}
		elseif($action=='AddEditReviewApprove')
		{
			
			$is_disable="disabled";
			
			$intContractId=$paramArray['intContractId'];
			$intDivisionId=$paramArray['intDivisionId'];
			$intNatureOfContractId=$paramArray['intNatureOfContractId'];
			$strContractType=$paramArray['strContractFor'];
			$intContractMatrixId=$paramArray['intNextContractMatrixId'];
			
			
			$arrSrchCont=array('intContractId'=>$intContractId);
			$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
			$arrConversation=$objCRMManager->GetContractConverstionDetails($arrSrchCont);
			
			$arrSrch=array('strContractType'=>$paramArray['strContractFor']);
			$arrInputFieldsData=$objMasterManager->GetInputFieldsData($arrSrch);
			
			$arrInputFields=$arrInputFieldsData[$paramArray['strContractFor']];
			$arrInputDetails=json_decode($arrContData[0]->INPUT_FIELDS_VALUE);
			
			$arrInputs=array();
			foreach($arrInputDetails as $data)
			{
				$arrInputs[$data->intInputFieldId]=$data;
			}
			//echo '<pre>'; print_r($arrInputs);
			//echo '<pre>'; print_r($paramArray); die;
			?>
			<form action="Contract.php?urlstring=<?php echo EncryptURL("action=UpdateReviewApprove") ?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<input type="hidden" name="intContractId" value="<?php echo $intContractId; ?>">
				<input type="hidden" name="intDivisionId" value="<?php echo $intDivisionId; ?>">
				<input type="hidden" name="intNatureOfContractId" value="<?php echo $intNatureOfContractId; ?>">
				<input type="hidden" name="strContractType" value="<?php echo $strContractType; ?>">
				<input type="hidden" name="intContractMatrixId" value="<?php echo $intContractMatrixId; ?>">
				<div class="row">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Contract</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------Master  Information--------------------------->
                    <div>
                        <!---------------------Basic Details--------------------->
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Basic Info</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract For<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractFor" id="strContractFor" onChange="GetDivisionByContractType(this.value),GetCompanyDetailsByContractType(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="Customer" <?php if($strContractType=="Customer") echo 'selected'; ?>>Customer</option>
                                                            <option value="Vendor" <?php if($strContractType=="Vendor") echo 'selected'; ?>>Vendor</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                        <div id="DivisionDiv">
                                                        <select <?php echo $is_disable;?> name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value),GetMasterMatrixByDivisionId(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($strContractType!='')
                                                            {
                                                                $arrSerch=array('strContractFor'=>$strContractType);
                                                                $arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
                                                            }
                                                            
                                                            if(ApexCount($arrDivisionData)>0)
                                                            {
                                                                foreach($arrDivisionData as $divi)
                                                                {
                                                                ?>
                                                                <option value="<?php echo $divi->DIVISION_ID; ?>" <?php if($divi->DIVISION_ID==$arrContData[0]->DIVISION) echo 'selected'; ?>><?php echo $divi->NAME; ?></option>
                                                                <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Nature of Contract<span style="color:#FF0000">*</span></label>
                                                        <div id="NatureOfContractDiv">
                                                        <select <?php echo $is_disable;?> name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($arrContData[0]->DIVISION!='' && $arrContData[0]->DIVISION>0)
                                                            {
                                                                $arrSerch=array('intDivisionId'=>$arrContData[0]->DIVISION);
                                                                $arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
                                                            }
                                                            
                                                            if(ApexCount($arrNatureOfContractData)>0)
                                                            {
                                                                foreach($arrNatureOfContractData as $nature)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$arrContData[0]->NATURE_OF_CONTRACT) echo 'selected'; ?>><?php echo $nature->NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Type<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractType" id="strContractType" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="New" <?php if($arrContData[0]->CONTRACT_TYPE=='New') echo 'selected'; ?>>New</option>
                                                            <option value="Renewal" <?php if($arrContData[0]->CONTRACT_TYPE=='Renewal') echo 'selected'; ?>>Renewal</option>
                                                            <option value="Extension" <?php if($arrContData[0]->CONTRACT_TYPE=='Extension') echo 'selected'; ?>>Extension</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php
                                                $arrSearch=array();
                                                $arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSearch);
                                                
                                                //echo "<pre>";print_r($arrCompanyData); die;
                                                ?>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Company<span style="color:#FF0000">*</span></label>
                                                        <div id="CompanyDiv">
                                                        <select <?php echo $is_disable;?> name="intCompanyId" id="intCompanyId" onChange="CheckAddNewCompany(this.value)" class="form-control custom-search" required>
                                                            <option value="">Select</option>
                                                            <option value="AddNew">Add New</option>
                                                            <?php 
                                                            if(ApexCount($arrCompanyData)>0)
                                                            {
                                                                foreach($arrCompanyData as $comp)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $comp->COMPANY_ID; ?>" <?php if($comp->COMPANY_ID==$arrContData[0]->COMPANY_ID) echo 'selected'; ?>><?php echo $comp->COMPANY_NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Service Given To<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="checkSpecialChar('strServiceGivenToName')" name="strServiceGivenToName" id="strServiceGivenToName" class="form-control" required value="<?php echo $arrContData[0]->CONTRACT_GIVEN_TO; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Name<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="checkSpecialChar('user_name')" name="strContactPersonName" id="strContactPersonName" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_NAME; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Email<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="email" onKeyPress="checkSpecialChar('user_name')" name="strContactPersonEmail" id="strContactPersonEmail" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_EMAIL; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Mobile #<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> maxlength="10" type="text" onKeyPress="return isNumberKey(event);" name="strContactPersonMobile" id="strContactPersonMobile" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_PHONE; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                        <!---------------------Contract Details--------------------->
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Details</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">SUN account Code<span style="color:#FF0000">*</span></label>
                                                        <input type="text" <?php echo $is_disable;?> onKeyPress="checkSpecialChar('strSUNAccNo')" name="strSUNAccNo" id="strSUNAccNo" class="form-control" required value="<?php echo $arrContData[0]->SUN_ACCOUNT_CODE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Summary<span style="color:#FF0000">*</span></label>
                                                        <input type="text" <?php echo $is_disable;?> onKeyPress="checkSpecialChar('strContractSumm')" name="strContractSumm" id="strContractSumm" class="form-control" required value="<?php echo $arrContData[0]->SUMMARY; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Start Date<span style="color:#FF0000">*</span></label>
                                                        <input type="date" <?php echo $is_disable;?> name="strContractStartDate" id="strContractStartDate" class="form-control" required value="<?php echo $arrContData[0]->START_DATE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">End Date<span style="color:#FF0000">*</span></label>
                                                        <input type="date" <?php echo $is_disable;?> name="strContractEndDate" id="strContractEndDate" class="form-control" required value="<?php echo $arrContData[0]->END_DATE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Auto Renewal<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strAutoRenewal" id="strAutoRenewal" class="form-control" required>
                                                            <option value="No" <?php if($arrContData[0]->RENEWAL_TYPE=="No") echo 'selected'; ?>>No</option>
                                                            <option value="Yes" <?php if($arrContData[0]->RENEWAL_TYPE=="Yes") echo 'selected'; ?>>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Value of Contract/ Annum<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractValue" id="strAutoContractValue" class="form-control" required value="<?php echo $arrContData[0]->VALUE_PER_ANUM; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Total Contract Value<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractTotValue" id="strAutoContractTotValue" class="form-control" required value="<?php echo $arrContData[0]->TOTAL_CONTRACT_VALUE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Margin<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractMargin" id="strAutoContractMargin" class="form-control" required value="<?php echo $arrContData[0]->MARGIN; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                    </div>
                    <!---------------------Check List Details--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Check Lists</font></h4>
									</div>
                                    <span class="display-heading-right">
                                        <a style="width:80px;"id="CheckList" class="btn btn-info btn-sm" data-toggle="collapse" href="#CheckListDiv" role="button" aria-expanded="false" aria-controls="CheckListDiv"><i class="fa-solid fa-angle-down"></i> Expend</a>
                                    </span>
									<div class="box-body db-padding-5">
                                    	<div class="collapse multi-collapse" id="CheckListDiv">
											<?php
                                            if(ApexCount($arrInputFields)>0)
                                            { 
                                                $i=1;
                                                foreach($arrInputFields as $field)
                                                {
                                                    $data=$arrInputs[$field->INPUT_FIELDS_ID];
                                                ?>
                                                <input type="hidden" name="intInputFieldId[]" value="<?php echo $field->INPUT_FIELDS_ID;?>">
                                                <div class="row">
                                                    <div class="colo-md-6 col-sm-6">
                                                        <label for="Objective"><?php echo $i++;?>.</label>
                                                        <label for="Objective"><?php echo  $field->FIELD_NAME;?></label>
                                                    </div>
                                                    <div class="colo-md-1 col-sm-1">
                                                        <select disabled name="strInputCheck_<?php echo $field->INPUT_FIELDS_ID;?>" id="strInputCheck_<?php echo $field->INPUT_FIELDS_ID;?>" class="form-control" required>
                                                            <option value="Yes" <?php if($data->strChecKInput=="Yes") echo "selected"; ?>>Yes</option>
                                                            <option value="No" <?php if($data->strChecKInput=="No") echo "selected"; ?>>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="colo-md-5 col-sm-5">
                                                        <textarea disabled style="width:100%" name="strInputRemarks_<?php echo $field->INPUT_FIELDS_ID;?>" id="strInputRemarks_<?php echo $field->INPUT_FIELDS_ID;?>" placeholder=""><?php echo $data->strInputRemarks; ?></textarea>
                                                    </div>
                                                </div>
                                                <?php
                                                }
                                            }
                                            ?>
                                        </div>
									</div>
								</div>
							</section>
						</aside>
					</div>
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
                    <script>
                    $(document).ready(function(){
                      $("#CheckListDiv").on("hide.bs.collapse", function(){
                        $("#CheckList").html('<i class="fa-solid fa-angle-up"></i> Expend');
                      });
                      $("#CheckListDiv").on("show.bs.collapse", function(){
                        $("#CheckList").html('<i class="fa-solid fa-angle-down"></i> Collapse');
                      });
                    });
                    </script>
                    <!---------------------Document Details--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Document Details</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="div-table">
                                            <!-- Table Header -->
                                            <div class="table-row">
                                                <div class="table-header">Document</div>
                                                <div class="table-header">File</div>
                                            </div>
                                            <?php
											$arrSrchDoc=array('intDivisionId'=>$intDivisionId,'intNatureOfContractId'=>$intNatureOfContractId,
											'intContractId'=>$intContractId,'flag'=>'EditView');
											$arrDocCat=$objMasterManager->GetDocumentCategoryDataBySearch($arrSrchDoc);
											
											//echo "<pre>";print_r($arrDocCat); die;
											if(ApexCount($arrDocCat['Category'])>0)
											{
												foreach($arrDocCat['Category'] as $docCat)
												{
													$docData=$arrDocCat['Document'][$docCat->DOCUMENT_CATEGORY_ID];
													
													$filePath=CONTRACT_DOCS.$docData->CONTRACT_ID.'_'.$docData->DOCUMENT_ID.'.'.$docData->DOCUMENT_FILE_EXT;
													?>
													<input type="hidden" name="arrDocCatIds[]" value="<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>">
													<input type="hidden" name="intDocumentId_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" value="<?php echo $docData->DOCUMENT_ID; ?>">
													<div class="table-row">
														<div class="table-cell"><?php echo $docCat->DOCUMENT_NAME; ?></div>
														<div class="table-cell form-inline">
															<div class="form-group">
																<input style="width:250px" disabled type="file" name="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" id="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" class="form-control" />
																<?php 
																if(is_file($filePath) && file_exists($filePath))
																{
																?>
																	<a style="margin-left:5%" title="View" class="btn btn-info btn-xs" target="_blank" href="<?php echo $filePath; ?>"><i class="fa-solid fa-eye"></i></a>
																<?php
																}
																?>
															</div>
														</div>
													</div>
												<?php
												}
											}
											?>
                                        </div>
									</div>
								</div>
							</section>
						</aside>
					</div>
                    <!---------------------Observation and Conversation Details--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Observation & Conversation Details</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="chat-area">
                                            <div class="chat-list">
                                                <ul>
                                                	<?php
													//echo "<pre>";print_r($arrConversation);die;
													foreach($arrConversation as $arrConv)
													{
													?>
                                                    <li>
                                                        <div class="name">
                                                            <span>Role: <?php echo $roles[$arrConv->ROLE]; ?><br>
                                                            Dept: <?php echo $arrConv->DEPT_NAME; ?><br>
                                                            </span>
                                                        </div>
                                                        <div class="message">
                                                            <p><?php echo $arrConv->COMMENT; ?></p>
                                                            <span class="msg-time">
															<?php echo $arrConv->USER_NAME; ?><br>
															<?php echo date('d-m-Y h:i:s A',strtotime($arrConv->CREATED_ON)); ?></span>
                                                        </div>
                                                    </li>
                                                    <?php
													}
													?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
									<div class="box-body db-padding-5">
                                        <div class="row">
                                            <div class="colo-md-6 col-sm-6">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Comment<span style="color:#FF0000">*</span></label>
                                                   	<textarea class="form-control" id="strObComment" name="strObComment" placeholder="Type your comment here.."></textarea>
                                                </div>
                                            </div>
                                        </div>
									</div>
								</div>
							</section>
						</aside>
					</div>
					<?php
					if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
					{
					?>	
					<div class="colo-md-12 col-sm-12">
						<p style="float:right">
                            <button type="submit" name="SubmitBtn" value="Update" class="btn btn-info btn-xs" onClick="javascript:return confirm('Are you sure you want to Update it?\n Click OK to Continue, Cancel to Stop')">Update</button>
                            
                            <button type="submit" name="SubmitBtn" value="Approve" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to Approve it?\n Click OK to Continue, Cancel to Stop')">Approve</button>
                            
                            <button type="submit" name="SubmitBtn" value="Reject" class="btn btn-danger btn-xs" onClick="javascript:return confirm('Are you sure you want to Reject it?\n Click OK to Continue, Cancel to Stop')">Reject</button>
                            
                            <button type="reset" class="btn btn-reset btn-xs" onClick="javascript:return confirm('Are you sure you want to reset It?\n Click OK to Continue, Cancel to Stop')">Reset</button>
                            <button type="button" class="btn btn-cancel btn-xs" onClick="javascript:return confirm('Are you sure you want to back It?\n Click OK to Continue, Cancel to Stop'),history.back(-1)" >Back</button>
						</p>	
					</div>
					<?php
					}
					?>
                    <!---------------------Matrix View--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Matrix & Status</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="row">
                                            <div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Role</label>
                                                </div>
                                            </div>
                                            <div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Department</label>
                                                </div>
                                            </div>
                                            <div class="colo-md-5 col-sm-5" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Responsible Persons</label>
                                                </div>
                                            </div>
<!--                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Comment</label>
                                                </div>
                                            </div>
-->                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" style="text-align:center">
                                                    <label for="Objective">Current Status</label>
                                                </div>
                                            </div>
                                        </div>
									<?php
									$arrSearch=array('intContractId'=>$intContractId);
									$arrMatrix=$objMasterManager->GetContractMatrixDataBySearch($arrSearch);
									if(ApexCount($arrMatrix)>0)
									{
										$inCompCount=1;
										$totMatrixCount=1;
										foreach($arrMatrix as $divi)
										{
											if($divi->CONTRACT_MATRIX_ID=='' || $divi->CONTRACT_MATRIX_ID==NULL)
											continue;
											?>
											<input type="hidden" name="matrixCount" value="<?php echo $indexCount;?>">
											<input type="hidden" value="<?php echo $divi->CONTRACT_MATRIX_ID; ?>" name="intMatrixId_<?php echo $indexCount;?>">
											<div class="row">
												<div class="colo-md-2 col-sm-2">
													<div class="form-group has-feedback">
														<select name="intRoles_<?php echo $indexCount;?>" disabled id="intRoles_<?php echo $indexCount;?>" class="form-control" required>
															<option value="">Select</option>
															<?php 
															if(ApexCount($roles)>0)
															{
																foreach($roles as $intRoleID=>$role)
																{
																	?>
																	<option value="<?php echo $intRoleID; ?>" <?php if($intRoleID==$divi->ROLE) echo 'selected'; ?>><?php echo $role; ?></option>
																	<?php
																}
															}
															?>
														</select>
														<input type="hidden" name="intRole_<?php echo $indexCount;?>" value="<?php echo $divi->ROLE; ?>">
													</div>
												</div>
												<div class="colo-md-2 col-sm-2">
													<div class="form-group has-feedback">
														<select name="intDepartmentIds_<?php echo $indexCount;?>" disabled id="intDepartmentIds_<?php echo $indexCount;?>" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv<?php echo $indexCount;?>','<?php echo $indexCount;?>')" required>
															<option value="">Select</option>
															<?php 
															$arrSearch=array('flag'=>'All');
															$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
															if(ApexCount($arrDeptData)>0)
															{
																foreach($arrDeptData as $dept)

																{
																	?>
																	<option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$divi->DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
																	<?php
																}
															}
															?>
														</select>
														<input type="hidden" name="intDepartmentId_<?php echo $indexCount;?>" value="<?php echo $divi->DEPARTMENT_ID; ?>">
													</div>
												</div>
												<div class="colo-md-5 col-sm-5" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
													<div class="form-group has-feedback">
														<div id="usersDiv<?php echo $indexCount;?>">
															<?php
															$arrSerch=array('intDeptId'=>$divi->DEPARTMENT_ID,'flag'=>'List');
															$arrUsersData=	$objMasterManager->GetUserDataBySearch($arrSerch);
															if(ApexCount($arrUsersData)>0)
															{
																$personCount=1;
																foreach($arrUsersData as $user)
																{
																	$arrUsersList=explode(',',$divi->RESPONSIBLE_PERSON_IDS);
																	if($user->USER_ID!=$divi->RESPONSIBLE_PERSON_IDS)
																	continue;
																?>
																	<label for="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>"><?php echo $user->USER_NAME;?>&nbsp;&nbsp;<?php if($personCount>1) echo ','; ?></label>
																<?php
																$personCount++;
																}
															}
															else
															{
																echo "<font color='#FF0004'>Users Not Found..!! Please Add Users.</font>";
															}
															?>
														</div>
													</div>
												</div>
<!--												<div class="colo-md-3 col-sm-3">
													<div class="form-group has-feedback">
                                                        <textarea style="width:100%" disabled><?php //echo $divi->COMMENT; ?></textarea>
													</div>
												</div>
-->												<div class="colo-md-3 col-sm-3">
													<div class="form-group has-feedback">
                                                            <p style="justify-content:center;display:flex;align-items:center;position:relative;margin:0px">
															<?php
                                                            if($divi->STATUS=='1')
                                                            {
                                                                echo '<span style="color:#2a9f24;" title="Completed"><i class="fa-solid fa-circle-check"></i> Completed</span>';	
                                                            }
                                                            else
                                                            {
                                                                if($inCompCount==1)
                                                                {
                                                                    echo '<span style="color:#ea860d;" title="In-Process"><i class="fa-solid fa-hourglass-end"></i> In-Process</span>';	
                                                                }
                                                                else
                                                                {
                                                                    echo '<span style="color:#c70c0c;" title="Pending"><i class="fa-solid fa-clipboard-list"></i> Pending</span>';	
                                                                }
                                                                $inCompCount++;
                                                            }
                                                            ?>
                                                            </p>
                                                            <p style="justify-content:center;display:flex;align-items:center;position:relative;margin:0px">
															<?php
                                                            if($totMatrixCount<(ApexCount($arrMatrix)))
                                                            {
                                                                echo '<span style="font-size:20px"><i class="fa-solid fa-down-long"></i></span>';
                                                            }
                                                            ?>
                                                    	</p>
                                                    </div>
                                                </div>
											</div>
											<?php
											$totMatrixCount++;
										}
									}
									?>
									</div>
								</div>
							</section>
						</aside>
					</div>
				</div>	
			</form>
			<?php
		}
		elseif($action=='History')
		{
			
			$is_disable="disabled";
			
			$intContractId=$paramArray['intContractId'];
			$intDivisionId=$paramArray['intDivisionId'];
			$intNatureOfContractId=$paramArray['intNatureOfContractId'];
			$strContractType=$paramArray['strContractFor'];
			$intContractMatrixId=$paramArray['intNextContractMatrixId'];
			
			
			$arrSrchCont=array('intContractId'=>$intContractId);
			$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
			$arrConversation=$objCRMManager->GetContractConverstionDetails($arrSrchCont);
			
			$arrSrch=array('strContractType'=>$paramArray['strContractFor']);
			$arrInputFieldsData=$objMasterManager->GetInputFieldsData($arrSrch);
			
			$arrInputFields=$arrInputFieldsData[$paramArray['strContractFor']];
			$arrInputDetails=json_decode($arrContData[0]->INPUT_FIELDS_VALUE);
			
			$arrInputs=array();
			foreach($arrInputDetails as $data)
			{
				$arrInputs[$data->intInputFieldId]=$data;
			}
			//echo '<pre>'; print_r($arrInputs);
			//echo '<pre>'; print_r($paramArray); die;
			?>
			<form action="Contract.php?urlstring=<?php echo EncryptURL("action=UpdateReviewApprove") ?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<input type="hidden" name="intContractId" value="<?php echo $intContractId; ?>">
				<input type="hidden" name="intDivisionId" value="<?php echo $intDivisionId; ?>">
				<input type="hidden" name="intNatureOfContractId" value="<?php echo $intNatureOfContractId; ?>">
				<input type="hidden" name="strContractType" value="<?php echo $strContractType; ?>">
				<input type="hidden" name="intContractMatrixId" value="<?php echo $intContractMatrixId; ?>">
				<div class="row">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Contract</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------Master  Information--------------------------->
                    <div>
                        <!---------------------Basic Details--------------------->
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Basic Info</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract For<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractFor" id="strContractFor" onChange="GetDivisionByContractType(this.value),GetCompanyDetailsByContractType(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="Customer" <?php if($strContractType=="Customer") echo 'selected'; ?>>Customer</option>
                                                            <option value="Vendor" <?php if($strContractType=="Vendor") echo 'selected'; ?>>Vendor</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                        <div id="DivisionDiv">
                                                        <select <?php echo $is_disable;?> name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value),GetMasterMatrixByDivisionId(this.value)" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($strContractType!='')
                                                            {
                                                                $arrSerch=array('strContractFor'=>$strContractType);
                                                                $arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
                                                            }
                                                            
                                                            if(ApexCount($arrDivisionData)>0)
                                                            {
                                                                foreach($arrDivisionData as $divi)
                                                                {
                                                                ?>
                                                                <option value="<?php echo $divi->DIVISION_ID; ?>" <?php if($divi->DIVISION_ID==$arrContData[0]->DIVISION) echo 'selected'; ?>><?php echo $divi->NAME; ?></option>
                                                                <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Nature of Contract<span style="color:#FF0000">*</span></label>
                                                        <div id="NatureOfContractDiv">
                                                        <select <?php echo $is_disable;?> name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <?php 
                                                            if($arrContData[0]->DIVISION!='' && $arrContData[0]->DIVISION>0)
                                                            {
                                                                $arrSerch=array('intDivisionId'=>$arrContData[0]->DIVISION);
                                                                $arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
                                                            }
                                                            
                                                            if(ApexCount($arrNatureOfContractData)>0)
                                                            {
                                                                foreach($arrNatureOfContractData as $nature)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$arrContData[0]->NATURE_OF_CONTRACT) echo 'selected'; ?>><?php echo $nature->NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Type<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strContractType" id="strContractType" class="form-control" required>
                                                            <option value="">Select</option>
                                                            <option value="New" <?php if($arrContData[0]->CONTRACT_TYPE=='New') echo 'selected'; ?>>New</option>
                                                            <option value="Renewal" <?php if($arrContData[0]->CONTRACT_TYPE=='Renewal') echo 'selected'; ?>>Renewal</option>
                                                            <option value="Extension" <?php if($arrContData[0]->CONTRACT_TYPE=='Extension') echo 'selected'; ?>>Extension</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <?php
                                                $arrSearch=array();
                                                $arrCompanyData=$objMasterManager->GetCompanyDetailsBySearch($arrSearch);
                                                
                                                //echo "<pre>";print_r($arrCompanyData); die;
                                                ?>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Company<span style="color:#FF0000">*</span></label>
                                                        <div id="CompanyDiv">
                                                        <select <?php echo $is_disable;?> name="intCompanyId" id="intCompanyId" onChange="CheckAddNewCompany(this.value)" class="form-control custom-search" required>
                                                            <option value="">Select</option>
                                                            <option value="AddNew">Add New</option>
                                                            <?php 
                                                            if(ApexCount($arrCompanyData)>0)
                                                            {
                                                                foreach($arrCompanyData as $comp)
                                                                {
                                                                    ?>
                                                                    <option value="<?php echo $comp->COMPANY_ID; ?>" <?php if($comp->COMPANY_ID==$arrContData[0]->COMPANY_ID) echo 'selected'; ?>><?php echo $comp->COMPANY_NAME; ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Name<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="checkSpecialChar('user_name')" name="strContactPersonName" id="strContactPersonName" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_NAME; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Email<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="email" onKeyPress="checkSpecialChar('user_name')" name="strContactPersonEmail" id="strContactPersonEmail" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_EMAIL; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Person Mobile #<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> maxlength="10" type="text" onKeyPress="return isNumberKey(event);" name="strContactPersonMobile" id="strContactPersonMobile" class="form-control" required value="<?php echo $arrContData[0]->CONTACT_PERSON_PHONE; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                        <!---------------------Contract Details--------------------->
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                                <section class="db-info-title">
                                    <div style="min-height:150px;">
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="3">Contract Details</font></h4>
                                        </div>
                                        <div class="box-body db-padding-5">
                                            <div class="row">
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">SUN account Code<span style="color:#FF0000">*</span></label>
                                                        <input type="text" <?php echo $is_disable;?> onKeyPress="checkSpecialChar('strSUNAccNo')" name="strSUNAccNo" id="strSUNAccNo" class="form-control" required value="<?php echo $arrContData[0]->SUN_ACCOUNT_CODE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Contract Summary<span style="color:#FF0000">*</span></label>
                                                        <input type="text" <?php echo $is_disable;?> onKeyPress="checkSpecialChar('strContractSumm')" name="strContractSumm" id="strContractSumm" class="form-control" required value="<?php echo $arrContData[0]->SUMMARY; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Start Date<span style="color:#FF0000">*</span></label>
                                                        <input type="date" <?php echo $is_disable;?> name="strContractStartDate" id="strContractStartDate" class="form-control" required value="<?php echo $arrContData[0]->START_DATE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">End Date<span style="color:#FF0000">*</span></label>
                                                        <input type="date" <?php echo $is_disable;?> name="strContractEndDate" id="strContractEndDate" class="form-control" required value="<?php echo $arrContData[0]->END_DATE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Auto Renewal<span style="color:#FF0000">*</span></label>
                                                        <select <?php echo $is_disable;?> name="strAutoRenewal" id="strAutoRenewal" class="form-control" required>
                                                            <option value="No" <?php if($arrContData[0]->RENEWAL_TYPE=="No") echo 'selected'; ?>>No</option>
                                                            <option value="Yes" <?php if($arrContData[0]->RENEWAL_TYPE=="Yes") echo 'selected'; ?>>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Value of Contract/ Annum<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractValue" id="strAutoContractValue" class="form-control" required value="<?php echo $arrContData[0]->VALUE_PER_ANUM; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Total Contract Value<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractTotValue" id="strAutoContractTotValue" class="form-control" required value="<?php echo $arrContData[0]->TOTAL_CONTRACT_VALUE; ?>"/>
                                                    </div>
                                                </div>
                                                <div class="colo-md-3 col-sm-3">
                                                    <div class="form-group has-feedback" >
                                                        <label for="Objective">Margin<span style="color:#FF0000">*</span></label>
                                                        <input <?php echo $is_disable;?> type="text" onKeyPress="return isNumberKey(event);" name="strAutoContractMargin" id="strAutoContractMargin" class="form-control" required value="<?php echo $arrContData[0]->MARGIN; ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </aside>
                        </div>
                    </div>
                    <!---------------------Check List Details--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:100px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Check Lists</font></h4>
									</div>
                                    <span class="display-heading-right">
                                        <a style="width:80px;"id="CheckList" class="btn btn-info btn-sm" data-toggle="collapse" href="#CheckListDiv" role="button" aria-expanded="false" aria-controls="CheckListDiv"><i class="fa-solid fa-angle-down"></i> Expend</a>
                                    </span>
									<div class="box-body db-padding-5">
                                    	<div class="collapse multi-collapse" id="CheckListDiv">
											<?php
                                            if(ApexCount($arrInputFields)>0)
                                            { 
                                                $i=1;
                                                foreach($arrInputFields as $field)
                                                {
                                                    $data=$arrInputs[$field->INPUT_FIELDS_ID];
                                                ?>
                                                <input type="hidden" name="intInputFieldId[]" value="<?php echo $field->INPUT_FIELDS_ID;?>">
                                                <div class="row">
                                                    <div class="colo-md-6 col-sm-6">
                                                        <label for="Objective"><?php echo $i++;?>.</label>
                                                        <label for="Objective"><?php echo  $field->FIELD_NAME;?></label>
                                                    </div>
                                                    <div class="colo-md-1 col-sm-1">
                                                        <select disabled name="strInputCheck_<?php echo $field->INPUT_FIELDS_ID;?>" id="strInputCheck_<?php echo $field->INPUT_FIELDS_ID;?>" class="form-control" required>
                                                            <option value="Yes" <?php if($data->strChecKInput=="Yes") echo "selected"; ?>>Yes</option>
                                                            <option value="No" <?php if($data->strChecKInput=="No") echo "selected"; ?>>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="colo-md-5 col-sm-5">
                                                        <textarea disabled style="width:100%" name="strInputRemarks_<?php echo $field->INPUT_FIELDS_ID;?>" id="strInputRemarks_<?php echo $field->INPUT_FIELDS_ID;?>" placeholder=""><?php echo $data->strInputRemarks; ?></textarea>
                                                    </div>
                                                </div>
                                                <?php
                                                }
                                            }
                                            ?>
                                        </div>
									</div>
								</div>
							</section>
						</aside>
					</div>
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
                    <script>
                    $(document).ready(function(){
                      $("#CheckListDiv").on("hide.bs.collapse", function(){
                        $("#CheckList").html('<i class="fa-solid fa-angle-up"></i> Expend');
                      });
                      $("#CheckListDiv").on("show.bs.collapse", function(){
                        $("#CheckList").html('<i class="fa-solid fa-angle-down"></i> Collapse');
                      });
                    });
                    </script>
                    <!---------------------Document Details--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Document Details</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="div-table">
                                            <!-- Table Header -->
                                            <div class="table-row">
                                                <div class="table-header">Document</div>
                                                <div class="table-header">File</div>
                                            </div>
                                            <?php
											$arrSrchDoc=array('intDivisionId'=>$intDivisionId,'intNatureOfContractId'=>$intNatureOfContractId,
											'intContractId'=>$intContractId,'flag'=>'EditView');
											$arrDocCat=$objMasterManager->GetDocumentCategoryDataBySearch($arrSrchDoc);
											
											//echo "<pre>";print_r($arrDocCat); die;
											if(ApexCount($arrDocCat['Category'])>0)
											{
												foreach($arrDocCat['Category'] as $docCat)
												{
													$docData=$arrDocCat['Document'][$docCat->DOCUMENT_CATEGORY_ID];
													
													$filePath=CONTRACT_DOCS.$docData->CONTRACT_ID.'_'.$docData->DOCUMENT_ID.'.'.$docData->DOCUMENT_FILE_EXT;
													?>
													<input type="hidden" name="arrDocCatIds[]" value="<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>">
													<input type="hidden" name="intDocumentId_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" value="<?php echo $docData->DOCUMENT_ID; ?>">
													<div class="table-row">
														<div class="table-cell"><?php echo $docCat->DOCUMENT_NAME; ?></div>
														<div class="table-cell form-inline">
															<div class="form-group">
																<input style="width:250px" disabled type="file" name="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" id="strContractFile_<?php echo $docCat->DOCUMENT_CATEGORY_ID; ?>" class="form-control" />
																<?php 
																if(is_file($filePath) && file_exists($filePath))
																{
																?>
																	<a style="margin-left:5%" title="View" class="btn btn-info btn-xs" target="_blank" href="<?php echo $filePath; ?>"><i class="fa-solid fa-eye"></i></a>
																<?php
																}
																?>
															</div>
														</div>
													</div>
												<?php
												}
											}
											?>
                                        </div>
									</div>
								</div>
							</section>
						</aside>
					</div>
                    <!---------------------Observation and Conversation Details--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Observation & Conversation Details</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="chat-area">
                                            <div class="chat-list">
                                                <ul>
                                                	<?php
													//echo "<pre>";print_r($arrConversation);die;
													foreach($arrConversation as $arrConv)
													{
													?>
                                                    <li>
                                                        <div class="name">
                                                            <span>Role: <?php echo $roles[$arrConv->ROLE]; ?><br>
                                                            Dept: <?php echo $arrConv->DEPT_NAME; ?><br>
                                                            </span>
                                                        </div>
                                                        <div class="message">
                                                            <p><?php echo $arrConv->COMMENT; ?></p>
                                                            <span class="msg-time">
															<?php echo $arrConv->USER_NAME; ?><br>
															<?php echo date('d-m-Y h:i:s A',strtotime($arrConv->CREATED_ON)); ?></span>
                                                        </div>
                                                    </li>
                                                    <?php
													}
													?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
								</div>
							</section>
						</aside>
					</div>
                    <!---------------------Matrix View--------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Matrix & Status</font></h4>
									</div>
									<div class="box-body db-padding-5">
                                        <div class="row">
                                            <div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Role</label>
                                                </div>
                                            </div>
                                            <div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Department</label>
                                                </div>
                                            </div>
                                            <div class="colo-md-5 col-sm-5" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Responsible Persons</label>
                                                </div>
                                            </div>
<!--                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback">
                                                    <label for="Objective">Comment</label>
                                                </div>
                                            </div>
-->                                            <div class="colo-md-3 col-sm-3">
                                                <div class="form-group has-feedback" style="text-align:center">
                                                    <label for="Objective">Current Status</label>
                                                </div>
                                            </div>
                                        </div>
									<?php
									$arrSearch=array('intContractId'=>$intContractId);
									$arrMatrix=$objMasterManager->GetContractMatrixDataBySearch($arrSearch);
									if(ApexCount($arrMatrix)>0)
									{
										$inCompCount=1;
										$totMatrixCount=1;
										foreach($arrMatrix as $divi)
										{
											//echo "<pre>";print_r($arrContData);die;
											if($divi->CONTRACT_MATRIX_ID=='' || $divi->CONTRACT_MATRIX_ID==NULL)
											continue;
											?>
											<input type="hidden" name="matrixCount" value="<?php echo $indexCount;?>">
											<input type="hidden" value="<?php echo $divi->CONTRACT_MATRIX_ID; ?>" name="intMatrixId_<?php echo $indexCount;?>">
											<div class="row">
												<div class="colo-md-2 col-sm-2">
													<div class="form-group has-feedback">
														<select name="intRoles_<?php echo $indexCount;?>" disabled id="intRoles_<?php echo $indexCount;?>" class="form-control" required>
															<option value="">Select</option>
															<?php 
															if(ApexCount($roles)>0)
															{
																foreach($roles as $intRoleID=>$role)
																{
																	?>
																	<option value="<?php echo $intRoleID; ?>" <?php if($intRoleID==$divi->ROLE) echo 'selected'; ?>><?php echo $role; ?></option>
																	<?php
																}
															}
															?>
														</select>
														<input type="hidden" name="intRole_<?php echo $indexCount;?>" value="<?php echo $divi->ROLE; ?>">
													</div>
												</div>
												<div class="colo-md-2 col-sm-2">
													<div class="form-group has-feedback">
														<select name="intDepartmentIds_<?php echo $indexCount;?>" disabled id="intDepartmentIds_<?php echo $indexCount;?>" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv<?php echo $indexCount;?>','<?php echo $indexCount;?>')" required>
															<option value="">Select</option>
															<?php 
															$arrSearch=array('flag'=>'All');
															$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
															if(ApexCount($arrDeptData)>0)
															{
																foreach($arrDeptData as $dept)

																{
																	?>
																	<option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$divi->DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
																	<?php
																}
															}
															?>
														</select>
														<input type="hidden" name="intDepartmentId_<?php echo $indexCount;?>" value="<?php echo $divi->DEPARTMENT_ID; ?>">
													</div>
												</div>
												<div class="colo-md-5 col-sm-5" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
													<div class="form-group has-feedback">
														<div id="usersDiv<?php echo $indexCount;?>">
															<?php
															$arrSerch=array('intDeptId'=>$divi->DEPARTMENT_ID,'flag'=>'List');
															$arrUsersData=	$objMasterManager->GetUserDataBySearch($arrSerch);
															if(ApexCount($arrUsersData)>0)
															{
																$personCount=1;
																foreach($arrUsersData as $user)
																{
																	$arrUsersList=explode(',',$divi->RESPONSIBLE_PERSON_IDS);
																	if($user->USER_ID!=$divi->RESPONSIBLE_PERSON_IDS)
																	continue;
																?>
																	<label for="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>"><?php echo $user->USER_NAME;?>&nbsp;&nbsp;<?php if($personCount>1) echo ','; ?></label>
																<?php
																$personCount++;
																}
															}
															else
															{
																echo "<font color='#FF0004'>Users Not Found..!! Please Add Users.</font>";
															}
															?>
														</div>
													</div>
												</div>
<!--												<div class="colo-md-3 col-sm-3">
													<div class="form-group has-feedback">
                                                        <textarea style="width:100%" disabled><?php //echo $divi->COMMENT; ?></textarea>
													</div>
												</div>
-->												<div class="colo-md-3 col-sm-3">
													<div class="form-group has-feedback">
                                                            <p style="justify-content:center;display:flex;align-items:center;position:relative;margin:0px">
															<?php
                                                            if($divi->STATUS=='2' && $arrContData[0]->STATUS=="Approved")
                                                            {
																echo '<span style="color:#2a9f24;" title="Approved"><i class="fa-solid fa-circle-check"></i> Approved</span>';	
                                                            }
                                                            elseif($divi->STATUS=='3' && $arrContData[0]->STATUS=="Rejected")
                                                            {
																echo '<span style="color:#c70c0c;" title="Rejected"><i class="fa-solid fa-ban"></i> Rejected</span>';	
                                                            }
                                                            elseif($divi->STATUS=='1')
                                                            {
                                                                echo '<span style="color:#2a9f24;" title="Completed"><i class="fa-solid fa-circle-check"></i> Completed</span>';	
                                                            }
                                                            else
                                                            {
																if($arrContData[0]->STATUS=="Approved")
																{
																	echo '<span style="color:#2a9f24;" title="Approved"><i class="fa-solid fa-circle-check"></i> Approved</span>';	
																}
																if($arrContData[0]->STATUS=="Rejected")
																{
                                                                    echo '<span style="color:#c70c0c;" title="Rejected"><i class="fa-solid fa-ban"></i> Rejected</span>';	
																}
																else
																{
																	if($inCompCount==1)
																	{
																		echo '<span style="color:#ea860d;" title="In-Process"><i class="fa-solid fa-hourglass-end"></i> In-Process</span>';	
																	}
																	else
																	{
																		echo '<span style="color:#c70c0c;" title="Pending"><i class="fa-solid fa-clipboard-list"></i> Pending</span>';	
																	}
																}
                                                                $inCompCount++;
                                                            }
                                                            ?>
                                                            </p>
                                                            <p style="justify-content:center;display:flex;align-items:center;position:relative;margin:0px">
															<?php
                                                            if($totMatrixCount<(ApexCount($arrMatrix)))
                                                            {
                                                                echo '<span style="font-size:20px"><i class="fa-solid fa-down-long"></i></span>';
                                                            }
                                                            ?>
                                                    	</p>
                                                    </div>
                                                </div>
											</div>
											<?php
											$totMatrixCount++;
										}
									}
									?>
									</div>
								</div>
							</section>
						</aside>
					</div>
				</div>	
			</form>
			<?php
		}
		?>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : Master User";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
