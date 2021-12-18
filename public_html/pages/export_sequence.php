<?php
  session_start();
  $id=$_GET['PID'];
   
    include("Config.php");
    $Data="";
    $query="select * from sequence where Protein_Acc_No='$id'";
      
    $xyz=mysqli_query($conn,$query)or die("Error in query");
    $result=mysqli_fetch_array($xyz);
	if($result)
	{
	   $Data.=" Class=>".$result['Class'];
	   $Data.="\n Type=>".$result['Type']."-".$result['Category'];
	   $Data.="\n Protein=>".$result['Protein_Acc_No'];
	   	
	   $Data.="\n Source=>".$result['Source'];	
	   $Data.="\n Country=>".$result['Country'];	
	   $Data.="\n Status=>".$result['Status'];	
	   $Data.="\n Nucleotide=>".$result['Nucleotide_Acc_No'];	
	   
	   $Data.="\n Nuclelotide Sequence=>".$result['nu_sequence'];	
	}
      
      

  $fname=$id.".txt";

$file=fopen($fname,"w")or die("Error in file writing");
fwrite($file,$Data);
fclose($file);

$_SESSION['fname']=$fname;
?>
<center><a onclick="history.back();" >Back to Search Results</a></center>
<?php
echo "<script type='text/javascript'> location='download.php?filename=$fname';</script>";
?>


