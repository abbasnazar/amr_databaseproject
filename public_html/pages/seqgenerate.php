<?php

 $id=$_GET['id'];
 $seq=$_GET['seq'];
 $filenm=$id.".txt";
 
    $f=fopen($filenm,"w");
	
	fwrite($f,$seq);
    fclose($f);
	
	//set_time_limit(0);
//path to the file	
//$file_path='$filename'
//Call the download function with file path,file name and file type
//output_file($file_path, $filenm, 'text/plain');

?>
<script type="text/javascript">

location="<?php echo $filenm; ?>";
</script>