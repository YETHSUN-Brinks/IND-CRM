<?php
ob_start();
ini_set('display_errors',0);
include ('../Common.php');
require_once "../Config/inc_path.php";
require_once "../Includes/ConstantArray.php";
include ('../Includes/Functions.php');
require_once ('../../BL/SalesManager.php');
//echo '<pre>'; print_r($_SESSION); 

$objSalesManager = new SalesManager();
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
$arrSalesHome=$objSalesManager->GetSalesDBDetails($arrSrch);
//echo "<pre>";print_r($arrSalesHome);die;


$arrDivisonWise=$arrSalesHome[0];
$arrTodayFollow=$arrSalesHome[1];
$arrUpcomingFollow=$arrSalesHome[2];
$arrEnquiryType=$arrSalesHome[3];
$arrEnquiryFrom=$arrSalesHome[4];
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
                <!-- Content -->
            	<div class="row">
                   <!--Division Wise-->
                    <div class="colo-md-6 col-sm-6 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Today Follow Up</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" class="box-body table-responsive no-padding">
                                        	<div id="customscrollbar" style="height:350px;overflow:auto;">
                                                <table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
                                                    <tr class="table-heading">
                                                        <th width="5%">#</th>
                                                        <th>Name</th>
                                                        <th>Date</th>
                                                        <th>Time</th>
                                                        <th>Next Date</th>
                                                        <th>Next Time</th>
                                                  </tr>
                                                  <?php
                                                   // echo "<pre>";print_r($_SESSION); die;
                                                    $i=1;
                                                    if(ApexCount($arrTodoData['arrContract'])>0)
                                                    {
                                                        foreach($arrTodoData['arrContract'] as $strDivisionIdName=>$value)
                                                        {
                                                            ?>
                                                            <tr class="table-subHeading">
                                                                <th colspan="11" ><?php echo $strDivisionName; ?></th>
                                                            </tr>
                                                            <?php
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
                                        <h4><font color="#2a2a2a" size="2">Upcoming Follow Up</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" class="box-body table-responsive no-padding">
                                        	<div id="customscrollbar" style="height:350px;overflow:auto;">
                                                <table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
                                                    <tr class="table-heading">
                                                        <th width="5%">#</th>
                                                        <th>Name</th>
                                                        <th>Date</th>
                                                        <th>Time</th>
                                                        <th>Next Date</th>
                                                        <th>Next Time</th>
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
                                        <h4><font color="#2a2a2a" size="2">Division Wise Enquiry</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div class="box-body table-responsive no-padding">
                                            <div style="height:350px;">
                                                <?php
                                                $strDataArray="";
                                                $count=1;
                                                if(ApexCount($arrDivisonWise)>0)
                                                {
                                                    foreach($arrDivisonWise as $nature)
                                                    {
                                                        if($count==1)
                                                        {
                                                            $strDataArray.="['Division', 'Enquiry']";
                                                        }
                                                            
                                                        $strDataArray.=",['".$nature->DIVISION_NAME."',".$nature->TOT_ENQUIRY."]";
                                                        $count++;
                                                    }
                                                }
                                                else
                                                {
													$strDataArray.="['Division', 'Enquiry']";
                                                    $strDataArray.=",['',0]";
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
                                    <div class="box-body db-padding-5">
                                        <div class="box-body table-responsive no-padding">
                                            <div style="height:350px;">
                                                <?php
                                                $strDataArray="";
                                                $count=1;
                                                if(ApexCount($arrEnquiryType)>0)
                                                {
                                                    foreach($arrEnquiryType as $type)
                                                    {
                                                        if($count==1)
                                                        {
                                                            $strDataArray.="['Type', 'Count']";
                                                        }
                                                                                                                    
                                                        $strDataArray.=",['".$type->ENQUIRY_TYPE."', ".$type->TOT_ENQURY."]";
                                                        $count++;
                                                    }
                                                }
                                                else
                                                {
													$strDataArray.="['Type', 'Count']";
                                                    $strDataArray.=",['',0]";
                                                }
                                                //echo '<pre>'; print_r($arrAmtWise); die;
                                                ?>
                                                <script type="text/javascript">
                                                 google.charts.load('current', {'packages':['corechart']});
												  google.charts.setOnLoadCallback(drawChart);
											
												  function drawChart() {
											
													var data = google.visualization.arrayToDataTable([<?php echo $strDataArray;?>]);
											
													var options = {
													  title: ''
													};
											
													var chart = new google.visualization.PieChart(document.getElementById('chart_div_overall'));
											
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
                    <div class="colo-md-6 col-sm-6 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Division Wise Contract Value</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div class="box-body table-responsive no-padding">
                                            <div style="height:350px;">
                                                <?php
                                                $strDataArray="";
                                                $count=1;
                                                if(ApexCount($arrEnquiryFrom)>0)
                                                {
                                                    foreach($arrEnquiryFrom as $from)
                                                    {
                                                        if($count==1)
                                                        {
                                                            $strDataArray.="['Type', 'Count']";
                                                        }
                                                                                                                    
                                                        $strDataArray.=",['".$from->ENQUIRY_FROM."', ".$from->TOT_ENQURY."]";
                                                        $count++;
                                                    }
                                                }
                                                else
                                                {
													$strDataArray.="['Type', 'Count']";
                                                    $strDataArray.=",['',0]";
                                                }
                                                //echo '<pre>'; print_r($arrAmtWise); die;
                                                ?>
												<script type="text/javascript">
												  google.charts.load('current', {'packages':['bar']});
												  google.charts.setOnLoadCallback(drawChart);
											
												  function drawChart() {
													var data = google.visualization.arrayToDataTable([<?php echo $strDataArray; ?>]);
														
													var options = {
													  chart: {
														title: '',
														subtitle: '',
													  },
													  bars: 'vertical',
													  isStacked: true
													};
											
													var chart = new google.charts.Bar(document.getElementById('chart_div_overall_bar'));
											
													chart.draw(data, google.charts.Bar.convertOptions(options));
												  }
												</script>
                                                <div id="chart_div_overall_bar" style="width: auto; height: 320px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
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