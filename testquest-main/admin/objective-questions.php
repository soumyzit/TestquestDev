<?php
include('include/configure.php');
if(!in_array("4.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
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
                        <i class="fas fa-braille"></i>
                        <?php echo Constant('TI_MAIN_HEADING_OBJECTIVE_QUESTIONS');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_OBJECTIVE_QUESTIONS');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>											
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_SUBJECT_NAME');?></div></th>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_MARKS');?></div></th>

											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_TOTAL_QUESTION');?></div></th>

											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_VIEW_QUESTION');?></div></th>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_ADD_QUESTION');?></div></th>
										</tr>
									</thead>
									<tbody>
									<?php 
									$query=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['admin_languages_id']."'");
									while($row=mysqli_fetch_array($query))
									{
									?>
									<tr>										
										<td><?php echo $row['subject_name'];?></td>
										<td>										
										<?php 
										echo QuestionMarksSum($row['subjects_id'], $_SESSION['admin_languages_id']);?>
										</td>
										<td>
										<?php 
										echo TotalQuestionInSubject($row['subjects_id']);?>
										</td>
										<td>
											<a data-toggle="modal" href="objective-questions-view.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"  class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_VIEW_QUESTION');?>"><i class="fas fa-binoculars"></i><i class="fas fa-question"></i></a>
										</td>											
										<td align="center" class="dropdownwith">
											<select onchange="location = this.options[this.selectedIndex].value;">
												<option><?php echo constant('TI_TYPE_OF_QUESTION_ADD_QUESTION');?></option>
												<option value="objective-questions-fill-in-blanks-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"><?php echo constant('TI_TYPE_OF_QUESTION_FILL_IN_THE_BLANKS');?></option>
												<option value="objective-questions-multi-answer-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"><?php echo constant('TI_TYPE_OF_QUESTION_MULTI_ANSWER');?></option>
												<option value="objective-questions-comprehensive-paragraph-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"><?php echo constant('TI_TYPE_OF_QUESTION_PARAGRAPH');?></option>
												<option value="objective-questions-single-answer-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"><?php echo constant('TI_TYPE_OF_QUESTION_SINGLE_ANSWER');?></option>
												<option value="objective-question-video-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"><?php echo constant('TI_TYPE_OF_QUESTION_VIDEO');?></option>
												<option value="objective-question-audio-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"><?php echo constant('TI_TYPE_OF_QUESTION_AUDIO');?></option>
											</select>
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



</html>