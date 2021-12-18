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
		 // alert("Non-Matallo Selection Done");


		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class A";
        opt.value = "A";
         var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class C";
        opt.value = "C";
         var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox1").options.add(opt);
		opt.text = "Class D";
        opt.value = "D";

        var opt = document.createElement("option");
		document.getElementById("Combobox1").options.add(opt);
		opt.text = "Others";
        opt.value = "Others";


		}
	 }


   function showVari(val)
   {
        ClearDropDown(document.getElementById("C"));
		var sqtype=val;
		var n=0;
		//alert(""+sqtype);
			 if(sqtype=="TEM")
		     n=203;
  			 else if(sqtype=="CTXM")
		     n=133;
             else if(sqtype=="TOHO")
             n=2;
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
             n=1;
             else if(sqtype=="Any")
             n=0;


	    var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("C").options.add(opt);
		opt.text = "Any";
        opt.value = "Any";

     for(var i=1;i<=n;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("C").options.add(opt);
		opt.text = sqtype+"-"+i;
        opt.value = i;

         }

   }



   function showsub(val)
   {
      //alert(val);
	   ClearDropDown(document.getElementById("Combobox5"));
	   var arr1 = Array("Any","IMP","VIM","NDM","SPN","IND","GIN");
	   var arr2 = Array("Any","TEM","CTXM","SHV","TOHO","GES","KPC","SME","PER","VEB","CARB","ROB","TLA","SFO","FEC","NMC","IMI","CME", "IBC");
	   var arr3 = Array("Any","CMY","ACC","ACT","DHA","FOX","MIR","KLU","BIC","MOX","AmpC");
	   var arr4 = Array("OXA");
       var arr5 = Array("Any");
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

  /* if(val=="D")
	  {

		for(var i=0;i<arr4.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox5").options.add(opt);
		opt.text = arr4[i];
        opt.value = arr4[i];
         }

   }*/

   if(val=="Others")
	  {

		for(var i=0;i<arr5.length;i++)
		 {
		  var opt = document.createElement("option");                // Add an Option object to Drop Down/List Box
         //alert(opt);
	    document.getElementById("Combobox5").options.add(opt);
		opt.text = arr5[i];
        opt.value = arr5[i];
         }

   }



}


</script>

<script type="text/javascript">

  function validateSearch(theForm)
  {

 var G1_selected = false;
   for (i = 0; i < theForm.G2.length; i++)
   {
      if (theForm.G2[i].checked)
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
  if(theForm.C9.selectedIndex <0)
  {
    alert("Please select variant to search");
	theForm.C9.focus();
	return false;
  }
  if(theForm.C3.selectedIndex <0)
  {
    alert("Please select country to search");
	theForm.C3.focus();
	return false;
  }
  if(theForm.C2.selectedIndex <0)
  {
    alert("Please select source to search");
	theForm.C2.focus();
	return false;
  }

  return true;

  }





</script>
<script type="text/javascript">
$(document).ready(function()
{
   $("#jQueryButton1").button({ icons: {primary: 'ui-icon-triangle-1-e',secondary: 'ui-icon-triangle-1-e'} });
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
<div id="wb_Text18" style="position:absolute;left:699px;top:339px;width:282px;height:18px;z-index:10;">
<span style="color:#555555;font-family:tahoma;font-size:15px;"><strong>Sequence presentation by:</strong></span></div>
<div id="wb_Text20" style="position:absolute;left:699px;top:438px;width:136px;height:18px;z-index:11;">
<span style="color:#555555;font-family:tahoma;font-size:15px;">Non-Metallo</span></div>
<div id="wb_Text22" style="position:absolute;left:845px;top:438px;width:136px;height:18px;z-index:12;">
<span style="color:#555555;font-family:tahoma;font-size:15px;">Metallo</span></div>
<div id="wb_Text24" style="position:absolute;left:845px;top:669px;width:136px;height:18px;z-index:13;">
<span style="color:#555555;font-family:tahoma;font-size:15px;"><strong>Recent posts</strong></span></div>
<div id="wb_Text26" style="position:absolute; left:17px; top:851px; width:973px; height:13px; z-index:15;">
<span style="color:#EEEEEE; font-family:tahoma; font-size:10px;">  © 2020 Dr. Asad U Khan & developer Syed Nazar Kazmi All rights reserved</span>7</div>
<hr id="Line1" style="margin:0;padding:0;position:absolute;left:699px;top:360px;width:279px;height:1px;z-index:15;">
<hr id="Line2" style="margin:0;padding:0;position:absolute;left:700px;top:457px;width:136px;height:1px;z-index:16;">
<hr id="Line3" style="margin:0;padding:0;position:absolute;left:844px;top:457px;width:136px;height:1px;z-index:17;">
<hr id="Line4" style="margin:0;padding:0;position:absolute;left:844px;top:691px;width:136px;height:1px;z-index:18;">
<div id="wb_Image1" style="position:absolute;left:587px;top:143px;width:400px;height:179px;z-index:20;padding:0;">
<img src="../images/beta_lactamase_rxn.gif" id="Image1" alt="" border="0" style="width:400px;height:179px;"></div>
<div id="wb_Text1" style="position:absolute;left:15px;top:361px;width:657px;height:48px;z-index:22;">
<span style="color:#555555;font-family:Arial;font-size:12px;">
<form method="post" action="testx.php" >
<span style="color:#633027;font-family:Arial;font-size:18px;"><strong>Simple Search</strong></span><br><br><br>
<span style="font-family:Arial;font-size:14px;"><strong>Enter Keywords</strong></span>&nbsp;&nbsp;&nbsp;&nbsp;
<span style="font-family:Arial;font-size:14px;"><strong><input type="text" name="txtsr" value="" width="400"/></strong></span> &nbsp;&nbsp;&nbsp;(Ex. CTXM9 ,TEM1 ,CARB  etc.)
<div style="position:absolute;left:290px;>"<span style="font-family:Arial;font-size:14px;"><strong><input type="submit" id="jQueryButton1" name="" value="Search" style="position:absolute;left:10px;top:10px;width:142px;height:28px;z-index:38;"></div></strong></span>
</form>
</span></div>
<div id="wb_Text11" style="position:absolute;left:29px;top:521px;width:210px;height:18px;z-index:25;">
<form method="post" action="Tesy.php"  name="Form2" onSubmit="return validateSearch(this);">
<span style="color:#633027;font-family:Arial;font-size:18px;"><strong>Advanced</strong></span></div>
<select name="C1" size="5" id="Combobox1" onchange="ShowObjectWithEffect('', 1, 'slidedown', 500, 'swing');return false;" style="position:absolute; left:32px; top:614px;width:76px; height:84px; z-index:26;" onclick="showsub(this.value);">
</select>
<div id="wb_Text12" style="position:absolute; left:35px; top:589px; width:40px; height:16px; z-index:27;">
<span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Type</strong></span></div>
<select name="C2" size="5" id="Combobox2" style="position:absolute; left:464px; top:618px; width:163px; height:78px; z-index:28;">
<option selected value="Any">Any</option>
<option value="Escherichia coli">Escherichia coli</option>
<option value="Acinetobacter baumannii">Acinetobacter baumannii</option>
<option value="Burkholderia pseudomallei">Burkholderia pseudomallei</option>
<option value="Acinetobacter junii">Acinetobacter junii</option>
<option value="Enterococcus faecium">Enterococcus faecium</option>
<option value="Aeromonas caviae">Aeromonas caviae</option>
<option value="Enterobacter aerogenes">Enterobacter aerogenes</option>
<option value="Citrobacter freundii">Citrobacter freundii</option>
<option value="Klebsiella oxytoca">Klebsiella oxytoca</option>
<option value="Serratia marcescens">Serratia marcescens</option>
<option value="Chryseobacterium indologenes">Chryseobacterium indologenes</option>
<option value="Pseudomonas aeruginosa">Pseudomonas aeruginosa</option>
<option value="Acinetobacter johnsonii">Acinetobacter johnsonii</option>
<option value="Pseudomonas putida ">Pseudomonas putida </option>
<option value="Enterobacter cloacae">Enterobacter cloacae</option>
<option value="Achromobacter xylosoxidans">Achromobacter xylosoxidans</option>
<option value="Acinetobacter pittii">Acinetobacter pittii</option>
<option value="Pseudomonas monteilii">Pseudomonas monteilii</option>
<option value="Achromobacter xylosoxidans">Achromobacter xylosoxidans</option>
<option value="Shigella flexneri">Shigella flexneri</option>
<option value="Pseudomonas aeruginosa">Pseudomonas aeruginosa</option>
</select>
<div id="wb_Text13" style="position:absolute; left:464px; top:594px; width:174px; height:16px; z-index:29;">
<span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Source/Organism</strong></span></div>
<div id="wb_Text14" style="position:absolute; left:358px; top:584px; width:95px; height:16px;background-color: transparent; z-index:30;">
<span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Country</strong></span></div>
<select name="C3" size="5" id="Combobox3" style="position:absolute;left:330px;top:618px;width:115px;height:80px;z-index:31;" <option value="any" selected>
                          any
                        </option>
<option value="Any">Any</option>
<option value="Afghanistan">Afghanistan</option>
<option value="Albania">Albania</option>
<option value="Algeria">Algeria</option>
<option value="American Samoa">American Samoa</option>
<option value="Andorra">Andorra</option>
<option value="Angola">Angola</option>
<option value="Anguilla">Anguilla</option>
<option value="Antigua and Barbuda">Antigua and Barbuda</option>
<option value="Argentina">Argentina</option>
<option value="Armenia">Armenia</option>
<option value="Aruba">Aruba</option>
<option value="Ashmore and Cartier Islands">Ashmore and Cartier Islands</option>
<option value="Australia">Australia</option>
<option value="Austria">Austria</option>
<option value="Azerbaijan">Azerbaijan</option>
<option value="Bahamas">Bahamas</option>
<option value="Bahrain">Bahrain</option>
<option value="Baker Island">Baker Island</option>
<option value="Bangladesh">Bangladesh</option>
<option value="Barbados">Barbados</option>
<option value="Bassas da India">Bassas da India</option>
<option value="Belarus">Belarus</option>
<option value="Belgium">Belgium</option>
<option value="Belize">Belize</option>
<option value="Benin">Benin</option>
<option value="Bermuda">Bermuda</option>
<option value="Bhutan">Bhutan</option>
<option value="Bolivia">Bolivia</option>
<option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
<option value="Botswana">Botswana</option>
<option value="Brazil">Brazil</option>
<option value="British Virgin Islands">British Virgin Islands</option>
<option value="Brunei">Brunei</option>
<option value="Bulgaria">Bulgaria</option>
<option value="Burkina Faso">Burkina Faso</option>
<option value="Burundi">Burundi</option>
<option value="Cambodia">Cambodia</option>
<option value="Cameroon">Cameroon</option>
<option value="Canada">Canada</option>
<option value="Cape Verde">Cape Verde</option>
<option value="Cayman Islands">Cayman Islands</option>
<option value="Central African Republic">Central African Republic</option>
<option value="Chad">Chad</option>
<option value="Chile">Chile</option>
<option value="China">China</option>
<option value="Christmas Island">Christmas Island</option>
<option value="Clipperton Island">Clipperton Island</option>
<option value="Colombia">Colombia</option>
<option value="Comoros">Comoros</option>
<option value="Cook Islands">Cook Islands</option>
<option value="Coral Sea Islands">Coral Sea Islands</option>
<option value="Costa Rica">Costa Rica</option>
<option value="Cote dIvoire">Cote dIvoire</option>
<option value="Croatia">Croatia</option>
<option value="Cuba">Cuba</option>
<option value="Cyprus">Cyprus</option>
<option value="Czech Republic">Czech Republic</option>
<option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
<option value="Denmark">Denmark</option>
<option value="Djibouti">Djibouti</option>
<option value="Dominica">Dominica</option>
<option value="Dominican Republic">Dominican Republic</option>
<option value="East Timor">East Timor</option>
<option value="Ecuador">Ecuador</option>
<option value="Egypt">Egypt</option>
<option value="El Salvador">El Salvador</option>
<option value="Equatorial Guinea">Equatorial Guinea</option>
<option value="Eritrea">Eritrea</option>
<option value="Estonia">Estonia</option>
<option value="Ethiopia">Ethiopia</option>
<option value="Europa Island">Europa Island</option>
<option value="Faroe Islands">Faroe Islands</option>
<option value="Fiji">Fiji</option>
<option value="Finland">Finland</option>
<option value="France">France</option>
<option value="French Guiana">French Guiana</option>
<option value="French Polynesia">French Polynesia</option>
<option value="Gabon">Gabon</option>
<option value="Gambia">Gambia</option>
<option value="Gaza Strip">Gaza Strip</option>
<option value="Georgia">Georgia</option>
<option value="Germany">Germany</option>
<option value="Ghana">Ghana</option>
<option value="Gibraltar">Gibraltar</option>
<option value="Glorioso Islands">Glorioso Islands</option>
<option value="Greece">Greece</option>
<option value="Greenland">Greenland</option>
<option value="Grenada">Grenada</option>
<option value="Guadeloupe">Guadeloupe</option>
<option value="Guam">Guam</option>
<option value="Guatemala">Guatemala</option>
<option value="Guernsey">Guernsey</option>
<option value="Guinea">Guinea</option>
<option value="Guinea-Bissau">Guinea-Bissau</option>
<option value="Guyana">Guyana</option>
<option value="Haiti">Haiti</option>
<option value="Honduras">Honduras</option>
<option value="Hong Kong">Hong Kong</option>
<option value="Howland Island">Howland Island</option>
<option value="Hungary">Hungary</option>
<option value="Iceland">Iceland</option>
<option value="India">India</option>
<option value="Indonesia">Indonesia</option>
<option value="Iran">Iran</option>
<option value="Iraq">Iraq</option>
<option value="Ireland">Ireland</option>
<option value="Israel">Israel</option>
<option value="Italy">Italy</option>
<option value="Jamaica">Jamaica</option>
<option value="Jan Mayen">Jan Mayen</option>
<option value="Japan">Japan</option>
<option value="Jarvis Island">Jarvis Island</option>
<option value="Jersey">Jersey</option>
<option value="Johnston Atoll">Johnston Atoll</option>
<option value="Jordan">Jordan</option>
<option value="Juan de Nova Island">Juan de Nova Island</option>
<option value="Kazakhstan">Kazakhstan</option>
<option value="Kenya">Kenya</option>
<option value="Kingman Reef">Kingman Reef</option>
<option value="Kiribati">Kiribati</option>
<option value="Kosovo">Kosovo</option>
<option value="Kuwait">Kuwait</option>
<option value="Kyrgyzstan">Kyrgyzstan</option>
<option value="Laos">Laos</option>
<option value="Latvia">Latvia</option>
<option value="Lebanon">Lebanon</option>
<option value="Lesotho">Lesotho</option>
<option value="Liberia">Liberia</option>
<option value="Libya">Libya</option>
<option value="Liechtenstein">Liechtenstein</option>
<option value="Lithuania">Lithuania</option>
<option value="Luxembourg">Luxembourg</option>
<option value="Macau">Macau</option>
<option value="Macedonia">Macedonia</option>
<option value="Madagascar">Madagascar</option>
<option value="Malawi">Malawi</option>
<option value="Malaysia">Malaysia</option>
<option value="Maldives">Maldives</option>
<option value="Mali">Mali</option>
<option value="Malta">Malta</option>
<option value="Marshall Islands">Marshall Islands</option>
<option value="Martinique">Martinique</option>
<option value="Mauritania">Mauritania</option>
<option value="Mauritius">Mauritius</option>
<option value="Mayotte">Mayotte</option>
<option value="Mexico">Mexico</option>
<option value="Midway Islands">Midway Islands</option>
<option value="Moldova">Moldova</option>
<option value="Monaco">Monaco</option>
<option value="Mongolia">Mongolia</option>
<option value="Montenegro">Montenegro</option>
<option value="Montserrat">Montserrat</option>
<option value="Morocco">Morocco</option>
<option value="Mozambique">Mozambique</option>
<option value="Myanmar">Myanmar</option>
<option value="Namibia">Namibia</option>
<option value="Nauru">Nauru</option>
<option value="Navassa Island">Navassa Island</option>
<option value="Nepal">Nepal</option>
<option value="Netherlands">Netherlands</option>
<option value="Netherlands Antilles">Netherlands Antilles</option>
<option value="New Caledonia">New Caledonia</option>
<option value="New Zealand">New Zealand</option>
<option value="Nicaragua">Nicaragua</option>
<option value="Niger">Niger</option>
<option value="Nigeria">Nigeria</option>
<option value="Niue">Niue</option>
<option value="Norfolk Island">Norfolk Island</option>
<option value="North Korea">North Korea</option>
<option value="Northern Mariana Islands">Northern Mariana Islands</option>
<option value="Norway">Norway</option>
<option value="Oman">Oman</option>
<option value="Pakistan">Pakistan</option>
<option value="Palau">Palau</option>
<option value="Palmyra Atoll">Palmyra Atoll</option>
<option value="Panama">Panama</option>
<option value="Papua New Guinea">Papua New Guinea</option>
<option value="Paracel Islands">Paracel Islands</option>
<option value="Paraguay">Paraguay</option>
<option value="Peru">Peru</option>
<option value="Philippines">Philippines</option>
<option value="Pitcairn Islands">Pitcairn Islands</option>
<option value="Poland">Poland</option>
<option value="Portugal">Portugal</option>
<option value="Puerto Rico">Puerto Rico</option>
<option value="Qatar">Qatar</option>
<option value="Reunion">Reunion</option>
<option value="Romania">Romania</option>
<option value="Russia">Russia</option>
<option value="Rwanda">Rwanda</option>
<option value="Saint Helena">Saint Helena</option>
<option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
<option value="Saint Lucia">Saint Lucia</option>
<option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
<option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
<option value="Samoa">Samoa</option>
<option value="San Marino">San Marino</option>
<option value="Sao Tome and Principe">Sao Tome and Principe</option>
<option value="Saudi Arabia">Saudi Arabia</option>
<option value="Senegal">Senegal</option>
<option value="Serbia">Serbia</option>
<option value="Serbia and Montenegro">Serbia and Montenegro</option>
<option value="Seychelles">Seychelles</option>
<option value="Sierra Leone">Sierra Leone</option>
<option value="Singapore">Singapore</option>
<option value="Slovakia">Slovakia</option>
<option value="Slovenia">Slovenia</option>
<option value="Solomon Islands">Solomon Islands</option>
<option value="Somalia">Somalia</option>
<option value="South Africa">South Africa</option>
<option value="South Korea">South Korea</option>
<option value="Spain">Spain</option>
<option value="Spratly Islands">Spratly Islands</option>
<option value="Sri Lanka">Sri Lanka</option>
<option value="Sudan">Sudan</option>
<option value="Suriname">Suriname</option>
<option value="Svalbard">Svalbard</option>
<option value="Swaziland">Swaziland</option>
<option value="Sweden">Sweden</option>
<option value="Switzerland">Switzerland</option>
<option value="Syria">Syria</option>
<option value="Taiwan">Taiwan</option>
<option value="Tajikistan">Tajikistan</option>
<option value="Tanzania">Tanzania</option>
<option value="Thailand">Thailand</option>
<option value="Togo">Togo</option>
<option value="Tokelau">Tokelau</option>
<option value="Tonga">Tonga</option>
<option value="Trinidad and Tobago">Trinidad and Tobago</option>
<option value="Tromelin Island">Tromelin Island</option>
<option value="Tunisia">Tunisia</option>
<option value="Turkey">Turkey</option>
<option value="Turkmenistan">Turkmenistan</option>
<option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
<option value="Tuvalu">Tuvalu</option>
<option value="USA">USA</option>
<option value="Uganda">Uganda</option>
<option value="Ukraine">Ukraine</option>
<option value="United Arab Emirates">United Arab Emirates</option>
<option value="United Kingdom">United Kingdom</option>
<option value="Uruguay">Uruguay</option>
<option value="Uzbekistan">Uzbekistan</option>
<option value="Vanuatu">Vanuatu</option>
<option value="Venezuela">Venezuela</option>
<option value="Viet Nam">Viet Nam</option>
<option value="Wake Island">Wake Island</option>
<option value="Wallis and Futuna">Wallis and Futuna</option>
<option value="West Bank">West Bank</option>
<option value="Western Sahara">Western Sahara</option>
<option value="Yemen">Yemen</option>
<option value="Yugoslavia">Yugoslavia</option>
<option value="Zambia">Zambia</option>
<option value="Zimbabwe">Zimbabwe</option>

</select>
<input type="radio" id="RadioButton3" name="G2" value="MT" style="position:absolute;left:26px;top:557px;z-index:32;" onClick="setvalue(this.value);" selected="true">
<input type="radio" id="RadioButton4" name="G2" value="NM" style="position:absolute;left:124px;top:559px;z-index:33;" onClick="setvalue(this.value);">
<div id="wb_Text16" style="position:absolute;left:50px;top:548px;width:69px;height:16px;background-color: transparent; z-index:34;">
<span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Metallo</strong></span></div>
<div id="wb_Text17" style="position:absolute;left:146px;top:559px;width:136px;height:16px;z-index:35;">
<span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Non-Metallo</strong></span></div>
<div id="wb_Text21" style="position:absolute; left:131px; top:591px; width:95px; height:16px; z-index:36;">
<span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Sub Type</strong></span></div>
<select name="C5" size="5" id="Combobox5" style="position:absolute; left:129px; top:615px; width:81px; height:85px; z-index:37;" onclick="showVari(this.value);">

</select>
<input type="submit" id="jQueryButton1" name="" value="Show Results" style="position:absolute;left:358px;top:756px;width:142px;height:28px;z-index:38;">
<input type="reset" id="Button2" name="" value="Reset Search" style="position:absolute;left:224px;top:756px;width:108px;height:28px;z-index:39;">


<div id="wb_CssMenu1" style="position:absolute;left:698px;top:462px;width:135px;height:162px;z-index:40;padding:0;">
<a href="TEM.html">&nbsp;TEM</a>
<a href="CTXM.html">&nbsp;CTXM</a>
<a href="SHV.html">&nbsp;SHV</a>
<a href="OXA.html">&nbsp;OXA</a>
<a href="KPC.html">&nbsp;KPC</a>
<a href="CARB.html">&nbsp;CARB</a>
</div>
<div id="wb_CssMenu4" style="position:absolute;left:842px;top:462px;width:135px;height:189px;z-index:41;padding:0;">
<a href="IMP.html">&nbsp;IMP</a>
<a href="VIM.html">&nbsp;VIM</a>
<a href="NDM.html">&nbsp;NDM</a>
</div>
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
<div id="wb_Text19" style="position:absolute;left: 699px;top: 365px;width:282px;z-index:26;">
<span style="color:#EEEEEE;font-family:tahoma;font-size:13px;">Interdisciplinary Biotechnology Unit<br>Aligarh Muslim University, Aligarh-202001<br>Uttar Pradesh, India<br>http://www.drasadlab.in</span></div>
<div id="wb_Text8" style="position:absolute; left:225px; top:594px; width:95px; height:16px; z-index:36;"> <span style="color:#EEEEEE;font-family:Arial;font-size:13px;"><strong>Variant</strong></span></div>
<select name="C9" size="5" id="C" onchange="ShowObjectWithEffect('', 1, 'slidedown', 500, 'swing');return false;" style="position:absolute; left:225px; top:616px; width:84px; height:83px; z-index:26;">
</div>

</select>
</form>
</body>
</html>