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

$pageName="Document Category";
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
$arrDocumentData=$objMasterManager->GetDocumentCategoryDataBySearch($arrSearch);

switch($action)
{

	case "Search":
	     //echo "<pre>"; print_r($_POST);
		$intDocCatId=(isset($_POST['intDocCatId']))? $_POST['intDocCatId'] : $paramArray['intDocCatId'];
		$strDocName=(isset($_POST['strDocName']))? $_POST['strDocName'] : $paramArray['strDocName'];
		$arrSearch=array("intDocCatId"=>$intDocCatId,"strDocName"=>$strDocName,'flag'=>'Multi');
		//echo '<pre>'; print_r($arrSearch);die;
		$arrDocumentData=$objMasterManager->GetDocumentCategoryDataBySearch($arrSearch);
		//echo '<pre>'; print_r($arrDocumentData);die;
		
		$action='';
	break;
	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		//echo "<pre>"; print_r($_POST);
		$intDocCatId = $paramArray['intDocCatId'];
		$intDocCatId = $_POST['intDocCatId'];
		$intDivisionId=$_POST['intDivisionId'];
		$intNatureOfContractId=$_POST['intNatureOfContractId'];
		$strDocName=$_POST['strDocName'];
		$arrInsertUpdate=array("intDocCatId"=>$intDocCatId,"intDivisionId"=>$intDivisionId,"intNatureOfContractId"=>$intNatureOfContractId,"strDocName"=>$strDocName);
		//echo "<pre>"; print_r($arrInsertUpdate);die;
		$intId=$objMasterManager->InsertUpdateDocument($arrInsertUpdate);
		//echo '<pre>'; print_r($intId);die;
		if($intId!='' && $intId>0)
		{
			$msg='added';
			if($intDocCatId>0)
			{
				$msg='updated';
			}
			header("location:DocumentCategory.php?urlstring=".EncryptURL("action=Search&msg=Document Category has been ".$msg." successfully".'&intDocCatId='.$intDocCatId));
		}
		else
		{
			header("location:DocumentCategory.php?urlstring=".EncryptURL("action=Search&msg=error".'&intDocCatId='.$intDocCatId));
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
	   //echo '<pre>'; print_r($paramArray); 
		
		$intDocCatId=$paramArray['intDocCatId'];
		
		$arrDelete=array("intDocCatId"=>$intDocCatId);
	    //echo '<pre>'; print_r($arrDelete); die;

		$intReturnId=$objMasterManager->DeleteDocumentData($arrDelete);
	    //echo '<pre>'; print_r($intReturnId);die;
		if($intReturnId!='')
		{
			$msg='deleted';
			header("location:DocumentCategory.php?urlstring=".EncryptURL("action=Search&intCompanyId=".$intCompanyId."&msg=Document Category has been ".$msg." successfully"));
		}
		
		else
		{
			header("location:DocumentCategory.php?urlstring=".EncryptURL("action=Search&intDocCatId=".$intDocCatId ."&msg=error"));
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
                                    <form action="DocumentCategory.php?urlstring=<?php echo EncryptURL("action=Search")?>" method="post" enctype="multipart/form-data"  id="Search" name="Search">
                                        <div class="row">
                                            <div class="colo-md-4 col-sm-4">
                                                <div class="form-group has-feedback" >
                                                    <label for="Objective">Document</label>
                                                    <input type="text" name="strDocName" id="strDocName" value="<?php echo $intDocCatId ;?>" class="form-control"> 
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
									<h4><font color="#2a2a2a" size="3">Document </font></h4>
								</div>
								<span class="display-heading-right">
                                	<?php 
									if($_SESSION['Add'] == 'Yes')
									{
									?>
									<a class="btn btn-info btn-sm"  href="DocumentCategory.php?urlstring=<?php echo EncryptURL("action=AddEdit"); ?>"  title="Add"><i class="fa fa-plus"> </i></a>
                                    <?php
									}
									?>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Document Name</th>
												<th width="10%" >Action</th>
										  </tr>
										  <?php
										  if(ApexCount($arrDocumentData)>0)
										  {
											
											foreach($arrDocumentData as $strDivisionIdName=>$arrDocumentWiseData)
											{
												list($intDivisionId,$strDivisionName)=explode('@_@',$strDivisionIdName);
												?>
                                                <tr class="table-subHeading">
                                                    <th colspan="3"><?php echo $strDivisionName;?></th>
                                                </tr>
                                                <?php
												$i = 1;
												foreach($arrDocumentWiseData as $value)
												{
											     ?>
											    <tr>
												   <td width="5%"><?php echo $i++;?></td>
												   <td><?php echo $value->DOCUMENT_NAME;?></td>
												   <td width="10%">
												<?php
												if($_SESSION['Edit'] == 'Yes')
												{
												?>	
													<a class="btn btn-info btn-xs" href="DocumentCategory.php?urlstring=<?php echo EncryptURL('action=AddEdit&intDocCatId='.$value->DOCUMENT_CATEGORY_ID);?>" onclick="return confirm('Are you sure you want to Edit it?\n Click OK to Continue, Cancel to Stop')" title="Edit"><i class="fa fa-edit"></i></a>		
												<?php
												}
												if($_SESSION['Delete'] == 'Yes')
												{
												?>
													<a class="btn btn-danger btn-xs"  href="DocumentCategory.php?urlstring=<?php echo EncryptURL('action=Delete&intDocCatId='.$value->DOCUMENT_CATEGORY_ID);?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete"><i class="fa fa-trash"></i></a>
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
			//echo '<pre>'; print_r($paramArray);die;
			$intDocCatId=$paramArray['intDocCatId'];
			$
			
			$arrDocumentCategory = array();
			if($intDocCatId!='' && $intDocCatId!=NULL && $intDocCatId>0)
			{
				$arrSearch=array("intDocCatId"=>$intDocCatId);
				//echo '<pre>'; print_r($arrSearch);
				$arrDocumentCategory=$objMasterManager->GetDocumentCategoryDataBySearch($arrSearch);
			}
			    //echo '<pre>'; print_r($arrDocumentCategory);die;
			   //echo '<pre>'; print_r($arrDistrict); die;
			?>
			<form action="DocumentCategory.php?urlstring=<?php echo EncryptURL("action=InsertUpdate&intDocCatId=".$intDocCatId)?>" method="post" 
			enctype="multipart/form-data"  id="insertUpdate" name="insertUpdate">
				<div class="row">
					<input type="hidden"  name="intDocCatId" id="intDocCatId" value="<?php echo $intDocCatId ;?>">
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Document</h4>
						<div class="heading-line"></div>
					</div>
					<!----------------------------Department  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Document Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
                                           <div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Division<span style="color:#FF0000">*</span></label>
                                                    <div id="DivisionDiv">
                                                    <select name="intDivisionId" id="intDivisionId" onChange="GetNatureOfContractByDivisionId(this.value)" class="form-control" required>
                                                    	<option value="">Select</option>
                                                       <?php
														$arrSrch=array();
														$arrDivision=$objMasterManager->GetDivisionDetails($arrSrch);
														if(ApexCount($arrDivision)>0)
														{
															foreach($arrDivision as $division)
															{
															?>
                                                                <option value="<?php echo $division->DIVISION_ID; ?>" <?php if($division->DIVISION_ID==$arrDocumentCategory[0]->DIVISION_ID) echo "selected"; ?>><?php echo $division->NAME; ?></option>
                                                            <?php
															}
														}
														?>
                                                    </select>
                                                    </div>
												</div>
											</div>
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Nature of Contract<span style="color:#FF0000">*</span></label>
                                                    <div id="NatureOfContractDiv">
                                                    <select name="intNatureOfContractId" id="intNatureOfContractId" class="form-control" required>
                                                    	<option value="">Select</option>
                                                        <?php 
														if($arrDocumentCategory[0]->DIVISION_ID!='' && $arrDocumentCategory[0]->DIVISION_ID>0)
														{
															$arrSerch=array('intDivisionId'=>$arrDocumentCategory[0]->DIVISION_ID);
															$arrNatureOfContractData=$objMasterManager->GetNatureOfContractDataBySearch($arrSerch);
															//echo "<pre>"; print_r($arrNatureOfContractData);die;
														}
														
														if(ApexCount($arrNatureOfContractData)>0)
														{
															foreach($arrNatureOfContractData as $nature)
															{
																?>
																<option value="<?php echo $nature->NATURE_OF_CONTRACT_ID; ?>" <?php if($nature->NATURE_OF_CONTRACT_ID==$arrDocumentCategory[0]->NATURE_OF_CONTRACT_ID) echo "selected"; ?>><?php echo $nature->NAME; ?></option>
																<?php
															}
														}
														?>
                                                        
                                                    </select>
                                                    </div>
												</div>
											</div>	
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback" >
													<label for="Objective">Document Name<span style="color:#FF0000">*</span></label>
													<input type="text" name="strDocName" id="strDocName" value="<?php echo $arrDocumentCategory[0]->DOCUMENT_NAME;  ?>" class="form-control" required/>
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
			    function GetDivisionByContractType(value)
				{
					callAjax("DivisionDiv","../Ajax/getDivisionByContractType.php",{
					params:"strContractFor="+value,
					meth:"get",
					async:true,
					startfunc:"s_function('DivisionDiv')",
					endfunc:"e_function('DivisionDiv')",
					errorfunc:"ajaxerror()" }
					);
				}
                function GetNatureOfContractByDivisionId(value)
				{
					callAjax("NatureOfContractDiv","../Ajax/getNatureOfContractByDivisionId.php",{
					params:"intDivisionId="+value,
					meth:"get",
					async:true,
					startfunc:"s_function('NatureOfContractDiv')",
					endfunc:"e_function('NatureOfContractDiv')",
					errorfunc:"ajaxerror()" }
					);
				}		
                </script>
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

