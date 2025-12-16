<?php
include('include/configure.php');
include('login_check.php');
$languages = get_languages();

if(!empty($_GET['exam_id']))
{
	$exam_id= $_GET['exam_id'];	 
	$subject_id= $_GET['subject_id'];
	$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from practice_exam_tab where exam_id='".$exam_id."' and exam_tab_subject_id='".$subject_id."'"));

	$question_ids_for_exam=$query_select_main_exam_tab['tab_questions_id'];
	$question_ids_for_subject_explode=explode(",",$question_ids_for_exam);
	$question_ids_for_subject_count=count($question_ids_for_subject_explode);

	$query_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * from subjects_description where languages_id='".$_SESSION['center_languages_id']."' and subjects_id='".$subject_id."'"));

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







	<div class="box-content padded">
		<div class="tab-content">
			<div class="tab-pane box active amit"  style="overflow-x:auto;">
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
					$i=1;
					for($Q=0;$Q<$question_ids_for_subject_count;$Q++)
					{
						$query=mysqli_query($con,"SELECT * FROM question where question_id='".$question_ids_for_subject_explode[$Q]."' order by question_id ASC");
						while($row=mysqli_fetch_array($query))
						{
							$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_description where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));

							$query_question_audio_video_paragraph=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));

							if(in_array($question_ids_for_subject_explode[$Q], $question_ids_for_subject_explode))//for section one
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
										{?>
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