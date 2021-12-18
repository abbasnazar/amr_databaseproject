<?php

  session_start();
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>BLAD ß-Lactmase Database:A widely circulated ß-Lactmases</title>
<meta name="description" content="your description goes here">
<meta name="keywords" content="your,keywords,goes,here">
<link rel="stylesheet" href="../css/style.css">
<script type="text/javascript">
function showvalue(val)
{
 alert(val);
}
function target_popup(form) {
    window.open('', 'formpopup', 'width=400,height=400,scrollbars');
    form.target = 'formpopup';
	window.open("http://blast.ncbi.nlm.nih.gov/Blast.cgi?PROGRAM=blastn&BLAST_PROGRAMS=megaBlast&PAGE_TYPE=BlastSearch&SHOW_DEFAULTS=on&LINK_LOC=blasthome");
	target='formpopup';
}

function checkValue(theForm)
{
 if (theForm.protein[].checked != true)
   {
      alert("Please select sequence for alignment");
      return false;
   }
   return true;	

}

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
  <div align="justify"><span style="color:#EEEEEE;"><div style="text-align:justify">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </div></span></div>
</div>
<div id="wb_Text26" style="position:absolute; left:17px; top:851px; width:973px; height:13px; z-index:15;">
<span style="color:#EEEEEE; font-family:tahoma; font-size:10px;">  © 2020 Dr. Asad U Khan & developer Syed Nazar Kazmi All rights reserved</span>7</div>
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:14;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_Form1" style="position:absolute;left:28px;top:396px;width:945px;height:550px;z-index:16;">
<form name="Form1" method="post" action="deck.php"  id="Form1">

<?php
   $class=$_SESSION['class'];
  $source=$_SESSION['source'];
  $country=$_SESSION['country'];
  $subtype=$_SESSION['subtype'];
  $vart=$_SESSION['vart'];
  
   /*if($class=="" || $class==null)
   {
     echo "<script type='text/javascript'>location='database.php'</script>";
   
   }*/


  include("Config.php");
  $query="";

  if($source=="Any" && $country=="Any" && $subtype=="Any" && $vart=="Any")
  {
  $query="select * from sequence where Class='$class'";
  $myq="SELECT COUNT(*) as num from sequence where Class='$class'";
  }
  else if($source!="Any" && $country=="Any" && $subtype=="Any" && $vart=="Any")
  {
  	$query="select * from sequence where Class='$class' and Source='$source'";
  	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Source='$source'";
  }
else if($source=="Any" && $country!="Any" && $subtype=="Any" && $vart=="Any")
{
	$query="select * from sequence where Class='$class' and Country='$country'";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Country='$country'";
}
else if($source=="Any" && $country=="Any" && $subtype!="Any" && $vart=="Any")
{
	$query="select * from sequence where Class='$class' and Type='$subtype'";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Type='$subtype'";
}
else if($source=="Any" && $country=="Any" && $subtype=="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Category='$vart'";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Category='$vart'";
}
else if($source!="Any" && $country!="Any" && $subtype=="Any" && $vart=="Any")
{
	$query="select * from sequence where Class='$class' and Source='$source' and Country='$country' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Source='$source' and Country='$country'";
}
else if($source!="Any" && $country=="Any" && $subtype!="Any" && $vart=="Any")
{
	$query="select * from sequence where Class='$class' and Source='$source' and Type='$subtype' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Source='$source' and Type='$subtype'";
}
else if($source!="Any" && $country=="Any" && $subtype=="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Source='$source' and Category='$vart' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Source='$source' and Category='$vart'";
}
else if($source=="Any" && $country!="Any" && $subtype=="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Country='$country' and Category='$vart' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Country='$country' and Category='$vart'";
}
else if($source=="Any" && $country!="Any" && $subtype!="Any" && $vart=="Any")
{
	$query="select * from sequence where Class='$class' and Country='$country' and Type='$subtype' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Country='$country' and  Type='$subtype'";
}
else if($source=="Any" && $country=="Any" && $subtype!="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Category='$vart' and Type='$subtype' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Category='$vart' and  Type='$subtype'";
}
else if($source=="Any" && $country!="Any" && $subtype!="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Category='$vart' and Type='$subtype' and Country='$country' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Category='$vart' and  Type='$subtype' and Country='$country'";
}
else if($source!="Any" && $country=="Any" && $subtype!="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Category='$vart' and Type='$subtype' and Source='$source' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Category='$vart' and  Type='$subtype' and Source='$source'";
}
else if($source!="Any" && $country!="Any" && $subtype=="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Category='$vart' and Country='$country' and Source='$source' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Category='$vart' and  Country='$country' and Source='$source'";
}
else if($source!="Any" && $country!="Any" && $subtype!="Any" && $vart=="Any")
{
	$query="select * from sequence where Class='$class' and Country='$country' and Type='$subtype' and Source='$source' ";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Country='$country' and  Type='$subtype' and Source='$source'";
}
else if($source!="Any" && $country!="Any" && $subtype!="Any" && $vart!="Any")
{
	$query="select * from sequence where Class='$class' and Category='$vart' and Type='$subtype' and Source='$source' and Country='$country'";
	$myq="SELECT COUNT(*) as num from sequence where Class='$class' and Category='$vart' and  Type='$subtype' and Source='$source' and Country='$country'";
}


  $total_pages = mysqli_fetch_array(mysqli_query($conn,$myq));
  $total_pages = $total_pages['num'];

  $total_rec=0;
	$amit=0;
	$adjacents = 1;


	$Records_total=mysqli_query($conn,$query);
	while($xyz1 = mysqli_fetch_array($Records_total))
	{
		$total_rec++;


	}

  $targetpage = "showResults.php"; 	//your file name  (the name of this file)
	$limit = 20; 								//how many items to show per page
	$page = $_GET['page'];
	if($page)
		$start = ($page - 1) * $limit; 			//first item to display on this page
	else
		$start = 0;								//if no page var is given, set start to 0

	/* Get data. */
//	$sql = $myq1."LIMIT $start, $limit";
 $show=($page-1)*20;
 $navigate="Showing &nbsp;".$show."&nbsp;-&nbsp;".($show+20)."&nbsp;out of &nbsp;".$total_rec;

	$myq1="".$query." LIMIT $start, $limit ";
	//echo $myq1;
	$result1 = mysqli_query($conn,$myq1);

	/* Setup page vars for display. */
	if ($page == 0) $page = 1;					//if no page var is given, default to 1.
	$prev = $page - 1;							//previous page is page - 1
	$next = $page + 1;							//next page is page + 1
	$lastpage = ceil($total_pages/$limit);		//lastpage is = total pages / items per page, rounded up.
	$lpm1 = $lastpage - 1;						//last page minus 1

	$pagination = "";
	if($lastpage > 1)
	{
		$pagination .= "<div class=\"pagination\">";
		//previous button
		if ($page > 1)
			$pagination.= "<a href=\"$targetpage?page=$prev\">« previous</a>";
		else
			$pagination.= "<span class=\"disabled\">« previous</span>";

		//pages
		if ($lastpage < 7 + ($adjacents * 2))	//not enough pages to bother breaking it up
		{
			for ($counter = 1; $counter <= $lastpage; $counter++)
			{
				if ($counter == $page)
					$pagination.= "<span class=\"current\">$counter</span>";
				else
					$pagination.= "<a href=\"$targetpage?page=$counter\">$counter</a>";
			}
		}
		elseif($lastpage > 5 + ($adjacents * 2))	//enough pages to hide some
		{
			//close to beginning; only hide later pages
			if($page < 1 + ($adjacents * 2))
			{
				for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++)
				{
					if ($counter == $page)
						$pagination.= "<span class=\"current\">$counter</span>";
					else
						$pagination.= "<a href=\"$targetpage?page=$counter\">$counter</a>";
				}
				$pagination.= "...";
				$pagination.= "<a href=\"$targetpage?page=$lpm1\">$lpm1</a>";
				$pagination.= "<a href=\"$targetpage?page=$lastpage\">$lastpage</a>";
			}
			//in middle; hide some front and some back
			elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
			{
				$pagination.= "<a href=\"$targetpage?page=1\">1</a>";
				$pagination.= "<a href=\"$targetpage?page=2\">2</a>";
				$pagination.= "...";
				for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
				{
					if ($counter == $page)
						$pagination.= "<span class=\"current\">$counter</span>";
					else
						$pagination.= "<a href=\"$targetpage?page=$counter\">$counter</a>";
				}
				$pagination.= "...";
				$pagination.= "<a href=\"$targetpage?page=$lpm1\">$lpm1</a>";
				$pagination.= "<a href=\"$targetpage?page=$lastpage\">$lastpage</a>";
			}
			//close to end; only hide early pages
			else
			{
				$pagination.= "<a href=\"$targetpage?page=1\">1</a>";
				$pagination.= "<a href=\"$targetpage?page=2\">2</a>";
				$pagination.= "...";
				for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
				{
					if ($counter == $page)
						$pagination.= "<span class=\"current\">$counter</span>";
					else
						$pagination.= "<a href=\"$targetpage?page=$counter\">$counter</a>";
				}
			}
		}

		//next button
		if ($page < $counter - 1)
			$pagination.= "<a href=\"$targetpage?page=$next\">next »</a>";
		else
			$pagination.= "<span class=\"disabled\">next »</span>";
		$pagination.= "</div>\n";
	}


 // $xyz=mysqli_query($conn,$query) or
//  die("Error in query");



?>



<div id="wb_Text4" style="position:absolute;left:22px;top:56px;width:331px;height:19px;z-index:0;">
<span style="color:#003399;font-family:Arial;font-size:17px;"><strong>Total &nbsp;<?php echo $total_rec; ?> </strong></span><span style="color:#003399;font-family:Arial;font-size:13px;"><strong>Sequences Found</strong></span></div>

<div id="wb_Text4" style="position:absolute;left:380px;top:-30px;width:531px;height:19px;z-index:0;">
<span style="color:#000000;font-family:Tahoma;font-size:12px;">Class : <strong><?php echo $class; ?></strong>,&nbsp;SubType:<strong><?php echo $subtype; ?></strong>,&nbsp;Country:<strong><?php echo $country; ?></strong>
,Source:&nbsp;<strong><?php echo $source; ?></strong></span></div>

<div id="wb_Text4" style="position:absolute;left:830px;top:-30px;width:150px;height:19px;z-index:0;">
<span style="color:#009300;font-family:Arial;font-size:17px;"><a style="color:#FF6600" href="database.php"><strong>Modify Search</strong></a></span></div>

<div id="wb_Text4" style="position:absolute;left:320px;top:19px;width:331px;height:19px;z-index:0;">
<span style="color:#333333;font-family:Arial;font-size:12px;"><?php echo $navigate; ?> </span></div>

<div id="wb_Text5" style="position:absolute;left:600px;top:5px;width:620px;height:16px;z-index:1;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><?php echo "<center>" . $pagination . "</center>" ?></span></div>

<input type="submit" id="Sub" name="Sub" value="Blast" style="position:absolute;left:14px;top:-21px;width:101px;height:31px; background-color: #4bb3a8; color: #EEEEEE;z-index:4;">
<input type="submit" id="Sub" name="Sub" value="Blad Restrict" style="position:absolute;left:146px;top:-21px;width:101px;height:31px;background-color: #4bb3a8; color: #EEEEEE;z-index:4;">
</div>
<table style="position:absolute; left:21px; top:434px; width:944px; height:43px; z-index:17;" cellpadding="0" cellspacing="3" id="Table1">
<tr>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:30px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Class</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:70px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>SubType</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:180px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Source</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:108px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Country</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:148px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Nucleotide Acc No</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:118px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Protein AccNo</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:68px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Status</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Reference</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:32px;height:22px;"><div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Export</u></strong></span></div></td>
</tr>

<?php
 while($result=mysqli_fetch_array($result1))
  {
?>
<tr bgcolor="#CCCCCC">

<?php
$str=$result['Source'];
$str=substr($str,0,20);

?>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:30px;height:18px;"><span class="style2">&nbsp; <?php echo "".$result['Class']."";?></span></td>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:70px;height:18px;"><span class="style2">&nbsp;<?php echo "".$result['Type']."";?>-<?php echo "".$result['Category']."";?></span></td>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:180px;height:18px;"><span class="style2">&nbsp;<?php echo "".$str."";?></span></td>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:108px;height:18px;"><span class="style2">&nbsp;
  <?php  echo "".$result['Country'].""; ?>
</span></td>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:130px;height:18px;"><span class="style2"><a style="color:#333333" href="<?php echo "".$result['N_Link'].""; ?>">&nbsp;<?php echo "".$result['Nucleotide_Acc_No']."";?></a></span></td>

</td>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:118px;height:18px;"><span class="style2"><a style="color:#333333" href="<?php echo "".$result['P_Link'].""; ?>">&nbsp;<?php echo "".$result['Protein_Acc_No']."";?></a></span></td>

<td style="background-color:transparent;text-align:center;vertical-align:top;width:68px;height:18px;"><span class="style2">&nbsp;
  <?php  echo "".$result['Status']."";?>
</span></td>

<td style="background-color:transparent;text-align:center;vertical-align:top;height:18px; width:68px;"><span class="style2">&nbsp;
 <a  style="color:#333333" href="<?php echo "".$result['R_Link'].""; ?>"> <?php  echo "".trim($result['Ref'])."";?></a>
</span></td>


<td style="background-color:transparent;text-align:center;vertical-align:top;width:32px;height:22px;"><span class="style2"><a style="color:blue;" href="export_sequence.php?PID=<?php echo "".$result['Protein_Acc_No'].""?>">Export</a></span></td>
</tr>

<?php
}
?>
</table>
</form>
<div id="wb_TabMenu1" style="position:absolute;left:9px;top:116px;width:761px;height:35px;z-index:16;overflow:hidden;">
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
</div>
</body>
</html>