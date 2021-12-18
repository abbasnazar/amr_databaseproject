<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<title>BLAD ß-Lactmase Database:A widely circulated ß-Lactmases</title>
<meta name="description" content="your description goes here">
<meta name="keywords" content="your,keywords,goes,here">
<link rel="stylesheet" href="../css/style.css">
<script type="text/javascript" src="./jquery-1.6.4.min.js"></script>
<script type="text/javascript" src="./jquery.ui.core.min.js"></script>
<script type="text/javascript" src="./jquery.ui.widget.min.js"></script>
<script type="text/javascript" src="./jquery.ui.button.min.js"></script>
<script type="text/javascript" src="./jquery.effects.core.min.js"></script>
<script type="text/javascript" src="./jquery.effects.blind.min.js"></script>
<script type="text/javascript" src="./jquery.effects.bounce.min.js"></script>
<script type="text/javascript" src="./jquery.effects.clip.min.js"></script>
<script type="text/javascript" src="./jquery.effects.drop.min.js"></script>
<script type="text/javascript" src="./jquery.effects.explode.min.js"></script>
<script type="text/javascript" src="./jquery.effects.fold.min.js"></script>
<script type="text/javascript" src="./jquery.effects.highlight.min.js"></script>
<script type="text/javascript" src="./jquery.effects.pulsate.min.js"></script>
<script type="text/javascript" src="./jquery.effects.scale.min.js"></script>
<script type="text/javascript" src="./jquery.effects.shake.min.js"></script>
<script type="text/javascript" src="./jquery.effects.slide.min.js"></script>
<script type="text/javascript">
<!--
function ShowObjectWithEffect(id, flag, effect, length, easing)
{
   var selector = '#' + id;
   var options = {};
   var index;
   var directions = new Array();
   directions[0] = "horizontal";
   directions[1] = "vertical";
   directions[2] = "left";
   directions[3] = "right";
   directions[4] = "up";
   directions[5] = "down";
   for (i=0; i<6; i++)
   {
      index = effect.indexOf(directions[i]);
      if (index != -1)
      {
         options = { direction : directions[i] };
         effect = effect.substring(0, index);
      }
   }
   if ($(selector).css('visibility') == 'hidden')
   {
      $(selector).css('display', 'none');
      $(selector).css('visibility', '');
   }
   if (effect == 'fade')
   {
      if (flag == 1)
         $(selector).fadeIn(length);
      else
         $(selector).fadeOut(length);
   }
   else
   {
      if (typeof easing != 'undefined')
      {
         options.easing = easing;
      }
      if (flag == 1)
         $(selector).show(effect, options, length);
      else
         $(selector).hide(effect, options, length);
   }
}
//-->
</script>
<script type="text/javascript">

function ClearDropDown(ddl)

{

  var len = ddl.options.length;

    for (i=0; i<len; i++) {
        ddl.remove(0); //It is 0 (zero) intentionally

    }

}

function setvalue(val)
	{
       ClearDropDown(document.getElementById("Combobox1"));
	   ClearDropDown(document.getElementById("Combobox5"));
	   var arr1=Array("Class A","Class C","Class D");

		if(val=="MT")
		{
		 // alert("Matallo Selection Done");
		 var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
        // alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class B";
        opt.value = "B";


		}
         if(val=="NM")
		{
		 var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
        // alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class A";
        opt.value = "A";
		 var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
        // alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class C";
        opt.value = "C";
		 var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
        // alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class D";
        opt.value = "D";



		}
	 }


	function setName(name)
	{
	 //alert(name);
	 ClearDropDown(document.getElementById("CR"));
	 var arr1 = Array("Any","Clavulanate","Sulbactum","Tazobactum","Penem1","Penem2","Boronic Acid","NXL-104","LN-1");
	 var arr2 = Array("Any","Amoxicillin","Cefepime","Cefozopran","Cefodizime","Cefotaxime","Imipenem");

	  if(name=="Inhibitor")
		{
		 for(var i=0;i<arr1.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("CR").options.add(opt);
		opt.text = arr1[i];
        opt.value = arr1[i];
         }
	    }

		if(name=="Antibiotic")
		{
		 for(var i=0;i<arr2.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("CR").options.add(opt);
		opt.text = arr2[i];
        opt.value = arr2[i];
         }
	    }


		if(name=="Any")
		{
		//alert("Done");
		var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("CR").options.add(opt);
		opt.text ="Any";
        opt.value = "Any";

		}

	}


	 function showsub(val)
   {
      //alert(val);
	   ClearDropDown(document.getElementById("Combobox5"));
	   var arr1 = Array("Any","IMP","VIM","NDM","SPN","IND","GIN");
	   var arr2 = Array("Any","TEM","CTXM","SHV","GES","KPC","SME","PER","VEB","CARB");
	   var arr3 = Array("Any","CMY","ACC","ACT","DHA","FOX","MIR","KLU","BIC","MOX");

	  if(val=="B")
	  {

		for(var i=0;i<arr1.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox5").options.add(opt);
		opt.text = arr1[i];
        opt.value = arr1[i];
         }

	  }

	  if(val=="A")
	  {
	  for(var i=0;i<arr2.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox5").options.add(opt);
		opt.text = arr2[i];
        opt.value = arr2[i];
         }

		}

      if(val=="D")
	  {

		var opt = document.createElement("option");
	    document.getElementById("Combobox5").options.add(opt);
		opt.text = "OXA";
        opt.value = "OXA";

       }

	    if(val=="C")
	  {

		for(var i=0;i<arr3.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox5").options.add(opt);
		opt.text = arr3[i];
        opt.value = arr3[i];
         }

   }

}



</script>


<script type="text/javascript">




$(document).ready(function()
{
   $("#jQueryButton1").button({ icons: {primary: 'ui-icon-triangle-1-e',secondary: 'ui-icon-triangle-1-e'} });
});
</script>
<script type="text/javascript">

   function submit1()
   {
   
     document.getElementById("frm").submit();
   }
   
   function reset1()
   {
   
     document.getElementById("frm").reset();
   }


  function validateSearch(theForm)
  {
  
 var G1_selected = false;
   for (i = 0; i < theForm.G1.length; i++)
   {
      if (theForm.G1[i].checked)
         G1_selected = true;
   }
   if (!G1_selected)
   {
      alert("Please select category to search");
	  return false;
   }
  
 
  
  if(theForm.C1.selectedIndex <0)
  {
    alert("Please select class to search");
	theForm.C1.focus();
	return false;
  }
   if(theForm.C5.selectedIndex <0)
  {
    alert("Please select type to search");
	theForm.C5.focus();
	return false;
  }
  if(theForm.CR.selectedIndex <0)
  {
    alert("Please select Resistance to search");
	theForm.CR.focus();
	return false;
  }
  if(theForm.CR2.selectedIndex <0)
  {
    alert("Please select name to search");
	theForm.CR2.focus();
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
<<div id="wb_Text18" style="position:absolute;left:699px;top:339px;width:282px;height:18px;z-index:10;">
<span style="color:#555555;font-family:tahoma;font-size:15px;"><strong>Sequence presentation by:</strong></span></div>
<div id="wb_Text20" style="position:absolute;left:699px;top:438px;width:136px;height:18px;z-index:11;">
<span style="color:#555555;font-family:tahoma;font-size:15px;">Non-Metallo</span></div>
<div id="wb_Text22" style="position:absolute;left:845px;top:438px;width:136px;height:18px;z-index:12;">
<span style="color:#555555;font-family:tahoma;font-size:15px;">Metallo</span></div>
<div id="wb_Text24" style="position:absolute;left:845px;top:669px;width:136px;height:18px;z-index:13;">
<span style="color:#555555;font-family:tahoma;font-size:15px;"><strong>Recent posts</strong></span></div>
<div id="wb_Text26" style="position:absolute; left:17px; top:851px; width:973px; height:13px; z-index:15;">
<span style="color:#EEEEEE; font-family:tahoma; font-size:10px;">  © 2020 Dr. Asad U Khan & developer Syed Nazar Kazmi All rights reserved</span>7</div>
</div>
<hr id="Line1" style="margin:0;padding:0;position:absolute;left:699px;top:360px;width:279px;height:1px;z-index:12;">
<hr id="Line2" style="margin:0;padding:0;position:absolute;left:700px;top:457px;width:136px;height:1px;z-index:13;">
<hr id="Line3" style="margin:0;padding:0;position:absolute;left:844px;top:457px;width:136px;height:1px;z-index:14;">
<hr id="Line4" style="margin:0;padding:0;position:absolute;left:844px;top:691px;width:136px;height:1px;z-index:15;">
<div id="wb_Image1" style="position:absolute;left:807px;top:148px;width:400px;height:179px;z-index:17;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_Text1" style="position:absolute; left:227px; top:353px; width:657px;  z-index:18;">
  <div align="left" class="style1 style2">Betalactam antibiotics and inhibitors inhibit  the growth of sensitive bacteria  by inactivating enzymes. Beta-lactams inhibit not just a single enzyme involved  in cell wall synthesis, but a family of related enzymes aspects of cell wall  synthesis. These enzymes can be detected by their covalent binding of radioactively-labeled  penicillin or other &nbsp;beta-lactams</div>
</div>
<form method="post" action="resistemp.php" onSubmit="return validateSearch(this);" id="frm">
<div id="wb_Text11" style="position:absolute; left:228px; top:457px;  z-index:19;">
<span style="color:#633027;font-family:Arial;font-size:15px;"><strong>Define search set:</strong></span></div>

<select name="C1" size="5" id="Combobox1" onchange="ShowObjectWithEffect('', 1, 'slidedown', 500, 'swing');return false;" style="position:absolute; left:300px; top:575px; width:76px; height:83px; z-index:20;" onclick="showsub(this.value);">

</select>
<div id="wb_Text12" style="position:absolute; left:316px; top:540px; width:40px; height:16px; z-index:21;">
<span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Type</strong></span></div>
<input type="radio" id="RadioButton3" name="G1" value="MT" style="position:absolute; left:312px; top:480px; z-index:22;" onClick="setvalue(this.value);" selected="true">
<input type="radio" id="RadioButton4" name="G1" value="NM" style="position:absolute; left:443px; top:480px; z-index:23;" onClick="setvalue(this.value);">
<div id="wb_Text16" style="position:absolute; left:320px; top:480px; width:69px; height:16px;background-color: transparent; z-index:24;">
<span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Metallo</strong></span></div>
<div id="wb_Text17" style="position:absolute; left:434px; top:490px; width:136px; height:16px; z-index:25;">
<span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Non-Metallo</strong></span></div>
<div id="wb_Text21" style="position:absolute; left:440px; top:540px; width:95px; height:16px; z-index:26;">
<span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Sub Type</strong></span><div>
<span class="myButton" id="myButton" style="z-index:29;-webkit-box-shadow: rgb(39, 104, 115) 0px 10px 14px -7px; box-shadow: rgb(39, 104, 115) 0px 10px 14px -7px; background-image: linear-gradient(rgb(89, 155, 179) 5%, rgb(64, 140, 153) 100%); background-color: rgb(89, 155, 179); border-top-left-radius: 8px; border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-bottom-left-radius: 8px; display: inline-block; cursor: pointer; color: rgb(255, 255, 255); font-family: arial; font-size: 12px; font-weight: bold; padding: 9px 14px; text-decoration: none; text-shadow: rgb(61, 118, 138) 0px 1px 0px; background-position: initial initial; background-repeat: initial initial;position: relative;
  top: 180px; left:325lpx;" onclick=" reset1();">Reset</span>

<span class="myButton" id="myButton2" style="z-index:28;-webkit-box-shadow: rgb(39, 104, 115) 0px 10px 14px -7px; box-shadow: rgb(39, 104, 115) 0px 10px 14px -7px; background-image: linear-gradient(rgb(89, 155, 179) 5%, rgb(64, 140, 153) 100%); background-color: rgb(89, 155, 179); border-top-left-radius: 8px; border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-bottom-left-radius: 8px; display: inline-block; cursor: pointer; color: rgb(255, 255, 255); font-family: arial; font-size: 12px; font-weight: bold; padding: 9px 14px; text-decoration: none; text-shadow: rgb(61, 118, 138) 0px 1px 0px; background-position: initial initial; background-repeat: initial initial;  position: relative;
  top: 148px; left: 250px;"  onclick=" submit1();">Search</span>
</div></div>
<select name="C5" size="5" id="Combobox5" style="position:absolute; left:442px; top:575px; width:112px; height:85px; z-index:27;">
</select>


<div id="wb_CssMenu1" style="position:absolute;left:905px;top:461px;width:135px;height:162px;z-index:25;padding:0;">
<a href="TEM.html">&nbsp;TEM</a>
<a href="CTXM.html">&nbsp;CTXM</a>
<a href="SHV.html">&nbsp;SHV</a>
<a href="OXA.html">&nbsp;OXA</a>
<a href="KPC.html">&nbsp;KPC</a>
<a href="CARB.html">&nbsp;CARB</a>
</div>
<div id="wb_CssMenu4" style="position:absolute;left:1051px;top:461px;width:135px;height:189px;z-index:24;padding:0;">
<a href="IMP.html">&nbsp;IMP</a>
<a href="VIM.html">&nbsp;VIM</a>
<a href="NDM.html">&nbsp;NDM</a>
</div>
<div id="wb_TabMenu1" style="position:absolute;left:222px;top:116px;width:761px;height:35px;z-index:16;overflow:hidden;">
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
<div id="wb_Text19" style="position:absolute;left:898px;top: 365px;width:282px;z-index:26;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:13px;">Interdisciplinary Biotechnology Unit<br>Aligarh Muslim University, Aligarh-202001<br>Uttar Pradesh, India<br>http://www.drasadlab.in</span></div>
<div id="wb_Text4" style="position:absolute; left:639px; top:540px; z-index:34;">
<span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Resistance Type</strong></span></div>
<select name="CR" size="5" id="Combobox2" style="position:absolute; left:649px; top:575px; width:97px; height:85px; z-index:35;" onClick="setName(this.value);">
<option selected value="Any">Any</option>
<option value="Inhibitor">Inhibitor</option>
<option value="Antibiotic">Antibiotic</option>
</select>
<select name="CR2" size="5" id="CR" style="position:absolute; left:766px; top:575px; width:97px; height:85px; z-index:35;">

</select>
<div id="wb_Text5" style="position:absolute; left:782px; top:540px;  z-index:34;">
  <div align="left"><span style="color:#000000;font-family:Arial;font-size:13px;"><strong>Name</strong></span></div>
</div>
</div>

</form>
</body>
</html>