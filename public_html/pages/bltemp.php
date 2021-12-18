
<?php   session_start(); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<body>
<?php 


   $sequence=$_POST['SQ'];
   $cutoff=$_POST['G1'];


    echo $sequence;
	echo "<br>".$cutoff;

   $_SESSION['SEQ']=$sequence;
   $_SESSION['CUT']=$cutoff;
  
?>

<script type="text/javascript">

location="blastresult.php";
</script>
</body>
</html>
