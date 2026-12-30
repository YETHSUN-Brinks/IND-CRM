<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/ConstandtArray.php');
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/InsLegalManager.php');
$objInsLegalManager=new InsLegalManager();
$objUserManager = new UserManager();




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



switch($action)
{	
	case 'Search':
		
		//echo "<pre>"; print_r($_POST); die;
		$status=(isset($paramArray['status']))? $paramArray['status'] : $_POST['status'];
		$year=(isset($paramArray['year']))? $paramArray['year'] : $_POST['year'];
		$CaseNo=(isset($paramArray['CaseNo']))? $paramArray['CaseNo'] : $_POST['CaseNo'];
		$courtName=(isset($paramArray['courtName']))? $paramArray['courtName'] : $_POST['courtName'];
				
		$intEmployeeId=(isset($paramArray['intEmployeeId']))? $paramArray['intEmployeeId'] : $_POST['intEmployeeId'];
		$dueDate=(isset($paramArray['dueDate']))? $paramArray['dueDate'] : $_POST['dueDate'];
		$caseType=(isset($paramArray['caseType']))? $paramArray['caseType'] : $_POST['caseType'];
		$CaseBy=(isset($paramArray['CaseBy']))? $paramArray['CaseBy'] : $_POST['CaseBy'];

	
		$arrSrchData=array('status'=>$status, 'year'=>$year, 'CaseNo'=>$CaseNo,'courtName'=>$courtName,
		'intEmployeeId'=>$intEmployeeId, 'dueDate'=>$dueDate, 'caseType'=>$caseType,'CaseBy'=>$CaseBy);
		$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchData);
		$action='';
		
	break;
	case "ExportData":
	
		
		$arrSrchJson=json_decode($paramArray['arrSrchJson'],true);
		$arrLegalCaseData=$objInsLegalManager->GetLegalCasesData($arrSrchJson);
		
		
		$body='';
		$body.='
		<table border="1" cellpadding="2" cellspacing="0">
			<tr>
				<td>#</td>
				<td>Case By</td>
				<td>Case No</td>
				<td>Case Date</td>
				<td>Case Status</td>
				<td>Case Title</td>
				<td>Case File No</td>
				<td>Court Name </td>
				<td>Court Office</td>
				<td>Advocate Name</td>
				<td>Party Org</td>
				<td>Party Advocate</td>
				<td>Party Advocate Email</td>
				<td>Party Advocate Phone</td>
			</tr>
		';
		if(ApexCount($arrLegalCaseData)>0)
		{
			$i=1;
			foreach($arrLegalCaseData as $arrLevel1)
			{
				$body.='<tr>
						<td>'.$i++.'</td>
						<td>'.$arrLevel1->CASE_BY.'</td>
						<td>'.$arrLevel1->CASE_NO.'</td>
						<td>'.$arrLevel1->CASE_REGISTRATION_DATE.'</td>
						<td>'.$arrLevel1->STATUS.'</td>
						<td>'.$arrLevel1->CASE_TITLE.'</td>
						<td>'.$arrLevel1->CASE_INS_FILE_NO.'</td>
						<td>'.$arrLevel1->COURT_NAME.'</td>
						<td>'.$arrLevel1->ADVOCATE_OFFICE_NAME.'</td>
						<td>'.$arrLevel1->ADVOCATE_NAME.'</td>
						<td>'.$arrLevel1->LEGAL_PARTY_ADVOCATE_ORG_NAME.'</td>
						<td>'.$arrLevel1->LEGAL_PARTY_ADVOCATE_NAME.'</td>
						<td>'.$arrLevel1->LEGAL_PARTY_ADVOCATE_EMAIL.'</td>
						<td>'.$arrLevel1->LEGAL_PARTY_ADVOCATE_PH.'</td>
				</tr>
				';
			}
		}
		//echo '<pre>'; print_r($arrLegalCaseData);
		$fileName='LegalCaseDetails.xls';
		excelReport($body,$fileName);
		exit();
		//echo '<pre>'; print_r($body); die;
	break;
}

$arrSrchJson=json_encode($arrSrchData);	
?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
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
								<form action="InsLegalCaseDetails.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post"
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
										<div class="colo-md-3 col-sm-3">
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
										
										<div class="colo-md-3 col-sm-3">
											   <div class="form-group has-feedback" >
													<label for="Objective">Reponsible Person</label>
													
														<select type="text" name="intEmployeeId" id="intEmployeeId" class="form-control">	
															<option value="">Select</option>	
															<?php
															$arrEmpSrchData=array();
															$arrApproveEmpData=$objUserManager->GetInsEmpDetailsByInsId($arrEmpSrchData);

															if(ApexCount($arrApproveEmpData)>0)
															{
																foreach($arrApproveEmpData as $empVal)
																{
																	?>
																	<option value="<?php echo $empVal->USER_ID;?>" <?php if($empVal->USER_ID==$intEmployeeId){ echo 'selected';}?>><?php echo $empVal->USER_NAME;?></option>
																	<?php
																}
															}
															?>
														</select>
													</div>	
											</div>	
										
										<div class="colo-md-3 col-sm-3">
										   <div class="form-group has-feedback" >
												<label for="Objective">Due Date</label>
												
													<input  type="date" name="dueDate" id="dueDate" class="form-control" value="<?php  echo $dueDate; ?>"  />	
												
											</div>	
										</div>
										<div class="colo-md-3 col-sm-3">
										   <div class="form-group has-feedback" >
												
												
												<label for="Objective">Case Type</label>
												<select type="text" name="caseType" id="caseType" class="form-control"  onchange="checkType(this.value)">
													<option value="">Select</option>		
													<option value="Pre Letigation" <?php if('Pre Letigation'==$caseType){ echo 'selected';} ?>>Pre Letigation</option>
													<option value="Letigation" <?php if('Letigation'==$caseType){ echo 'selected';} ?>>Letigation</option>
													
												</select>
											</div>
										</div>
										<div class="colo-md-2 col-sm-2">
										   <div class="form-group has-feedback" >
												<label for="Objective">Case By</label>
												<select name="CaseBy" id="CaseBy" class="form-control" >
													<option value="">Select</option>
													<option value="By Brinks" <?php if($CaseBy=="By Brinks") echo 'selected'; ?>>By Brinks</option>
													<option value="Against Brinks" <?php if($CaseBy=="Against Brinks") echo 'selected'; ?>>Against Brinks</option>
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
									<h4><font color="#2a2a2a" size="3">Leagl Case Detials</font></h4>
								</div>
								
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
													
															
												<a href="InsLegalBillCaseDetails.php?urlstring=<?php echo EncryptURL('action=&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&intLegalAdvocateOrgId='.$caseVal->LEGAL_ADVOCATE_ORG_ID.'&strLegaladvocateName='.$caseVal->ADVOCATE_NAME.'&strLegaladvocateOrgName='.$caseVal->ADVOCATE_OFFICE_NAME.'&strCaseNo='.$caseVal->CASE_NO.'&courtName='.$caseVal->COURT_NAME.'&caseStatus='.$caseVal->STATUS.'&caseBy='.$caseVal->CASE_BY.'&VIEW_TYPE=Report') ;?>" class="btn btn-info btn-xs" style="color:#FFFFFF" target="_blank"> Billing</a>
													
													
													<a href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=Hearing&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&caseNo='.$caseVal->CASE_NO.'&courtName='.$caseVal->COURT_NAME.'&caseStatus='.$caseVal->STATUS.'&caseBy='.$caseVal->CASE_BY.'&VIEW_TYPE=Report') ;?>" class="btn btn-info btn-xs" style="color:#FFFFFF" target="_blank"> Hearing</a><br/>
														<a href="InsLegalCaseList.php?urlstring=<?php echo EncryptURL('action=ViewData&intLegalCaseId='.$caseVal->LEGAL_CASE_ID.'&intLegalAdvocateOrgId='.$caseVal->LEGAL_ADVOCATE_ORG_ID);?>" class="btn btn-info btn-xs" style="color:#FFFFFF"  target="_blank"> <i class="fa fa-eye"></i></a>
													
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
		?>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : ".$pageName;
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
