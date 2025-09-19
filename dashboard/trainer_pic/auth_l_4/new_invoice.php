<?php
require 'db_conn.php';
page_protect();
$data;
$rates;
$codes;
$query = "select * FROM stock WHERE avail>0 ORDER BY name ASC";

//echo $query;
$result = mysqli_query($con,$query);

    if(mysqli_affected_rows($con)!=0){
          while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){
 $data="<option value=" . $row['rid'].">" .  $row['name'] ."</option>".$data;
 $rid=$row['rid'];
 $query1 = "select rate FROM stock WHERE rid='$rid'";

//echo $query;
$result1 = mysqli_query($con,$query1);

  $row1= mysqli_fetch_array($result1,MYSQLI_ASSOC);
 
$rates='"'.$row1['rate'].'",'.$rates;
$codes='"'.$row['rid'].'",'.$codes;
    }
   }
$rates="[".$rates."]";
$codes="[".$codes."]";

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

<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<script type="text/javascript">
$.noConflict(0)
var ee=1;
jQuery( document ).ready(function( $ ) {
	var ppp=0;
	

$(function () {
	
    $("#btnAdd").bind("click", function () {
        var div = $("<div />");
        div.html(GetDynamicTextBox(""));
        $("#TextBoxContainer").append(div);
		ppp++;
		ee++;
		
    });

 
  
	
    $("body").on("click", ".remove", function () {
        $(this).closest("div").remove();
		ppp--;
    });
});
});

function GetDynamicTextBox(value) {
	
    return '<tr><td>Select Item :<select name = "DynamicTextBox[]" class="chosen-select form-control" id="select_rate'+ee+'" onchange="rate('+ee+');" required><option value="">--Please Select--</option><?php echo $data;?></select></td><td>Quantity:<input name = "DynamicTextBox1[]" id="qty' + ee + '" type="number" placeholder="Quantity"  class="form-control" onchange="cal();" required/></td><td>Rate:<input name = "DynamicTextBox2[]" id="rate' + ee + '" type="number" placeholder="Rate"  class="form-control" onchange="cal();"  required/></td><td>Amount:<input name = "DynamicTextBox3[]" id="amount' + ee + '" type="number" placeholder="Amount"  class="form-control" onchange="cal();" readonly required/></td><td><input type="button" value="Remove" class="remove btn btn-primary" onclick="cal();"/></p></td></tr>'
	
}


</script>


<script type="text/javascript">
function rate(ee)
{
	var ratee="select_rate"+ee;
	var x=document.getElementById(ratee).value;
	var codes=<?php echo $codes;?>;
	var a = codes.indexOf(x);
	var rates=<?php echo $rates;?>;
	var ratee1="rate"+ee;
	document.getElementById(ratee1).value=rates[a];

}
</script>
<script>
function cal()
{
	var weight=0;
	var amount=0;
	var subtotal=0;
	var num=0;
	var tax=0;
	var discount=0;
	var paid=0;
	var total=0;
	var z=0
	for (num=0;num<50;num++)
	{
		 try { 
		var nos="qty"+num;
		var rate="rate"+num;
		var at="amount"+num;
		
		var x=document.getElementById(nos);
		var y=document.getElementById(rate);
		if (x != null || y != null)
			var xx=x.value;
			var yy=y.value;
		{z=xx*yy;
document.getElementById(at).value=z;}
	amount=amount+z;
	weight=parseFloat(xx)+parseFloat(weight);
		 }
		 catch(err)
		 {
			 
		 }
	}
	
	

	tax=document.getElementById("tax").value;
	discount=document.getElementById("discount").value;
	var taxvalue= (tax*amount)/100;
	subtotal=(amount+taxvalue)-discount;
	document.getElementById("subtotal").value=subtotal;
	paid= document.getElementById("paid").value;
	var bal=parseFloat(subtotal)-parseFloat(paid);
	document.getElementById("bal").value=bal;
		
}
</script>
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
						<h1>POS</h1>
					</div>
					<div class="pull-right">
						
						<ul class="stats">
						<?php include ('stats.php');?>
						</ul>
					</div>
				</div>
		<div class="row-fluid">
					<div class="span12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="icon-ok"></i>
									New Invoice
								</h3>
							</div>
							<div class="box-content">
								<form action="new_invoice_submit.php" method="POST" class='form-horizontal form-validate' id="bb">
							
<div class="control-group">
										<label for="textfield" class="control-label">Date:</label>
										<div class="controls">
											  <input type="text" name="date" id="textfield3" data-date-format="yyyy-mm-dd"  class="input-medium datepick" value="<?php echo date('Y-m-d');?>" data-rule-required="true" data-rule-minlength="1" required>
										</div>
									</div>
									
<div class="control-group">
										<label for="textfield" class="control-label">Customer:</label>
										<div class="controls">
											  <select name = "cid" class="chosen-select form-control"  id ="select999" required><option value="">--Please Select--</option><?php $query = "select newid,name FROM user_data ORDER BY name ASC";

//echo $query;
$result = mysqli_query($con,$query);

    if(mysqli_affected_rows($con)!=0){
          while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){
 echo "<option value=" . $row['newid'].">" .  $row['name'] ."</option>";

    }
   }?></select>
										</div>
									</div>
									
<div class="control-group">
										<label for="textfield" class="control-label">Details:</label>
										<div class="controls">
											 <input type="text" class="form-control" name="details" placeholder="Details"/>
										</div>
									</div>
									
									<table border=0>
<div class="col-md-10" id="TextBoxContainer">
    <!--Textboxes will be added here -->

	<div class="rate"></div>
</div>
</table>
									
									<div class="form-group">
									<input id="btnAdd" type="button" class="btn btn-primary" value="Add Item" onclick="cal();"/>
									</div>
										
											
<div class="control-group">
										<label for="textfield" class="control-label">Discount:</label>
										<div class="controls">
											 <input type="number" class="form-control" id='discount' name="discount" placeholder="Discount" value="0" onblur="cal();"/>
										</div>
									</div>
									
<div class="control-group">
										<label for="textfield" class="control-label">Tax:</label>
										<div class="controls">
											 <input type="number" class="form-control" id='tax' name="tax" placeholder="Tax" value="0" onblur="cal();"/>
										</div>
									</div>
									
<div class="control-group">
										<label for="textfield" class="control-label">Subtotal:</label>
										<div class="controls">
											 <input type="number" class="form-control" name="subtotal" id='subtotal' placeholder="Subtotal"  onblur="cal();" required readonly/>
										</div>
									</div>
									
<div class="control-group">
										<label for="textfield" class="control-label">Paid:</label>
										<div class="controls">
											 <input type="number" class="form-control" id='paid' name="paid" placeholder="Paid"  onblur="cal();" required/>
										</div>
									</div>
									
<div class="control-group">
										<label for="textfield" class="control-label">Balance:</label>
										<div class="controls">
											 <input type="number" class="form-control" name="bal" placeholder="Balance" id='bal' onblur="cal();" readonly/>
										</div>
									</div>
								<div class="form-actions">
									<div class="row">
										<div class="col-md-offset-3 col-md-9">
											<button type="submit" class="btn green" onclick="cal();">Submit</button>
											<button type="reset"  class="btn default">Reset</button>

										</div>
									</div>
								</div>
								</form>
				</div></div></div></div></div></div>
				
				
				</div>	</div>
				</div> <div class="alert alert-info"><center><center>GYM Management System - DVELOPED BY INC - PROFESSIONAL ICT SOLUTIONS</center></div></div></div></div></body></html>

