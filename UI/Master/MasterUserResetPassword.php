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
require_once ('../../BL/ProjectManager.php');

$objUserManager = new UserManager();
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

$objMasterManager = new MasterManager();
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

//echo '<pre>'; print_r($arrProjectInfo);die;
$arrSerch=array('flag'=>'ResetPass');
$arrMasterData=	$objMasterManager->GetMasterUserDataBySearch($arrSerch);

//echo '<pre>'; print_r($arrMasterData);die;
switch($action)
{

	case "Search":

	$user_name=(isset($_POST['user_name']))? $_POST['user_name'] : $paramArray['user_name'];
	$email_id=(isset($_POST['email_id']))? $_POST['email_id'] : $paramArray['email_id'];
	$user_status=(isset($_POST['user_status']))? $_POST['user_status'] : $paramArray['user_status'];

	$arrSerch=array('user_name'=>$user_name,'email_id'=>$email_id,'user_status'=>$user_status,'flag'=>'ResetPass');
	$arrMasterData=	$objMasterManager->GetMasterUserDataBySearch($arrSerch);
	$action='';
	break;
	case "UpdatePassword":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		$checkUser=$_POST['checkUser'];
		$arrDataUpdate=array();
		if(ApexCount($checkUser)>0)
		{
			foreach($checkUser as $mUserId)
			{
				$arrDataUpdate[]=array('mUserId'=>$mUserId,'email_id'=>$_POST['email_id_'.$mUserId],'password'=>$_POST['password_'.$mUserId]);
			}
		}
		
		$intId=	$objMasterManager->ResetMasterUserPassword($arrDataUpdate);
		
		if($intId>0 || $intId==0)
		{
			header("location:MasterUserResetPassword?urlstring=".EncryptURL("action=Search&msg=Password Updated Successfully.".'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status']));
		}
		else
		{
			header("location:MasterUserResetPassword?urlstring=".EncryptURL("action=Search&msg=error".'&user_name='.$paramArray['user_name'].'&email_id='.$paramArray['email_id'].'&user_status='.$paramArray['user_status']));
		}
		$action='';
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
		       <i class="fa fa-info-circle"> </i><small>Manage master users reset password</small>
		  </h1>
		  <ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="../Dashboard/UserHome"><i class="fa fa-solid fa-house"></i> Home</a></li>
			<li class="breadcrumb-item"><a href="#"> Master</a></li>
			<li class="breadcrumb-item active">Master User Reset Password</li>
		  </ol>
	</section>
	<section class="content-header">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				?>
				<div class="alert alert-success">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong><?php echo $msg; ?></strong>.
				</div>
				<?php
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
									<form action="MasterUserResetPassword?urlstring=<?php echo EncryptURL("action=Search") ?>" method="post"  id="srch" name="srch">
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
													<input type="text" name="email_id" id="email_id" class="form-control"  value="<?php echo  $email_id; ?>"/>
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
									<h4><font color="#2a2a2a" size="3">Master User Reset Password</font></h4>
								</div>
								<div class="box-body db-padding-10 pull-right">
									
								</div>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<form action="MasterUserResetPassword?urlstring=<?php echo EncryptURL("action=UpdatePassword".'&status='.$val->USER_STATUS.'&user_name='.$user_name.'&email_id='.$email_id.'&user_status='.$user_status) ?>" method="post"  id="srch" name="srch" onsubmit="return checkAtleastOne();">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Image</th>
												<th>Name</th>
												<th>Type</th>
												<th>Mobile #</th>
												<th>Status</th>
												<th>Email</th>
												<th>Password</th>
										  </tr>
										  <?php
										
											if(ApexCount($arrMasterData)>0)
											{
												$i=1;
												foreach($arrMasterData as $val)
												{
													$path=USER_MASTER_IMG.$val->MASTER_USER_ID.'.'.$val->USER_IMG;
													
													$userImg=USER_MASTER_IMG.'default.jpg';
													if(file_exists($path) && $val->USER_IMG!='')
														$userImg=$path;
													?>
													<tr>
														<th>
															<input type="checkbox" name="checkUser[]" id="checkUser_<?php echo $val->MASTER_USER_ID;?>"
															 class="form-control" value="<?php echo $val->MASTER_USER_ID;?>" onclick="enableCheckbox(this,'<?php echo $val->MASTER_USER_ID;?>','<?php echo $val->USER_PASSWORD_ORIGINAL;?>')"/>
															 <label for="checkUser_<?php echo $val->MASTER_USER_ID;?>"><?php echo $i++;?></label>
														</th>
														<th><img src="<?php echo $userImg;?>" height="40"></th>
														<th><?php echo $val->USER_NAME; ?></th>
														<th><?php echo $val->USER_TYPE;?></th>
														<th><?php echo $val->USER_MOBILE_NO; ?></th>
														<th><?php echo $val->USER_STATUS; ?></th>
														<th><?php echo $val->USER_EMAIL_ID; ?></th>
														<th>
															<input type="text" name="password_<?php echo $val->MASTER_USER_ID;?>" 
															id="password_<?php echo $val->MASTER_USER_ID;?>" class="form-control"  value="<?php echo $val->USER_PASSWORD_ORIGINAL;?>" disabled="disabled"/>
														</th>
													</tr>	
												<?php
												
												}
											}
										  ?>
										  
										</table>
										
										<?php
										if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
										{
										?>	
										<div class="row">
											<div class="colo-md-12 col-sm-12">
												<p style="float:right">
													<button type="submit" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')" >Submit</button>
													<button type="reset" class="btn btn-reset btn-xs" onClick="javascript:return confirm('Are you sure you want to reset It?\n Click OK to Continue, Cancel to Stop')">Reset</button>
													<button type="button" class="btn btn-cancel btn-xs" onClick="javascript:return confirm('Are you sure you want to back It?\n Click OK to Continue, Cancel to Stop'),history.back(-1)" >Back</button>
												</p>	
											</div>
										</div>
										</form>	
										<?php
										}
										?>
										<script>
										
										function checkAtleastOne()
										{
											var arrData=document.getElementsByName('checkUser[]');
											var IsProjectCheckAtleastOne='No';
											for(var i=0; i<arrData.length; i++)
											{
												var id=arrData[i].value;
												
												if(document.getElementById('checkUser_'+id) && document.getElementById('checkUser_'+id).checked==true)
												{
													IsProjectCheckAtleastOne='Yes';
												}
											}
											
											if(IsProjectCheckAtleastOne=='No')
											{
												alert ('Select at least one checkbox');
												return false;
											}	
										}
																
										
										function enableCheckbox (val,id,OldPassword)
										{
											var password=generatePassword();
											
											if(val.checked)
											{
											
												document.getElementById('password_'+id).disabled=false;
												document.getElementById('password_'+id).value=password;
											}
											else
											{
												document.getElementById('password_'+id).value=OldPassword;
											
												document.getElementById('password_'+id).disabled=true;
											}
											
										}
										
										function generatePassword() {
											var length = 8,
												charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789",
												retVal = "";
											for (var i = 0, n = charset.length; i < length; ++i) {
												retVal += charset.charAt(Math.floor(Math.random() * n));
											}
											return retVal;
										}
										</script>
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
	
		?>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : Master User Reset Password";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
