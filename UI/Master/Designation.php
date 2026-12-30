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

$pageName="Designation";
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

$arrSearch=array();
$arrDesignationData=$objMasterManager->GetDesignationDataBySearch($arrSearch);

switch($action)
{

	case "Search":
	
		$intDesignationId=(isset($_POST['intDesignationId']))? $_POST['intDesignationId'] : $paramArray['intDesignationId'];
		$strDesignationName=(isset($_POST['strDesignationName']))? $_POST['strDesignationName'] : $paramArray['strDesignationName'];
		
		$arrSearch=array("intDesignationId"=>$intDesignationId,"strDesignationName"=>$strDesignationName);
		$arrDesignationData=$objMasterManager->GetDesignationDataBySearch($arrSearch);
		//echo '<pre>'; print_r($arrDeptData);die;
		
		$action='';
	break;
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		$intDesignationId=$_POST['intDesignationId'];
		$strDesignationName=$_POST['strDesignationName'];
		$strSalesApprove=$_POST['strSalesApprove'];
		
		
		
		$arrInsertUpdate=array("intDesignationId"=>$intDesignationId,"strDesignationName"=>$strDesignationName,'strSalesApprove'=>$strSalesApprove);
		$intReturnId=$objMasterManager->InsertUpdateDesignation($arrInsertUpdate);
		//echo '<pre>'; print_r($arrInsertUpdate);die;
		if($intReturnId!='' && $intReturnId>0)
		{
			$msg='added';
			if($intDesignationId>0)
			{
				$msg='updated';
			}
			header("location:Designation.php?urlstring=".EncryptURL("action=Search&msg=Designation has been ".$msg." successfully".'&intDesignationId='.$paramArray['intDesignationId']));
		}
		else
		{
			header("location:Designation.php?urlstring=".EncryptURL("action=Search&msg=error".'&intDesignationId='.$paramArray['intDesignationId']));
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
		
		$intDesignationId=$paramArray['intDesignationId'];
		
		$arrDelete=array("intDesignationId"=>$intDesignationId);
		$intReturnId=$objMasterManager->DeleteDesignationById($arrDelete);
		
		if($intReturnId=='Success')
		{
			$msg='deleted';
			header("location:Designation.php?urlstring=".EncryptURL("action=Search&msg=Designation has been ".$msg." successfully".'&intDesignationId='.$paramArray['intDesignationId']));
		}
		elseif($intReturnId=='Used')
		{
			$msg='deleted';
			header("location:Designation.php?urlstring=".EncryptURL("action=Search&msg=Designation cannot been ".$msg." because it is in use.".'&intDesignationId='.$paramArray['intDesignationId']));
		}
		else
		{
			header("location:Designation.php?urlstring=".EncryptURL("action=Search&msg=error".'&intStateId='.$paramArray['intStateId']));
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
                                    <form action="Designation.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                        <div class="row">
                                            <div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Designation</label>
                                                    <input type="text" name="strDesignationName" id="strDesignationName" value="<?php echo $strDesignationName; ?>" class="form-control"> 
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
									<h4><font color="#2a2a2a" size="3">Designation </font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="Designation.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Designation Name</th>
												<th>Is Mandate To Sales Approval</th>
												<th width="10%" >Action</th>
										  </tr>
										  <?php
										  if(ApexCount($arrDesignationData)>0)
										  {
											$i=1;
											foreach($arrDesignationData as $value)
											{
											?>
											<tr>
												<td width="5%"><?php echo $i++;?></td>
												<td><?php echo $value->NAME;?></td>
												<td><?php echo $value->IS_MANDATORY_SALES_APPROVE;?></td>
												<td width="10%">
												<?php
												if($_SESSION['Edit'] == 'Yes')
												{
												?>	
													<a class="btn btn-info btn-xs" href="Designation.php?urlstring=<?php echo EncryptURL('action=AddEdit&intDesignationId='.$value->DESIGNATION_ID);?>" onclick="return confirm('Are you sure you want to Edit it?\n Click OK to Continue, Cancel to Stop')" title="Edit"><i class="fa fa-edit"></i></a>		
												<?php
												}
												if($_SESSION['Delete'] == 'Yes')
												{
												?>
													<a class="btn btn-danger btn-xs"  href="Designation.php?urlstring=<?php echo EncryptURL('action=Delete&intDesignationId='.$value->DESIGNATION_ID);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete"><i class="fa fa-trash"></i></a>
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
		elseif($action=='AddEdit')
		{
		
			$intDesignationId=$paramArray['intDesignationId'];
			
			if($intDesignationId!='' && $intDesignationId!=NULL && $intDesignationId>0)
			{
				$arrSrch=array("intDesignationId"=>$intDesignationId,"strDesignationName"=>$strDesignationName);
				$arrDesignation=$objMasterManager->GetDesignationDataBySearch($arrSrch);
			}
			//echo '<pre>'; print_r($paramArray);die;
			//echo '<pre>'; print_r($arrDistrict); die;
			?>
			<form action="Designation.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intDesignationId=".$paramArray['intDesignationId'])?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" value="<?php echo $intDesignationId ?>" name="intDesignationId">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Designation</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------Designation  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Designation Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Designation Name<span style="color:#FF0000">*</span></label>
													<input type="text" name="strDesignationName" id="strDesignationName" value="<?php echo $arrDesignation[0]->NAME; ?>" class="form-control" required/>
												</div>
											</div>
											
											<div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Is Mandatory For Sales Approval</label>
													<select name="strSalesApprove" id="strSalesApprove" class="form-control">
														<option value="No" <?php if($arrDesignation[0]->IS_MANDATORY_SALES_APPROVE=='No'){ echo 'selected';} ?>>No</option>
														<option value="Yes" <?php if($arrDesignation[0]->IS_MANDATORY_SALES_APPROVE=='Yes'){ echo 'selected';} ?>>Yes</option>
													</select>
													
                                                    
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
$pagetitle = $title." : ".$pageName;
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
