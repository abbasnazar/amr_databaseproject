
<?php   session_start(); ?>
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
<div id="wb_Shape3" style="position:absolute;left:18px;top:335px;width:961px;height:841px;z-index:12;padding:0;">
<img src="images/img0055.gif" id="Shape3" alt="" title="" style="border-width:0;width:961px;height:841px;"></div>
<div id="wb_Shape2" style="position:absolute;left:8px;top:1178px;width:980px;height:46px;z-index:13;padding:0;">
<img src="images/img0056.gif" id="Shape2" alt="" title="" style="border-width:0;width:980px;height:46px;"></div>
<div id="wb_Shape1" style="position:absolute;left:8px;top:141px;width:980px;height:182px;z-index:14;padding:0;">
<img src="images/img0057.gif" id="Shape1" alt="" title="" style="border-width:0;width:980px;height:182px;"></div>
<div id="wb_Text2" style="position:absolute;left:42px;top:33px;width:952px;height:33px;z-index:15;">
<span style="color:#555555;font-family:tahoma;font-size:27px;"><strong>BLAD &#223;&#045;</strong></span><span style="color:#666666;font-family:Tahoma;font-size:27px;"><strong>Lactmase Database</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:47px;top:72px;width:952px;height:19px;z-index:16;">
<span style="color:#666666;font-family:tahoma;font-size:16px;">A comprehensive database of widely circulated &#223;-Lactamases</span></div>
<div id="wb_Text6" style="position:absolute;left:21px;top:167px;width:458px;height:23px;z-index:17;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:19px;"><strong>Welcome to &#223;-Lactmase</strong></span></div>
<div id="wb_Text7" style="position:absolute;left:21px;top:197px;width:519px;height:84px;z-index:18; text-align:justify;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:12px;">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </span></div>
<div id="wb_Text26" style="position:absolute;left:32px;top:1192px;width:952px;height:13px;z-index:19;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:11px;"><strong>Copyright © 2012 Dr. Asad U Khan All rights reserved</strong></span></div>
<a href="http://www.wysiwygwebbuilder.com" target="_blank"><img src="images/builtwithwwb8.gif" alt="WYSIWYG Web Builder" style="position:absolute;left:722px;top:1193px;width:88px;height:31px;border-width:0;z-index:250"></a>
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:21;padding:0;">
<img src="images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_Form1" style="position:absolute;left:28px;top:344px;width:1065px;height:825px;z-index:22;">





<form name="Form1" method="post" action="mailto:yourname@yourdomain.com" enctype="text/plain" id="Form1">
<table style="position:absolute;left:5px;top:301px;width:939px;height:63px;z-index:0;" cellpadding="0" cellspacing="1" id="Table1" border="1px">
<tr>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:178px;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>Sequences</strong></span></div>
</td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:65px;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>Type</strong></span></div>
</td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:104px;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>No of character</strong></span></div>
</td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:71px;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>Match</strong></span></div>
</td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:113px;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>MisMatch</strong></span></div>
</td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:87px;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>Identity</strong></span></div>
</td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;height:20px;">
<div><span style="color:#004040;font-family:Arial;font-size:13px;"><strong>Graphics</strong></span></div>
</td>
</tr>

<?php

   $seq=trim($_SESSION['SEQ']);
   $conn=mysqli_connect('localhost','danish','abcd','blad') or 
   die("Database not connected");
  
    $ch1=str_split($seq);
     $len=count($ch1);
	 $total=$len;
	$marks=0;
	$marks2=0;
    $query="select * from tem";
	$xyz=mysqli_query($conn,$query) or die("Error in query");
	 while($result=mysqli_fetch_array($xyz))
	 {
	    
	    $similar=0;
		$temp=0;
		$marks=0;
		$marks2=0;
		
		 $seq2=trim($result['Sequence']);
		 
		 $ch2=str_split($seq2);
		 
		 $len2=count($ch2);
       if($len2>10)
	   {
	  for($i=0;$i<$len2-1;$i++)
	  {
		if($ch1[$i]==$ch2[$i])
		$marks++; 
		
	  }
	 }
	   
	   
	  $temp=$total/100;
	  $marks2=$total-$marks;
	  $similar=intval($marks/$temp);
	  
	  if($similar>50)
	  {
	  //echo "Total Marks".$total;
    //  echo "<br>Obtain marks".$marks;
	  
	 // echo "<br>Similarity&nbsp;&nbsp;&nbsp;".$similar."%";
	 
 

?>
<tr>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:178px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;"><a href="<?php echo $result['P_Link'];?>"> <?php echo $result['Protien_Acc_No'];?></a></span></div>
</td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:65px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;">TEM</span></div>
</td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:104px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;"><?php echo $len; ?></span></div>
</td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:71px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;"><?php echo $marks; ?></span></div>
</td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:113px;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;"><?php echo $marks2; ?></span></div>
</td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:87px;height:20px;">
<div style="line-height:16px;"><span style="color:#000000;font-family:Arial;font-size:13px;"><?php echo $similar; ?>%</span></div>
</td>
<?php
if($similar>100)
 $im="img90.png";
else if($similar>60 && $similar<100)
 $im="img61.png";
else if($similar>40 && $similar<60)
 $im="img40.png";
 
 





?>
<td style="background-color:transparent;text-align:center;vertical-align:center;height:20px;">
<div><span style="color:#000000;font-family:Arial;font-size:13px;"><img src="<?php echo $im; ?>" width="130px" height="10px"></span></div>
</td>
</tr>

<?php
}
}
	
	

?>



</table>





<div id="wb_Shape4" style="position:absolute;left:175px;top:208px;width:559px;height:26px;z-index:1;padding:0;">
<img src="images/img0058.gif" id="Shape4" alt="" title="" style="border-width:0;width:559px;height:26px;"></div>
<div id="wb_Shape5" style="position:absolute;left:176px;top:209px;width:173px;height:24px;z-index:2;padding:0;">
<img src="images/img0059.png" id="Shape5" alt="" title="" style="border-width:0;width:173px;height:24px;"></div>
<div id="wb_Shape6" style="position:absolute;left:348px;top:209px;width:169px;height:24px;z-index:3;padding:0;">
<img src="images/img0060.png" id="Shape6" alt="" title="" style="border-width:0;width:169px;height:24px;"></div>
<div id="wb_Shape7" style="position:absolute;left:517px;top:208px;width:216px;height:26px;z-index:4;padding:0;">
<img src="images/img0061.png" id="Shape7" alt="" title="" style="border-width:0;width:216px;height:26px;"></div>
<div id="wb_Text4" style="position:absolute;left:15px;top:9px;width:247px;height:23px;z-index:5;">
<span style="color:#666666;font-family:Verdana;font-size:19px;"><strong>Query for BLAST</strong></span></div>
<div id="wb_Text8" style="position:absolute;left:10px;top:241px;width:233px;height:19px;z-index:6;">
<span style="color:#666666;font-family:Tahoma;font-size:16px;"><strong>Statics</strong></span></div>
<div id="wb_Text9" style="position:absolute;left:358px;top:187px;width:269px;height:16px;z-index:7;">
<span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Color key for Alignment Score</strong></span></div>
<div id="wb_Text10" style="position:absolute;left:15px;top:42px;width:926px;height:134px;z-index:8;">
<?php echo $_SESSION['SEQ'];?>
</div>
<div id="wb_Text5" style="position:absolute;left:677px;top:273px;width:262px;height:16px;z-index:9;">
<span style="color:#555555;font-family:Arial;font-size:13px;">Pagination Space Do Over here</span></div>
<div id="wb_Text11" style="position:absolute;left:13px;top:276px;width:250px;height:16px;z-index:10;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>Total alignment: </strong></span><span style="color:#8B0000;font-family:Arial;font-size:13px;"><strong>340</strong></span></div>
<div id="wb_Text12" style="position:absolute;left:180px;top:276px;width:311px;height:16px;z-index:11;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>Showing results</strong> </span><span style="color:#00008B;font-family:Arial;font-size:13px;"><strong>10-20</strong></span><span style="color:#555555;font-family:Arial;font-size:13px;"> of </span><span style="color:#8B0000;font-family:Arial;font-size:13px;"><strong>340</strong> </span></div>
</form>
</div>
<div id="wb_TabMenu1" style="position:absolute;left:9px;top:115px;width:461px;height:35px;z-index:23;overflow:hidden;">
<ul id="TabMenu1">
<li><a href="./index.html">Home</a></li>
<li><a href="Database.php">Database</a></li>
<li><a href="downloads.php">Downloads</a></li>
<li><a href="contact.php">Contact Us</a></li>
<li><a href="feedback.php">Feedback</a></li>
</ul>
</div>
</div>
</body>
</html>