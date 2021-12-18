<?php session_start();?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>Untitled Page</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div id="container">
<div id="wb_Shape2" style="position:absolute; left:8px; top:830px; width:980px; height:46px; z-index:1; padding:0;background-color: #4bb3a8;"></div>
<div id="wb_Shape1" style="position:absolute;left:8px;top:141px;width:980px;height:185px;z-index:2;margin: 3px 0px 0px 0px;background-color:#4bb3a8;"></div>
<div id="wb_Text2" style="position:absolute;left:42px;top:33px;width:952px;height:33px;z-index:3;">
<span style="color:#4bb3a8;font-family:inherit;font-size:37px;"><strong>BLAD &#223;&#045;</strong></span><span style="color:#666666;font-family:inherit;font-size:37px;"><strong>Lactamase Database 2.0</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:88px;top:87px;width:952px;height:19px;z-index:4;">
<span style="color:#666666;font-family:tahoma;font-size:16px;">A comprehensive database of widely circulated &#223;-Lactamases</span></div>
<div id="wb_Text6">
<span style="color:#EEEEEE;"><strong>Welcome to &#223;-Lactamase</strong></span></div>
<div id="wb_Text7">
  <div align="justify"><span style="color:#EEEEEE;"><div style="text-align:justify">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </div></span></div>
</div>
<div id="wb_Text26" style="position:absolute; left:17px; top:851px; width:973px; height:13px; z-index:15;">
<span style="color:#EEEEEE; font-family:tahoma; font-size:10px;">  © 2020 Dr. Asad U Khan & developer Syed Nazar Kazmi All rights reserved</span>7</div>
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:20;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_TabMenu1" style="position:absolute;left:8px;top:116px;width:761px;height:35px;z-index:16;overflow:hidden;">
<ul id="TabMenu1">
<li><a href="../index.php">Home</a></li>
<li><a href="database.php">Database</a></li>
<li><a href="resistance.php">Resistance</a></li>
<li><a href="pdbs.php">PDBS</a></li>
<li><a href="genome.php">Genome</a></li>
<li><a href="contact.php">Contact Us</a></li>
<li><a href="feedback.php">Feedback</a></li>
</ul>
</div>
<div id="Layer1" style="position:absolute; left:25px; top:131px; width:159px; height:47px; z-index:8;" title="">
</div>
<div id="wb_Text1" style="position:absolute; left:53px; top:143px; width:176px; height:18px; z-index:9;">
<span style="color:#FFD700;font-family:Arial;font-size:15px;"><strong><a style="color:#C00;" href="blast.php" target="_parent">Reset BLAST</a></strong></span></div>
<div id="Layer3" style="position:absolute; left:218px; top:129px; width:145px; height:47px; z-index:10;" title="">
</div>
<?php
$fname=$_SESSION['fname'];

?>


<div id="wb_Text5" style="position:absolute; left:248px; top:144px; width:120px; height:18px; z-index:11;">
<span style="color:#000000;font-family:Arial;font-size:15px;"><strong><a style="color:#33F;" href="dl.php?filename=<?php echo $fname; ?>">Save Results</a></strong></span></div>







</body>
</html>