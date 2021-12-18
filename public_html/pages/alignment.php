<?php
$protien[0]=$_GET['p0'];
$protien[1]=$_GET['p1'];

include("Config.php");
$arr="";
for($i=0;$i<2;$i++)
{
	$prta=$protien[$i];
	$query="select * from sequence where Protein_Acc_No='$prta'";
	$xyz=mysqli_query($conn,$query) or die("Error in query");
	$result=mysqli_fetch_array($xyz);
	if($result)
	{
	  $arr[$i]=$result['Sequence'];	
	}
	
}
?>




<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>BLAD ß-Lactmase Database:A widely circulated ß-Lactmases</title>
<meta name="description" content="your description goes here">
<meta name="keywords" content="your,keywords,goes,here">


<link rel="stylesheet" href="../css/style.css">

</head>
<body>
<div id="container">
<div id="wb_Shape2" style="position:absolute;left:8px;top:1176px;width:980px;height:46px;z-index:16;padding:0;">
<img src="images/img0074.gif" id="Shape2" alt="" title="" style="border-width:0;width:980px;height:46px;"></div>
<div id="wb_Shape1" style="position:absolute;left:8px;top:141px;width:980px;height:182px;z-index:17;padding:0;">
<img src="images/img0075.gif" id="Shape1" alt="" title="" style="border-width:0;width:980px;height:182px;"></div>
<div id="wb_Text2" style="position:absolute;left:42px;top:33px;width:952px;height:33px;z-index:18;">
<span style="color:#555555;font-family:tahoma;font-size:27px;"><strong>BLAD &#223;&#045;</strong></span><span style="color:#666666;font-family:Tahoma;font-size:27px;"><strong>Lactamase Database</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:47px;top:72px;width:952px;height:19px;z-index:19;">
<span style="color:#666666;font-family:tahoma;font-size:16px;">A comprehensive database of widely circulated &#223;-Lactamases</span></div>
<div id="wb_Text6" style="position:absolute;left:21px;top:167px;width:458px;height:23px;z-index:20;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:19px;"><strong>Welcome to &#223;-Lactamase</strong></span></div>
<div id="wb_Text7" style="position:absolute;left:21px;top:197px;width:519px;height:84px;z-index:21; text-align:justify;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:12px;">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </span></div>
<div id="wb_Text12" style="position:absolute;left:28px;top:339px;width:652px;height:23px;z-index:22;">
<span style="color:#555555;font-family:tahoma;font-size:19px;"><strong>Sequence Alignment</strong></span></div>
<div id="wb_Text26" style="position:absolute;left:15px;top:1195px;width:952px;height:13px;z-index:23;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:11px;"><strong>Copyright © 2012 Dr. Asad U Khan All rights reserved</strong></span></div>
<div id="wb_TabMenu1" style="position:absolute;left:8px;top:116px;width:661px;height:35px;z-index:24;overflow:hidden;">
<ul id="TabMenu1">
<li><a href="./index.html">Home</a></li>
<li><a href="database.php">Database</a></li>
<li><a href="resistance.php">Resistance</a></li>
<li><a href="pdbs.php">PDBS</a></li>
<li><a href="genome.php">Genome</a></li>
<li><a href="contact.php">Contact Us</a></li>
<li><a href="feedback.php">Feedback</a></li>
</ul>
</div>
<hr id="Line1" style="margin:0;padding:0;position:absolute;left:30px;top:369px;width:943px;height:1px;z-index:25;">
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:27;padding:0;">
  <img src="images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="Layer1" style="position:absolute;left:29px;top:379px;width:941px;height:781px;z-index:28;" title="">
<div id="wb_Form1" style="position:absolute;left:12px;top:14px;width:914px;height:706px;z-index:7;">
<form name="Form1" method="post" action="align_results.php"  id="Form1">
<div id="wb_Text4" style="position:absolute;left:9px;top:13px;width:327px;height:16px;z-index:0;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>Sequence 1&nbsp;&nbsp;&nbsp; <?php echo $protien[0];?></strong></span></div>
<textarea name="TA1" id="TextArea1" style="position:absolute;left:9px;top:39px;width:610px;height:164px;z-index:1; font-size:11px;" rows="9" cols="96" ><?php echo $arr[0];?></textarea>
<div id="wb_Text5" style="position:absolute;left:11px;top:219px;width:233px;height:16px;z-index:2;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>Sequence 2&nbsp; <?php echo $protien[1];?></strong></span></div>
<textarea name="TA2" id="TextArea2" style="position:absolute;left:13px;top:241px;width:604px;height:184px;z-index:3; font-size:11px;" rows="10" cols="95"><?php echo $arr[1];?></textarea>
<input type="submit" id="Button1" name="" value="Align" style="position:absolute;left:451px;top:443px;width:169px;height:41px;z-index:4;">
<input type="hidden" id="Editbox1" style="position:absolute;left:50px;top:450px;width:145px;height:18px;line-height:18px;z-index:5;" name="E1" value="<?php echo $protien[0];?>">
<input type="hidden" id="Editbox2" style="position:absolute;left:50px;top:482px;width:146px;height:18px;line-height:18px;z-index:6;" name="E2" value="<?php echo $protien[1];?>">
</form>
</div>
<div id="wb_Text1" style="position:absolute;left:22px;top:18px;width:455px;height:16px;z-index:8;">
&nbsp;</div>
</div>
</div>
</body>
</html>