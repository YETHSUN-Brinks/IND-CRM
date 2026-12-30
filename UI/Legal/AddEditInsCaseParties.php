<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include ('../Includes/ConstantArray.php');
include ('../Common.php');
require_once ('../../BL/InstituteManager.php');
require_once ('../../BL/UserManager.php');
require_once('../../BL/InsLegalManager.php');
include ('../Config/inc_path.php');
$objUserManager = new UserManager();
$objInsLegalManager = new InsLegalManager();
$objMasterManager = new MasterManager();

$pageName="Department";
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

switch($action)
{

	case "Search":
	    //echo "<pre>";print_r($_POST);
		$strPartyType=(isset($_POST['strPartyType']))? $_POST['strPartyType'] : $paramArray['strPartyType'];
		$arrSearch=array("strPartyType"=>$strPartyType);
		//echo "<pre>";print_r($arrSearch);die;
		$arrPartiesData=$objInsLegalManager->GetPartiesData($arrSearch);
		//echo "<pre>";print_r($arrPartiesData);
		$action='';
	break;
	
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		echo "<pre>";print_r($_POST);
	 	echo "<pre>";print_r($paramArray); 
	 
		$arrData=array();
		//echo "<pre>";print_r($intInstituteIds); 
		$intUserId=$_POST['intUserId']; 
		$strPartyType=$_POST['strPartyType'];
		$intLegalPartyId=$_POST['intLegalPartyId'];
		
		
		if($strPartyType=='Other Organization')
		{
			$strOrgName=$_POST['strOrgName'];
			$strOrgName=RemoveSpecialChar($strOrgName);
			
			$strOrgCountryName=$_POST['strOrgCountryName'];
			if($strOrgCountryName=='AddNew')
			{
				$strOrgCountryName=$_POST['strNewOrgCountryName'];
				$strOrgCountryName=RemoveSpecialChar($strOrgCountryName);
			}
			
			$strOrgStateName=$_POST['strOrgStateName'];
			if($strOrgStateName=='AddNew')
			{
				$strOrgStateName=$_POST['strNewOrgStateName'];
				$strOrgStateName=RemoveSpecialChar($strOrgStateName);
			}
			
			$strOrgDistrictName=$_POST['strOrgDistrictName'];
			if($strOrgDistrictName=='AddNew')
			{
				$strOrgDistrictName=$_POST['strNewOrgDistrictName'];
				$strOrgDistrictName=RemoveSpecialChar($strOrgDistrictName);
			}
			
			$txtOrgAddress=$_POST['txtOrgAddress'];
			
			$strOrgEmail=$_POST['strOrgEmail'];
			$orgPhoneNum=$_POST['orgPhoneNo'];
			
			$strOrgContactPersonName=$_POST['strOrgContactPersonName'];
			$strOrgContactPersonName=RemoveSpecialChar($strOrgContactPersonName);
			
			$strOrgContactPersonDesignation=$_POST['strOrgContactPersonDesignation'];
			$strOrgContactPersonDesignation=RemoveSpecialChar($strOrgContactPersonDesignation);
			
			$strOrgContactPersonEmail=$_POST['strOrgContactPersonEmail'];
			$strOrgContactPersonPhone=$_POST['strOrgContactPersonPhone'];
			
			
			$arrData[] = array('intLegalPartyId'=>$intLegalPartyId, 'strOrgName'=>$strOrgName, 'strOrgCountryName'=>$strOrgCountryName,
			'strOrgStateName'=>$strOrgStateName, 'strOrgDistrictName'=>$strOrgDistrictName, 'txtOrgAddress'=>$txtOrgAddress, 'strOrgEmail'=>$strOrgEmail, 
			'orgPhoneNum'=>$orgPhoneNum,  'strOrgContactPersonName'=>$strOrgContactPersonName, 'strOrgContactPersonDesignation'=>$strOrgContactPersonDesignation, 
			'strOrgContactPersonDesignation'=>$strOrgContactPersonDesignation, 'strOrgContactPersonEmail'=>$strOrgContactPersonEmail, 
			'strOrgContactPersonPhone'=>$strOrgContactPersonPhone, 'strPartyType'=>$strPartyType, 'intLegalPartyId'=>$intLegalPartyId);
				
		}	
		else if($strPartyType=='Other Individual' || $strPartyType=='Employee')
		{
		
			$totCount=$_POST['addMore'];
			for($i=1; $i<=$totCount; $i++)
			{
				
				//echo "<pre>";print_r($_POST)
				$strIndiviContactPersonName=$_POST['strIndiviContactPersonName_'.$i];
				$strIndiviContactPersonName=RemoveSpecialChar($strIndiviContactPersonName);
				
				$strIndiviCountryName=$_POST['strIndiviCountryName_'.$i];
				if($strIndiviCountryName=='AddNew')
				{
					$strIndiviCountryName=$_POST['strNewIndiviCountryName_'.$i];
					$strIndiviCountryName=RemoveSpecialChar($strIndiviCountryName);
				}
				
				$strIndiviStateName=$_POST['strIndiviStateName_'.$i];
				if($strIndiviStateName=='AddNew')
				{
					$strIndiviStateName=$_POST['strNewIndiviStateName_'.$i];
					$strIndiviStateName=RemoveSpecialChar($strIndiviStateName);
				}
				
				$strIndiviDistrictName=$_POST['strIndiviDistrictName_'.$i];
				if($strIndiviDistrictName=='AddNew')
				{
					$strIndiviDistrictName=$_POST['strNewIndiviOrgDistrictName_'.$i];
					$strIndiviDistrictName=RemoveSpecialChar($strIndiviDistrictName);
				}
				
				$txtIndiviAddress=$_POST['txtIndiviAddress_'.$i];
				
				$strIndiviContactPersonEmail=$_POST['strIndiviContactPersonEmail_'.$i];
				$strIndividualPhone=$_POST['strIndividualPhone_'.$i];
				
				if($strIndiviContactPersonName!='')
				{
					$arrData[] = array( 'intLegalPartyId'=>$intLegalPartyId,'strIndiviContactPersonName'=>$strIndiviContactPersonName, 
					'strIndiviCountryName'=>$strIndiviCountryName, 'strIndiviStateName'=>$strIndiviStateName, 'strIndiviDistrictName'=>$strIndiviDistrictName, 
					'txtIndiviAddress'=>$txtIndiviAddress, 'strIndiviContactPersonEmail'=>$strIndiviContactPersonEmail, 'strIndividualPhone'=>$strIndividualPhone,
					'strPartyType'=>$strPartyType, 'intLegalPartyId'=>$intLegalPartyId);
				}
			}	
				
		}	
		//echo "<pre>"; print_r($arrData); die;
		
		$intLegalPartyId =$objInsLegalManager->InsertUpdateParties($arrData);
	    //echo "<pre>"; print_r($intLegalPartyRetId); die;
		
		if($intLegalPartyId)
		{
			$msg='added';
			if($intLegalPartyId>0)
				$msg='updated';
			
			
			header("location:AddEditInsCaseParties.php?urlstring=".EncryptURL("action=Search&intInsId=".$intInstituteSrchId."&strPartyType=".$strPartyType."&msg=Parties ".$msg." successfully"));
		}
		else
		{
			header("location:AddEditInsCaseParties.php?urlstring=".EncryptURL("action=Search&intInsId=".$intInstituteSrchId."&strPartyType=".$strPartyType."msg=error"));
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


	 	
	case "Delete":
	if($_SESSION['Delete'] == 'Yes')
	{
		//echo '<pre>'; print_r($paramArray); die;
		
		$intLegalPartyId=$paramArray['intLegalPartyId'];
		
		
		$arrDelete=array("intLegalPartyId"=>$intLegalPartyId);
		$intReturnId=$objInsLegalManager->DeleteParty($arrDelete);
		
		
		if($intReturnId)
		{
			
			header("location:AddEditInsCaseParties.php?urlstring=".EncryptURL("action=&msg=Party deleted successfully"));
		}
		else
		{
			header("location:AddEditInsCaseParties.php?urlstring=".EncryptURL("msg=error"));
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
				if($msg=='errorInsUp')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: Cannot update State of the District as Institute is added under the District with old State</strong>.
				</div>
				<?php
				}
				elseif($msg=='errorInsDel')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: Institute is added under the District. Kindly delete all Institutes under the District before deleting the District</strong>.
				</div>
				<?php
				}
				else
				{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong><?php echo $msg; ?></strong>.
				</div>
				<?php
				}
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
                                    <form action="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                          <div class="row">
                                            <div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Party Type</label>
                                                    <select type="text" name="strPartyType" id="strPartyType" value="" class="form-control">
                                                    <option value="">Select</option>
                                                     <option value="Employee" <?php if($strPartyType=='Employee') { echo 'selected';}?>>Employee</option>											
													<option value="Other Organization" <?php if($strPartyType=='Other Organization') { echo 'selected';}?>>Other Organization</option>
													<option value="Other Individual" <?php if($strPartyType=='Other Individual') { echo 'selected';}?>>Other Individual</option>   
                                                   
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
									<h4><font color="#2a2a2a" size="3">Party Details </font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add']=='Yes')
									{
									?>
									 <a class="btn btn-info btn-sm" href="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<?php 
								if(ApexCount($arrPartiesData)>0)
								{
									//echo "<pre>";print_r($arrPartiesData);
									foreach($arrPartiesData as $strPartytypeName=>$arrPartyNameWise)									
									{
										
										if($strPartytypeName=='Other Organization')
										{
										//echo "<pre>";print_r($arrPartyNameWise);
										$i=1;
										 ?>
											<div class="box-body db-padding-5">
												<div class="box-body table-responsive no-padding">
													<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
														<tr class="table-subHeading">
															<th colspan="11"><?php echo $strPartytypeName;?></th>
														</tr>
														<tr class="table-heading">
															<th width="5%">#</th>
															<th>Orgnization Information</th>
															<th> Person Information</th>
															<th width="20%">Action</th>
													  </tr>
													  <?php
														foreach($arrPartyNameWise as $Val)
														{
														//echo "<pre>";print_r($arrPartyNameWise);
														?>
														<tr>
															<td width="5%"><?php echo $i++;?></td>
																<td><span style="font-weight:600;">Organization : </span><?php echo $Val->ORGANIZATION_NAME;?><br/>
																<span style="font-weight:600;">Address : </span><?php echo $Val->ORGANIZATION_ADDRESS;?><br/>
																<span style="font-weight:600;">Email : </span><?php echo $Val->ORGANIZATION_EMAIL;?><br/>
																<span style="font-weight:600;">Phone # : </span><?php echo $Val->ORGANIZATION_PH_NO;?></td>
															
																<td>
																<span style="font-weight:600;">Person : </span><?php echo $Val->ORGANIZATION_CONTACT_PERSON_NAME;?><br/>
																<span style="font-weight:600;">Designation : </span><?php echo $Val->ORGANIZATION_CONTACT_PERSON_DESIGNATION;?><br/>
																<span style="font-weight:600;">Email : </span><?php echo $Val->ORGANIZATION_CONTACT_PERSON_EMAIL;?><br/>
																<span style="font-weight:600;">Phone # : </span><?php echo $Val->ORGANIZATION_CONTACT_PERSON_PH_NO;?></td>
																<td width="10%">
																		<a class="btn btn-info btn-xs"  href="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL('action=AddEdit&intLegalPartyId='.$Val->LEGAL_PARTY_ID); ?>" style="color:#FFFFFF" title="Edit Party"><i class="fa fa-edit"></i></a>
										
											<a class="btn btn-danger btn-xs"   href="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL('action=Delete&intLegalPartyId='.$Val->LEGAL_PARTY_ID); ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>
													
																</td>
															
														</tr>	
														<?php
														}
													  ?>
													</table>
												</div>
											</div>
										<?php
										}
										if($strPartytypeName=='Other Individual' || $strPartytypeName=='Employee')
										{
										//echo "<pre>";print_r($arrPartyNameWise);
										$i=1;
										 ?>
											<div class="box-body db-padding-5">
												<div class="box-body table-responsive no-padding">
													<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
														<tr class="table-subHeading">
															<th colspan="7"><?php echo $strPartytypeName;?></th>
														</tr>
														<tr class="table-heading">
															<th width="5%">#</th>
															<th>Name</th>
															<th>Address</th>
															<th>Email</th>
															<th>Phone #	</th>
															<th>Country/State/District</th>
															<th width="20%">Action</th>
													  </tr>
													  <?php
														foreach($arrPartyNameWise as $Val)
														{
														?>
														<tr>
															<td width="5%"><?php echo $i++;?></td>
																<td><?php echo $Val->INDIVIDUAL_CONTACT_PERSON_NAME;?></td>
																<td><?php echo $Val->INDIVIDUAL_ADDRESS;?></td>
																<td><?php echo $Val->INDIVIDUAL_EMAIL;?></td>
																<td><?php echo $Val->INDIVIDUAL_PH_NO;?></td>
																<td><?php echo $Val->INDIVIDUAL_COUNTRY.'/'.$Val->INDIVIDUAL_STATE.'/'.$Val->INDIVIDUAL_DISTRICT;?></td>
																
															
																<td width="10%">
																<?php
																	if($_SESSION['Edit'] == 'Yes')
																	{

																	?>
																
																
																		<a class="btn btn-info btn-xs"  href="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL('action=AddEdit&intLegalPartyId='.$Val->LEGAL_PARTY_ID); ?>" style="color:#FFFFFF" title="Edit Party"><i class="fa fa-edit"></i></a>
																		<?php
																		}
																		if($_SESSION['Delete'] == 'Yes')
																		{
																		?>
																		
																		
										
													<a class="btn btn-danger btn-xs"   href="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL('action=Delete&intLegalPartyId='.$Val->LEGAL_PARTY_ID); ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>
																		<?php
																		}
																		?>	
													</td>
																
														</tr>	
														<?php
														}
													  ?>
													</table>
												</div>
											</div>
										<?php
										}
																		
										
									}
								}
								else
								{
									?>
									<p style="color:#FF0000; text-align:center">No Data Found....</p>
									<?php
									
								}
								?>
							</div>
						</section>
					</aside>
					<?php
				
				?>
				</div>
			</div>
		<?php
		}
		elseif($action=='AddEdit')
		{
		
			$intLegalPartyId=$paramArray['intLegalPartyId'];
			//echo '<pre>'; print_r($paramArray);
			$arrPartiesData=array();
			$strPartyType='';
			if($intLegalPartyId>0)
			{
				$arrSeach=array('flag'=>'Edit', 'intLegalPartyId'=>$intLegalPartyId);
				$arrPartiesData=$objInsLegalManager->GetPartiesData($arrSeach);
				$strPartyType=$arrPartiesData[0]->PARTY_TYPE;
				//echo '<pre>'; print_r($arrPartiesData); die;
				
			}	
			?>
			<form action="AddEditInsCaseParties.php?urlstring=<?php echo EncryptURL("action=InsertUpdate")?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" name="intLegalPartyId" id="intLegalPartyId" value="<?php echo $intLegalPartyId;?>">
					
					<!----------------------------Parties Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Add/Edit Parties</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
												<label for="Objective">Party Type<span style="color:#FF0000">*</span></label>
												<select name="strPartyType" id="strPartyType" class="form-control" onchange="showHidePartyInfo(this.value)" required
												<?php if($strPartyType!=''){ echo 'disabled';}?>
												>
													<option value="">Select</option>
													<option value="Employee" <?php if($strPartyType=='Employee') { echo 'selected';}?>>Employee</option>
												
													<option value="Other Organization" <?php if($strPartyType=='Other Organization') { echo 'selected';}?>>Other Organization</option>
													<option value="Other Individual" <?php if($strPartyType=='Other Individual') { echo 'selected';}?>>Other Individual</option>   
												</select>
												</div>
											</div>
										</div>		
									</div>
									<?php
									if($intLegalPartyId>0)
									{
										?>
										<input type="hidden"  name="strPartyType" id="strPartyType" value="<?php echo $strPartyType; ?>"/>
										<?php
										if($strPartyType=='Other Organization')
										{
											
											$ORGANIZATION_NAME=$arrPartiesData[0]->ORGANIZATION_NAME;
											$ORGANIZATION_COUNTRY=$arrPartiesData[0]->ORGANIZATION_COUNTRY;
											$ORGANIZATION_STATE=$arrPartiesData[0]->ORGANIZATION_STATE;
											$ORGANIZATION_DISTRICT=$arrPartiesData[0]->ORGANIZATION_DISTRICT;
											$ORGANIZATION_ADDRESS=$arrPartiesData[0]->ORGANIZATION_ADDRESS;
											$ORGANIZATION_EMAIL=$arrPartiesData[0]->ORGANIZATION_EMAIL;
											$ORGANIZATION_PH_NO=$arrPartiesData[0]->ORGANIZATION_PH_NO;
											$ORGANIZATION_CONTACT_PERSON_NAME=$arrPartiesData[0]->ORGANIZATION_CONTACT_PERSON_NAME;
											$ORGANIZATION_CONTACT_PERSON_DESIGNATION=$arrPartiesData[0]->ORGANIZATION_CONTACT_PERSON_DESIGNATION;
											$ORGANIZATION_CONTACT_PERSON_EMAIL=$arrPartiesData[0]->ORGANIZATION_CONTACT_PERSON_EMAIL;
											$ORGANIZATION_CONTACT_PERSON_PH_NO=$arrPartiesData[0]->ORGANIZATION_CONTACT_PERSON_PH_NO;
											
											$arrSrch=array('flag'=>'Party_ORG');
											
											$arrCountryData=$objInsLegalManager->GetAdvOrgDistinctCountry($arrSrch);
											$arrStateData=$objInsLegalManager->GetAdvOrgDistinctState($arrSrch);
											$arrDistrictData=$objInsLegalManager->GetAdvOrgDistinctDistrict($arrSrch);
										?>	
										<div>
											<h5>
												<div class="row">
													<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $subHeadingColour;?>">						
													<h4 class="box-title"><font color="#333">Organization Information</font></h4>
													</div>
												</div>
											</h5>
											<div class="row">
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Name<span style="color:#FF0000">*</span></label>	
													<input required type="text" name="strOrgName" id="strOrgName" class="form-control" onkeypress="checkVarChar('strOrgName')" value="<?php echo $ORGANIZATION_NAME;  ?>"/> 
													</div>
												</div>
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Country<span style="color:#FF0000">*</span></label>
													<select required name="strOrgCountryName" id="strOrgCountryName" class="form-control" onChange="showCountryName(this.value)">
														<option value="">Select</option>
														<option value="AddNew">Add New</option>
														<?php
														foreach($arrCountryData as $cVal)
														{
														?>
														<option value="<?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?>" <?php if($cVal->ADVOCATE_OFFICE_COUNTRY==$ORGANIZATION_COUNTRY){ echo 'selected';} ?> ><?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?></option>
														<?php
														}
														?>
													</select>
													<input name="strNewOrgCountryName" id="strNewOrgCountryName" class="form-control"  style="display:none"> 
													</div>
												</div>
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">State<span style="color:#FF0000">*</span></label>
														<select required name="strOrgStateName" id="strOrgStateName" class="form-control" onChange="showStateName(this.value)">
															<option value="">Select</option>
															<option value="AddNew">Add New</option>
														<?php
															foreach($arrStateData as $sVal)
															{
															?>
															<option value="<?php echo $sVal->ADVOCATE_OFFICE_STATE;?>" <?php if($sVal->ADVOCATE_OFFICE_STATE==$ORGANIZATION_STATE){ echo 'selected';} ?>><?php echo $sVal->ADVOCATE_OFFICE_STATE;?></option>
															
															<?php
															}
														?>
														</select>
													<input name="strNewOrgStateName" id="strNewOrgStateName" class="form-control" style="display:none">
													</div>
												</div>	
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">District<span style="color:#FF0000">*</span></label>
															<select required name="strOrgDistrictName" id="strOrgDistrictName" class="form-control" onChange="showDistrictName(this.value)">
															<option value="">Select</option>
															<option value="AddNew">Add New</option>
														<?php
															foreach($arrDistrictData as $dVal)
															{
															?>
																<option value="<?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?>" <?php if($dVal->ADVOCATE_OFFICE_DISTRICT==$ORGANIZATION_DISTRICT){ echo 'selected';} ?>><?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?></option>
															<?php
															}
														?>
														</select>
													<input name="strNewOrgDistrictName" id="strNewOrgDistrictName" class="form-control" style="display:none">
													</div>
												</div>
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Address<span style="color:#FF0000">*</span></label>
													<textarea required name="txtOrgAddress" id="txtOrgAddress" class="form-control"> <?php echo $ORGANIZATION_ADDRESS;  ?></textarea>
													</div>
												</div>	
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Email<span style="color:#FF0000">*</span></label>
														<input required type="text" name="strOrgEmail" id="strOrgEmail" class="form-control"  value="<?php echo $ORGANIZATION_EMAIL;  ?>">
													</div>
												</div>	
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Phone<span style="color:#FF0000">*</span></label>
														<input required type="text" maxlength="10" name="orgPhoneNo" id="orgPhoneNo" class="form-control" value="<?php echo $ORGANIZATION_PH_NO;  ?>">
													</div>
												</div>	
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Contact Person Name<span style="color:#FF0000">*</span></label>
														<input required type="text" name="strOrgContactPersonName" id="strOrgContactPersonName" class="form-control" onkeypress="checkVarChar('strOrgContactPersonName')"  value="<?php echo $ORGANIZATION_CONTACT_PERSON_NAME;  ?>"/>
													</div>
												</div>	
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Contact Person Designation<span style="color:#FF0000">*</span></label>
														<input required type="text" name="strOrgContactPersonDesignation" id="strOrgContactPersonDesignation" class="form-control" value="<?php echo $ORGANIZATION_CONTACT_PERSON_DESIGNATION;  ?>"/>
													</div>
												</div>
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">Organization Contact Person Email<span style="color:#FF0000">*</span></label>
														<input required type="text" name="strOrgContactPersonEmail" id="strOrgContactPersonEmail" class="form-control"value="<?php echo $ORGANIZATION_CONTACT_PERSON_EMAIL;  ?>"/>
													</div>
												</div>	
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">	Organization Contact Person Phone<span style="color:#FF0000">*</span></label>
														<input required type="text" maxlength="10" name="strOrgContactPersonPhone" id="strOrgContactPersonPhone" class="form-control"
														value="<?php echo $ORGANIZATION_CONTACT_PERSON_PH_NO;  ?>"/>
													</div>
												</div>	
											</div>
										</div>
										<?php
										}	
										elseif($strPartyType=='Other Individual' ||  $strPartyType=='Employee')
										{
										
											$arrSrch=array('flag'=>'Party_IND');
											
											$arrCountryData=$objInsLegalManager->GetAdvOrgDistinctCountry($arrSrch);
											$arrStateData=$objInsLegalManager->GetAdvOrgDistinctState($arrSrch);
											$arrDistrictData=$objInsLegalManager->GetAdvOrgDistinctDistrict($arrSrch);
											
											
											$INDIVIDUAL_CONTACT_PERSON_NAME=$arrPartiesData[0]->INDIVIDUAL_CONTACT_PERSON_NAME;
											$INDIVIDUAL_COUNTRY=$arrPartiesData[0]->INDIVIDUAL_COUNTRY;
											$INDIVIDUAL_STATE=$arrPartiesData[0]->INDIVIDUAL_STATE;
											$INDIVIDUAL_DISTRICT=$arrPartiesData[0]->INDIVIDUAL_DISTRICT;
											$INDIVIDUAL_ADDRESS=$arrPartiesData[0]->INDIVIDUAL_ADDRESS;
											$INDIVIDUAL_EMAIL=$arrPartiesData[0]->INDIVIDUAL_EMAIL;
											$INDIVIDUAL_PH_NO=$arrPartiesData[0]->INDIVIDUAL_PH_NO;
										
											
										?>	
										<div>
										<h5>
											<div class="row">
												<div class="box-header with-border colo-md-12 col-sm-12" style="background:<?php echo $subHeadingColour;?>">						
													<h4 class="box-title"><font color="#333"><?php echo $strPartyType; ?> Information</font></h4>
												</div>
											</div>
										</h5>
										
											<div class="row">
												<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
													<label for="Objective">Name<span style="color:#FF0000">*</span></label>	
														<input required type="text" name="strIndiviContactPersonName_1" id="strIndiviContactPersonName_1" class="form-control" value="<?php  echo $INDIVIDUAL_CONTACT_PERSON_NAME;?>">
													</div>
												</div>
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Country</label>
													<select  name="strIndiviCountryName_1" id="strIndiviCountryName_1" class="form-control" onChange="showCountryNameInd(this.value,1)">
														<option value="">Select</option>
														<option value="AddNew">Add New</option>
														<?php
															foreach($arrCountryData as $cVal)
															{
															?>
																<option value="<?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?>"  <?php if($cVal->ADVOCATE_OFFICE_COUNTRY==$INDIVIDUAL_COUNTRY){ echo 'selected';} ?>  ><?php echo $cVal->ADVOCATE_OFFICE_COUNTRY;?></option>
															<?php
															}
														?>
													</select>
												<input name="strNewIndiviCountryName_1" id="strNewIndiviCountryName_1" class="form-control"  style="display:none"> 
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
													<div class="form-group has-feedback" >
														<label for="Objective">State</label>
														<select  name="strIndiviStateName_1" id="strIndiviStateName_1" class="form-control" onChange="showStateNameInd(this.value,1)">
															<option value="">Select</option>
															<option value="AddNew">Add New</option>
															<?php
															foreach($arrStateData as $sVal)
															{
															?>
																<option value="<?php echo $sVal->ADVOCATE_OFFICE_STATE;?>" <?php if($sVal->ADVOCATE_OFFICE_STATE==$INDIVIDUAL_STATE){ echo 'selected';} ?>><?php echo $sVal->ADVOCATE_OFFICE_STATE;?></option>
															
															<?php
															}
															?>
														</select>
													<input name="strNewIndiviStateName_1" id="strNewIndiviStateName_1" class="form-control" style="display:none">
													</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">District</label>
													<select  name="strIndiviDistrictName_1" id="strIndiviDistrictName_1" class="form-control" onChange="showDistrictNameInd(this.value,1)">
														<option value="">Select</option>
														<option value="AddNew">Add New</option>
														<?php
															foreach($arrDistrictData as $dVal)
															{
															?>
																<option value="<?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?>" <?php if($dVal->ADVOCATE_OFFICE_DISTRICT==$INDIVIDUAL_DISTRICT){ echo 'selected';} ?>><?php echo $dVal->ADVOCATE_OFFICE_DISTRICT;?></option>
															<?php
															}
														?>
													</select>
												<input name="strNewIndiviOrgDistrictName_1" id="strNewIndiviOrgDistrictName_1" class="form-control" style="display:none">
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Individual Address</label>
													<textarea  name="txtIndiviAddress_1" id="txtIndiviAddress_1" class="form-control"><?php echo $INDIVIDUAL_ADDRESS;?> </textarea>
												</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Email</label>
												<input  type="text" name="strIndiviContactPersonEmail_1" id="strIndiviContactPersonEmail_1" class="form-control" value="<?php echo $INDIVIDUAL_EMAIL;?>">
												</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Phone # </label>
													<input  type="text" maxlength="10" name="strIndividualPhone_1" id="strIndividualPhone_1" class="form-control" value="<?php echo $INDIVIDUAL_PH_NO;?>">
													<input type="hidden" name="addMore" id="addMore" value="1">
												</div>
											</div>	
											</div>
										</div>
										<?php
										}
									}
									
									?>
									<div id=strPartyTypeDiv>
									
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
           </br>
			<script src="../../js/func_ajax.js"></script>	
            <script>
				function showHidePartyInfo(strPartyType)
				{	
					var row=1;
					callAjax('strPartyTypeDiv', "../Ajax/GetDataPartyType.php", 
					{
					params:"strPartyType="+strPartyType+"&row="+row,
					meth:"get",
					async:true,
					startfunc:"s_function('strPartyTypeDiv')",
					endfunc:"e_function()",
					errorfunc:"ajaxError()" 
					}
					);
				}	
				
				function AddMoreEmpData(strPartyType)
				{	
					//getMoreRemarkCategory
					var j=document.getElementById('addMore').value;
					var div_id="addMoreEmpDiv_"+j;
					callAjax(div_id,"../Ajax/GetDataPartyType.php", {
					params:"strPartyType="+strPartyType+"&row="+j,
					meth:"get",
					async:true,
					errorfunc:"ajaxError()" }
					);
					document.getElementById('addMore').value = Number(j)+1;
				}	
			    function RemoveMoreEmpData()
				{ 
					var j=document.getElementById('addMore').value;
					var a = Number(j)-1;
					var div_id = "addMoreEmpDiv_"+a;
					document.getElementById(div_id).innerHTML = '';
					document.getElementById('addMore').value =a;
				}
				
			</script> 
             <script src="../../js/func_ajax.js"></script>	
            <script>
			    function showCountryName(val)
				{
					//alert(val);
					if(val=="AddNew")
					{
						document.getElementById('strNewOrgCountryName').style.display=''	
						document.getElementById('strNewOrgCountryName').required=true;
					}
					else
					{
						document.getElementById('strNewOrgCountryName').style.display='none';
						document.getElementById('strNewOrgCountryName').required=false;
					}
				}
				
				function showStateName(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewOrgStateName').style.display=''	
						document.getElementById('strNewOrgStateName').required=true;
					}
					else
					{
						document.getElementById('strNewOrgStateName').style.display='none';
						document.getElementById('strNewOrgStateName').required=false;
					}
				}
			    function showDistrictName(val)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewOrgDistrictName').style.display=''	
						document.getElementById('strNewOrgDistrictName').required=true;
					}
					else
					{
						document.getElementById('strNewOrgDistrictName').style.display='none';
						document.getElementById('strNewOrgDistrictName').required=false;
					}
				}
				
				
				
				
				
				
				
				  function showCountryNameInd(val,row)
				{
					//alert(val);
					if(val=="AddNew")
					{
						document.getElementById('strNewIndiviCountryName_'+row).style.display=''	
						document.getElementById('strNewIndiviCountryName_'+row).required=true;
					}
					else
					{
						document.getElementById('strNewIndiviCountryName_'+row).style.display='none';
						document.getElementById('strNewIndiviCountryName_'+row).required=false;
					}
				}
				
				function showStateNameInd(val,row)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewIndiviStateName_'+row).style.display=''	
						document.getElementById('strNewIndiviStateName_'+row).required=true;
					}
					else
					{
						document.getElementById('strNewIndiviStateName_'+row).style.display='none';
						document.getElementById('strNewIndiviStateName_'+row).required=false;
					}
				}
			    function showDistrictNameInd(val,row)
				{
					if(val=="AddNew")
					{
						document.getElementById('strNewIndiviOrgDistrictName_'+row).style.display=''	
						document.getElementById('strNewIndiviOrgDistrictName_'+row).required=true;
					}
					else
					{
						document.getElementById('strNewIndiviOrgDistrictName_'+row).style.display='none';
						document.getElementById('strNewIndiviOrgDistrictName_'+row).required=false;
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
