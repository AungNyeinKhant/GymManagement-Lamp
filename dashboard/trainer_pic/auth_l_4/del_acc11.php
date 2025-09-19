<?php
include 'db_conn.php';
page_protect();
$msgid = $_POST['id'];
if (strlen($msgid) > 0) {
    mysqli_query($con, "DELETE FROM acc WHERE acc='$msgid'");
    echo "<html><head><script>alert('Account Deleted');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=view_acc.php'>";
} else {
    echo "<html><head><script>alert('ERROR,');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=view_acc.php'>";
}
mysqli_close($con);

?>

