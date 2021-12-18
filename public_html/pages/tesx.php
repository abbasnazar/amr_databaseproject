<?php

  session_start();

  $keyword=$_POST['txtsr'];
  
  //echo $keyword;

  $_SESSION['keyword']=$keyword;
 
 
 // echo $_SESSION['keyword'];
 
  ?>
 
 
  <script type="text/javascript">


   setTimeout("window.location='showResults1.php?page=1'",3000);
</script>

    <center>
    <img src="../please_wait.gif" />
   </center>