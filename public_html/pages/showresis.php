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

</script>
</head>
<body>
<div id="container">
<div id="wb_Shape2" style="position:absolute;left:8px;top:771px;width:980px;height:46px;z-index:1;padding:0;">
<img src="../images/img0021.gif" id="Shape2" alt="" title="" style="border-width:0;width:980px;height:46px;"></div>
<div id="wb_Shape1" style="position:absolute;left:8px;top:141px;width:980px;height:185px;z-index:2;margin: 3px 0px 0px 0px;background-color:#4bb3a8;"></div>
<div id="wb_Text2" style="position:absolute;left:42px;top:33px;width:952px;height:33px;z-index:3;">
<span style="color:#4bb3a8;font-family:inherit;font-size:37px;"><strong>BLAD &#223;&#045;</strong></span><span style="color:#666666;font-family:inherit;font-size:37px;"><strong>Lactamase Database 2.0</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:88px;top:87px;width:952px;height:19px;z-index:4;">
<span style="color:#666666;font-family:tahoma;font-size:16px;">A comprehensive database of widely circulated &#223;-Lactamases</span></div>
<div id="wb_Text6">
<span style="color:#EEEEEE;"><strong>Welcome to &#223;-Lactmase</strong></span></div>
<div id="wb_Text7">
<span style="color:#EEEEEE;">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </span></div>
<div id="wb_Text26" style="position:absolute;left:32px;top:987px;width:952px;height:13px;z-index:12;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:11px;"><strong>Copyright © 2012 Dr. Asad U Khan All rights reserved</strong></span></div>
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:14;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_Text1" style="position:absolute;left:10px;top:331px;width:840px;height:32px;z-index:15;">
<span style="color:#555555;font-family:Arial;font-size:13px;">Protein or nucleotide sequences can be retrieved from the database using GenBank accession numbers or search terms Sequences can be downloaded, and it is possible to analyze them using the multiple sequence alignment or tree building tool integrated to the database.</span></div>
<div id="wb_Form1" style="position:absolute;left:28px;top:396px;width:945px;height:550px;z-index:16;">

<?php
 $Class=$_SESSION['CL'];
 $Type= $_SESSION['TY'];
 $Resis= $_SESSION['RE'];
 $Name=$_SESSION['NM'];
 
  if($Class=="" || $Class==null)
   {
     echo "<script type='text/javascript'>location='resistance.php'</script>";
   
   }

  include("Config.php");
  $query="";

  $query="";


    if($Type!="Any" && $Resis!="Any" && $Name!="Any")
	 {
	    $query="Select * from resistance where Class='$Class' and Type='$Type' and R_Type='$Resis' and R_Name='$Name'";
		$myq="SELECT COUNT(*) as num from resistance where Class='$Class' and Type='$Type' and R_Type='$Resis' and R_Name='$Name'";
	 }
    else if($Type!="Any" && $Resis!="Any" && $Name=="Any")
     {

	  $query="Select * from resistance where Class='$Class' and Type='$Type' and R_Type='$Resis'";
	  $myq="SELECT COUNT(*) as num from resistance where Class='$Class' and Type='$Type' and R_Type='$Resis'";
	 }
    else if($Type!="Any" && $Resis=="Any" && $Name!="Any")
     {
	   $query="Select * from resistance where Class='$Class' and Type='$Type' and R_Name='$Name'";
	   $myq="SELECT COUNT(*) as num from resistance where Class='$Class' and Type='$Type' and R_Name='$Name'";

	 }
	 else if($Type=="Any" && $Resis!="Any" && $Name!="Any")
    {
	   $query="Select * from resistance where Class='$Class' and R_Type='$Resis' and R_Name='$Name'";
	   $myq="SELECT COUNT(*) as num from resistance where Class='$Class' and R_Type='$Resis' and R_Name='$Name'";
	}
	else if($Type=="Any" && $Resis=="Any" && $Name!="Any")
    {
	 $query="Select * from resistance where Class='$Class' and R_Name='$Name'";
	 $myq="SELECT COUNT(*) as num from resistance where Class='$Class' and R_Name='$Name'";
	}
    else if($Type!="Any" && $Resis=="Any" && $Name=="Any")
    {
	 $query="Select * from resistance where Class='$Class' and Type='$Type'";
	 $myq="SELECT COUNT(*) as num from resistance where Class='$Class' and Type='$Type'";
	}
    else if($Type=="Any" && $Resis!="Any" && $Name=="Any")
    {
	 $query="Select * from resistance where Class='$Class' and  R_Type='$Resis'";
	 $myq="SELECT COUNT(*) as num from resistance where Class='$Class' and R_Type='$Resis'";
	}
	else if($Type=="Any" && $Resis=="Any" && $Name=="Any")
	{
	   $query="Select * from resistance where Class='$Class'";
	   $myq="SELECT COUNT(*) as num from resistance where Class='$Class'";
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

  $targetpage = "showresis.php"; 	//your file name  (the name of this file)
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

<div id="wb_Text4" style="position:absolute;left:340px;top:10px;width:531px;height:19px;z-index:0;">
<span style="color:#000000;font-family:Tahoma;font-size:12px;">Class : <strong><?php echo $Class; ?></strong>,&nbsp;SubType:<strong><?php echo $Type; ?></strong>,&nbsp;Resistance:<strong><?php echo $Resis; ?></strong>
,Name:&nbsp;<strong><?php echo $Name; ?></strong></span></div>

<div id="wb_Text4" style="position:absolute;left:830px;top:30px;width:150px;height:19px;z-index:0;">
<span style="color:#009300;font-family:Arial;font-size:17px;"><a style="color:#FF6600" href="resistance.php"><strong>Modify Search</strong></a></span></div>

<div id="wb_Text4" style="position:absolute;left:320px;top:62px;width:331px;height:19px;z-index:0;">
<span style="color:#333333;font-family:Arial;font-size:12px;"><?php echo $navigate; ?> </span></div>

<div id="wb_Text5" style="position:absolute;left:567px;top:60px;width:620px;height:16px;z-index:1;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><?php echo "<center>" . $pagination . "</center>" ?></span></div>

</div>
<table style="position:absolute;left:21px;top:493px;width:944px;height:43px;z-index:17;" cellpadding="0" cellspacing="3" id="Table1">
<tr>

<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:30px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Class</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:70px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>SubType</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:45px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Variant</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:188px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Mutation</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:148px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Resistance Type</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:138px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Name</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;width:138px;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Description</u></strong></span></div></td>
<td style="background-color:#E6E6FA;text-align:center;vertical-align:top;height:22px;">
<div><span style="color:#00008B;font-family:Arial;font-size:12px;"><strong><u>Reference</u></strong></span></div></td>
</tr>

<?php
 while($result=mysqli_fetch_array($result1))
  {
?>
<tr bgcolor="#CCCCCC">

<?php
$str=$result['Descrip'];
$str=substr($str,0,20);

?>


<td style="background-color:transparent;text-align:center;vertical-align:top;width:30px;height:18px;"><span class="style2">&nbsp; <?php echo $result['Class'];?></span></td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:70px;height:18px;"><span class="style2">&nbsp;<?php echo $result['Type'];?></span></td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:45px;height:18px;"><span class="style2">&nbsp;<?php echo $result['Variant'];?></span></td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:188px;height:18px;"><span class="style2">&nbsp;
  <?php  echo $result['Mutatio']; ?>
</span></td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:130px;height:18px;"><span class="style2">&nbsp;<?php echo $result['R_Type'];?></span></td>
</td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:138px;height:18px;"><span class="style2"><?php echo $result['R_Name'];?></span></td>
<td style="background-color:transparent;text-align:center;vertical-align:top;width:138px;height:18px;"><span class="style2">&nbsp;
  <a href="description.php?mt=<?php  echo $result['ID']; ?>"><button name="showdescrip">&nbsp;&nbsp;View&nbsp;&nbsp;</button></a>
</span></td>
<td style="background-color:transparent;text-align:center;vertical-align:top;height:18px;"><span class="style2">&nbsp;
 <a  style="color:#333333" href="<?php echo $result['Reflink']; ?>"> <?php  echo "".trim($result['Reference'])."";?></a>
</span></td>
</tr>

<?php
}
?>
</table>
<div id="wb_TabMenu1" style="position:absolute;left:9px;top:116px;width:761px;height:35px;z-index:16;overflow:hidden;">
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
</div>
</body>
</html>