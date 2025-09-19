<?php
include_once ('../../include/db_conn.php');
 session_start();
    global $global_id;
	$u=$_SESSION['u'];
	$p=$_SESSION['p'];
	$query = "select newid from user_data WHERE userid='$u' AND pass='$p'";

//echo $query;
$result = mysqli_query($con, $query);
if (mysqli_affected_rows($con) ==1) {
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        $global_id=$row['newid'];
		
    }
}
function page_protect()
{
   
    global $db;
	
    /* Secure against Session Hijacking by checking user agent */
    if (isset($_SESSION['HTTP_USER_AGENT'])) {
        if ($_SESSION['HTTP_USER_AGENT'] != md5($_SERVER['HTTP_USER_AGENT'])) {
            session_destroy();
            header("Location: ../../login/");
            exit();
        }
    }
    
    // before we allow sessions, we need to check authentication key - ckey and ctime stored in database
    
    /* If session not set, check for cookies set by Remember me */
    if (!isset($_SESSION['user_data']) && !isset($_SESSION['logged']) && !isset($_SESSION['auth_level']) && !isset($_SESSION['sex']) && !isset($_SESSION['full_name'])) {
        session_destroy();
        header("Location: ../../login/");
        exit();
    } else {
    }
    $a = $_SESSION['auth_level'];
    if (strpos($a, '4') !== false) {
    } else {
        header("Location: ../../login/");
    }
}
?>