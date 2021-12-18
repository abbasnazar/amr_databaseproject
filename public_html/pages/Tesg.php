<?php

  session_start();

  $class=$_POST['C1'];
  $type=$_POST['C5'];
  $country=$_POST['C3'];
  $genome=$_POST['C2'];

  $_SESSION['class']=$class;
  $_SESSION['subtype']=$type;
  $_SESSION['country']=$country;
  $_SESSION['genome']=$genome;

   //echo "class ".$class;
   //echo "<br>Type ".$type;
   //echo "<br>country ".$country;
   //echo "<br>genome ".$genome;

	   //$len=strlen("ABCD");
	  // echo $len;


  //header("showResults.php?page=1");
  ?>
  <script type="text/javascript">

    setTimeout("window.location='genomeresults.php?page=1'",3000);
</script>

    <center>
    <img src="../please_wait.gif" />
</center>