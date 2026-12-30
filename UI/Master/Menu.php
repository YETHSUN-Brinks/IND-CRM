<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/ProjectManager.php');

$objProjectManager=new ProjectManager();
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
	$currentPagePerm = CheckPermission();
}

$isProjectEditAllow='No';  // it is setting of permission of edit
$isReadOnly='disabled';
if($strUserType=='SuperAdmin' || $strUserType=='User')
{
	$isProjectEditAllow='Yes';
	$isReadOnly='';
}

//echo '<pre>'; print_r($arrProjectInfo);die;
switch($action)
{

	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		//echo '<pre>'; print_r($_POST); die;
		
		$intMasterMenuId=$_POST['intMasterMenuId'];
		$master_modules_id=$_POST['master_modules_id'];
		$menu_name=$_POST['menu_name'];
		$menu_link_url=$_POST['menu_link_url'];
		$priority=$_POST['priority'];
		$menu_kind=$_POST['menu_kind'];
		$in_app='No';
		
		$arrInsertUpdate=array("intMasterMenuId"=>$intMasterMenuId,"master_modules_id"=>$master_modules_id,"menu_name"=>$menu_name,
		"menu_link_url"=>$menu_link_url,"priority"=>$priority,"menu_kind"=>$menu_kind,"in_app"=>$in_app);
		
		$intReturnId=$objMasterManager->InsertUpdateMasterMenu($arrInsertUpdate);
		
		if($intReturnId>0 || $intReturnId==0)
		{
			$msg='added';
			if($intMasterMenuId>0)
			{
				$msg='updated';
			}
			header("location:Menu?urlstring=".EncryptURL("action=&msg=Menu has been ".$msg." successfully"));
		}
		else
		{
			header("location:Menu?urlstring=".EncryptURL("msg=error"));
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
		
		$intMasterMenuId=$paramArray['intMasterMenuId'];
		$strMasterMenuName=$paramArray['strMasterMenuName'];
		
		$arrDelete=array("intMasterMenuId"=>$intMasterMenuId,"strMasterMenuName"=>$strMasterMenuName);
		$intReturnId=$objMasterManager->DeleteMasterMenu($arrDelete);
		
		if($intReturnId>0 || $intReturnId==0)
		{
			$msg='deleted';
			header("location:Menu?urlstring=".EncryptURL("action=&msg=Menu has been ".$msg." successfully"));
		}
		else
		{
			header("location:Menu?urlstring=".EncryptURL("msg=error"));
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
			$arrSrch=array("strArrTypeFlag"=>"ModuleWise");
			$arrMenus=$objMasterManager->GetMasterMenusBySearch($arrSrch);
			//echo '<pre>'; print_r($arrMenus); die;
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">Master Menu Details</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes' && $isProjectEditAllow=='Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="Menu?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Menu</th>
												<th>Type</th>
												<th>Display Sequence</th>
												<th>Path</th>
												<th width="10%">Action</th>
										  </tr>
										  <?php
										  if(ApexCount($arrMenus)>0)
										  {
											$i=1;
											foreach($arrMenus as $strModuleIdName=>$arrMenuData)
											{
												list($intModuleId,$strModuleName)=explode("@_@",$strModuleIdName);
												?>
                                                <tr class="table-subHeading">
                                                    <th colspan="7" width="5%"><?php echo $strModuleName; ?></th>
                                                </tr>
                                                <?php
												foreach($arrMenuData as $menu)
												{
												?>
													<tr>
														<td><?php echo $i++;?></th>
														<td><?php echo $menu->MENU_NAME;?></td>
														<td><?php echo $menu->MENU_KIND; ?></td>
														<td><?php echo $menu->PRIORITY; ?></td>
														<td><?php echo $menu->MENU_LINK_URL; ?></td>
														<?php
														/*
														<td><?php echo $menu->IN_APP; ?></td>
														*/
														?>
														<td>
															<?php
                                                            if($_SESSION['Edit'] == 'Yes' && $isProjectEditAllow=='Yes')
                                                            {
                                                            ?>	
                                                                <a class="btn btn-info btn-xs" href="Menu?urlstring=<?php echo EncryptURL('action=AddEdit&intMasterMenuId='.$menu->MASTER_MENU_ID);?>" onclick="return confirm('Are you sure you want to Edit it?\n Click OK to Continue, Cancel to Stop')" title="Edit"><i class="fa fa-edit"></i></a>		
                                                            <?php
															}
                                                            if($_SESSION['Delete'] == 'Yes' && $isProjectEditAllow=='Yes')
                                                            {
															?>
                                                                <a class="btn btn-danger btn-xs"  href="Menu?urlstring=<?php echo EncryptURL('action=Delete&intMasterMenuId='.$menu->MASTER_MENU_ID.'&strMasterMenuName='.$menu->MENU_NAME);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete"><i class="fa fa-trash"></i></a>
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
		
			$intMasterMenuId=$paramArray['intMasterMenuId'];
			if($intMasterMenuId!='' && $intMasterMenuId!=NULL && $intMasterMenuId>0)
			{
				$arrSrch=array("intMasterMenuId"=>$intMasterMenuId);
				$arrMenus=$objMasterManager->GetMasterMenusBySearch($arrSrch);
				$arrMenu=$arrMenus[0];
			}
			//echo '<pre>'; print_r($arrMenus);
			?>
			<form action="Menu?urlstring=<?php echo EncryptURL("action=InsertUpdate") ?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" value="<?php echo $intMasterMenuId ?>" name="intMasterMenuId">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
							<h4 style="text-align:center">Add/Edit Menu</h4>
						<p style="border-top-style: solid;border-top-width: thin;"></p>
					</div>
					<!----------------------------Device Make  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Master Menu</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-2 col-sm-2">
												<div class="form-group has-feedback" >
													<label for="Objective">Module<span style="color:#FF0000">*</span></label>
                                                    <select name="master_modules_id" id="master_modules_id" class="form-control" required>
                                                    	<option value="">Select</option>
                                                    	<?php
															$arrSrch=array();
															$arrModules=$objMasterManager->GetMasterModuleBySearch($arrSrch);
															
															if(ApexCount($arrModules)>0)
															{
																foreach($arrModules as $module)
																{
																	?>
                                                                    <option value="<?php echo $module->MASTER_MODULES_ID;?>" <?php if($module->MASTER_MODULES_ID==$arrMenu->MASTER_MODULES_ID) echo "selected"; ?>><?php echo $module->MODULE_NAME;?></option>
                                                                    <?php
																}
															}
														?>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-2 col-sm-2">
												<div class="form-group has-feedback" >
													<label for="Objective">Menu Name <span style="color:#FF0000">*</span></label>
													<input type="text" name="menu_name" id="menu_name" class="form-control" value="<?php echo $arrMenu->MENU_NAME; ?>" required/>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">File Path <span style="color:#FF0000">*</span></label>
													<input type="text" name="menu_link_url" id="menu_link_url" class="form-control" value="<?php echo $arrMenu->MENU_LINK_URL; ?>" required/>
												</div>
											</div>
											<div class="colo-md-2 col-sm-2">
												<div class="form-group has-feedback" >
													<label for="Objective">Display Sequence</label>
													<input type="number" name="priority" id="priority" class="form-control" value="<?php echo $arrMenu->PRIORITY; ?>"/>
												</div>
											</div>
										
											<div class="colo-md-2 col-sm-2">
												<div class="form-group has-feedback" >
													<label for="Objective">Type</label>
                                                    <select name="menu_kind" id="menu_kind" class="form-control">
                                                    	<option value="Manage" <?php if($arrMenu->MENU_KIND=="Manage") echo "selected"; ?>>Manage</option>
                                                    	<option value="Report" <?php if($arrMenu->MENU_KIND=="Report") echo "selected"; ?>>Report</option>
                                                    </select>
												</div>
											</div>
											<?php
											/*
											<div class="colo-md-2 col-sm-2">
												<div class="form-group has-feedback" >
													<label for="Objective">In App</label>
                                                    <select name="in_app" id="in_app" class="form-control">
                                                    	<option value="No" <?php if($arrMenu->IN_APP=="No") echo "selected"; ?>>No</option>
                                                        <option value="Yes" <?php if($arrMenu->IN_APP=="Yes") echo "selected"; ?>>Yes</option>
                                                    </select>
												</div>
											</div>
											*/
											?>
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
$pagetitle = $title." : Master Menu";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
