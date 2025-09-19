
<?php
include('db_conn.php');
if ($_POST['id']) {
    $id = $_POST['id'];
    
    $query = "select * from mem_types WHERE mem_type_id='$id'";
    
    //echo $query;
    $result = mysqli_query($con, $query);
    
    if (mysqli_affected_rows($con) != 0) {
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            
            echo "Total Cost :<input type='text' name='total' id='textfield11' class='input-small' data-rule-required='true' data-rule-minlength='1'value='" . $row['rate'] . "' maxlength='10' onKeyPress='return checkIt(event)'><br><br><p>Discount (If Any) :<input type='text' name='discount' id='textfield21' class='input-small' data-rule-required='true' data-rule-minlength='1' value='0' maxlength='10' onchange='myFunction()' onKeyPress='return checkIt(event)'><br><br><p>Fees :<input type='text' name='fees' id='fees' class='input-small' data-rule-required='true' data-rule-minlength='1' value='0' maxlength='10' onchange='myFunction()' onKeyPress='return checkIt(event)'><br><br>Total Paid: :<input type='text' name='paid' id='textfield31' class='input-small' data-rule-required='true' data-rule-minlength='1'  onKeyPress='return checkIt(event)' maxlength='10'>";
            
        }
    }
}


?>