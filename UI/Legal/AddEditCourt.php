<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/InsLegalManager.php');
$objInsLegalManager=new InsLegalManager();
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
$arrSrch=array();
$arrCourtData=$objInsLegalManager->GetCourtData($arrSrch);
$arrCountryData=$objInsLegalManager->GetDistinctCountry($arrSrch);
$arrStateData=$objInsLegalManager->GetDistinctState($arrSrch);
$arrDistrictData=$objInsLegalManager->GetDistinctDistrict($arrSrch);

switch($action)
{	
	case 'Search':
		//echo "<pre>";print_r($_POST); die;
		//echo "<pre>";print_r($paramArray); die;
		$intInsId=(isset($_POST['intInsId'])) ? $_POST['intInsId'] : $paramArray['intInsSrchId'];
		$strCourtName=(isset($_POST['strCourtName'])) ? $_POST['strCourtName'] : $paramArray['strCourtName'];
		$arrSrch=array('strCourtName'=>$strCourtName);
		$arrCourtData=$objInsLegalManager->GetCourtData($arrSrch);
		$action=''; 
	break;
	
	case 'InsertUpdate':
	if($_SESSION['Add'] == 'Yes')
	{
		//echo "<pre>";print_r($_POST); die;
		$intLegalCourtId=$paramArray['intLegalCourtId'];
		//echo "<pre>";print_r($paramArray); die;
		$strCourtName=$_POST['strCourtName'];
		$strCourtName=RemoveSpecialChar($strCourtName);
		$strCourtType=$_POST['strCourtType'];
		$strCountryName=$_POST['strCountryName'];
		if($strCountryName=='AddNew')
		{
			$strCountryName=$_POST['strNewCountryName'];
			$strCountryName=RemoveSpecialChar($strCountryName);
		}
		
		$strStateName=$_POST['strStateName'];
		if($strStateName=='AddNew')
		{
			$strStateName=$_POST['strNewStateName'];
			$strStateName=RemoveSpecialChar($strStateName);
		}
		
		$strDistrictName=$_POST['strDistrictName'];
		if($strDistrictName=='AddNew')
		{
			$strDistrictName=$_POST['strNewDistrictName'];
			$strDistrictName=RemoveSpecialChar($strDistrictName);
		}
		$strCourtAddress=$_POST['strCourtAddress'];
		$intLegalCourtId=$_POST['intLegalCourtId'];
		
		$arrData=array('strCourtName'=>$strCourtName, 'strCourtType'=>$strCourtType, 'strCountryName'=>$strCountryName, 'strStateName'=>$strStateName, 
		'strDistrictName'=>$strDistrictName, 'strCourtAddress'=>$strCourtAddress, 'intLegalCourtId'=> $intLegalCourtId);
	
		//echo "<pre>"; print_r($arrData); die;
		$intLegalCourtRetId =$objInsLegalManager->InsertUpdateCourt($arrData);
		if($intLegalCourtRetId)
		{
			$msg='added';
			if($intLegalCourtId!='')
			{
				$msg='updated';
			}
			
			header("location:AddEditCourt.php?urlstring=".EncryptURL("action=Search&strCourtName=".$strCourtName.
			"&msg=Court ".$msg." successfully"));
		}
		else
		{
			header("location:AddEditCourt.php?urlstring=".EncryptURL("action=Search&strCourtName=".$strCourtName.
			"&msg=error"));
		}
	}	
	break;
	
	case 'Delete':
	if($_SESSION['Delete'] == 'Yes')
	{
	   
		$intLegalCourtId =$paramArray['intLegalCourtId'];
		$arrDelData=array('intLegalCourtId'=>$intLegalCourtId);
		$intDelId = $objInsLegalManager->DeleteCourtData($arrDelData);
		if($intDelId)
		{
			header("location:AddEditCourt.php?urlstring=".EncryptURL("action=Search&strCourtName=".$strCourtName.
			"&msg=Court deleted successfully"));
		}
		else
		{
			header("location:AddEditCourt.php?urlstring=".EncryptURL("action=Search&strCourtName=".$strCourtName.
			"&msg=error"));
		}
		$action='';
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
                                    <form action="AddEditCourt.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                        <div class="row">
                                          <div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Court Name</label>
                                                    <input type="text" name="strCourtName" id="strCourtName" class="form-control" value="<?php echo $strCourtName;?>">
                                                </div>
                                            </div>
                                          
                                            <div class="colo-md-2 col-sm-2">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">&nbsp;</label><br>
                                                    <button type="submit" class="btn btn-info btn-sm" title="Search Court"><i class="fa fa-search"></i></button>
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
									<h4><font color="#2a2a2a" size="3">List Of Court</font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm" href="AddEditCourt.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add Court"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">
											<tr width="100%" class="table-heading" >
												<th>#</th>
												<th>Court Name</th>
												<th>Type</th>	
												<th>Address</th>	
												<th>Country</th>	
												<th>State</th>	
												<th>District</th>	
												<th>Action</th>	
											</tr>
											<?php
											$i=1;
											if(ApexCount($arrCourtData)>0)
											{
												foreach($arrCourtData as $val)
												{
													?>
													<tr>
														<td><?php echo $i++;?></td>
														<td><?php echo $val->COURT_NAME;?></td>
														<td><?php echo $val->COURT_TYPE;?></td>
														<td><?php echo $val->COURT_ADDRESS;?></td>
														<td><?php echo $val->COUNTRY;?></td>
														<td><?php echo $val->STATE;?></td>
														<td><?php echo $val->DISTRICT;?></td>
														<td>
															<?php 
															if($_SESSION['Edit'] == 'Yes')
															{
															?>
														
															<a class="btn btn-info btn-xs"   href="AddEditCourt.php?urlstring=<?php echo EncryptURL('action=AddEdit&intLegalCourtId='.$val->LEGAL_COURT_ID); ?>" style="color:#FFFFFF" ><i class="fa fa-edit"></i></a>
															
															<?php
															}
															if($_SESSION['Delete'] == 'Yes')
															{
															?>
															
															<a class="btn btn-danger btn-xs"   href="AddEditCourt.php?urlstring=<?php echo EncryptURL('action=Delete&intLegalCourtId='.$val->LEGAL_COURT_ID); ?>" style="color:#FFFFFF" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"><i class="fa fa-trash"></i></a>	
															<?php
															}
															?>	
														</td>
													</tr>	
													<?php	
												}
											}
											else
											{
												?>
												<tr>
													<td colspan="8" style="color:#FF0000">No Data Found..</td>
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
		
			$intLegalCourtId=$paramArray['intLegalCourtId'];
			$arrCourtEditData=array();
			if($intLegalCourtId!='')
			{
				$arrSrch=array('intLegalCourtId'=>$intLegalCourtId);
				$arrCourtEditData=$objInsLegalManager->GetCourtData($arrSrch);
			}	
			?>
			<form action="AddEditCourt.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intLegalCourtId=".$intLegalCourtId) ?>" method="post" enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
			<input type="hidden" name="intLegalCourtId" id="intLegalCourtId" value="<?php echo $intLegalCourtId;?>">
				<div class="row">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Court Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
							<div class="colo-md-4 col-sm-4">
							   <div class="form-group has-feedback" >
									<label for="Objective">Court Name<span style="color:#FF0000">*</span></label>
									<input type="text" name="strCourtName" id="strCourtName" class="form-control" value="<?php echo $arrCourtEditData[0]->COURT_NAME;?>" required>
								</div>
							</div>
							<div class="colo-md-4 col-sm-4">
							   <div class="form-group has-feedback" >
									<label for="Objective">Court Type<span style="color:#FF0000">*</span></label>
									<select name="strCourtType" id="strCourtType" class="form-control" required >
										<option value="">Select</option>
										<option value="Supreme Court" <?php if($arrCourtEditData[0]->COURT_TYPE=='Supreme Court') { echo 'selected';}?>>Supreme Court</option>
										<option value="High Court" <?php if($arrCourtEditData[0]->COURT_TYPE=='High Court') { echo 'selected';}?>>High Court</option>
										<option value="Subordinate Court" <?php if($arrCourtEditData[0]->COURT_TYPE=='Subordinate Court') { echo 'selected';}?>>Subordinate Court</option>
									</select>
								</div>
							</div>
							<div class="colo-md-4 col-sm-4">
							   <div class="form-group has-feedback" >
									<label for="Objective">Country<span style="color:#FF0000">*</span></label>
									<select name="strCountryName" id="strCountryName" class="form-control" required onchange="showCountryName(this.value)">
										<option value="">Select</option>
										<option value="AddNew">Add New</option>
										<?php
										foreach($arrCountryData as $cVal)
										{
											?>
											<option value="<?php echo $cVal->COUNTRY;?>" <?php if($arrCourtEditData[0]->COUNTRY==$cVal->COUNTRY) { echo 'selected';}?>><?php echo $cVal->COUNTRY;?></option>
											<?php
										}
										?>
									</select>
									<input name="strNewCountryName" id="strNewCountryName" class="form-control"  style="display:none"> 
								</div>
							</div>
							<div class="colo-md-4 col-sm-4">
								<div class="form-group has-feedback" >
									<label for="Objective">State<span style="color:#FF0000">*</span></label>
									<select name="strStateName" id="strStateName" class="form-control" required onchange="showStateName(this.value)">
										<option value="">Select</option>
										<option value="AddNew">Add New</option>
										<?php
										foreach($arrStateData as $sVal)
										{
											?>
											<option value="<?php echo $sVal->STATE;?>" <?php if($arrCourtEditData[0]->STATE==$sVal->STATE) { echo 'selected';}?>><?php echo $sVal->STATE;?></option>
											
											<?php
										}
										?>
									</select>
									<input name="strNewStateName" id="strNewStateName" class="form-control" style="display:none">
								</div>
							</div>	
							<div class="colo-md-4 col-sm-4">
								<div class="form-group has-feedback" >
									<label for="Objective">District<span style="color:#FF0000">*</span></label>
									<select name="strDistrictName" id="strDistrictName" class="form-control" required onchange="showDistrictName(this.value)">
										<option value="">Select</option>
										<option value="AddNew">Add New</option>
										<?php
										foreach($arrDistrictData as $dVal)
										{
											?>
											<option value="<?php echo $dVal->DISTRICT;?>" <?php if($arrCourtEditData[0]->DISTRICT==$dVal->DISTRICT) { echo 'selected';}?>><?php echo $dVal->DISTRICT;?></option>
											<?php
										}
										?>
									</select>
									<input name="strNewDistrictName" id="strNewDistrictName" class="form-control" style="display:none">
								</div>
							</div>	
							<div class="colo-md-4 col-sm-4">
							   <div class="form-group has-feedback" >
									<label for="Objective">Address</label>
									<textarea name="strCourtAddress" id="strCourtAddress" class="form-control"><?php echo $arrCourtEditData[0]->COURT_ADDRESS;?></textarea>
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
		<script src="../../js/func_ajax.js"></script>	
		<script>
			function showCountryName(val)
			{
				if(val=="AddNew")
				{
					document.getElementById('strNewCountryName').style.display=''	
					document.getElementById('strNewCountryName').required=true;
				}
				else
				{
					document.getElementById('strNewCountryName').style.display='none';
					document.getElementById('strNewCountryName').required=false;
				}
			}
			function showStateName(val)
			{
				if(val=="AddNew")
				{
					document.getElementById('strNewStateName').style.display=''	
					document.getElementById('strNewStateName').required=true;
				}
				else
				{
					document.getElementById('strNewStateName').style.display='none';
					document.getElementById('strNewStateName').required=false;
				}
			}
			function showDistrictName(val)
			{
				if(val=="AddNew")
				{
					document.getElementById('strNewDistrictName').style.display=''	
					document.getElementById('strNewDistrictName').required=true;
				}
				else
				{
					document.getElementById('strNewDistrictName').style.display='none';
					document.getElementById('strNewDistrictName').required=false;
				}
			}
		</script>
	</section>     
</div> 
    
<?php
$pagetitle = $title." : ".$pageName;
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
