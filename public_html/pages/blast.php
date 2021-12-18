<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>BLAD ß-Lactmase Database:A widely circulated ß-Lactmases</title>
<meta name="description" content="your description goes here">
<meta name="keywords" content="your,keywords,goes,here">
<link rel="stylesheet" href="../css/style.css">
<script type="text/javascript">
<!--
function ValidateForm1(theForm)
{
   var regexp;
   if (theForm.TextArea1.value == "")
   {
      alert("Please paste sequence for BLAST");
      theForm.TextArea1.focus();
      return false;
   }
   if (theForm.Combobox1.selectedIndex < 0)
   {
      alert("Please Select Type to Blast");
      theForm.Combobox1.focus();
      return false;
   }
   if (theForm.Combobox1.selectedIndex == 0)
   {
      alert("Please Select Type to Blast");
      theForm.Combobox1.focus();
      return false;
   }
   return true;
}
//-->
</script>

<script type="text/javascript">
function Seq_Clean()
{
document.getElementById("TextArea1").value="";	
	
}
function Res_Clean()
{
document.getElementById("TextArea2").value="";	
	
}



function loadXMLDoc()
{
var xmlhttp;
var seq=document.getElementById("TextArea1").value;
var sel=document.getElementById("Combobox1");

var data=sel.options[sel.selectedIndex].value

      // alert(seq);
	   
	  // alert(data);
	   
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("TextArea2").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","cgi-bin/Blast.pl?Seq="+seq+"&Data="+data,true);
xmlhttp.send();
}
</script>

</head>
<body>
<div id="container">
<div id="wb_Shape2" style="position:absolute; left:8px; top:855px; width:980px; height:46px; z-index:1; padding:0;background-color: #4bb3a8;"></div>
<div id="wb_Shape1" style="position:absolute;left:8px;top:141px;width:980px;height:185px;z-index:2;margin: 3px 0px 0px 0px;background-color:#4bb3a8;"></div>
<div id="wb_Text2" style="position:absolute;left:42px;top:33px;width:952px;height:33px;z-index:3;">
<span style="color:#4bb3a8;font-family:inherit;font-size:37px;"><strong>BLAD &#223;&#045;</strong></span><span style="color:#666666;font-family:inherit;font-size:37px;"><strong>Lactamase Database 2.0</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:88px;top:87px;width:952px;height:19px;z-index:4;">
<span style="color:#666666;font-family:tahoma;font-size:16px;">A comprehensive database of widely circulated &#223;-Lactamases</span></div>
<div id="wb_Text6">
<span style="color:#EEEEEE;"><strong>Welcome to &#223;-Lactamase</strong></span></div>
<div id="wb_Text7">
<span style="color:#EEEEEE;">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </span></div>
<div id="wb_Text26" style="position:absolute; left:17px; top:865px; width:973px; height:13px; z-index:15;">
<span style="color:#EEEEEE; font-family:tahoma; font-size:10px;">  © 2020 Dr. Asad U Khan & developer Syed Nazar Kazmi All rights reserved</span>7</div>
<div id="wb_Image1" style="position:absolute;left:585px;top:147px;width:400px;height:179px;z-index:22;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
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
<div id="wb_Text1" style="position:absolute;left:24px;top:377px;width:378px;height:16px;z-index:18;">
&nbsp;</div>
<div id="wb_Text4" style="position:absolute; left:33px; top:343px; width:829px; height:53px; z-index:19;">
<span style="color:#555555;font-family:Arial;font-size:13px;">&nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; </span><span style="color:#555555;font-family:Arial;font-size:17px;"><strong><u>BLAST (Basic Local Alignment Search Tool)<br>
</u></strong></span><span style="color:#555555;font-family:Arial;font-size:13px;"><br></span><span style="color:#00005E;font-family:Arial;font-size:15px;"><strong>Paste Sequence for BLAST</strong></span></div>
<div id="wb_Form1" style="position:absolute;left:22px;top:393px;width:839px;height:298px;z-index:20;">
<form name="Form1" method="post" action="cgi-bin/Blast.pl"  id="Form1" onsubmit="return ValidateForm1(this)">
<textarea name="TA1" id="TextArea1" style="position:absolute;left:9px;top:6px;width:571px;height:234px;z-index:0;" rows="13" cols="89"></textarea>
<div id="wb_Text5" style="position:absolute;left:605px;top:19px;width:207px;height:19px;z-index:1;">
<span style="color:#00005E;font-family:Arial;font-size:16px;"><strong>Select Database</strong></span></div>
<select name="C1" size="1" id="Combobox1" style="position:absolute;left:609px;top:52px;width:157px;height:20px;z-index:2;">
<option selected>--------Please Select--------</option>
<option value="Nucleotide">Nucleotide</option>
<option value="Protein">Protein</option>
<option value="PDB">PDB</option>
</select>
<input type="button" id="Button1" name="" value="Clear" style="position:absolute;left:377px;top:255px;width:96px;background-color: #4bb3a8;height:29px;z-index:3;" onClick="Seq_Clean();">
<input type="button" id="Button3" name="" value="Run" style="position:absolute;left:486px;top:255px;width:96px;height:28px;background-color: #4bb3a8;z-index:4;" onClick="loadXMLDoc()">
</form>
</div>
<hr id="Line1" style="margin:0;padding:0;position:absolute;left:21px;top:708px;width:957px;height:22px;z-index:21;">
<div id="wb_Text8" style="position:absolute;left:410px;top:710px;width:145px;height:19px;z-index:22;">
<span style="color:#00008B;font-family:Arial;font-size:16px;"><strong>RESULTS</strong></span></div>
<div id="wb_Form2" style="position:absolute; left:22px; top:740px; width:954px; height:100px; z-index:23;">
<form name="Form2" method="post" action="saveResults.php"  id="Form2">
<textarea name="TA2" id="TextArea2" style="position:absolute; left:7px; top:4px; width:809px; height:90px; z-index:5;" rows="22" cols="150" ></textarea>
<input type="submit" id="Button4" value="Show Results" style="position:absolute; left:850px; top:54px; width:96px; height:25px;background-color: #4bb3a8; z-index:7;">
</form>
</div>
</div>
</body>
</html>