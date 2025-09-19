<?php
include 'db_conn.php';
page_protect();
$msgid = $_POST['id'];
if (strlen($msgid) > 0) {
    mysqli_query($con, "DELETE FROM stock WHERE rid='$msgid'");
    echo "<html><head><script>alert('Product Deleted');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=view_stock.php'>";
} else {
    echo "<html><head><script>alert('ERROR,');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=view_stock.php'>";
}
mysqli_close($con);

?>

