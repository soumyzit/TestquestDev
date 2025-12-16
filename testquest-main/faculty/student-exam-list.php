<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
//print_R($_SESSION);
$message_success="";
$error="";
if(isset($_GET['eid']))
{
	$exam_id=decrypt_string($_GET['eid']);
	$query_exam_name=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['faculty_languages_id']."'"));
}

?>	


<div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-pen-fancy"></i>
                       <?php echo constant("TI_MAIN_HEADING_STUDENT_EXAM_EVALUATE_LIST");?>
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
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_MAIN_HEADING_SUB_1_STUDENT_EXAM_EVALUATE_LIST');?><?php echo $query_exam_name['exam_name'];?></a>
						</li>
						
					</ul>
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="examevaluate.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
				<div class="box-content padded">
					<div class="tab-content">
						<div class="tab-pane box active" id="list">
							<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
                    		<th><div><?php echo constant("TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_STUDENT_NAME");?></div></th>
							<th><div><?php echo constant("TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_CATEGORY_NAME");?></div></th>  
							<th><div><?php echo constant("TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_SUBCATEGORY_NAME");?></div></th> 
							<th><div><?php echo constant("TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_SUBJECT_NAME");?></div></th> 
							<th><div><?php echo constant("TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_EXAM_NAME");?></div></th>
							<th><div><?php echo constant("TI_TABLE_HEADING_STUDENT_EXAM_EVALUATE_LIST_DATE");?></div></th>
							
                    		<th><div><?php echo constant("TI_TABLE_HEADING_OPTIONS");?></div></th>
						</tr>
					</thead>
                    <tbody>
						<?php						
						$query=mysqli_query($con,"select * from descriptiv_main_exam_status where exam_id='".$exam_id."' and status=2");							
						while($row=mysqli_fetch_array($query))
						{ 
							$query_student=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$row['student_id']."'"));

							$query_exam=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam_description where exam_id='".$row['exam_id']."' and languages_id='".$_SESSION['faculty_languages_id']."'"));

							$query_program=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$row['category_id']."' and languages_id='".$_SESSION['faculty_languages_id']."'"));

							$query_semester=mysqli_fetch_array(mysqli_query($con,"select * from subcategories_description where subcategories_id='".$row['subcategory_id']."' and languages_id='".$_SESSION['faculty_languages_id']."'"));

							$query_subject_name=mysqli_fetch_array(mysqli_query($con,"select * from subjects_description where subjects_id='".$row['subject_choose']."' and languages_id='".$_SESSION['faculty_languages_id']."'"));
							
						?>
							<tr>
							<td><?php echo $query_student['first_name'].' '.$query_student['second_name'].' '.$query_student['surname_name'];?></td>
							<td>
								<?php echo $query_program['categories_name'];?>		
							</td>
							<td>
								<?php echo $query_semester['subcategories_name'];?>	
							</td>
							<td><?php echo $query_subject_name['subject_name'];?> </td>

							<td><?php echo $query_exam['exam_name'];?></td>
							<td><?php echo date_convert_fech($row['exam_date']);?></td>
							
							<td align="center">


								<?php if($row['check_by_teacher']==1){?>
								<i class="fas fa-check-circle c-green icon-check-x"></i>
								<a data-toggle="modal" href="check-exam.php?eid=<?php echo encrypt_string($exam_id);?>&token=<?php echo $row['token'];?>&sid=<?php echo encrypt_string($row['student_id']);?>"  class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_CHECKED_EXAM');?></a>
								<?php } else{ ?>
								<i class="far fa-times-circle c-red icon-check-x"></i>
								<a data-toggle="modal" href="check-exam.php?eid=<?php echo encrypt_string($exam_id);?>&token=<?php echo $row['token'];?>&sid=<?php echo encrypt_string($row['student_id']);?>"  class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_CHECK_EXAM');?></a>
								<?php } ?>


								

								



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
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_DELETE_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_POPUP_DELETE_QUESTION');?></div>
    <div class="modal-footer">
    	<a href="question_delete.php?q_id=<?php echo $row['q_id'];?>&s_id=<?php echo $_GET['s_id'];?>" id="delete_link" class="btn btn-red" ><?php echo constant('TI_CONFIRME_BUTTON');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL_BUTTON');?></button>
    </div>
</div>


<!-----------HIDDEN MODAL ACTIVE STATUS CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_DELETE_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="question_status.php?q_id=<?php echo $row['q_id'];?>&s_id=<?php echo $_GET['s_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_CONFIRME_BUTTON');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL_BUTTON');?></button>
    </div>
</div>


<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_DELETE_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_STATUS_DATA_DEACTIVE');?></div>
    <div class="modal-footer">
    	<a href="question_status.php?q_id=<?php echo $row['q_id'];?>&s_id=<?php echo $_GET['s_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_CONFIRME_BUTTON');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL_BUTTON');?></button>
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