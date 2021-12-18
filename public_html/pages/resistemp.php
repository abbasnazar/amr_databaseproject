<?php
   session_start();


 $Class=$_POST['C1'];
 $Type=$_POST['C5'];
 $Resis=$_POST['CR'];
 $Name=$_POST['CR2'];
 
 
  // echo $Class;
   //echo "<br>".$Type;
   //echo "<br>".$Resis;
   //echo "<br>".$Name;
   
   $_SESSION['CL']=$Class;
   $_SESSION['TY']=$Type;
   $_SESSION['RE']=$Resis;
   $_SESSION['NM']=$Name;
  

?>

<script type="text/javascript">

 location="showresis.php?page=1";

</script>