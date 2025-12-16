<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';
if(!empty($_GET['sid']))
{
	$subjects_id= decrypt_string($_GET['sid']);
	$query_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM subjects_description where subjects_id='".$subjects_id."' and languages_id='".$_SESSION['center_languages_id']."'"));
}
?>	
<script type="text/javascript"
  src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>
 <style type="text/css">
    .Table
    {
        display: table;
    }
    .Title
    {
        display: table-caption;
        text-align: center;
        font-weight: bold;
        font-size: larger;
    }
    .Heading
    {
        display: table-row;
        font-weight: 600;
        text-align: center;
    }
    .Row
    {
        display: table-row;
    }
    .Cell
    {
        display: table-cell;
        border:#EAEBEF solid;
        border-width: thin;
        padding-left: 5px;
        padding-right: 5px;
    }
</style>
<div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-edit"></i>
                       <?php echo constant('TI_MAIN_HEADING_VIEWQUESTION');?>
						</h3>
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
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo $query_subject['subject_name'];?> <?php echo constant('TI_SUB_HEADING1_VIEWQUESTION');?> </a>
						</li>
						
					</ul>
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="subject.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
				<div class="box-content padded">
					<div class="tab-content">
						<div class="tab-pane box active" id="list">
							<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
								<thead>
									<tr>
										<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_NO');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_ID');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></div></th> <th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
									</tr>
								</thead>
								<tbody>
							<?php 	

								$query=mysqli_query($con,"SELECT * FROM question where subjects_id='".$subjects_id."' and center_id='".$_SESSION['center_id']."' and create_by=1 order by question_id DESC");

								
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 							
									$i++;
								$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_description where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));


								$query_question_audio_video_paragraph=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$row['question_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));
							?>
								<tr>
									<td valign="top"><?php echo $i;?></td>
									<td Valign="top" style="width:80px"><?php echo $row['question_id'];?></td>
									<td>
										<table border="0">
										<?php 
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


										<?php }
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

										<?php }	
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
													<tr><td></td></td></td></tr>
													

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
													<tr><td></td></td></td></tr>

												<?php $sub_no1++;
													}
											}
										}																		
										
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
													<tr><td></td></td></td></tr>
													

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
													<tr><td></td></td></td></tr>

												<?php $sub_no1++;
													}
											}
										}																		
										


										if($row['question_type']=='503')// 503=Audio
										{
											if($row['answer_type']=='101')// single Answer
											{?>
												<tr>
													<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
													<td style="text-align:justify">								
														
														<audio controls loop>
														<source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/ogg">
														<source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/mpeg">
														Your browser does not support the audio element.
														</audio> 
																											
													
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
													<tr><td></td></td></td></tr>
													

												<?php 
													$sub_no++;
												}	
												
											}
											if($row['answer_type']=='102')// Multi Answer
											{?>
												<tr>
													<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH');?></td>
													<td style="text-align:justify">
													
													
													
													<audio controls loop>
														<source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/ogg">
														<source src="../audio/<?php echo $query_question_description['main_question'];?>" type="audio/mpeg">
														Your browser does not support the audio element.
														</audio> 
													
													
													
													
													
													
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
													<tr><td></td></td></td></tr>

												<?php $sub_no1++;
													}
											}
										}																		
										?>

										</table>
									</td>
									
									<td>									
									<?php
									if($row['question_status']==1)
									{?>	
										<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('objective-questions-status.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo encrypt_string($row['subjects_id']);?>')"class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>

									<?php }
									else
									{ ?>	
										<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('objective-questions-status.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo encrypt_string($row['subjects_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
									<?php } ?>

									<?php if($row['question_type']=='504'){// single multi answer?>
									<a href="edit_question_multi_answer.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>

									<?php 					
									
									if($row['question_type']=='507' or $row['question_type']=='505'){// single single answer?>
									<a href="edit_question_fill_in_blanks.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>"  class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>


									<?php if($row['question_type']=='501' and $row['answer_type']=='101'){// single single answer?>
									<a href="edit_paragraph_single_question.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>"  class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>

									<?php if($row['question_type']=='501' and $row['answer_type']=='102'){// single single answer?>
									<a href="edit_paragraph_multi_question.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>"  class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>



									<?php if($row['question_type']=='502' and $row['answer_type']=='101'){// video single answer?>
									<a href="edit_paragraph_video_single_question.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>


									<?php if($row['question_type']=='502' and $row['answer_type']=='102'){// video single answer?>
									<a href="edit_paragraph_video_multi_question.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>


									<?php if($row['question_type']=='503' and $row['answer_type']=='101'){// audio single answer?>
									<a href="edit_paragraph_audio_single_question.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>


									<?php if($row['question_type']=='503' and $row['answer_type']=='102'){// audio single answer?>
									<a href="edit_paragraph_audio_multi_question.php?question_id=<?php echo encrypt_string($row['question_id']);?>&subjects_id=<?php echo $_GET['sid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<?php } ?>

									<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('objective-questions-delete.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo $_GET['sid'];?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a> </a>
									
									
									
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




</body>

<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_VIEWQUESTION_DELETE');?></div>
    <div class="modal-footer">
    	<a href="#" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<!-----------HIDDEN MODAL ACTIVE STATUS CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="#" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_DEACTIVE');?></div>
    <div class="modal-footer">
    	<a href="#" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>

<script>
function modal(param1 ,param2 ,param3)
{
	document.getElementById('modal-body').innerHTML = 
		'<iframe id="frame1" src="category-edit.php?c_id='+param2+'" width="100%" height="100%" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel').innerHTML = param1.replace("_"," ");
}

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_status_active(param1)
{
	document.getElementById('active_link').href = param1;
}

function modal_status_deactive(param1)
{
	document.getElementById('deactive_link').href = param1;
}

</script>
 
</html>