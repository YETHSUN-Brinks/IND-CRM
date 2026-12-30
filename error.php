<?php

//error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED );
//ini_set('display_errors', 1);
//echo phpinfo1();as
$refURL = "No referer URL";
// Check if Referral URL exists
if (isset($_SERVER['HTTP_REFERER'])) {
  // Store Referral URL in a variable
  $refURL = $_SERVER['HTTP_REFERER'];
  // Display the Referral URL on web page
  echo $refURL;

}

$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$log  = $_SERVER['HTTP_HOST'].":".$refURL."->".$actual_link.PHP_EOL.
"-------------------------".PHP_EOL;
//Save string to log, use FILE_APPEND to append.
file_put_contents('log/log_'.date("j.n.Y").'.log', $log, FILE_APPEND);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>IMSPie</title>
</head>

<body>
<h1>Directory Access Denied!</h1><br />
<div><h2>IMSPie &copy; 2021 . All Rights Reserved.</h2>
 <h3>A product by Apexpie Technologies Private Limited</h3>
</div>
</body>
</html>