<?php

  session_start();

  $class=$_POST['C1'];
  $source=$_POST['C2'];
  $country=$_POST['C3'];
  $subtype=$_POST['C5'];
  $vart=$_POST['C9'];


  $_SESSION['class']=$class;
  $_SESSION['source']=$source;
  $_SESSION['country']=$country;
  $_SESSION['subtype']=$subtype;
  $_SESSION['vart']=$vart;


       	   //$len=strlen("ABCD");
	  // echo $len;


  //header("showResults.php?page=1");
  ?>
  <script type="text/javascript">


   setTimeout("window.location='showResults.php?page=1'",3000);
</script>

    <center>
    <img src="../please_wait.gif" />
   </center>