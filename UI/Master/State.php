<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');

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
	$currentPagePerm=CheckPermission();
}

$isProjectEditAllow='No';  // it is setting of permission of edit
$isReadOnly='disabled';
if($strUserType=='SuperAdmin' || $strUserType=='User')
{
	$isProjectEditAllow='Yes';
	$isReadOnly='';
}

switch($action)
{

	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		//echo '<pre>'; print_r($_POST); die;
		$intMasterStateId=$_POST['intMasterStateId'];
		$intCountryId=$_POST['intCountryId'];
		$state_name=$_POST['state_name'];
		
		$arrInsertUpdate=array("intMasterStateId"=>$intMasterStateId,"intCountryId"=>$intCountryId,"state_name"=>$state_name);
		$intReturnId=$objMasterManager->InsertUpdateMasterState($arrInsertUpdate);
		
		if($intReturnId>0 || $intReturnId==0)
		{
			$msg='added';
			if($intMasterStateId>0)
			{
				$msg='updated';
			}
			header("location:State?urlstring=".EncryptURL("action=&msg=State has been ".$msg." successfully"));
		}
		else
		{
			header("location:State?urlstring=".EncryptURL("msg=error"));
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
		
		$intMasterStateId=$paramArray['intMasterStateId'];
		$strStateName=$paramArray['strStateName'];
		
		$arrDelete=array("intMasterStateId"=>$intMasterStateId,"strStateName"=>$strStateName);
		$intReturnId=$objMasterManager->DeleteMasterStateById($arrDelete);
		
		if($intReturnId=='Success')
		{
			$msg='deleted';
			header("location:State?urlstring=".EncryptURL("action=&msg=State has been ".$msg." successfully"));
		}
		elseif ($intReturnId == 'District')
		{
			header("location:State?urlstring=".EncryptURL("msg=errorDistrict"));
		}
		elseif ($intReturnId == 'Project')
		{
			header("location:State?urlstring=".EncryptURL("msg=errorProject"));
		}
		else
		{
			header("location:State?urlstring=".EncryptURL("msg=error"));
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
				if($msg=='errorDistrict')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: District is added under the State. Kindly delete all districts under the State before deleting the State</strong>.
				</div>
				<?php
				}
				elseif($msg=='errorProject')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: Project is added under the State. Kindly delete all projects under the State before deleting the State</strong>.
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
					<strong>Error Occurred.</strong>.
				</div>
				<?php
			}
		}
		if($action=='')
		{
			$arrCountrySrch=array('intCountryId'=>$intCountryId,'strArrTypeFlag'=>'CountryWise');
			$arrState=$objMasterManager->GetStateByCountryUniueqId($arrCountrySrch);
			
			//echo '<pre>'; print_r($arrState);
			?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">List States</font></h4>
								</div>
                                <span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes' && $isProjectEditAllow=='Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="State?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>State Name</th>
												<th width="10%" >Action</th>
                                            </tr>
										    <?php
											if(ApexCount($arrState)>0)
											{
												foreach($arrState as $country=>$arrValue)
												{
													$i=1;
													?>
                                                    <tr class="table-subHeading">
                                                        <th colspan="3"><?php echo $country;?></th>
                                                    </tr>
                                                    <?php
													foreach($arrValue as $stateVal)
													{
													?>
														<tr>
															<td width="5%"><?php echo $i++;?></td>
															<td><?php echo $stateVal->STATE_NAME;?></td>
															<td width="10%">
															<?php
                                                            if($_SESSION['Edit'] == 'Yes' && $isProjectEditAllow=='Yes')
                                                            {
                                                            ?>	
                                                                <a class="btn btn-info btn-xs" href="State?urlstring=<?php echo EncryptURL('action=AddEdit&intMasterStateId='.$stateVal->MASTER_STATE_ID);?>" onclick="return confirm('Are you sure you want to Edit it?\n Click OK to Continue, Cancel to Stop')" title="Edit"><i class="fa fa-edit"></i></a>		
                                                            <?php
															}
                                                            if($_SESSION['Delete'] == 'Yes' && $isProjectEditAllow=='Yes')
                                                            {
															?>
                                                                <a class="btn btn-danger btn-xs"  href="State?urlstring=<?php echo EncryptURL('action=Delete&intMasterStateId='.$stateVal->MASTER_STATE_ID.'&strStateName='.$stateVal->STATE_NAME);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete"><i class="fa fa-trash"></i></a>
                                                            <?php
															}
															?>
															</td>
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
		}
		elseif($action=='AddEdit')
		{
		
			$intMasterStateId=$paramArray['intMasterStateId'];
			if($intMasterStateId!='' && $intMasterStateId!=NULL && $intMasterStateId>0)
			{
				$arrCountrySrch=array('intCountryId'=>$intCountryId,'intMasterStateId'=>$intMasterStateId,'strArrTypeFlag'=>'');
				$arrState=$objMasterManager->GetStateByCountryUniueqId($arrCountrySrch);
			}
			//echo '<pre>'; print_r($paramArray);
			?>
			<form action="State?urlstring=<?php echo EncryptURL("action=InsertUpdate&intProjectId=".$intProjectId) ?>" method="post" 
			enctype="multipart/form-data" id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" value="<?php echo $intMasterStateId ?>" name="intMasterStateId">
					<input type="hidden" value="<?php echo $intCountryId ?>" name="intCountryId">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit State</h4>
						<p style="border-top-style: solid;border-top-width: thin;"></p>
					</div>
					<!----------------------------State  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">State Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">State Name <span style="color:#FF0000">*</span></label>
													<input type="text" name="state_name" id="state_name" class="form-control" value="<?php echo $arrState[0]->STATE_NAME; ?>" required/>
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
</div> 
    
<?php
$pagetitle = $title." : State";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
