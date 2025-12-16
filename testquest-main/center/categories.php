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
                        <i class="icon-linode"></i>
                        <?php echo constant('TI_MAIN_HEADING_CATEGORY');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_CATEGORY');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_CATEGORY_CATEGORY_NAME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_STATUS');?></div></th>
											
										</tr>
									</thead>
									<tbody>
										<?php 

											$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['center_languages_id']."'");
											
											while($row=mysqli_fetch_array($query))
											{																
											?>
											<tr>
												
												<td><?php echo $row['categories_name'];?></td>
												<td  align="center">								
													<?php
														if($row['categories_status']==1)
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
								
		
            
		</div>
	</div>
</div>            
</div>       
<?php include("copyright.php");?>
</div>
</div>
</body>
</html>