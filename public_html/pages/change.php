<?Php

  include("Config.php");

  $acc=trim($_GET['txtnacc']);
  echo $acc;
  $query="select * from sequence where Nucleotide_Acc_No='$acc'";
  echo "<br>".$query;
  $xyz=mysqli_query($conn,$query) or die("Error");
  $result=mysqli_fetch_array($xyz);
  if($result)
    {
	 // echo "Error Run";
	  $class=$result['Class'];
	  if($class=='')
	      $class='NA';
	  $cat=$result['Category'];
	  if($cat=='')
	      $cat='NA';
	  $prta=$result['Protein_Acc_No'];
	  if($prta=='')
	      $prta='NA';
	  $plk=$result['P_Link'];
	  if($plk=='')
	      $plk='NA';
	  $src=$result['Source'];
	  if($src=='')
	      $src='NA';
	  $cnt=$result['Country'];
	  if($cnt=='')
	      $cnt='NA';
	  $ref=$result['Ref'];
	   if($ref=='')
	      $ref='NA';
	    	  
	  $rel=$result['R_Link'];
	  if($rel=='')
	      $rel='NA';
	  $sta=$result['Status'];
	  if($sta=='')
	      $sta='NA';
	  $nac=$result['Nucleotide_Acc_No'];
	  if($nac=='')
	      $nac='NA';
	  $nal=$result['N_Link'];
	  if($nal=='')
	      $nal='NA';
	  $type=$result['Type'];
	  if($type=='')
	      $type='NA';
	  $gen=$result['Genome'];
	  if($gen=='')
	      $gen='NA';
	  $gnm=$result['G_Name'];
	  if($gnm=='')
	      $gnm='NA';
	  $seq="NA";
	  
	  $query2="insert into genome values('$class','$cat','$prta','$plk','$src','$cnt','$ref','$rel','$sta','$nac','$nal','$type','$gen','$gnm','$seq')";
	  echo "<br>".$query2;
	  $xyz2=mysqli_query($conn,$query2) or die("Error in second");
	} 

    

?>

<h2>Tranfer Successfull</h2>
Another Tranfer? <a href='trans.html'>Yes</a>

