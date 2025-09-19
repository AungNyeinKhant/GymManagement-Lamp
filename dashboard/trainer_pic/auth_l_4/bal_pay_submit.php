<?php
require 'db_conn.php';
page_protect();
if (isset($_POST['invoice'])) {
    $invoice = $_POST['invoice'];
    $paidnow    = rtrim($_POST['paid']);
	 $paidtill    = rtrim($_POST['paidtill']);
    $total   = rtrim($_POST['total']);
	 $discount   = rtrim($_POST['discount']);
	  $fees   = rtrim($_POST['fees']);
    $bal     = $total - ($paidnow+$discount+$paidtill)+$fees;
	$paidtotal=$paidtill+$paidnow;
    
    mysqli_query($con, "UPDATE subsciption SET bal='$bal',paid='$paidtotal',total='$total'  WHERE invoice='$invoice'");
   
} else {
    echo "<head><script>alert('Invoice NOT Updated, Check Again');</script></head></html>";
    
    
}
?>
<?php
if (isset($_POST['invoice'])) {
    $date;
    $memid;
    $age;
    $full_name;
    $sex;
    $height;
    $userid;
    $pass;
    $weight;
    $total;
    $paid;
    $expiry;
    $sub_type_name;
	$ratem;
    $invoice = $_POST['invoice'];
    
    $query1 = "select * from subsciption WHERE invoice='$invoice'";
    
    //echo $query;
    $result1 = mysqli_query($con, $query1);
    
    if (mysqli_affected_rows($con) == 1) {
        while ($row1 = mysqli_fetch_array($result1, MYSQLI_ASSOC)) {
            $memid         = $row1['mem_id'];
            $full_name     = $row1['name'];
            $sub_type_name = $row1['sub_type_name'];
            $total         = $row1['total'];
            $paid          = $row1['paid'];
            $expiry        = $row1['expiry'];
            $date          = $row1['paid_date'];
			$discount          = $row1['discount'];
            $fees          = $row1['fee'];
            $query11  = "select * from user_data WHERE newid='$memid'";
            $result11 = mysqli_query($con, $query11);
            if (mysqli_affected_rows($con) == 1) {
                while ($row11 = mysqli_fetch_array($result11, MYSQLI_ASSOC)) {
                    
                    $age    = $row11['age'];
                    if ($row11['login']=='yes')
				  {
					    $userid    = $row11['userid'];

                    $pass    = $row11['pass'];
				  }
				  else
				  {
					  $userid    = "NA";

                    $pass    = "NA";
				  }
                    $sex    = $row11['sex'];
                    $height = $row11['height'];
                    $weight = $row11['weight'];
                }
            }
        }
    }
    $query1 = "select * from mem_types WHERE name='$sub_type_name'";
    
    //echo $query;
    $result1 = mysqli_query($con, $query1);
    
    if (mysqli_affected_rows($con) == 1) {
        while ($row1 = mysqli_fetch_array($result1, MYSQLI_ASSOC)) {
            
            $name_type = $row1['name'];
            $details   = $row1['details'];
            $days      = $row1['days'];
			$ratem=$row1['rate'];
            
            
        }
    }
    
    
    
} else {
    echo "<meta http-equiv='refresh' content='0; url=view_mem.php'>";
    
}
?>
<!doctype html>

	<head>
		<meta charset="utf-8">
		<title>Invoice</title>
		<link rel="stylesheet" href="style.css">
		<script src="script.js"></script>
 <script type="text/javascript" src="jquery-1.3.2.min.js"></script>
    <script type="text/javascript" src="jquery-barcode.js"></script>
    <script type="text/javascript">
  
      function generateBarcode(){
        var value = "<?php
echo $invoice;
?>";
        var btype = "code128";
        var renderer = "css";
        
		var quietZone = false;
        if ($("#quietzone").is(':checked') || $("#quietzone").attr('checked')){
          quietZone = true;
        }
		
        var settings = {
          output:renderer,
          bgColor: $("#bgColor").val(),
          color: $("#color").val(),
         
          moduleSize: $("#moduleSize").val(),
          posX: $("#posX").val(),
          posY: $("#posY").val(),
          addQuietZone: $("#quietZoneSize").val()
        };
        if ($("#rectangular").is(':checked') || $("#rectangular").attr('checked')){
          value = {code:value, rect: true};
        }
        if (renderer == 'canvas'){
          clearCanvas();
          $("#barcodeTarget").hide();
          $("#canvasTarget").show().barcode(value, btype, settings);
        } else {
          $("#canvasTarget").hide();
          $("#barcodeTarget").html("").show().barcode(value, btype, settings);
        }
      }
          
      function showConfig1D(){
        $('.config .barcode1D').show();
        $('.config .barcode2D').hide();
      }
      
      function showConfig2D(){
        $('.config .barcode1D').hide();
        $('.config .barcode2D').show();
      }
      
      function clearCanvas(){
        var canvas = $('#canvasTarget').get(0);
        var ctx = canvas.getContext('2d');
        ctx.lineWidth = 1;
        ctx.lineCap = 'butt';
        ctx.fillStyle = '#FFFFFF';
        ctx.strokeStyle  = '#000000';
        ctx.clearRect (0, 0, canvas.width, canvas.height);
        ctx.strokeRect (0, 0, canvas.width, canvas.height);
      }
      
      $(function(){
        $('input[name=btype]').click(function(){
          if ($(this).attr('id') == 'datamatrix') showConfig2D(); else showConfig1D();
        });
        $('input[name=renderer]').click(function(){
          if ($(this).attr('id') == 'canvas') $('#miscCanvas').show(); else $('#miscCanvas').hide();
        });
        generateBarcode();
      });
  
    </script>
	</head>
	<body>
		<header>
			<a href="unpaid.php"><h1>Invoice (Due Pay Slip)</h1></a>
			<address>
				<?php echo $address_company;?>

			</address>
			<span style="float:right;"><img alt="" src="logo.png"></span>
		</header>
		<article><img alt="" src="pic1.jpg" width="100" height="100">
			<table class="meta">
				<tr>
					<th><span  >Date</span></th>
					<td><span style="font-weight:bold" ><?php

echo date('d-m-Y');
?></span></td>
				</tr>
				<tr>
					<th><span  >Invoice #</span></th>
					<td><span  ><?php
echo $invoice;
?></span></td>
				</tr>
<tr>
					<th><span  >User ID</span></th>
					<td><span  ><?php
echo $userid;
?></span></td>
				</tr>

				<tr>
					<th><span  >Member ID / Reg ID</span></th>

					<td><?php
$regid = substr($memid, 6, 10);
echo $memid . " / " . $regid;
?></span></td>
				</tr>
			</table>	
<table class="meta">
				<tr>
					<th><span  >Name</span></th>
					<td><span  ><?php
echo $full_name;
?></span></td>
				</tr>
				<tr>
					<th><span  >Age, Sex</span></th>
					<td><span  ><?php
echo $age . " / " . $sex;
?></span></td>
				</tr>
<tr>
					<th><span  >Pass</span></th>
					<td><span  ><?php
echo $pass;
?></span></td>
				</tr>

				
			</table>	
<table class="inventory">
				<thead>
					<tr>
						<th><span  >Membership Type</span></th>
						<th><span  >Details</span></th>
						<th><span  >Subscription Expiry</span></th>
						
					</tr>
				</thead>

				<tbody>
					<tr>
						<td><span  ><?php
echo $sub_type_name;
?></span></td>
						<td><span  ><?php
echo $details;
?></span></td>
						<td><span  ><?php
$originalDate = $expiry;
$newDate = date("d-m-Y", strtotime($originalDate));
echo $newDate;
?></span></td>
					</tr>
				</tbody>
			</table>
			
			
			
			
			<table class="balance">
				<!--<tr>
					<th><span  >Admission</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $fees;
?></span></td>
				</tr><tr>
					<th><span  >Monthly</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $ratem;
?></span></td>
				</tr><tr>
					<th><span  >Discount</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $discount ;
?></span></td>
				</tr>--><tr>
					<th><span  >Paid</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $paidnow;
?></span></td>
				</tr><tr>
					<th><span  >Due (If Any)</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $bal;
?></span></td>
				</tr><!--<tr>
					<th><span  >Total</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $fees+$ratem-$discount;
?></span></td>
				</tr>-->
				
		</table><br><br><br><br><br><br><br><br><br><br>
			<span style="float:left">_________________<br><br>Receiver's Sign</span>
		</article>
		<aside>
			<h1><span  >Additional Notes</span></h1>
			<div  >
				<p>1). All members must abide our TnC / rules otherwise membership may be withdrawn. </br></br>2). The payment is not transferable and non-refundable.</br></br>3).Fee Should be submitted within 5 business days before subjected to expiration, otherwise 50  <?php echo $currency_main;?> /Day will be charged.</br></br>4).All users should dress appropriately Or as per advised.</br></br>5).Smoking is NOT permitted at the Gym site.</br></br>6). A 1000  <?php echo $currency_main;?>  for breaking/scracthing glasses belonging to "Galaxy the gym" will be imposed.
			</div>
		</aside><center><br><br><a href="unpaid.php">Fitness Management System  </center>
	</body>
</html>

