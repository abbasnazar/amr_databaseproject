


<?php

$protein=$_POST['protein'];
$bval=$_POST['Sub'];
$len=count($protein);
if($bval=='BladAlign')
{
$p0=$protein[0];
$p1=$protein[1];	
/*if($len>2 || $len<2)
{
//echo "<script type='text/javascript'> alert('Please select at least or any two sequences for alignment'); history.back();</script>";
}
else
{*/
 echo "<script type='text/javascript'> location='alignment.php?p0=".$p0."& p1=".$p1."'</script>";	
//}
	
}
if($bval=='Blad Restrict')
{
  $p0=$protein[0];	
 /* if($len>1 || $len<1)
{
echo "<script type='text/javascript'> alert('Please select at least or any one sequence for Restriction'); history.back();</script>";
}
else
{*/
 echo "<script type='text/javascript'> location='code.php?p0=".$p0."'</script>";	
//}
	
}

if($bval=='Blast')
{

 	echo "<script type='text/javascript'> location='blast.php'</script>";
}
?>


	
	
	
	



//echo $len;
//echo $bval;











?>
