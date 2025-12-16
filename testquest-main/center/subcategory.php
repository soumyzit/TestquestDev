<?php
include('include/configure.php');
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
                        <i class="icon-cubes"></i>
                        <?php echo constant('TI_MAIN_HEADING_SUBCATEGORY');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_SUBCATEGORY');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_CATEGORY_NAME');?></div></th>   
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_SUBCATEGORY_NAME');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBCATEGORY_SUBJECT_NAME');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_STATUS');?></div></th>
										</tr>
									</thead>
									<tbody>
									<?php											
										
									$query=mysqli_query($con,"SELECT subcategories.subcategories_id, subcategories.subcategories_status, subcategories.subjects_id, subcategories.categories_id, subcategories_description.subcategories_name, subcategories_description.languages_id FROM subcategories INNER join subcategories_description ON subcategories.subcategories_id = subcategories_description.subcategories_id where languages_id='".$_SESSION['center_languages_id']."'");
									
									while($row=mysqli_fetch_array($query))
									{ 																					
									   $query_category=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM catigories_description where categories_id='".$row['categories_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));
									   $Multi_subject_name="";
									?>
											<tr>												
												<td><?php echo $query_category['categories_name'];?></td>
												<td><?php echo $row['subcategories_name'];?></td>
												<td><?php 
													
												if($row['subjects_id']!="")
												{
													$subject_id_explode=explode(",",$row['subjects_id']);
													$subject_id_length=count($subject_id_explode);
	
													for($j=0;$j<$subject_id_length;$j++)
													{
														$query_subject=mysqli_fetch_array(mysqli_query($con,"select * from subjects_description where subjects_id='".$subject_id_explode[$j]."' and languages_id='".$_SESSION['center_languages_id']."'"));
														$Multi_subject_name.= $query_subject['subject_name'].", ";
													}
													echo $subject_name=substr($Multi_subject_name,0,-2);
												}												

												?></td>
												<td  align="center">								
													<?php
														if($row['subcategories_status']==1)
														{?>														

														<a data-toggle="modal" href="#"  class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_ACTIVATE_CENTER');?></a>
													<?php }
														else
														{?>														
															
															<a data-toggle="modal" href="#" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_DEACTIVATE_CENTER');?></a>
													<?php }?>								
												</td>
												
											</tr>
											<?php } ?>                                
										</tbody>
									</table>
								</div>
        
			
			<!----CREATION FORM ENDS--->
            
		</div>
	</div>
</div>            
</div>       
<?php include("copyright.php");?>
</div>
</div>




</body>

<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_SUBCATEGORY_DELETE');?></div>
    <div class="modal-footer">
    	<a href="subcategory_delete.php?subcategories_id=<?php echo $row['subcategories_id'];?>" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="$query_category.php?subcategories_id=<?php echo $row['subcategories_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="$query_category.php?subcategories_id=<?php echo $row['subcategories_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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