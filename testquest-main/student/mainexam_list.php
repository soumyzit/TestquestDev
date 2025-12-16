<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';

?>

	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-bullseye"></i>
                        <?php echo constant('TI_MAIN_HEADING_EXAM_OBJECTIVE_LIST');?> </h3>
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
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_EXAMLIST');?></a>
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
										<th><div><?php echo constant('TI_LABEL_EXAMLIST_EXPIRY_DATE');?></div></th> 
										<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
									</tr>
								</thead>
								<tbody>
								<?php 
								$current_date=date('Y-m-d');


	//$query=mysqli_query($con,"student_exam_available.exam_available_id,student_exam_available.exam_id,student_exam_available.student_id,student_exam_available.exam_expiry_date, student_exam_available.package_or_individual_exam_buy_status, main_exam.exam_id as mainExamID, main_exam.category_id, main_exam.subcategories_id, main_exam.subject_choose, main_exam.subject_id, main_exam.exam_date, main_exam.exam_duration, main_exam.passing_percentage, main_exam.re_exam_day, main_exam.neg_mark_status, main_exam.negative_marks, main_exam.result_show_on_mail, main_exam.after_exam_show_result, main_exam.exam_status,main_exam.sale_exam_without_packages_status,main_exam.exam_price,main_exam_description.exam_id as mainExamDescID, main_exam_description.languages_id, main_exam_description.exam_name, main_exam_description.terms_condition from terms_condition INNER join main_exam ON student_exam_available.exam_id = main_exam.exam_id JOIN main_exam_description ON student_exam_available.exam_id = main_exam_description.exam_id where student_exam_available.student_id='".$_SESSION['student_id']."' and main_exam_description.languages_id='".$_SESSION['student_languages_id']."'");

 
											
$query=mysqli_query($con,"SELECT * from student_exam_available where student_id='".$_SESSION['student_id']."'");


while($row=mysqli_fetch_array($query))
{
	$query_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam where exam_id='".$row['exam_id']."'"));

	$query_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$row['exam_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));

	if($row['package_or_individual_exam_buy_status']==1)//individual exam
	{?>
	<tr>
		<td><?php echo $query_description['exam_name'];?></td>
		<td  align="center">----</td>
		<td align="center">
			<?php 
			if($query_exam['re_exam_day']==0)
			{	
				
				$query1 = "select * from main_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."'";
				$check_exam_query1=mysqli_num_rows(mysqli_query($con,$query1));
				if($check_exam_query1 >=1)
				{
					$result1 = mysqli_query($con,$query1);
					$row1 = mysqli_fetch_array($result1);
					$Exam_status= $row1['status'];
					if($Exam_status==1)
					{	
						
						?>
						<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo $row1['token'];?>" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_COMPLETE_EXAM');?></a>
					<?php }
					else
					{?>
						<a style="cursor:pointer;"><div class="btn btn-black btn-small "><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM');?> </div></a>
					<?php }

				}
				else
				{?>
					<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo MainExamToken($row['exam_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
			<?php }

			}
			else
			{
				$query1 = "select max(id) as main_exam_status_id, max(exam_date) as max_date from main_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."'";
				$result1 = mysqli_query($con,$query1);
				$row1 = mysqli_fetch_array($result1);
				$date2= $row1['max_date'];
				$main_exam_status_id= $row1['main_exam_status_id'];
				$query_status_result = mysqli_fetch_array(mysqli_query($con,"select * from main_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."' and id='".$main_exam_status_id."'"));
				

				$Exam_status= $query_status_result['status'];
				if($Exam_status==1)
				{?>
					<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo $query_status_result['token'];?>" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_PRATICE_MAIN_LIST_COMPLETE_EXAM');?></a>
				<?php }
				else
				{
					$date1 = date('Y-m-d');
					$days = floor(abs((strtotime($date1) - strtotime($date2))) / (60 * 60 * 24));
					$re_exam_day=$query_exam['re_exam_day'];
					$Diff_day_sow_your_exam=$query_exam['re_exam_day']-$days;
					if($days >= $re_exam_day)
					{
					?>
						<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo MainExamToken($row['exam_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
					<?php
					}
					else
					{
					?>
						<a data-toggle="modal" href="#question-modal-form" onclick="modal_view_student_profile('<i class=icon-time icon-2x></i> Time_Remaining',<?php echo $Diff_day_sow_your_exam;?>)" class="btn btn-red btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
					<?php
					}
				}
			}?>
		</td>
	</tr>
<?php
}
else
{
	if($row['exam_expiry_date']>=$current_date)
	{?>
		<tr>	
		<td><?php echo $query_description['exam_name'];?></td>
		<td  align="center"><?php echo date_convert_fech($row['exam_expiry_date']);?></td>
		<td align="center">
		<?php 
		if($query_exam['re_exam_day']==0)
		{
			$query1 = "select * from main_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."'";
			$check_exam_query1=mysqli_num_rows(mysqli_query($con,$query1));
			if($check_exam_query1 >=1)
			{
				$result1 = mysqli_query($con,$query1);
				$row1 = mysqli_fetch_array($result1);
				$Exam_status= $row1['status'];
				if($Exam_status==1)
				{	
					
					?>
					<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo $row1['token'];?>" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_COMPLETE_EXAM');?></a>
				<?php }
				else
				{?>
					<a style="cursor:pointer;"><div class="btn btn-black btn-small "><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM');?> </div></a>
				<?php }

			}
			else
			{?>
				<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo MainExamToken($row['exam_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
			<?php }

		}
		else
		{
			$query1 = "select max(id) as main_exam_status_id, max(exam_date) as max_date from main_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."'";
			$result1 = mysqli_query($con,$query1);
			$row1 = mysqli_fetch_array($result1);
			$date2= $row1['max_date'];
			$main_exam_status_id= $row1['main_exam_status_id'];

			$query_status_result = mysqli_fetch_array(mysqli_query($con,"select * from main_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$row['exam_id']."' and student_id='".$_SESSION['student_id']."' and id='".$main_exam_status_id."'"));
	

			$Exam_status= $query_status_result['status'];
			if($Exam_status==1)
			{?>
				<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo $query_status_result['token'];?>" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_PRATICE_MAIN_LIST_COMPLETE_EXAM');?></a>
			<?php }
			else
			{
				$date1 = date('Y-m-d');
				$days = floor(abs((strtotime($date1) - strtotime($date2))) / (60 * 60 * 24));
				$re_exam_day=$query_exam['re_exam_day'];
				$Diff_day_sow_your_exam=$query_exam['re_exam_day']-$days;
				if($days >= $re_exam_day)
				{
				?>
					<a data-toggle="modal" href="terms_and_conditions.php?exam_id=<?php echo encrypt_string($row['exam_id']); ?>&token=<?php echo MainExamToken($row['exam_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
				<?php
				}
				else
				{
				?>
					<a data-toggle="modal" href="#question-modal-form" onclick="modal_view_student_profile('<i class=icon-time icon-2x></i> Time_Remaining',<?php echo $Diff_day_sow_your_exam;?>)" class="btn btn-red btn-small"><?php echo constant('TI_BUTTON_EXAMLIST_TAKE_EXAM');?></a>
				<?php
				}
			}
	
		}

?>

													

													
												</td>
										</tr>

<?php
	}
}
							

 } ?>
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