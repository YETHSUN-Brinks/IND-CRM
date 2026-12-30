<?php
$action=$_GET['action'];
if($action=="clean"){
	echo shell_exec('2>&1 svn cleanup /var/www/html/master1/ --non-interactive ');
}
else
{
	//echo shell_exec('2>&1 sudo chown -R www-data:www-data /var/www/html/lms.apexpie.com/');

	echo shell_exec('2>&1 svn update /var/www/html/master1/ --non-interactive --username ocheckout --password /*X#MLc}aGzg:nSZ7 --no-auth-cache \
		   --config-option servers:global:http-library=serf');
	
	//echo shell_exec('chmod -R 755 /var/www/html/lms.apexpie.com/');
	//echo shell_exec('chmod -R g+rw /var/www/html/lms.apexpie.com/UI/Document/Assignment/ExamImages/');
	//echo shell_exec('chmod -R g+rw /var/www/html/lms.apexpie.com/UI/Document/Assignment/ExamReportCard/');
	
	//echo shell_exec('2>&1 sudo chown -R ubuntu:ubuntu /var/www/html/lms.apexpie.com/');
	//echo shell_exec('sudo chown -R ubuntu:www-data /var/www/html/lms.apexpie.com/UI/Document/');
	//echo shell_exec('sudo chown -R ubuntu:www-data /var/www/html/lms.apexpie.com/UI/UserMenu/');
	//echo shell_exec('sudo chown -R ubuntu:www-data /var/www/html/lms.apexpie.com/UI/Index/');

}
?>