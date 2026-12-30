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
		//echo '<pre>'; print_r($_SESSION);die;
		//echo "<pre>"; print_r($_POST);
		$strType=$_POST['strType'];
		$arrSrch=array('strType'=>$strType,'flag'=>'Parent');
	    //echo '<pre>'; print_r($arrSrch); 
		$arrEnquiryStatus=$objSalesManager->GetEnquiryStatus($arrSrch);
		//echo '<pre>'; print_r($arrEnquiryStatus); die;
	$action='';
	break;
	
	case 'InsertUpdate':
	//echo '<pre>'; print_r($_POST);
	//echo '<pre>'; print_r($paramArray);
	$strStatus=$_POST['strStatus'];
	$strStatusCode=$_POST['strStatusCode'];
	$order=$_POST['order'];
	$strEnquiryType=$_POST['strEnquiryType'];
	$strHeadCatId=$_POST['strHeadCatId'];
	$strDes=$_POST['strDes'];
	$intEnquiryStatusId=$paramArray['intEnquiryStatusId'];

	$arrData=array('intEnquiryStatusId'=>$intEnquiryStatusId,
	'strStatus'=>$strStatus,
	'strStatusCode'=>$strStatusCode,
	'order'=>$order,
	'strEnquiryType'=>$strEnquiryType,
	'strHeadCatId'=>$strHeadCatId,
	'strDes'=>$strDes
	);
	//echo '<pre>'; print_r($arrData); die;
	$intId=$objSalesManager->InsertUpdatesStage($arrData); 
     //echo '<pre>'; print_r($intId); die;
	if($intId || $intId==0)
	{
		if($intEnquiryStatusId!='')
			$msg='updated';
		else
			$msg='added';
				
		header("location:AddEditEnquiryStatus.php?urlstring=".EncryptURL("action=&msg=".'Status has been '.$msg.'  successfully.'));
		
	}
	else
	{
		header("location:AddEditEnquiryStatus.php?urlstring=".EncryptURL("action=&msg=error"));
		
	}
	$action='';
	break;
	
	case 'Delete':
	
	//echo '<pre>'; print_r($_POST);
	//e/cho '<pre>'; print_r($paramArray);die;
	$intEnquiryStatusId=$paramArray['intEnquiryStatusId'];

	$arrDelData=array('intEnquiryStatusId'=>$intEnquiryStatusId);
	
	//echo '<pre>'; print_r($arrData); die;
	$intId=$objSalesManager->DeleteEnquiryStatus($arrDelData);
	//echo '<pre>'; print_r($arrJobs); die;
	if($intId || $intId==0)
	{	
		
		
		header("location:AddEditEnquiryStatus.php?urlstring=".EncryptURL("action=&msg=".'Status has been deleted successfully.'));
		
	}
	else
	{
		header("location:AddEditEnquiryStatus.php?urlstring=".EncryptURL("action=&msg=error"));
		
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
					<form action="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post" enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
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
					  <div class="colo-md-4 col-sm-4">
					   <div class="form-group has-feedback" >
							 <label for="Objective">&nbsp;</label>
							<div>
								 <a class="btn btn-info btn-sm" href="ApproveStage.php" title="Approver List"><i class="fa fa-plus"> </i> Add/Edit Approver</a>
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
									<h4><font color="#2a2a2a" size="3">List Of Status</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes' && $strType!='' )
									{
									?>
									<a class="btn btn-info btn-sm" href="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL("action=AddEdit&strType=".$strType);?>" title="Add Enquiry Status"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
											<tr width="100%" class="table-heading" >
												<th width="10%">#</th>
												<th>Name</th>
												<th>Code</th>
												<th>Remark</th>
												<th>Order </th>
												<th>Type </th>
												<th>Action</th>
											</tr>
											<?php
											//echo '<pre>'; print_r($arrEnquiryStatus); die;
											if(ApexCount($arrEnquiryStatus)>0)	
											{
												$i=1;
												foreach($arrEnquiryStatus as $arrEnquiryStatusVal)
												{
													//RED_HR_LOCATION_IDS
													if($arrEnquiryStatusVal->SALES_ENQUIRY_STATUS_ID!='')
													{
														$arrSrch=array('strType'=>$arrEnquiryStatusVal->ENQUIRY_TYPE,'intEnquiryParentId'=>$arrEnquiryStatusVal->SALES_ENQUIRY_STATUS_ID,'flag'=>'Child');
														$arrEnquiryChildStatus=$objSalesManager->GetEnquiryStatus($arrSrch);
													}
													//echo '<pre>'; print_r($arrEnquiryStatus); 
												?>
												<tr width="100%" >
													<th><?php echo $i++;?></th>
													<th><?php echo $arrEnquiryStatusVal->ENQUIRY_STATUS_NAME;?></th>
													<th><?php echo $arrEnquiryStatusVal->ENQUIRY_STATUS_CODE;?></th>
													<th><?php echo $arrEnquiryStatusVal->REMARK;?></th>
													<th><?php echo $arrEnquiryStatusVal->ORDER;?> </th>
													<th><?php echo $arrEnquiryStatusVal->ENQUIRY_TYPE;?> </th>
													<th>
													<a class="btn btn-info btn-xs"  title="Edit Status"  href="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL("action=AddEdit&intEnquiryStatusId=".$arrEnquiryStatusVal->SALES_ENQUIRY_STATUS_ID.'&strType='.$strType) ?>" style="color:#FFFFFF" ><i class="fa fa-edit"></i></a>
															
															
															<?php
															if(ApexCount($arrEnquiryChildStatus)==0)
															{
															?>
															<a class="btn btn-danger btn-xs"   href="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL("action=Delete&intEnquiryStatusId=".$arrEnquiryStatusVal->SALES_ENQUIRY_STATUS_ID) ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>
															<?php
															}
															?>
												</tr>
												
													<?php
													foreach($arrEnquiryChildStatus as $arrEnquiryChildVal)
													{
														?>
														<tr >
															<th>--Sub Status--</th>
															<th><?php echo $arrEnquiryChildVal->ENQUIRY_STATUS_NAME;?></th>
															<th><?php echo $arrEnquiryChildVal->ENQUIRY_STATUS_CODE;?></th>
															<th><?php echo $arrEnquiryChildVal->REMARK;?></th>
															<th><?php echo $arrEnquiryChildVal->ORDER;?> </th>
															<th><?php echo $arrEnquiryChildVal->ENQUIRY_TYPE;?> </th>
															<th>
															<?php 
															if($_SESSION['Edit'] == 'Yes')
															{
															?>
															
															
															<a class="btn btn-info btn-xs"  title="Edit Status"  href="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL("action=AddEdit&intEnquiryStatusId=".$arrEnquiryChildVal->SALES_ENQUIRY_STATUS_ID.'&strType='.$strType) ?>" style="color:#FFFFFF" ><i class="fa fa-edit"></i></a>
															<?php
															}
															if($_SESSION['Delete'] == 'Yes')
															{
															?>	
															<a class="btn btn-danger btn-xs"   href="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL("action=Delete&intEnquiryStatusId=".$arrEnquiryChildVal->SALES_ENQUIRY_STATUS_ID) ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>
															<?php
															}
															?>
															</th>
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
				$intEnquiryStatusId=$paramArray['intEnquiryStatusId'];
				$strType=$paramArray['strType'];
				
				if($intEnquiryStatusId!='')
				{
					$arrSrch=array('intEnquiryStatusId'=>$intEnquiryStatusId);
					$arrStatusData=$objSalesManager->GetEnquiryStatus($arrSrch);
				}
				$arrSrch=array('strType'=>$strType,'flag'=>'Parent');
				$arrEnquiryStatus=$objSalesManager->GetEnquiryStatus($arrSrch);
				//echo '<pre>'; print_r($arrEnquiryStatus);die;
				?>
				
				
					<form name="attReport" action="AddEditEnquiryStatus.php?urlstring=<?php echo EncryptURL('action=InsertUpdate&intEnquiryStatusId='.$intEnquiryStatusId); ?>"  method="post" enctype="multipart/form-data">
                       <aside class="db-info-block">
                         <section class="db-info-title">
                           <div>
                               <div class="db-box-title">
                                  <h4><font color="#67757c" size="3">Add Enquery Status</font></h4>
                               </div>
						 <div class="row">
							<div class="col-md-3 col-sm-3">
								<div class="form-group has-feedback" >
									<label for="Objective">Status</label><span style="color:#FF0000">*</span>
									<div>	
										<input type="text" name="strStatus" id="strStatus" value="<?php echo $arrStatusData[0]->ENQUIRY_STATUS_NAME;?>" class="form-control" required />
									</div>
								</div>
							</div>    
							<div class="col-md-3 col-sm-3 ">
							   <div class="form-group has-feedback" >
									<label for="Objective">Status Code</label><span style="color:#FF0000">*</span>
									<div>	
										<input type="text" name="strStatusCode" id="strStatusCode"  value="<?php echo $arrStatusData[0]->ENQUIRY_STATUS_CODE;?>" class="form-control" required/>
									</div>
								</div>
							</div>
							<div class="col-md-3 col-sm-3 ">
							   <div class="form-group has-feedback" >
									<label for="Objective">Order</label>
									<div>	
										<input type="number" min="1" name="order" id="order"  value="<?php echo $arrStatusData[0]->ORDER;?>" class="form-control" />
									</div>
								</div>
							</div>
							<input type="hidden" id="strEnquiryType" name="strEnquiryType" class="form-control" value="<?php echo $strType;?>" >
							
							<div class="col-md-2 col-sm-2 ">
							   <div class="form-group has-feedback" >
									<label for="Objective">Head Status</label><span style="color:#FF0000">*</span>
									<div>	
									<select id="strHeadCatId" name="strHeadCatId" class="form-control" >
										<option value="0"  <?php if('0'==$arrStatusData[0]->RED_SALES_ENQUIRY_STATUS_PARENT_ID) echo 'selected';?>>Head</option>
										<?php
										if(ApexCount($arrEnquiryStatus)>0)
										{
											foreach($arrEnquiryStatus as $arrEnquiryVal)
											{
												?>
												<option value="<?php echo $arrEnquiryVal->SALES_ENQUIRY_STATUS_ID; ?>"  <?php if( $arrEnquiryVal->SALES_ENQUIRY_STATUS_ID==$arrStatusData[0]->SALES_ENQUIRY_STATUS_PARENT_ID) echo 'selected';?>><?php echo $arrEnquiryVal->ENQUIRY_STATUS_NAME; ?></option>
												<?php
											}
										}
										?>
									</select>
									</div>
								</div>
							</div>
							
							<div class="col-md-12 col-sm-12 ">
							   <div class="form-group has-feedback" >
									<label for="Objective"> Remark</label><span style="color:#FF0000">*</span>
									   <div>	
										   <textarea  name="strDes" id="strDes"   class="form-control" required/><?php echo $arrStatusData[0]->REMARK;?></textarea>
                                        </div>
                                     </div>
                                  </div>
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
