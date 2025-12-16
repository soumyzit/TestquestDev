<?php
include('include/configure.php');
$languages = get_languages();
$total_options=$_GET['total_options']+1;

$question_id=$_GET['question_id'];
$subject_id=$_GET['subject_id'];

$query_question_audio_video_paragrap_answer=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."'"));	
	$correct_answer_explode=explode(",",$query_question_audio_video_paragrap_answer['correct_answer']);
?>



		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_OPTIONS');?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
	
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q < $m; $q++) 
				{
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center">
					<input type="checkbox" name="Answer_<?php echo $q;?>" value="<?php echo $q;?>" <?php if(in_array($q,$correct_answer_explode)){echo 'checked="checked"';}?>></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
						$query_question_audio_video_paragrap_options=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));	
						$options='options_'.$q;
				?>
				
					<td>
						


						<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

						<textarea rows="5" cols="50" name="option_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"><?php echo $query_question_audio_video_paragrap_options[$options];?></textarea>
						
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
		
	</table>
	</div>
					</div>
	
	
	
	
	
	
