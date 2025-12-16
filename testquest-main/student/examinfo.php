<?Php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
$s_id=$_GET['s_id'];	
?>

<body>
 <?php if($s_id==0)
 {
	 ?> 
		<div class="tab-pane box active" id="edit" style="padding: 5px">
		<div class="box-content">
		<p style="font-size:17px;"><?php echo constant('TI_POPUP_TAKE_EXAM');?></p>
		</div>
		</div>
	 <?php 
 }
 else
	 {
		 $Re_Exam_date = date('Y-m-d', mktime(0, 0, 0, date('m'), date('d') + $s_id, date('Y')));	 
		 
		 
		 ?> 
  
<div class="tab-pane box active" id="edit" style="padding: 5px">
<div class="box-content">
<p style="font-size:17px;"><?php echo constant('TI_POPUP_TAKE_EXAM_AFTER_DAYS');?>&nbsp;<strong><?php echo $s_id;?></strong>&nbsp;<?php echo constant('TI_EXAM_ERROR_DAY');?> <?php echo constant('TI_EXAM_ERROR_ON_DATE');?> <?php echo date_convert_fech($Re_Exam_date);?></p>
</div>
</div>
<?php }?>
</body></html>