<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<?php

$conn=mysqli_connect('localhost','bladcoin_amit','abc12','bladcoin_blad') or
  die("Database not connected");


$query="select * from sequence";
$i=0;
$result=mysqli_query($conn,$query)or die("Exit");
while($xyz=mysqli_fetch_array($result))
{
     $i++; 
	  $type=$xyz['Type'];
	  $vart=$xyz['Category'];
	  
	  $myupdate="".$xyz['Type']."".$xyz['Category'];
	  	
	  $query2="update sequence set SS='$myupdate' where Type='$type' and Category='$vart'";
	  $res=mysqli_query($conn,$query2)or die("Error in query");
	  echo "done ".$i;

}



?>
<body>
</body>
</html>