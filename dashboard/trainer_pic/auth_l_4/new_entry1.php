<?php
require 'db_conn.php';
page_protect();
?><!doctype html>


<head><title>Body Fit Gym ,A Complete Fitness Management & Administration System</title>
		<meta charset="utf8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<!-- Apple devices fullscreen -->
	<meta name="apple-mobile-web-app-capable" content="yes" />
	<!-- Apple devices fullscreen -->
	<meta names="apple-mobile-web-app-status-bar-style" content="black-translucent" />

	<!-- Bootstrap -->
	<link rel="stylesheet" href="../../css/bootstrap.min.css">
	<!-- Bootstrap responsive -->
	<link rel="stylesheet" href="../../css/bootstrap-responsive.min.css">
	<!-- jQuery UI -->
	<link rel="stylesheet" href="../../css/plugins/jquery-ui/smoothness/jquery-ui.css">
	<link rel="stylesheet" href="../../css/plugins/jquery-ui/smoothness/jquery.ui.theme.css">
	<!-- dataTables -->
	<link rel="stylesheet" href="../../css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="../../css/plugins/chosen/chosen.css">
	<!-- Theme CSS -->
	<link rel="stylesheet" href="../../css/style.css">
	<!-- Color CSS -->
	<link rel="stylesheet" href="../../css/themes.css">

	<!-- jQuery -->
	<script src="../../js/jquery.min.js"></script>
	<!-- jQuery UI -->
	<script src="../../js/plugins/jquery-ui/jquery.ui.core.min.js"></script>
	<script src="../../js/plugins/jquery-ui/jquery.ui.widget.min.js"></script>
	<script src="../../js/plugins/jquery-ui/jquery.ui.mouse.min.js"></script>
	<script src="../../js/plugins/jquery-ui/jquery.ui.resizable.min.js"></script>
	<!-- slimScroll -->
	<script src="../../js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<!-- Bootstrap -->
	<script src="../../js/bootstrap.min.js"></script>
	<!-- Bootbox -->
	<script src="../../js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- dataTables -->
	<script src="../../js/plugins/datatable/jquery.dataTables.min.js"></script>
	<script src="../../js/plugins/datatable/TableTools.min.js"></script>
	<script src="../../js/plugins/datatable/ColReorder.min.js"></script>
	<script src="../../js/plugins/datatable/ColVis.min.js"></script>
	<!-- Chosen -->
	<script src="../../js/plugins/chosen/chosen.jquery.min.js"></script>

	<!-- Theme framework -->
	<script src="../../js/eakroko.min.js"></script>
	<!-- Theme scripts -->
	<script src="../../js/application.min.js"></script>
	<!-- Just for demonstration -->
	<script src="../../js/demonstration.min.js"></script>
	<!-- Favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" />
	<!-- Apple devices Homescreen icon -->
	<link rel="apple-touch-icon-precomposed" href="img/apple-touch-icon-precomposed.png" />

<!-- Fullcalendar -->
	<link rel="stylesheet" href="../../css/plugins/fullcalendar/fullcalendar.css">
	<link rel="stylesheet" href="../../css/plugins/fullcalendar/fullcalendar.print.css" media="print">
	<!-- Datepicker -->
	<link rel="stylesheet" href="../../css/plugins/datepicker/datepicker.css">
	<!-- Datepicker -->
	<script src="../../js/plugins/datepicker/bootstrap-datepicker.js"></script>
		<!-- Masked inputs -->
	<script src="../../js/plugins/maskedinput/jquery.maskedinput.min.js"></script>

</head>
<body>
	<div id="navigation">
		<div class="container-fluid">
			<a href="index.php" id="brand">
I-GYM</a>			
			<ul class='main-nav'>
				
				<?php include ('menu.php');?>
			</ul>
			<div class="user">
				<ul class="icon-nav">
					
					<li>
						<a href="logout.php" class='lock-screen' rel='tooltip' title="Sign Out" data-placement="bottom"><i class="icon-lock"></i></a>
					</li>
					
				</ul>
				<div class="dropdown">
					<a href="#" class='dropdown-toggle' data-toggle="dropdown"><?php
echo $_SESSION['full_name'];
if ($_SESSION['sex'] == 'male') {
    echo "<img src='men-ava.jpg'></a>";
} else {
    echo "<img src='women-ava.jpg'></a>";
}
?> 
					<ul class="dropdown-menu pull-right">
						<li>
							<a href="more-userprofile.php">Edit profile</a>
						</li>
						<li>
							<a href="../../login/lock.php">Lock Screen</a>
						</li>
						
					</ul>
				</div>
			</div>
			<a href="#" class='toggle-mobile'><i class="icon-reorder"></i></a>
		</div>
	</div>
	
<div class="container-fluid" id="content">
  <div id="main">
	  <div class="container-fluid">
				<div class="page-header">
					<div class="pull-left">
						<h1>Add Entry</h1>
					</div>
					<div class="pull-right">
						
						<ul class="stats">
						<?php include ('stats.php');?>
						</ul>
					</div>
				</div>
		<div class="row-fluid">
					<div class="span8">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="icon-ok"></i>
									Account Details
								</h3>
							</div>
							<div class="box-content">
								<form action="new_entry_submit1.php" method="POST" class='form-horizontal form-validate' id="bb">
							
<div class="control-group">
										<label for="textfield" class="control-label">Date:</label>
										<div class="controls">
											  <input type="text" name="date" id="textfield3" data-date-format="yyyy-mm-dd"  class="input-medium datepick" value="<?php echo date('Y-m-d');?>" data-rule-required="true" data-rule-minlength="1" required>
										</div>
									</div>
									 <div class="control-group">
										<label for="textfield" class="control-label">Account Name :</label>
										<div class="controls">
											<select name="acc" id="select1" class='chosen-select form-control' data-rule-required="true" required>
												<option value="">-- Please select --</option>
											<?php
$date  = date('Y-m');
$query = "select * from acc ORDER BY name DESC";

//echo $query;
$result  = mysqli_query($con, $query);
$revenue = 0;
if (mysqli_affected_rows($con) != 0) {
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
       echo "<option value='".$row['acc']."'>".$row['name']."</option>";
    }
}

?>
											
											</select>
										</div>
									</div>
                                    <div class="control-group">
										<label for="textfield" class="control-label">Details :</label>
										<div class="controls">
											<input type="text" name="details" id="textfield" class="input-xxlarge" data-rule-required="true" data-rule-minlength="3" placeholder="Details">
										</div>
									</div>
									
                                    <div class="control-group">
										<label for="textfield" class="control-label">Credit :</label>
										<div class="controls">
											<input type="number" name="credit" id="textfield" class="input-xlarge" data-rule-required="true" data-rule-minlength="10" placeholder="Amount" value=0 required>
										</div>
									</div>
									  <div class="control-group">
										<label for="textfield" class="control-label">Debit :</label>
										<div class="controls">
											<input type="number" name="debit" id="textfield" class="input-xlarge" data-rule-required="true" data-rule-minlength="10" placeholder="Amount" value=0 required>
										</div>
									</div>
									<div class="control-group">
									<div class="form-actions">
										<input type="submit" class="btn btn-primary" value="Add">
										
									</div>
								</form>
				</div></div></div></div></div></div>
				
				
				</div>	</div>
				</div> <div class="alert alert-info"><center>GYM Management System - DVELOPED BY INC - PROFESSIONAL ICT SOLUTIONS</center></div></div></div></div></body></html>

