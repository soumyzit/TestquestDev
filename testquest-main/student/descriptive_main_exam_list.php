<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';

	$query_student_result= mysqli_fetch_array(mysqli_query($con,"SELECT * FROM student WHERE student_id='".$_SESSION['student_id']."'"));
	
?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-pencil-ruler"></i>
                        <?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_EXAM');?> </h3>
                    </div>
                </div>
            </div>
        </div>       
		<div class="container-fluid padded">
			<div class="box">
				<?php include("message.php");?>
					<div class="box-header">    
						<ul class="nav nav-tabs nav-tabs-left">
							<li class="active">
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_SUBJECTIVE_EXAM');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_EXAMLIST_EXAM_NAME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_EXAMLIST_EXAM_START_DATE');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_EXAMLIST_EXAM_START_TIME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 
											$current_date=date('Y-m-d');
								
											

//$query=mysqli_query($con,"SELECT * from descriptive_main_exam where category_id='".$query_student_result['category_id']."'and subcategories_id='".$query_student_result['subcategories_id']."' and exam_date <='".$current_date."' and exam_status=1");	

$query=mysqli_query($con,"SELECT * from descriptive_main_exam where category_id='".$query_student_result['category_id']."'and subcategories_id='".$query_student_result['subcategories_id']."' and  exam_status=1");
											
											while($row=mysqli_fetch_array($query))
											{	
																							
												$query_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam_description where exam_id='".$row['exam_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));
											?>
											<tr>
												
												<td><?php echo $query_description['exam_name'];?></td>
												<td><?php echo date_convert_fech($row['exam_date']);?> </td>
												<td><?php echo $time_in_12_hour_format  = DATE("g:i a", STRTOTIME($row['exam_time']));?></td>
												
												<td align="center">
												<?php 
												if($row['re_exam_day']==0)
{?>		
	<!-- <a data-toggle="modal" href="descriptive_terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo MainExamToken($row['exam_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a> -->


<?php
$query1 = "select * from descriptiv_main_exam_status where  center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."'";
	$check_exam_query1=mysqli_num_rows(mysqli_query($con,$query1));
	if($check_exam_query1 >=1)
	{
		$result1 = mysqli_query($con,$query1);
		$row1 = mysqli_fetch_array($result1);
		$Exam_status= $row1['status'];
		if($Exam_status==1)
		{	
			
			?>
			<a data-toggle="modal" href="descriptive_terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo $row1['token'];?>" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_COMPLETE_EXAM');?></a>
		<?php }
		else
		{?>
			<a style="cursor:pointer;"><div class="btn btn-black btn-small "><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM');?> </div></a>
		<?php }

	}
	else
	{?>
		<a data-toggle="modal" href="descriptive_terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo MainExamToken($row['exam_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
	<?php }							

	}
else
{		

}

?>

													

													
												</td>
											</tr>
											<?php } ?>                                
										</tbody>
									</table>
								</div>        
								
		
            
		</div>
	</div>
</div>            
</div>       
<?php include("copyright.php");?>
</div>
</div>







<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;"></div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">      
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>


<div id="take_exam-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_take_exam" style="color:#fff; font-size:16px;"></div>
	</div>
    <div class="modal-body" id="modal-body-take_exam"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">      
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>


<script>
function modal_view_take_exam(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-take_exam').innerHTML = 
		'<iframe id="frame1" src="examinfo_popup.php?s_id='+param2+'" width="100%" height="100" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_take_exam').innerHTML = param1.replace("_"," ");
}
</script>


<script>
function modal_view_student_profile(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="examinfo.php?s_id='+param2+'" width="100%" height="100" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}
</script>
</body>
</html>