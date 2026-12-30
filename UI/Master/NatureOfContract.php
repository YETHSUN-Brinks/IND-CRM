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

$pageName="Nature Of Contract";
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

$arrSearch=array('flag'=>'Multi');
$arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSearch);

switch($action)
{

	case "Search":
	    // echo "<pre>"; print_r($_POST);
		$intNatureOfContractId=(isset($_POST['intNatureOfContractId']))? $_POST['intNatureOfContractId'] : $paramArray['intNatureOfContractId'];
		$strNatureOfContractName=(isset($_POST['strNatureOfContractName']))? $_POST['strNatureOfContractName'] : $paramArray['strNatureOfContractName'];
		
		$arrSearch=array("intNatureOfContractId"=>$intNatureOfContractId,"strNatureOfContractName"=>$strNatureOfContractName,'flag'=>'Multi');
		//echo '<pre>'; print_r($arrSearch);die;

		$arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSearch);
		//echo '<pre>'; print_r($arrNatureOfContractData);die;
		
		$action='';
	break;
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		$intNatureOfContractId=$_POST['intNatureOfContractId'];
		$intDivisionId=$_POST['intDivisionId'];
		$strNatureOfContractName=$_POST['strNatureOfContractName'];
		
		$arrInsertUpdate=array("intNatureOfContractId"=>$intNatureOfContractId,"intDivisionId"=>$intDivisionId,
		"strNatureOfContractName"=>$strNatureOfContractName);
		$intReturnId=$objMasterManager->InsertUpdateNatureOfContract($arrInsertUpdate);
		//echo '<pre>'; print_r($arrInsertUpdate);die;
		if($intReturnId!='' && $intReturnId>0)
		{
			$msg='added';
			if($intNatureOfContractId>0)
			{
				$msg='updated';
			}
			header("location:NatureOfContract.php?urlstring=".EncryptURL("action=Search&msg=NatureOfContract has been ".$msg." successfully".'&intNatureOfContractId='.$paramArray['intNatureOfContractId']));
		}
		else
		{
			header("location:NatureOfContract.php?urlstring=".EncryptURL("action=Search&msg=error".'&intNatureOfContractId='.$paramArray['intNatureOfContractId']));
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
		
		$intNatureOfContractId=$paramArray['intNatureOfContractId'];
		
		$arrDelete=array("intNatureOfContractId"=>$intNatureOfContractId);
		$intReturnId=$objMasterManager->DeleteNatureOfContractById($arrDelete);
		
		if($intReturnId=='Success')
		{
			$msg='deleted';
			header("location:NatureOfContract.php?urlstring=".EncryptURL("action=Search&msg=NatureOfContract has been ".$msg." successfully"));
		}
		elseif($intReturnId=='Used')
		{
			$msg='deleted';
			header("location:NatureOfContract.php?urlstring=".EncryptURL("action=Search&msg=NatureOfContract cannot been ".$msg." because it is in use."));
		}
		else
		{
			header("location:NatureOfContract.php?urlstring=".EncryptURL("action=Search&msg=error".'&intStateId='.$paramArray['intStateId']));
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
                                    <form action="NatureOfContract.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                        <div class="row">
                                            <div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Nature Of Contract</label>
                                                    <input type="text" name="strNatureOfContractName" id="strNatureOfContractName" value="<?php echo $_POST['strNatureOfContractName']; ?>" class="form-control"> 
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
									<h4><font color="#2a2a2a" size="3">Nature Of Contract </font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="NatureOfContract.php?urlstring=<?php echo EncryptURL('action=AddEdit'); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Nature Of Contract</th>
												<th width="10%" >Action</th>
                                              </tr>
										  <?php
										  if(ApexCount($arrNatureOfContractData)>0)
										  {
											foreach($arrNatureOfContractData as $strDivisionIdName=>$arrDivisionWiseData)
											{
												list($intDivisionId,$strDivisionName)=explode('@_@',$strDivisionIdName);
												
												?>
                                                <tr class="table-subHeading">
                                                    <th colspan="3"><?php echo $strDivisionName;?></th>
                                                </tr>
                                                <?php
												$i=1;
												foreach($arrDivisionWiseData as $value)
												{
												?>
												<tr>
													<td width="5%"><?php echo $i++;?></td>
													<td><?php echo $value->NAME;?></td>
													<td width="10%">
													<?php
													if($_SESSION['Edit'] == 'Yes')
													{
													?>	
														<a class="btn btn-info btn-xs" href="NatureOfContract.php?urlstring=<?php echo EncryptURL('action=AddEdit&intNatureOfContractId='.$value->NATURE_OF_CONTRACT_ID);?>" onclick="return confirm('Are you sure you want to Edit it?\n Click OK to Continue, Cancel to Stop')" title="Edit"><i class="fa fa-edit"></i></a>		
													<?php
													}
													if($_SESSION['Delete'] == 'Yes')
													{
													?>
														<a class="btn btn-danger btn-xs"  href="NatureOfContract.php?urlstring=<?php echo EncryptURL('action=Delete&intNatureOfContractId='.$value->NATURE_OF_CONTRACT_ID);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete"><i class="fa fa-trash"></i></a>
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
		    //echo '<pre>'; print_r($paramArray);
			$intNatureOfContractId=$paramArray['intNatureOfContractId'];
			
			if($intNatureOfContractId!='' && $intNatureOfContractId!=NULL && $intNatureOfContractId>0)
			{
				$arrSrch=array("intNatureOfContractId"=>$intNatureOfContractId,"strNatureOfContractName"=>$strNatureOfContractName);
				//echo '<pre>'; print_r($arrSrch);

				$arrNatureOfContract=$objMasterManager->GetNatureOfContractDataBySearch($arrSrch);
			}
			//echo '<pre>'; print_r($paramArray);die;
			//echo '<pre>'; print_r($arrNatureOfContract); die;
			?>
			<form action="NatureOfContract.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intNatureOfContractId=".$paramArray['intNatureOfContractId'])?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden" value="<?php echo $intNatureOfContractId ?>" name="intNatureOfContractId">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Nature Of Contract</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------NatureOfContract  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Nature Of Contract Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback">
													<label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                    <select id="intDivisionId" name="intDivisionId" class="form-control" required>
                                                    	<option value="">Select</option>
                                                        <?php
														$arrSrch=array();
														$arrDivision=$objMasterManager->GetDivisionDetails($arrSrch);
														if(ApexCount($arrDivision)>0)
														{
															foreach($arrDivision as $division)
															{
															?>
                                                                <option value="<?php echo $division->DIVISION_ID; ?>" <?php if($division->DIVISION_ID==$arrNatureOfContract[0]->DIVISION_ID) echo "selected"; ?>><?php echo $division->NAME; ?></option>
                                                            <?php
															}
														}
														?>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-6 col-sm-6">
												<div class="form-group has-feedback" >
													<label for="Objective">Nature Of Contract<span style="color:#FF0000">*</span></label>
													<input type="text" name="strNatureOfContractName" id="strNatureOfContractName" value="<?php echo $arrNatureOfContract[0]->NAME; ?>" class="form-control" required/>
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
