<?php
ob_start();
ini_set('display_errors',0);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include ('../Includes/Functions.php');
include ('../Includes/ConstantArray.php');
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

//echo '<pre>'; print_r($arrProjectInfo);die;
switch($action)
{

	case "InsertUpdate":
	if($_SESSION['Add'] == 'Yes' || $_SESSION['Edit'] == 'Yes')
	{
		
		$arrCount=$_POST['addMore'];
		$intDivisionId=$_POST['intDivisionId'];
		
		$strUsers='';
		for($i=1;$i<=$arrCount;$i++)
		{
			
			$strOrder=$_POST['strOrder_'.$i];
			$intRole=$_POST['intRole_'.$i];
			$intDepartmentId=$_POST['intDepartmentId_'.$i];
			$arrUsers=$_POST['arrUsers_'.$i];
			$intMatrixId=$_POST['intMatrixId_'.$i];
			
			$strUsers='';
			foreach($arrUsers as $intUsers)
			{
				$arrInsertUpdate[]=array("strOrder"=>$strOrder,"intRole"=>$intRole,"intDivisionId"=>$intDivisionId,"intDepartmentId"=>$intDepartmentId,
				"strUsers"=>$intUsers,'intMatrixId'=>$intMatrixId);	
			}
		}
		
		
		//echo '<pre>'; print_r($_POST);
		//echo '<pre>'; print_r($arrInsertUpdate); die;
		
		$intReturnId=$objMasterManager->InsertUpdateMasterMatrixData($arrInsertUpdate);
		$intProjectReturnId=0;
		if($intReturnId>0 || $intReturnId==0)
		{
			$msg='added';
			if($updateFlag=="Yes")
			{
				$msg='updated';
			}
			header("location:Matrix.php?urlstring=".EncryptURL("action=&msg=Matrix has been ".$msg." successfully"));
		}
		else
		{
			header("location:Matrix.php?urlstring=".EncryptURL("msg=error"));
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

	case "DeleteMatrix":
	if($_SESSION['Delete'] == 'Yes')
	{
		//echo '<pre>'; print_r($paramArray); die;
		
		$intMatrixId=$paramArray['intMatrixId'];
		$intDivisionId=$paramArray['intDivisionId'];
		
		$arrDelete=array("intMatrixId"=>$intMatrixId,"intDivisionId"=>$intDivisionId);
		$intReturnId=$objMasterManager->DeleteMatrixById($arrDelete);

		if($intReturnId=='Success')
		{
			$message='deleted';
			header("location:Matrix.php?urlstring=".EncryptURL("action=AddEdit&msg=Matrix has been ".$message." successfully&intDivisionId=".$intDivisionId));
		}
		else
		{
			header("location:Matrix.php?urlstring=".EncryptURL("action=AddEdit&msg=error&intDivisionId=".$intDivisionId));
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
		       <i class="fa fa-info-circle"> </i><small>manage device software relation</small>
		  </h1>
		  <ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="../Dashboard/UserHome"><i class="fa fa-solid fa-house"></i> Home</a></li>
			<li class="breadcrumb-item"><a href="#"> Software Track</a></li>
			<li class="breadcrumb-item active">Device Software Relation</li>
		  </ol>
	</section>
	<section class="content-header">
		<?php
		if($msg!="")
		{
			if($msg!='error')
			{
				if($msg=='errorHWRel')
				{
				?>
				<div class="alert alert-danger ">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
					<strong>Error Occurred: Cannot delete relation as it exists in project. Remove the relation from project to delete.</strong>.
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
			$arrSearch=array('flag'=>'Multi');
			$arrDivision=$objMasterManager->GetMatrixDataBySearch($arrSearch);
		?>
			<div class="row">
				  <?php
                  //var_dump($arrProjectInfo);die;
                  if(ApexCount($arrDivision)>0)
                  {
                        $i=1;
                        foreach($arrDivision as $strNature=>$arrDivisionWise)
                        {
                            ?>
                            <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                                <aside class="db-info-block">
                                  <section class="db-info-title">
                                        <div style="min-height:300px;">
                                            <div class="db-box-title">						
                                                <h4><font color="#2a2a2a" size="3"><?php echo $strNature;?> Matrix</font></h4>
                                            </div>
                                            <div class="box-body db-padding-5">
                                                <div class="box-body table-responsive no-padding">
                                                    <table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
                                                        <?php
                                                        foreach($arrDivisionWise as $strDivisionIdName=>$arrMatrixRole)
                                                        {
                                                            list($intDivisionId,$strDivisionName)=explode('@_@',$strDivisionIdName)	
                                                        ?>
                                                            <tr class="table-subHeading">
                                                                <th style="position:static" colspan="3"><?php echo $strDivisionName; ?></th>
                                                            </tr>	
                                                            <tr>
                                                                <td>
                                                                    <table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
                                                                        <tr>
                                                                            <td>#</td>
                                                                            <td>Department<?php
                                                                            if($_SESSION['Add'] == 'Yes')
                                                                            {
                                                                            ?><a class="btn btn-warning btn-sm pull-right"  href="Matrix.php?urlstring=<?php echo EncryptURL('action=AddEdit&intDivisionId='.$intDivisionId); ?>" title="Add"><i class="fa fas fa-edit"></i></a><?php
                                                                            }
                                                                            ?></td>
                                                                        </tr>
                                                                        <?php
                                                                        //echo '<pre>'; print_r($arrMatrixRole);
                                                                        $j=1;
                                                                        foreach($arrMatrixRole as $role=>$arrMatrix)
                                                                        {
                                                                            if($role=='' || $role<1)
                                                                            {
                                                                            ?>
                                                                            <tr>
                                                                                <td style="color:#FF0004" colspan="2">Matrix Not Config Yet..!!</td>
                                                                            </tr>
                                                                            <?php
                                                                            }
                                                                            else
                                                                            {
                                                                            ?>
                                                                            <tr>
                                                                                <td colspan="2"><?php echo $roles[$role]?></td>
                                                                            </tr>
                                                                            <?php
                                                                            $k=1;
                                                                            foreach($arrMatrix as $matrix)
                                                                            {
                                                                            ?>
                                                                                <tr>
                                                                                    <td><?php echo $j.".".$k;?></td>
                                                                                    <td><?php echo $matrix->DEPARTMENT_NAME?></td>
                                                                                </tr>
                                                                                <?php
                                                                                $k++;
                                                                            }
                                                                            $j++;
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </table>
                                                                </td>
                                                            </tr>	
                                                        <?php
                                                        }
                                                        $i++;
                                                          ?>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </aside>
                            </div>
						<?php
						}
				  }
				?>
			</div>
			</div>
		<?php
		}
		elseif($action=='AddEdit')
		{
		
			$intDivisionId=$paramArray['intDivisionId'];
			
			if($intDivisionId!='' && $intDivisionId>0)
			{
				$arrSearch=array('intDivisionId'=>$intDivisionId);
				$arrDivision=$objMasterManager->GetMatrixDataBySearch($arrSearch);
			}
			
			//echo '<pre>'; print_r($arrDivision);die;
			?>
			<form action="Matrix.php?urlstring=<?php echo EncryptURL("action=InsertUpdate") ?>" method="post" enctype="multipart/form-data" id="insertUpdateHwSwRel" name="insertUpdateHwSwRel">
				<div class="row">
					<?php
					if($strUpdateFlag=="Yes")
					{
					?>
                    	<input type="hidden" name="updateFlag" value="Yes">
                    	<input type="hidden" name="intHwTypeId" value="<?php echo $intHwTypeId; ?>">
                    	<input type="hidden" name="intHwMakeId" value="<?php echo $intHwMakeId; ?>">
                    <?php
					}
					?>
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <h4 style="text-align:center">Add/Edit Matrix</h4>
						<div class="heading-line"></div>
					</div>
					
					<!----------------------------Software Track  Information--------------------------->
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
						<aside class="db-info-block">
							<section class="db-info-title">
								<div style="min-height:150px;">
									<div class="db-box-title">						
										<h4><font color="#2a2a2a" size="3">Matrix Information</font></h4>
									</div>
									<div class="box-body db-padding-5">
										<div class="row">
											<div class="colo-md-4 col-sm-4">
												<div class="form-group has-feedback">
													<label for="Objective">Division</label>
                                                    <select name="strDivisionId" id="strDivisionId" disabled class="form-control" required>
                                                    	<option value="">Select</option>
                                                        <?php 
														$arrSearch=array();
														$arrDivisionData=$objMasterManager->GetDivisionDataBySearch($arrSearch);
														
														if(ApexCount($arrDivisionData)>0)
														{
															foreach($arrDivisionData as $divi)
															{
																?>
                                                                <option value="<?php echo $divi->DIVISION_ID; ?>" <?php if($divi->DIVISION_ID==$intDivisionId) echo 'selected'; ?>><?php echo $divi->NAME; ?></option>
                                                                <?php
															}
														}
														?>
                                                    </select>
                                                    <input type="hidden" value="<?php echo $intDivisionId; ?>" name="intDivisionId">
												</div>
											</div>
                                        </div>
										<?php 
                                       // echo "<pre>";print_r($arrDivision); die;
                                        if(ApexCount($arrDivision)>0)
										{
											$indexCount=0;
											foreach($arrDivision as $divi)
											{
												$indexCount++;
											?>
                                                <input type="hidden" value="<?php echo $divi->MASTER_MATRIX_ID; ?>" name="intMatrixId_<?php echo $indexCount;?>">
                                                <div class="row">
                                                    <div class="colo-md-1 col-sm-1">
                                                        <div class="form-group has-feedback">
                                                            <label for="Objective">Order #</label>
                                                            <input type="text" maxlength="2" onKeyPress="return isNumberKey(event)" name="strOrder_<?php echo $indexCount;?>" id="strOrder_<?php echo $indexCount;?>" value="<?php echo $divi->ORDER_NO; ?>" class="form-control">
                                                            <a class="btn btn-danger btn-xs" style="margin:2px;"  href="Matrix.php?urlstring=<?php echo EncryptURL('action=DeleteMatrix&intMatrixId='.$divi->MASTER_MATRIX_ID.'&intDivisionId='.$intDivisionId); ?>" onclick="return confirm('Are you sure you want to Delete it?\n Click OK to Continue, Cancel to Stop')"  title="Delete" title="Add"><i class="fa fas fa-trash"></i></a>
                                                        </div>
                                                    </div>
                                                    <div class="colo-md-2 col-sm-2">
                                                        <div class="form-group has-feedback">
                                                            <label for="Objective">Role</label>
                                                            <select name="intRole_<?php echo $indexCount;?>" id="intRole_<?php echo $indexCount;?>" class="form-control" required>
                                                                <option value="">Select</option>
                                                                <?php 
                                                                if(ApexCount($roles)>0)
                                                                {
                                                                    foreach($roles as $intRoleID=>$role)
                                                                    {
                                                                        ?>
                                                                        <option value="<?php echo $intRoleID; ?>" <?php if($intRoleID==$divi->ROLE) echo 'selected'; ?>><?php echo $role; ?></option>
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="colo-md-2 col-sm-2">
                                                        <div class="form-group has-feedback">
                                                            <label for="Objective">Department</label>
                                                            <select name="intDepartmentId_<?php echo $indexCount;?>" id="intDepartmentId_<?php echo $indexCount;?>" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv<?php echo $indexCount;?>','<?php echo $indexCount;?>')" required>
                                                                <option value="">Select</option>
                                                                <?php 
                                                                $arrSearch=array();
                                                                $arrDeptData=$objMasterManager->GetDepartmentDataBySearch($arrSearch);
                                                                
                                                                if(ApexCount($arrDeptData)>0)
                                                                {
                                                                    foreach($arrDeptData as $dept)
                                                                    {
                                                                        ?>
                                                                        <option value="<?php echo $dept->DEPARTMENT_ID; ?>" <?php if($dept->DEPARTMENT_ID==$divi->DEPARTMENT_ID) echo 'selected'; ?>><?php echo $dept->NAME; ?></option>
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="colo-md-6 col-sm-6" id="ShowUserDiv<?php echo $indexCount;?>" style="display:block">
                                                        <div class="form-group has-feedback">
                                                            <label for="Objective">Users<span style="color:#FF0000">*</span></label><br>
                                                            <div id="usersDiv<?php echo $indexCount;?>">
																<?php
																$arrSerch=array('intDeptId'=>$divi->DEPARTMENT_ID,'flag'=>'List');
																$arrUsersData=	$objMasterManager->GetUserDataBySearch($arrSerch);
																if(ApexCount($arrUsersData)>0)
																{
																	foreach($arrUsersData as $user)
																	{
																		$arrUsersList=explode(',',$divi->RESPONSIBLE_PERSON_IDS);
																	?>
																		<input type="checkbox" name="arrUsers_<?php echo $indexCount; ?>[]" id="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>" <?php if(in_array($user->USER_ID,$arrUsersList)) echo "checked"; ?> value="<?php echo $user->USER_ID;?>" >
																		<label for="arrUsers_<?php echo $indexCount; ?>_<?php echo $user->USER_ID; ?>"><?php echo $user->USER_NAME.'('.$user->DESIGNATION.')';?>&nbsp;&nbsp;</label>
																	<?php
																	}
																}
																else
																{
																	echo "<font color='#FF0004'>Users Not Found..!! Please Add Users.</font>";
																}
																?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
												<?php
											}
											?>
                                            <div id="moreDivId_<?php echo $indexCount;?>">
                                            </div>	
                                            <input type="hidden" value="<?php echo $indexCount;?>" name="addMore" id="addMore">
                                            <?php
										}
										else
										{
										?>
										<div class="row">
											<div class="colo-md-1 col-sm-1">
												<div class="form-group has-feedback">
													<label for="Objective">Order #</label>
                                                    <input type="text" maxlength="2" onKeyPress="return isNumberKey(event)" name="strOrder_1" id="strOrder_1" value="" class="form-control">
												</div>
											</div>
											<div class="colo-md-2 col-sm-2">
												<div class="form-group has-feedback">
													<label for="Objective">Role</label>
                                                    <select name="intRole_1" id="intRole_1" class="form-control" required>
                                                    	<option value="">Select</option>
                                                        <?php 
														if(ApexCount($roles)>0)
														{
															foreach($roles as $intRoleID=>$role)
															{
																?>
                                                                <option value="<?php echo $intRoleID; ?>" <?php if($intRoleID=='') echo 'selected'; ?>><?php echo $role; ?></option>
                                                                <?php
															}
														}
														?>
                                                    </select>
												</div>
											</div>
											<div class="colo-md-3 col-sm-3">
												<div class="form-group has-feedback">
													<label for="Objective">Department</label>
                                                    <select name="intDepartmentId_1" id="intDepartmentId_1" class="form-control" onChange="GetUsersByDepartment(this.value,'usersDiv1','1')" required>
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
											<div class="colo-md-6 col-sm-6" id="ShowUserDiv1" style="display:none">
												<div class="form-group has-feedback">
													<label for="Objective">Users<span style="color:#FF0000">*</span></label><br>
                                                    <div id="usersDiv1">
                                                    </div>
												</div>
											</div>
										</div>
                                        <div id="moreDivId_1">
                                        	
                                        </div>	
                                        <input type="hidden" value="1" name="addMore" id="addMore">
                                        <?php
										}
										?>
                                        
										<div class="row">
											<div class="colo-md-12 col-sm-12">
												<div class="form-group has-feedback" >
													<a class="btn btn-addmore btn-xs" onclick="javascript:getNextRow()"  
													title="Add More"><i class="fa fa-plus"></i></a>
													<a class="btn btn-remove btn-xs" onclick="javascript:removeNode()" title="Remove">
													<i class="fa fa-minus"></i></a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
						</aside>
					</div>
					<script src="../../js/func_ajax.js"></script>	
                    <script>
						function getNextRow()
						{
							
							var r = document.getElementById('addMore').value;
							var div_id = "moreDivId_"+r;
							callAjax(div_id, "../Ajax/AddMoreMatrixDiv.php", {
							params:"row="+r,
							meth:"get",
							async:true,
							errorfunc:"ajaxError()" }
							);
							
							document.getElementById('addMore').value = Number(r)+1;
						}
						function removeNode()
						{
							var r = document.getElementById('addMore').value;
							var a = Number(r)-1;
							var div_id = "moreDivId_"+a;
							document.getElementById(div_id).innerHTML = '';
							document.getElementById('addMore').value =Number(a);
						}
						function checkAtleastOne()
						{
							var arrData=document.getElementsByName('arrSoftwares[]');
							var IsProjectCheckAtleastOne='No';
							for(var i=0; i<arrData.length; i++)
							{
								if(arrData[i].checked==true)
								{
									IsProjectCheckAtleastOne='Yes';
								}
							}
							if(IsProjectCheckAtleastOne=='No')
							{
								alert ('Select at least one Software');
								return false;
							}	
						}
					
					
                        function CheckAvailabeMake(intHwTypeId)
                        {
                            console.log(intHwTypeId);
                            callAjax('makeDiv', "../Ajax/GetAvailableMakesForRelation", 
                            {
                                params:"intHwTypeId="+intHwTypeId,
                                meth:"get",
                                async:true,
                                startfunc:"s_function('makeDiv')",
                                endfunc:"e_function()",
                                errorfunc:"ajaxError()" 
                            }
                            );
                        }
                        function GetUsersByDepartment(intDeptId,divId,row)
                        {
							
                            console.log(intDeptId);
                            callAjax(divId, "../Ajax/GetUsersByDepartment.php", 
                            {
                                params:"intDeptId="+intDeptId+"&row="+row,
                                meth:"get",
                                async:true,
                                startfunc:"s_function('"+divId+"')",
                                endfunc:"e_function()",
                                errorfunc:"ajaxError()",
								success:document.getElementById('ShowUserDiv'+row).style.display='block'
                            }
                            );
                        }
						
                    </script>
                    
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
$pagetitle = $title." : Device Software Relation";
$pageMainContent = ob_get_contents();
ob_end_clean();
include('../MasterTemplatePage.php');
?>
