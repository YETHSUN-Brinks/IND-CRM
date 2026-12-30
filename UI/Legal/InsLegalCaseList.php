<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/ConstantArray.php');
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/InsLegalManager.php');
require_once ('../../BL/MasterManager.php');
$objInsLegalManager=new InsLegalManager();
$objUserManager = new UserManager();

$objMasterManager = new MasterManager();

$pageName="Legal Case";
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


$arrSrch=array();
$arrAdvData=$objInsLegalManager->GetAdvocateByParInstituteId($arrSrch);
$arrCourtData=$objInsLegalManager->GetCourtData($arrSrch);
$arrPartiesData=$objInsLegalManager->GetPartiesData($arrSeach);
//echo "<pre>"; print_r($arrPartiesData); die;

	if($paramArray['VIEW_TYPE']=='Report')
	{
		$_SESSION['VIEW_TYPE'] = 'Report';
	}
	else
	{
		$_SESSION['VIEW_TYPE'] = '';
	}
$status='Active';
$arrSrchData=array('status'=>$status);
$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
switch($action)
{	
	case 'Search':
	
		
		$status=(isset($paramArray['status']))? $paramArray['status'] : $_POST['status'];
		$year=(isset($paramArray['year']))? $paramArray['year'] : $_POST['year'];
		$CaseNo=(isset($paramArray['CaseNo']))? $paramArray['CaseNo'] : $_POST['CaseNo'];
		$courtName=(isset($paramArray['courtName']))? $paramArray['courtName'] : $_POST['courtName'];
		
		
		$arrSrchData=array('status'=>$status, 'year'=>$year, 'CaseNo'=>$CaseNo,'courtName'=>$courtName);
		$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
		$action='';
	break;
	
	case 'InsertUpdate':
	if($_SESSION['Add'] == 'Yes')
	{
		
		
		
		
		//echo "<pre>"; print_r($_POST); 
		//echo "<pre>"; print_r($paramArray); 
		//echo "<pre>"; print_r($_FILES); 
		
	
		$status=$paramArray['status'];
		$year = $paramArray['year'];
		$CaseNo=$paramArray['CaseNo'];
		
		$caseType=$_POST['caseType'];
		$name_of_authority=$_POST['name_of_authority'];
		
		
		////notice  data
		$arrNotice=array();
		$addMoreNotic=$_POST['addMoreNotic'];
		
		for($n=1;$n<=$addMoreNotic;$n++)
		{
			
			
			if($_FILES['doc_ext_'.$n]['name']!='')
			{
				$doc_ext_temp=$_FILES['doc_ext_'.$n]['tmp_name'];
				$doc_ext =pathinfo($_FILES['doc_ext_'.$n]['name'],PATHINFO_EXTENSION);
			}	
			else
			{
				$doc_ext =$_POST['doc_ext_old_'.$n];
			}

			
			if($_POST['reply_'.$n]!='')
			{
				$arrNotice[]=array(
				'reply'=>$_POST['reply_'.$n],
				'under_section_act'=>$_POST['under_section_act_'.$n],
				'date_of_reply'=>$_POST['date_of_reply_'.$n],
				'period_of_days_replied'=>$_POST['period_of_days_replied_'.$n],
				'reply_id'=>$_POST['reply_id_'.$n],
				'doc_ext'=>$doc_ext,
				'doc_ext_temp'=>$doc_ext_temp,
				'amount_involved'=>$_POST['amount_involved_'.$n],
				'case_id'=>$_POST['case_id_'.$n],
				'provision_made'=>$_POST['provision_made_'.$n]
				);
			}	
		}
		
		
		
		
		
		//echo "<pre>";print_r($_POST); 
		//echo "<pre>";print_r($_paramArray); 
		//echo "<pre>";print_r($_FILES); 
		$strOfficeName=$_POST['strOfficeName'];
		$intCountryId=$_POST['intCountryId'];
		$intStateId=$_POST['intStateId'];
		$intDistrictId=$_POST['intDistrictId'];
		$strOfficeAddress=$_POST['officeAddress'];
		$strEmail=$_POST['email'];
		$intPhoneNo=$_POST['phoneNo'];
		$intGstNo=$_POST['gstNo'];
		$intPanNo=$_POST['panNo'];
		$strAdvocateName=$_POST['AdvocateName'];
		$strAdvocateQualification=$_POST['AdvocateQualification'];
		$strAdvocateAddress=$_POST['AdvocateAddress'];
		$strAdvocateEmail=$_POST['AdvocateEmail'];
		$intAdvocatePhone=$_POST['AdvocatePhone'];
		$intOrgId=$_POST['OrgId'];
		 
		list($intAdvocateId,$advocateEmailId,$advocateName)=explode('@@',$_POST['intAdvocateId']);
		list($intCourtId,$courtName)=explode('@@',$_POST['intCourtId']); 
		$registrationDate=$_POST['registrationDate'];
		$courtDepartment=$_POST['courtDepartment'];
		$courtUnitName=$_POST['courtUnitName'];
		$courtOfficeName=$_POST['courtOfficeName'];
		$courtGoverment=$_POST['courtGoverment'];
		$caseTitle=$_POST['caseTitle'];
		$strCaseDetails=$_POST['caseDetails'];
		$caseFileNo=$_POST['caseFileNo'];
		$caseNo=$_POST['caseNo'];
		$CaseBy=$_POST['CaseBy'];
		
		///legal Party
		
		$addMoreParty=$_POST['addMoreParty'];
		$partyTypeIds='';
		for($p=1;$p<=$addMoreParty; $p++)
		{
				list($partyType,$partyTypeName)=explode('@@',$_POST['partyType_'.$p]);
				
				if($partyType!='')
					$partyTypeIds.=','.$partyType;
		}
		
		
		$partyTypeIds=ltrim($partyTypeIds,',');
		
		list($resonableEmployeeId,$resonableEmployeeEmail,$resonableEmployeeName)=explode('@@',$_POST['intEmployeeId']);
		
		$intCsAppPerId1=$_POST['intCaseApprovePerson1'];
		$intCsAppPerId2=$_POST['intCaseApprovePerson2'];
		
		$statusPerson1=$_POST['statusPerson1'];
		$dateApprovePerson1=$_POST['dateApprovePerson1'];
	
		$statusPerson2=$_POST['statusPerson2'];
		$dateApprovePerson2=$_POST['dateApprovePerson2'];
		
		
		$strLegalPartyOrgName=$_POST['LegalPartyOrgName'];
		$strLegalPartyAdvocateName=$_POST['LegalPartyAdvocateName'];
		$strLegalPartyAdvocateEmail=$_POST['LegalPartyAdvocateEmail'];
		$intLegalPartyAdvocatePhone=$_POST['LegalPartyAdvocatePhone'];
		
		
		if($_FILES['caseScanDocument']['name']!='')
		{
			$strCaseScanDocTempDir=$_FILES['caseScanDocument']['tmp_name'];
			$strCaseScanDocExt =pathinfo($_FILES['caseScanDocument']['name'],PATHINFO_EXTENSION);
		}	
		else
		{
			$strCaseScanDocExt =$_POST['caseScanOldDocument'];
		}
		
		$intLegalCaseId=$_POST['intLegalCaseId'];
		
		$strStatus=$_POST['strStatus'];
		
		if(checkValidExt($strCaseScanDocExt, 'Document')==false && $strCaseScanDocExt!='')
		{			
			header("location:InsLegalCaseList.php?urlstring=".EncryptURL("action=&msg=error1"));die;
		}
		else
		{
			
			
			if($strStatus=='')
				$strStatus='Active';
				
			$type_of_cases=$_POST['type_of_cases'];
			
			if($type_of_cases=='New')
			{
				$type_of_cases=$_POST['type_of_cases_old'];
			}
				
				
				
			$arrData[]=array('intAdvocateId'=>$intAdvocateId,  'intCourtId'=>$intCourtId,
			'registrationDate'=>$registrationDate, 'courtDepartment'=>$courtDepartment,  'courtUnitName'=>$courtUnitName, 
			'courtOfficeName'=>$courtOfficeName,'courtGoverment'=>$courtGoverment,'caseTitle'=>$caseTitle,
			'caseFileNo'=>$caseFileNo, 'caseNo'=>$caseNo, 'CaseBy'=>$CaseBy, 'partyType'=>$partyTypeIds, 
			'resonableEmployeeId'=>$resonableEmployeeId, 'caseApprovePerson1'=>$intCsAppPerId1,
			'statusPerson1'=>$statusPerson1,'dateApprovePerson1'=>$dateApprovePerson1,'caseApprovePerson2'=>$intCsAppPerId2,'statusPerson2'=>$statusPerson2,
			'dateApprovePerson2'=>$dateApprovePerson2,'ext'=>$strCaseScanDocExt, 'tempdir'=>$strCaseScanDocTempDir,'strCaseDetails'=>$strCaseDetails, 
			'strLegalPartyOrgName'=>$strLegalPartyOrgName, 'strLegalPartyAdvocateName'=>$strLegalPartyAdvocateName,'strLegalPartyAdvocateEmail'=>$strLegalPartyAdvocateEmail,
			'intLegalPartyAdvocatePhone'=>$intLegalPartyAdvocatePhone, 'intLegalCaseId'=>$intLegalCaseId,'intUserId'=>$intUserId
			,'strStatus'=>$strStatus,'caseType'=>$caseType,'name_of_authority'=>$name_of_authority,
			'arrNotice'=>$arrNotice,
			
			'type_of_cases'=>$type_of_cases,
			'sub_type_of_cases'=>$_POST['sub_type_of_cases'],			
			'department_responsible_id'=>$_POST['department_responsible_id'],			
			'compalain'=>$_POST['compalain'],			
			'opponent'=>$_POST['opponent'],			
			'incident_date'=>$_POST['incident_date'],			
			'complaint_date'=>$_POST['complaint_date'],			
			'place'=>$_POST['place'],			
			'region'=>$_POST['region'],			
			'agreement'=>$_POST['agreement'],			
			'liability'=>$_POST['liability'],			
			'Comments'=>$_POST['Comments']);		
				

		//	echo "<pre>";print_r($arrData); die;
			
			
			
			$intLegalCaseRetId=$objInsLegalManager->InsertUpdateCaseData($arrData); 
			
			$filePath=LEGAL_CASE_FILES;
			
			if(!file_exists($filePath))
			{	
				mkdir($filePath, 0777, true);
			}	
			
			$target_file = LEGAL_CASE_FILES.$intLegalCaseRetId.'.'.$strCaseScanDocExt; 
			
			move_uploaded_file($strCaseScanDocTempDir,$target_file);
	
			if($intLegalCaseRetId)
			{
				$msg='added';
				if($intLegalCaseId!='')
				{
					$msg='updated';
				}
				
				if($intLegalCaseId=='') ///email initial leads mail
				{
					
					$arrLegalMailData=array(
						array('advocate'=>$advocateName,
						'resonableEmployeeName'=>$resonableEmployeeName,
						'email'=>$advocateEmailId,
						'name'=>$advocateName),
						array('advocate'=>$advocateName,
						'resonableEmployeeName'=>$resonableEmployeeName,
						'email'=>$resonableEmployeeEmail,
						'name'=>$resonableEmployeeName)	);
					
					
					
					$arrInsertNoti=array();
					if(ApexCount($arrLegalMailData)>0)
					{
						foreach($arrLegalMailData as $val)
						{
							$message='';
							$message="Dear ".$val['name'].",
							
							<br>New legal case updated into the software on ".date('Y-m-d').". Please look into below case details.";
							$message.='
								<table border="1" cellpadding="0" cellspacing="5" >
									<tr>
										<td>Advocate :'.$val['advocate'].'</td>
										<td>Court :'.$courtName.'</td>
										<td>Case Title :'.$caseTitle.'</td>
										<td>Registration Date :'.$registrationDate.'</td>
										<td>Court Department :'.$courtDepartment.'</td>
									
									</tr>
									<tr>
										<td>Court Address :'.$courtOfficeName.'</td>
										<td>Case File No:'.$caseFileNo.'</td>
										<td>Case No :'.$caseNo.'</td>
										<td>Case By :'.$CaseBy.'</td>
										<td>Party Type :'.$partyTypeName.'</td>
									</tr>
									<tr>
										<td >Responsible:'.$val['resonableEmployeeName'].'</td>
										<td >Party Org:'.$strLegalPartyOrgName.'</td>
										<td>Party Advocate :'.$strLegalPartyAdvocateName.'</td>
										<td>Party Advocate Email :'.$strLegalPartyAdvocateEmail.'</td>
										<td>Party Advocate Mob :'.$intLegalPartyAdvocatePhone.'</td>
									</tr>
								</table>';
									
								$message.='<p><strong>Case Description : '.$strCaseDetails.' </strong> </p>';
								$message.='<br/><br/><a href="https://crm.brinksindia.com/ui/loginuser.php" target="blank">Click here to login</a><br/>
								<p>Thanks & Regrads.</p>';
				
							
							$subject="Regarding New Legal Case.";
							$to_email=$val['email'];
							
							$arrInsertNoti[]=array("TO_MAIL"=>$to_email,"SUBJECT"=>$subject,"MESSAGE"=>$message,'flag'=>'Multi');
						}
					}
					
					
					$intNotiId=$objMasterManager->InsertDirectNotifications($arrInsertNoti);	
				}	
				
				header("location:InsLegalCaseList.php?urlstring=".EncryptURL('action=Search&status='.$status.'&year='.$year.'&CaseNo='.$CaseNo."&msg=Legal case ".$msg." successfully"));
			}
			else
			{
				header("location:InsLegalCaseList.php?urlstring=".EncryptURL('action=Search&status='.$status.'&year='.$year.'&CaseNo='.$CaseNo."&msg=error"));
			}
		}	
	}	
	else
	{
		echo 'Permission Denied';die;
	}	
	break;
	
	
	case 'InsertUpdateHearing':
	if($_SESSION['Add'] == 'Yes')
	{
		
		$intLegalCaseHearingHistroyId=$paramArray['intLegalCaseHearingHistroyId'];
		$intLegalCaseId=$paramArray['intLegalCaseId'];
		
		$intHearingDate=$_POST['hearingDate'];
		$hearingHour=$_POST['hearingHour'];
		$hearingMinutes=$_POST['hearingMinutes'];
		
		
		if($hearingHour!='')
		$intHearingTime=$hearingHour.':'.$hearingMinutes;
		
		$intNextHearingDate=$_POST['nextHearingDate'];
		$nextHearingHour=$_POST['nextHearingHour'];
		$nextHearingMinutes=$_POST['nextHearingMinutes'];
		
		if($nextHearingHour!='')
			$intNextHearingTime=$nextHearingHour.':'.$nextHearingMinutes;
		
		$strHearingCaseDetails=$_POST['hearingCaseDetails'];
		
		$strCaseScanDocTempDir=$_FILES['hearingFile']['tmp_name'];
		$strCaseScanDocExt =pathinfo($_FILES['hearingFile']['name'],PATHINFO_EXTENSION);
		if($strCaseScanDocExt=='')
			$strCaseScanDocExt=$_POST['hearingFile_old'];
			
		
		$arrInsertHearingData=array('intLegalCaseId'=>$intLegalCaseId, 'intHearingDate'=>$intHearingDate,
		'intHearingTime'=>$intHearingTime, 'intNextHearingDate'=>$intNextHearingDate, 'intNextHearingTime'=>$intNextHearingTime, 
		'strHearingCaseDetails'=>$strHearingCaseDetails,
		'ext'=>$strCaseScanDocExt, 'intLegalCaseHearingHistroyId'=>$intLegalCaseHearingHistroyId
		, 'strCaseScanDocTempDir'=>$strCaseScanDocTempDir);
		
		//echo "<pre>";print_r($_POST); 
		//echo "<pre>";print_r($arrInsertHearingData);  die;
		$caseBy=$paramArray['caseBy'];
		$caseNo=$paramArray['caseNo'];
		$courtName=$paramArray['courtName'];
		$caseStatus=$paramArray['caseStatus'];
		$intLegalCaseHearingHistroyRetId=$objInsLegalManager->InsertUpdateHearingData($arrInsertHearingData);
		 
		 
		$filePath=HEARING_LEGAL_CASE_FILES;
		if(!file_exists($filePath))
		{	
			mkdir($filePath, 0777, true);
		}	
		
		$target_file = HEARING_LEGAL_CASE_FILES.$intLegalCaseHearingHistroyRetId.'.'.$strCaseScanDocExt; 
		
		if($strCaseScanDocTempDir!='')
			move_uploaded_file($strCaseScanDocTempDir,$target_file);
		 
		if($intLegalCaseHearingHistroyRetId>0)
		{
			$msg='added';
			if($intLegalCaseHearingHistroyId!='')
			{
				$msg='updated';
			}
			header("location:InsLegalCaseList.php?urlstring=".EncryptURL("msg=Legal case hearing ".$msg." successfully".'&action=Hearing&intLegalCaseId='.$intLegalCaseId.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
		}
		else
		{
			header("location:InsLegalCaseList.php?urlstring=".EncryptURL("msg=error".'&action=Hearing&intLegalCaseId='.$intLegalCaseId.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
		}
	}
	else
	{
		echo 'Permission Denied';die;
	}	
	break;
	
	
	case 'DeleteHearing':
	
	$intLegalCaseHearingHistroyId=$paramArray['intLegalCaseHearingHistroyId'];
	$intLegalCaseId=$paramArray['intLegalCaseId'];
	
	$caseBy=$paramArray['caseBy'];
	$courtName=$paramArray['courtName'];
	$caseNo=$paramArray['caseNo'];
	$caseStatus=$paramArray['caseStatus'];

	
	$arrCHdelData=array('intHearingId'=>$intLegalCaseHearingHistroyId, 'intLegalCaseId'=>$intLegalCaseId);
	$arrDeleteHearing=$objInsLegalManager->DeleteHearingByHearingIdCaseIdInsId($arrCHdelData);
	if($arrDeleteHearing)// if document created successfully
	{
		header("location:InsLegalCaseList.php?urlstring=". EncryptURL("msg=Legal case hearing deleted successfully".'&action=Hearing&intLegalCaseId='.$intLegalCaseId.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
	}
	else
	{	
		header("location:InsLegalCaseList.php?urlstring=". EncryptURL("msg=error".'&action=Hearing&intLegalCaseId='.$intLegalCaseId.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&caseBy='.$caseBy));
	}	
	break;
	
	case 'Delete':
	
		$intLegalCaseId=$paramArray['intLegalCaseId'];
		$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
		
		$arrDelData=array('intLegalCaseId'=>$intLegalCaseId, 'intLegalAdvocateOrgId'=>$intLegalAdvocateOrgId);
		$DeleteId=$objInsLegalManager->DeleteCases($arrDelData);
		if($DeleteId==1)// if document created successfully
		{
			header("location:InsLegalCaseList.php?urlstring=". EncryptURL("msg=Case deleted successfully".'&action='));
		}
		elseif($DeleteId==2)// if document created successfully
		{
			header("location:InsLegalCaseList.php?urlstring=". EncryptURL("msg=Case can't be deleted due to billing and Hearing data is there ".'&action='));
		}
		else
		{	
			header("location:InsLegalCaseList.php?urlstring=". EncryptURL("msg=error".'&action='));
		}	
	break;
	
	
	
}	
?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				if($paramArray['color']!='')
				{
					//$color=$paramArray['color'];
				}	
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong style="color:<?php echo $color;?>"><?php echo $msg; ?></strong>.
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
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Search</font></h4>
								</div>
								<div class="box-body db-padding-10">
								<form action="InsLegalCaseList.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post"
								 enctype="multipart/form-data"  id="Search" name="Search">
									<div class="row">
										
										<div class="colo-md-3 col-sm-3">
										   <div class="form-group has-feedback" >
												<label for="Objective">Status</label>
												<select name="status" id="status" class="form-control">
													<option value="">Select</option>
													<option value="Active" <?php if($status=="Active") echo 'selected'; ?>>Active</option>
													<option value="In-Active" <?php if($status=="In-Active") echo 'selected'; ?>>In-Active</option>
													<option value="Won" <?php if($status=="Won") echo 'selected'; ?>>Won</option>
													<option value="Lost" <?php if($status=="Lost") echo 'selected'; ?>>Lost</option>
													<option value="On-Hold" <?php if($status=="On-Hold") echo 'selected'; ?>>On-Hold</option>
												</select>                                
											</div>
										</div>	
										<div class="colo-md-3 col-sm-3">
										   <div class="form-group has-feedback" >
												<label for="Objective">Year</label>
												<input maxlength="4" onkeypress="return isNumberKey(event);" type="text" name="year" id="year" class="form-control"
												value="<?php  echo $year; ?>"  />
												
											</div>
										</div>	
										
										
										<div class="colo-md-3 col-sm-3">
										   <div class="form-group has-feedback" >
												<label for="Objective">	Case No</label>
												<input onkeypress="return isNumberKey(event);" type="text" name="CaseNo" id="CaseNo" class="form-control" value="<?php  echo $CaseNo; ?>"/>
											</div>
										</div>	
										<div class="colo-md-2 col-sm-2">
										   <div class="form-group has-feedback" >
												<label for="Objective">Court</label>
												<select type="text" name="courtName" id="courtName" class="form-control" >	
														<option value="">Select</option>	
														<?php
														if(ApexCount($arrCourtData)>0)
														{
															foreach($arrCourtData as $courtVal)
															{
																?>
																<option value="<?php echo $courtVal->COURT_NAME;?>" <?php if($courtVal->COURT_NAME==$courtName){ echo 'selected';}?>><?php echo $courtVal->COURT_NAME;?></option>	
																<?php
															}
														}
														?>
													</select>
											</div>
										</div>	
										
										<div class="colo-md-1 col-sm-1">
										   <div class="form-group has-feedback"  style="padding-top:25px;">
										   		
												<button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
												
											</div>
										</div>
									</div>
								</form>
								</div>
							</div>
						</section>
					</aside>
				</div>
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Legal Case Detials</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
										?>                             
										<a class="btn btn-info btn-sm"   href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=AddEdit&status='.$status.'&year='.$year.'&CaseNo='.$CaseNo); ?>" style="color:#FFFFFF" title="Add Legal Case"><i class="fa fa-plus"> </i></a>
										<?php 
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
												<tr class="table-heading">
													<th>#</th>
													<th>Case Details</th>
													<th>Advocate/Court Details</th>
													<th>Party Details</th>
												
													<th>Action</th>
											  	</tr>
										  <?php
										  	
											//echo '<pre>'; print_r($arrLegalCaseData); die;
										  
										 	if(ApexCount($arrLegalCaseData)>0)
											{
												$i=1;
												foreach($arrLegalCaseData as $caseVal)
												{
													$intLagalCaseId=$caseVal->LEGAL_CASE_ID;
													
													$intLegalPartyId=$caseVal->LEGAL_PARTY_ID;
													
													$arrPartyData=array();
													
													if($intLegalPartyId!='')
													{
														$arrSrchData=array('intLegalPartyId'=>$intLegalPartyId);
														$arrPartyData=$objInsLegalManager->GetPartyInfo($arrSrchData);
													}
													//echo '<pre>'; print_r($arrPartyData); 
													?>
													<tr width="100%">
														<th><?php echo $i++;?></th>
														<th>
															<span style="font-weight:700;">Case By : </span> <?php echo $caseVal->CASE_BY;?><br/> 
															<span style="font-weight:700;">Case Type : </span> <?php echo $caseVal->CASE_TYPE;?><br/> 
															<span style="font-weight:700;">Name Of Authority : </span> <?php echo $caseVal->NAME_OF_AUTHORITY;?><br/> 
															<span style="font-weight:700;">Case No. : </span> <?php echo $caseVal->CASE_NO;?><br/> 
															<span style="font-weight:700;">Case Date : </span> <?php echo $caseVal->CASE_REGISTRATION_DATE;?><br/> 
															<span style="font-weight:700;">Case Status : </span> <?php echo $caseVal->STATUS;?><br/> 
															<span style="font-weight:700;">Case Title : </span> <?php echo $caseVal->CASE_TITLE;?><br/> 
															<span style="font-weight:700;">Case  File No. : </span> <?php echo $caseVal->CASE_INS_FILE_NO;?><br/> 
															<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
															<span style="font-weight:700;">Type Of Case : </span> <?php echo $caseVal->TYPE_OF_CASES;?><br/>
															<span style="font-weight:700;">Sub-Type Of Case : </span> <?php echo $caseVal->SUB_TYPE_OF_CASES;?><br/>
															<span style="font-weight:700;">Complain : </span> <?php echo $caseVal->COMPALAIN;?><br/> 
															<span style="font-weight:700;">Opponent : </span> <?php echo $caseVal->OPPONENT;?><br/> 
															<span style="font-weight:700;">Incident Date : </span> <?php echo $caseVal->INCIDENT_DATE;?><br/>
															<span style="font-weight:700;">Complaint Date : </span> <?php echo $caseVal->COMPLAINT_DATE;?><br/> 
															<span style="font-weight:700;">Response Due Date : </span> <?php echo $caseVal->RESPONSE_DUE_DATE;?><br/> 
															<span style="font-weight:700;">Place : </span> <?php echo $caseVal->PLACE;?><br/> 
															<span style="font-weight:700;">Region : </span> <?php echo $caseVal->REGION;?><br/> 
															<span style="font-weight:700;">Agreement : </span> <?php echo $caseVal->AGREEMENT;?><br/> 
															
															<span style="font-weight:700;">Liability : </span> <?php echo $caseVal->LIABILITY;?><br/> 
															<span style="font-weight:700;">Comments : </span> <?php echo $caseVal->COMMENTS;?><br/> 
															
															
															
															
															
														</th>
														<th>
															<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
															<span style="font-weight:700;">Court Office : </span> <?php echo $caseVal->COURT_OFFICE_NAME;?><br/> 
															<span style="font-weight:700;">Advocate Name : </span> <?php echo $caseVal->ADVOCATE_NAME;?><br/> 
															<span style="font-weight:700;">Advocate Email : </span> <?php echo $caseVal->ADVOCATE_EMAIL;?><br/> 
															<span style="font-weight:700;">Advocate Phone : </span> <?php echo $caseVal->ADVOCATE_PH_NO;?><br/> 
															<span style="font-weight:700;">Advocate Address : </span> <?php echo $caseVal->ADVOCATE_ADDRESS;?><br/> 
														</th>
														<th>
															<span style="font-weight:700;">Other Party Name : </span> 
															<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/> 
															<span style="font-weight:700;">Other Party Advocate : </span> 
															<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_NAME;?><br/> 
															
															<span style="font-weight:700;">Other Party Advocate Email : </span> 
															<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_EMAIL;?><br/>
															
															<span style="font-weight:700;">Other Party Advocate Phone : </span> 
															<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_PH;?><br/>
															<span style="font-weight:700;">Address : </span> 
															<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/>
															
															<?php
															if(ApexCount($arrPartyData)>0)
															{
																echo '<span style="font-weight:700;">Party Type : </span>';
															
																foreach($arrPartyData as $partyType=>$arrVal)
																{
																	$member='';
																	foreach($arrVal as $vales)
																	{
																	
																		if($partyType=='Other Organization')
																			$member.=','.$vales->ORGANIZATION_NAME;
																		else
																			$member.=','.$vales->INDIVIDUAL_CONTACT_PERSON_NAME;	
																	}
																	
																	$member=ltrim($member,',');
																	
																?>
																	 
																	<?php echo $partyType.' ('.$member.')';?><br/>
																<?php
																}
															}
															?>
															
															
															
														</th>
													
														
														
														<td>
														
														<?php 
														if($_SESSION['Edit'] == 'Yes')
														{
														?> 
														
															<a href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=AddEdit&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&status='.$status.'&year='.$year.'&CaseNo='.$CaseNo);?>" class="btn btn-info btn-xs" style="color:#FFFFFF" > <i class="fa fa-edit"></i></a>
														<?php
														}
														if($_SESSION['Add'] == 'Yes')
														{
														?>
															
												<a href="InsLegalBillCaseDetails.php?urlstring=<?php echo EncryptURL('action=&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&intLegalAdvocateOrgId='.$caseVal->LEGAL_ADVOCATE_ORG_ID.'&strLegaladvocateName='.$caseVal->ADVOCATE_NAME.'&strLegaladvocateOrgName='.$caseVal->ADVOCATE_OFFICE_NAME.'&strCaseNo='.$caseVal->CASE_NO.'&courtName='.$caseVal->COURT_NAME.'&caseStatus='.$caseVal->STATUS.'&caseBy='.$caseVal->CASE_BY) ;?>" class="btn btn-info btn-xs" style="color:#FFFFFF" target="_blank"> Billing</a>
													
													
													<a href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=Hearing&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&caseNo='.$caseVal->CASE_NO.'&courtName='.$caseVal->COURT_NAME.'&caseStatus='.$caseVal->STATUS.'&caseBy='.$caseVal->CASE_BY) ;?>" class="btn btn-info btn-xs" style="color:#FFFFFF" target="_blank"> Hearing</a>
														<?php
														}
														?>
													
													<a href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=ViewData&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&intLegalAdvocateOrgId='.$caseVal->LEGAL_ADVOCATE_ORG_ID);?>" class="btn btn-info btn-xs" style="color:#FFFFFF" > <i class="fa fa-eye"></i></a>
													
														<?php
														if($_SESSION['Delete'] == 'Yes')
														{
														?>
														<a href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=Delete&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&intLegalAdvocateOrgId='.$caseVal->LEGAL_ADVOCATE_ORG_ID);?>"  onClick="return confirm('Are you sure you want to Delete it?\n Click OK To Continue, Cancel To Stop')" class="btn btn-danger btn-xs" style="color:#FFFFFF" > <i class="fa fa-trash"></i></a>
														<?php
														}
														?>
														</td>
													</tr>
													<?php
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
		}
		elseif($action=='ViewData')
		{
		
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			$intLegalAdvocateOrgId=$paramArray['intLegalAdvocateOrgId'];
			$arrSrchData=array('intLegalCaseId'=>$intLegalCaseId);
			$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
			$arrSrchBillPayData=array('intLegalCaseId'=>$intLegalCaseId, 'intLegalAdvocateOrgId'=>$intLegalAdvocateOrgId);
			$arrInstPayBillDetails=$objInsLegalManager->GetAdvocateFeeDetails($arrSrchBillPayData);
		
			
			$arrLegalCaseNotice=$objInsLegalManager->GetLegalCasesNotice($arrSrchData);
			
			//echo '<pre>'; print_r($arrLegalCaseData);
			
			?>
			
			<div class="box-body db-padding-5">
				<div class="box-body table-responsive no-padding">
					<h5 style="text-align:left;color:#333333">Case Details</h5>
					<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
							<tr class="table-heading">
								<th>#</th>
								<th>Case Details</th>
								<th>Advocate/Court Details</th>
								<th>Party Details</th>
							</tr>
					  <?php
						if(ApexCount($arrLegalCaseData)>0)
						{
							$i=1;
							foreach($arrLegalCaseData as $caseVal)
							{
								$intLagalCaseId=$caseVal->LEGAL_CASE_ID;
								
								$intLegalPartyId=$caseVal->LEGAL_PARTY_ID;
													
								$arrPartyData=array();
								
								if($intLegalPartyId!='')
								{
									$arrSrchData=array('intLegalPartyId'=>$intLegalPartyId);
									$arrPartyData=$objInsLegalManager->GetPartyInfo($arrSrchData);
								}
								
								?>
								<tr width="100%">
									<th><?php echo $i++;?></th>
									<th>
									
								
										<span style="font-weight:700;">Case By : </span> <?php echo $caseVal->CASE_BY;?><br/> 
										<span style="font-weight:700;">Case Type : </span> <?php echo $caseVal->CASE_TYPE;?><br/> 
										<span style="font-weight:700;">Name Of Authority : </span> <?php echo $caseVal->NAME_OF_AUTHORITY;?><br/> 
										<span style="font-weight:700;">Case No. : </span> <?php echo $caseVal->CASE_NO;?><br/> 
										<span style="font-weight:700;">Case Date : </span> <?php echo $caseVal->CASE_REGISTRATION_DATE;?><br/> 
										<span style="font-weight:700;">Case Status : </span> <?php echo $caseVal->STATUS;?><br/> 
										<span style="font-weight:700;">Case Title : </span> <?php echo $caseVal->CASE_TITLE;?><br/> 
										<span style="font-weight:700;">Case  File No. : </span> <?php echo $caseVal->CASE_INS_FILE_NO;?><br/> 
										<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
									</th>
									<th>
										<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
										<span style="font-weight:700;">Court Office : </span> <?php echo $caseVal->COURT_OFFICE_NAME;?><br/> 
										<span style="font-weight:700;">Advocate Name : </span> <?php echo $caseVal->ADVOCATE_NAME;?><br/> 
										<span style="font-weight:700;">Advocate Email : </span> <?php echo $caseVal->ADVOCATE_EMAIL;?><br/> 
										<span style="font-weight:700;">Advocate Phone : </span> <?php echo $caseVal->ADVOCATE_PH_NO;?><br/> 
										<span style="font-weight:700;">Advocate Address : </span> <?php echo $caseVal->ADVOCATE_ADDRESS;?><br/>
									</th>
									
									<th>
										
										<span style="font-weight:700;">Other Party Name : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/> 
										<span style="font-weight:700;">Other Party Advocate : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_NAME;?><br/> 
										
										<span style="font-weight:700;">Other Party Advocate Email : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_EMAIL;?><br/>
										
										<span style="font-weight:700;">Other Party Advocate Phone : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_PH;?><br/>
										<span style="font-weight:700;">Address : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/>
										<?php
										if(ApexCount($arrPartyData)>0)
										{
											echo '<span style="font-weight:700;">Party Type : </span>';
										
											foreach($arrPartyData as $partyType=>$arrVal)
											{
												$member='';
												foreach($arrVal as $vales)
												{
												
													if($partyType=='Other Organization')
														$member.=','.$vales->ORGANIZATION_NAME;
													else
														$member.=','.$vales->INDIVIDUAL_CONTACT_PERSON_NAME;	
												}
												
												$member=ltrim($member,',');
												
											?>
												 
												<?php echo $partyType.' ('.$member.')';?><br/>
											<?php
											}
										}
										?>
									</th>
								</tr>
								<?php
							}
						}
					  ?>
					</table>
					
					<h5 style="text-align:left;color:#333333">Notice Details</h5>
					<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
						<tr  class="table-heading">
							<th width="8%">S.No.</th>
							<th width="34%">Reply</th>
							<th width="15%">Under Section Act</th>
							<th width="14%">Date of Reply</th>
							<th width="14%">Days Replied</th>
							<th width="14%">Docs</th>
						</tr>
						
						
						<?php
						
						$index=1;
						if(ApexCount($arrLegalCaseNotice)>0)
						{
							foreach($arrLegalCaseNotice as $vales)
							{
								//echo "<pre>"; print_r($arrCaseHearingListVal); 
								?>
								<tr>
									<td><?php echo $index++;?></td>
									<td><?php echo $vales->REPLY;?></td>
									<td><?php echo $vales->UNDER_SECTION_ACT;?></td>
									<td>
									
									<?php
										if($vales->DATE_OF_REPLY!='')
											echo $DATE_OF_REPLY=date('Y-m-d',strtotime($vales->DATE_OF_REPLY));
									 ?>
									</td>
									<td><?php echo $vales->PERIOD_OF_DAYS_REPLIED;?></td>
									
									<td>
									<?php
											$noticDoc=LEGAL_CASE_NOTICE.$vales->REPLY_ID.'.'.$vales->DOC_EXT;
											if(is_file($noticDoc)  && $vales->REPLY_ID!='')
											{
											
												?>
												<a href="<?php echo $noticDoc;?>" target="_blank" class="btn btn-warning btn-sm" > <i class="fa fa-eye"></i></a>
												<?php
											}
											else
											{
												?>
												<p style="color:red;"> No Docs exists..</p>
												<?php
											}
									 ?>
									</td>
								</tr>
								<?php
							}
						}
						else
						{
							?>
							<tr style="background-color:whitesomoke">
								<td colspan="7" style="color:#FF0000">No Data Found</td>
							</tr>
							<?php
						}	
						?>
					</table>
					
						 								
					
					
					
					<h5 style="text-align:left;color:#333333">Hearing Details</h5>
					<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
						<tr  class="table-heading">
							<th width="8%">S.No.</th>
							<th width="34%">Details</th>
							<th width="15%">Hearing date</th>
							<th width="14%">Hearing Time</th>
							<th width="15%">Next Hearing date</th>
							<th width="14%">Next Hearing Time</th>
						</tr>
						<?php
						$arrCseHearData=array('intLegalCaseId'=>$intLegalCaseId);
					
						$arrCaseHearingList=$objInsLegalManager->GetCaseHearingDataByInsId($arrCseHearData);
						//echo "<pre>"; print_r($arrCaseHearingList); 
						$index=1;
						if(ApexCount($arrCaseHearingList)>0)
						{
							foreach($arrCaseHearingList as $arrCaseHearingListVal)
							{
								//echo "<pre>"; print_r($arrCaseHearingListVal); 
								?>
								<tr>
									<td><?php echo $index++;?></td>
									<td><?php echo $arrCaseHearingListVal->LEGAL_CASE_HEARING_DETAILS;?></td>
									<td>
									
									<?php
										if($arrCaseHearingListVal->LEGAL_CASE_HEARING_DATE!='')
											echo $LEGAL_CASE_HEARING_DATE=date('Y-m-d',strtotime($arrCaseHearingListVal->LEGAL_CASE_HEARING_DATE));
									 ?>
									</td>
									<td>
									<?php
										if($arrCaseHearingListVal->LEGAL_CASE_HEARING_TIME!='')
											echo $LEGAL_CASE_HEARING_TIME=date('H:i:s',strtotime($arrCaseHearingListVal->LEGAL_CASE_HEARING_TIME));
									 ?>
									</td>
									<td>
									<?php
										if($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_DATE!='')
										echo $LEGAL_CASE_NEXT_HEARING_DATE=date('Y-m-d',strtotime($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_DATE));
									 ?>
									</td>
									<td>
									<?php
										if($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_TIME!='')
										echo $LEGAL_CASE_NEXT_HEARING_TIME=date('H:i:s',strtotime($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_TIME));
									 ?>
									</td>
								</tr>
								<?php
							}
						}
						else
						{
							?>
							<tr style="background-color:whitesomoke">
								<td colspan="7" style="color:#FF0000">No Data Found</td>
							</tr>
							<?php
						}	
						?>
					</table>
					
					<h5 style="text-align:left;color:#333333">Billing Details</h5>
					<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
						<tr width="100%" class="table-heading" >
							<th>#</th>
							<th>Case Title</th>
							<th>Bill Date</th>
							<th>Total Amt</th>
							<th>Case Status</th>
							<th>Action</th>
						</tr>
						<?php
						$count=1;
						if(ApexCount($arrInstPayBillDetails)>0)
						{
							
							foreach($arrInstPayBillDetails as $arrInstPayBillValues)
							{
								//echo '<pre>';print_r($arrInstPayBillValues);
								
								
								$arrSrchBillPayData=array('intLegalCaseId'=>$intLegalCaseId, 
								'intLegalAdvocateOrgId'=>$intLegalAdvocateOrgId, 
								'legalCaseBillingId'=>$arrInstPayBillValues->LEGAL_CASE_BILLING_ID);	
								//echo '<pre>';print_r($arrSrchBillPayData);die;
								$arrBillPaymentData=$objInsLegalManager->GetAdvocateBillingPaymentId($arrSrchBillPayData);
								?>
								<tr>
									<td><?php echo $count++; ?></td>
									
									<td><?php echo $arrInstPayBillValues->CASE_TITLE; ?></td>
									
									<td><?php echo $arrInstPayBillValues->CASE_BILL_DATE; ?></td>
									<td><?php echo $arrInstPayBillValues->CASE_BILL_TOTAL_AMT;?></td>
									<td><?php echo $arrInstPayBillValues->STATUS; ?></td>
									<?php 
									if($arrInstPayBillValues->LEGAL_CASE_BILLING_ID ==$arrBillPaymentData[0]->LEGAL_CASE_BILLING_ID)
									{
										?>
										<td width="32%" style="text-align:left">Fees has been Paid.</td>
										<?php 
									}
									else
									{
										?>
										<td width="32%" style="text-align:left">Fees yet not Paid.</td>
										<?php 		
									}
									?>
								</tr>
								<?php
							}
						}
						else
						{
							?>
							<tr>
								<th colspan="8" style="color:#FF0000">No Advocate Fees Found.</th>
							</tr>
							<?php
						}
						?>	
					</table>
				</div>
			</div>
			<?php
		}
		elseif($action=='AddEdit')
		{			   
		    
			$status=$paramArray['status'];
			$year=$paramArray['year'];
			$CaseNo=$paramArray['CaseNo'];
			$arrEmpSrchData=array();
			$arrApproveEmpData=$objUserManager->GetInsEmpDetailsByInsId($arrEmpSrchData);
			$arrLegalCaseData=array();
			//echo "<pre>"; print_r($paramArray); die;
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			//echo "<pre>"; print_r($arrApproveEmpData); die;
			$arrSrchData=array('intLegalCaseId'=>$intLegalCaseId);
			if($intLegalCaseId!='')
			{
				
				//echo "<pre>"; print_r($arrSrchData);
				$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
				
				$caseScanDocPath=LEGAL_CASE_FILES.$intLegalCaseId.'.'.$arrLegalCaseData[0]->CASE_SCAN_DOC_EXT;
			}	
			
			$arrTypeCase=$objInsLegalManager->GetTypeOfCases($arrSrchData);
			
			$arrLegalCaseNotice=$objInsLegalManager->GetLegalCasesNotice($arrSrchData);
			$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
			?>
			<form action="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=InsertUpdate&status='.$status.'&year='.$year.'&CaseNo='.$CaseNo) ?>" method="post" enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
			<input type="hidden" name="intLegalCaseId" id="intLegalCaseId" value="<?php echo $intLegalCaseId;?>">
			<input type="hidden" name="caseScanOldDocument" id="caseScanOldDocument" value="<?php echo $arrLegalCaseData[0]->CASE_SCAN_DOC_EXT;?>">
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<h4 style="text-align:center">Add/Edit Case</h4>
					<div class="heading-line"></div>
				</div>
			
				
				
				<?php
					$noticCount=ApexCount($arrLegalCaseNotice);
					
					if($noticCount==0 || $noticCount=='')
						$noticCount=1;
				?>
				
				
				
				
				
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
						<section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Details</font></h4>
								</div>
								<div class="box-body db-padding-10">
									<div class="row">
										<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													
													
													<label for="Objective">Case Type<span style="color:#FF0000">*</span></label>
													<select type="text" name="caseType" id="caseType" class="form-control" required onchange="checkType(this.value)">
														<option value="">Select</option>		
														<option value="Pre Letigation" <?php if('Pre Letigation'==$arrLegalCaseData[0]->CASE_TYPE){ echo 'selected';} ?>>Pre Litigation</option>
														<option value="Letigation" <?php if('Letigation'==$arrLegalCaseData[0]->CASE_TYPE){ echo 'selected';} ?>>Litigation</option>
														
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Case File No.</label>
													<input type="text" name="caseFileNo" id="caseFileNo" class="form-control" onkeypress="return isNumberKey(event)"  value="<?php echo $arrLegalCaseData[0]->LEGAL_PARTY_ADVOCATE_EMAIL;?>">
														
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Case No.</label>
													<input type="text" name="caseNo" id="caseNo" class="form-control"  value="<?php echo $arrLegalCaseData[0]->CASE_INS_FILE_NO;?>">
														
												</div>
											</div>
									
											<div class="colo-md-12 col-sm-12">
											   <div class="form-group has-feedback" >
													<label for="Objective">Case Details</label>
													<textarea name="caseDetails" id="caseDetails" class="form-control ckeditor"><?php echo $arrLegalCaseData[0]->CASE_DETAILS;?></textarea>
												</div>
											</div>
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Case Scan Document</label>
													<input type="file" name="caseScanDocument" id="caseScanDocument" class="form-control" onchange="return fileValidation('caseScanDocument','2')" accept="<?php echo ApexImplode(', ', $validDocumentExtAccept);  ?>">
													<?php
													//echo 'sss = '.$caseScanDocPath;
													if(is_file($caseScanDocPath)  && $intLegalCaseId!='')
													{
													
														?>
														<a href="<?php echo $caseScanDocPath;?>" target="_blank" class="btn btn-warning btn-sm" > <i class="fa fa-eye"></i></a>
														<?php
													}
													else
													{
														?>
														<p style="color:red;"> No file exists..</p>
														<?php
													}
													?>	
												</div>
											</div>
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													
													<label for="Objective">Reponsible Person</label>
													<div id="empDepartmentDiv">
														<select type="text" name="intEmployeeId" id="intEmployeeId" class="form-control">	
															<option value="">Select</option>	
															<?php
															if(ApexCount($arrApproveEmpData)>0)
															{
																foreach($arrApproveEmpData as $empVal)
																{
																	?>
																	<option value="<?php echo $empVal->USER_ID.'@@'.$empVal->EMAIL.'@@'.$empVal->USER_NAME;?>" <?php if($empVal->USER_ID==$arrLegalCaseData[0]->CASE_INS_RESPONSIABLE_PERSON_ID){ echo 'selected';}?>><?php echo $empVal->USER_NAME;?></option>
																	<?php
																}
															}
															?>
														</select>
													</div>	
												</div>
											</div>
											
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Status</label>
												<select name="strStatus" id="strStatus" class="form-control">
													<option value="">Select</option>
													<option value="Active" <?php if($arrLegalCaseData[0]->STATUS=="Active") echo 'selected'; ?>>Active</option>
													<option value="In-Active" <?php if($arrLegalCaseData[0]->STATUS=="In-Active") echo 'selected'; ?>>In-Active</option>
													<option value="Won" <?php if($arrLegalCaseData[0]->STATUS=="Won") echo 'selected'; ?>>Won</option>
													<option value="Lost" <?php if($arrLegalCaseData[0]->STATUS=="Lost") echo 'selected'; ?>>Lost</option>
													<option value="On-Hold" <?php if($arrLegalCaseData[0]->STATUS=="On-Hold") echo 'selected'; ?>>On-Hold</option>
												</select>                                
											</div>
										</div>
										
										
										<?php /*?>AKKI<?php */?>
										
										<script>
										function OpenNewBox(val)
										{
											if(val=='New')
											{
												document.getElementById('type_of_cases_old').style.display='block';
											}
											else
											{
												document.getElementById('type_of_cases_old').style.display='none';
											}
										}
										</script>
										
										
										</div>
										<div id="additional" style="display:<?php if($arrLegalCaseData[0]->CASE_TYPE!='Pre Letigation') { echo 'none';} ?>">
										<div class="row">
										<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
												<label for="Objective">Type Of Cases</label>
													<select type="text" name="type_of_cases" id="type_of_cases" class="form-control" onchange="OpenNewBox(this.value)">	
														<option value="">Select</option>	
														<option value="New">New</option>	
														<?php
														if(ApexCount($arrTypeCase)>0)
														{
															foreach($arrTypeCase as $typeCase)
															{
																?>
																<option value="<?php echo $typeCase->TYPE_OF_CASES;?>" <?php if($typeCase->TYPE_OF_CASES==$arrLegalCaseData[0]->TYPE_OF_CASES){ echo 'selected';}?>><?php echo $typeCase->TYPE_OF_CASES;?></option>
																<?php
															}
														}
														?>
													</select>
													
													<input type="text"  name="type_of_cases_old" id="type_of_cases_old" style="display:none" class="form-control" />
													
												</div>
											</div>
										<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
												<label for="Objective">Department</label>
													<select type="text" name="department_responsible_id" id="department_responsible_id" class="form-control">	
														<option value="">Select</option>	
														<?php
														if(ApexCount($arrDeptData)>0)
														{
															foreach($arrDeptData as $arrDeptVal)
															{
																?>
																<option value="<?php echo $arrDeptVal->DEPARTMENT_ID;?>" <?php if($arrDeptVal->DEPARTMENT_ID==$arrLegalCaseData[0]->DEPARTMENT_RESPONSIBLE_ID){ echo 'selected';}?>><?php echo $arrDeptVal->NAME;?></option>
																<?php
															}
														}
														?>
													</select>
												</div>
											</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Sub Type Of Cases</label>
													<input type="text" name="sub_type_of_cases" id="sub_type_of_cases" class="form-control"  value="<?php echo $arrLegalCaseData[0]->SUB_TYPE_OF_CASES;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Compalain</label>
													<input type="text" name="compalain" id="compalain" class="form-control"  value="<?php echo $arrLegalCaseData[0]->COMPALAIN;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Opponent</label>
													<input type="text" name="opponent" id="opponent" class="form-control"  value="<?php echo $arrLegalCaseData[0]->OPPONENT;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Incident Date</label>
													<input type="date" name="incident_date" id="incident_date" class="form-control"  value="<?php echo $arrLegalCaseData[0]->INCIDENT_DATE;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Complaint Date</label>
													<input type="date" name="complaint_date" id="complaint_date" class="form-control"  value="<?php echo $arrLegalCaseData[0]->COMPLAINT_DATE;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Response_due_date</label>
													<input type="date" name="response_due_date" id="response_due_date" class="form-control"  value="<?php echo $arrLegalCaseData[0]->RESPONSE_DUE_DATE;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Place</label>
													<input type="text" name="place" id="place" class="form-control"  value="<?php echo $arrLegalCaseData[0]->PLACE;?>">
												
											</div>
										</div>
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Region</label>
													<input type="text" name="region" id="region" class="form-control"  value="<?php echo $arrLegalCaseData[0]->REGION;?>">
												
											</div>
										</div>	
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Agreement</label>
													<input type="text" name="agreement" id="agreement" class="form-control"  value="<?php echo $arrLegalCaseData[0]->AGREEMENT;?>">
												
											</div>
										</div>	
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Liability</label>
													<input type="text" name="liability" id="liability" class="form-control"  value="<?php echo $arrLegalCaseData[0]->LIABILITY;?>">
												
											</div>
										</div>	
										<div class="colo-md-12 col-sm-12">
										   <div class="form-group has-feedback" >
												<label for="Objective">Comments</label>
													<input type="text" name="Comments" id="Comments" class="form-control"  value="<?php echo $arrLegalCaseData[0]->COMMENTS;?>">
												
											</div>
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
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Advocate/Court Details</font></h4>
								</div>
								<div class="box-body db-padding-10">
									<div class="row">	
											
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													
													
													<label for="Objective">Advocate<span style="color:#FF0000">*</span></label>
													<select type="text" name="intAdvocateId" id="intAdvocateId" class="form-control" required>	
														<option value="">Select</option>	
														<?php
														if(ApexCount($arrAdvData)>0)
														{
															foreach($arrAdvData as $adVal)
															{
																?>
																<option value="<?php echo $adVal->LEGAL_ADVOCATE_ID.'@@'.$adVal->ADVOCATE_EMAIL.'@@'.$adVal->ADVOCATE_NAME;?>" <?php if($adVal->LEGAL_ADVOCATE_ID==$arrLegalCaseData[0]->LEGAL_ADVOCATE_ID){ echo 'selected';}?>><?php echo $adVal->ADVOCATE_NAME;?></option>	  
																<?php
															}
														}
														?>
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
												
													<label for="Objective">Court<span style="color:#FF0000">*</span></label>
													<select type="text" name="intCourtId" id="intCourtId" class="form-control" required>	
														<option value="">Select</option>	
														<?php
														if(ApexCount($arrCourtData)>0)
														{
															foreach($arrCourtData as $courtVal)
															{
																?>
																<option value="<?php echo $courtVal->LEGAL_COURT_ID.'@@'.$courtVal->COURT_NAME;?>" <?php if($courtVal->LEGAL_COURT_ID==$arrLegalCaseData[0]->LEGAL_COURT_ID){ echo 'selected';}?>><?php echo $courtVal->COURT_NAME;?></option>	
																<?php
															}
														}
														?>
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
												
													<label for="Objective">Filling Date</label><span style="color:#FF0000">*</span>
													<input type="date" name="registrationDate" id="registrationDate" class="form-control" value="<?php  if($arrLegalCaseData[0]->CASE_REGISTRATION_DATE!=''){ echo date('Y-m-d',strtotime($arrLegalCaseData[0]->CASE_REGISTRATION_DATE));} ?>" required>
												</div>
											</div>
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													
													<label for="Objective">Court Department</label>
													<input type="text" name="courtDepartment" id="courtDepartment" class="form-control" value="<?php echo $arrLegalCaseData[0]->COURT_DEPARTMENT_NAME;?>">
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Court Unit Name</label>
													<input type="text" name="courtUnitName" id="courtUnitName" class="form-control" value="<?php echo $arrLegalCaseData[0]->COURT_UNIT_NAME;?>">
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Court Address</label>
													<input type="text" name="courtOfficeName" id="courtOfficeName" class="form-control" value="<?php echo $arrLegalCaseData[0]->COURT_OFFICE_NAME;?>">
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Court Government</label>
													<select name="courtGoverment" id="courtGoverment" class="form-control">
														<option value="">Select </option>
														<option value="Responded"  <?php if('Responded'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Responded</option>
														<option value="Respondent"  <?php if('Respondent'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Respondent</option>
														<option value="Appellant"  <?php if('Appellant'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Appellant</option>
														<option value="Petitioner"  <?php if('Petitioner'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Petitioner</option>
														<option value="Applicant"  <?php if('Applicant'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Applicant</option>
														<option value="plaintiff"  <?php if('plaintiff'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>plaintiff</option>
														<option value="Defendant"  <?php if('Defendant'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Defendant</option>
														<option value="Accused"  <?php if('Accused'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>Accused</option>
														<option value="NA"  <?php if('NA'==$arrLegalCaseData[0]->COURT_GOVERNMENT){ echo 'selected';}?>>NA</option>
														
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Case Title<span style="color:#FF0000">*</span></label>
													<input type="text" name="caseTitle" id="caseTitle" class="form-control" required value="<?php echo $arrLegalCaseData[0]->CASE_TITLE;?>">
													
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Legal Party Organization</label>
													<input type="text" name="LegalPartyOrgName" id="LegalPartyOrgName" class="form-control"  value="<?php echo $arrLegalCaseData[0]->LEGAL_PARTY_ADVOCATE_ORG_NAME;?>">
														
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Other party Advocate</label>
													<input type="text" name="LegalPartyAdvocateName" id="LegalPartyAdvocateName" class="form-control"  value="<?php echo $arrLegalCaseData[0]->LEGAL_PARTY_ADVOCATE_NAME;?>">
														
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Other party Advocate Email</label>
													<input type="text" name="LegalPartyAdvocateEmail" id="LegalPartyAdvocateEmail" class="form-control"  value="<?php echo $arrLegalCaseData[0]->LEGAL_PARTY_ADVOCATE_EMAIL;?>">
														
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<label for="Objective">Other party Advocate Phone #</label>
													<input type="text" maxlength="10" name="LegalPartyAdvocatePhone" id="LegalPartyAdvocatePhone" class="form-control" onkeypress="return isNumberKey(event)"  value="<?php echo $arrLegalCaseData[0]->LEGAL_PARTY_ADVOCATE_PH;?>">
														
												</div>
											</div>
										</div>
								</div>
							</div>
						</section>
					</aside>
				</div>

				<div class="colo-md-12 col-sm-12 db-padding-bottom-25" style="display:<?php if($arrLegalCaseData[0]->CASE_TYPE!='Pre Letigation') { echo 'none';} ?>" id="letig">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:80px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Notice</font></h4>
									</div>
									<div class="box-body db-padding-10">
										<div class="row">	
											<div class="colo-md-12 col-sm-12">
												   <div class="form-group has-feedback" >
														<label for="Objective">Received from: Name of authority ( ex.GST, Income tax, Lawyer) 
	<span style="color:#FF0000">*</span></label>
														<input type="text" name="name_of_authority" id="name_of_authority" class="form-control" value="<?php echo $arrLegalCaseData[0]->NAME_OF_AUTHORITY;?>">
													</div>
												</div>
										</div>
											
										<?php
										
										
										for($n=1; $n<=$noticCount; $n++)
										{
										?>	
											<div class="row">	
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">Reply <?php echo $n;?><span style="color:#FF0000">*</span></label>
															<input type="text" name="reply_<?php echo $n;?>" id="reply_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->REPLY;?>">
														</div>
													</div>
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">Under which section and act <?php echo $n;?></label>
		
		
															<input type="text" name="under_section_act_<?php echo $n;?>" id="under_section_act_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->UNDER_SECTION_ACT;?>">
														</div>
													</div>
													
													
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">Date of reply <?php echo $n;?></label>
															<input type="date" name="date_of_reply_<?php echo $n;?>" id="date_of_reply_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->DATE_OF_REPLY;?>">
														</div>
													</div>
													
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">No of days to be replied <?php echo $n;?></label> 
		
															<input type="number" name="period_of_days_replied_<?php echo $n;?>" id="period_of_days_replied_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->PERIOD_OF_DAYS_REPLIED;?>">
														</div>
													</div>
													
													
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">Amount involved <?php echo $n;?></label> 
		
															<input type="number" name="amount_involved_<?php echo $n;?>" id="amount_involved_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->AMT_INVOLVED;?>"> 
														</div>
													</div>
													
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">CaseID / Document Ref No<?php echo $n;?></label> 
		
															<input type="text" name="case_id_<?php echo $n;?>" id="case_id_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->CASE_ID;?>">
														</div>
													</div>
													
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">Provision Made <?php echo $n;?></label> 
		
															<input type="text" name="provision_made_<?php echo $n;?>" id="provision_made_<?php echo $n;?>" class="form-control" value="<?php echo $arrLegalCaseNotice[$n-1]->PROVISION_MADE;?>">
														</div>
													</div>
													
													
													<div class="colo-md-3 col-sm-3">
													   <div class="form-group has-feedback" >
															<label for="Objective">documnet <?php echo $n;?></label>
		
															<input type="file" name="doc_ext_<?php echo $n;?>" id="doc_ext_<?php echo $n;?>" class="form-control" >
																<input type="hidden" name="doc_ext_old_<?php echo $n;?>" id="doc_ext_old_<?php echo $n;?>" class="form-control"  value="<?php echo $arrLegalCaseNotice[$n-1]->DOC_EXT;?>">
																<input type="hidden" name="reply_id_<?php echo $n;?>" id="reply_id_<?php echo $n;?>" class="form-control"  value="<?php echo $arrLegalCaseNotice[$n-1]->REPLY_ID;?>">
																
															<?php
															 $noticDoc=LEGAL_CASE_NOTICE.$arrLegalCaseNotice[$n-1]->REPLY_ID.'.'.$arrLegalCaseNotice[$n-1]->DOC_EXT;
															if(is_file($noticDoc)  && $arrLegalCaseNotice[$n-1]->REPLY_ID!='')
															{
															
																?>
																<a href="<?php echo $noticDoc;?>" target="_blank" class="btn btn-warning btn-sm" > <i class="fa fa-eye"></i></a>
																<?php
															}
															else
															{
																?>
																<p style="color:red;"> No file exists..</p>
																<?php
															}
																
															?>
																
															
														</div>
													</div>
													</div>
										<?php
										}
										?>	
										<div id="noticDiv_<?php echo $n-1;?>"> 
										
										</div>	
										<div class="row">
											<div class="colo-md-12 col-sm-12" style="text-align:right">
												<div class="form-group has-feedback">
													<label for="Objective">&nbsp;</label>
													<div>
														<input type="hidden" name="addMoreNotic" id="addMoreNotic" value="<?php echo $n-1;?>">
														<a class="btn btn-addmore btn-xs" onclick="addMoreNoticData()"  title="Add More"><i class="fa fa-plus"></i></a>
														<a class="btn btn-remove btn-xs" onClick="removeMoreNoticData()" title="Remove"><i class="fa fa-minus"></i></a>
													</div>	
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
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Parties Details</font></h4>
								</div>
								<div class="box-body db-padding-10">
									<div class="row">	
										
										<div class="colo-md-4 col-sm-4">
										   <div class="form-group has-feedback" >
												<label for="Objective">Case By</label><span style="color:#FF0000" id="CaseById">*</span>
												<select name="CaseBy" id="CaseBy" class="form-control" required>
													<option value="">Select</option>
													<option value="By Brinks" <?php if($arrLegalCaseData[0]->CASE_BY=="By Brinks") echo 'selected'; ?>>By Brinks</option>
													<option value="Against Brinks" <?php if($arrLegalCaseData[0]->CASE_BY=="Against Brinks") echo 'selected'; ?>>Against Brinks</option>
												</select>                                
											</div>
										</div>
										
										<?php
											$arrPartyAdded=explode(',',$arrLegalCaseData[0]->LEGAL_PARTY_ID); 
											
											$totalCountAd=ApexCount($arrPartyAdded);
											
											if($totalCountAd==0 || $totalCountAd=='')
												$totalCountAd=1;
											
											for($p=1; $p<=$totalCountAd; $p++)
											{	
											?>
												<div class="colo-md-4 col-sm-4">
												   <div class="form-group has-feedback" >
														<label for="Objective">Parties <?php echo $p;?><span style="color:#FF0000" id="partyTypeId<?php echo $p;?>">*</span></label>
														<select name="partyType_<?php echo $p;?>" id="partyType_<?php echo $p;?>" required  class="form-control">
															<option value="">Select Parties</option>
															<?php
															if(ApexCount($arrPartiesData))
															{
																foreach($arrPartiesData as $partyType=>$pValArray)
																{
																	?>
																	<optgroup label="<?php echo $partyType;?>" style="font-weight:800">
																	<?php
																	foreach($pValArray as $pVal)
																	{
																		if($partyType=='Other Organization')	
																			$name=$pVal->ORGANIZATION_NAME;	
																		else
																			$name=$pVal->INDIVIDUAL_CONTACT_PERSON_NAME;				
																		?>
																		<option value="<?php echo $pVal->LEGAL_PARTY_ID.'@@'.$name;?>" <?php if($pVal->LEGAL_PARTY_ID==$arrPartyAdded[$p-1]){ echo 'selected';}?>><?php echo $name;?></option>
																		<?php
																	}
																	
																	?>
																	</optgroup>
																	<?php
																}
															} 
															?>
														</select>
													</div>
												</div>
											<?php
											}
											?>
										
										<div  class="colo-md-4 col-sm-4" id="MultiParty_<?php echo $p-1;?>">
										
										</div>
										
									</div>
									
								<div class="row">
									<div class="colo-md-12 col-sm-12" style="text-align:right">
										<div class="form-group has-feedback">
											<label for="Objective">&nbsp;</label>
											<div>
												<input type="hidden" name="addMoreParty" id="addMoreParty" value="<?php echo $p-1;?>">
												<a class="btn btn-addmore btn-xs" onclick="addMorePartyData()"  title="Add More"><i class="fa fa-plus"></i></a>
												<a class="btn btn-remove btn-xs" onClick="removeMorePartyData()" title="Remove"><i class="fa fa-minus"></i></a>
											</div>	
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
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Approve Person 1 Information
</font></h4>
								</div>
								<div class="box-body db-padding-10">
									<div class="row">	
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<br/>	
													<label for="Objective">Person Name</label>
													<select name="intCaseApprovePerson1" id="caseApprovePerson1" class="form-control">
														<option value="">Select</option>
														<?php
															if(ApexCount($arrApproveEmpData)>0)
															{
																foreach($arrApproveEmpData as $empVal)
																{
																	?>
																	<option value="<?php echo $empVal->USER_ID;?>"  <?php if($empVal->USER_ID==$arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON1_ID){ echo "selected"; }?>>&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $empVal->USER_NAME;?></option>
																	<?php
																}
															}	
														?>
													</select>
												</div>
											</div>
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<br/>	
													<label for="Objective">Case Status</label>
													<select type="text" name="statusPerson1" id="statusPerson1" class="form-control">	
														<option value="">Select</option>	
														<option value="Approved"  <?php if('Approved'==$arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON1_STATUS){ echo "selected"; }?>>Approved</option>	
														<option value="Denied"  <?php if('Denied'==$arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON1_STATUS){ echo "selected"; }?>>Denied</option>	
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<br/>	
													<label for="Objective">Case Approve Date</label>
													<input type="date" name="dateApprovePerson1" id="dateApprovePerson1" class="form-control"   value="<?php  if($arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON1_ACTION_DATE!=''){ echo date('Y-m-d',strtotime($arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON1_ACTION_DATE));} ?>" />	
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
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Approve Person 2 Information</font></h4>
								</div>
								<div class="box-body db-padding-10">
									<div class="row">	
											
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<br/>	
													<label for="Objective"> Person Name</label>
													<select name="intCaseApprovePerson2" id="intCaseApprovePerson2" class="form-control" >
														<option value="">Select</option>
														<?php
															if(ApexCount($arrApproveEmpData)>0)
															{
																foreach($arrApproveEmpData as $empVal)
																{
																	?>
																	<option value="<?php echo $empVal->USER_ID;?>"  <?php if($empVal->USER_ID==$arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON2_ID){ echo "selected"; }?>>&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $empVal->USER_NAME;?></option>
																	<?php
																}
															}	
														?>
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<br/>	
													<label for="Objective">Case Status</label>
													<select type="text" name="statusPerson2" id="statusPerson2" class="form-control">	
														<option value="">Select</option>	
														<option value="Approved" <?php if('Approved'==$arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON2_STATUS){ echo "selected"; }?>>Approved</option>	
														<option value="Denied" <?php if('Denied'==$arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON2_STATUS){ echo "selected"; }?>>Denied</option>	
													</select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
											   <div class="form-group has-feedback" >
													<br/>	
													<label for="Objective">Case Approve Date</label>
													<input type="date" name="dateApprovePerson2" id="dateApprovePerson2" class="form-control"    value="<?php  if($arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON2_ACTION_DATE!=''){ echo date('Y-m-d',strtotime($arrLegalCaseData[0]->CASE_INS_APPROVE_PERSON2_ACTION_DATE));} ?>">	
												</div>
											</div>
										</div>
								</div>
							</div>
						</section>
					</aside>
				</div>
				
				<?php
				if($_SESSION['Edit'] == 'Yes' && $_SESSION['Add'] == 'Yes')
				{
				?>
			
				<div class="colo-md-12 col-sm-12">
					<div class="form-group has-feedback" >
						<button type="submit" class="btn btn-submit btn-xs">Submit</button>
						<button type="reset" class="btn btn-reset btn-xs">Reset</button>
				   
						<a class="btn btn-cancel btn-xs" href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=Search&intInsId='.$intInstituteSrchId.'&status='.$status.'&year='.$year.'&CaseNo='.$CaseNo)?>">Cancel</a>
					</div>
				</div>
				<?php
				}
				//echo "<pre>"; print_r($arrLegalCaseData); 
				
				?>
			</div>
			</form>
			<script src="../ckeditor/ckeditor.js"></script>
			<script src="../ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
			<script src="../../js/func_ajax.js"></script>	
			
            <script>
		
			
				function checkType(val)
				{
				
					addMoreParty=document.getElementById('addMoreParty').value;
				
				
				
					if(val=='Pre Letigation')
					{
						document.getElementById('letig').style.display='';
						document.getElementById('CaseBy').required=false;
						
						document.getElementById('additional').style.display='';
						
						document.getElementById('CaseById').innerHTML='';
						
						for(var i=1; i>=addMoreParty; i++)
						{
							document.getElementById('partyType_'+i).required=false;
							document.getElementById('partyTypeId'+i).innerHTML='';
						}
						
						
					}	
					else
					{
						document.getElementById('letig').style.display='none';
						document.getElementById('CaseBy').required=true;
						document.getElementById('CaseById').innerHTML='*';
						document.getElementById('additional').style.display='none';
						
						for(var i=1; i>=addMoreParty; i++)
						{
							document.getElementById('partyType_'+i).required=true;
							document.getElementById('partyTypeId'+i).innerHTML='*';
						}

					}	
						
				}
				  
				
				function addMoreNoticData()
				{	
					//getMoreRemarkCategory
					var j=document.getElementById('addMoreNotic').value;
					var div_id="noticDiv_"+j;
					callAjax(div_id,"../Ajax/addMoreNoticData.php", {
					params:"&row="+j,
					meth:"get",
					async:true,
					errorfunc:"ajaxError()" }
					);
					document.getElementById('addMoreNotic').value = Number(j)+1;
				}	
				
			    function removeMoreNoticData()
				{ 
					var j=document.getElementById('addMoreNotic').value;
					var a = Number(j)-1;
					var div_id = "noticDiv_"+a;
					document.getElementById(div_id).innerHTML = '';
					document.getElementById('addMoreNotic').value =a;
				}
			
			
				function addMorePartyData()
				{	
					//getMoreRemarkCategory
					var j=document.getElementById('addMoreParty').value;
					var div_id="MultiParty_"+j;
					callAjax(div_id,"../Ajax/getMorePartyData.php", {
					params:"&row="+j,
					meth:"get",
					async:true,
					errorfunc:"ajaxError()" }
					);
					document.getElementById('addMoreParty').value = Number(j)+1;
				}	
				
			    function removeMorePartyData()
				{ 
					var j=document.getElementById('addMoreParty').value;
					var a = Number(j)-1;
					var div_id = "MultiParty_"+a;
					document.getElementById(div_id).innerHTML = '';
					document.getElementById('addMoreParty').value =a;
				}
				
			</script> 
			
			<script>
				function CheckAllInstitute (val)
				{
					
					var xy=document.getElementById("intInstituteIds").value.split('-');
					if(document.getElementById("Institute").checked==true)
					{
						for(i=0;i<=xy.length;i++)
						{ 
							document.getElementById("Institute"+xy[i]).disabled=true;
						}
					}	
					
					if( document.getElementById("Institute").checked==false)
					{
						for(i=0;i<=xy.length;i++)
						{ 
							document.getElementById("Institute"+xy[i]).disabled=false;
						}	
					}		
					
				}
				
				function CheckAllAdvocateOrgInstitute(val)
				{
					
					var xy=document.getElementById("intInstituteAdvocateOrgIds").value.split('-');
					if(document.getElementById("InstituteAdvocateOrg").checked==true)
					{
						for(i=0;i<=xy.length;i++)
						{ 
							document.getElementById("InstituteAdvocateOrg"+xy[i]).disabled=true;
						}
					}	
					
					if( document.getElementById("InstituteAdvocateOrg").checked==false)
					{
						for(i=0;i<=xy.length;i++)
						{ 
							document.getElementById("InstituteAdvocateOrg"+xy[i]).disabled=false;
						}	
					}		
					
				}
				
				function showadvocateOrg(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('showAdvocateOrgDiv').style.display=''	
					}
					else
					{
						document.getElementById('showAdvocateOrgDiv').style.display='none';
					}
				}
				
				function showCountryName(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewCountryName').style.display=''	
						document.getElementById('strNewCountryName').required=true;
					}
					else
					{
						document.getElementById('strNewCountryName').style.display='none';
						document.getElementById('strNewCountryName').required=false;
					}
				}
				function showStateName(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewStateName').style.display=''	
						document.getElementById('strNewStateName').required=true;
					}
					else
					{
						document.getElementById('strNewStateName').style.display='none';
						document.getElementById('strNewStateName').required=false;
					}
				}
				function showDistrictName(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewDistrictName').style.display=''	
						document.getElementById('strNewDistrictName').required=true;
					}
					else
					{
						document.getElementById('strNewDistrictName').style.display='none';
						document.getElementById('strNewDistrictName').required=false;
					}
				}
				function GetEmpByDepartmentId(val)
				{
					callAjax('empDepartmentDiv', "../Ajax/getEmpByDepartmentId.php",  
					{
					params:"intDepartmentId="+val,
					meth:"get",
					async:true,
					startfunc:"s_function('empDepartmentDiv')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()" 
					}
					);
				}
			</script>
			<?php
		}
		elseif($action=='Hearing')
		{
			//echo "<pre>"; print_r($paramArray); 
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			$caseBy=$paramArray['caseBy'];
			$caseNo=$paramArray['caseNo'];
			$courtName=$paramArray['courtName'];
			$caseStatus=$paramArray['caseStatus'];
			$viewReport=$paramArray['viewReport'];
			
			$arrSrchData=array('intLegalCaseId'=>$intLegalCaseId);
			$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
			?>
			
			
			
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Details</font></h4>
								
								</div>
								
								
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
							<tr class="table-heading">
								<th>#</th>
								<th>Case Details</th>
								<th>Advocate/Court Details</th>
								<th>Party Details</th>
							</tr>
					  <?php
						if(ApexCount($arrLegalCaseData)>0)
						{
							$i=1;
							foreach($arrLegalCaseData as $caseVal)
							{
								$intLagalCaseId=$caseVal->LEGAL_CASE_ID;
								?>
								<tr width="100%">
									<th><?php echo $i++;?></th>
									<th>
										<span style="font-weight:700;">Case By : </span> <?php echo $caseVal->CASE_BY;?><br/> 
										<span style="font-weight:700;">Case Type : </span> <?php echo $caseVal->CASE_TYPE;?><br/> 
										<span style="font-weight:700;">Name Of Authority : </span> <?php echo $caseVal->NAME_OF_AUTHORITY;?><br/> 
										<span style="font-weight:700;">Case No. : </span> <?php echo $caseVal->CASE_NO;?><br/> 
										<span style="font-weight:700;">Case Date : </span> <?php echo $caseVal->CASE_REGISTRATION_DATE;?><br/> 
										<span style="font-weight:700;">Case Status : </span> <?php echo $caseVal->STATUS;?><br/> 
										<span style="font-weight:700;">Case Title : </span> <?php echo $caseVal->CASE_TITLE;?><br/> 
										<span style="font-weight:700;">Case  File No. : </span> <?php echo $caseVal->CASE_INS_FILE_NO;?><br/> 
										<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
									</th>
									<th>
										<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
										<span style="font-weight:700;">Court Office : </span> <?php echo $caseVal->COURT_OFFICE_NAME;?><br/> 
										<span style="font-weight:700;">Advocate Name : </span> <?php echo $caseVal->ADVOCATE_NAME;?><br/> 
										<span style="font-weight:700;">Advocate Email : </span> <?php echo $caseVal->ADVOCATE_EMAIL;?><br/> 
										<span style="font-weight:700;">Advocate Phone : </span> <?php echo $caseVal->ADVOCATE_PH_NO;?><br/> 
										<span style="font-weight:700;">Advocate Address : </span> <?php echo $caseVal->ADVOCATE_ADDRESS;?><br/>
									</th>
									
									<th>
										
										<span style="font-weight:700;">Other Party Org : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/> 
										<span style="font-weight:700;">Other Party Advocate : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_NAME;?><br/> 
										
										<span style="font-weight:700;">Other Party Advocate Email : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_EMAIL;?><br/>
										
										<span style="font-weight:700;">Other Party Advocate Phone : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_PH;?><br/>
										<span style="font-weight:700;">Address : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/>
									</th>
								</tr>
								<?php
							}
						}
					  ?>
					</table>	
							
						</div>
					</section>
					</aside>
				</div>	
			</div>	
			
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
						<section class="db-info-title">
							<div style="min-height:80px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Case Hearing</font></h4>
								
								</div>
								<span class="display-heading-right">
                                	<?php 
									$arrCseHearData=array('intLegalCaseId'=>$intLegalCaseId);
									//echo "<pre>"; print_r($arrCseHearData); 
									$arrCaseHearingList=$objInsLegalManager->GetCaseHearingDataByInsId($arrCseHearData);
									$MAX_HEARING_DATE=$arrCaseHearingList['DateCheck']['MAX_HEARING_DATE'];
									$MAX_HEARING_DATE_NEXT=$arrCaseHearingList['DateCheck']['MAX_HEARING_DATE_NEXT'];
									
									if($_SESSION['Add'] == 'Yes' &&  $_SESSION['VIEW_TYPE']=='')
									{
									?>
										<a class="btn btn-info btn-sm"  target="_blank" href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=AddHearing&intLegalCaseId='.$intLegalCaseId.'&caseBy='.$caseBy.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&MAX_HEARING_DATE='.$MAX_HEARING_DATE.'&MAX_HEARING_DATE_NEXT='.$MAX_HEARING_DATE_NEXT); ?>"  style="color:#FFFFFF"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								
								<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
									<tr  class="table-heading">
										<th width="8%">S.No.</th>
										<th width="34%">Details</th>
										<th width="15%">Hearing date</th>
										<th width="14%">Hearing Time</th>
										<th width="15%">Next Hearing date</th>
										<th width="14%">Next Hearing Time</th>
										<th width="14%" colspan="2" <?php echo $style; ?>>Action</th>
									</tr>
									<?php
									
									
									
									
									//echo "<pre>"; print_r($arrCaseHearingList); 
									$index=1;
									if(ApexCount($arrCaseHearingList)>0)
									{
										foreach($arrCaseHearingList as $key=>$arrCaseHearingListVal)
										{
											//echo "<pre>"; print_r($arrCaseHearingListVal); 
											
											if($key=='DateCheck')
												continue;
											
											?>
											<tr>
												<td><?php echo $index++;?></td>
												<td><?php echo $arrCaseHearingListVal->LEGAL_CASE_HEARING_DETAILS;?></td>
												<td>
												
												<?php
													if($arrCaseHearingListVal->LEGAL_CASE_HEARING_DATE!='')
														echo $LEGAL_CASE_HEARING_DATE=date('Y-m-d',strtotime($arrCaseHearingListVal->LEGAL_CASE_HEARING_DATE));
												 ?>
												</td>
												<td>
												<?php
													if($arrCaseHearingListVal->LEGAL_CASE_HEARING_TIME!='')
														echo $LEGAL_CASE_HEARING_TIME=date('H:i:s',strtotime($arrCaseHearingListVal->LEGAL_CASE_HEARING_TIME));
												 ?>
												</td>
												<td>
												<?php
													if($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_DATE!='')
													echo $LEGAL_CASE_NEXT_HEARING_DATE=date('Y-m-d',strtotime($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_DATE));
												 ?>
												</td>
												<td>
												<?php
													if($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_TIME!='')
													echo $LEGAL_CASE_NEXT_HEARING_TIME=date('H:i:s',strtotime($arrCaseHearingListVal->LEGAL_CASE_NEXT_HEARING_TIME));
												 ?>
												</td>
								
												<td>
												<?php 
												if($_SESSION['Edit'] == 'Yes' &&  $_SESSION['VIEW_TYPE']=='')
												{
												?>
												<a class="btn btn-info btn-xs"   href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=AddHearing&intLegalCaseId='.$arrCaseHearingListVal->LEGAL_CASE_ID.'&strCaseDetails='.$arrCaseHearingListVal->LEGAL_CASE_HEARING_DETAILS.'&intLegalCaseHearingHistroyId='.$arrCaseHearingListVal->LEGAL_CASE_HEARING_HISTORY_ID.'&intLegalDate='.$LEGAL_CASE_HEARING_DATE.'&intLegalTime='.$LEGAL_CASE_HEARING_TIME.'&intNextLegalDate='.$LEGAL_CASE_NEXT_HEARING_DATE.'&intNextLegalTime='.$LEGAL_CASE_NEXT_HEARING_TIME.'&ext='.$arrCaseHearingListVal->LEGAL_CASE_HEARING_SCAN_DOC_EXT.'&caseBy='.$caseBy.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus.'&MAX_HEARING_DATE='.$MAX_HEARING_DATE.'&MAX_HEARING_DATE_NEXT='.$MAX_HEARING_DATE_NEXT) ?>" style="color:#FFFFFF" ><i class="fa fa-edit"></i></a>
												<?php 
												}
												?>
												</td>
												<td>
												<?php 
												if($_SESSION['Delete'] == 'Yes' &&  $_SESSION['VIEW_TYPE']=='')
												{
												?>
												<a class="btn btn-danger btn-xs" style="color:#FFFFFF" href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=DeleteHearing&intLegalCaseHearingHistroyId='.$arrCaseHearingListVal->LEGAL_CASE_HEARING_HISTORY_ID.'&intLegalCaseId='.$arrCaseHearingListVal->LEGAL_CASE_ID.'&caseBy='.$caseBy.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus); ?>"  onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></i></a>
												<?php 
												}
												?>
												</td>
											</tr>
											<?php
										}
									}
									else
									{
										?>
										<tr style="background-color:whitesomoke">
											<td colspan="7" style="color:#FF0000">No Data Found</td>
										</tr>
										<?php
									}	
									?>
								</table>	
							
							</div>
						</section>
					</aside>
				</div>	
			</div>	
			<?php
		}
		elseif($action=='AddHearing')
		{
			
			
			 
				
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			
			$caseBy=$paramArray['caseBy'];
			$caseNo=$paramArray['caseNo'];
			$courtName=$paramArray['courtName'];
			$caseStatus=$paramArray['caseStatus'];
			
			$intLegalCaseId=$paramArray['intLegalCaseId'];
			$strCaseDetails=$paramArray['strCaseDetails'];
			$intLegalCaseHearingHistroyId=$paramArray['intLegalCaseHearingHistroyId'];
			$intLegalDate=$paramArray['intLegalDate'];
			list($intLegalTimeHour, $intLegalTimeMinutes)=explode(':', $paramArray['intLegalTime']);
			$intNextLegalDate=$paramArray['intNextLegalDate'];
			list($intNextLegalTimeHour, $intNextLegalTimeMinutes)=explode(':', $paramArray['intNextLegalTime']);
			$ext=$paramArray['ext'];
			$hearingScanDocPath=HEARING_LEGAL_CASE_FILES.$intLegalCaseHearingHistroyId.'.'.$ext;
			
			$MAX_HEARING_DATE=$paramArray['MAX_HEARING_DATE'];
			$MAX_HEARING_DATE_NEXT=$paramArray['MAX_HEARING_DATE_NEXT'];

		
			
			$arrSrchData=array('intLegalCaseId'=>$intLegalCaseId);
			$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
		
		?>
		
		<div class="row">
			<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
				<aside class="db-info-block">
				  <section class="db-info-title">
						<div style="min-height:80px;">
							<div class="db-box-title">						
								<h4><font color="#2a2a2a" size="3">Case Details</font></h4>
							
							</div>
							
							<div class="box-body db-padding-10">
							<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
							<tr class="table-heading">
								<th>#</th>
								<th>Case Details</th>
								<th>Advocate/Court Details</th>
								<th>Party Details</th>
							</tr>
					  <?php
						if(ApexCount($arrLegalCaseData)>0)
						{
							$i=1;
							foreach($arrLegalCaseData as $caseVal)
							{
								$intLagalCaseId=$caseVal->LEGAL_CASE_ID;
								?>
								<tr width="100%">
									<th><?php echo $i++;?></th>
									<th>
										<span style="font-weight:700;">Case By : </span> <?php echo $caseVal->CASE_BY;?><br/> 
										<span style="font-weight:700;">Case Type : </span> <?php echo $caseVal->CASE_TYPE;?><br/> 
										<span style="font-weight:700;">Name Of Authority : </span> <?php echo $caseVal->NAME_OF_AUTHORITY;?><br/> 
										<span style="font-weight:700;">Case No. : </span> <?php echo $caseVal->CASE_NO;?><br/> 
										<span style="font-weight:700;">Case Date : </span> <?php echo $caseVal->CASE_REGISTRATION_DATE;?><br/> 
										<span style="font-weight:700;">Case Status : </span> <?php echo $caseVal->STATUS;?><br/> 
										<span style="font-weight:700;">Case Title : </span> <?php echo $caseVal->CASE_TITLE;?><br/> 
										<span style="font-weight:700;">Case  File No. : </span> <?php echo $caseVal->CASE_INS_FILE_NO;?><br/> 
										<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
										
										<span style="font-weight:700;">Last Hearing Date : </span> <?php echo $MAX_HEARING_DATE;?><br/> 
										<span style="font-weight:700;">Next Last Hearing Date: </span> <?php echo $MAX_HEARING_DATE_NEXT;?><br/> 
										
									</th>
									<th>
										<span style="font-weight:700;">Court Name : </span> <?php echo $caseVal->COURT_NAME;?><br/> 
										<span style="font-weight:700;">Court Office : </span> <?php echo $caseVal->COURT_OFFICE_NAME;?><br/> 
										<span style="font-weight:700;">Advocate Name : </span> <?php echo $caseVal->ADVOCATE_NAME;?><br/> 
										<span style="font-weight:700;">Advocate Email : </span> <?php echo $caseVal->ADVOCATE_EMAIL;?><br/> 
										<span style="font-weight:700;">Advocate Phone : </span> <?php echo $caseVal->ADVOCATE_PH_NO;?><br/> 
										<span style="font-weight:700;">Advocate Address : </span> <?php echo $caseVal->ADVOCATE_ADDRESS;?><br/>
									</th>
									
									<th>
										
										<span style="font-weight:700;">Other Party Org : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/> 
										<span style="font-weight:700;">Other Party Advocate : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_NAME;?><br/> 
										
										<span style="font-weight:700;">Other Party Advocate Email : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_EMAIL;?><br/>
										
										<span style="font-weight:700;">Other Party Advocate Phone : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_PH;?><br/>
										<span style="font-weight:700;">Address : </span> 
										<?php echo $caseVal->LEGAL_PARTY_ADVOCATE_ORG_NAME;?><br/>
									</th>
								</tr>
								<?php
							}
						}
					  ?>
					</table>	
						</div>
					</div>
				</section>
				</aside>
			</div>	
		</div>
		
		<div class="row">
			<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
				<aside class="db-info-block">
				  <section class="db-info-title">
						<div style="min-height:80px;">
							<div class="db-box-title">						
								<h4><font color="#2a2a2a" size="3">Add/Edit Hearing Information </font></h4>
							</div>
							<div class="box-body db-padding-10">
							<form class="cmxform form-horizontal" id="commentForm" method="post" action="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=InsertUpdateHearing&intLegalCaseId='.$intLegalCaseId.'&intLegalCaseHearingHistroyId='.$intLegalCaseHearingHistroyId.'&caseBy='.$caseBy.'&caseNo='.$caseNo.'&courtName='.$courtName.'&caseStatus='.$caseStatus);?>" enctype="multipart/form-data"
							 name="addForm" onSubmit="return validationForm()">
							 
							 
							
							<div class="box-body" >
							
								<div class="row">	
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<label for="Objective">Hearing Date</label><span style="color:#FF0000">*</span>
											
											<input  type="date" name="hearingDate" id="hearingDate" class="form-control" required  
											value="<?php if($intLegalDate!=''){echo date('Y-m-d',strtotime($intLegalDate));}?>"  onchange="checkDate(this.value,'<?php  echo $MAX_HEARING_DATE;?>','<?php  echo $MAX_HEARING_DATE_NEXT;?>',this)">
										</div>
									</div>
									
									
									
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<label for="Objective">Start Time</label>
										   <br>
											<select name="hearingHour" id="tsh"  class="form-control"  style="width:120px;padding:0; float: left;" > 
												<option value="">&nbsp;&nbsp;Select Hour</option>
												<?php 
												foreach($hour as $val)
												{
													?>
													<option value="<?php echo $val; ?>"<?php if($intLegalTimeHour==$val) echo 'selected'?> >&nbsp;&nbsp;<?php echo $val; ?></option>
													<?php 
												}
												?>
											</select>
										  
											<select name="hearingMinutes" id="tsm" class="form-control"  style="width:120px;padding:0; float: left;" > 
												<option value="">&nbsp;&nbsp;Select Minute</option>
												<?php 
												foreach($minute as $val)
												{
													?>
													<option value="<?php echo $val; ?>" <?php if($intLegalTimeMinutes==$val) echo 'selected'?>>&nbsp;&nbsp;<?php echo $val; ?></option>
													<?php 
												}
												?>
											</select>
										</div>
									</div>
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<label for="Objective">Next Hearing Date</label>
											<input  type="date" name="nextHearingDate" id="nextHearingDate" class="form-control"  value="<?php if($intNextLegalDate!=''){echo date('Y-m-d',strtotime($intNextLegalDate));}?>" onchange="checkDate(this.value,'<?php  echo $MAX_HEARING_DATE;?>','<?php  echo $MAX_HEARING_DATE_NEXT;?>',this)">
										</div>
									</div>
									
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<label for="Objective">Next Hearing Time</label>
										   <br>
											<select name="nextHearingHour" id="tsh"  class="form-control"  style="width:120px;padding:0; float: left;"> 
												<option value="">&nbsp;&nbsp;Select Hour</option>
												<?php 
												foreach($hour as $val)
												{
													?>
													<option value="<?php echo $val; ?>"<?php if($intNextLegalTimeHour==$val) echo 'selected'?> >&nbsp;&nbsp;<?php echo $val; ?></option>
													<?php 
												}
												?>
											</select>
										  
											<select name="nextHearingMinutes" id="tsm" class="form-control"  style="width:120px;padding:0; float: left;" > 
												<option value="">&nbsp;&nbsp;Select Minute</option>
												<?php 
												foreach($minute as $val)
												{
													?>
													<option value="<?php echo $val; ?>" <?php if($intNextLegalTimeMinutes==$val) echo 'selected'?>>&nbsp;&nbsp;<?php echo $val; ?></option>
													<?php 
												}
												?>
											</select>
										</div>
									</div>
									<div class="colo-md-4 col-sm-4">
									   <div class="form-group has-feedback" >
											<label for="Objective">Hearing Scan Document</label>
											<input type="file" name="hearingFile" id="hearingFile" class="form-control" onchange="return fileValidation('hearingFile','2')" accept="<?php echo ApexImplode(',', $validDocumentExt);  ?>">
											
											
											<input type="hidden" name="hearingFile_old" value="<?php echo $ext;?>">
											
											
											<?php
											if(is_file($hearingScanDocPath)  && $hearingScanDocPath!='' && $intLegalCaseHearingHistroyId>0)
											{
											
												?>
												<a href="<?php echo $hearingScanDocPath;?>" target="_blank" class="btn btn-warning btn-sm" > <i class="fa fa-eye"></i></a>
												<?php
											}
											else
											{
												?>
												<p style="color:red;"> No file exists..</p>
												<?php
											}
											
											
											?>
										</div>
									</div>
									
									<div class="colo-md-12 col-sm-12">
									   <div class="form-group has-feedback" >
											<label for="Objective">Hearing Details</label><span style="color:#FF0000">*</span>
											<textarea name="hearingCaseDetails" id="hearingCaseDetails" class="form-control" required><?php echo $strCaseDetails; ?></textarea>
										</div>
									</div>
									<?php
									if($_SESSION['Edit'] == 'Yes' && $_SESSION['Add'] == 'Yes')
									{
									?>

									<div class="row">
										<div class="colo-md-12 col-sm-12" style="margin-left:10px">
											<div class="form-group has-feedback" >
												<label for="Objective">&nbsp;</label><br/><br/>
												<button type="submit" class="btn btn-submit btn-xs">Submit</button>
												<button type="reset" class="btn btn-reset btn-xs">Reset</button>
												<a href="InsLegalCaseList.php"><button type="button" class="btn btn-cancel btn-xs">Cancel</button></a>
											</div>
										</div>
									</div>
									<?php
									}
									?>
								</div>	
							</form>	
						</div>
					</div>
				</section>
				</aside>
			</div>	
		</div>
		</div>	
		<?php
		
		//echo '<pre>'; print_r($paramArray);
		?>
		
		<script type="text/javascript" src="../js/tiny_mce/tiny_mce.js"></script>
		<script src="../js/TextEditor.js"></script>
		<script>
		
		function checkDate(selectDt,hearingDt,nextHearngDt,inputbox)
		{
			console.log(selectDt,hearingDt,nextHearngDt);
			if(hearingDt!='')
			{
				if((selectDt<=hearingDt ) || ((selectDt<=nextHearngDt) && nextHearngDt!=''))
				{
					alert('Date should be greater than last hearing date and next last hearing date');
					inputbox.value='';
					return true;
					
				}
			}
		}
		
		
		function validationForm()
		{
			var a = document.forms["addForm"]["hearingDate"].value; 
			var v = document.forms["addForm"]["hearingCaseDetails"].value; 
			if (a == null || v == null)
			 {
				 alert("Please Fill the Mandatory Fields");
				 return false;
			}
		}
		
		</script>
		
		<?php
		}

		?>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : ".$pageName;
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
