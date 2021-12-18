<?php
session_start();

$fname=$_SESSION['fname'];
?>



<frameset rows="255,900" border="0">
<frame src="output.php" scrolling="no"/>
<frame src="<?php echo $fname;?>"/>
</frameset><noframes></noframes>
