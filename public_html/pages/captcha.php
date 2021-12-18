
<?php

     define('I_WIDTH',600);
	 define('I_HEIGHT',400);
	 
	 $img=imagecreatetruecolor(I_WIDTH,I_HEIGHT);
	 
	 $red=imagecolorallocate($img,255,0,0);
	 $green=imagecolorallocate($img,0,255,0);
	 $orange=imagecolorallocate($img,120,200,0);
	 
	 
	 imagefilledrectangle($img,10,10,40,50,$green);
	  //imageline($img,10,10,200,200,$red);
	  
	  
	  header('Content-type:image/png');
	  imagepng($img);
	 
	   imagedestroy($img);
	

?>
