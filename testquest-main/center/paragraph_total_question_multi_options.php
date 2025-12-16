<?php
include('include/configure.php');
$languages = get_languages();
$answer_type=$_GET['answer_type'];
$total_questions=$_GET['total_questions'];
$total_options=$_GET['total_options'];
$question_id=$_GET['question_id'];



if($answer_type=='102')//Check Box Button Type
{
	for ($j = 1, $r = $total_questions; $j <= $r; $j++) 
	{
	?>
		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
		<tr>
		<td>
		<?php 
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
			{
				$query_question_audio_video_paragraph_question=mysqli_fetch_array(mysqli_query($con,"SELECT sub_question FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));
			?>
				
				<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>&nbsp;<?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
				<div class="chat-message-box">

				<textarea rows="5" cols="50" name="question_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>"><?php echo $query_question_audio_video_paragraph_question['sub_question'];?></textarea>
				</div>		
					
				
			<?php														 
			}
			?>
		</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{
							$query_question_audio_video_paragraph_hint=mysqli_fetch_array(mysqli_query($con,"SELECT hint FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));

						?>
							<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>&nbsp;<?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="hint_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>"><?php echo $query_question_audio_video_paragraph_hint['hint'];?></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{
							$query_question_audio_video_paragraph_explanation=mysqli_fetch_array(mysqli_query($con,"SELECT explanation FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));
						?>
							<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>&nbsp;<?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="explanation_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>"><?php echo $query_question_audio_video_paragraph_explanation['explanation'];?></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q <= $m; $q++) 
				{
					$query_question_audio_video_paragrap_answer=mysqli_fetch_array(mysqli_query($con,"SELECT correct_answer FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."' and sub_question_id='".$j."' "));	

					$correct_answer_explode=explode(",",$query_question_audio_video_paragrap_answer['correct_answer']);
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center"><input type="checkbox" name="Answer_<?php echo $j;?>_<?php echo $q;?>" value="<?php echo $q;?>" <?php if(in_array($q,$correct_answer_explode)){echo 'checked="checked"';}?>></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
						$query_question_audio_video_paragrap_options=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));
						$options='options_'.$q;
				?>
				
					<td>
						<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?><i class="icon-long-arrow-right"></i><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
						<textarea rows="5" cols="50" name="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"><?php echo $query_question_audio_video_paragrap_options[$options];?></textarea>
						</div>	
						
					</td>
				
				<?php 
					}
						?>
							</tr>
							
							</table><!-- second end -->
						<?php
				}?>
			
		</td>
		</tr>
		<tr>
		<td>
		<?php 
		$query_question_audio_video_paragrap_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."'  and sub_question_id='".$j."'"));		
		?>
		 <input type="text" class="validate[required,custom[integer]]" name="marks_<?php echo $j;?>" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>" value="<?php echo $query_question_audio_video_paragrap_marks['Marks']?>"/>
		</td>
		</tr>
	</table>
	</div>
					</div>
		<br><br>	
	
	
	
<?php }

}
 ?>