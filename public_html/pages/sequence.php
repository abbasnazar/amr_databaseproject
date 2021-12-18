<?php  
include("data.php");
$query="select * from fastatest";
$xyz=mysqli_query($conn,$query) or die("Error in query");
?>


<?php

while($row=mysqli_fetch_array($xyz))
{
   
     echo "".$row['UniprotID']; 
     $ID=$row['UniprotID'];

    
?>
<div>
<?php
     $data=file_get_contents("http://www.uniprot.org/uniprot/$ID.fasta");
     echo "Reterive Sequence = ".$data;
     $pos = strpos($data, "=");
     echo "<br>Last Occurence of ".$pos;
     $pos2 = strrpos($data, "=", $pos+1);
     echo "<br>Last Occurence of ".$pos2;
     /*

     $rest = substr($data, $pos+2);
     echo"<br>Final Sequence= ".$rest;
     if($ID!="NA")
     {
     $query2="update pdb set Sequence='$rest' where UniprotID='$ID'";
     $xyz1=mysqli_query($conn,$query2) or die("Error in query");
     echo "Updated";
     }*/
?>

   </div>
  

<?php
 

  //echo "Generated".$data;




}



?>
