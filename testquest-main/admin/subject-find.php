<?php 
include('include/configure.php');
$languages = get_languages();
$record_question_id="";
$record_question_ids="";
$subid="";

$subject_ids="";
$category_id=intval($_GET['category_id']);
$subcategory_id=intval($_GET['subcategory_id']);
$query="SELECT * FROM subcategories WHERE categories_id=".$category_id." AND subcategories_id=".$subcategory_id." AND subcategories_status=1";
$result=mysqli_query($con,$query);

	
while($row=mysqli_fetch_array($result))
{ 
	

	if($row['subjects_id']!="")
	{		
		$subject_id_explode=explode(",",$row['subjects_id']);
		$subject_id_length=count($subject_id_explode);
		for($j=0;$j<$subject_id_length;$j++)
		{
			$query_subject=mysqli_fetch_array(mysqli_query($con, "SELECT * from subjects_description where languages_id='".$_SESSION['admin_languages_id']."' and subjects_id ='".$subject_id_explode[$j]."'"));
			$subjects_id= $query_subject['subjects_id'];


			$query_question_count=mysqli_fetch_array(mysqli_query($con,"select sum( total_questions ) as totalquestion from question where subjects_id='".$subject_id_explode[$j]."'"));

			$query_question_audio_video_paragraph=mysqli_query($con, "SELECT question_id from question_audio_video_paragraph where languages_id='".$_SESSION['admin_languages_id']."' and subjects_id ='".$subject_id_explode[$j]."'");			

			$query_question_id=mysqli_query($con, "SELECT question_id from question where subjects_id ='".$subject_id_explode[$j]."' and question_status=1 and approval=0");

			while($result_question_id=mysqli_fetch_array($query_question_id))
			{			 
				$record_question_id.=$result_question_id['question_id'].',';
			}

			if(!empty($record_question_id))
			{
				$record_question_ids=substr($record_question_id,0,-1);
			}
			else
			{
				$record_question_ids=0;
			}	

			
			?>
			<div class="control-group">
				<label class="control-label">				
				<input type="checkbox" name="subject_choose_<?php echo $subject_id_explode[$j];?>" onclick="showMe('<?php echo $subject_id_explode[$j];?>', this)" value="<?php echo $subject_id_explode[$j];?>">&nbsp;&nbsp;<?php echo $query_subject['subject_name'];?>
				

				<?php if($query_question_count['totalquestion']!=""){
					echo "(".$query_question_count['totalquestion'].")";

				}?>

				</label>
				<div class="controls" id="<?php echo $subject_id_explode[$j];?>" style="display: none">
					
					<span class="span3">
						<input type="text" name="show_question_tab_<?php echo $subject_id_explode[$j];?>" class="validate[required]" value="<?php echo $record_question_ids;?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TAB_QUESTION_IDS');?>"  id="txtSel_<?php echo $subject_id_explode[$j];?>">
						
						<a href="objective-questions-view-as-subject.php?sid=<?php echo encrypt_string($subject_id_explode[$j]);?>" target="_new"><?php echo constant('TI_INFORMATION_VIEW');?> <?php echo $query_subject['subject_name'];?> <?php echo constant('TI_INFORMATION_QUESTION');?></a>						
						
						<br/>
						<?php echo constant('TI_INFORMATION_EXAM_QUESTION_IDS');?>


						
						
					</span>

					<span class="span_2">
						<input name="btnSelect" type="button" class="btn btn-gray" id="btnSelect" value="<?php echo constant('TI_BUTTON_MAIN_EXAM_OPEN_POPOUP');?>" 
						onClick="javascript:MM_openBrWindow('objective-questions-view-in-popup.php?sid=<?php echo encrypt_string($subject_id_explode[$j]);?>','Question', 'scrollbars=yes,width=350,height=210')" title="<?php echo constant('TI_BUTTON_MAIN_EXAM_OPEN_POPOUP');?>">
					</span>
				</div>
		
			
			</div>
			<?php
			$subject_ids.=$query_subject['subjects_id'].',';
			
			$record_question_ids="";
			$record_question_id="";
		}
		
		
	}
	if($subject_ids!="")
	{
		$subid=substr($subject_ids,0,-1);
	}
} ?>
<input type="hidden" value="<?php echo $subid;?>" name="subject_id">