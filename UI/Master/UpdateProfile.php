<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
require_once ('../../BL/UserManager.php');
$objUserManager = new UserManager();
$paramArray = GetQueryStringParameters();
(isset($paramArray['action']))? $action=$paramArray['action'] : $action="";
isset($paramArray["msg"]) ? $msg=$paramArray["msg"] : $msg="";
include ('../Config/inc_path.php');
$user_id=0;
$USER_NAME=$_SESSION['USER_NAME'];
$USER_EMAIL_ID=$_SESSION['USER_EMAIL_ID'];
$USER_MOBILE_NO=$_SESSION['USER_MOBILE_NO'];
$USER_IMG=$_SESSION['USER_IMG'];

$imgPath='';

if($_SESSION['LOGIN_TYPE']=='MASTER')
{
	$user_id=$_SESSION['MASTER_USER_ID'];
	$imgPath=USER_MASTER_IMG.$user_id.'.'.$USER_IMG;
}
elseif($_SESSION['LOGIN_TYPE']=='PROJECT')
{
	$user_id=$_SESSION['PROJECT_USER_ID'];
	$imgPath=USER_PROJECT_IMG.$user_id.'.'.$USER_IMG;
}
elseif($_SESSION['LOGIN_TYPE']=='INSTITUTE')
{
	$user_id=$_SESSION['PROJECT_INSTITUTE_USER_ID'];
	$imgPath=INS_USER_IMG.$user_id.'.'.$USER_IMG;
}
elseif($_SESSION['LOGIN_TYPE']=='SERVICE_PROVIDER')
{
	$user_id=$_SESSION['SERVICE_VENDOR_ID'];
}

$userImg='../Document/default.jpg';
if(file_exists($imgPath) && $USER_IMG!='')
	$userImg=$imgPath;
	


///echo $userImg;
switch($action)
{
	case "InsertUpdate":
	
	
		
		$user_image_ext=pathinfo($_FILES['user_image']['name'],PATHINFO_EXTENSION);
		$user_image_ext_dir=$_FILES['user_image']['tmp_name'];
		
		if($user_image_ext=='')
		$user_image_ext=$_POST['user_image_old'];

		$user_name=$_POST['user_name'];
		$user_mobile=$_POST['user_mobile'];
		$company_name=$_POST['company_name'];
		$company_address=$_POST['company_address'];
		$pin_code=$_POST['pin_code'];
		

		
		$arrChangeProfile=array(
		'user_name'=>$user_name,
		'user_mobile'=>$user_mobile,
		'company_name'=>$company_name,
		'company_address'=>$company_address,
		'user_mobile'=>$user_mobile,
		'user_id'=>$user_id,
		'pin_code'=>$pin_code,
		'loginType'=>$_SESSION['LOGIN_TYPE'],
		'user_image_ext'=>$user_image_ext,
		'user_image_ext_dir'=>$user_image_ext_dir
		);
		
	
		$result= $objUserManager->changeProfile($arrChangeProfile);
		if($result!='')
		{
		   header("location:UpdateProfile.php?urlstring=".EncryptURL("msg=".$result));
		}
		else
		{
		   header("location:UpdateProfile.php?urlstring=".EncryptURL("msg=errorUpdate"));
		}   
		$action='';
	break;
		
}
?>
<div class="content-wrapper">
<!-- Content Header (Page header) -->

<section class="content">
<?php
if($msg!="")
{
	if($msg=='Success')
	{
	?>
			<div class="alert alert-success">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
			  <strong>Data updated successfully</strong>.
			</div>
	<?php
	}
	elseif($msg=='errorUpdate')
	{?>
			<div class="alert alert-danger ">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong>Failed to update </strong>.
		
			</div>
	<?php
	}
	else
	{?>
			<div class="alert alert-danger ">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
				<strong>Error Occured</strong>.
		
			</div>
	<?php
	}
}
?>
<br/>
<form action="UpdateProfile?urlstring=<?php echo EncryptURL("action=InsertUpdate&intUserId=".$intUserId) ?>" method="post" 
enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
	<div class="row">
		<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
			<aside class="db-info-block">
				<section class="db-info-title">
					<div style="min-height:150px;">
						<div class="db-box-title">						
							<h4><font color="#2a2a2a" size="3">Update Profile</font></h4>
						</div>
					
						<div class="box-body db-padding-5">
							<div class="row">
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback" >
										<label for="Objective">User Name <span style="color:#FF0000">*</span></label>
										<input type="text" name="user_name" id="user_name" class="form-control" required value="<?php echo $USER_NAME; ?>"/>
									</div>
								</div>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback" >
										<label for="Objective">Email ID <span style="color:#FF0000">*</span></label>
										<input type="text" name="user_email_id" id="user_email_id" class="form-control" required
										value="<?php echo $USER_EMAIL_ID; ?>"  readonly />
									</div>
								</div>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback" >
										<label for="Objective">Mobile #</label>
										<input type="text" name="user_mobile" id="user_mobile" class="form-control" 	value="<?php echo $USER_MOBILE_NO; ?>"/>
									</div>
								</div>
								
								<?php
								if($_SESSION['LOGIN_TYPE']=='SERVICE_PROVIDER')
								{
									?>
									<div class="colo-md-3 col-sm-3">
										<div class="form-group has-feedback" >
											<label for="Objective">Company Name <span style="color:#FF0000">*</span></label>
											<input type="text" name="company_name" id="company_name" class="form-control" required
											 value="<?php echo $_SESSION['COMPANY_NAME']; ?>"/>
										</div>
									</div>
									<div class="colo-md-3 col-sm-3">
										<div class="form-group has-feedback" >
											<label for="Objective">Company Address <span style="color:#FF0000">*</span></label>
											<input type="text" name="company_address" id="company_address" class="form-control" required
											 value="<?php echo $_SESSION['ADDRESS']; ?>"/>
										</div>
									</div>
									
									<div class="colo-md-3 col-sm-3">
										<div class="form-group has-feedback" >
											<label for="Objective">Company Address </label>
											<input type="text" name="pin_code" id="pin_code" class="form-control" 
											 value="<?php echo $_SESSION['PIN_CODE']; ?>"/>
										</div>
									</div>
									<?php
								}
								else
								{
								?>
								<div class="colo-md-3 col-sm-3">
									<div class="form-group has-feedback" >
										<label for="Objective">Image</label>
										<input type="file" name="user_image" id="user_image" class="form-control"/>
										<input type="hidden" name="user_image_old"  value="<?php echo $USER_IMG; ?>"/>
										<img src="<?php echo $userImg;?>" height="40">
									</div>
								</div>
								<?php
								}
								?>
							</div>		
						</div>
					</div>
				</section>
			</aside>
		</div>
		<div class="colo-md-12 col-sm-12">
			<p style="float:right">
				<button type="submit" class="btn btn-submit btn-xs" onClick="javascript:return confirm('Are you sure you want to submit It?\n Click OK to Continue, Cancel to Stop')" >Submit</button>
				<button type="reset" class="btn btn-reset btn-xs" onClick="javascript:return confirm('Are you sure you want to reset It?\n Click OK to Continue, Cancel to Stop')">Reset</button>
				<button type="button" class="btn btn-cancel btn-xs" onClick="javascript:return confirm('Are you sure you want to back It?\n Click OK to Continue, Cancel to Stop'),history.back(-1)" >Back</button>
			</p>	
		</div>
		
	</div>	
</form>
</section>
</div>
<?php
$pagetitle = $title." :Update Profile ";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>