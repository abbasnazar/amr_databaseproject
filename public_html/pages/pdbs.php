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
<script type="text/javascript" src="./jquery.effects.fold.min.js"></script>
<script type="text/javascript" src="./jquery.effects.scale.min.js"></script>
<script type="text/javascript" src="./jquery.effects.slide.min.js"></script>
<script type="text/javascript" src="./wb.slideshow.min.js"></script>
<script type="text/javascript">
<!--
function ValidateForm1(theForm)
{
   var regexp;
   var G1_selected = false;
   for (i = 0; i < theForm.G1.length; i++)
   {
      if (theForm.G1[i].checked)
         G1_selected = true;
   }
   if (!G1_selected)
   {
      alert("Please select type");
      return false;
   }
   var G1_selected = false;
   for (i = 0; i < theForm.G1.length; i++)
   {
      if (theForm.G1[i].checked)
         G1_selected = true;
   }
   if (!G1_selected)
   {
      alert("Please select type");
      return false;
   }
   if (theForm.Combobox1.selectedIndex < 0)
   {
      alert("Please select type");
      theForm.Combobox1.focus();
      return false;
   }
   if (theForm.Combobox2.selectedIndex < 0)
   {
      alert("Please select variant");
      theForm.Combobox2.focus();
      return false;
   }
   return true;
}
//-->
</script>
<script type="text/javascript">
$(document).ready(function()
{
   $("#jQueryButton1").button({ icons: {secondary: 'ui-icon-search'} });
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
	   //ClearDropDown(document.getElementById("Combobox2"));
	   var metal=Array("IMP","VIM","NDM","SPN","IND","GIN");
	   var arr2=Array("TEM","CTXM","SHV","TOHO","GES","KPC","SME","PER","VEB","CARB","CMY","ACC","ACT","DHA","FOX","MIR","KLU","BIC","MOX","AmpC","PSE","NMC");

		if(val=="MT")
		{
		 // alert("Matallo Selection Done");
		 for(var i=0;i<metal.length;i++)
		 {
		 var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
        // alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = metal[i];
        opt.value = metal[i];

		}

		}


		 if(val=="NM")
		{
		 //alert("Non-Matallo Selection Done");

		 for(var i=0;i<arr2.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = arr2[i];
        opt.value = arr2[i];
         }

		}
	 }


function showVari(val)
   {
        ClearDropDown(document.getElementById("Combobox2"));
		var sqtype=val;
		var n=0;
		//alert(""+sqtype);
			 if(sqtype=="TEM")
		     n=203;
                         
                      
  			 else if(sqtype=="CTXM")
		     n=133;
                         else if(sqtype=="TOHO")
                         n=5;
			 else if(sqtype=="ACC")
		     n=5;
			 else if(sqtype=="CMY")
		     n=95;
			 else if(sqtype=="ACT")
		     n=19;
			 else if(sqtype=="DHA")
		     n=8;
			 else if(sqtype=="FOX")
		     n=10;
			 else if(sqtype=="MIR")
		     n=5;
			 else if(sqtype=="MOX")
		     n=8;
			 else if(sqtype=="IMP")
		     n=38;
			 else if(sqtype=="CARB")
		     n=14;
			 else if(sqtype=="IND")
		     n=7;
			 else if(sqtype=="VIM")
		     n=34;
			 else if(sqtype=="KPC")
		     n=12;
			 else if(sqtype=="GES")
		     n=22;
			 else if(sqtype=="NDM")
		     n=7;
             else if(sqtype=="PER")
		     n=7;
			 else if(sqtype=="VEB")
		     n=7;
			 else if(sqtype=="SME")
		     n=3;
			 else if(sqtype=="SHV")
		     n=167;
			 else if(sqtype=="SPN")
		     n=1;
			 else if(sqtype=="GIN")
		     n=1;
			 else if(sqtype=="KLU")
		     n=2;
			 else if(sqtype=="BIC")
		     n=1;
			 else if(sqtype=="OXA")
		     n=250;
			 else if(sqtype=="AmpC")
		     n=0;
			 else if(sqtype=="PSE")
		     n=6;
			 else if(sqtype=="NMC")
		     n=0;




	    var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
        // alert(opt);
	    document.getElementById("Combobox2").options.add(opt);
		opt.text = "Any";
        opt.value = "Any";

     for(var i=1;i<=n;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox2").options.add(opt);
		opt.text = sqtype+"-"+i;
        opt.value = i;

         }


   }


</script>
</head>
<body>
<div id="container">
<div id="wb_Shape3" style="position:absolute;left:10px;top:337px;width:976px;height:243px;z-index:10;padding:0;">
<img src="../images/img0062.gif" id="Shape3" alt="" title="" style="border-width:0;width:976px;height:243px;"></div>
<div id="wb_Shape2" style="position:absolute; left:8px; top:830px; width:980px; height:46px; z-index:1; padding:0;background-color: #4bb3a8;"></div>
<div id="wb_Shape1" style="position:absolute;left:8px;top:141px;width:980px;height:185px;z-index:2;margin: 3px 0px 0px 0px;background-color:#4bb3a8;">
</div>
<div id="wb_Text2" style="position:absolute;left:42px;top:33px;width:952px;height:33px;z-index:13;">
<span style="color:#4bb3a8;font-family:inherit;font-size:37px;"><strong>BLAD &#223;&#045;</strong></span><span style="color:#666666;font-family:inherit;font-size:37px;"><strong>Lactamase Database 2.0</strong></span></div>
<div id="wb_Text3" style="position:absolute;left:88px;top:83px;width:952px;height:19px;z-index:14;">
<span style="color:#666666;font-family:tahoma;font-size:16px;">A comprehensive database of widely circulated &#223;-Lactamases</span></div>
<div id="wb_Text6">
<span style="color:#EEEEEE;"><strong>Welcome to &#223;-Lactamase</strong></span></div>
<div id="wb_Text7"> <span style="color:#EEEEEE;">Beta-lactamases are enzymes&nbsp; produced by some bacteria and are responsible for their resistance to beta-lactam antibiotics like penicillins, cephamycins, and carbapenems (ertapenem) (Cephalosporins are relatively resistant to beta-lactamase). These antibiotics have a common element in their molecular structure: a four-atom ring known as a beta-lactam. </span></div>
<div id="wb_Text26" style="position:absolute; left:17px; top:851px; width:973px; height:13px; z-index:15;">
<span style="color:#EEEEEE; font-family:tahoma; font-size:10px;">  © 2020 Dr. Asad U Khan & developer Syed Nazar Kazmi All rights reserved</span>7</div>
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:19;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_Text11" style="position:absolute;left:27px;top:346px;width:464px;height:456px;z-index:20;">
<span style="color:#68838B;font-family:Arial;font-size:19px;"><strong><span class="style2">PDB Analysis tool</span><br>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br></strong></span></div>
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
<div id="wb_Text1" style="position:absolute;left:24px;top:377px;width:378px;height:16px;z-index:22;">
&nbsp;</div>
<div id="wb_Text4" style="position:absolute;left:14px;top:588px;width:968px;height:142px;text-align:justify;z-index:23;">
  <p class="style1 style2">The Protein Data Bank  (PDB) is a repository for the 3-D structural data of large biological  molecules, such as proteins and nucleic acids. The data, typically obtained by X-ray crystallography or NMR  spectroscopy and submitted by biologists and biochemists from around the world,  are freely accessible on the Internet via the websites of its member  organisations. In the present&nbsp; database user can access &nbsp;the information about the crystal structures  of betalactamases, their variants and amino acids within the active site.  Furthermore, they can also access the information about the  physiochemical properties of chemical  compounds bound within the active site of the target. &nbsp;This information can be access by clicking the  ligand option on summary table.<span style="color:#000000;font-family:'Times New Roman';font-size:16px;"><br>
  </span></p>
  </div>
<div id="wb_Form1" style="position:absolute;left:25px;top:397px;width:700px;height:169px;z-index:24;">
<form name="Form1" method="post" action="pdbs_search.php"  id="Form1" onsubmit="return ValidateForm1(this)">
<div id="wb_Text5" style="position:absolute;left:116px;top:10px;width:210px;height:18px;z-index:0;">
<span style="color:#282828;font-family:Arial;font-size:15px;"><strong>Define search set:</strong></span></div>
<input type="radio" id="RadioButton2" name="G1" value="NM" style="position:absolute; left:115px; top:93px; z-index:2;" onClick="setvalue(this.value);">
<div id="wb_Text8" style="position:absolute; left:140px; top:58px; width:68px; height:16px; z-index:3;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>Metallo</strong></span></div>
<div id="wb_Text9" style="position:absolute; left:139px; top:94px; width:145px; height:16px; z-index:4;">
<span style="color:#555555;font-family:Arial;font-size:13px;"><strong>Non-Metallo</strong></span></div>
<select name="C1" size="4" id="Combobox1" style="position:absolute; left:233px; top:55px; width:116px; height:99px; z-index:5;" onClick="showVari(this.value);">

</select>
<div id="wb_Text10" style="position:absolute; left:235px; top:34px; width:94px; height:16px; z-index:6;">
<span style="color:#388E8E;font-family:Arial;font-size:13px;"><strong>Type</strong></span></div>
<div id="wb_Text12" style="position:absolute; left:368px; top:33px; width:81px; height:16px; z-index:7;">
<span style="color:#388E8E;font-family:Arial;font-size:13px;"><strong>Variant</strong></span></div>
<select name="C2" size="4" id="Combobox2" style="position:absolute; left:363px; top:55px; width:97px; height:99px; z-index:5;">
</select>
<input type="submit" id="jQueryButton1" name="" value="Search" style="position:absolute;left:537px;top:123px;width:118px;height:28px;z-index:9;">

<input type="radio" id="RadioButton1" name="G1" value="MT" style="position:absolute; left:116px; top:59px; z-index:1;" onClick="setvalue(this.value);">
</form>
</div>
<div id="SlideShow1" style="position:absolute;left:743px;top:371px;width:221px;height:190px;z-index:25;">
<img style="border-width:0;left:0px;top:0px;width:221px;height:190px;" src="../images/img1.PNG" alt="" title="">
<img style="border-width:0;left:0px;top:0px;width:221px;height:190px;display:none;" src="../images/img2.PNG" alt="" title="">
<img style="border-width:0;left:0px;top:0px;width:221px;height:190px;display:none;" src="../images/img3.PNG" alt="" title="">
</div>
<div id="wb_Shape4" style="position:absolute;left:742px;top:361px;width:229px;height:209px;z-index:26;padding:0;">
<img src="../images/img0065.gif" id="Shape4" alt="" title="" style="border-width:0;width:229px;height:209px;"></div>
<div id="wb_Text13" style="position:absolute;left:810px;top:342px;width:204px;height:16px;z-index:27;">
<span style="color:#7F7F7F;font-family:Arial;font-size:13px;"><strong>PDBS Structure</strong></span></div>
</div>
</body>
</html>