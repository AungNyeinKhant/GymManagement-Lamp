<?php
require 'db_conn.php';
page_protect();
if (isset($_POST['p_id'])) {
    
    $name    = rtrim($_POST['name']);
    $details = rtrim($_POST['details']);
    $date    = rtrim($_POST['date']);
    $p_id    = $_POST['p_id'];
    $file="";
	if (isset($_FILES["file"]["name"]))
	{
		$time=time();
		$target_dir = "../s_plan/";
$target_file = $target_dir . basename($time.$_FILES["file"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
rename("images","pictures");
   move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
       $file=$target_file;
  
	}
    else
	{
		$file="No Files Uploaded";
	}
    mysqli_query($con, "INSERT INTO time_table (mem_id,name,date,details,upload)
VALUES ('$p_id','$name','$date','$details','$file')");
 echo "<head><script>alert('Added');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=table_view.php'>";
} else {
    echo "<head><script>alert('Profile NOT Updated, Check Again');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=table_view.php'>";
    
}
?>
