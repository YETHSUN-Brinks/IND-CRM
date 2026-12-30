<?php

$set = "";
if(isset($_SESSION) && isset($_SESSION['TIME_ZONE']))
{
	//echo $_SESSION['TIME_ZONE'];
	$set = date_default_timezone_set(trim($_SESSION['TIME_ZONE']));
}
else
{
	$set = date_default_timezone_set('Asia/Kolkata');
}


//$encryptionKey = "ADAS*@$!2011";
function Convert($str,$ky='') 
{
	if($ky=='')
		return $str;
	$ky=str_replace(chr(32),'',$ky);
	if(strlen($ky)<8)
		exit('key error');
	$kl=strlen($ky)<32?strlen($ky):32;
	$k=array();
	
	for($i=0;$i<$kl;$i++)
	{
		$k[$i]=ord($ky[$i])&0x1F;
	}
	$j=0;
	for($i=0;$i<strlen($str);$i++)
	{
		$e=ord($str[$i]);
		
		$str[$i]=$e&0xE0?chr($e^$k[$j]):chr($e);
		$j++;$j=$j==$kl?0:$j;
	}
	return $str;
}
function AcademicMonthDisplaysSingle($startMonth,$endMonth)
{
	$academicMonthArray = array();
	for($mo1 = $startMonth; $mo1 <= 12; $mo1++)
	{
		$academicMonthArray[]=$mo1;
	}
	for($mo2 = 1; $mo2 <= $endMonth; $mo2++)
	{
		$academicMonthArray[]=$mo2;
	}
	return $academicMonthArray;
}

function EncryptURLss($plainText)
{        
	  // return base64_encode(Convert($plainText, "ADAS*@$!2011"));
	   return strtr(base64_encode(addslashes(gzcompress(serialize($plainText),9))), '+/=', '-_,');
	   
}
function DecryptURLss($encryptedString)
{
	   // return Convert(base64_decode($encryptedString), "ADAS*@$!2011");
	   
	   return unserialize(gzuncompress(stripslashes(base64_decode(strtr($encryptedString, '-_,', '+/=')))));
}
 
function EncryptURL($plainText)
{
	$pass=$plainText;
	$mykey = 'kjUGGtBIgQn878gfq5naEQGdeWkTYlvg';
	$first_key = base64_decode($mykey);
	$method = "aes-256-cbc";   
	$iv_length = openssl_cipher_iv_length($method);
	$iv = openssl_random_pseudo_bytes($iv_length);
	$first_encrypted = openssl_encrypt($pass,$method,$first_key, OPENSSL_RAW_DATA ,$iv);  
	$cryptedpass = base64_encode($iv."VRIDHEE".$first_encrypted);   
	return strtr($cryptedpass, '+/=', '-_,');   
}
function DecryptURL($encryptedString)
{
	$enpass=strtr($encryptedString, '-_,', '+/=');
	$mykey = 'kjUGGtBIgQn878gfq5naEQGdeWkTYlvg';
	$first_key = base64_decode($mykey);
	$mix = base64_decode($enpass);
	list($iv,$first_encrypted)=explode("VRIDHEE",$mix);
	$method = "aes-256-cbc";   
	$decryptedpass = openssl_decrypt($first_encrypted,$method,$first_key,OPENSSL_RAW_DATA,$iv);
	return rtrim($decryptedpass);
}
 
function isEmail($email) {
 if(eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email)) {
	  return true;
 } else {
	  return false;
 }
}

function CalculateTimeDiff($t1,$t2)
{
	$a1 = explode(":",$t1);
	$a2 = explode(":",$t2);
	$time1 = (((int)$a1[0]*60*60)+((int)$a1[1]*60)+((int)$a1[2]));
	$time2 = (((int)$a2[0]*60*60)+((int)$a2[1]*60)+((int)$a2[2]));
	$diff = abs($time1-$time2);
	$hours = floor($diff/(60*60));
	$mins = floor(($diff-($hours*60*60))/(60));
	$secs = floor(($diff-(($hours*60*60)+($mins*60))));
	$result = $hours.":".$mins.":".$secs;
	//$result = $hours." Hours, ".$mins." minutes";
	return $result;
}

function CalculateTimeAdd($t1,$t2)
{
	$a1 = explode(":",$t1);
	$a2 = explode(":",$t2);
	$time1 = (($a1[0]*60*60)+($a1[1]*60)+($a1[2]));
	$time2 = (($a2[0]*60*60)+($a2[1]*60)+($a2[2]));
	$add = abs($time1+$time2);
	$hours = floor($add/(60*60));
	$mins = floor(($add-($hours*60*60))/(60));
	$secs = floor(($add-(($hours*60*60)+($mins*60))));
	$result = $hours.":".$mins;
	return $result;
}

function GetNoOfDaysbetweenDates($toDate, $fromDate)
{
	return (((strtotime($toDate) - strtotime($fromDate) ) / (60 * 60 * 24)) + 1);
}

function calculateAverageTime($t,$p)
{
	$add = abs($t / $p);
	$hours = floor($add/(60));
	$mins = round(($add-($hours*60))/(60));
	//$secs = floor(($add-(($hours*60*60)+($mins*60))));
	$result = $hours.":".$mins;

	return $result;
}

function calculateAverageTimeClock($t,$p)
{
	$a1 = explode(":",$t);
	$time1 = (($a1[0]*60*60)+($a1[1]*60)+($a1[2]));
	$add = abs($time1 / $p);
	$hours = floor($add/(60*60));
	$mins = floor(($add-($hours*60*60))/(60));
	$secs = floor(($add-(($hours*60*60)+($mins*60))));
	$result = $hours.":".$mins;

	return $result;
}

function encode($str)
{
  for($i=0; $i<11;$i++)
  {
    $str=strrev(base64_encode($str)); //apply base64 first and then reverse the string
  }
  return $str;
}

//function to decrypt the string
function decode($str)
{
  for($i=0; $i<11;$i++)
  {
    $str=base64_decode(strrev($str)); //apply base64 first and then reverse the string}
  }
  return $str;
}

function GetNoOfDaysInMonth($month, $year)
{
   return $month == 2 ? ($year % 4 ? 28 : ($year % 100 ? 29 : ($year %400 ? 28 : 29))) : (($month - 1) % 7 % 2 ? 30 : 31);
}

function GetPermissions($moduleId)
{
	$URL = $_SERVER['PHP_SELF'];
	$folders = explode('/', $URL);
	$CURRENT_URL = $folders[count($folders) - 1] ;

	$arrPerms = ($_SESSION["_PERMISSIONS_"][$moduleId]);
	$PagePerm = array();
	if(is_array($arrPerms))
	{
		foreach($arrPerms as $objPerm)
		{
			$menuLink = $objPerm["ADAS_ERP_MODULE_MENU_LINK_URL"];
			list($folder, $url) = explode('/', $menuLink);
			if($url == $CURRENT_URL)
			{
				$PagePerm[$objPerm["BUTTON_NAME"]] =  $objPerm["ADAS_ERP_BUTTONS_ID"];
			}
		}
	}
	else
	{
		echo 'Permission Denied.';
		exit();
	}
	return $PagePerm;
}

function calculateAge($birthday)// this function will return age in year
{
    list($year,$month,$day) = explode("-",$birthday);
    $year_diff  = date("Y") - $year;
    $month_diff = date("m") - $month;
    $day_diff   = date("d") - $day;
    if ($day_diff < 0 || $month_diff < 0)
      $year_diff--;
    return $year_diff;     
}	
//function to convert number to words. eg 1560 to One Thousane Five Hundred Sixty .........DEBA 27May2010
function convert_number($number) 
{ 
    if (($number < 0) || ($number > 999999999)) 
    { 
    	throw new Exception("Number is out of range");
    } 

    $Gn = floor($number / 1000000);  /* Millions (giga) */ 
    $number -= $Gn * 1000000; 
    $kn = floor($number / 1000);     /* Thousands (kilo) */ 
    $number -= $kn * 1000; 
    $Hn = floor($number / 100);      /* Hundreds (hecto) */ 
    $number -= $Hn * 100; 
    $Dn = floor($number / 10);       /* Tens (deca) */ 
    $n = $number % 10;               /* Ones */ 
    $res = ""; 
    if ($Gn) 
    { 
        $res .= convert_number($Gn) . " Million"; 
    } 

    if ($kn) 
    { 
        $res .= (empty($res) ? "" : " ") . 
            convert_number($kn) . " Thousand"; 
    } 

    if ($Hn) 
    { 
        $res .= (empty($res) ? "" : " ") . 
            convert_number($Hn) . " Hundred"; 
    } 
    $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", 
        "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", 
        "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", 
        "Nineteen"); 
    $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", 
        "Seventy", "Eigthy", "Ninety"); 

    if ($Dn || $n) 
    { 
        if (!empty($res)) 
        { 
            $res .= " and "; 
        } 

        if ($Dn < 2) 
        { 
            $res .= $ones[$Dn * 10 + $n]; 
        } 
        else 
        { 
            $res .= $tens[$Dn]; 

            if ($n) 
            { 
                $res .= " " . $ones[$n]; 
            } 
        } 
    } 

    if (empty($res)) 
    { 
        $res = "zero"; 
    } 

    return $res; 
} 

function checkWeeklyOff($dateOfMonth,$weekDayArray)
{  

	//echo "<pre>";print_r($dateOfMonth);
	//echo "<pre>";print_r($weekDayArray);
	
	$dayNumber  = date('N',strtotime($dateOfMonth));
	if(!empty($weekDayArray))
	{
		
		if(array_key_exists($dayNumber,$weekDayArray))
		{
			$nonWorkingDayStr[]=$weekDayArray[$dayNumber][0];
			//echo "<pre>";print_r($nonWorkingDayStr);
			$weekNumber = getWeekOfTheMonth1($dateOfMonth);
			//echo "<pre>";print_r($weekNumber);
			if(is_array($nonWorkingDayStr[0]))
			{
				if(in_array($weekNumber,$nonWorkingDayStr[0]))
				return true; 
			}
		}
	}
	return false;
}

function getWeekOfTheMonth($dateOfMonth)
{
	$d = date('j',strtotime($dateOfMonth));
	$w = date('w',strtotime($dateOfMonth))+1; //add 1 because date returns value between 0 to 6

	$dt = (floor($d % 7)!=0)? floor($d % 7) : 7;
	$k = (($w-$dt) > 0) ?  $w-$dt : 7+ ($w-$dt);
	
	$W = ceil(($d + $k)/7);
	
	return $W ;
}

function getWeekOfTheMonth1($dateOfMonth)
{
	list($year,$month,$day) = explode("-",$dateOfMonth);
	$startDateOfMonth = $year.'-'.$month.'-01';
	
	$dayNumberWeekArray = array();
	$firstDayOfFirstDate = date('w',strtotime($startDateOfMonth));//1 (for Monday) through 7 (for Sunday)
	
	$weekNumber = 1;
	for($d=1;$d<=$day;$d++)
	{
		if($d<10)
			$d = '0'.$d;
	
		$dateIndex = $year.'-'.$month.'-'.$d;
		if($firstDayOfFirstDate < 7)
		{
			$dayNumberWeekArray[$dateIndex] = $weekNumber;
			$firstDayOfFirstDate++;
		}
		else
		{
			$weekNumber++;
			$firstDayOfFirstDate = 1;
			$dayNumberWeekArray[$dateIndex] = $weekNumber;
		}
	}
	
	return $dayNumberWeekArray[$dateOfMonth];
}

function GetHeadValueByFormula($formula,$salHeadAmountDetail)// this function will return a function expression as string in which head will be replace by head value
{
	foreach($salHeadAmountDetail as $head => $headAmount)
	{
		$formula = preg_replace('/\b'.$head.'\b/', $headAmount, $formula);
	}
	
	return $formula;
}

function numberToRoman($num) 
{
	 // Make sure that we only use the integer portion of the value
	 $n = intval($num);
	 $result = '';
	 // Declare a lookup array that we will use to traverse the number:
	 $lookup = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400,
	 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40,
	 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
	 foreach ($lookup as $roman => $value) 
	 {
		 // Determine the number of matches
		 $matches = intval($n / $value);
		 // Store that many characters
		 $result .= str_repeat($roman, $matches);
		 // Substract that from the number
		 $n = $n % $value;
	 }
	 // The Roman numeral should be built, return it
	 return $result;
}

function http_post_lite($url, $data, $headers=null) {

$data = http_build_query($data);
$opts = array('http' => array('method' => 'POST', 'content' => $data));

if($headers) {
$opts['http']['header'] = $headers;
}
$st = stream_context_create($opts);
//$fp = fopen($url, 'rb', false, $st);

if(!$fp) {
return false;
}
return stream_get_contents($fp);
}

function drawGraph($val) 
{
	require_once ('../User/piegraph/jpgraph.php');
	require_once ('../User/piegraph/jpgraph_pie.php');
	
	$data = array(60,40);
	//$data = explode("_",$val);
	
	$graph = new PieGraph(500,200);
	$graph->SetShadow();
	$graph->title->Set("A simple Pie plot");
	
	$p1 = new PiePlot($data);
	$graph->Add($p1);
	$graph->Stroke();
}

function getLeaveModeMonthArray($leaveMode,$leaveStartMonth)//  this function will return an array acording to leave mode
{
	$monthsInKey = 12/$leaveMode;
	$allMonthArray = array();
	
	for($x=0; $x<$leaveMode; $x++)
	{
		$mArray = array();
		$c = 0;
		if(!in_array(12,$allMonthArray))
		{
			for($m = trim($leaveStartMonth,'0'); $m <= 12; $m++)
			{
				if(!in_array($m,$allMonthArray))
				{
					if($c < $monthsInKey)
					{
						$mArray[] = $m;
						$allMonthArray[] = $m;
						$c++;
					}
					else
					{
						$c=0;
						break;
					}
				}
			}
		}
		if(in_array(12,$allMonthArray))
		{
			for($m = 1; $m < trim($leaveStartMonth,'0'); $m++)
			{
				if(!in_array($m,$allMonthArray))
				{
					if($c < $monthsInKey)
					{
						$mArray[] = $m;
						$allMonthArray[] = $m;
						$c++;
					}
					else
					{
						$c=0;
						break;
					}
				}
			}
		}
		$LeaveModeMonthArray[] = $mArray;
	}
	return $LeaveModeMonthArray;
}

function SMSMerge($template_data, $data)
{
	foreach($data as $templateVariable => $variableValue)
	{
		$template_data = str_replace($templateVariable, $variableValue, $template_data);
	}	
	return $template_data;
}	
function excelReport($body, $filename)
{	
	header('Content-Type: application/force-download');
	header("Content-type: application/vnd.ms-excel"); 
	header("Content-Disposition: attachment; filename=".$filename);
	header('Content-Transfer-Encoding: binary');
	header("Pragma: no-cache");
	header("Expires: 0");
	print $body;
}

function calculateDaysBetweenDates($startDate,$endDate)// this function will return age in year
{
    $start_ts = strtotime($startDate);
	$end_ts = strtotime($endDate);
	$diff = $end_ts - $start_ts;
	
	$days = round($diff / 86400);
    return $days;     
}
function DateInWords($date)// this function will return date in words
{
   $d=date('j',strtotime($date));
   $m=date('F',strtotime($date));
   $y=date('Y',strtotime($date));
   
   $words=convert_number($d).' '.$m.' '.str_replace(' and','',convert_number($y));
    return $words;     
}
function exportIntoExcel($data, $headerNames, $filename, $type="", $grandTotal="")
{
	$head = "<table border=1><tr><td colspan='". count($headerNames) ."'  align='center'  bgcolor='#ABA7BA'> <strong>". 
				substr($filename, 0, (strlen($filename)-4)). " &nbsp;Report" ."</strong></td></tr><tr>";
	foreach ($headerNames as $headerName)
	{
		$head = $head."<td align=\"left\" bgcolor='#D18274'> <strong>".$headerName."</strong></td>";
	}
	
	$head = $head."</tr>";

	$dataList="<tr>";

	if(is_array($data))
	{
		$bgcolor = 0;
		foreach($data as $value)
		{
			$bgcolor = '#CCCCCC';
			if($bgcolor % 2 ==0)
				$bgcolor = '';
				
			if(is_array($value) && !empty($value))
			{
				foreach($value as $dataValue)
				{
					$dataList = $dataList."<td align=\"left\" bgcolor='".$bgcolor."'>". $dataValue."</td>"; 
				}
				$dataList = $dataList. "</tr>"; 
			}	
			$value=array();
			$bgcolor++;
		}
	}
	if($type == 1)
	{
		$dataList=$dataList."<tr><td style='text-align:right' colspan='".(count($headerNames)-1)."'><strong>Grand Total : </strong></td><td style='text-align:left'><strong>".$grandTotal."</strong></td></tr>";
	}
	$dataList=$dataList."</table>";
	header("Content-type: application/vnd.ms-excel"); 
	header("Content-Disposition: attachment; filename=".$filename);
	header("Pragma: no-cache");
	header("Expires: 0");
	print $head.$dataList;
}

function exportIntoExcelSinglePage($dataList, $filename)// in this function we send complete page data in htme formate
{
	$dataList = str_replace('border="0"', 'border="1"', $dataList);
	header("Content-type: application/vnd.ms-excel"); 
	header("Content-Disposition: attachment; filename=".$filename);
	header("Pragma: no-cache");
	header("Expires: 0");
	print $dataList;
}
///------------------------------------------This function display the amount in indain standart formate -----------------------------------------------------------------------------
function moneyFormatIndia($num)
{
	$explrestunits = "" ;
	if(strlen($num)>3){
	$lastthree = substr($num, strlen($num)-3, strlen($num));
	$restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
	$restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
	$expunit = str_split($restunits, 2);
		for($i=0; $i<sizeof($expunit); $i++){
		// creates each of the 2's group and adds a comma to the end
			if($i==0)
			{
				$explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
			}else{
				$explrestunits .= $expunit[$i].",";
			}
		}
			$thecash = $explrestunits.$lastthree;
		} else {
		$thecash = $num;
		}
	return $thecash; // writes the final format where $currency is the currency symbol.
}
function random_strings($length_of_string) 
{ 
  
    $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'; 
    return substr(str_shuffle($str_result),0, $length_of_string); 
}
function random_passwords($length_of_string) 
{ 
  
    $str_result = '!@!@0123456789!@ABCDEFGHIJKLMNOPQRSTUVWXYZ!@!@abcdefghijklmnopqrstuvwxyz!@!@'; 
    return substr(str_shuffle($str_result),0, $length_of_string); 
}

function AcademicMonthDisplay($startMonth,$year)
{
	$academicMonthArray = array();
	for($mo1 = $startMonth; $mo1 <= 12; $mo1++)
	{
		if($mo1 < 10)
		$mo1 = $mo1;
		$academicMonthArray[]=$mo1."-".$year;
	}
	for($mo2 = 1; $mo2 < $startMonth; $mo2++)
	{
		if($mo2 < 10)
		$mo2 = $mo2;
		$academicMonthArray[]=$mo2."-".($year+1);
	}
	return $academicMonthArray;
}

///get datea array between two date
function getDatesFromRange($start, $end, $format = 'Y-m-d') {
    $array = array();
    $interval = new DateInterval('P1D');

    $realEnd = new DateTime($end);
    $realEnd->add($interval);

    $period = new DatePeriod(new DateTime($start), $interval, $realEnd);

    foreach($period as $date) { 
        $array[] = $date->format($format); 
    }

    return $array;
}

function getMinutes($time){
$time = explode(':', $time);
return ($time[0]*60) + ($time[1]);
}

function GetWeekDaysCountByDay($dayNo,$month,$year)
{
	$days=0;
	$total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
	for($i=1;$i<=$total_days;$i++)
	if(date('N',strtotime($year.'-'.$month.'-'.$i))==$dayNo)
	$days++;
	return $days;
}    


function getIndianCurrencyInWords($number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
        7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
        13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? " And " . ($words[floor($decimal / 10) * 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
}

//////////month array
function GetDynamicMonthByStartEndMonth($startMonth,$endMonth)
{
	$academicMonthArray = array();
	for($mo1 = $startMonth; $mo1 <= 12; $mo1++)
	{
	
		if($mo1<10)
			$mo1=str_replace('0','',$mo1);
			
		$academicMonthArray[]=$mo1;
	}
	
	if($endMonth!='12')
	{
		for($mo2 = 1; $mo2 <= $endMonth; $mo2++)
		{
			if($mo1<10)
				$mo2=str_replace('0','',$mo2);
			
			$academicMonthArray[]=$mo2;
		}
	}
	return $academicMonthArray;
}


function format_time($t) // t = seconds, f = separator 
{
	$h='Hr ';
	$m='Min ';
	
	
  return sprintf("%02d%s%02d%s%02d", floor($t/3600), $h, ($t/60)%60, $m, $t%60);
}

function convert_seconds($seconds) 
{

	if($seconds=='')
	{
		return $seconds;
	}
	
	$seconds=round($seconds,0);
	
	$dt1 = new DateTime("@0");
	$dt2 = new DateTime("@$seconds");
	return $dt1->diff($dt2)->format('%h Hr, %i Min and %s Sec');
	//return $dt1->diff($dt2)->format('%a days, %h Hr, %i Min and %s Sec');
}




function ApexCount($variable)
{
	$count = 0;
	if(function_exists("is_countable"))
	{
		if(is_countable($variable))
		{
			$count = count($variable);
		}
	}
	else
	{
		$count = count($variable);
	}
	return $count;
}

function ApexImplode($separator, $variable)
{
	$result = "";
	if(is_array($variable)){
		$result = implode($separator, $variable);
	}
	return $result;
}

////////////////////get week number  
function weekOfMonth($date) 
{
//Get the first day of the month.
$firstOfMonth = strtotime(date("Y-m-01", $date));
//Apply above formula.
return weekOfYear($date) - weekOfYear($firstOfMonth) + 1;
}

function weekOfYear($date) {
	$weekOfYear = intval(date("W", $date));
	if (date('n', $date) == "1" && $weekOfYear > 51) {
		// It's the last week of the previos year.
		$weekOfYear = 0;    
	}
	return $weekOfYear;
}


///Define  array for accept extension
$validImageExtAccept = array('.jpg', '.png', '.jpeg','.JPG', '.PNG', '.JPEG');
$validDocumentExtAccept = array('.jpg', '.png', '.jpeg', '.ppt', '.doc' , '.docx', '.pdf','.JPG', '.PNG', '.JPEG', 'PDF');
$validBulkUploadExtAccept = array('.csv');
$validAudioExtAccept = array('.jpg', '.png', '.jpeg', '.mp3','.JPG', '.PNG', '.JPEG','MP3');
$validApexDocExtAccept = array('.pdf', '.ppt', '.pptx');

/// note : when  use this functoin please pass the atleast one array in input box in accept attributes.

///server side function ,means php function
function checkValidExt($ext, $type='Image')
{
	$validImageExt = array('jpg', 'png', 'jpeg','JPG', 'PNG', 'JPEG');
	$validDocumentExt = array('jpg', 'png', 'jpeg', 'pdf','JPG', 'PNG', 'JPEG','PDF','ppt', 'doc' , 'docx');
	$validBulkUploadExt = array('csv');
	$validAudioUploadExt = array('jpg', 'png', 'jpeg', 'mp3','JPG', 'PNG', 'JPEG','MP3');
	$validApexDocExt = array('.pdf', '.ppt', '.pptx');
	
	$result = false;
	if($type=='BulkUpload')
	{
		if(array_search(strtolower($ext),$validBulkUploadExt)!== false)
		{
			$result = true;	
		}
	}
	else if($type=='Document')
	{
		if(array_search(strtolower($ext),$validDocumentExt)!== false)
		{
			$result = true;	
		}
	}
	else if($type=='Audio')
	{
		if(array_search(strtolower($ext),$validAudioUploadExt)!== false)
		{
			$result = true;	
		}
	}
	else if($type=='Apex')
	{
		if(array_search(strtolower($ext),$validApexDocExt)!== false)
		{
			$result = true;	
		}
	}	
	else
	{
		if(array_search(strtolower($ext),$validImageExt) !== false)
		{
			$result = true;	
		}
	} 
	//$result = true;
	return $result;
}

function pinger($address)
{
	if(strtolower(PHP_OS)=='winnt'){
		$command = "ping -n 1 $address";
		exec($command, $output, $status);
	}else{
		$command = "ping -c 1 $address";
		exec($command, $output, $status);
	}
	if($status === 0){
		return "Online";
	}else{
		//return false;
		return "Offline";
	}
 }
function dateRange($from, $to)
{
    return array_map(function($arg) {
         return date('Y-m-d', $arg);
    }, range(strtotime($from), strtotime($to), 86400));
}
function dubug($data)
{
	echo "<pre>";
	print_r($data);
	echo "</pre>";
}

function shutdownHandler() {
    $error = error_get_last();
    if ($error && $error['type'] === E_ERROR) { // Check if it's a fatal error
        error_log("Fatal error caught by shutdown function: " . $error['message'], 0);
		//print_r($error['message']);
        // Display the user-friendly message
		$sinQuotes="'";
		$douQuotes='"';
        echo '<!DOCTYPE html>
		<html lang="en">
		<head>
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">
			<title>Something Went Wrong</title>
			<style>
				body {
					font-family:"Arial", sans-serif;
					text-align: center;
					padding: 50px;
					background-color: #fff;
					color: #721c24;
				}
				.container {
					background: #fff;
					padding: 30px;
					max-width: 500px;
					margin: auto;
					border-radius: 10px;
					box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
				}
				h1 {
					color: #d9534f;
				}
				p {
					font-size: 18px;
					margin: 15px 0;
				}
				.error-list {
					text-align: left;
					display: inline-block;
					font-size: 16px;
					padding-left: 20px;
				}
				.buttons {
					margin-top: 20px;
				}
				.btn {
					text-decoration: none;
					padding: 10px 20px;
					border-radius: 5px;
					margin: 10px;
					display: inline-block;
					font-size: 16px;
					font-weight: bold;
				}
				.btn-retry {
					background-color: #28a745;
					color: white;
				}
				.btn-back {
					background-color: #007bff;
					color: white;
				}
				.btn:hover {
					opacity: 0.8;
				}
			</style>
		</head>
		<body>
		
			<div class="container">
				<h1>Oops! Something Went Wrong</h1>
				<p>It looks like there was a problem processing your request.</p>
				<p><strong>Possible reasons:</strong></p>
				<ul class="error-list">
					<li>An invalid request was made.</li>
					<li>A required field might be missing.</li>
					<li>Special characters (<strong> '.$sinQuotes.' or '.$douQuotes.' </strong>) were used in input or filenames.</li>
					<li>A file you uploaded has an unsupported format.</li>
				</ul>
				<p>Please check your input and try again.</p>
		
				<div class="buttons">
					<a href="javascript:history.back()" class="btn btn-back">Go Back</a>
					<a href="javascript:location.reload()" class="btn btn-retry">Try Again</a>
				</div>
			</div>
		
		</body>
		</html>
		';
        
        ob_end_flush(); // Important!
		exit; // Important to stop further execution

    }
}

?>






