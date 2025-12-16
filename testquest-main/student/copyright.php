<?php
 if(function_exists('copyright2'))
 {
	 echo copyright2();
 }
 else
 {
	$string='';
	$string.='<div style="clear:both;color:#aaa; padding:20px;">';
	$string.='<center>Please Buy Licence from &nbsp; <a href="https://testquest.in">TestQuest eLearning Pvt Ltd</a></center>';
	$string.='</div>'; 
	echo $string;
 }

?>



<!--<div style="clear:both;color:#aaa; padding:20px;">
	<center><?php //echo constant('TI_COPY');?>  <a href="#" target="_blank"><?php //echo $query_general_setting['g_copyright'];?></a></center>
	<center><?php //echo decrypt_string($query_general_setting['desby']);?></center>
</div> --> 