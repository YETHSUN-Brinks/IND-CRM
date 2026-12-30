<?php
ob_start();
ini_set('display_errors',0);
include ('../Includes/Functions.php');
include_once('../Common.php');
include ('../Config/inc_path.php');
include ('../Includes/ConstantArray.php');
include_once("../../BL/MasterManager.php");
require_once ('../../BL/UserManager.php');
require_once ('../../BL/CRMManager.php');

// Contract Matrix Status 0=>Pending , 1=>Completed, 2=>Approved, 3=>Rejected

$objUserManager = new UserManager();
$objMasterManager=new MasterManager();
$objCRMManager=new CRMManager();

$pageName="Contract";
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

$arrSerch=array();
$arrMasterData=	$objMasterManager->GetUserDataBySearch($arrSerch);

if($action=='')
{
	$arrSrchCont=array('intContractId'=>$intContractId,'intUserId'=>$intUserId,'strContractType'=>'Customer','flag'=>'Details');
	$arrContData=$objCRMManager->GetContractDetailsBySearch($arrSrchCont);
}
//echo '<pre>'; print_r($paramArray);die;
switch($action)
{

	case "View":
	$flag=(isset($_POST['flag']))? $_POST['flag'] : $paramArray['flag'];
	$intDivisionId=(isset($_POST['intDivisionId']))? $_POST['intDivisionId'] : $paramArray['intDivisionId'];

	$arrSrchCont=array('flag'=>$flag,'intDivisionId'=>$intDivisionId);
	$arrContData=$objCRMManager->GetContractDBMoreDetails($arrSrchCont);
	//echo '<pre>'; print_r($arrContData);die;
	$action='';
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
			<li class="breadcrumb-item"><a href="#"> CRM</a></li>
			<li class="breadcrumb-item active">Add/Edit Contract</li>
		  </ol>
	</section>
	<section class="content-header">
		<?php
		if($flag=='Status')
		{
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">DIVISION WISE STATUS</font></h4>
								</div>
								<span class="display-heading-right">
									<a title="Export" onclick="tableToExcel('ExportExcelData', 'ListMake')" id="dlink"><img src="../../images/excel.png" width="30" height="30" /></a>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Division</th>
												<th>Draft</th>
												<th>Under-Review</th>
												<th>Approved</th>
												<th>Rejected</th>
												<th>Total</th>
                                              </tr>
                                              <?php
                                               // echo "<pre>";print_r($_SESSION); die;
                                                $i=1;
                                                if(ApexCount($arrContData)>0)
                                                {
													$gTOT_DRAFT=0;
													$gTOT_UR=0;
													$gTOT_APPROVE=0;
													$gTOT_REJECT=0;
													$gTOT_Overall=0;
                                                    foreach($arrContData as $val)
                                                    {
                                                        ?>
                                                        <tr style="white-space:nowrap">
                                                            <th><?php echo $i++;?></th>
                                                            <th style="white-space:pre-wrap"><?php echo $val->NAME;?></th>
                                                            <th><?php echo $val->TOT_DRAFT;?></th>
                                                            <th><?php echo $val->TOT_UR;?></th>
                                                            <th><?php echo $val->TOT_APPROVE;?></th>
                                                            <th><?php echo $val->TOT_REJECT;?></th>
                                                            <th><?php echo ($val->TOT_DRAFT+$val->TOT_UR+$val->TOT_APPROVE+$val->TOT_REJECT);?></th>
                                                        </tr>	
														<?php
														$gTOT_DRAFT+=$val->TOT_DRAFT;
														$gTOT_UR+=$val->TOT_UR;
														$gTOT_APPROVE+=$val->TOT_APPROVE;
														$gTOT_REJECT+=$val->TOT_REJECT;
														$gTOT_Overall+=($val->TOT_DRAFT+$val->TOT_UR+$val->TOT_APPROVE+$val->TOT_REJECT);
                                                    }
													?>
                                                    <tr class="table-subHeading">
                                                        <th colspan="2">Grand Total</th>
                                                        <th><?php echo $gTOT_DRAFT;?></th>
                                                        <th><?php echo $gTOT_UR;?></th>
                                                        <th><?php echo $gTOT_APPROVE;?></th>
                                                        <th><?php echo $gTOT_REJECT;?></th>
                                                        <th><?php echo $gTOT_Overall;?></th>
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
		// echo '<pre>'; print_r($arrMasterData);
		}
		elseif($flag=='Value')
		{
		?>
			<div class="row">
				<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
					<aside class="db-info-block">
					  <section class="db-info-title">
							<div style="min-height:400px;">
								<div class="db-box-title">						
									<h4><font color="#2a2a2a" size="3">DIVISION WISE CONTRACT VALUE</font></h4>
								</div>
								<span class="display-heading-right">
									<a title="Export" onclick="tableToExcel('ExportExcelData', 'ListMake')" id="dlink"><img src="../../images/excel.png" width="30" height="30" /></a>
								</span>
								<div class="box-body db-padding-5">
									<div class="box-body table-responsive no-padding">
										<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
											<tr class="table-heading">
												<th width="5%">#</th>
												<th>Division</th>
												<th>Value Per Annaum</th>
												<th>Total Contract Value</th>
                                              </tr>
                                              <?php
                                               // echo "<pre>";print_r($_SESSION); die;
                                                $i=1;
                                                if(ApexCount($arrContData)>0)
                                                {
													$gVALUE_PER_ANUM=0;
													$gTOTAL_CONTRACT_VALUE=0;
                                                    foreach($arrContData as $val)
                                                    {
                                                        ?>
                                                        <tr style="white-space:nowrap">
                                                            <th><?php echo $i++;?></th>
                                                            <th style="white-space:pre-wrap"><?php echo $val->NAME;?></th>
                                                            <th><?php echo $val->VALUE_PER_ANUM;?></th>
                                                            <th><?php echo $val->TOTAL_CONTRACT_VALUE;?></th>
                                                        </tr>	
														<?php
														$gVALUE_PER_ANUM+=$val->VALUE_PER_ANUM;
														$gTOTAL_CONTRACT_VALUE+=$val->TOTAL_CONTRACT_VALUE;
                                                    }
													?>
                                                    <tr class="table-subHeading">
                                                        <th colspan="2">Grand Total</th>
                                                        <th><?php echo $gVALUE_PER_ANUM;?></th>
                                                        <th><?php echo $gTOTAL_CONTRACT_VALUE;?></th>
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
		// echo '<pre>'; print_r($arrMasterData);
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
