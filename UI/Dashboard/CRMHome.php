<?php
ob_start();
ini_set('display_errors',0);
include ('../Common.php');
require_once "../Config/inc_path.php";
require_once "../Includes/ConstantArray.php";
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
//echo '<pre>'; print_r($_SESSION); 

$objUserManager = new UserManager();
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


$arrSrch=array('intUserId'=>$intUserId);
$arrCRMHome=$objUserManager->GetCRMHomeData($arrSrch);

$totDraft=$arrCRMHome[0]['Draft'];
$totUnderReview=$arrCRMHome[0]['Under-Review'];
$totApproved=$arrCRMHome[0]['Approved'];
$totRejected=$arrCRMHome[0]['Rejected'];


$arrLast6MonthData=$arrCRMHome[1];
$arrTodoData=$arrCRMHome[2];
$arrDivisions=$arrCRMHome[3];
$arrDivisionNatureWise=$arrCRMHome[4];
$arrDivisionAmtWise=$arrCRMHome[5];
$arrOverallWise=$arrCRMHome[6];

?>

<script src="../../js/3D_Donuts/amcharts.js"></script>
<script src="../../js/3D_Donuts/light.js"></script>
<script src="../../js/3D_Donuts/serial.js"></script>
<script src="../../js/3D_Donuts/pie.js"></script>
<link rel="stylesheet" href="../../css/tinystyle.css" />
<script src="../../js/jquery.min.js"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<link rel="stylesheet" href="../../css/tinystyle.css" />
<div class="content-wrapper">
<!-- Content Header (Page header) -->
	<section class="content">
        <div class="row">
            <!-- First Div -->
            <div class="colo-md-12 col-sm-12">
                <!-- Stats -->
                <div class="row">
                    <div class="colo-md-8 col-sm-8 db-padding-bottom-15">
                        <div class="statistics box">
                            <div class="box-body db-padding-5 db-margin-15">
                                <div class="row">
                                    <div class="colo-md-3 col-sm-3">
                                        <div class="db-statistics">
                                            <div class="row">
                                                <div class="colo-md-4 col-sm-4">
                                                    <div class="db-icon color-cyan">
                                                        <i class="fa-regular fa-clock fa-shake"></i>
                                                    </div>
                                                </div>
                                                <div class="colo-md-8 col-sm-8">
                                                    <div class="db-number">
                                                        <p class="db-card-title"><?php if($totDraft>0){ echo $totDraft;}else { echo '0';}?></p>
                                                        <p class="db-card-category">Draft</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="colo-md-3 col-sm-3">
                                        <div class="db-statistics">
                                            <div class="row">
                                                <div class="colo-md-4 col-sm-4">
                                                    <div class="db-icon color-peach">
                                                        <i class="fa-solid fa-hourglass-half fa-spin"></i>
                                                    </div>
                                                </div>
                                                <div class="colo-md-8 col-sm-8">
                                                    <div class="db-number">
                                                        <p class="db-card-title"><?php if($totUnderReview>0){ echo $totUnderReview ;}else { echo '0';}?></p>
                                                        <p class="db-card-category">Under-Review</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="colo-md-3 col-sm-3">
                                        <div class="db-statistics">
                                            <div class="row">
                                                <div class="colo-md-4 col-sm-4">
                                                    <div class="db-icon color-voilet">
                                                        <i class="fa-regular fa-circle-check fa-fade"></i>
                                                    </div>
                                                </div>
                                                <div class="colo-md-8 col-sm-8">
                                                    <div class="db-number">
                                                        <p class="db-card-title"><?php if($totApproved>0){ echo $totApproved ;}else { echo '0';}?></p>
                                                        <p class="db-card-category">Approved</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="colo-md-3 col-sm-3">
                                        <div class="db-statistics">
                                            <div class="row">
                                                <div class="colo-md-4 col-sm-4">
                                                    <div class="db-icon color-lime">
                                                        <i class="fa-solid fa-ban fa-shake"></i>
                                                    </div>
                                                </div>
                                                <div class="colo-md-8 col-sm-8">
                                                    <div class="db-number">
                                                        <p class="db-card-title"><?php if($totRejected>0){ echo $totRejected;}else { echo '0';}?></p>
                                                        <p class="db-card-category">Rejected</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="colo-md-4 col-sm-4 db-padding-bottom-4">
                        <div class="statistics box">
                            <div class="box-body db-padding-5 db-margin-5">
                                <div class="colo-md-12 col-sm-12 db-padding-bottom-5">
                                    <div class="db-profile">
                                        <div id="clockdate">
                                            <div class="clockdate-wrapper">
                                                <div id="clock"></div>
                                                <div id="date"></div>
                                            </div>
                                        </div>                                
                                    </div>	
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Stats End-->
                <!-- Content -->
            	<div class="row">
                   <!--Division Wise-->
                    <div class="colo-md-6 col-sm-6 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">To-Do</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" class="box-body table-responsive no-padding">
                                        	<div id="customscrollbar" style="height:350px;overflow:auto;">
                                                <table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
                                                    <tr class="table-heading">
                                                        <th width="5%">#</th>
                                                        <th>Nature</th>
                                                        <th>SUN</th>
                                                        <th>Company&nbsp;Details</th>
                                                        <th>Start&nbsp;-&nbsp;End</th>
                                                        <th>Days&nbsp;Left</th>
                                                        <th>Value</th>
                                                        <th>Margin</th>
                                                        <th>Type</th>
                                                        <th>Status</th>
                                                        <th width="10%">Action</th>
                                                  </tr>
                                                  <?php
                                                   // echo "<pre>";print_r($_SESSION); die;
                                                    $i=1;
                                                    if(ApexCount($arrTodoData['arrContract'])>0)
                                                    {
                                                        foreach($arrTodoData['arrContract'] as $strDivisionIdName=>$value)
                                                        {
                                                            list($intDivisionId,$strDivisionName)=explode('@_@',$strDivisionIdName);
                                                            ?>
                                                            <tr class="table-subHeading">
                                                                <th colspan="11" ><?php echo $strDivisionName; ?></th>
                                                            </tr>
                                                            <?php
                                                            foreach($value as $val)
                                                            {
                                                                ?>
                                                                <tr style="white-space:nowrap">
                                                                    <th><?php echo $i++;?></th>
                                                                    <th style="white-space:pre-wrap"><?php echo $val->NATURE_OF_CONTRACT_NAME;?></th>
                                                                    <th><?php echo $val->SUN_ACCOUNT_CODE;?></th>
                                                                    <th><span style="font-weight:700"><?php echo $val->COMPANY_NAME;?></span><br>
                                                                        <span style="font-weight:700">Person:</span> <?php echo $val->CONTACT_PERSON_NAME;?><br>
                                                                        <span style="font-weight:700">Email:</span> <?php echo $val->CONTACT_PERSON_EMAIL;?><br>
                                                                        <span style="font-weight:700">Phone:</span> <?php echo $val->CONTACT_PERSON_PHONE;?>
                                                                    </th>
                                                                    <th><?php echo $val->START_DATE;?><br><?php echo $val->END_DATE;?></th>
                                                                    <?php
                                                                    $dayleft=GetNoOfDaysbetweenDates($val->END_DATE,date('Y-m-d')); 
                                                                    ?>
                                                                    <th><span class="<?php if($dayleft>0 && $dayleft<120) echo "blink"; ?>"><?php if($dayleft>0) echo $dayleft;?> Days</span></th>
                                                                    <th><span style="font-weight:700">Per Annum:</span> <?php echo $val->VALUE_PER_ANUM;?><br>
                                                                        <span style="font-weight:700">Total:</span> <?php echo $val->TOTAL_CONTRACT_VALUE;?>
                                                                    </th>
                                                                    <th><?php echo $val->MARGIN;?></th>
                                                                    <th><?php echo $val->CONTRACT_TYPE;?></th>
                                                                    <th style="white-space:pre-wrap"><?php echo $val->STATUS; ?> <?php 
                                                                    
                                                                    if(ApexCount($arrTodoData['arrNextStep'])>0 && $val->STATUS=="Under-Review")
                                                                    {
                                                                        $nextStep=$arrTodoData['arrNextStep'][$val->CONTRACT_ID];
                                                                        //echo "<pre>";print_r($nextStep); die;
                                                                        if(!empty($nextStep))
                                                                        {
                                                                            echo ' in '.$nextStep->DEPT_NAME.' Department <br><span style="font-weight:700">Resp Per:</span> '.$nextStep->USER_NAME;
                                                                        }
                                                                    } 
                                                                    ?>
                                                                    </th>
                                                                    <th>
                                                                        <?php
                                                                        if($nextStep->USER_ID==$_SESSION['USER_ID'] || $_SESSION['IS_ADMIN']=='Yes')
                                                                        {
                                                                            if(($val->CREATED_BY==$_SESSION['USER_ID'] || $_SESSION['IS_ADMIN']=='Yes'  || $_SESSION['DEPARTMENT_ID']=='4') && ($val->STATUS=="Under-Review" || $val->STATUS=="Draft"))
                                                                            {
                                                                            ?>
                                                                                <a target="_blank" class="btn btn-info btn-sm" href="../CRM/Contract.php?urlstring=<?php echo EncryptURL('action=AddEdit&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS);?>" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                                                            <?php
                                                                            }
                                                                            
                                                                            if($val->STATUS=="Under-Review")
                                                                            {
                                                                            ?>
                                                                                <a target="_blank" class="btn btn-info btn-sm" href="../CRM/Contract.php?urlstring=<?php echo EncryptURL('action=AddEditReviewApprove&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS.'&intNextContractMatrixId='.$nextStep->CONTRACT_MATRIX_ID);?>" title="Review"><i class="fa-regular fa-eye"></i></a>
                                                                            <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <a target="_blank" class="btn btn-info btn-sm" href="../CRM/Contract.php?urlstring=<?php echo EncryptURL('action=History&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS);?>" title="History"><i class="fa-solid fa-clock-rotate-left"></i></a>
                                                                    </th>
                                                                </tr>	
                                                            <?php
                                                            }
                                                        }
                                                    }
													else
													{
														?>
                                                        <tr>
                                                        	<td colspan="11" style="color:#FF0004">No Data Found..!!</td>
                                                        </tr>
                                                        <?php
													}
                                                  ?>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
                    <div class="colo-md-6 col-sm-6 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Contract Expiring in last 6 months</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" class="box-body table-responsive no-padding">
                                        	<div id="customscrollbar" style="height:350px;overflow:auto;">
                                                <table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
                                                    <tr class="table-heading">
                                                        <th width="5%">#</th>
                                                        <th>Nature</th>
                                                        <th>SUN</th>
                                                        <th>Company&nbsp;Details</th>
                                                        <th>Start&nbsp;-&nbsp;End</th>
                                                        <th>Days&nbsp;Left</th>
                                                        <th>Value</th>
                                                        <th>Margin</th>
                                                        <th>Type</th>
                                                        <th>Status</th>
                                                        <th width="10%">Action</th>
                                                  </tr>
                                                  <?php
                                                   // echo "<pre>";print_r($_SESSION); die;
                                                    $i=1;
                                                    if(ApexCount($arrLast6MonthData)>0)
                                                    {
                                                        foreach($arrLast6MonthData as $strDivisionIdName=>$value)
                                                        {
                                                            list($intDivisionId,$strDivisionName)=explode('@_@',$strDivisionIdName);
                                                            ?>
                                                            <tr class="table-subHeading">
                                                                <th colspan="11" ><?php echo $strDivisionName; ?></th>
                                                            </tr>
                                                            <?php
                                                            foreach($value as $val)
                                                            {
                                                                ?>
                                                                <tr style="white-space:nowrap">
                                                                    <th><?php echo $i++;?></th>
                                                                    <th style="white-space:pre-wrap"><?php echo $val->NATURE_OF_CONTRACT_NAME;?></th>
                                                                    <th><?php echo $val->SUN_ACCOUNT_CODE;?></th>
                                                                    <th><span style="font-weight:700"><?php echo $val->COMPANY_NAME;?></span><br>
                                                                        <span style="font-weight:700">Person:</span> <?php echo $val->CONTACT_PERSON_NAME;?><br>
                                                                        <span style="font-weight:700">Email:</span> <?php echo $val->CONTACT_PERSON_EMAIL;?><br>
                                                                        <span style="font-weight:700">Phone:</span> <?php echo $val->CONTACT_PERSON_PHONE;?>
                                                                    </th>
                                                                    <th><?php echo $val->START_DATE;?><br><?php echo $val->END_DATE;?></th>
                                                                    <?php
                                                                    $dayleft=GetNoOfDaysbetweenDates($val->END_DATE,date('Y-m-d')); 
                                                                    ?>
                                                                    <th><span class="<?php if($dayleft>0 && $dayleft<120) echo "blink"; ?>"><?php if($dayleft>0) echo $dayleft;?> Days</span></th>
                                                                    <th><span style="font-weight:700">Per Annum:</span> <?php echo $val->VALUE_PER_ANUM;?><br>
                                                                        <span style="font-weight:700">Total:</span> <?php echo $val->TOTAL_CONTRACT_VALUE;?>
                                                                    </th>
                                                                    <th><?php echo $val->MARGIN;?></th>
                                                                    <th><?php echo $val->CONTRACT_TYPE;?></th>
                                                                    <th style="white-space:pre-wrap"><?php echo $val->STATUS; ?></th>
                                                                    <th>
                                                                        <a class="btn btn-info btn-sm" target="_blank" href="../CRM/Contract.php?urlstring=<?php echo EncryptURL('action=History&intContractId='.$val->CONTRACT_ID.'&intDivisionId='.$val->DIVISION.'&intNatureOfContractId='.$val->NATURE_OF_CONTRACT.'&strContractFor='.$val->TYPE.'&strStatus='.$val->STATUS);?>" title="History"><i class="fa-solid fa-clock-rotate-left"></i></a>
                                                                    </th>
                                                                </tr>	
                                                            <?php
                                                            }
                                                        }
                                                    }
													else
													{
														?>
                                                        <tr>
                                                        	<td colspan="11" style="color:#FF0004">No Data Found..!!</td>
                                                        </tr>
                                                        <?php
													}
                                                  ?>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
                </div>
                <div class="row">
                    <div class="colo-md-6 col-sm-6 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Division Wise Status</font></h4>
                                    </div>
                                    <span class="display-heading-right">
                                        <a class="btn btn-info btn-sm" target="_blank" href="../CRM/ViewDetails.php?urlstring=<?php echo EncryptURL('action=View&flag=Status'); ?>"  title="Add"><i class="fa-solid fa-eye"></i> More</a>
                                    </span>
                                    <div class="box-body db-padding-5">
                                        <div class="box-body table-responsive no-padding">
                                            <div style="height:350px;">
                                                <?php
                                                $arrNatureWise=$arrOverallWise['Division'];
                                                $strDataArray="";
                                                $count=1;
                                                if(ApexCount($arrNatureWise)>0)
                                                {
                                                    foreach($arrNatureWise as $nature)
                                                    {
                                                        if($count==1)
                                                        {
                                                            $strDataArray.="['Nature', 'Draft','Under-Review', 'Approved', 'Rejected']";
                                                        }
                                                        
                                                        $TOT_DRAFT=$nature->TOT_DRAFT;
                                                        $TOT_UR=$nature->TOT_UR;
                                                        $TOT_APPROVE=$nature->TOT_APPROVE;
                                                        $TOT_REJECT=$nature->TOT_REJECT;
                                                            
                                                            
                                                        $strDataArray.=",['".$nature->NAME."', ".$TOT_DRAFT.",".$TOT_UR.", ".$TOT_APPROVE.", ".$TOT_REJECT."]";
                                                        $count++;
                                                    }
                                                }
                                                else
                                                {
                                                    $strDataArray.="['Nature', 'Draft','Under-Review', 'Approved', 'Rejected']";
                                                    $strDataArray.=",['',0,0,0,0]";
                                                }
                                                //echo '<pre>'; print_r($arrDivisionNatureWise); die;
                                                ?>
                                                <script type="text/javascript">
                                                google.charts.load("current", {packages:["corechart"]});
                                                google.charts.setOnLoadCallback(drawChart);
                                                function drawChart() {
                                                  var data = google.visualization.arrayToDataTable([<?php echo $strDataArray; ?>]);
                                                  
                                                  var options = {
                                                    width: '100%',
                                                    bars: 'vertical',
                                                    height: '100%',
                                                    legend: { position: 'top', maxLines: 10 },
                                                    bar: { groupWidth: '65%' },
                                                    isStacked: true,
													hAxis: {
														minValue: 0,
											        },
                                                    vAxis:{
                                                    textStyle: {
                                                      fontSize: 8,
                                                      bold: true,
                                                      italic: false,
                                                    }
                                                    }
                                                  };
                                                  var chart = new google.visualization.BarChart(document.getElementById("barchart_values_overall"));
												  
                                                  chart.draw(data, options);
                                              }
                                              </script>
                                                <div id="barchart_values_overall" style="width: auto; height: 320px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
                    <div class="colo-md-6 col-sm-6 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Division Wise Contract Value</font></h4>
                                    </div>
                                    <span class="display-heading-right">
                                        <a class="btn btn-info btn-sm" target="_blank" href="../CRM/ViewDetails.php?urlstring=<?php echo EncryptURL('action=View&flag=Value'); ?>"  title="Add"><i class="fa-solid fa-eye"></i> More</a>
                                    </span>
                                    <div class="box-body db-padding-5">
                                        <div class="box-body table-responsive no-padding">
                                            <div style="height:350px;">
                                                <?php
                                                $arrAmtWise=$arrOverallWise['Amt'];
                                                $strDataArray="";
                                                $count=1;
                                                if(ApexCount($arrAmtWise)>0)
                                                {
                                                    foreach($arrAmtWise as $amt)
                                                    {
                                                        if($count==1)
                                                        {
                                                            $strDataArray.="['Nature', 'Value Per Annum','Total Contract Value']";
                                                        }
                                                        
                                                        $VALUE_PER_ANUM=$amt->VALUE_PER_ANUM;
                                                        $TOTAL_CONTRACT_VALUE=$amt->TOTAL_CONTRACT_VALUE;
                                                            
                                                        $strDataArray.=",['".$amt->NAME."', ".$VALUE_PER_ANUM.",".$TOTAL_CONTRACT_VALUE."]";
                                                        $count++;
                                                    }
                                                }
                                                else
                                                {
                                                    $strDataArray.="['Nature', 'Value Per Annum','Total Contract Value']";
                                                    $strDataArray.=",['',0,0]";
                                                }
                                                //echo '<pre>'; print_r($arrAmtWise); die;
                                                ?>
                                                <script type="text/javascript">
                                                  google.charts.load('current', {'packages':['corechart']});
                                                  google.charts.setOnLoadCallback(drawChart);
                                            
                                                  function drawChart() {
                                                    var data = google.visualization.arrayToDataTable([<?php echo $strDataArray; ?>]);
                                            
                                                    var options = {
                                                      title:'',
                                                      legend: { position: 'top'},
                                                      hAxis:{
                                                        textStyle: {
                                                          fontSize: 8,
                                                          bold: true,
                                                          italic: false,
                                                        }
                                                      }
                                                    };
                                            
                                                    var chart = new google.visualization.AreaChart(document.getElementById('chart_div_overall'));
                                                    chart.draw(data, options);
                                                  }
                                                </script>
                                                <div id="chart_div_overall" style="width: auto; height: 320px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
                </div>
            	<div class="row">
                   <!--Division Wise-->
                    <?php
					if(ApexCount($arrDivisions)>0)
					{
						foreach($arrDivisions as $division)
						{
						?>
                        <div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                            <aside class="db-info-block">
                              <section class="db-info-title">
                                    <div>
                                        <div class="db-box-title">						
                                            <h4><font color="#2a2a2a" size="2"><?php echo $division->NAME; ?></font></h4>
                                        </div>
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="colo-md-6 col-sm-6">
                                                    <aside class="">
                                                      <section class="db-info-title">
                                                            <div>
                                                                <div class="db-box-title">						
                                                                    <h4><font color="#2a2a2a" size="2">Nature Wise Status</font></h4>
                                                                </div>
                                                                <span class="display-heading-right">
                                                                    <a class="btn btn-info btn-sm" target="_blank" href="../CRM/ViewDetails.php?urlstring=<?php echo EncryptURL('action=View&flag=Status&intDivisionId='.$division->DIVISION_ID); ?>"  title="Add"><i class="fa-solid fa-eye"></i> More</a>
                                                                </span>
                                                                <div class="box-body db-padding-5">
                                                                    <div class="box-body table-responsive no-padding">
                                                                        <div style="height:350px;">
                                                                        	<?php
																			$arrNatureWise=$arrDivisionNatureWise[$division->DIVISION_ID."@_@".$division->NAME];
																			$strDataArray="";
																			$count=1;
																			if(ApexCount($arrNatureWise)>0)
																			{
																				foreach($arrNatureWise as $nature)
																				{
																					if($count==1)
																					{
																						$strDataArray.="['Nature', 'Draft','Under-Review', 'Approved', 'Rejected']";
																					}
																					
																					$TOT_DRAFT=$nature->TOT_DRAFT;
																					$TOT_UR=$nature->TOT_UR;
																					$TOT_APPROVE=$nature->TOT_APPROVE;
																					$TOT_REJECT=$nature->TOT_REJECT;
																						
																						
																					$strDataArray.=",['".$nature->NAME."', ".$TOT_DRAFT.",".$TOT_UR.", ".$TOT_APPROVE.", ".$TOT_REJECT."]";
																					$count++;
																				}
																			}
																			else
																			{
																				$strDataArray.="['Nature', 'Draft','Under-Review', 'Approved', 'Rejected']";
																				$strDataArray.=",['',0,0,0,0]";
																			}
																			//echo '<pre>'; print_r($arrDivisionNatureWise); die;
																			?>
                                                                            <script type="text/javascript">
                                                                            google.charts.load("current", {packages:["corechart"]});
                                                                            google.charts.setOnLoadCallback(drawChart);
                                                                            function drawChart() {
                                                                              var data = google.visualization.arrayToDataTable([<?php echo $strDataArray; ?>]);
                                                                              
                                                                              var options = {
                                                                                width: '100%',
																				bars: 'vertical',
                                                                                height: '100%',
                                                                                legend: { position: 'top', maxLines: 10 },
                                                                                bar: { groupWidth: '65%' },
                                                                                isStacked: true,
																				vAxis:{
																				textStyle: {
																				  fontSize: 8,
																				  bold: true,
																				  italic: false,
																				}
																				}
                                                                              };
                                                                              var chart = new google.visualization.BarChart(document.getElementById("barchart_values_<?php echo $division->DIVISION_ID; ?>"));
                                                                              chart.draw(data, options);
                                                                          }
                                                                          </script>
                                                                            <div id="barchart_values_<?php echo $division->DIVISION_ID; ?>" style="width: auto; height: 320px;"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </section>
                                                    </aside>
                                                </div>
                                                <div class="colo-md-6 col-sm-6">
                                                    <aside class="">
                                                      <section class="db-info-title">
                                                            <div>
                                                                <div class="db-box-title">						
                                                                    <h4><font color="#2a2a2a" size="2">Nature Wise Contract Value</font></h4>
                                                                </div>
                                                                <span class="display-heading-right">
                                                                    <a class="btn btn-info btn-sm" target="_blank" href="../CRM/ViewDetails.php?urlstring=<?php echo EncryptURL('action=View&flag=Value&intDivisionId='.$division->DIVISION_ID); ?>"  title="Add"><i class="fa-solid fa-eye"></i> More</a>
                                                                </span>
                                                                <div class="box-body db-padding-5">
                                                                    <div class="box-body table-responsive no-padding">
                                                                        <div style="height:350px;">
                                                                        	<?php
																			$arrAmtWise=$arrDivisionAmtWise[$division->DIVISION_ID."@_@".$division->NAME];
																			$strDataArray="";
																			$count=1;
																			if(ApexCount($arrAmtWise)>0)
																			{
																				foreach($arrAmtWise as $amt)
																				{
																					if($count==1)
																					{
																						$strDataArray.="['Nature', 'Value Per Annum','Total Contract Value']";
																					}
																					
																					$VALUE_PER_ANUM=$amt->VALUE_PER_ANUM;
																					$TOTAL_CONTRACT_VALUE=$amt->TOTAL_CONTRACT_VALUE;
																						
																					$strDataArray.=",['".$amt->NAME."', ".$VALUE_PER_ANUM.",".$TOTAL_CONTRACT_VALUE."]";
																					$count++;
																				}
																			}
																			else
																			{
																				$strDataArray.="['Nature', 'Value Per Annum','Total Contract Value']";
																				$strDataArray.=",['',0,0]";
																			}
																			//echo '<pre>'; print_r($arrAmtWise); die;
																			?>
                                                                            <script type="text/javascript">
                                                                              google.charts.load('current', {'packages':['corechart']});
                                                                              google.charts.setOnLoadCallback(drawChart);
                                                                        
                                                                              function drawChart() {
                                                                                var data = google.visualization.arrayToDataTable([<?php echo $strDataArray; ?>]);
                                                                        
                                                                                var options = {
                                                                                  title:'',
																				  legend: { position: 'top'},
																				  hAxis:{
																					textStyle: {
																					  fontSize: 8,
																					  bold: true,
																					  italic: false,
																					}
																				  }
                                                                                };
                                                                        
                                                                                var chart = new google.visualization.AreaChart(document.getElementById('chart_div_<?php echo $division->DIVISION_ID; ?>'));
                                                                                chart.draw(data, options);
                                                                              }
                                                                            </script>
                                                                            <div id="chart_div_<?php echo $division->DIVISION_ID; ?>" style="width: auto; height: 320px;"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </section>
                                                    </aside>
                                                </div>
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
                <!-- Content End-->
            </div>
            <!-- First Div End-->
        </div>
	</section>
</div>
<script src="../../js/jquery.min.js"></script> 
<script type="text/javascript">
$(document).ready(function(){

  $(".db-tabs-new li a").click(function(e){
     e.preventDefault();
  });

  $(".db-tabs-new li").click(function(){
     var tabid = $(this).find("a").attr("href");
     $(".db-tabs div.db-tab-panel").removeClass("active");
     $(".db-tab-panel").hide();
     $(tabid).show();
     $(this).addClass("active");
  });
  
  $(".db-tabs-new a").click(function(){
     $(".db-tabs-new a").removeClass("active");
     $(this).addClass("active");
  });

});
</script>
<script type="text/javascript">
function startTime() 
{
    var today = new Date();
    var hr = today.getHours();
    var min = today.getMinutes();
    var sec = today.getSeconds();
    ap = (hr < 12) ? "<span>AM</span>" : "<span>PM</span>";
    hr = (hr == 0) ? 12 : hr;
    hr = (hr > 12) ? hr - 12 : hr;
    //Add a zero in front of numbers<10
    hr = checkTime(hr);
    min = checkTime(min);
    sec = checkTime(sec);
    document.getElementById("clock").innerHTML = hr + ":" + min + ":" + sec + " " + ap;
    
    var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    var days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    var curWeekDay = days[today.getDay()];
    var curDay = today.getDate();
    var curMonth = months[today.getMonth()];
    var curYear = today.getFullYear();
    var date = curWeekDay+", "+curDay+" "+curMonth+" "+curYear;
    document.getElementById("date").innerHTML = date;
    
    var time = setTimeout(function(){ startTime() }, 500);
	
	var refreshTime=Number(min+'.'+sec);
	
	if((refreshTime)%5==0 && (document.getElementById('refresh') && document.getElementById('refresh').checked==true))
	{
		window.location.reload();
	}
}
function checkTime(i) {
    if (i < 10) {
        i = "0" + i;
    }
    return i;
}
startTime();
</script>
<?php
//echo '<pre>'; print_r($arrDasboardData); 
$pageMainContent = ob_get_contents();
ob_end_clean();
$pagetitle = $title." : Legal Home";
include('../MasterTemplatePage.php');
?>