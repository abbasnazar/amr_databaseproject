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
<?php

include("Config.php");
$id=$_GET['id'];

 if($id=="" || $id==null)
   {
     echo "<script type='text/javascript'>location='pdbs.php'</script>";
   
   }
$query="select * from pdbs where PDB_ID='$id'";

$xyz=mysqli_query($conn,$query) or die("Error in query");

$result=mysqli_fetch_array($xyz);





?>
<div id="container">
<div id="wb_Shape2" style="position:absolute; left:8px; top:895px; width:980px; height:46px; z-index:1; padding:0;background-color: #4bb3a8;"></div>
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
<div id="wb_Text26" style="position:absolute; left:17px; top:910px; width:973px; height:13px; z-index:15;">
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
<div id="wb_Text1" style="position:absolute;left:24px;top:377px;width:378px;height:16px;z-index:11;">
&nbsp;</div>
<hr id="Line1" style="margin:0;padding:0;position:absolute;left:33px;top:367px;width:924px;height:23px;z-index:12;">
<div id="wb_Text4" style="position:absolute;left:41px;top:370px;width:291px;height:16px;z-index:13;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong><?php  echo $id; ?></strong></span></div>
<div id="wb_Shape4" style="position:absolute;left:708px;top:406px;width:248px;height:230px;z-index:14;padding:0;">
<img src="images/img0073.gif" id="Shape4" alt="" title="" style="border-width:0;width:248px;height:230px;"></div>
<div id="wb_Image2" style="position:absolute;left:710px;top:412px;width:230px;height:206px;z-index:15;padding:0;">
<?php

if($result)
{
?>
<img src="<?php  echo $result['Structure']; ?>" id="Image2" alt="" border="0" style="width:240px;height:216px;"></div>
<table style="position:absolute;left:37px;top:405px;width:649px;height:413px;z-index:16;" cellpadding="0" cellspacing="1" id="Table2">
<tr>
<td colspan="2" style="background-color:#006699;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:20px;">
<div><span style="color:#FFFFFF;font-family:Arial;font-size:13px;"><strong> Summary</strong></span></div></td>
</tr>
<tr>
<td width="105" style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">PDBID</span></div></td>
<td width="537" style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:20px; size:10px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><a href="pdbs/<?php  echo $result['PDB_ID']; ?>.pdb"><?php  echo $result['PDB_ID']; ?>&nbsp;</a></span></td>
</tr>
<tr>
  <td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:20px;"><span style="color:#000000;font-family:Arial;font-size:13px;">Gene</span></td>
  <td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:18px;"><span style="color:#000000;font-family:Arial;font-size:11px;">Beta-Lacatamase&nbsp;</span></td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:18px;">
<div><span class="style1" style="background-color: transparent;color: #EEEEEE">Organism</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:18px;">
<div><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Organism']; ?>&nbsp;</span></div></td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Type</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Type']; ?>&nbsp;</span></div></td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:18px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Variant</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:18px;">
<div><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Variant']; ?>&nbsp;</span></div></td>
</tr>
<tr>
  <td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:18px;"><span style="color:#000000;font-family:Arial;font-size:13px;">Classification</span></td>
  <td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Classification']; ?>&nbsp;</span>&nbsp;</td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Class</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">A </span></div></td>
</tr>
<tr>
<td nowrap style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:middle;width:50px;height:144px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Sequence</span></div></td>
<th style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:144px; width:300px; max-width:300px;;">
<div style="width:200px;"><span style=" text-align:justify;color:#000000;font-family:Arial;font-size:10px;"><?php  echo $result['Sequence']; ?>&nbsp;</span></div><br><br><a href="seqgenerate.php?id=<?php  echo $result['PDB_ID']; ?>&seq=<?php  echo $result['Sequence']; ?>"/><input type="button" value="Download Sequence" style="background-color: #4bb3a8;color:#EEEEEE; /></a></th>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Mutation</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Mutation']; ?>&nbsp;</span>&nbsp;</td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Active Site</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Active site']; ?>&nbsp;</span>&nbsp;</td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Ligand</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><a href="ligandshow.php?id=<?php  echo $result['PDB_ID']; ?>"><?php  echo $result['Ligand']; ?>&nbsp;</a></span>&nbsp;</td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Uniprot ID</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><a href="<?php  echo $result['Uniprot link']; ?>"> <?php  echo $result['Uniprot Id']; ?>&nbsp;</a></span>&nbsp;</td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Reference</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><a href="<?php echo $result['Ref link']; ?>" > <?php  echo $result['References']; ?>&nbsp;</a></span>&nbsp;</td>
</tr>
<tr>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;width:50px;height:22px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">Method</span></div></td>
<td style="background-color:transparent;border:1px #C0C0C0 solid;text-align:left;vertical-align:top;height:22px;"><span style="color:#000000;font-family:Arial;font-size:11px;"><?php  echo $result['Method']; ?>&nbsp;</span>&nbsp;</td>
</tr>
</table>
<div id="wb_Text5" style="position:absolute;left:751px;top:642px;width:203px;height:13px;z-index:17;">
<span style="color:#555555;font-family:Tahoma;font-size:11px;"><strong>Fig. of <?php  echo $result['PDB_ID']; ?> Structure</strong></span></div>
</div>
<?php
}
?>
</body>
</html>