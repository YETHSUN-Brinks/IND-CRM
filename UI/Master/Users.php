<?php
ob_start();
ini_set('display_errors',0);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');

$objUserManager = new UserManager();
$objMasterManager=new MasterManager();

$pageName="Users";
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

$arrSerch=array('flag'=>'ResetPass');
$arrMasterData=	$objMasterManager->GetUserDataBySearch($arrSerch);
//echo '<pre>'; print_r($arrMasterData);die;
switch($action)
{

	case "Search":

	$user_name=(isset($_POST['user_name']))? $_POST['user_name'] : $paramArray['user_name'];
	$email_id=(isset($_POST['email_id']))? $_POST['email_id'] : $paramArray['email_id'];
	$user_status=(isset($_POST['user_status']))? $_POST['user_status'] : $paramArray['user_status'];

	$arrSerch=array('user_name'=>$user_name,'email_id'=>$email_id,'user_status'=>$user_status,'flag'=>'ResetPass');
	$arrMasterData=	$objMasterManager->GetUserDataBySearch($arrSerch);
	$action='';
	break;
	
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		//echo '<pre>'; print_r($_POST);
		//echo '<pre>'; print_r($paramArray);
		//echo '<pre>'; print_r($_FILES);

		$intUserId=$paramArray['intUserId'];
		$is_verified=$_POST['is_verified'];
		$user_name=$_POST['user_name'];
		$ad_user_name=$_POST['ad_user_name'];
		$user_email_id=$_POST['user_email_id'];
		$user_mobile=$_POST['user_mobile'];
		$user_status=$_POST['user_status'];
		$strSalesApprove=$_POST['strSalesApprove'];
		$zone=$_POST['zone'];

		
		
		 
		$user_image_ext=pathinfo($_FILES['user_image']['name'],PATHINFO_EXTENSION);
		$user_image_ext_dir=$_FILES['user_image']['tmp_name'];
		

		if($user_image_ext=='')
			$user_image_ext=$_POST['user_image_old'];
			
		$moduleIds=$_POST['moduleIds'];
		//echo '<pre>moduleIds'; print_r($moduleIds);
		
		$arrModuleIds=explode("-",$moduleIds);
		$arrModuleMenu=array();

		$userType='Master';
		$oldEmailId=$_POST['oldEmailId'];
		
		$arrData=array("emailId"=>$user_email_id,"userType"=>$userType,"userId"=>$intUserId,"oldEmailId"=>$oldEmailId);
		$strReturnMsg = $objUserManager->GetCheckUserEmail($arrData);
		//echo '<pre>'; print_r($strReturnMsg);die;
		$strReturnMsg='NoEmail';
		if($strReturnMsg=='NoEmail')
		{
			if(ApexCount($arrModuleIds)>0)
			{
				foreach($arrModuleIds as $value)
				{	
					if($_POST["moduleId-".$value]!="")
					{
						$menuCheckBoxIds=$_POST["menuCheckBoxIds-".$value];
						$menuCheckBoxIds=explode("-",$menuCheckBoxIds);
						if(ApexCount($menuCheckBoxIds)>0)
						{
							foreach($menuCheckBoxIds as $val)
							{
								if($_POST["menuId-".$value."-".$val]!="")
								{
									$buttonCheckBoxIds=$_POST["buttonCheckBoxIds-".$value."-".$val];
									$buttonCheckBoxIds=explode("-",$buttonCheckBoxIds);
									foreach($buttonCheckBoxIds as $buttonId)
									{	
										if($_POST["buttonId-".$buttonId."-".$val]!="")
										{
											$arrModuleMenu[]=array("intModuleId"=>$value,"intMenuId"=>$val,"intButtonId"=>$_POST["buttonId-".$buttonId."-".$val]);
										}  	
									}
								}
							}
						}
					}
				}
			}	
			
			
			$arrMasterUserData=array('intUserId'=>$intUserId,'intDepartmentId'=>$_POST['intDepartmentId'],'intDesignationId'=>$_POST['intDesignationId'],
			'is_verified'=>$is_verified,'user_name'=>$user_name,'ad_user_name'=>$ad_user_name,'user_email_id'=>$user_email_id,
			'user_mobile'=>$user_mobile,'user_status'=>$user_status,'user_image_ext'=>$user_image_ext,'user_image_ext_dir'=>$user_image_ext_dir,'strSalesApprove'=>$strSalesApprove,'zone'=>$zone);
			
			//echo '<pre>'; print_r($_POST);
			//echo '<pre>'; print_r($arrMasterUserData);
			//echo '<pre>'; print_r($arrModuleMenu); die;
			$msg=$objMasterManager->InsertUpdateUserDetails($arrMasterUserData,$arrModuleMenu);
			//echo '<pre>'; print_r($arrMasterUserData);
			//echo '<pre>'; print_r($arrModuleMenu);die;
				
			if($msg!='error')
			{
				header("location:Users.php?urlstring=".EncryptURL("action=Search&msg=".$msg.'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status']));
			}
			else
			{
				header("location:Users.php?urlstring=".EncryptURL("action=Search&msg=error".'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status']));
			}
		}
		else
		{
			$msgType='Updated';
			if($intUserId=='')
				$msgType='Added';
				
			header("location:Users.php?urlstring=".EncryptURL("action=Search&msg=errorEmailId".$msgType.'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status']));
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
		
		//echo '<pre>'; print_r($paramArray);die;

		$intUserId=$paramArray['intUserId'];
		$user_name=$paramArray['user_name'];
		$email_id=$paramArray['email_id'];
		$user_status=$paramArray['user_status'];
	
		$arrDelData=array('intUserId'=>$intUserId);
		$delId=$objMasterManager->DeleteUser($arrDelData);
		//echo '<pre>'; print_r($arrMasterUserData);
		//echo '<pre>'; print_r($arrModuleMenu);die;
			
		if($delId>0)
		{
			header("location:Users.php?urlstring=".EncryptURL("action=Search&msg= User deleted successfully.".'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status));
		}
		else
		{
			header("location:Users.php?urlstring=".EncryptURL("action=Search&msg=error".'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status));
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
	<section class="content-header">
		  <h1>  
		       <i class="fa fa-info-circle"> </i><small>Manage users</small>
		  </h1>
		  <ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="../Dashboard/UserHome"><i class="fa fa-solid fa-house"></i> Home</a></li>
			<li class="breadcrumb-item"><a href="#"> Master</a></li>
			<li class="breadcrumb-item active">Add/Edit User</li>
		  </ol>
	</section>
	<section class="content-header">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				if($msg=='errorEmailIdAdded')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured: User not added as selected Email-Id already exists.</strong>
				</div>	
				<?php
				}
				elseif($msg=='errorEmailIdUpdated')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occured: User not updated as selected Email-Id already exists.</strong>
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
							<div style="min-height:60px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Search</font></h4>
								</div>
								<div class="box-body db-padding-5">
									<form action="Users.php?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post"  id="srch" name="srch">
										<div class="row">
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">User Name </label>
													<input type="text" name="user_name" id="user_name" class="form-control" value="<?php echo  $user_name; ?>"/>
												</div>
											</div>
											
												
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Email Id</label>
													<input type="email" name="email_id" id="email_id" class="form-control"  value="<?php echo  $email_id; ?>"/>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Status<span style="color:#FF0000">*</span></label>
													 <select name="user_status" id="user_status" class="form-control">
                                                    	<option value="Active" <?php if($user_status=='Active'){echo 'selected';} ?>>Active</option>
                                                    	<option value="In-Active" <?php if($user_status=='In-Active'){echo 'selected';} ?>>In-Active</option>
                                                    </select>
												</div>
											</div>
											
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" style="padding-top:25px;"  >
													<label for="Objective">&nbsp;</label>
													<button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
													</select>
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
									<h4><font color="#2a2a2a" size="3">User Details</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="Users.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>" title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Image</th>
												<th>Name</th>
												<th>Department</th>
												<th>Designation</th>
												<th>AD User Name</th>
												<th>Email</th>
												<th>Mobile #</th>
												<th>Zone</th>
												<th>Mandate Sales Aprroval</th>
												<th>Status</th>
												<th width="10%">Action</th>
										  </tr>
										  <?php
										    
										    $arrMasterUserData= $arrMasterData['arrMasterUserData'];
											//echo "<pre>";print_r($arrMasterUserData); die;
											$i=1;
											if(ApexCount($arrMasterUserData)>0)
											{
												foreach($arrMasterUserData as $val)
												{
													$path=USER_MASTER_IMG.$val->MASTER_USER_ID.'.'.$val->USER_IMG;
													
													$userImg=USER_MASTER_IMG.'default.jpg';
													if(file_exists($path) && $val->USER_IMG!='')
														$userImg=$path;
													?>
													<tr>
														<th><?php echo $i++;?></th>
														<th><img src="<?php echo $userImg;?>" height="40"></th>
														<th><?php echo $val->USER_NAME; ?></th>
														<th><?php echo $val->DEPARTMENT;?></th>
														<th><?php echo $val->DESIGNATION;?></th>
														<th><?php echo $val->AD_USER_NAME;?></th>
														<th><?php echo $val->EMAIL;?></th>
														<th><?php echo $val->MOBILE; ?></th>
														
														<th><?php echo $val->ZONE; ?></th>
														<th><?php echo $val->IS_MANDATE_APPROVE_SALES; ?></th>
														<th><?php echo $val->USER_STATUS; ?></th>
														<th>
															<a class="btn btn-info btn-xs" href="Users.php?urlstring=<?php echo EncryptURL('action=AddEdit&intUserId='.$val->USER_ID.'&status='.$val->USER_STATUS.'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status);?>" title="Edit"><i class="fa fa-edit"></i></a>
															<a class="btn btn-danger btn-xs"  href="Users.php?urlstring=<?php echo EncryptURL('action=Delete&intUserId='.$val->USER_ID.'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>
														</th>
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
		// echo '<pre>'; print_r($arrMasterData);
		}
		elseif($action=='AddEdit')
		{
			$arrMasterMaduleMenuBtn=$objMasterManager->GetMasterMenuModuleBtn($arrSwHwTrackSrch);
			$arrAllMenu=$arrMasterMaduleMenuBtn['arrModuleMenuData'];
			$arrAllMenuButton=$arrMasterMaduleMenuBtn['arrBtnData'];
			$intUserId=$paramArray['intUserId'];
			$status=$paramArray['status'];
			$arrMasterEditData=array();
			if($intUserId>0)
			{
				$arrSerch=array('master_user_id'=>$intUserId,'flag'=>'Edit');
				$arrMasterEditData=	$objMasterManager->GetUserDataBySearch($arrSerch);
			}
		
			$USER_NAME=$arrMasterEditData['arrMasterUserData'][0]->USER_NAME;
			$USER_EMAIL_ID=$arrMasterEditData['arrMasterUserData'][0]->EMAIL;
			$USER_MOBILE_NO=$arrMasterEditData['arrMasterUserData'][0]->MOBILE;
			$USER_IMG=$arrMasterEditData['arrMasterUserData'][0]->USER_IMG;
			$IS_EMAIL_VERIFIED=$arrMasterEditData['arrMasterUserData'][0]->IS_EMAIL_VERIFIED;
			$DEPARTMENT_ID=$arrMasterEditData['arrMasterUserData'][0]->DEPARTMENT_ID;
			$DESIGNATION_ID=$arrMasterEditData['arrMasterUserData'][0]->DESIGNATION_ID;
			$AD_USER_NAME=$arrMasterEditData['arrMasterUserData'][0]->AD_USER_NAME;
			
			$strSalesApprove=$arrMasterEditData['arrMasterUserData'][0]->IS_MANDATE_APPROVE_SALES;
			$zone=$arrMasterEditData['arrMasterUserData'][0]->ZONE;

			
 
			
						
			$path=USER_MASTER_IMG.$arrMasterEditData['arrMasterUserData'][0]->USER_ID.'.'.$USER_IMG;
														
			$userImg=USER_MASTER_IMG.'default.jpg';
			if(file_exists($path) && $USER_IMG!='')
				$userImg=$path;
				
				
			$arrProjectAddedData=$arrMasterEditData['arrProjectData'][$intUserId];
			
			$arrProjectIdsAdded=array();
			
			if(ApexCount($arrProjectAddedData)>0)
			{
				foreach($arrProjectAddedData as $val)
				{
					$arrProjectIdsAdded[]=$val->MASTER_PROJECT_ID;
				}
			}
			
			//echo '<pre>'; print_r($arrMasterEditData); die;
				
			$arrAddedModule=$arrMasterEditData['arrAddedModule'];
			$arrAddedMenu=$arrMasterEditData['arrAddedMenu'];
			$arrAddedbtn=$arrMasterEditData['arrAddedbtn'];
			$userType = 'Master';
			//echo '<pre>'; print_r($arrAddedbtn);
			?>
			
			<form action="Users.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intUserId=".$intUserId.'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status']) ?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate" onsubmit="return CheckMenuProject();">
			
				<div class="row">
					
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit User</h4>
						<div class="heading-line"></div>
					</div>
					
					<!----------------------------Master  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">User Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Department</label>
                                                    <select name="intDepartmentId" id="intDepartmentId" class="form-control" required>
                                                    	<option value="">Select</option>
                                                        <?php 
														$arrSearch=array();
														$arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
														
														if(ApexCount($arrDeptData)>0)
														{
															foreach($arrDeptData as $dept)
															{
																?>
                                                                <option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
                                                                <?php
															}
														}
														?>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Designation</label>
                                                    <select name="intDesignationId" id="intDesignationId" class="form-control" required>
                                                    	<option value="">Select</option>
                                                        <?php 
														$arrSearch=array();
														$arrDesignationData=$objMasterManager->GetDesignationDataBySearch($arrSearch);
														
														if(ApexCount($arrDesignationData)>0)
														{
															foreach($arrDesignationData as $desg)
															{
																?>
                                                                <option value="<?php echo $desg->DESIGNATION_ID; ?>" <?php if($desg->DESIGNATION_ID==$DESIGNATION_ID) echo 'selected'; ?>><?php echo $desg->NAME; ?></option>
                                                                <?php
															}
														}
														?>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Name<span style="color:#FF0000">*</span></label>
													<input type="text" name="user_name" id="user_name" class="form-control" required value="<?php echo $USER_NAME; ?>"/>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">AD User Name<span style="color:#FF0000">*</span></label>
													<input type="text" name="ad_user_name" id="ad_user_name" class="form-control" required value="<?php echo $AD_USER_NAME; ?>"/>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<div id="emailDiv"></div>
													<label for="Objective">Email ID <span style="color:#FF0000">*</span></label>
													<input type="email" name="user_email_id" id="user_email_id" class="form-control"  
													value="<?php echo $USER_EMAIL_ID; ?>" required />
													<input type="hidden" name="oldEmailId" id="oldEmailId"  value="<?php echo $USER_EMAIL_ID; ?>"/>
												</div>
												
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Mobile #</label>
													<input type="number" maxlength="10" name="user_mobile" id="user_mobile" class="form-control" value="<?php echo $USER_MOBILE_NO; ?>"/>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Image</label>
													<input type="file" name="user_image" id="user_image" accept="image/*" class="form-control"/>
													
													<input type="hidden" name="user_image_old"  value="<?php echo $USER_IMG; ?>"/>
													<img src="<?php echo $userImg;?>" height="40">
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Status</label>
                                                    <select name="user_status" id="user_status" class="form-control">
                                                    	<option value="Active" <?php if($status=='Active') { echo 'selected';} ?>>Active</option>
                                                    	<option value="In-Active" <?php if($status=='In-Active') { echo 'selected';} ?>>In-Active</option>
                                                    </select>
												</div>
											</div>
											
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Zone<span style="color:#FF0000">*</span></label> 
                                                    <select name="zone" id="zone" class="form-control" required>
                                                    	<option value="East" <?php if($zone=='East') { echo 'selected';} ?>>East</option>
                                                    	<option value="West" <?php if($zone=='West') { echo 'selected';} ?>>West</option>
														<option value="North" <?php if($zone=='North') { echo 'selected';} ?>>North</option>
														<option value="South" <?php if($zone=='South') { echo 'selected';} ?>>South</option>
														<option value="HO" <?php if($zone=='HO') { echo 'selected';} ?>>HO</option>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Is Mandatory For Sales Approval</label> 
													<select name="strSalesApprove" id="strSalesApprove" class="form-control">
														<option value="No" <?php if($strSalesApprove=='No'){ echo 'selected';} ?>>No</option>
														<option value="Yes" <?php if($strSalesApprove=='Yes'){ echo 'selected';} ?>>Yes</option>
													</select>
												</div>
											</div>											
											
											
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback" >
													<label for="Objective">Email Verified</label>
                                                    <select name="is_verified" id="is_verified" class="form-control" >
														<option value="Verified" <?php if($IS_EMAIL_VERIFIED=='Verified') { echo 'selected';} ?>>Verified</option>
                                                    	<option value="Not-Verified" <?php if($IS_EMAIL_VERIFIED=='Not-Verified') { echo 'selected';} ?>>Not-Verified</option>
                                                    	<option value="Not-Required" <?php if($IS_EMAIL_VERIFIED=='Not-Required') { echo 'selected';} ?>>Not-Required</option>
                                                        
                                                    </select>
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
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">User Menu Access Permission</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="col-md-12 col-sm-12">
											<div class="form-group has-feedback" >
												<div>
													<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
														<?php
														$bgColourArray = array();
														$bgColourArray['Add'] = '#00CC33';
														$bgColourArray['Edit'] = '#FF6633';
														$bgColourArray['Delete'] = '#FF0000';
														$bgColourArray['View'] = '#00CCCC';
														
														if(ApexCount($arrAllMenu)>0)
														{
															foreach($arrAllMenu as $key=>$val)
															{	
																list($moduleId,$moduleName)=explode('@_@',$key);
																?>
																<tr style="background-color:<?php echo $headingColour;?>;color:#000000">
																	<td style="font-weight:bold; width:20px;" >
																	<span>
																	<input type="checkbox" name="moduleId-<?php echo $moduleId;?>" id="moduleId-<?php echo $moduleId;?>" style="width:10px" onclick="return enableCheckBox('<?php echo $moduleId; ?>');" value="<?php echo $moduleId;?>"  
																	<?php 
																	if(ApexCount($arrAddedModule)>0)
																	{
																		if (in_array($moduleId, $arrAddedModule)) {echo 'checked';}
																	}
																	?>
																	
																	>
																	<label for="moduleId-<?php echo $moduleId;?>"></label>
																	</span>
																	</td>
																	<td style="font-weight:bold; width:250px;" ><?php echo $moduleName;?></td>
																	
																	<td style="font-weight:bold; width:20px;" >
																	<input type="checkbox" name="moduleAddId-<?php echo $moduleId;?>" id="moduleAddId-<?php echo $moduleId;?>" style="width:10px" onclick="return enableAddCheckBox('<?php echo $moduleId; ?>','1');"><label for="moduleAddId-<?php echo $moduleId;?>">&nbsp; Add</label></span>
																	</td>
																	<td style="font-weight:bold; width:20px;" ><input type="checkbox" name="moduleEditId-<?php echo $moduleId;?>" id="moduleEditId-<?php echo $moduleId;?>" style="width:10px" onclick="return enableAddCheckBox('<?php echo $moduleId; ?>','2');" ><label for="moduleEditId-<?php echo $moduleId;?>">&nbsp; Edit</label></span></td>
								
																	<td style="font-weight:bold; width:20px;" ><input type="checkbox" name="moduleDeleteId-<?php echo $moduleId;?>" id="moduleDeleteId-<?php echo $moduleId;?>" style="width:10px" onclick="return enableAddCheckBox('<?php echo $moduleId; ?>','3');"><label for="moduleDeleteId-<?php echo $moduleId;?>">&nbsp; Delete</label></span></td>
								
																	<td style="font-weight:bold; width:20px;" ><input type="checkbox" name="moduleViewId-<?php echo $moduleId;?>" id="moduleViewId-<?php echo $moduleId;?>" style="width:10px" onclick="return enableAddCheckBox('<?php echo $moduleId; ?>','4');" ><label for="moduleViewId-<?php echo $moduleId;?>">&nbsp; View</label></span></td>
																</tr>
																<?php 
																$i=1;
																$menuIds='';
																foreach($val as $menukey=>$value)
																{
																	$moduleMenuId='';
																	$id=$moduleId."-".$value->MENU_ID;
																	$moduleMenuName=$value->MENU_NAME;
																	$moduleMenuId=$value->MENU_ID;
																?>
																<tr>
																	<td style="width:20px;" >
																		<input type="checkbox"  name="menuId-<?php echo $id; ?>" id="menuId-<?php echo $id; ?>" 
																		value="<?php echo $moduleMenuId; ?>"  style="width:20px ;background-color:#f2f2f2" 
																		onclick="return enableButton('<?php echo $moduleId; ?>','<?php echo $moduleMenuId; ?>');" 
																		<?php
																		if(ApexCount($arrAddedMenu[$moduleId])>0)
																		{
																			if (in_array($moduleMenuId, $arrAddedMenu[$moduleId])) {echo 'checked';} 
																		}
																		?> 
																		/>
																		<label for="menuId-<?php echo $id; ?>" > </label>
																	</td>
																	<td style="width:250px;"><?php echo $moduleMenuName;?></td>
																<?php 
																$buttonIds = "";
																if(!empty($arrAllMenuButton))
																{
																	foreach($arrAllMenuButton as $buttonVal)
																	{
																		
																		$buttonMenuId=$buttonVal->BUTTON_ID.'-'.$moduleMenuId;
																		?>
																		<td style="font-weight:bold; width:20px;" bgcolor="<?php echo $bgColourArray[$buttonVal->BUTTON_NAME];?>">
																			<span>
																			<input type="checkbox"  name="buttonId-<?php echo $buttonMenuId; ?>" id="buttonId-<?php echo $buttonMenuId; ?>"  value="<?php echo $buttonVal->BUTTON_ID;?>" onclick="CheckModuleMenuByButton(this,'<?php echo $moduleId;?>','<?php echo $moduleMenuId;?>');"
																			<?php
																			if(ApexCount($arrAddedbtn[$value->MENU_ID])>0)
																			{
																				if (in_array($buttonVal->BUTTON_ID, $arrAddedbtn[$value->MENU_ID])) {echo 'checked';} 
																			}
																			?> 
																			/>
																			
																			<label for="buttonId-<?php echo $buttonMenuId; ?>" ><font color="#FFFFFF">&nbsp; <?php echo $buttonVal->BUTTON_NAME;?></font></label>
																			</span>
																		</td>
																		<?php   
																			$buttonIds = $buttonIds."-".$buttonVal->BUTTON_ID;
																		
																	}
																}
																$buttonIds = ltrim($buttonIds,'-');
																?>
																<input type="hidden" name="buttonCheckBoxIds-<?php echo $moduleId."-".$moduleMenuId; ?>" 
																id="buttonCheckBoxIds-<?php echo $moduleId."-".$moduleMenuId; ?>" 
																value="<?php echo $buttonIds; ?>" /> 
																</tr>	
																<?php
																$menuIds = $menuIds."-".$moduleMenuId;
																}
																$menuIds = ltrim($menuIds,'-');
																?>
																<input type="hidden" name="menuCheckBoxIds-<?php echo $moduleId; ?>" id="menuCheckBoxIds-<?php echo $moduleId; ?>" value="<?php echo $menuIds; ?>" /> 
																<?php
																$moduleIds = $moduleIds.'-'.$moduleId;
															}
															$moduleIds = ltrim($moduleIds,'-');	
														}
														?>
														<input type="hidden" name="moduleIds" id="moduleIds" value="<?php echo $moduleIds; ?>" /> 
														</table>
													</div>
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
			<script src="../../js/func_ajax.js"></script>
			<script>
				
				
				function CheckMenuProject()
				{
					
					var isMenuSelected='No';
					var modulesId=document.getElementById('moduleIds').value;
					var arrModuleIds=modulesId.split('-');
					if(arrModuleIds.length>0)
					{
						for (let moduleID of arrModuleIds) 
						{
							var MenuIds=document.getElementById('menuCheckBoxIds-'+moduleID).value;
							var arrMenuId=MenuIds.split('-');
							
							if(arrMenuId.length>0)
							{
								for (let menuId of arrMenuId) 
								{
									
									var buttonids=document.getElementById('buttonCheckBoxIds-'+moduleID+'-'+menuId).value;
									var arrButtonids=buttonids.split('-');
									
									if(arrButtonids.length>0)
									{
										for (let butId of arrButtonids) 
										{
											
											if(document.getElementById('buttonId-'+butId+'-'+menuId) && document.getElementById('buttonId-'+butId+'-'+menuId).checked==true)
											{
												
												isMenuSelected='Yes';
											}
											
											
										}
									}
								}
								
							}	
	
						}
					
					}
					
					
					if(isMenuSelected=='No')
					{
						alert ('Select at least one menu');
						return false;
					}	
					
				}
				
				function getEmailIdAlreadyExits(emailId, userType, userId, oldEmailId)
				{
					callAjax("emailDiv","../Ajax/getEmailIdAlreadyExitsUser.php",{
					params:"emailId="+emailId+'&userType='+userType+'&userId='+userId+'&oldEmailId='+oldEmailId,
					meth:"get",
					async:true,
					startfunc:"s_function('emailDiv')",
					endfunc:"e_function('emailDiv'),checkExistsEmail()",
					errorfunc:"ajaxerror()" }
					);
				}
				function checkExistsEmail()
				{
					if(document.getElementById('alreadyEmail') && document.getElementById('alreadyEmail').value=='Yes')
					{
						document.getElementById('user_email_id').value='';
					}
				}
				function CheckModuleMenuByButton(val,moduleId,menuId)
				{
					if(val.checked==true)
					{
						document.getElementById("moduleId-"+moduleId).checked=val.checked;
						document.getElementById("menuId-"+moduleId+'-'+menuId).checked=val.checked;
					
					}	
				
				}
				function EnableOT(val)
				{
					if(val=="Yes")
					{
						document.getElementById("strMinOTTiming").disabled=false;
						document.getElementById("strMaxOTTiming").disabled=false;
					}	
					else
					{
						document.getElementById("strMinOTTiming").disabled=true;
						document.getElementById("strMaxOTTiming").disabled=true;
					}
				
				}
				
				function enableAddCheckBox(menuid,buttonId)
				{
					console.log(menuid);
					console.log(buttonId);
					 if(buttonId=='1')
					 {
						 if(document.getElementById("moduleAddId-"+menuid).checked==true)
						 {
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
							console.log(xy);
								for(i=0;i<=xy.length;i++)
								{  
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
										  //alert(document.getElementById("buttonId-"+menuid+"-"+xy[i]+"-"+buttonId).checked);    
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=true;
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=false;
									}
										
								}
						 }	
						 else
						 {
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
							
								console.log(xy);
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=false;
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=true;
										
									}
								}
						 }	
					 }
				 
					 if(buttonId=='2')
					 {
						 if(document.getElementById("moduleEditId-"+menuid).checked==true)
						 {
						  //alert(menuid);
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
										  //alert(document.getElementById("buttonId-"+menuid+"-"+xy[i]+"-"+buttonId).checked);    
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=true;
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=false;
									}
									
								}
						 }	
						 else
						 {
						   //alert(buttonId);
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
										  //alert(document.getElementById("buttonId-"+menuid+"-"+xy[i]+"-"+buttonId).checked);    
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=false;
										document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=true;
									}
								}
						 }	
					 }
					 
					 if(buttonId=='3')
					 {
						 if(document.getElementById("moduleDeleteId-"+menuid).checked==true)
						 {
						 // alert(menuid);
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
								document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=true;
								document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=false;
								   }
								}
						 }	
						 else
						 {
						   //alert(buttonId);
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
									document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=false;
									document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=true;
									 }
								}
						 }	
					 }
					 
					 if(buttonId=='4')
					 {
						 if(document.getElementById("moduleViewId-"+menuid).checked==true)
						 {
						 // alert(menuid);
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
								document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=true;
								document.getElementById("buttonId-"+buttonId+"-"+xy[i]).disabled=false;
				
									 }
								}
						 }	
						 else
						 {
						   //alert(buttonId);
							var xy=document.getElementById("menuCheckBoxIds-"+menuid).value.split('-');
								for(i=0;i<=xy.length;i++)
								{
									if(document.getElementById("buttonId-"+buttonId+"-"+xy[i])) 
									{
									document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=false;
									document.getElementById("buttonId-"+buttonId+"-"+xy[i]).checked=true;
									}
								}
						 }	
					 }
				 
				}	
				function enableCheckBox(modulId)
				{
					var status = false;
					var disabled = true;
					if(document.getElementById('moduleId-'+modulId).checked == true)
					{
						
						status = true;
						disabled = false;
					}
					
					var menuCheckBoxIds=document.getElementById("menuCheckBoxIds-"+modulId).value;
					
					var menuIds=menuCheckBoxIds.split("-");
					console.log(menuIds);
					for(var i=0;i< menuIds.length;i++)
					{
						var buttonCheckBoxIds=document.getElementById("buttonCheckBoxIds-"+modulId+"-"+menuIds[i]).value;
						//console.log(document.getElementById("buttonCheckBoxIds-"+modulId+"-"+menuIds[i]));
						//console.log(buttonCheckBoxIds);
						var buttonIds=buttonCheckBoxIds.split("-");
						
						document.getElementById("menuId-"+modulId+"-"+menuIds[i]).disabled=disabled;
						document.getElementById("menuId-"+modulId+"-"+menuIds[i]).checked=status;
						for(var j=0;j< buttonIds.length;j++)
						{
						
							document.getElementById("buttonId-"+buttonIds[j]+"-"+menuIds[i]).disabled=disabled;
							document.getElementById("buttonId-"+buttonIds[j]+"-"+menuIds[i]).checked=status;
						}
						
					}
				}
				
				function enableButton(modulId,menuId)
				{
					var status = false;
					var disabled = true;
					if(document.getElementById('menuId-'+modulId+'-'+menuId).checked == true)
					{
						status = true;
						disabled = false;
					}
					
					var buttonCheckBoxIds=document.getElementById("buttonCheckBoxIds-"+modulId+"-"+menuId).value;
					var buttonIds=buttonCheckBoxIds.split("-");
					
					document.getElementById("menuId-"+modulId+"-"+menuId).checked=status;
					for(var j=0;j< buttonIds.length;j++)
					{
						document.getElementById("buttonId-"+buttonIds[j]+"-"+menuId).disabled=disabled;
						document.getElementById("buttonId-"+buttonIds[j]+"-"+menuId).checked=status;
					}
				}
				</script>
			<?php
		}
		?>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : Master User";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
