<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/SalesManager.php');
$objMasterManager=new MasterManager();
$objUserManager = new UserManager();
$objSalesManager = new SalesManager();

$pageName="Sales Leads Vendor";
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

$strTypeUser='Vendor';
$arrSrch=array('strType'=>$strTypeUser,'flag'=>'Parent');
$arrEnquiryStatus=$objSalesManager->GetEnquiryStatus($arrSrch);
$arrSearchData=array();
$arrProductData=$objSalesManager->GetDivisionWiseContract($arrSearchData);


$arrSearch = array("strEnquiryType"=>'Vendor',"intDivisionId"=>$intDivisionId);
$arrSalesLeads=$objSalesManager->GetSalesLeadsData($arrSearch);
$arrUserDetails = $objSalesManager->GetUserInformation($arrSearch);	
switch($action)
{
  case 'Search':

	
	
  	$searchBy=(isset($paramArray['searchBy']))? $paramArray['searchBy'] : $_POST['searchBy'];
	$startDate=(isset($paramArray['startDate']))? $paramArray['startDate'] : $_POST['startDate'];
	$endDate=(isset($paramArray['endDate']))? $paramArray['endDate'] : $_POST['endDate'];
	$strEnquiryFrom=(isset($paramArray['strEnquiryFrom']))? $paramArray['strEnquiryFrom'] : $_POST['strEnquiryFrom'];
	$intDivisionId=(isset($paramArray['intDivisionId']))? $paramArray['intDivisionId'] : $_POST['intDivisionId'];
	$intNatureOfContractId=(isset($paramArray['intNatureOfContractId']))? $paramArray['intNatureOfContractId'] : $_POST['intNatureOfContractId'];
	$intEnquiryStatusId=(isset($paramArray['intEnquiryStatusId']))? $paramArray['intEnquiryStatusId'] : $_POST['intEnquiryStatusId'];
	$subEnquiryId=(isset($paramArray['subEnquiryId']))? $paramArray['subEnquiryId'] : $_POST['subEnquiryId'];
	$strCompanyName=(isset($paramArray['strCompanyName']))? $paramArray['strCompanyName'] : $_POST['strCompanyName'];
	$followUpByUserId=(isset($paramArray['followUpByUserId']))? $paramArray['followUpByUserId'] : $_POST['followUpByUserId'];
	$strRequestBy=(isset($paramArray['strRequestBy']))? $paramArray['strRequestBy'] : $_POST['strRequestBy'];
	$strRefBy=(isset($paramArray['strRefBy']))? $paramArray['strRefBy'] : $_POST['strRefBy'];
  
  
  
	
	$arrSearch = array(
	"strEnquiryType"=>'Vendor',
	"searchBy"=>$searchBy,
	"startDate"=>$startDate,
	"endDate"=>$endDate,
	"strEnquiryFrom"=>$strEnquiryFrom,
	"intDivisionId"=>$intDivisionId,
	"intNatureOfContractId"=>$intNatureOfContractId,
	"intEnquiryStatusId"=>$intEnquiryStatusId,
	"subEnquiryId"=>$subEnquiryId,
	"strCompanyName"=>$strCompanyName,
	"followUpByUserId"=>$followUpByUserId,
	"strRequestBy"=>$strRequestBy,
	"strRefBy"=>$strRefBy
	);
	
	$arrSalesLeads=$objSalesManager->GetSalesLeadsData($arrSearch);
	
	
	$action='';
  break;
  
  
  case 'DeletefromListing':
		
		
		$intEnquirySalesId=$paramArray['intEnquirySalesId'];
		$arrData=array('intEnquirySalesId'=>$intEnquirySalesId);
		$intDeleteReturnId=$objSalesManager->DeleteSalesData($arrData);
		
		if($intDeleteReturnId!='')
		{
			header("location:ListSalesLeadsVendor.php?urlstring=".EncryptURL("action=Search&msg="." Enquiry deteled successfully "));
										
		}
		else
		{
			header("location:ListSalesLeadsVendor.php?urlstring=".EncryptURL("action=Search&msg=error"));
		}
		
	 $action='';
	break;
		
}
	
?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
		if($msg!="")
		{
			if($msg=='error')
			{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured</strong>
				</div>
				<?php
			}
			else
			{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong><?php echo $msg; ?></strong>
				</div>
				<?php
			}
		}
		if($action=='')
		{
		
		//echo '<pre>'; print_r($arrProductData); die;
		
		
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<form action="ListSalesLeadsVendor.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="POST" enctype="multipart/form-data" 
					id="Search" name="Search">
						<aside class="db-info-block">
						  <section class="db-info-title">
						   <div>
							 <div class="db-box-title">
								  <h4><font color="#67757c" size="4">Search</font></h4>
							 </div> 
							<div class="row">
								<div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback"> 
									   <label for="Objective">Search By </label>
										<select name="searchBy" id="searchBy" class="form-control"  onchange="searchByFilter(this.value)">
											<option value="" >Select</option>
											<option value="Enquiry Entry Date" <?php if($searchBy=='Enquiry Entry Date'){ echo 'selected';} ?>>Enquiry Entry Date</option>
											<option value="Follow Up Date" <?php if($searchBy=='Follow Up Date'){ echo 'selected';} ?> >Follow Up Date</option>
											<option value="Upcoming Follow Up" <?php if($searchBy=='Upcoming Follow Up'){ echo 'selected';} ?>>Upcoming Follow Up</option>
										  </select>
									   </div>
								  </div>
								  
								 
								  
								  
								  
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Start Date <span id="sId" style="color:<?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo '#FF0000;';}else{ echo 'white';} ?>">*</span></label>
										<input type="date" name="startDate" id="startDate" class="form-control"  value="<?php echo $startDate; ?>" <?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo 'required';}?> />
									</div>
								</div>
								
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">End Date <span id="eId" style="color:<?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo '#FF0000;';}else{ echo 'white';} ?>" >*</span></label>
										<input type="date" name="endDate" id="endDate" class="form-control"  value="<?php echo $endDate; ?>"  <?php if($searchBy=='Enquiry Entry Date' || $searchBy=='Follow Up Date'){ echo 'required';}?>/>
									</div> 
								</div>
								
								<div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback">
									   <label for="Objective">Lead Sources</label>
										<select name="strEnquiryFrom" id="strEnquiryFrom" class="form-control" >
											<option value="">Select</option>
											<option value="Website" <?php if($strEnquiryFrom=='Website') echo 'selected';?>>Website</option>
											<option value="Soft Call" <?php if($strEnquiryFrom=='Soft Call') echo 'selected';?>>Soft Call</option>
											<option value="Hard Call" <?php if($strEnquiryFrom=='Hard Call') echo 'selected';?>>Hard Call</option>
											<option value="Reference" <?php if($strEnquiryFrom=='Reference') echo 'selected';?>>Reference</option>
											<option value="Email" <?php if($strEnquiryFrom=='Email') echo 'selected';?>>Email</option>
											<option value="Facebook" <?php if($strEnquiryFrom=='Facebook') echo 'selected';?>>Facebook</option> 
											<option value="LinkedIn" <?php if($strEnquiryFrom=='LinkedIn') echo 'selected';?>>LinkedIn</option>
											<option value="Printed Media" <?php if($strEnquiryFrom=='Printed Media') echo 'selected';?> >Printed Media</option>
											<option value="Partner" <?php if($strEnquiryFrom=='Partner') echo 'selected';?>>Partner</option>
										  </select>
									   </div>
								  </div>								  
								 
								  
							
								 <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback"> 
									   <label for="Objective">Division</label>
										<select name="intDivisionId" id="intDivisionId" class="form-control"  onchange="getNatureOfContract(this.value)">
											<option value="" >Select</option>
											<?php
											if(ApexCount($arrProductData)>0)
											{
												foreach($arrProductData as $divisionVal=>$arrNocVal)
												{
												
													list($divisionName,$divisionId)=explode('@@',$divisionVal);
													?>
													<option value="<?php echo $divisionId; ?>" <?php if($divisionId==$intDivisionId){ echo 'selected';} ?> ><?php echo $divisionName; ?></option>
													<?php
												}
											}		
											?>
										  </select>
									   </div>
								  </div> 
								  
								  <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback"> 
									   <label for="Objective">Nature of Contract</label>
									   <div id="nocId">
									   <?php
										if($intDivisionId>0)
										{
											$arrSerch=array('intDivisionId'=>$intDivisionId);
											$arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
										}
									
										?>
											<select name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" >
												<option value="">Select</option>
												<?php 
												if(ApexCount($arrNatureOfContractData)>0)
												{
													foreach($arrNatureOfContractData as $nature)
													{
														?>
														<option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$intNatureOfContractId){ echo 'selected';} ?>><?php echo $nature->NAME; ?></option>
														<?php
													}
												}
												?>
											</select>
									   </div>
								  </div>
								</div>		  
								 <?php
									$arrSearch=array('strType'=>'Vendor');
									$arrEnquiryData=$objSalesManager->GetEnquiryStatsData($arrSearch);
								  ?>
								 <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback">
									   <label for="Objective"> Enquiry Status</label>
									 
											<select name="intEnquiryStatusId" id="intEnquiryStatusId" class="form-control" onchange='getChildEnquiryStatus(this.value,"Vendor")'>
												<option value="">Select</option>
												<?php
												foreach($arrEnquiryData[0] as $arrParentVal)
												{
													
													?>
														<option value="<?php echo $arrParentVal->SALES_ENQUIRY_STATUS_ID;?>" <?php if($arrParentVal->SALES_ENQUIRY_STATUS_ID==$intEnquiryStatusId){ echo 'selected';} ?>>
														<?php echo $arrParentVal->ENQUIRY_STATUS_NAME;?></option>
													
													<?php
														
												}
												?>
											  </select>
										
									 </div>
								  </div>		
								  
								  
								  <div class="colo-md-3 col-sm-3">
								   <div class="form-group has-feedback">
									   <label for="Objective">Sub Enquiry Status</label>
									   <div id="childStatusId">
											<select name="subEnquiryId" id="subEnquiryId" class="form-control" <?php echo $flagReq;?> >
												<option value="">Select</option>
												<?php 
												if(ApexCount($arrEnquiryData[$intEnquiryStatusId])>0)
												{
													foreach($arrEnquiryData[$intEnquiryStatusId] as $subEnquiry)
													{
														?>
														<option value="<?php echo $subEnquiry->SALES_ENQUIRY_STATUS_ID; ?>" <?php if($subEnquiry->SALES_ENQUIRY_STATUS_ID==$subEnquiryId){ echo 'selected';} ?> ><?php echo $subEnquiry->ENQUIRY_STATUS_NAME; ?></option>
														<?php
													}
												}
												?>
											</select>
										</div>
									 </div>
								  </div>		
										  
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Company Name</label>
										<input type="text" name="strCompanyName" id="strCompanyName" class="form-control"  value="<?php echo $strCompanyName; ?>"/>
									</div>
								</div>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Follow Up By</label>
										<select name="followUpByUserId" id="followUpByUserId" class="form-control">
											<option value="">Select</option>
											<?php
											foreach($arrUserDetails as $arrUserDetailsVal)
											{
											?>
											  <option value="<?php echo $arrUserDetailsVal->USER_ID;?>" <?php if($followUpByUserId==$arrUserDetailsVal->USER_ID) echo 'selected';?>><?php echo $arrUserDetailsVal->USER_NAME;?></option>
											<?php
											}
											?>
			
									  </select>
									</div>
								</div>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback"> 
										<label for="Objective">Request By </label>
										<input type="text" name="strRequestBy" id="strRequestBy" class="form-control"  value="<?php echo $strRequestBy; ?>"/>
									</div>
								</div>
								<div class="colo-md-2 col-sm-2">
									<div class="form-group has-feedback"> 
										<label for="Objective">Ref By </label>
										<input type="text" name="strRefBy" id="strRefBy" class="form-control"  value="<?php echo $strRefBy; ?>"/>
									</div>
								</div>
								
								
								
								  
								<div class="colo-md-1 col-sm-1">
									<div class="form-group has-feedback">
										<label for="Objective"></label>
										<button type="submit"  class="btn btn-info btn-sm"  title="Search"  
										style="margin-top:25px;margin-down:25px"><i class="fa fa-search"></i></button>
									</div>
								</div>
								</div>	
							</div>
					   </section>
					   </aside>
					</form>
				</div>	
				<script src="../../js/func_ajax.js"></script>	

				<script>
				 function searchByFilter(val)
				  {
						if(val=='Enquiry Entry Date' || val=='Follow Up Date')
						{
							document.getElementById('startDate').required=true;
							document.getElementById('endDate').required=true;
							document.getElementById('sId').style.color='#FF0000';
							document.getElementById('eId').style.color='#FF0000';
						}
						else
						{
							document.getElementById('startDate').required=false;
							document.getElementById('endDate').required=false;
							document.getElementById('sId').style.color='white';
							document.getElementById('eId').style.color='white';
						}
				  
				  }
				  
				  
				function getNatureOfContract(divIdName)
				{
					callAjax('nocId', "../Ajax/getNatureOfContractByDivisionId.php", 
					{
					params:"intDivisionId="+divIdName+"&flagReq=No",
					meth:"get",
					async:true,
					startfunc:"s_function('nocId')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()"
					}
				  );
				}	
				
				
				function getChildEnquiryStatus(parentEnqStatusId,strType)
				{
					callAjax('childStatusId', "../Ajax/getChildEnquiryStatus.php", 
					{
					params:"parentEnqStatusId="+parentEnqStatusId+"&strType="+strType,
					meth:"get",
					async:true,
					startfunc:"s_function('childStatusId')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()"
					}
				  );
				}	
				
				
				 
				</script>	
				
				
									
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Vendor Enquiry Leads Details</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="ListSalesLeads.php?urlstring=<?php echo EncryptURL("action=AddEdit&strType=Vendor");?>" title="Add Sales Leads"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
											<tr width="100%" class="table-heading" >
												<th rowspan="2" width="5%">#</th>
												<th rowspan="2" width="6%">Company/Vendor Information</th>												
												<th rowspan="2" width="6%">Request/Opportunity Information</th>
												<th rowspan="2" width="6%">Refrence Information</th>												
												<th rowspan="2" width="6%">Enquiry Information</th>
												<th colspan="2" width="6%" style="text-align:center">Enquiry For</th>
												<th rowspan="2"  width="6%">Action</th>								
											</tr>
											<tr width="100%" class="table-heading">
												<th width="6%">Divison </th>
												<th width="6%">Nature of Contract</th>
											</tr>
											<?php
											$i=1;	
											//echo "<pre>";print_r($arrSalesLeads);die;					
											if(ApexCount($arrSalesLeads)>0)
											{
											   foreach($arrSalesLeads as $intSalesEnquiry=>$arrSalesLeads)
											   {
													 $rowSpan=ApexCount($arrSalesLeads);
													?>
													<tr>																								
														<td rowspan="<?php echo $rowSpan;?>"><?php echo $i++?></td>							
														<td rowspan="<?php echo $rowSpan;?>">										
															<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->COMPANY_NAME;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Address :</strong> <?php echo $arrSalesLeads[0]->COMPANY_ADDRESS;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Country :</strong> <?php echo $arrSalesLeads[0]->COMPANY_COUNTRY;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">State :</strong> <?php echo $arrSalesLeads[0]->COMPANY_STATE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Zip-Code :</strong> <?php echo $arrSalesLeads[0]->COMPANY_ZIP_CODE;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Phone No. :</strong> <?php echo $arrSalesLeads[0]->COMPANY_PHONE_NUM;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Comment :</strong> <?php echo $arrSalesLeads[0]->COMMENTS_QUESTIONS;?>
														</td>
														<td rowspan="<?php echo $rowSpan;?>">										
															<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_NAME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Designation :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_DESIGNATION;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_EMAIL;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REQUEST_BY_MOB_NUM;?>
															
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow Date :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_DATE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->FOLLOW_UP_TIME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Follow By :</strong> <?php echo $arrSalesLeads[0]->USER_NAME;?>
															
														
															
														</td>
														<td rowspan="<?php echo $rowSpan;?>">										
															<strong style="font-weight:600">Name :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_NAME;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Company :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_COMPANY_NAME;?>	
															<?php echo "<br>";?>
															<strong style="font-weight:600">Email :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_EMAIL;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Mo.No :</strong> <?php echo $arrSalesLeads[0]->REFERENCE_BY_MOB_NUM;?>
															
															<?php echo "<br>";?>
															<strong style="font-weight:600">Next Last Follow Date :</strong> <?php if($arrSalesLeads[0]->NEXT_USER_NAME!=''){echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_DATE;}else { echo 'NA';}?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Next Last Follow Time :</strong> <?php echo $arrSalesLeads[0]->NEXT_FOLLOW_UP_TIME;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Next Last Follow By :</strong> <?php echo $arrSalesLeads[0]->NEXT_USER_NAME;?>
															
															
															<?php echo "<br>";?>	<?php echo "<br>";?>
															<h6 style="font_weight:600px; text-decoration:underline;">Opportunity Details :</h6>
															<strong style="font-weight:600">Expected Monthly Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_MONTHLY;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Expected Yearly Revenue :</strong> <?php echo $arrSalesLeads[0]->VALUE_OF_THE_CONTRACT;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">One Off Revenue :</strong> <?php echo $arrSalesLeads[0]->EXPECTED_REVENUE_ONE_OFF;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">Project Start Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_START_DATE;?>
																<?php echo "<br>";?>
															<strong style="font-weight:600">Project End Date :</strong> <?php echo $arrSalesLeads[0]->PROJECT_END_DATE;?>
														</td>
														<td rowspan="<?php echo $rowSpan;?>">										
															<strong style="font-weight:600">Lead Sources :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_FROM;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Enquiry Type :</strong> <?php echo $arrSalesLeads[0]->ENQUIRY_TYPE;?>
															<?php echo "<br>";?>
															<strong style="font-weight:600">Date Of Creation :</strong> <?php echo $arrSalesLeads[0]->LAST_ACTIVITY_DATE;?>
															
															<?php echo "<br>";?>
															<strong style="font-weight:600">Last Stage :</strong> <?php echo $arrSalesLeads[0]->PARENT_ENQUIRY_STATUS_NAME.' ('.$arrSalesLeads[0]->CHILD_ENQUIRY_STATUS_NAME.')';?>
														
															
														</td>									
															<?php
															$j=1;
															//echo "<pre>";print_r($arrSalesLeadsData);
															foreach($arrSalesLeads as $salesLeadsVal)
															{
															?>
															   <td><?php echo $salesLeadsVal->DIVISION_NAME;?></td>
															   <td><?php echo $salesLeadsVal->NATURE_OF_CONTRACT;?></td>												
																<?php
																if($j==1)
																{
																?>
																<?php
																//echo "<pre>";print_r($arrProductQuantityVal);
																?>
																<td rowspan="<?php echo $rowSpan;?>">
																	<?php
																									
																	if($_SESSION['Edit'] == 'Yes')
																	{
																	?>
																	
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=AddEdit&intEnquirySalesId='.$intSalesEnquiry."&strType=Vendor"); ?>" style="color:#FFFFFF">&nbsp;<i class="fa fa-edit"></i>
																	</a>	<br/>
																	<?php
																	}
																	if($_SESSION['Delete'] == 'Yes')
																	{
																	?>																							
																	<a onClick="return confirm('Are you sure you want to Delete it?\n Click OK To Continue, Cancel To Stop')" class="btn btn-danger btn-xs"  href="ListSalesLeadsVendor.php?urlstring=<?php echo EncryptURL('action=DeletefromListing&intEnquirySalesId='.$intSalesEnquiry."&strType=Vendor"); ?>" style="color:#FFFFFF">&nbsp;<i class="fa fa-trash"></i></a> <br/>	
																	<?php
																	}
																	if($_SESSION['Edit'] == 'Yes')
																	{

																	?>
																	
																	<a   class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=FollowUp&intEnquirySalesId='.$intSalesEnquiry."&strType=Vendor"); ?>" style="color:#FFFFFF" title="Follow Up ">&nbsp;<i class="fa fa-arrow-up"></i></a>
																	
																	
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=ApproveLead&intEnquirySalesId='.$intSalesEnquiry."&strType=Vendor"); ?>" style="color:#FFFFFF" title="Approve Leads ">&nbsp;<i class="fa fa-check-circle" aria-hidden="true"></i>
																	
																	</a>
																	
																	<?php
																	}
																	?>
																	<a class="btn btn-info btn-xs" href="ListSalesLeads.php?urlstring=<?php echo EncryptURL('action=FollowUp&intEnquirySalesId='.$intSalesEnquiry."&strType=Vendor&flag=view"); ?>" style="color:#FFFFFF" title="View Leads ">&nbsp;<i class="fa fa-eye"></i>
																	
																	</a>		
																</td>
																
																
																
																
																
																<?php
																}
																?>
															</tr>
														<tr>
														<?php
													  $j++;									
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
													<td colspan="100%" style="color:#AA070A;padding-left:25px">No Data Found</td>
												</tr>
											<?php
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
