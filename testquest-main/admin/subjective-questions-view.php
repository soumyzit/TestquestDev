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
$message_success='';
$error='';
if(!empty($_GET['sid']))
{
	$subjects_id= decrypt_string($_GET['sid']);
	$query_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM subjects_description where subjects_id='".$subjects_id."' and languages_id='".$_SESSION['admin_languages_id']."'"));
}
?>	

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
                        <i class="far fa-sticky-note"></i>
                       <?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_QUESTION');?>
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
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="subjective-questions.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
				<div class="box-content padded">
					<div class="tab-content">
						<div class="tab-pane box active" id="list">
							<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
								<thead>
									<tr>
										<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_NO');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_ID');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></div></th>  										
										<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
									</tr>
								</thead>
								<tbody>
							<?php 							
								$query=mysqli_query($con,"SELECT * FROM descriptive_question where subjects_id='".$subjects_id."' order by question_id DESC");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 							
									$i++;
									$query_question_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_question_description where question_id='".$row['question_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));								
							?>
								<tr>
									<td valign="top"><?php echo $i;?></td>
									<td Valign="top" style="width:80px"><?php echo $row['question_id'];?></td>
									<td valign="top">
										<table border="0">
											<tr>
												<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION');?></td>
												<td>
													<?php echo $query_question_description['question'];?>
												</td>
											</tr>
											<tr>
												<td><?php echo constant('TI_TABLE_HEADING_VIEWQUESTION_ANSWER');?></td>
												<td>
													<?php echo $query_question_description['answer'];?>
												</td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></td>
												<td>
													<?php echo $row['Marks'];?>
												</td>
											</tr>

											</table>
									</td>
									
									<td>									

									<?php
										if($row['question_status']==1)
										{?>														

										<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('subjective-questions-status.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo encrypt_string($row['subjects_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
										<?php }
										else
										{?>														

										<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('subjective-questions-status.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo encrypt_string($row['subjects_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
										<?php }?>


									<a href="subjective-questions-edit.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo $_GET['sid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>
									
									<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('subjective-questions-delete.php?qid=<?php echo encrypt_string($row['question_id']);?>&sid=<?php echo $_GET['sid'];?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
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