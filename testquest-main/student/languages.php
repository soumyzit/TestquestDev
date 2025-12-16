<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';

	$query_student_languages = $con->prepare('select student_language_default_name, student_language_default_code, student_language_default_id from student WHERE student_id=?');
	$query_student_languages->bind_param('i', $_SESSION['student_id']);
	$query_student_languages->execute(); 
	$query_student_languages->bind_result($student_language_default_name, $student_language_default_code, $student_language_default_id);
	$query_student_languages->fetch();
	$query_student_languages->close();

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-language"></i>
					<?php echo constant('TI_MAIN_HEADING_LANGUAGES');?>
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
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_LANGUAGES');?></a></li>					
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">           
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                			<thead>
                				<tr>							
									<th><div><?php echo constant('TI_TABLE_HEADING_LANGUAGES_NAME'); ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_LANGUAGES_CODE'); ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_LANGUAGES_SET_AS_DEFAULT');?> </div> </th>									
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
							</thead>
							<tbody>
							<?php 
							$query=mysqli_query($con,"select * from languages");			
							while($row=mysqli_fetch_array($query))
							{ 													
							?>
								<tr>								
									<td><?php echo $row['name'];?></td>
									<td><?php echo $row['code'];?> </td>
									<td>
										<?php if($student_language_default_name==$row['name'] && $student_language_default_code==$row['code'] && $student_language_default_id==$row['languages_id'])
										{
											echo constant('TI_TABLE_HEADING_LANGUAGES_ANS_SET_AS_DEFAULT');
										}									
										?>								
									</td>							
									<td align="center">
										<?php if($student_language_default_name==$row['name'] && $student_language_default_code==$row['code'] && $student_language_default_id==$row['languages_id'])
										{
										
										}
										else
										{
										?>
											<a data-toggle="modal" href="#modal-setlanguage" onclick="modal_setlanguage('language_set.php?languages_id=<?php echo encrypt_string($row['languages_id']);?>')" class="btn btn-black btn-small"><i class="icon-language"></i> <?php echo constant('TI_BUTTON_SET_LANGUAGE');?></a>
										<?php }?>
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


<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">  
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>

<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-setlanguage" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_LANGUAGES_SET_DEFAULT');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="category_status.php?c_id=<?php echo $row['c_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="category_status.php?c_id=<?php echo $row['c_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<script>
function modal_setlanguage(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_student_profile(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="viewstudent.php?s_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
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