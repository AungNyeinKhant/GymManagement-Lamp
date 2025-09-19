<?php
require 'db_conn.php';
page_protect();

    $invoice = $_POST['name'];
    
    $query1 = "select * from bill WHERE invoice='$invoice'";
    
    //echo $query;
    $result1 = mysqli_query($con, $query1);
$row1 = mysqli_fetch_array($result1, MYSQLI_ASSOC);
            $cid         = $row1['cid'];
			$details== $row1['details'];
			$date= $row1['date'];
			$discount=$row1['discount'];
			$subtotal=$row1['subtotal'];
			$paid=$row1['paid'];
			$tax=$row['tax'];
			
$querycid = "select name from user_data WHERE newid='$cid'";
//echo $query;
$resultcid = mysqli_query($con,$querycid);
$rowcid = mysqli_fetch_array($resultcid,MYSQLI_ASSOC);
$full_name=$rowcid['name'];
            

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
			<a href="view_invoices.php"><h1>Invoice POS</h1></a>
			<address>
				<?php echo $address_company;?>

			</address>
			<span style="float:right;"><img alt="" src="logo.png"></span>
		</header>
		<article><img alt="" src="pic1.jpg" width="80" height="80">
			<table class="meta">
				<tr>
					<th><span  >Date</span></th>
					<td><span style="font-weight:bold" ><?php
$originalDate = $date;
$newDate = date("d-m-Y", strtotime($originalDate));
echo $newDate;
?></span></td>
				</tr>
				<tr>
					<th><span  >Invoice #</span></th>
					<td><span  ><?php
echo $invoice;
?></span></td>
				</tr>
<tr>
					<th><span  >Name</span></th>
					<td><span  ><?php
echo $full_name;
?></span></td>
				</tr>
<tr>
					<th><span  >Details</span></th>
					<td><span  ><?php
echo $details;
?></span></td>
				</tr>
				
			</table>	
<table class="inventory">
				<thead>
					<tr>
						<th><span  >Item</span></th>
						<th><span  >Quantity</span></th>
						<th><span  >Rate</span></th>
						<th><span  >Amount</span></th>
					</tr>
				</thead>

				<tbody>
					<?php
					$query  = "select * from bill_details WHERE invoice='$invoice'";
//echo $query;
$result = mysqli_query($con, $query);

if (mysqli_affected_rows($con) != 0) {
	
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
		echo "<tr>";
		$item=$row['itemid'];
		$queryi = "select name from stock WHERE rid='$item'";
//echo $query;
$resulti = mysqli_query($con,$queryi);
$rowi = mysqli_fetch_array($resulti,MYSQLI_ASSOC);
$itemid=$rowi['name'];
	echo"<td><span>".$itemid."</span></td>";
	echo"<td><span>".$row['qty']."</span></td>";
		echo"<td><span>".$row['rate']."</span></td>";
			echo"<td><span>".$row['amount']."</span></td>";
	}
}
					?>
				</tbody>
			</table>
			
			
			
			<table class="balance">
			<tr>
					<th><span  >Discount</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $discount;
?></span></td>
				</tr><tr>
					<th><span  >Tax</span></th>
					<td><span data-prefix>  </span><span><?php
echo $tax ;
?> %</span></td>
				</tr>
				<tr>
					<th><span  >Total</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $subtotal;
?></span></td>
				</tr><tr>
					<th><span  >Paid</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $paid;
?></span></td>
				</tr><tr>
					<th><span  >Balance</span></th>
					<td><span data-prefix> <?php echo $currency_main;?> </span><span><?php
echo $subtotal-$paid;
?></span></td>
				</tr>
				
			</table><br><br><br><br><br><br><br><br><br><br>
			<span style="float:left">_________________<br><br>Receiver's Sign</span>
		</article>
		<aside>
			<h1><span  >Additional Notes</span></h1>
			<div  >
				<p>1). All members must abide our TnC / rules otherwise membership may be withdrawn. </br></br>2). The payment is not transferable and non-refundable.</br></br>3).Fee Should be submitted within 5 business days before subjected to expiration, otherwise 50  <?php echo $currency_main;?> /Day will be charged.</br></br>4).All users should dress appropriately Or as per advised.</br></br>5).Smoking is NOT permitted at the Gym site.
			</div>
		</aside><center><br><br><a href="view_mem.php">Fitness Management System  </center>
	</body>
</html>
