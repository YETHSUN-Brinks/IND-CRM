<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/InsLegalManager.php');

$objInsLegalManager = new InsLegalManager();
$objUserManager = new UserManager();
$objMasterManager = new MasterManager();

$intMasterUserId =  $_SESSION['MASTER_USER_ID'];
$strUserType =  $_SESSION['USER_TYPE'];
$strUserName =  $_SESSION['USER_NAME'];
$strUserEmailId =  $_SESSION['USER_EMAIL_ID'];
$intUserMobileNo =  $_SESSION['USER_MOBILE_NO'];
$strUserStatus =  $_SESSION['USER_STATUS']; 
$isEmailVarified =  $_SESSION['IS_EMAIL_VERIFIED'];  
$strImg =  $_SESSION['USER_IMG'];
$intCountryId=$intCountryId;
$headingColor="#e41f26";
$subHeadingColor="#9c3e3e";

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

$isProjectEditAllow='No';  // it is setting of permission of edit
$isReadOnly='disabled';
if($strUserType=='SuperAdmin' || $strUserType=='User')
{
	$isProjectEditAllow='Yes';
	$isReadOnly='';
}

$arrSrch=array();
$arrCountryData=$objInsLegalManager->GetAdvOrgDistinctCountry($arrSrch);
$arrStateData=$objInsLegalManager->GetAdvOrgDistinctState($arrSrch);
$arrDistrictData=$objInsLegalManager->GetAdvOrgDistinctDistrict($arrSrch);

switch($action)
{

	case "Search":
		//echo '<pre>'; print_r($_POST);
		$intAdvocateId=(isset($_POST['intAdvocateId'])) ? $_POST['intAdvocateId'] : $paramArray['intAdvocateId'];
		$intOrgaId=(isset($_POST['intOrgaId'])) ? $_POST['intOrgaId'] : $paramArray['intOrgaId'];
		
		$arrSrchData=array("intAdvocateId"=>$intAdvocateId,"intOrgaId"=>$intOrgaId,"strFlagSerch"=>"OrgaWise");
		$arrSerchAvoDetails=$objInsLegalManager->GetAdvocateOrgData($arrSrchData);
		//echo '<pre>'; print_r($arrSerchAvoDetails);
		
		$action='';
	break;
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		//echo '<pre>'; print_r($_POST); 
		//echo '<pre>'; print_r($paramArray); 
		$intLegalAdvocateId=$_POST['intLegalAdvocateId'];
		$intLegalAdvocateOrgId=$_POST['intLegalAdvocateOrgId'];
		/* Advocate Details*/
		$strAdvoName = $_POST['strAdvoName'];
		
		$strAdvoQualifi = $_POST['strAdvoQualifi'];
		$strAdvoQualifi=RemoveSpecialChar($strAdvoQualifi);
		$strAdvocateAdd = $_POST['strAdvocateAdd'];
		$strEmail = $_POST['strEmail'];
		$strPhoneNumber = $_POST['strPhoneNumber'];
		$strAdvocateOrg = $_POST['strAdvocateOrg'];
		
		/* Advocate Organizations Details*/	
			if($strAdvocateOrg=='AddNew')
			{
				$strAdvocateOrg='';
			}	
			$strAdOfficeName=$_POST['strAdOfficeName'];
			$strAdOfficeName=RemoveSpecialChar($strAdOfficeName);
			
			$strCountryName=$_POST['strCountryName'];
			if($strCountryName=='AddNew')
			{
				$strCountryName=$_POST['strNewCountryName'];
				$strCountryName=RemoveSpecialChar($strCountryName);
			}
			
			$strStateName=$_POST['strStateName'];
			if($strStateName=='AddNew')
			{
				$strStateName=$_POST['strNewStateName'];
				$strStateName=RemoveSpecialChar($strStateName);
			}
			
			$strDistrictName=$_POST['strDistrictName'];
			if($strDistrictName=='AddNew')
			{
				$strDistrictName=$_POST['strNewDistrictName'];
				$strDistrictName=RemoveSpecialChar($strDistrictName);
			}
		
		$txtAdOfficeAddress= $_POST['txtAdOfficeAddress'];
		$strOfficeEmail = $_POST['strOfficeEmail'];
		$strOfficePhoneNo = $_POST['strOfficePhoneNo'];
		$strOfficeGstNo = $_POST['strOfficeGstNo'];
		$strOfficePanNo = $_POST['strOfficePanNo'];
		
		$arrAdvData=array(
						"strAdvoName"=>$strAdvoName,
						"strAdvoQualifi"=>$strAdvoQualifi,
						"strAdvocateAdd"=>$strAdvocateAdd,
						"strEmail"=>$strEmail,
						"strPhoneNumber"=>$strPhoneNumber,
						"strAdvocateOrg"=>$strAdvocateOrg,
						
						"strAdOfficeName"=>$strAdOfficeName,
						"strCountryName"=>$strCountryName,
						"strStateName"=>$strStateName,
						"strDistrictName"=>$strDistrictName,
						"txtAdOfficeAddress"=>$txtAdOfficeAddress,
						"strOfficeEmail"=>$strOfficeEmail,
						"strOfficePhoneNo"=>$strOfficePhoneNo,
						"strOfficeGstNo"=>$strOfficeGstNo,
						"strOfficePanNo"=>$strOfficePanNo,
						"intLegalAdvocateId"=>$intLegalAdvocateId
						
						 );
		///echo "<pre>";print_r($arrAdvData);die;
		
		$intReturnId=$objInsLegalManager->InsertUpdateAdvocate($arrAdvData);

		//echo $intReturnId;die;
		if($intReturnId)
		{
			//echo $intLegalAdvocateId;die;
			$msg='added';
			if($intLegalAdvocateId!='')
			{
				$msg='updated';
			}
			header("location:AddEditInsAdvocate.php?urlstring=".EncryptURL("action=Search&msg=Advocate Details ".$msg." successfully".'&intStateId='.$paramArray['intStateId']));
		}
		else
		{
			header("location:AddEditInsAdvocate.php?urlstring=".EncryptURL("action=Search&msg=error".'&intStateId='.$paramArray['intStateId']));
		}
	}
	break;
	$action='';

	case "Delete":
	if($_SESSION['Delete'] == 'Yes')
	{
		//echo '<pre>'; print_r($paramArray); die;
		
		$intAdvocateId=$paramArray['intAdvocateId'];
		
		$arrDelete=array("intAdvocateId"=>$intAdvocateId);
		$intReturnId=$objInsLegalManager->DeleteLegalAdvocateData($arrDelete);
		
		if($intReturnId)
		{
			$msg='deleted';
			header("location:AddEditInsAdvocate.php?urlstring=".EncryptURL("action=&msg=District has been ".$msg." successfully".'&intStateId='.$paramArray['intStateId']));
		}
		elseif ($intReturnId == 'errorInstitute')
		{
			header("location:AddEditInsAdvocate.php?urlstring=".EncryptURL("msg=errorInsDel".'&intStateId='.$paramArray['intStateId']));
		}
		else
		{
			header("location:AddEditInsAdvocate.php?urlstring=".EncryptURL("msg=error".'&intStateId='.$paramArray['intStateId']));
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
}	
?>
<div class="content-wrapper">
	<section class="content-header" style="padding-top:50px;">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong style="color:<?php echo $color;?>"><?php echo $msg; ?></strong>
				</div>
				<?php
			}
			else 
			{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured</strong>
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
                                    <form action="AddEditInsAdvocate.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                        <div class="row">
                                            <?php /*?><div class="colo-md-4 col-sm-4">
											<?php 
												$arrAdSrchData=array('flag'=>'flag');
												$arrAdvoList=$objInsLegalManager->GetAdvocateData($arrAdSrchData);
											?>
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Advocate</label>
													<select name="intAdvocateId" id="intAdvocateId" class="form-control">
														<option value="">Select</option>
														<?php
														foreach($arrAdvoList as $arrAdvoListVal)
														{
														?>
															<option value="<?php echo $arrAdvoListVal->LEGAL_ADVOCATE_ID;?>"<?php if($arrAdvoListVal->LEGAL_ADVOCATE_ID==$intAdvocateId){echo 'selected';}?>><?php echo $arrAdvoListVal->ADVOCATE_NAME;?></option>
														<?php
														}
														?>
													</select>
                                                </div>
                                            </div><?php */?>
                                            <div class="colo-md-4 col-sm-4">
											<?php
												$arrOgrSrchData=array();
												$arrOrgaList=$objInsLegalManager->GetAdvocateOrgSerchData($arrOgrSrchData);
											?>
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Organization</label>
													<select name="intOrgaId" id="intOrgaId" class="form-control">
														<option value="">Select</option>
														<?php
														foreach($arrOrgaList as $arrOrgaListVal)
														{
															?>
															<option value="<?php echo $arrOrgaListVal->LEGAL_ADVOCATE_ORG_ID;?>"<?php if($arrOrgaListVal->LEGAL_ADVOCATE_ORG_ID==$intOrgaId){echo 'selected';}?>><?php echo $arrOrgaListVal->ADVOCATE_OFFICE_NAME; ?></option>
															<?php
														}
														?>
													</select>
                                                </div>
                                            </div>
                                            <div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">&nbsp;</label><br>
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
									<h4><font color="#2a2a2a" size="3">Advocate Details</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="AddEditInsAdvocate.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add Advocate"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th rowspan="2" width="5%">#</th>
												<th rowspan="2">Organization Information </th>
												<th colspan="7"width="10%" style="text-align:center">Advocate Details</th>
										  </tr>
											<tr class="table-heading">
												<th style="width:27.83px">#</th>
												<th style="width:82.22px">Name</th>
												<th style="width:92.14px">Qualification</th>
												<th style="width:86.67px">Address</th>
												<th style="width:154.45px">Email</th>
												<th style="width:92.91px">Phone #</th>
												<th style="width:73.11px">Action</th>
											</tr>
										  <?php
											if(ApexCount($arrSerchAvoDetails)>0)
											{
												foreach($arrSerchAvoDetails as $strOgraNameId=>$arrAdvOrgData)
												{
													list($strOgraName,$intOgraId)=explode('@_@',$strOgraNameId);
													
													if(ApexCount($arrAdvOrgData)>0)
													{
														//echo "<pre>"; print_r($arrAdvOrgData);
														$i=1;
														foreach($arrAdvOrgData as $advOrgVal)
														{
															$intAdvOrgId=$advOrgVal->LEGAL_ADVOCATE_ORG_ID;
															$arrAdSrchData=array('intAdvOrgId'=>$intAdvOrgId,'intAdvocateId'=>$intAdvocateId);
															$arrAdvData=$objInsLegalManager->GetAdvocateData($arrAdSrchData);
															//echo "<pre>"; print_r($arrAdvData);
															?>
															<tr width="100%">
																<th><?php echo $i++;?></th>
																
															<th> 
															<span style="font-weight:600;">Organization : </span><?php echo $advOrgVal->ADVOCATE_OFFICE_NAME;?><br/>
															<span style="font-weight:600;">Address : </span><?php echo $advOrgVal->ADVOCATE_OFFICE_ADDRESS;?><br/>
															<span style="font-weight:600;">Phone # : </span><?php echo $advOrgVal->ADVOCATE_OFFICE_PH_NO;?><br/>
															<span style="font-weight:600;">GST : </span><?php echo $advOrgVal->ADVOCATE_OFFICE_GST_NO;?><br/>
															<span style="font-weight:600;">PAN : </span><?php echo $advOrgVal->ADVOCATE_OFFICE_PAN_NO;?>
															</th>
																<th colspan="7">
																	<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
																	<?php
																	if(ApexCount($arrAdvData)>0)
																	{
																		$k=1;
																		foreach($arrAdvData as $advVal)
																		{
																			$intAdvId=$advVal->LEGAL_ADVOCATE_ID;
																			
																			?>
																			<tr>
																				<th style="width:27.83px"><?php echo $k++;?></th>	
																				<th style="width:82.22px"><?php echo $advVal->ADVOCATE_NAME;?></th>
																				<th style="width:92.14px"><?php echo $advVal->ADVOCATE_QUALIFICATION;?></th>
																				<th style="width:86.67px"><?php echo $advVal->ADVOCATE_ADDRESS;?></th>	
																				<th style="width:154.45px"><?php echo $advVal->ADVOCATE_EMAIL;?></th>
																				<th style="width:92.91px"><?php echo $advVal->ADVOCATE_PH_NO;?></th>
																				
																				<th style="width:73.11px">
																					<?php 
																					if($_SESSION['Edit'] == 'Yes')
																					{
																					?>
																					<a class="btn btn-warning btn-sm"  href="AddEditInsAdvocate.php?urlstring=<?php echo EncryptURL('action=AddEdit&intAdvocateId='.$intAdvId); ?>" style="color:#FFFFFF"><i class="fa fa-edit" title="Edit Details"></i></a>
																						<?php
																					}
																					if($_SESSION['Delete'] == 'Yes')
																					{
																					?>
																					
																						<a class="btn btn-danger btn-sm"  href="AddEditInsAdvocate.php?urlstring=<?php echo EncryptURL('action=Delete&intAdvocateId='.$advVal->LEGAL_ADVOCATE_ID); ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash" title="Delete Advocate"></i></a>
																					<?php
																					}
																					?>
																				</th>
																			</tr>	
																			<?php
																		}	
																	}
																	else
																	{
																		?>
																		<tr>
																			<th style="color:#FF0000">Advocate Not Allocated</th>
																		</tr>	
																		<?php
																	}
																	?>
																	</table>
																</th>
															</tr>
															
															<?php
															
														}
													}
												}
											}
											else
											{
												?>
												<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered" >
													<tr class="table-heading">
														<td style="color:#FF0000"> Data  Not  Found</td>
													</tr>
												</table>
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
		elseif($action=='AddEdit')
		{

			$intLegalAdvocateId=$paramArray['intAdvocateId'];
			$FalgUpdate=$paramArray['FalgUpdate'];
			
			//echo "<pre>";print_r($paramArray);
			if($intLegalAdvocateId!='' )
			{
				$arrAdSrchData=array('intAdvocateId'=>$intLegalAdvocateId,'intAdvocateOrgId'=>$intLegalAdvocateOrgId,"FalgUpdate"=>$FalgUpdate);
				$arrAdvOneData=$objInsLegalManager->GetAdvocateData($arrAdSrchData);
			
			
				//echo "<pre>";print_r($arrAdvOneData); die;		
			}
			//echo '<pre>'; print_r($paramArray);
			//echo '<pre>'; print_r($arrDistrict); die;
			?>
			<form action="AddEditInsAdvocate.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intDeptId=".$paramArray['intDeptId'])?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" name="intLegalAdvocateId" id="intLegalAdvocateId" value="<?php echo $intLegalAdvocateId;?>">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center"><?php if($intLegalAdvocateId!='') { echo "Edit"; } else { echo "Add"; } ?> Advocate</h4>
						<div class="heading-line"></div>
					</div>
					
					<!----------------------------District  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Advocate Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Advocate Name<span style="color:#FF0000">*</span></label>
													<input type="text" name="strAdvoName" id="strAdvoName" value="<?php echo $arrAdvOneData[0]->ADVOCATE_NAME; ?>" class="form-control" required/>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Advocate Qualification</label>
													<input type="text" name="strAdvoQualifi" id="strAdvoQualifi" value="<?php echo $arrAdvOneData[0]->ADVOCATE_QUALIFICATION; ?>" class="form-control" required/>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Advocate Address<span style="color:#FF0000">*</span></label>
									<textarea name="strAdvocateAdd" id="strAdvocateAdd" class="form-control" required><?php echo $arrAdvOneData[0]->ADVOCATE_ADDRESS;?></textarea>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Email<span style="color:#FF0000">*</span></label>
													<input type="text" name="strEmail" id="strEmail" value="<?php echo $arrAdvOneData[0]->ADVOCATE_EMAIL; ?>" class="form-control" required/>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Phone Number<span style="color:#FF0000">*</span></label>
													<input type="text" maxlength="10" name="strPhoneNumber" id="strPhoneNumber" value="<?php echo $arrAdvOneData[0]->ADVOCATE_PH_NO; ?>" class="form-control" required/>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
											<?php
												$arrOgrSrchData=array();
												$arrOrgaList=$objInsLegalManager->GetAdvocateOrgSerchData($arrOgrSrchData);
											?>
												<div class="form-group has-feedback" >
													<label for="Objective">Organization<span style="color:#FF0000">*</span></label>
												   <select name="strAdvocateOrg" id="strAdvocateOrg" class="form-control" required onchange="showadvocateOrg(this.value)">
													<option value="">Select</option>
													<option value="AddNew">Add New</option>
														
														<?php
														foreach($arrOrgaList as $arrOrgaListVal)
														{
														?>
															<option value="<?php echo $arrOrgaListVal->LEGAL_ADVOCATE_ORG_ID;?>"<?php if($arrAdvOneData[0]->LEGAL_ADVOCATE_ORG_ID==$arrOrgaListVal->LEGAL_ADVOCATE_ORG_ID){echo 'selected';}?>><?php echo $arrOrgaListVal->ADVOCATE_OFFICE_NAME;?></option>
														<?php
														}
														?>
													</select>
												</div>
											</div>
										</div>		
									</div>
									
								</div>
							</section>
						</aside>
					</div> 
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25" id="showAdvocateOrgDiv" style="display:<?php if($arrAdvOneData[0]->LEGAL_ADVOCATE_ORG_ID>0){ echo 'block';}else{ echo 'none';} ?>">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Advocate Organization Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Office Name<span style="color:#FF0000">*</span></label>
										<input type="text" name="strAdOfficeName" id="strAdOfficeName" class="form-control" onkeypress="checkVarChar('strAdOfficeName')" value="<?php echo $arrAdvOneData[0]->ADVOCATE_OFFICE_NAME;?>">
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Country</label>
													<select name="strCountryName" id="strCountryName" class="form-control" onchange="showCountryName(this.value)">
														<option value="">Select</option>
														<option value="AddNew">Add New</option>
														<?php
														foreach($arrCountryData as $cVal)
														{
															?>
															<option value="<?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?>"<?php if($arrAdvOneData[0]->ADVOCATE_OFFICE_COUNTRY==$cVal->ADVOCATE_OFFICE_COUNTRY){echo 'selected';}?>><?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?></option>
															<?php
														}
														?>
													</select>
													<input name="strNewCountryName" id="strNewCountryName" class="form-control"  style="display:none"> 
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">State<span style="color:#FF0000">*</span></label>
														<select name="strStateName" id="strStateName" class="form-control" onchange="showStateName(this.value)">
															<option value="">Select</option>
															<option value="AddNew">Add New</option>
															<?php
															foreach($arrStateData as $sVal)
															{
															?>
															<option value="<?php echo $sVal->ADVOCATE_OFFICE_STATE;?>"<?php if($arrAdvOneData[0]->ADVOCATE_OFFICE_STATE==$sVal->ADVOCATE_OFFICE_STATE){echo 'selected';}?>><?php echo $sVal->ADVOCATE_OFFICE_STATE;?></option>
															
															<?php
															}
															?>
														</select>
														<input name="strNewStateName" id="strNewStateName" class="form-control" style="display:none">
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">District<span style="color:#FF0000">*</span></label>
													<select name="strDistrictName" id="strDistrictName" class="form-control" onchange="showDistrictName(this.value)">
														<option value="">Select</option>
														<option value="AddNew">Add New</option>
														<?php
														foreach($arrDistrictData as $dVal)
														{
															?>
															<option value="<?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?>"<?php if($arrAdvOneData[0]->ADVOCATE_OFFICE_DISTRICT==$dVal->ADVOCATE_OFFICE_DISTRICT){echo 'selected';}?>><?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?></option>
															<?php
														}
														?>
													</select>
													<input name="strNewDistrictName" id="strNewDistrictName" class="form-control" style="display:none">
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
												<label for="Objective">Address<span style="color:#FF0000">*</span></label>
												<textarea name="txtAdOfficeAddress" id="txtAdOfficeAddress" class="form-control"><?php echo $arrAdvOneData[0]->ADVOCATE_OFFICE_ADDRESS;?></textarea>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Email<span style="color:#FF0000">*</span></label>
														<input type="email" value="<?php echo $arrAdvOneData[0]->ADVOCATE_OFFICE_EMAIL;?>" name="strOfficeEmail" id="strOfficeEmail" class="form-control">
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Phone #</label>																																																																																				
                                                      <input type="text" maxlength="10" value="<?php echo $arrAdvOneData[0]->ADVOCATE_OFFICE_PH_NO;?>" name="strOfficePhoneNo" id="strOfficePhoneNo" class="form-control">
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">GST No</label>
													<input type="text" value="<?php echo $arrAdvOneData[0]->ADVOCATE_OFFICE_GST_NO;?>" name="strOfficeGstNo" id="strOfficeGstNo" class="form-control">														

												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">PAN No.</label>
													<input type="text" value="<?php echo $arrAdvOneData[0]->ADVOCATE_OFFICE_PAN_NO;?>" name="strOfficePanNo" id="strOfficePanNo" class="form-control">														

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
                            <button type="submit" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')" >Submit</button>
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
		?>
	</section> 
			<script src="../../js/func_ajax.js"></script>	
			<script>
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
			</script>
</div> 

    
<?php
$pagetitle = $title." : Advocate";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
