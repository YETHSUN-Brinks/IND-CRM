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

$arrSearch=array();
$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);

switch($action)
{

	case "Search":
	
		$intDeptId=(isset($_POST['intDeptId']))? $_POST['intDeptId'] : $paramArray['intDeptId'];
		$strDeptName=(isset($_POST['strDeptName']))? $_POST['strDeptName'] : $paramArray['strDeptName'];
		
		$arrSearch=array("intDeptId"=>$intDeptId,"strDeptName"=>$strDeptName);
		$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
		//echo '<pre>'; print_r($arrDeptData);die;
		
		$action='';
	break;
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		$intDeptId=$_POST['intDeptId'];
		$strDeptName=$_POST['strDeptName'];
		
		$arrInsertUpdate=array("intDeptId"=>$intDeptId,"strDeptName"=>$strDeptName);
		$intReturnId=$objMasterManager->InsertUpdateDepartment($arrInsertUpdate);
		//echo '<pre>'; print_r($intReturnId);die;
		if($intReturnId!='' && $intReturnId>0)
		{
			$msg='added';
			if($intDeptId>0)
			{
				$msg='updated';
			}
			header("location:Department.php?urlstring=".EncryptURL("action=Search&msg=Department has been ".$msg." successfully".'&intDeptId='.$paramArray['intDeptId']));
		}
		else
		{
			header("location:Department.php?urlstring=".EncryptURL("action=Search&msg=error".'&intDeptId='.$paramArray['intDeptId']));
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
		
		$intDeptId=$paramArray['intDeptId'];
		
		$arrDelete=array("intDeptId"=>$intDeptId);
		$intReturnId=$objMasterManager->DeleteDepartmentById($arrDelete);
		
		if($intReturnId=='Success')
		{
			$msg='deleted';
			header("location:Department.php?urlstring=".EncryptURL("action=Search&msg=Department has been ".$msg." successfully".'&intDeptId='.$paramArray['intDeptId']));
		}
		elseif($intReturnId=='Used')
		{
			$msg='deleted';
			header("location:Department.php?urlstring=".EncryptURL("action=Search&msg=Department cannot been ".$msg." because it is in use.".'&intDeptId='.$paramArray['intDeptId']));
		}
		else
		{
			header("location:Department.php?urlstring=".EncryptURL("action=Search&msg=error".'&intStateId='.$paramArray['intStateId']));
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
                                    <form action="Department.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                        <div class="row">
                                            <div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Department</label>
                                                    <input type="text" name="strDeptName" id="strDeptName" value="<?php echo $_POST['strDeptName']; ?>" class="form-control"> 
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
									<h4><font color="#2a2a2a" size="3">Department </font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="Department.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Department Name</th>
												<th width="10%" >Action</th>
										  </tr>
										  <?php
										  if(ApexCount($arrDeptData)>0)
										  {
											$i=1;
											foreach($arrDeptData as $dept)
											{
											?>
											<tr>
												<td width="5%"><?php echo $i++;?></td>
												<td><?php echo $dept->NAME;?></td>
												<td width="10%">
												<?php
												if($_SESSION['Edit'] == 'Yes')
												{
												?>	
													<a class="btn btn-info btn-xs" href="Department.php?urlstring=<?php echo EncryptURL('action=AddEdit&intDeptId='.$dept->DEPARTMENT_ID);?>" onclick="return confirm('Are you sure you want to Edit it?\n Click OK to Continue, Cancel to Stop')" title="Edit"><i class="fa fa-edit"></i></a>		
												<?php
												}
												if($_SESSION['Delete'] == 'Yes')
												{
												?>
													<a class="btn btn-danger btn-xs"  href="Department.php?urlstring=<?php echo EncryptURL('action=Delete&intDeptId='.$dept->DEPARTMENT_ID);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete"><i class="fa fa-trash"></i></a>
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
		
			$intDeptId=$paramArray['intDeptId'];
			
			if($intDeptId!='' && $intDeptId!=NULL && $intDeptId>0)
			{
				$arrSrch=array("intDeptId"=>$intDeptId,"strDeptName"=>$strDeptName);
				$arrDept=$objMasterManager->GetDepartmentDataBySearch($arrSrch);
			}
			//echo '<pre>'; print_r($arrDept);die;
			//echo '<pre>'; print_r($arrDistrict); die;
			?>
			<form action="Department.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intDeptId=".$paramArray['intDeptId'])?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" value="<?php echo $intDeptId ?>" name="intDeptId">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Department</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------Department  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Department Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Department Name<span style="color:#FF0000">*</span></label>
													<input type="text" name="strDeptName" id="strDeptName" value="<?php echo $arrDept[0]->NAME; ?>" class="form-control" required/>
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
