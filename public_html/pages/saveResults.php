<?php
session_start();
$Result=$_POST['TA2'];
$temp=getdate();
$fname=$temp['month']."".$temp['year']."".$temp['hours']."".$temp['minutes']."".$temp['seconds'];
//echo $fname;
//echo "Data Received".$Result;
$file=fopen($fname.".txt","w")or die("Error in file writing");
fwrite($file,$Result);
fclose($file);

$_SESSION['fname']=$fname.".txt";

echo "<script type='text/javascript'> location='show.php'</script>";

?>