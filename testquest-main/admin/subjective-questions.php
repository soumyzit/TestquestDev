<?php
include('include/configure.php');
if(!in_array("4.1", $explode_permistion))//100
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
                        <i class="far fa-sticky-note"></i>
                        <?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_QUESTION');?>  </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING2_SUBJECTIVE_QUESTION_QUESTIONS_LIST');?></a>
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
											
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 
											$query=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['admin_languages_id']."'");
											while($row=mysqli_fetch_array($query))
											{

												$query_question=mysqli_fetch_array(mysqli_query($con,"select count(1)  from descriptive_question where subjects_id='".$row['subjects_id']."'"));	


												$question_total_marks=mysqli_fetch_array(mysqli_query($con,"select sum( Marks ) as total_marks from descriptive_question where subjects_id='".$row['subjects_id']."'"));



											?>
											<tr>										
												<td><?php echo $row['subject_name'];?></td>
												<td><?php if($question_total_marks['total_marks']>0){ echo $question_total_marks['total_marks'];}else{echo '0';}?></td>
											<td>
											<?php if($query_question[0]>0)
											{
												echo $query_question[0];
											}else{ echo '0';}?>
											</td>
											<td align="center" class="dropdownwith">
											<a data-toggle="modal" href="subjective-questions-view.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"  class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_VIEW_QUESTION');?>"><i class="fas fa-binoculars"></i><i class="fas fa-question"></i></a>


     										<a data-toggle="modal" href="subjective-questions-add.php?sid=<?php echo encrypt_string($row['subjects_id']);?>"  class="btn btn-gold btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ADD_QUESTION');?>"><i class="fas fa-plus-square"></i><i class="fas fa-question"></i></a>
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