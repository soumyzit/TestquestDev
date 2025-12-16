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
$total_marks="";
$total_marks="";
if(!empty($_GET['exam_id']))
{
	$exam_id= decrypt_string($_GET['exam_id']);
}
if(!empty($_GET['exam_id']))
{
	 $exam_id= decrypt_string($_GET['exam_id']);
	$query=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM practice_exam where exam_id='".$exam_id."'"));

	$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM practice_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['center_languages_id']."'"));

	$subject_id_explode=explode(',',$query['subject_choose']);
	$count_subjcht_id=count($subject_id_explode);
	$question_ids_for_exam="";
	for($t=0; $t<$count_subjcht_id; $t++)
	{
		
		$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from practice_exam_tab where exam_id='".$exam_id."' and exam_tab_subject_id='".$subject_id_explode[$t]."'"));

		$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';

	}
		
	$tab_questions_id=substr($question_ids_for_exam,0,-1);
	$queestion_explode_1=explode(',',$tab_questions_id);
	$all_question_ids=array_unique($queestion_explode_1);	
	$count_queestin_ids=count($all_question_ids);	
	$total_marks=array();
	$Easy=array();
	$Medium=array();
	$Hard=array();
	for($JJ=0;$JJ<$count_queestin_ids;$JJ++)
	{
		$query_exam_info=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question where question_id='".$queestion_explode_1[$JJ]."'"));	
		

		if($query_exam_info['difficulty_level']=='Easy')
		{
			//$Easy[]=$query_exam_info['difficulty_level'];
			$Easy[]=$query_exam_info['total_questions'];
		}
		if($query_exam_info['difficulty_level']=='Medium')
		{
			//$Medium[]=$query_exam_info['difficulty_level'];
			$Medium[]=$query_exam_info['total_questions'];
		}
		if($query_exam_info['difficulty_level']=='Hard')
		{
			//$Hard[]=$query_exam_info['difficulty_level'];
			$Hard[]=$query_exam_info['total_questions'];
		}
		
		$total_questions[]=$query_exam_info['total_questions'];	
		
		$number_of_subquestion_in_a_question=$query_exam_info['total_questions'];
		
		if($number_of_subquestion_in_a_question==1)
		{
			$query_exam_info_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$queestion_explode_1[$JJ]."' and languages_id='".$_SESSION['center_languages_id']."'"));			
			$total_marks[]=$query_exam_info_marks['Marks'];
		}
		else
		{
			for($k=1;$k<=$number_of_subquestion_in_a_question;$k++)
			{
				$query_exam_info_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$queestion_explode_1[$JJ]."' and sub_question_id='".$k."' and languages_id='".$_SESSION['center_languages_id']."'"));
			
				$total_marks[]=$query_exam_info_marks['Marks'];
			}
		}	

	}
	


	//sort($queestion_explode);	
	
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
.amit table tr:nth-child(even){background-color: #f2f2f2}
.amit table tr:nth-child(odd){background-color: #FFFFFF}
</style>
<script>
function getXMLHTTP() { 
		var xmlhttp=false;	
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}
		 	
		return xmlhttp;
    }
	function getQuestionSectionOne(exam_id,subject_id) {		
		
		var strURL="section-one-question.php?exam_id="+exam_id+"&subject_id="+subject_id;
		
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('sectiononediv').innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}

</script>




<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
						<i class="icon-edit"></i>
						<?php echo constant('TI_MAIN_HEADING_VIEW_EXAM_QUESTION')." ".$query_exam_description['exam_name'];?>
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
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_VIEW_EXAM_QUESTION');?></a>
						</li>
						
					</ul>  
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="exam.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
				<div class="box-content padded">
					<div class="tab-content">        
						<div class="tab-pane box active amit" id="list" style="margin-top:10px">
							<table cellpadding="0" cellspacing="0" border="0" >
								
								<tbody>
									<tr>
										<td><?php echo constant('TI_LABEL_EXAM_EXAMNAME');?></td>
										<td><?php echo $query_exam_description['exam_name'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_QUESTION_LAVEL_TOTAL_QUESTIOIN');?></td>
										<td><?php echo array_sum($total_questions);?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_QUESTION_LAVEL_TOTAL_MARKS');?></td>
										<td><?php  if(!empty($total_marks))
											{
												echo array_sum($total_marks);
											}?>
										</td>
									</tr>
									
									<tr>
										<td><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_EASY_QUESTION');?></td>
										<td><?php 
										if(!empty($Easy))
										{
											echo array_sum($Easy);
										}
										else
										{ 
											echo "0";
										}
										?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM_QUESTION');?></td>
										<td>
											<?php 
											if(!empty($Medium))
											{										
												echo array_sum($Medium);
											}
											else
											{ 
												echo "0";
											}?>
										</td>
									</tr>
									<tr>
										<td><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_HARD_QUESTION');?></td>
										<td><?php
										if(!empty($Hard))
										{	
											echo array_sum($Hard);
											
										} 
										else
										{ 
											echo "0";
										} ?></td>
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
					
					<?php
						$subject_id_explode=explode(',',$query['subject_choose']);
						$count_subject_id=count($subject_id_explode);
						$total_second=0;
						for($tab=0; $tab<$count_subject_id; $tab++)
						{

							$query_sub=mysqli_fetch_array(mysqli_query($con,"select subject_name from subjects_description where subjects_id='".$subject_id_explode[$tab]."' and languages_id='".$_SESSION['center_languages_id']."'"));

							$query_tab_question_count =mysqli_fetch_array( mysqli_query($con,"SELECT count(*) as total from practice_exam_to_question where exam_id='".$exam_id."' and  subjects_id='".$subject_id_explode[$tab]."'"));
							$count_question= $query_tab_question_count['total'];

							if($tab==0)
							{								
								$total_first=1;
							}
							else
							{								
								$total_first=$total_second+1;
							}							
							 
							$total_second +=$count_question;						
							?>

							<button type="submit" class="btn btn-tab-exam-question" style="margin:3px;" onclick="getQuestionSectionOne('<?php echo $exam_id;?>','<?php echo $subject_id_explode[$tab];?>');"><?php echo $query_sub['subject_name'].' ('.$count_question.') ';?></button>

						<?php }				
						
						$query_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * from subjects_description where languages_id='".$_SESSION['center_languages_id']."' and subjects_id='".$subject_id_explode[0]."'"));
						?>
						
					
				</div>
				<div class="box-content padded" style="padding-top:20px">
					<div class="tab-content">
						<div class="amit" id="sectiononediv">

						<div style="color: #707070; font-size: 15px;padding:8px 0 8px 0px;font-weight: 600;"><?php echo constant("TI_LABEL_SUBJECT_SUBJECT_NAME")."&nbsp;:-".$query_subject['subject_name'];?></div>

				<table cellpadding="0" cellspacing="0" border="0" >
					<thead>
						<tr>
							<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_NO');?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_ID');?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></div></th>  
							
						</tr>
					</thead>
					<tbody>
					<?php 

					$query_select_main_exam_tab_first=mysqli_fetch_array(mysqli_query($con,"Select * from practice_exam_tab where exam_id='".$exam_id."' and exam_tab_subject_id='".$subject_id_explode[0]."'"));
					$question_ids_for_tab_first=$query_select_main_exam_tab_first['tab_questions_id'];
					$question_ids_for_tab_first_explode=explode(",",$question_ids_for_tab_first);
					$question_ids_for_tab_first_count=count($question_ids_for_tab_first_explode);


					$i=1;
					for($Q=0;$Q<$question_ids_for_tab_first_count;$Q++)
					{
						
						$query=mysqli_query($con,"SELECT * FROM question where question_id='".$queestion_explode_1[$Q]."' order by question_id ASC");

						while($row=mysqli_fetch_array($query))
						{
							$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_description where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));

							$query_question_audio_video_paragraph=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));



							if(in_array($question_ids_for_tab_first_explode[$Q], $queestion_explode_1))//for section one
							{?>
								<tr>
							<td Valign="top"><?php echo $i;?></td>
							<td Valign="top"><?php echo $row['question_id'];?></td>
							<td>
								<table border="0">
									<?php
									if($row['question_type']=='503')// 503=Audio
									{
										if($row['answer_type']=='101')// single Answer
										{?>
											<tr>
												<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
												<td style="text-align:justify">								
												<audio controls loop><source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/ogg">	<source src="../audio/<?php echo $query_question_description['main_question'];?>"type="audio/mpeg">Your browser does not support the audio element.</audio>
												</td>
											</tr>
											<?php
											$query_question_audio_video_paragraph_p=mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'");				
											$sub_no=1;
											while($result=mysqli_fetch_array($query_question_audio_video_paragraph_p))
											{
											?>
											<tr>
												<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;&nbsp;<?php echo $i.'.'.$sub_no;?></td>
												<td><?php echo $result['sub_question'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
												<td>
													<table cellpadding="0" cellspacing="0" border="1">
														<tr>
															<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
															<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
															<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
														</tr>
														<?php
														for ($sb = 1, $sbr = $row['total_options']; $sb <= $sbr; $sb++)
														{
														?>
														<tr>
															<td><?php echo $sb;?></td>
															<td>

<?php 
if($result['correct_answer']==$sb)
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
																<?php $options='options_'.$sb;
																echo $result[$options];
																?>
															</td>
														</tr>
														<?php } ?>
													</table>
												</td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
												<td><?php echo $result['Marks'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
												<td><?php echo $result['hint'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
												<td><?php echo $result['explanation'];?></td>
											</tr>
											<tr><td colspan="2"></td></tr>
											<?php 
											$sub_no++;
											}
										}
										if($row['answer_type']=='102')// Multi Answer
										{?>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
											<td style="text-align:justify">
											<audio controls loop><source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/ogg"><source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/mpeg">Your browser does not support the audio element.</audio> 
											</td>
										</tr>
										<?php
										$query_question_audio_video_paragraph_p=mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'");				
										$sub_no1=1;
										while($result=mysqli_fetch_array($query_question_audio_video_paragraph_p))
										{
										$correct_answer_explode=explode(",",$result['correct_answer']);
										?>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;&nbsp;<?php echo $i.'.'.$sub_no1;?></td>
											<td><?php echo $result['sub_question'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
											<td>
											<table cellpadding="0" cellspacing="0" border="0">
												<tr>
													<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
													<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
													<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
												</tr>
												<?php
												for ($sb = 1, $sbr = $row['total_options']; $sb <= $sbr; $sb++)
												{
												?>
												<tr>
													<td><?php echo $sb;?></td>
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
														<?php $options='options_'.$sb;
														echo $result[$options];?>
													</td>
												</tr>
												<?php } ?>
											</table>
											</td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
											<td><?php echo $result['Marks'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
											<td><?php echo $result['hint'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
											<td><?php echo $result['explanation'];?></td>
										</tr>
										<tr><td colspan="2"></td></tr>
									<?php $sub_no1++;
									}
								}
							}//503=Audio END
							if($row['question_type']=='507' or $row['question_type']=='505')// 507=Fill In The Blanks or 505=single Answer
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
											<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
											<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
										</tr>
										<?php
										for ($j = 1, $k = $row['total_options']; $j <= $k; $j++)
										{								
										?>
										<tr>
											<td><?php echo $j;?></td>
											<td>
<?php 
if($query_question_audio_video_paragraph['correct_answer']==$j)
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
												echo $query_question_audio_video_paragraph[$options];?>
											</td>
										</tr>
										<?php } ?>
									</table>										
								</td>
							</tr>
							<tr>
								<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
								<td><?php echo $query_question_audio_video_paragraph['Marks'];?></td>
							</tr>
							<tr>
								<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
								<td><?php echo $query_question_audio_video_paragraph['hint'];?></td>
							</tr>
							<tr>
								<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
								<td><?php echo $query_question_audio_video_paragraph['explanation'];?></td>
							</tr>
							<tr><td colspan="2"></td></tr>
							<?php }//507=Fill In The Blanks or 505=single Answer END

							if($row['question_type']=='504')// 504=Single Question Multi Answer
							{?>
							<tr>
								<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
								<td style="text-align:justify"><?php echo $query_question_description['main_question'];?></td>
							</tr>
							<tr>
								<td>
									<?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?>
								</td>
								<td>
									<table>
										<tr>
											<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
											<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
											<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
										</tr>
										<?php													
										$correct_answer_explode=explode(",",$query_question_audio_video_paragraph['correct_answer']);
										for ($j = 1, $k = $row['total_options']; $j <= $k; $j++)
										{?>
										<tr>
											<td><?php echo $j;?></td>
											<td>

<?php
if(in_array($j,$correct_answer_explode))
{
echo '<i class="icon-check"></i>';
}
else
{
echo '<i class="icon-check-empty"></i>';
}
?>


</td>
											<td><?php 
												$options='options_'.$j;
												echo $query_question_audio_video_paragraph[$options];?>
											</td>
										</tr>												
										<?php } ?>
									</table>
								</td>
							</tr>
							<tr>
								<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
								<td><?php echo $query_question_audio_video_paragraph['Marks'];?></td>
							</tr>
							<tr>
								<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
								<td><?php echo $query_question_audio_video_paragraph['hint'];?></td>
							</tr>
							<tr>
								<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
								<td><?php echo $query_question_audio_video_paragraph['explanation'];?></td>
							</tr>
							<tr><td colspan="2"></td></tr>
							<?php } //504=Single Question Multi Answer END
							if($row['question_type']=='501')// 501=Paragraph
							{
								if($row['answer_type']=='101')// single Answer
								{?>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
										<td style="text-align:justify"><?php echo $query_question_description['main_question'];?></td>
									</tr>
									<?php
									$query_question_audio_video_paragraph_p=mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'");				
									$sub_no=1;
									while($result=mysqli_fetch_array($query_question_audio_video_paragraph_p))
									{
									?>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;&nbsp;<?php echo $i.'.'.$sub_no;?></td>
											<td><?php echo $result['sub_question'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
											<td>
												<table>
													<tr>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
													</tr>
													<?php
													for ($sb = 1, $sbr = $row['total_options']; $sb <= $sbr; $sb++)
													{
													?>
														<tr>
															<td><?php echo $sb;?></td>
															<td>											

<?php 
if($result['correct_answer']==$sb)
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
																$options='options_'.$sb;
																echo $result[$options];?>
															
															
															</td>
														</tr>
													<?php } ?>
												</table>
											</td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
											<td><?php echo $result['Marks'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
											<td><?php echo $result['hint'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
											<td><?php echo $result['explanation'];?></td>
										</tr>
										<tr><td colspan="2"></td></tr>
										<?php 
										$sub_no++;
									}									
								}
								if($row['answer_type']=='102')// Multi Answer
								{?>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
										<td style="text-align:justify"><?php echo $query_question_description['main_question'];?></td>
									</tr>
									<?php
									$query_question_audio_video_paragraph_p=mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'");				
									$sub_no1=1;
									while($result=mysqli_fetch_array($query_question_audio_video_paragraph_p))
									{
										$correct_answer_explode=explode(",",$result['correct_answer']);
										?>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;&nbsp;<?php echo $i.'.'.$sub_no1;?></td>
											<td><?php echo $result['sub_question'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
											<td>
												<table>
													<tr>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
													</tr>
													<?php
													for ($sb = 1, $sbr = $row['total_options']; $sb <= $sbr; $sb++)
													{
													?>
													<tr>
														<td><?php echo $sb;?></td>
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
															echo $result[$options];?>	
														
														</td>
													</tr>
													<?php } ?>
												</table>
											</td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
											<td><?php echo $result['Marks'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
											<td><?php echo $result['hint'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
											<td><?php echo $result['explanation'];?></td>
										</tr>
										<tr><td colspan="2"></td></tr>
										<?php $sub_no1++;
									}
								}
							}//501=Paragraph END
							if($row['question_type']=='502')// 502=Video
							{
								if($row['answer_type']=='101')// single Answer
								{?>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
										<td style="text-align:justify">			
										
											<video width="425" height="240" autoplay controls preload loop>
											<source src="../video/<?php echo $query_question_description['main_question'];?>" type="video/mp4">
											<source src="../video/<?php echo $query_question_description['main_question'];?>" type="video/ogg">
											Your browser does not support the video tag.
											</video>				
										</td>
									</tr>
									<?php
									$query_question_audio_video_paragraph_p=mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'");				
									$sub_no=1;
									while($result=mysqli_fetch_array($query_question_audio_video_paragraph_p))
									{
									?>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;&nbsp;<?php echo $i.'.'.$sub_no;?></td>
											<td><?php echo $result['sub_question'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
											<td>
												<table>
													<tr>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
													</tr>
													<?php
													for ($sb = 1, $sbr = $row['total_options']; $sb <= $sbr; $sb++)
													{
													?>
														<tr>
															<td><?php echo $sb;?></td>
															<td>
															


<?php 
if($result['correct_answer']==$sb)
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
																$options='options_'.$sb;
																echo $result[$options];?>
															
															
															</td>
														</tr>
													<?php } ?>
												</table>
											</td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
											<td><?php echo $result['Marks'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
											<td><?php echo $result['hint'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
											<td><?php echo $result['explanation'];?></td>
										</tr>
										<tr><td colspan="2"></td></tr>
										<?php 
										$sub_no++;
									}	
								}
								if($row['answer_type']=='102')// Multi Answer
								{?>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
										<td style="text-align:justify">							
										<video width="425" height="240" autoplay controls preload loop>
											<source src="../video/<?php echo $query_question_description['main_question'];?>" type="video/mp4">
											<source src="../video/<?php echo $query_question_description['main_question'];?>" type="video/ogg">
											Your browser does not support the video tag.
											</video> 									
										</td>
									</tr>
									<?php
									$query_question_audio_video_paragraph_p=mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'");				
									$sub_no1=1;
									while($result=mysqli_fetch_array($query_question_audio_video_paragraph_p))
									{
										$correct_answer_explode=explode(",",$result['correct_answer']);
										?>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?>&nbsp;&nbsp;<?php echo $i.'.'.$sub_no1;?></td>
											<td><?php echo $result['sub_question'];?></td>
										</tr>
										<tr>
											<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION');?></td>
											<td>
												<table>
													<tr>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_NO');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CORRECT');?></td>
														<td><?php echo constant('TI_TABLE_QUESTION_CHOICES_CHOICES');?></td>
													</tr>
													<?php
													for ($sb = 1, $sbr = $row['total_options']; $sb <= $sbr; $sb++)
													{
													?>
														<tr>
															<td><?php echo $sb;?></td>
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
																echo $result[$options];?>	
															
															</td>
														</tr>
														<?php } ?>
													</table>
												</td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
												<td><?php echo $result['Marks'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_HINT');?></td>
												<td><?php echo $result['hint'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION');?></td>
												<td><?php echo $result['explanation'];?></td>
											</tr>
											<tr><td colspan="2"></td></tr>
											<?php $sub_no1++;
										}
									}
								}//502=Video END	




							?>

								</table>
							</td>
						</tr>
								
								
							<?php }
							
						
						}
						$i++;
					}
					?>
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
</html>