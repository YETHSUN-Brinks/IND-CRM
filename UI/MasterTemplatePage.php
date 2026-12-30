<?php
@session_start();
include('indexPath.php');
include_once('../Common.php');
include_once('../Config/inc_path.php');
//echo '<pre>'; print_r($_POST); 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="description" content="">
    <meta name="author" content="">
	<link rel="icon" href="../../favicon.ico">
    <title>Brinks CRM</title>
	<link rel="stylesheet" href="../../assets/vendor_components/bootstrap/dist/css/bootstrap.css">
	<link rel="stylesheet" href="../../assets/vendor_components/bootstrap/dist/css/bootstrap-extend.css">
	
	<link rel="stylesheet" href="../../css/master_style_blue.css">
	<link rel="stylesheet" href="../../css/skins/_all-skins_blue.css">
	
	<link rel="stylesheet" href="../../assets/vendor_components/morris.js/morris.css">
    <link href="../../assets/vendor_components/jvectormap/lib2/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
    
    <link href="https://fonts.googleapis.com/css2?family=Commissioner&display=swap" rel="stylesheet">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href='../../assets/vendor_components/select_search/dist/css/select2.min.css' rel='stylesheet' type='text/css'>
  </head>
<style>
.table tr:first-child th{
	position: sticky;
	position: -webkit-sticky; /* Safari */
	top:0;
	z-index:1;
}
</style>
<body class="hold-transition skin-blue sidebar-mini" id="customscrollbar">
<div class="wrapper">
  <header class="main-header">
  	<?php
		$homePage='../Dashboard/UserHome.php';
	?>
	<a href="<?php echo $homePage; ?>" class="logo">
		<span class="logo-lg">
			<img src="../../images/brinks_logo.png" alt="logo" height="40" class="light-logo">
		</span>

      	<!-- mini logo for sidebar mini 50x50 pixels -->
		<span class="logo-mini">
			<span class="light-logo"><img src="../../favicon.ico" alt="logo"></span>
		</span>
    </a>

    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
		<style>
		.switch {
		  position: relative;
		  display: inline-block;
		  width: 60px;
		  height: 34px;
		  top: 11px;

		}
		
		.switch input { 
		  opacity: 0;
		  width: 0;
		  height: 0;
		}
		
		.slider {
		  position: absolute;
		  cursor: pointer;
		  top: 0;
		  left: 0;
		  right: 0;
		  bottom: 0;
		  background-color: #ccc;
		  -webkit-transition: .4s;
		  transition: .4s;
		}
		
		.slider:before {
		  position: absolute;
		  content: "";
		  height: 26px;
		  width: 26px;
		  left: 4px;
		  bottom: 4px;
		  background-color: white;
		  -webkit-transition: .4s;
		  transition: .4s;
		}
		
		input:checked + .slider {
		  background-color: #2196F3;
		}
		
		input:focus + .slider {
		  box-shadow: 0 0 1px #2196F3;
		}
		
		input:checked + .slider:before {
		  -webkit-transform: translateX(26px);
		  -ms-transform: translateX(26px);
		  transform: translateX(26px);
		}
		
		/* Rounded sliders */
		.slider.round {
		  border-radius: 34px;
		}
		
		.slider.round:before {
		  border-radius: 50%;
		}
		</style>
     		<?php
			$ProjetName=$_SESSION['USER_TYPE'];
			$page='UserHome.php';
				
			if($_POST['checkOn']=='Yes')
			{	
				if($_POST['refresh']=='on')
				{
					session_start();
					$_SESSION['REFRESH'] ='ON';
					
					
				}
				else
				{
					unset($_SESSION['REFRESH']);
					
				}	
			}
			
			$URLs = $_SERVER['PHP_SELF'];
			$foldersName = explode('/', $URLs);
			
			//echo '<pre>'; print_r($_SESSION); die;
			if($foldersName[4]==$page)
			{
			?>
			 <form action="<?php echo $page; ?>"  method="post" >
			 	<input type="hidden" value="Yes" name="checkOn"/>
				<p> <span style="font-weight:800;color:#d07d76;margin-left:455px">Auto Refresh</span>
					<label class="switch"> 
						<input type="checkbox" onClick="this.form.submit()" name="refresh"  id="refresh" <?php if($_SESSION['REFRESH']=='ON'){ echo 'checked';}?>>
						<span class="slider round"></span>
						
					</label>
				</p>
			</form>	
			<?php
			}
			?>	
        <?php
		if($_SESSION['AD_STATUS']==9)
		{
		?>
        <div class="navbar-custom-menu-username" style="right:15%;">	
            <p style="font-size:9px; font-weight:700;">
                <span class="blink" style="font-size:12px; font-weight:500;"><?php echo $_SESSION['AD_MSG']; ?></span>
            </p>	
        </div>
        <?php
		}
		?>
		<div class="navbar-custom-menu-username">	
			<p style="font-size:9px; font-weight:700;">
				<span style="font-size:12px; font-weight:500;"><?php echo $_SESSION['USER_NAME']; ?></span><br/>
				<?php echo $ProjetName;?>
			</p>	
      </div>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          
          <?php 
            $img_src_act='../../images/default.jpg';
          ?>
          
          
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?php echo $img_src_act; ?>" class="user-image rounded-circle" alt="user">
            </a>
            <ul class="dropdown-menu scale-up">
              <!-- User image -->
              <li class="user-header">
                <img src="<?php echo $img_src_act; ?>" class="float-left rounded-circle" alt="user">
                <br/>
                 <?php echo $_SESSION['USER_NAME'];
				 
				  ?>
              </li>
              <!-- Menu Body -->
              <li class="user-body">
                <div class="row no-gutters">
                <div role="separator" class="divider col-12"></div>
                  <?php
				  if($_SESSION['IS_ADMIN']=='Yes')
				  {
				  ?>
                      <div class="col-12 text-left">
                          <a href="../Master/MasterSetting.php"><i class="fa fa-undo"></i>Master Setting</a>
                      </div>
                  <?php
				  }
				  ?>
                  <div class="col-12 text-left">
                    <a href="../LogoutUser.php"><i class="fa fa-power-off"></i>Logout</a>
                  </div>
                <div role="separator" class="divider col-12"></div>
                </div>
                <!-- /.row -->
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
    
        </ul>
      </div>
    </nav>
  </header>

  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- sidebar menu: : style can be found in sidebar.less -->
      <?php
		//$menuLink = "UserMenu/".$intUserId.".html";


		//echo '<pre>';print_r($_SESSION); 
		if($_SESSION['IS_ADMIN']=='Yes')
		{
			include_once ('UserMenu/SuperAdmin.html');
		}
		else
		{
			$menuLink = "UserMenu/".$_SESSION['USER_ID'].".html";
			include_once($menuLink);
		}
	  ?>
    </section>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <?php
  	echo $pageMainContent;
  ?>
  <!-- /.content-wrapper -->
  <footer class="main-footer no-print">
	&copy; <?php echo date("Y") ?> All Rights Reserved For <a href="https://www.brinks.com/en/public/brinks-india" target="_blank">Brink's Incorporated</a>. Powered by <a href="https://vridhee.com/" target="_blank">Vridhee</a>
  </footer>

</div>
<!-- ./wrapper -->

<!--	<script src="https://kit.fontawesome.com/b2712c704b.js" crossorigin="anonymous"></script>-->	
	
    <!-- jQuery 3 -->
	<script src="../../assets/vendor_components/jquery/dist/jquery.js"></script>

	<!-- jQuery UI 1.11.4 -->
	<script src="../../assets/vendor_components/jquery-ui/jquery-ui.js"></script>

	<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
	<script>
	  $.widget.bridge('uibutton', $.ui.button);
	</script>

	<!-- popper -->
	<script src="../../assets/vendor_components/popper/dist/popper.min.js"></script>

	<!-- Bootstrap 4.0-->
	<script src="../../assets/vendor_components/bootstrap/dist/js/bootstrap.js"></script>

	<!-- Morris.js charts -->
	<script src="../../assets/vendor_components/raphael/raphael.min.js"></script>
	<script src="../../assets/vendor_components/morris.js/morris.min.js"></script>

	<!-- ChartJS -->
	<script src="../../assets/vendor_components/chart-js/chart.js"></script>

	<!-- Sparkline -->
	<script src="../../assets/vendor_components/jquery-sparkline/dist/jquery.sparkline.js"></script>

	<!-- Slimscroll -->
	<script src="../../assets/vendor_components/jquery-slimscroll/jquery.slimscroll.js"></script>

	<!-- FastClick -->
	<script src="../../assets/vendor_components/fastclick/lib/fastclick.js"></script>

	<!-- peity -->
	<script src="../../assets/vendor_components/jquery.peity/jquery.peity.js"></script>

    <!-- Vector map JavaScript -->
    <script src="../../assets/vendor_components/jvectormap/lib2/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="../../assets/vendor_components/jvectormap/lib2/jquery-jvectormap-uk-mill-en.js"></script>

	<!-- MinimalPro Admin App -->
	<script src="../../js/template.js"></script>

	<!-- MinimalPro Admin dashboard demo (This is only for demo purposes) -->
	<script src="../../js/demo.js"></script>
	<script src="../../js/common.js"></script>
    
	<script src='../../assets/vendor_components/select_search/dist/js/select2.min.js' type='text/javascript'></script>
    
    <script>
    $(document).ready(function() { 
        // Initialize select2
        $(".custom-search").select2();
    });
    </script>
    
	<!-- MinimalPro Admin for demo purposes -->
	<script>
	var url = $(location).attr('href');
	var parts = url.split("/");
	var last_part = '../'+parts[parts.length-2]+'/'+parts[parts.length-1];
	//alert(last_part);
	
	</script>
    <script>
	function isNumberKey(evt){
		var charCode = (evt.which) ? evt.which : evt.keyCode
		return !(charCode > 31 && (charCode < 46 || charCode > 57 || charCode==47));
	}
	function checkSpecialChar(Id)
	{
		$('#'+Id).bind('input', function() {
		  var c = this.selectionStart,
			  r = /[^a-zA-Z0-9. /\-\/\()@&,-/% ]/gi,
			  v = $(this).val();
		  if(r.test(v)) {
			$(this).val(v.replace(r, ''));
			c--;
		  }
		  this.setSelectionRange(c, c);
		});
	}
	function checkVarChar(Id)
	{
		$('#'+Id).bind('input', function() {
		  var c = this.selectionStart,
			  r = /[^a-zA-Z. /\-\/\()&,-]/gi,
			  v = $(this).val();
		  if(r.test(v)) {
			$(this).val(v.replace(r, ''));
			c--;
		  }
		  this.setSelectionRange(c, c);
		});
	}
</script>
</body>
</html>

