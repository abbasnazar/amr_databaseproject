<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
</body>
</html>



<?php

 $conn=mysqli_connect("localhost","danish","abcd","blad");
 
 
    $query="delete from sequence where Genome='plasmid'";
	$count=0;
	
	$xyz=mysqli_query($conn,$query) or die("Error");
	
	/*while($result=mysqli_fetch_array($xyz))
	  {
		  
		  $class=$result['Class'];
		  $var=$result['Category'];
		  $prt="NA";
		  $plk="NA";
		  $src=$result['Source'];
		  $con=$result['Country'];
		  $ref=$result['Ref'];
		  $rlink=$result['R_Link'];
		  $stat=$result['Status'];
		  $nu=$result['Nucleotide_Acc_No'];
		  $nl=$result['N_Link'];
		  $type=$result['Type'];
		  $genome=$result['Genome'];
		  $gname=$result['G_Name'];
		  $seq="NA";
		  
		  
		  echo "<br>".$class;
		  echo "<br>".$var;
		  echo "<br>".$prt;
		  echo "<br>".$plk;
		  echo "<br>".$src;
		  echo "<br>".$con;
		  echo "<br>".$ref;
		  echo "<br>".$rlink;
		  echo "<br>".$stat;
		  echo "<br>".$nu;
		  echo "<br>".$nl;
		  echo "<br>".$type;
		  echo "<br>".$genome;
		  echo "<br>".$gname;
		  echo "<br>".$seq;
		  
		  
		  
		  
		  $query2="insert into genome values('$class',$var,'$prt','$plk','$src','$con','$ref','$rlink','$stat','$nu','$nl','$type','$genome','$gname','$seq')";
		  $xyz1=mysqli_query($conn,$query2) or die ("Error in sub query");  
	       if($xyz1)
		   {
			 //echo "Done";  
			 $count++;
		   }
	  
	  
	  }
 
 echo $count;
 

*/


?>