<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>BLAD ß-Lactmase Database:A widely circulated ß-Lactmases</title>
<meta name="description" content="your description goes here">
<meta name="keywords" content="your,keywords,goes,here">
<link rel="stylesheet" href="../css/style.css">
<script type="text/javascript" src="./jquery-1.6.4.min.js"></script>
<script type="text/javascript" src="./jquery.effects.core.min.js"></script>
<script type="text/javascript" src="./jquery.effects.blind.min.js"></script>
<script type="text/javascript" src="./jquery.effects.bounce.min.js"></script>
<script type="text/javascript" src="./jquery.effects.clip.min.js"></script>
<script type="text/javascript" src="./jquery.effects.drop.min.js"></script>
<script type="text/javascript" src="./jquery.effects.fold.min.js"></script>
<script type="text/javascript" src="./jquery.effects.scale.min.js"></script>
<script type="text/javascript" src="./jquery.effects.slide.min.js"></script>
<script type="text/javascript" src="./wb.slideshow.min.js"></script>
<script type="text/javascript">
$(document).ready(function()
{
   $("#SlideShow1").slideshow(
   {
      interval: 4000,
      type: 'sequence',
      effect: 'blind',
      direction: 'horizontal',
      effectlength: 2000
   });
});
</script>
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
  <div align="justify"><span style="color:#EEEEEE;font-family:tahoma;font-size:14px;"><div style="text-align:justify">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </div></span></div>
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
<?php
  include("Config.php");

$Type=$_POST['C1'];
$Var=$_POST['C2'];

 if($Type=="" || $Type==null)
   {
     echo "<script type='text/javascript'>location='pdbs.php'</script>";
   
   }

$count=0;
$query="";
    if($Var!="Any")
	{
   $query="select * from pdbs where Type='$Type' and Variant='$Var'";
   }
   else
   {
    $query="select * from pdbs where Type='$Type'";
   }
   $xyz=mysqli_query($conn,$query) or die("Error in query");
?>


<?php
$lmar=35;
$tmar=445;

while($result=mysqli_fetch_array($xyz))
{

?>

<div id="Layer1" style="position:absolute;left:<?php echo $lmar;?>px;top:<?php echo $tmar;?>px;width:75px;height:36px;z-index:4;" title="">
<div id="Layer2" style="position:absolute;left:2px;top:3px;width:72px;height:31px;z-index:1;" title="">
<div id="wbv_Text1" style="position:absolute;left:5px;top:2px;width:63px;height:16px;text-align:center;z-index:0;">
<span style="color:#FFFFFF;font-family:Arial;font-size:13px;"><strong><a style="color:#FFFFFF" href="pdbs_view.php?id=<?php echo $result['PDB_ID']; ?>" ><?php  echo $result['PDB_ID']?></a></strong><br>

<span style="font-size:9px"><?php echo $result['Type'];?>-<?php echo $result['Variant']; ?></span>
</span></div>
</div>
</div>

<?php

$count++;
$lmar+=80;
if($count==8||$count==16||$count==24||$count==32||$count==40||$count==48||$count==56||$count==64||$count==72)
{
$tmar+=45;
$lmar=35;
}
}
?>

<hr id="Line1" style="margin:0;padding:0;position:absolute;left:30px;top:399px;width:716px;height:23px;z-index:13;">
<div id="wb_Text4" style="position:absolute;left:41px;top:403px;width:291px;height:16px;z-index:14;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>PDB ID Search Results</strong></span></div>
<div id="wb_Text5" style="position:absolute;left:31px;top:347px;width:420px;height:16px;z-index:15;">
<span style="color:#555555;font-family:Arial;font-size:13px;">Type&nbsp; </span><span style="color:#FF6820;font-family:Tahoma;font-size:13px;"><strong><?php echo $Type;?> </strong></span><span style="color:#555555;font-family:Arial;font-size:13px;">&nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; Variant&nbsp;&nbsp; </span><span style="color:#FF6820;font-family:Tahoma;font-size:13px;"><strong><?php echo $Var;?></strong></span><span style="color:#555555;font-family:Arial;font-size:13px;">&nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; Total Structure&nbsp; </span><span style="color:#FF6820;font-family:Arial;font-size:13px;"><strong><?php echo $count;?></strong></span></div>
<div id="wb_Shape4" style="position:absolute;left:754px;top:334px;width:229px;height:209px;z-index:16;padding:0;">
<img src="../images/img0069.gif" id="Shape4" alt="" title="" style="border-width:0;width:229px;height:209px;"></div>
<div id="SlideShow1" style="position:absolute;left:756px;top:346px;width:221px;height:190px;z-index:17;">
<img style="border-width:0;left:0px;top:0px;width:221px;height:190px;" src="../images/img1.PNG" alt="" title="">
<img style="border-width:0;left:0px;top:0px;width:221px;height:190px;display:none;" src="../images/img2.PNG" alt="" title="">
<img style="border-width:0;left:0px;top:0px;width:221px;height:190px;display:none;" src="../images/img3.PNG" alt="" title="">
</div>
</div>
</body>
</html>



