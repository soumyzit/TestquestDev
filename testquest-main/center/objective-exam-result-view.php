<?php
include('include/configure.php');

include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
$total_second="";
$total_first="";
if(isset($_GET['token']) and isset($_GET['exam_id']) and isset($_GET['student_id']))
{
	$exam_id= decrypt_string($_GET['exam_id']);
	$token= $_GET['token'];	
	$student_id=decrypt_string($_GET['student_id']);
}

?>
<script type="text/javascript"
src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>
<style>
.amit table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
}

.amit table th div {
    border: 0px solid #ddd;
    text-align: center;
    padding: 8px;
	color:#707070;	
	font-size:15px;
}


.amit table td {
    border: 1px solid #ddd;    
}
.amit table table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 0px solid #ddd;
}
.amit table table th, td {
    border: none;
    text-align: left;
    padding: 8px;
}

amit.table tr:last-child{

	background: #ff0000;
	
}


/*.amit table tr:nth-child(even){background-color: #f2f2f2}
.amit table tr:nth-child(odd){background-color: #FFFFFF}*/
</style>

<?php

$query_main_exam_status_result=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$student_id."'"));

$query_exam_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM catigories_description where categories_id='".$query_main_exam_status_result['category_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));


$query_main_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam where exam_id='".$exam_id."'"));

$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['center_languages_id']."'"));
?>
<div id="dvContents">

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
						<i class="icon-lightbulb"></i>
						<?php echo constant('TI_MAIN_HEADING_OBJECTIVE_EXAM_VIEW_RESULT')." ".$query_exam_description['exam_name'];?>
					</h3>
				</div>
			</div>
		</div>
	</div>
        
     
	<div class="container-fluid padded">
			<div class="box">				
				<div class="box-header">    
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-bell"></i><?php echo constant('TI_SUB_HEADING1_MAIN_EXAM_RESULT_INFORMATION');?></a>
						</li>
						
					</ul>  
					<div style="float:right;margin-top:3px;margin-right:3px"><input type="button" id="btnPrint" value="<?php echo constant('TI_BUTTON_HISTORY_MAIN_RESULT_PRINT');?>" 
					class="btn btn-green"/>&nbsp;


					<a href="objective-exam-result-details.php?eid=<?php echo $_GET['exam_id'];?>&edy=<?php echo $_GET['exam_dy'];?>&estid=<?php echo $_GET['exam_st_id'];?>&sid=<?php echo $_GET['student_id'];?>&token=<?php echo $_GET['token'];?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>






					
				</div>
				<div class="box-content padded">
					<div class="tab-content">        
						<div class="tab-pane box active amit" id="list" style="margin-top:10px">
							<table cellpadding="0" cellspacing="0" border="0" >
								<tbody>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_EXAM_NAME');?></td>
										<td><?php echo $query_exam_description['exam_name'];?></td>
									</tr>									
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_SUBJECT') ?></td>
										<td>
										<?php 
											$topic_name="";
											$topic_id_explode=explode(',',$query_main_exam_status_result['subject_choose']);
											$count_topic_id=count($topic_id_explode);
											for($tab=0; $tab<$count_topic_id; $tab++)
											{

												$query_topic=mysqli_fetch_array(mysqli_query($con,"select subject_name from subjects_description where subjects_id='".$topic_id_explode[$tab]."' and languages_id='".$_SESSION['center_languages_id']."'"));
												$topic_name.= $query_topic['subject_name'].', ';
											}
											echo substr($topic_name,0,-2);
											?>
										</td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_QUESTIOIN');?></td>
										<td><?php echo $query_main_exam_status_result['total_question'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_MARKS');?></td>
										<td><?php echo $query_main_exam_status_result['total_score'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_SCORE');?></td>
										<td><?php echo $query_main_exam_status_result['user_score'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_PASSING_SCORE');?></td>
										<td><?php echo $query_main_exam_status_result['passing_score'];?></td>
									</tr>
										<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NEGATIVE_MARKS');?></td>
										<td>
										<?php 
										if($query_main_exam_status_result['neg_mark_status']==0)
										{
											
												echo '<i class="icon-remove-circle"></i>';
										}
										if($query_main_exam_status_result['neg_mark_status']==1)
										{
											echo '<i class="icon-ok-circle"></i>&nbsp;&nbsp;'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_MARKS").':&nbsp;&nbsp;'.$query_main_exam_status_result['negative_mark'];
										}
										?></td>
									</tr>
									
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER');?></td>
										<td><?php echo $query_main_exam_status_result['correct_answer'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER');?></td>
										<td><?php echo $query_main_exam_status_result['wrong_answer'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER');?></td>
										<td><?php echo $query_main_exam_status_result['nogiven_answer'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED');?></td>
										<td><?php echo $query_main_exam_status_result['total_question']-($query_main_exam_status_result['nogiven_answer']+$query_main_exam_status_result['wrong_answer']+$query_main_exam_status_result['correct_answer']);
										 $query_main_exam_status_result['nogiven_answer'];?>
										 </td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div> 





        
		<div class="container-fluid padded">
			<div class="box">			
				<div class="box-header"> 		

					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-balance-scale"></i>&nbsp;<?php echo constant('TI_SUB_HEADING2_MAIN_EXAM_RESULT_INFORMATION');?></a>
						</li>
						
					</ul>  
						
					
				</div>
				<div class="box-content padded" style="padding-top:20px">
					<div class="tab-content">
						<div class="amit">



<table cellpadding="0" cellspacing="0" border="0" >
	<thead>
		<tr>
			<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_NO');?></div></th>			
			<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></div></th>  
			
		</tr>
	</thead>
	<tbody>
		<?php
		$q=1;		
		$main_exam_to_question=mysqli_query($con,"select * from main_exam_to_question where exam_id='".$exam_id."'  order by main_exam_to_question_id");
		while($main_exam_to_question_result=mysqli_fetch_array($main_exam_to_question))
		{
			$query_main_exam_result=mysqli_query($con,"select * from main_exam_result where exam_id='".$exam_id."' and token='".$token."' and student_id='".$student_id."' and question_id='".$main_exam_to_question_result['question_id']."' and sub_question_id='".$main_exam_to_question_result['sub_question_id']."'");
			$main_exam_result=mysqli_fetch_array($query_main_exam_result);

			$query_question_result=mysqli_fetch_array(mysqli_query($con,"select * from question where question_id='".$main_exam_to_question_result['question_id']."'"));
			
			$query_question_description=mysqli_fetch_array(mysqli_query($con,"select * from question_description where question_id='".$main_exam_to_question_result['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));

			$query_question_audio_video_paragraph_result=mysqli_fetch_array(mysqli_query($con,"select * from question_audio_video_paragraph where question_id='".$main_exam_to_question_result['question_id']."' and languages_id='".$_SESSION['center_languages_id']."' and sub_question_id='".$main_exam_to_question_result['sub_question_id']."'"));

			?>
			<tr>
				<td Valign="top"><?php echo $q; 
			
		
			
			?></td>
				<td Valign="top">
				<table border="0">
				<?php
				if($main_exam_to_question_result['answer_type']=='101')// single Answer
				{
					if($main_exam_to_question_result['question_type']=='501')// 501=paragraph
					{
						
					?>					
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
						<td style="text-align:justify">							
							<?php echo $query_question_description['main_question'];?>
						</td>
					</tr>
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['sub_question'];?></td>
					</tr>
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
						<td>
							<table>
								<tr>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
								</tr>
								<?php
									for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
									{
								
									?>
									<tr>
										<td><?php echo $jj;?></td>
										<td>										
											<?php 
											if(!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false==$jj)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
											
											
										</td>
										<td>
											<?php 
											if($query_question_audio_video_paragraph_result['correct_answer']==$jj)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>
										<?php 
											$options='options_'.$jj;
											echo $query_question_audio_video_paragraph_result[$options];?>
										</td>
									</tr>
									<?php } ?>
									<tr>
										<td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
											
									if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
									{

											
										if($main_exam_result['result']==0)
										{
											echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
										}
										if($main_exam_result['result']==1)
										{
											echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
										}
										if($main_exam_result['result']==2)
										{
											echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
										}
									}
									else
									{
										
										echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
									}
										
										?>
										</td>
									</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
					</tr>
					<tr>
						<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
					</tr>
					<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>

					<?php 

					}
					if($main_exam_to_question_result['question_type']=='502')// 502=video
					{
					?>					
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
						<td style="text-align:justify">				
							<img src="img/video-org.png">					
						</td>
					</tr>
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['sub_question'];?></td>
					</tr>
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
						<td>
							<table>
								<tr>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
								</tr>
								<?php
									for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
									{								
									?>
									<tr>
										<td><?php echo $jj;?></td>
										<td>										
											<?php 
											if(!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false==$jj)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>							
										</td>
										<td>
											<?php 
											if($query_question_audio_video_paragraph_result['correct_answer']==$jj)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>
										<?php 
											$options='options_'.$jj;
											echo $query_question_audio_video_paragraph_result[$options];?>
										</td>
									</tr>
									<?php } ?>
									<tr>
										<td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
											
									if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
									{											
										if($main_exam_result['result']==0)
										{
											echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
										}
										if($main_exam_result['result']==1)
										{
											echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
										}
										if($main_exam_result['result']==2)
										{
											echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
										}
									}
									else
									{
										echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
									}
										
										?>
										</td>
									</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
					</tr>
					<tr>
						<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
					</tr>
					<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>

					<?php 
					}
					if($main_exam_to_question_result['question_type']=='503')// 503=audio
					{
					?>					
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
						<td style="text-align:justify">							
							
							
					
						<img src="img/audio-org.png">
						</td>
					</tr>
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['sub_question'];?></td>
					</tr>
					<tr>
						<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
						<td>
							<table>
								<tr>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
									<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
								</tr>
								<?php
									for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
									{
								
									?>
									<tr>
										<td><?php echo $jj;?></td>
										<td>										
											<?php 
											if(!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false==$jj)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
											
											
										</td>
										<td>
											<?php 
											if($query_question_audio_video_paragraph_result['correct_answer']==$jj)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>
										<?php 
											$options='options_'.$jj;
											echo $query_question_audio_video_paragraph_result[$options];?>
										</td>
									</tr>
									<?php } ?>
									<tr>
										<td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
											
												if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
									{

											
										if($main_exam_result['result']==0)
										{
											echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
										}
										if($main_exam_result['result']==1)
										{
											echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
										}
										if($main_exam_result['result']==2)
										{
											echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
										}
									}
									else
									{
										echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
									}
										
										?>
										</td>
									</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
					</tr>
					<tr>
						<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
						<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
					</tr>
					<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>

					<?php 
					}
					if($main_exam_to_question_result['question_type']=='504')// 504=multi answer
					{
					}
					if($main_exam_to_question_result['question_type']=='505')// 505=single answer
					{?>

						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
							<td style="text-align:justify"><?php echo $query_question_description['main_question'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
							<td>
								<table>
									<tr>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
									</tr>
									<?php
									for ($j = 1, $k = $query_question_result['total_options']; $j <= $k; $j++)
									{								
									?>
									<tr>
										<td><?php echo $j;?></td>
										<td>										
											<?php 
											if(!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false==$j)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>						

											<?php 
											if($query_question_audio_video_paragraph_result['correct_answer']==$j)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>
										<?php 
											$options='options_'.$j;
											echo $query_question_audio_video_paragraph_result[$options];?>
										</td>
									</tr>
									<?php } ?>
									<tr>
										<td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
									if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
									{

											
										if($main_exam_result['result']==0)
										{
											echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
										}
										if($main_exam_result['result']==1)
										{
											echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
										}
										if($main_exam_result['result']==2)
										{
											echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
										}
									}
									else
									{
										echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
									}
										
										?>
										</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>


					<?php
					}
					if($main_exam_to_question_result['question_type']=='507')// 507=fill in the blanks 
					{
						?>

						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
							<td style="text-align:justify"><?php echo $query_question_description['main_question'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
							<td>
								<table>
									<tr>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
									</tr>
									<?php
									for ($j = 1, $k = $query_question_result['total_options']; $j <= $k; $j++)
									{								
									?>
									<tr>
										<td><?php echo $j;?></td>
										<td>										
											<?php 
											if(!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false==$j)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>						

											<?php 
											if($query_question_audio_video_paragraph_result['correct_answer']==$j)
											{
												echo '<i class="icon-dot-circle-o"></i>';
											}
											else
											{
												echo '<i class="icon-circle-blank"></i>';
											}
											?>
										</td>
										<td>
										<?php 
											$options='options_'.$j;
											echo $query_question_audio_video_paragraph_result[$options];?>
										</td>
									</tr>
									<?php } ?>
									<tr>
										<td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
											
										if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
										{											
											if($main_exam_result['result']==0)
											{
											echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
											}
											if($main_exam_result['result']==1)
											{
											echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
											}
											if($main_exam_result['result']==2)
											{
											echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
											}
										}
										else
										{

										echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
										}
										
										?>
										</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>


					<?php

					}
					
				}
				if($main_exam_to_question_result['answer_type']=='102')// Multi Answer
				{
					if($main_exam_to_question_result['question_type']=='501')// 501=paragraph
					{?>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
							<td style="text-align:justify">							
								<?php echo $query_question_description['main_question'];?>									
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['sub_question'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
							<td>
								<table>
									<tr>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
									</tr>
									<?php	
									$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);
									$student_answer_explode=explode(",",!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{
									?>
										<tr>
											<td><?php echo $sb;?></td>
											<td>
												<?php
												if(in_array($sb,$student_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
												<?php
												if(in_array($sb,$correct_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
											<?php 
												$options='options_'.$sb;
												echo $query_question_audio_video_paragraph_result[$options];?>	
											
											</td>
										</tr>
									<?php
									}
									?>
									<tr><td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
										
if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
{
	if($main_exam_result['result']==0)
	{
	echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
	}
	if($main_exam_result['result']==1)
	{
	echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
	}
	if($main_exam_result['result']==2)
	{
	echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
	}
}
else
{
		echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';;
}
									
									?></td></tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>

					<?php	
					}
					if($main_exam_to_question_result['question_type']=='502')// 502=video
					{
					?>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
							<td style="text-align:justify">							
							
								<img src="img/video-org.png">
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['sub_question'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
							<td>
								<table>
									<tr>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
									</tr>
									<?php	
									$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);
									$student_answer_explode=explode(",",!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{
									?>
										<tr>
											<td><?php echo $sb;?></td>
											<td>
												<?php
												if(in_array($sb,$student_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
												<?php
												if(in_array($sb,$correct_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
											<?php 
												$options='options_'.$sb;
												echo $query_question_audio_video_paragraph_result[$options];?>	
											
											</td>
										</tr>
									<?php
									}
									?>
									<tr><td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
										
if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
{		
	if($main_exam_result['result']==0)
	{
		echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
	}
	if($main_exam_result['result']==1)
	{
		echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
	}
	if($main_exam_result['result']==2)
	{
		echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
	}
}
else
{
		echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
}							
									
									?></td></tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>
					<?php
					}
					if($main_exam_to_question_result['question_type']=='503')// 503=audio
					{?>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
							<td style="text-align:justify">							
								
								<img src="img/audio-org.png">
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['sub_question'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
							<td>
								<table>
									<tr>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
									</tr>
									<?php	
									$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);
									$student_answer_explode=explode(",",!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{
									?>
										<tr>
											<td><?php echo $sb;?></td>
											<td>
												<?php
												if(in_array($sb,$student_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
												<?php
												if(in_array($sb,$correct_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
											<?php 
												$options='options_'.$sb;
												echo $query_question_audio_video_paragraph_result[$options];?>	
											
											</td>
										</tr>
									<?php
									}
									?>
									<tr><td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
										
if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
{		
	if($main_exam_result['result']==0)
	{
		echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
	}
	if($main_exam_result['result']==1)
	{
		echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
	}
	if($main_exam_result['result']==2)
	{
		echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
	}
}
else
{
		echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
}								
									
									?></td></tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>
					<?php
					}
					if($main_exam_to_question_result['question_type']=='504')// 504=multi answer
					{
						?>
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
							<td style="text-align:justify">							
								<?php echo $query_question_description['main_question'];?>									
							</td>
						</tr>
					
						<tr>
							<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
							<td>
								<table>
									<tr>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
										<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
									</tr>
									<?php	
									$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);
									$student_answer_explode=explode(",",!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:false);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{
									?>
										<tr>
											<td><?php echo $sb;?></td>
											<td>
												<?php
												if(in_array($sb,$student_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
												<?php
												if(in_array($sb,$correct_answer_explode))
												{
													echo '<i class="icon-check"></i>';
												}
												else
												{
													echo '<i class="icon-check-empty"></i>';
												}
												
												?>
											</td>
											<td>
											<?php 
												$options='options_'.$sb;
												echo $query_question_audio_video_paragraph_result[$options];?>	
											
											</td>
										</tr>
									<?php
									}
									?>
									<tr><td colspan="4"><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS');?>:&nbsp;<?php 
if($main_exam_to_question_result['question_id']==(!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:false))
{		
	if($main_exam_result['result']==0)
	{
		echo '<span style="color:red">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER').'</span>';
	}
	if($main_exam_result['result']==1)
	{
		echo '<span style="color:Green">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER').'</span>';
	}
	if($main_exam_result['result']==2)
	{
		echo '<span style="color:orange">'.constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER').'</span>';
	}
}
else
{
		echo '<span style="color:blue">'.constant("TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED").'</span>';
}
									
									?></td></tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['Marks'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
							<td><?php echo $query_question_audio_video_paragraph_result['explanation'];?></td>
						</tr>
						<tr>
							<td><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></td>
							<td><?php echo $query_question_result['difficulty_level'];?></td>
						</tr>

					<?php
						
					}
					if($main_exam_to_question_result['question_type']=='505')// 505=single answer
					{
					}
					if($main_exam_to_question_result['question_type']=='507')// 507=fill in the blanks 
					{
					}
				}

				?>
				</table>
				
				
				</td>
			</tr>

			<?php
				$q++;
		}

		?>
		<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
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
</body> 

<script type="text/javascript">
        $(function () {
            $("#btnPrint").click(function () {
                var contents = $("#dvContents").html();
                var frame1 = $('<iframe />');
                frame1[0].name = "frame1";
                frame1.css({ "position": "absolute", "top": "-1000000px" });
                $("body").append(frame1);
                var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
                frameDoc.document.open();
                //Create a new HTML document.
                frameDoc.document.write('<html><head><title>Print Result</title>');
                frameDoc.document.write('</head><body>');
                //Append the external CSS file.
                frameDoc.document.write('<link href="css/student.css" rel="stylesheet" type="text/css" />');
                //Append the DIV contents.
                frameDoc.document.write(contents);
                frameDoc.document.write('</body></html>');
                frameDoc.document.close();
                setTimeout(function () {
                    window.frames["frame1"].focus();
                    window.frames["frame1"].print();
                    frame1.remove();
                }, 500);
            });
        });
    </script>
</html>