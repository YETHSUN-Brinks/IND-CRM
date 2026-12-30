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

$pageName="Enquiry Status";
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

//$strType='Customer';
//$arrSrch=array('strType'=>$strType,'flag'=>'Parent');
//$arrEnquiryStatus=$objSalesManager->GetEnquiryStatus($arrSrch);
switch($action)
{
	case 'Search':
		//echo '<pre>'; print_r($_POST);die;
		$strType=$_POST['strType'];
		$arrSrch=array('strType'=>$strType,'flag'=>'List');
		$arrStageData=$objSalesManager->GetStageData($arrSrch);
		//echo '<pre>'; print_r($arrStageData);die;
		$action='';
	break;
	
	case 'InsertUpdate':
	//echo '<pre>'; print_r($_POST);
	//echo '<pre>'; print_r($paramArray);
	//
	$check=$_POST['check'];
	$arrData=array();
	if(ApexCount($check)>0)
	{
	
		foreach($check as $user_id)
		{
			
			$division_ids='';
			$zones='';
			
			$divisionArray=$_POST['division_'.$user_id];
			
			if(ApexCount($_POST['division_'.$user_id])>0)
			{
				foreach($_POST['division_'.$user_id] as  $division_id)
				{
					$division_ids.=$division_id.',';	
				}
			}
			
			if(ApexCount($_POST['zones'.$user_id])>0)
			{
				foreach($_POST['zones'.$user_id] as  $zonesName)
				{
					$zones.=$zonesName.',';	
				}
			}
			
			
			$division_ids=rtrim($division_ids,',');
			$division_ids=ltrim($division_ids,',');
			$zones=rtrim($zones,',');
			$zones=ltrim($zones,',');
			
			$isNotificationSend='No';
			if($_POST['isNotificationSend'.$user_id]=='Yes')
				$isNotificationSend=$_POST['isNotificationSend'.$user_id];
			
			
			$arrData[]=array(
			'user_id'=>$user_id,
			'priority'=>$_POST['priority'],
			'type'=>$paramArray['strType'],
			'designation_id'=>$_POST['designation_id'.$user_id], 
			'division_id'=>$division_ids,
			'department_id'=>$_POST['department_id'.$user_id], 
			'zones'=>$zones,
			'is_final'=>$_POST['isFinalStage'],
			'is_final_notif_to_user'=>$isNotificationSend,
			'created_on'=>date('Y-m-d'),
			'updated_on'=>date('Y-m-d'),
			'stage_name'=>$_POST['stage_name'],
			'is_approver_initiator'=>$_POST['isApproverInitiate'.$user_id],
			'intStageId'=>$paramArray['intStageId']
			);
		}
	}
	
	
	//echo '<pre>'; print_r($arrData); die;
	$intId=$objSalesManager->InsertUpdatesSalesApproverStage($arrData); 
     //echo '<pre>'; print_r($intId); die;
	if($intId || $intId==0)
	{
		if($_POST['intStageId']!='')
			$msg='updated';
		else
			$msg='added';
				
		header("location:ApproveStage.php?urlstring=".EncryptURL("action=&msg=".'Stage has been '.$msg.'  successfully.'));
		
	}
	else
	{
		header("location:ApproveStage.php?urlstring=".EncryptURL("action=&msg=error"));
		
	}
	$action='';
	break;
	
	case 'Delete':
	//echo '<pre>'; print_r($paramArray);die;
	$intStageId=$paramArray['intStageId'];
	$strType=$paramArray['strType'];

	$arrDelData=array('intStageId'=>$intStageId);
	
	//echo '<pre>'; print_r($arrData); die;
	$intId=$objSalesManager->DeleteStage($arrDelData);
	//echo '<pre>'; print_r($arrJobs); die;
	if($intId || $intId==0)
	{	
		
		
		header("location:ApproveStage.php?urlstring=".EncryptURL("action=&msg=".'Stage has been deleted successfully.'));
		
	}
	else
	{
		header("location:ApproveStage.php?urlstring=".EncryptURL("action=&msg=error"));
		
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
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<form action="ApproveStage.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post" enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<aside class="db-info-block">
				 <section class="db-info-title">
				  <div>
					 <div class="db-box-title">
						<h4><font color="#67757c" size="4">Search</font></h4>
					 </div>
				  </div>
				<div class="row" style="margin-left:8px;">
				<div class="colo-md-3 col-sm-3">
				   <div class="form-group has-feedback">
					 <label for="objective">Type<span style="color:#FF0000">&nbsp;</span></label>
							<select id="strType" name="strType" class="form-control">
								<option value=""> Select Type</option>
								<option value="Customer" <?php if($strType=='Customer') echo 'selected';?>> Customer</option>
								<option value="Vendor"  <?php if($strType=='Vendor') echo 'selected';?>> Vendor</option>
							</select>
						</div> 
					</div> 
					
					<div class="colo-md-2 col-sm-2">
					   <div class="form-group has-feedback" >
							 <label for="Objective">&nbsp;</label>
							<div>
								 <button type="submit" class="btn btn-info btn-sm" title="Search Court"><i class="fa fa-search"></i></button>
							</div>
						</div>
					  </div>
					</div>
				  </section>
				</aside>
				</form>
				</div>						
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">List Of Approver/Initiator</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes' && $strType!='' )
									{
									?>
									<a class="btn btn-info btn-sm" href="ApproveStage.php?urlstring=<?php echo EncryptURL("action=AddEdit&strType=".$strType);?>" title="Add Enquiry Status"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
											<tr width="100%" class="table-heading" >
												<th width="5%">#</th>
												<th>Name</th>
												<th>Type</th>
												<th>Is Approver/Initiator</th>
												<th>Designation</th>
												<th>Zones </th>
												<th>Is Final Stage</th>
												<th>Stage Notification</th>
												<th>Action</th>
											</tr>
											<?php
											//echo '<pre>'; print_r($arrEnquiryStatus); die;
											if(ApexCount($arrStageData)>0)	
											{
												
												foreach($arrStageData as $stageName=>$stageVal)
												{
													$i=1;
												?>
													
													<tr width="100%" >
														<th  colspan='8' style="font-weight:600"><?php echo $stageVal[0]->STAGE_NAME; ?></th>
															<th>
															
															<?php 
															if($_SESSION['Edit'] == 'Yes')
															{
															?>
															<a class="btn btn-info btn-xs"  title="Edit Status"  href="ApproveStage.php?urlstring=<?php echo EncryptURL("action=AddEdit&intStageId=".$stageVal[0]->SALES_STAGE_ID.'&strType='.$strType) ?>" style="color:#FFFFFF" ><i class="fa fa-edit"></i></a>
															<?php
															}
															if($_SESSION['Delete'] == 'Yes')
															{
															?>	
															<a class="btn btn-danger btn-xs"   href="ApproveStage.php?urlstring=<?php echo EncryptURL("action=Delete&intStageId=".$stageVal[0]->SALES_STAGE_ID.'&strType='.$strType) ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>
															<?php
															}
															?>
															</th>
													</tr>
												
													<?php
													foreach($stageVal as $stVal)
													{
														?>
														<tr >
															<th><?php echo $i++;?></th>
															<th><?php echo $stVal->USER_NAME;?></th>
															<th><?php echo $stVal->TYPE;?></th>
															<th><?php echo $stVal->IS_APPROVER_INITIATOR;?> </th>
															<th><?php echo $stVal->DESIGNATION_NAME;?> </th>
															<th><?php echo $stVal->ZONES;?></th>
															<th><?php echo $stVal->IS_FINAL;?> </th>
															<th colspan="2"><?php echo $stVal->IS_FINAL_NOTIF_TO_USER;?> </th>
														</tr>
														<?php
													}
												
												}
											
											}
											else
											{
												?>
												<tr width="100%" >
													<th style="color:#FF0000; text-align:center "  colspan="100%">No Data Found</th>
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
		elseif($action=='AddEdit')
		{
				//echo '<pre>'; print_r($paramArray);
				$intStageId=$paramArray['intStageId'];
				$strType=$paramArray['strType'];
				$arrEmp=$objSalesManager->GetEmployeeForLead($arrSrch);
				
				$userWiseData=array();
				
				
				if($intStageId>0)
				{
					
					$arrSrch=array('strType'=>$strType,'flag'=>'Edit','intStageId'=>$intStageId);
					$arrStageDetails=$objSalesManager->GetStageData($arrSrch);
					
					//echo '<pre>'; print_r($arrStageDetails);
					if(ApexCount($arrStageDetails)>0)
					{
						foreach($arrStageDetails as $vle)
						{
							$userWiseData[$vle->USER_ID]=$vle;
						}
					}
					
					
				}
				
				//echo '<pre>'; print_r($userWiseData);die;
				$arrSerch=array('strContractFor'=>$strType);
				$arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSerch);
				?>
				
				
					<form name="attReport" action="ApproveStage.php?urlstring=<?php echo EncryptURL('action=InsertUpdate&intStageId='.$intStageId.'&strType='.$strType); ?>"  method="post" enctype="multipart/form-data">
				   <aside class="db-info-block">
					 <section class="db-info-title">
							<div class="db-box-title">
							  <h4><font color="#67757c" size="3">Add Stage For <?php echo $strType; ?> </font></h4>
							</div>
							<div class="row">
								<div class="colo-md-4 col-sm-4">
									<div class="form-group has-feedback" >
										<label for="Objective">Stage Name</label><span style="color:#FF0000">*</span>
										<div>	
											<input type="text" name="stage_name" id="stage_name" value="<?php echo $arrStageDetails[0]->STAGE_NAME;?>" class="form-control" required />
										</div>
									</div>
								</div>    
								<div class="colo-md-4 col-sm-4">
									<div class="form-group has-feedback" >
										<label for="Objective">Priority</label><span style="color:#FF0000">*</span>
										<div>		
											<input type="number" name="priority" id="priority" value="<?php echo $arrStageDetails[0]->PRIORITY;?>" class="form-control" required />
										</div>
									</div>
								</div> 
								<div class="colo-md-4 col-sm-4">
									<div class="form-group has-feedback"> 
										<label for="objective">Is Final Stage<span style="color:#FF0000">*</span></label>
										<select id="isFinalStage" name="isFinalStage" class="form-control">
											<option value=""> Select </option>
											<option value="No" <?php if($arrStageDetails[0]->IS_FINAL=='No') echo 'selected';?>> No</option>
											<option value="Yes"  <?php if($arrStageDetails[0]->IS_FINAL=='Yes') echo 'selected';?>> Yes</option>
										</select>
									</div> 
								</div>
							</div>	
							
							<br/>
							<div class="row">	
								<div class="colo-md-12 col-sm-12 ">
								<aside class="db-info-block">
								  <section class="db-info-title">
										<div style="min-height:400px;">
											<div class="db-box-title">						
												<h4><font color="#2a2a2a" size="3">Please choose Initiator/Approver for the stage.</font></h4>
											</div>
											<span class="display-heading-right">
												
											</span>
											<div class="box-body db-padding-5">
												<div class="box-body table-responsive no-padding">
													<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
														<tr width="100%" class="table-heading" >
															<th width="10%">#</th>
															<th>User</th>
															<th>Designation</th>
															<th>Department</th>
															<th>Division </th>
															<th>Zones </th>
															<th>Is Initiator/Approver </th>
															<th>Is Notification Send</th>
														</tr>
														<?php
														//echo '<pre>'; print_r($arrEmp); die;
														if(ApexCount($arrEmp)>0)	
														{
															$i=1;
															foreach($arrEmp as $vals)
															{
																$USER_ID=$vals->USER_ID;
																$userWiseDatas=$userWiseData[$USER_ID];
																//echo '<pre>'; print_r($userWiseDatas); 
																$arrDivision=array();
																$arrZonesAdded=array();
																
																if($userWiseDatas->DIVISION_ID!='')
																	$arrDivision=explode(',',$userWiseDatas->DIVISION_ID);
																	
																if($userWiseDatas->ZONES!='')
																	$arrZonesAdded=explode(',',$userWiseDatas->ZONES);
																
																
																?>
																<tr width="100%" class="table-heading" >
																	<td width="5%">
																	<input type="checkbox" name="check[]" id="check<?php echo $USER_ID; ?>"  value="<?php echo $USER_ID; ?>" <?php if(ApexCount($arrDivision)>0 || ApexCount($arrZonesAdded)>0 || $userWiseDatas->IS_APPROVER_INITIATOR!='' || $userWiseDatas->IS_FINAL_NOTIF_TO_USER=='Yes'){ echo 'checked';} ?>  />
																		<label for="check<?php echo $USER_ID; ?>"><?php echo $i++; ?></label>
																	
																	
															<input type="hidden" name="designation_id<?php echo $USER_ID; ?>"  value="<?php echo $vals->DESIGNATION_ID; ?>"  />
															<input type="hidden" name="department_id<?php echo $USER_ID; ?>"  value="<?php echo $vals->DEPARTMENT_ID; ?>"  />
																	
																	 
																	</td>
																	<td><?php echo $vals->USER_NAME.'('.$vals->AD_USER_NAME.')'; ?></td>
																	<td><?php echo $vals->DESIGNATION_NAME; ?></td>
																	<td><?php echo $vals->DEPT_NAME; ?></td>
																	<td>
																		<div class="row">	
																	
																		<?php				
																		if(ApexCount($arrDivisionData)>0)
																		{
																			foreach($arrDivisionData as $divi)
																			{
																			?>
																			
																			<div class="colo-md-6 col-sm-6">
																				<div class="form-group has-feedback">
																					
																					<input type="checkbox" name="division_<?php echo $USER_ID; ?>[]" id="division_<?php echo $USER_ID.'_'.$divi->DIVISION_ID; ?>"  value="<?php echo $divi->DIVISION_ID; ?>"  <?php if(in_array($divi->DIVISION_ID, $arrDivision)){ echo 'checked';} ?> />
																					<label for="division_<?php echo $USER_ID.'_'.$divi->DIVISION_ID; ?>"><?php echo $divi->NAME; ?></label>
																				</div> 
																			</div>
																			<?php
																			}
																		}
																		
																		?>
																		</div>
																	 </td>
																	<td>
																	<div class="row">
																		<?php	
																		$arrZones=['East','West','North','South','HO'];			
																		if(ApexCount($arrZones)>0)
																		{
																			foreach($arrZones as $key=>$zones)
																			{
																			?>
																			<div class="colo-md-6 col-sm-6">
																				<div class="form-group has-feedback">
																					
																					<input type="checkbox" name="zones<?php echo $USER_ID; ?>[]" id="zones<?php echo $USER_ID.'_'.$key; ?>"  value="<?php echo $zones; ?>"   <?php if(in_array($zones, $arrZonesAdded)){ echo 'checked';} ?>  />
																					<label for="zones<?php echo $USER_ID.'_'.$key; ?>"><?php echo $zones; ?></label>
																				</div> 
																			</div>
																			<?php
																			}
																		}
																		?>
																		</div> 
																		</td>
																		<td>
																			<select id="isApproverInitiate<?php echo $USER_ID; ?>" name="isApproverInitiate<?php echo $USER_ID; ?>" class="form-control" style="width:120px;">
																				<option value=""> Select </option>
																				<option value="Initiator" <?php if($userWiseDatas->IS_APPROVER_INITIATOR=='Initiator') echo 'selected';?>> Initiator</option>
																				<option value="Approver"  <?php if($userWiseDatas->IS_APPROVER_INITIATOR=='Approver') echo 'selected';?>> Approver</option>
																				<option value="Both"  <?php if($userWiseDatas->IS_APPROVER_INITIATOR=='Both') echo 'selected';?>> Both</option>
																			</select>
																		 </td>
																	<td>
																		<input type="checkbox" name="isNotificationSend<?php echo $USER_ID; ?>" id="isNotificationSend<?php echo $USER_ID; ?>"  value="Yes"  <?php if($userWiseDatas->IS_FINAL_NOTIF_TO_USER=='Yes'){ echo 'checked';} ?> />
																		<label for="isNotificationSend<?php echo $USER_ID; ?>"></label>
																	</td>
																</tr>
																
																<?php
															}
														}
														else
														{
															?>
															<tr width="100%" >
																<th style="color:#FF0000; text-align:center "  colspan="100%">No Data Found</th>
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
							
					  </section>
				   </aside>
				   <div class="row" style="text-align:right;margin-top:5px">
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
</div> 
    
<?php
$pagetitle = $title." : ".$pageName;
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
