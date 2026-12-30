<?php
ob_start();
ini_set('display_errors','0');

include ('../Common.php');
require_once "../Config/inc_path.php";
require_once "../Includes/ConstantArray.php";
include ('../Includes/Functions.php');
require_once ('../../BL/UserManager.php');
require_once ('../../BL/InsLegalManager.php');
$objInsLegalManager=new InsLegalManager();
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
$arrLegalHome=$objInsLegalManager->GetLegalHomeData($arrSrch);


$TOTAL_CASE=$arrLegalHome[0][0]->TOTAL_CASE;
$TOTAL_COURT=$arrLegalHome[1][0]->TOTAL_COURT;
$TOTAL_ADVOCATE=$arrLegalHome[2][0]->TOTAL_ADVOCATE;
$TOTAL_PARTY=$arrLegalHome[3][0]->TOTAL_PARTY;
$arrStatusWiseCases=$arrLegalHome[4];


$arrCasePartyTypeWise=$arrLegalHome[5];
$arrCaseLocationWise=$arrLegalHome[6]; 
$arrCaseAdvocateWise=$arrLegalHome[7]; 
$arrCaseCourtWise=$arrLegalHome[8]; 

$arrHearingPartyTypeWise=$arrLegalHome[9];
$arrHearingLocationWise=$arrLegalHome[10];
$arrHearingAdvocateWise=$arrLegalHome[11];
$arrHearingCourtWise=$arrLegalHome[12];

$arrHearingDateWise=$arrLegalHome[13];

$dateWiseHearing=array();
if(ApexCount($arrHearingDateWise)>0)
{
	foreach($arrHearingDateWise as $vals)
	{
		$dateWiseHearing[$vals->LEGAL_CASE_NEXT_HEARING_DATE]=$vals->DAY_WISE_HEARING;
	}

}


$Active=0;
$InActive=0;
$won=0;
$lost=0;
$onHold=0;
if(ApexCount($arrStatusWiseCases)>0)
{
	foreach($arrStatusWiseCases as $vales)
	{
		if($vales->STATUS=='Active' && $vales->TOTAL_CASE_STATUS_WISE>0)
			$Active=$vales->TOTAL_CASE_STATUS_WISE;
		if($vales->STATUS=='In-Active' && $vales->TOTAL_CASE_STATUS_WISE>0)
			$InActive=$vales->TOTAL_CASE_STATUS_WISE;	
		if($vales->STATUS=='Won' && $vales->TOTAL_CASE_STATUS_WISE>0)
			$won=$vales->TOTAL_CASE_STATUS_WISE;	
		if($vales->STATUS=='Lost' && $vales->TOTAL_CASE_STATUS_WISE>0)
			$lost=$vales->TOTAL_CASE_STATUS_WISE;	
		if($vales->STATUS=='On-Hold' && $vales->TOTAL_CASE_STATUS_WISE>0)
			$onHold=$vales->TOTAL_CASE_STATUS_WISE;	
	}
}



//echo '<pre>'; print_r($arrLegalHome);die; 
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
															<i class='fa fa-tasks'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($TOTAL_CASE>0){ echo $TOTAL_CASE;}else { echo '0';}?></p>
															<p class="db-card-category">Total Case</p>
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
															<i class='fa fa-contao'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($TOTAL_COURT>0){ echo $TOTAL_COURT ;}else { echo '0';}?></p>
															<p class="db-card-category">Court</p>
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
															<i class='fa fa-users'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($TOTAL_ADVOCATE>0){ echo $TOTAL_ADVOCATE ;}else { echo '0';}?></p>
															<p class="db-card-category">Advocate</p>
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
															<i class='fa fa-gavel'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($TOTAL_PARTY>0){ echo $TOTAL_PARTY;}else { echo '0';}?></p>
															<p class="db-card-category">Legal Parties</p>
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
															<i class='fa fa-check-circle'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($Active>0){ echo $Active;}else { echo '0';}?></p>
															<p class="db-card-category">Active Case</p>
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
															<i class='fa fa-crop'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($InActive>0){ echo $InActive ;}else { echo '0';}?></p>
															<p class="db-card-category">In-Active Case</p>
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
															<i class='fa fa-trophy'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($won>0){ echo $won ;}else { echo '0';}?></p>
															<p class="db-card-category">Won Case</p>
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
															<i class='fa fa-lastfm'></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($lost>0){ echo $lost;}else { echo '0';}?></p>
															<p class="db-card-category">Lost Case</p>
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
                            <div class="box-body  db-margin-5" style="padding: 1.1rem">
                                <div class="colo-md-12 col-sm-12 db-padding-bottom-5">
									
											<div class="db-statistics">
												<div class="row">
													<div class="colo-md-4 col-sm-4">
														<div class="db-icon color-peach">
															<i class="fa fa-snowflake-o" aria-hidden="true"></i>
														</div>
													</div>
													<div class="colo-md-8 col-sm-8">
														<div class="db-number">
															<p class="db-card-title"><?php if($onHold>0){ echo $onHold;}else { echo '0';}?></p>
															<p class="db-card-category">OnHold Case</p>
														</div>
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
                   <!--Party Wise-->
                    <div class="colo-md-8 col-sm-8 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Case Party Type Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div style="height:300px;">
											
									<?php
										$flag=false;
										$strCasePartyTypeWise='';
										if(ApexCount($arrCasePartyTypeWise) >0)
										{
											$flag=true;
											foreach($arrCasePartyTypeWise as $val)
											{
												$PARTY_TYPE='NA';
												if($val->PARTY_TYPE!='')
													$PARTY_TYPE=$val->PARTY_TYPE;
													
												$TOTAL_CASE_PARTY_TYPE_WISE=0;
												if($val->TOTAL_CASE_PARTY_TYPE_WISE>0)
													$TOTAL_CASE_PARTY_TYPE_WISE=$val->TOTAL_CASE_PARTY_TYPE_WISE;	
											
											   $strCasePartyTypeWise.="{'PARTY TYPE':'".$PARTY_TYPE."','CASE':".$TOTAL_CASE_PARTY_TYPE_WISE."},";
				
											}
										}
										$strCasePartyTypeWise=rtrim($strCasePartyTypeWise,",");
										?>
										<script>
										var chart = AmCharts.makeChart("strCasePartyTypeWise", {
										"theme": "none",
										"type": "serial",
										
										"dataProvider": [<?php echo $strCasePartyTypeWise;?>],
										"startDuration": 1,
										"graphs": [{
											"balloonText": "[[category]] (CASE): <b>[[value]]</b>",
											"fillAlphas": 0.9,
											"lineAlpha": 0.2,
											"title": "CASE",
											"type": "column",
											"valueField": "CASE"
										}],
										"plotAreaFillAlphas": 0.1,
										"depth2D": 20,
										"angle": 45,
										"categoryField": "PARTY TYPE",
										"categoryAxis": {
											"gridPosition": "start",
											"labelRotation": 30
										},
										"export": {
											"enabled": true
										 }
									});
									jQuery('.chart-input').off().on('input change',function() {
									  var property	= jQuery(this).data('property');
									  var target		= chart;
									  chart.startDuration = 0;
									
									  if ( property == 'topRadius') {
										target = chart.graphs[0];
											if ( this.value == 0 ) {
											  this.value = undefined;
											}
									  }
									
									  target[property] = this.value;
									  chart.validateNow();
									});
									</script>
							
										<?php
										if($flag==true)
										{
										?>
										  <div id="strCasePartyTypeWise" style="height:100%; width:100%; color:#FF0000; font-weight:bold; text-align:center; vertical-align:middle"></div>									<?php
										}
										else
										{
										?>
										  <div id="strCasePartyTypeWise1" style="height:100%; width:100%; color:#FF0000;"><p style="line-height:240px;font-weight:bold; text-align:center; margin-right:130px;" id="nodata1">No Data Found</p></div>	
										<?php
										}
										?>
													
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
					
					<div class="colo-md-4 col-sm-4 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Hearing Party Type Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" style="height:300px;overflow:auto;">
												<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
													<tr class="table-heading">
														<th width="5%">#</th>
														<th >Party Type</th>
														<th>Count</th>
													</tr>
													<?php
													if(ApexCount($arrHearingPartyTypeWise)>0)
													{
														$i=1;
														foreach($arrHearingPartyTypeWise as $partyVal)
														{
															//echo '<pre>'; print_r($vale);
															?>
																<tr >
																	<td width="5%"><?php echo $i++;?></td>
																	<td ><?php echo $partyVal->PARTY_TYPE; ?></td>
																	<td ><?php echo $partyVal->TOTAL_HEARING_PARTY_TYPE_WISE; ?></td>
																</tr>
															<?php
															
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
	
					<!--Location Wise-->
                    <div class="colo-md-8 col-sm-8 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Case Location Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div style="height:300px;">
										  	
									<?php
										$flag=false;
										$strCaseLocationWise='';
										if(ApexCount($arrCaseLocationWise) >0)
										{
										
											$flag=true;
											foreach($arrCaseLocationWise as $val)
											{
												$INDIVIDUAL_DISTRICT='NA';
												if($val->INDIVIDUAL_DISTRICT!='')
													$INDIVIDUAL_DISTRICT=$val->INDIVIDUAL_DISTRICT;
													
												$TOTAL_CASE_LOCATION_WISE=0;
												if($val->TOTAL_CASE_LOCATION_WISE>0)
													$TOTAL_CASE_LOCATION_WISE=$val->TOTAL_CASE_LOCATION_WISE;	
											
											   $strCaseLocationWise.="{'LOCATION':'".$INDIVIDUAL_DISTRICT."','CASE':".$TOTAL_CASE_LOCATION_WISE."},";
				
											}
										}
										$strCaseLocationWise=rtrim($strCaseLocationWise,",");
										?>
										<script>
										var chart = AmCharts.makeChart("strCaseLocationWise", {
										"theme": "none",
										"type": "serial",
										
										"dataProvider": [<?php echo $strCaseLocationWise;?>],
										"startDuration": 1,
										"graphs": [{
											"balloonText": "[[category]] (CASE): <b>[[value]]</b>",
											"fillAlphas": 0.9,
											"lineAlpha": 0.2,
											"title": "CASE",
											"type": "column",
											"valueField": "CASE"
										}],
										"plotAreaFillAlphas": 0.1,
										"depth2D": 20,
										"angle": 45,
										"categoryField": "LOCATION",
										"categoryAxis": {
											"gridPosition": "start",
											"labelRotation": 30
										},
										"export": {
											"enabled": true
										 }
									});
									jQuery('.chart-input').off().on('input change',function() {
									  var property	= jQuery(this).data('property');
									  var target		= chart;
									  chart.startDuration = 0;
									
									  if ( property == 'topRadius') {
										target = chart.graphs[0];
											if ( this.value == 0 ) {
											  this.value = undefined;
											}
									  }
									
									  target[property] = this.value;
									  chart.validateNow();
									});
									</script>
							
										<?php
										if($flag==true)
										{
										?>
										  <div id="strCaseLocationWise" style="height:100%; width:100%; color:#FF0000; font-weight:bold; text-align:center; vertical-align:middle"></div>									<?php
										}
										else
										{
										?>
										  <div id="strCaseLocationWise1" style="height:100%; width:100%; color:#FF0000;"><p style="line-height:240px;font-weight:bold; text-align:center; margin-right:130px;" id="nodata1">No Data Found</p></div>	
										<?php
										}
										?>
													
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
					
					<div class="colo-md-4 col-sm-4 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Hearing Location Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" style="height:300px;overflow:auto;">
												<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
													<tr class="table-heading">
														<th width="5%">#</th>
														<th >Location</th>
														<th>Count</th>
													</tr>
													<?php
													if(ApexCount($arrHearingLocationWise)>0)
													{
														$i=1;
														foreach($arrHearingLocationWise as $locVal)
														{
															//echo '<pre>'; print_r($vale);
															$INDIVIDUAL_DISTRICT='NA';
															if($locVal->INDIVIDUAL_DISTRICT!='')
																$INDIVIDUAL_DISTRICT=$locVal->INDIVIDUAL_DISTRICT;
																
															$TOTAL_HEARING_LOCATION_WISE=0;
															if($locVal->TOTAL_HEARING_LOCATION_WISE>0)
																$TOTAL_HEARING_LOCATION_WISE=$locVal->TOTAL_HEARING_LOCATION_WISE;	
												
															?>
																<tr >
																	<td width="5%"><?php echo $i++;?></td>
																	<td ><?php echo $INDIVIDUAL_DISTRICT; ?></td>
																	<td ><?php echo $TOTAL_HEARING_LOCATION_WISE; ?></td>
																</tr>
															<?php
															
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
					
					<!--Advoacte Wise-->
					
					 
					<div class="colo-md-8 col-sm-8 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Case Advocate Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div style="height:300px;">
										  	
									<?php
										$flag=false;
										$strCaseAdvocateWise='';
										if(ApexCount($arrCaseAdvocateWise) >0)
										{
										
											$flag=true;
											foreach($arrCaseAdvocateWise as $val)
											{
												$ADVOCATE_NAME='NA';
												if($val->ADVOCATE_NAME!='')
													$ADVOCATE_NAME=$val->ADVOCATE_NAME;
													
												$TOTAL_CASE_ADVOCATE_WISE=0;
												if($val->TOTAL_CASE_ADVOCATE_WISE>0)
													$TOTAL_CASE_ADVOCATE_WISE=$val->TOTAL_CASE_ADVOCATE_WISE;	
											
											   $strCaseAdvocateWise.="{'ADVOCATE':'".$ADVOCATE_NAME."','CASE':".$TOTAL_CASE_ADVOCATE_WISE."},";
				
											}
										}
										$strCaseAdvocateWise=rtrim($strCaseAdvocateWise,",");
										?>
										<script>
										var chart = AmCharts.makeChart("strCaseAdvocateWise", {
										"theme": "none",
										"type": "serial",
										
										"dataProvider": [<?php echo $strCaseAdvocateWise;?>],
										"startDuration": 1,
										"graphs": [{
											"balloonText": "[[category]] (CASE): <b>[[value]]</b>",
											"fillAlphas": 0.9,
											"lineAlpha": 0.2,
											"title": "CASE",
											"type": "column",
											"valueField": "CASE"
										}],
										"plotAreaFillAlphas": 0.1,
										"depth2D": 20,
										"angle": 45,
										"categoryField": "ADVOCATE",
										"categoryAxis": {
											"gridPosition": "start",
											"labelRotation": 30
										},
										"export": {
											"enabled": true
										 }
									});
									jQuery('.chart-input').off().on('input change',function() {
									  var property	= jQuery(this).data('property');
									  var target		= chart;
									  chart.startDuration = 0;
									
									  if ( property == 'topRadius') {
										target = chart.graphs[0];
											if ( this.value == 0 ) {
											  this.value = undefined;
											}
									  }
									
									  target[property] = this.value;
									  chart.validateNow();
									});
									</script>
							
										<?php
										if($flag==true)
										{
										?>
										  <div id="strCaseAdvocateWise" style="height:100%; width:100%; color:#FF0000; font-weight:bold; text-align:center; vertical-align:middle"></div>									<?php
										}
										else
										{
										?>
										  <div id="strCaseAdvocateWise1" style="height:100%; width:100%; color:#FF0000;"><p style="line-height:240px;font-weight:bold; text-align:center; margin-right:130px;" id="nodata1">No Data Found</p></div>	
										<?php
										}
										?>
													
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
					
					<div class="colo-md-4 col-sm-4 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Hearing Advocate Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" style="height:300px;overflow:auto;">
												<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
													<tr class="table-heading">
														<th width="5%">#</th>
														<th >Advocate</th>
														<th>Count</th>
													</tr>
													<?php
													//echo '<pre>'; print_r($arrHearingAdvocateWise);
													if(ApexCount($arrHearingAdvocateWise)>0)
													{
														$i=1;
														foreach($arrHearingAdvocateWise as $advVal)
														{
															//echo '<pre>'; print_r($vale);
															$ADVOCATE_NAME='NA';
															if($advVal->ADVOCATE_NAME!='')
																$ADVOCATE_NAME=$advVal->ADVOCATE_NAME;
																
															$TOTAL_HEARING_ADVOCATE_WISE=0;
															if($advVal->TOTAL_HEARING_ADVOCATE_WISE>0)
																$TOTAL_HEARING_ADVOCATE_WISE=$advVal->TOTAL_HEARING_ADVOCATE_WISE;	
												 
															?>
																<tr >
																	<td width="5%"><?php echo $i++;?></td>
																	<td ><?php echo $ADVOCATE_NAME; ?></td>
																	<td><?php echo $TOTAL_HEARING_ADVOCATE_WISE; ?></td>
																</tr>
															<?php
															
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
					
					
					<!--Court Wise-->
					
					  
					<div class="colo-md-8 col-sm-8 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Case Court Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div style="height:300px;">
										  	
									<?php
										$flag=false;
										$strCaseCourtWise='';
										if(ApexCount($arrCaseCourtWise) >0)
										{
										
											$flag=true;
											foreach($arrCaseCourtWise as $val)
											{
												$COURT_NAME='NA';
												if($val->COURT_NAME!='')
													$COURT_NAME=$val->COURT_NAME;
													
												$TOTAL_CASE_COURT_WISE=0;
												if($val->TOTAL_CASE_COURT_WISE>0)
													$TOTAL_CASE_COURT_WISE=$val->TOTAL_CASE_COURT_WISE;	
											
											   $strCaseCourtWise.="{'COURT NAME':'".$COURT_NAME."','CASE':".$TOTAL_CASE_COURT_WISE."},";
				
				
				
											}
										}
										$strCaseCourtWise=rtrim($strCaseCourtWise,",");
										?>
										<script>
										var chart = AmCharts.makeChart("strCaseCourtWise", {
										"theme": "none",
										"type": "serial",
										
										"dataProvider": [<?php echo $strCaseCourtWise;?>],
										"startDuration": 1,
										"graphs": [{
											"balloonText": "[[category]] (CASE): <b>[[value]]</b>",
											"fillAlphas": 0.9,
											"lineAlpha": 0.2,
											"title": "CASE",
											"type": "column",
											"valueField": "CASE"
										}],
										"plotAreaFillAlphas": 0.1,
										"depth2D": 20,
										"angle": 45,
										"categoryField": "COURT NAME",
										"categoryAxis": {
											"gridPosition": "start",
											"labelRotation": 30
										},
										"export": {
											"enabled": true
										 }
									});
									jQuery('.chart-input').off().on('input change',function() {
									  var property	= jQuery(this).data('property');
									  var target		= chart;
									  chart.startDuration = 0;
									
									  if ( property == 'topRadius') {
										target = chart.graphs[0];
											if ( this.value == 0 ) {
											  this.value = undefined;
											}
									  }
									
									  target[property] = this.value;
									  chart.validateNow();
									});
									</script>
							
										<?php
										if($flag==true)
										{
										?>
										  <div id="strCaseCourtWise" style="height:100%; width:100%; color:#FF0000; font-weight:bold; text-align:center; vertical-align:middle"></div>									<?php
										}
										else
										{
										?>
										  <div id="strCaseCourtWise1" style="height:100%; width:100%; color:#FF0000;"><p style="line-height:240px;font-weight:bold; text-align:center; margin-right:130px;" id="nodata1">No Data Found</p></div>	
										<?php
										}
										?>
													
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </aside>
                    </div>
					
					<div class="colo-md-4 col-sm-4 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Hearing Court Wise</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div id="customscrollbar" style="height:300px;overflow:auto;">
												<table width="100%" cellspacing="0" cellpadding="0" class="table table-hover table-bordered">	
													<tr class="table-heading">
														<th width="5%">#</th>
														<th >Court</th>
														<th>Count</th>
													</tr>
													<?php
													if(ApexCount($arrHearingCourtWise)>0)
													{
														$i=1;
														foreach($arrHearingCourtWise as $courtVal)
														{
															//echo '<pre>'; print_r($vale);
															$COURT_NAME='NA';
															if($courtVal->COURT_NAME!='')
																$COURT_NAME=$courtVal->COURT_NAME;
																
															$TOTAL_HEARING_COURT_WISE=0;
															if($courtVal->TOTAL_HEARING_COURT_WISE>0)
																$TOTAL_HEARING_COURT_WISE=$courtVal->TOTAL_HEARING_COURT_WISE;	
												 
															?>
																<tr >
																	<td width="5%"><?php echo $i++;?></td>
																	<td ><?php echo $COURT_NAME; ?></td>
																	<td ><?php echo $TOTAL_HEARING_ADVOCATE_WISE; ?></td>
																</tr>
															<?php
															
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
					
					<?php
					//echo '<pre>'; print_r($dateWiseHearing);
					// Get the current date
					$date = getdate();
					
					// Get the value of day, month, year
					$mday = $date['mday'];
					$mon = $date['mon'];
					$wday = $date['wday'];
					$month = $date['month'];
					$year = $date['year'];
					
					?>
					
					<div class="colo-md-12 col-sm-12 db-padding-bottom-25">
                        <aside class="db-info-block">
                          <section class="db-info-title">
                                <div>
                                    <div class="db-box-title">						
                                        <h4><font color="#2a2a2a" size="2">Date Wise Hearing ( <?php echo("<th colspan='7' align='center'>$month $year</th>"); ?>)</font></h4>
                                    </div>
                                    <div class="box-body db-padding-5">
                                        <div style="height:260px;">
											<table border='0' style="width:100%" >
											<?php 
											
											
											
											$dayCount = $wday;
											$day = $mday;
											
											while($day > 0) {
												$days[$day--] = $dayCount--;
												if($dayCount < 0)
													$dayCount = 6;
											}
											
											$dayCount = $wday;
											$day = $mday;
											
											if(checkdate($mon,31,$year))
												$lastDay = 31;
											elseif(checkdate($mon,30,$year))
												$lastDay = 30;
											elseif(checkdate($mon,29,$year))
												$lastDay = 29;
											elseif(checkdate($mon,28,$year))
												$lastDay = 28;
											
											while($day <= $lastDay) {
												$days[$day++] = $dayCount++;
												if($dayCount > 6)
													$dayCount = 0;
											}	
											
											// Days to highlight
											$day_to_highlight = array(8, 9, 10, 11, 12, 22,23,24,25,26);
											
											echo("<tr>");
											
											echo("</tr>");
											echo("<tr>");
												echo("<td class='red bg-yellow'>Sun</td>");
												echo("<td class='bg-yellow'>Mon</td>");
												echo("<td class='bg-yellow'>Tue</td>");
												echo("<td class='bg-yellow'>Wed</td>");
												echo("<td class='bg-yellow'>Thu</td>");
												echo("<td class='bg-yellow'>Fri</td>");
												echo("<td class='bg-yellow'>Sat</td>");
											echo("</tr>");
											
											$startDay = 0;
											$d = $days[1];
											
											echo("<tr>");
											while($startDay < $d) {
												echo("<td></td>");
												$startDay++;
											}
											
											for ($d=1;$d<=$lastDay;$d++) {
												if (in_array( $d, $day_to_highlight))
													$bg = "bg-green";
												else
													$bg = "bg-white";
												// Highlights the current day	
												
												
												$da=$d;
												
												if($da<10)
													$da='0'.$d;
												
												 $date=date('Y').'-'.date('m').'-'.$da;  
												
												$dayCount=0;
												
												$dayCount=$dateWiseHearing[$date];
												
												if($dayCount=='')
													$dayCount=0;
												
												$statusDy='';
												if($dayCount>0)
													$statusDy='<span  style="color:red;font-size:10px;font-weight:700;">&nbsp;('.$dayCount.')</span>';
												
												if($d == $mday)
													echo("<td class='bg-blue'><a href='#' title='Detail of day'>$d ".$statusDy."</a></td>");
												else 
													echo("<td class='$bg'><a href='#' title='Detail of day'>$d ".$statusDy."</a></td>");
												
											
												$startDay++;
												if($startDay > 6 && $d < $lastDay){
													$startDay = 0;
													echo("</tr>");
													echo("<tr>");
												}
											}
											echo("</tr>");
											?>
											</table>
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
<style type="text/css">
	table  {
		border:1px solid #aaa;
		border-collapse:collapse;
		background-color:#fff;
		font-family: Verdana;
		font-size:12px;
	}
	
	th {
		background-color:#777;
		color:#fff;
		height:32px;
	}
	
	td {
		border:1px solid #ccc;
		height:32px;
		width:32px;
		text-align:center;
	}
	
	td.red {
		color:red;
	}
	
	td.bg-yellow {
		/*background-color:#ffffe0;*/
		background: linear-gradient(0deg, rgb(1 63 117) 0%, rgb(3 76 139) 21%,rgb(2 109 201) 94%);
	}
	
	td.bg-orange {
		background-color:#ffa500;
	}
	
	td.bg-green {
		background-color:#90ee90;
	}
	
	td.bg-white {
		background-color:#fff;
	}
	
	td.bg-blue {
		background-color:#add8e6;
	}
	
	a {
		color: #333;
		text-decoration:none;
		
	}
</style>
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