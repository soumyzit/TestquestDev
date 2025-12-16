<?php
include('include/configure.php');
if(!in_array("10", $explode_permistion))//100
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
$time="";

if (isset($_POST['submit'])) 
{ 
	
	$monday="&#34;"."monday"."&#34;".":"."&#34;".$_POST['monday_start_time_hours'].":".$_POST['monday_start_time_minitus']."-".$_POST['tuesday_end_time_hours'].":".$_POST['tuesday_end_time_minitus']."&#34;";

	$tuesday="&#34;"."tuesday"."&#34;".":"."&#34;".$_POST['tuesday_start_time_hours'].":".$_POST['tuesday_start_time_minitus']."-".$_POST['tuesday_end_time_hours'].":".$_POST['tuesday_end_time_minitus']."&#34;";

	$wednesday="&#34;"."wednesday"."&#34;".":"."&#34;".$_POST['wednesday_start_time_hours'].":".$_POST['wednesday_start_time_minitus']."-".$_POST['wednesday_end_time_hours'].":".$_POST['wednesday_end_time_minitus']."&#34;";

	$thursday="&#34;"."thursday"."&#34;".":"."&#34;".$_POST['thursday_start_time_hours'].":".$_POST['thursday_start_time_minitus']."-".$_POST['thursday_end_time_hours'].":".$_POST['thursday_end_time_minitus']."&#34;";

	$friday="&#34;"."friday"."&#34;".":"."&#34;".$_POST['friday_start_time_hours'].":".$_POST['friday_start_time_minitus']."-".$_POST['friday_end_time_hours'].":".$_POST['friday_end_time_minitus']."&#34;";

	$saturday="&#34;"."saturday"."&#34;".":"."&#34;".$_POST['saturday_start_time_hours'].":".$_POST['saturday_start_time_minitus']."-".$_POST['saturday_end_time_hours'].":".$_POST['saturday_end_time_minitus']."&#34;,";

	$sunday="&#34;"."sunday"."&#34;".":"."&#34;".$_POST['sunday_start_time_hours'].":".$_POST['sunday_start_time_minitus']."-".$_POST['sunday_end_time_hours'].":".$_POST['sunday_end_time_minitus']."&#34;";


	$whatsapp_name = isset($_POST['whatsapp_name'])? $_POST['whatsapp_name']: false;
	$whatsapp_types_of_support = isset($_POST['whatsapp_types_of_support'])? $_POST['whatsapp_types_of_support']: false;
	$whatsapp_agent_phone = isset($_POST['whatsapp_agent_phone'])? $_POST['whatsapp_agent_phone']: false;
	
	$query_insert_whatsapp = "INSERT INTO whatsapp (whatsapp_name, whatsapp_types_of_support, whatsapp_agent_image, whatsapp_agent_phone, monday_time, tuesday_time, wednesday_time, thursday_time,friday_time,saturday_start,sunday_time,whatsapp_status) VALUES('".$whatsapp_name."','".$whatsapp_types_of_support."','','".$whatsapp_agent_phone."','".$monday."','".$tuesday."','".$wednesday."','".$thursday."','".$friday."','".$saturday."','".$sunday."','1')";
	$result_faculty=mysqli_query($con,$query_insert_whatsapp);
	$lastinsert_id=mysqli_insert_id($con);
	if($_FILES['whatsapp_agent_image']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['whatsapp_agent_image']['name'];
		$img_dir_1="../images/wahtsup/";
		
		
		$img_1 = explode('.', $_FILES['whatsapp_agent_image']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['whatsapp_agent_image']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_image=mysqli_query($con,"update whatsapp set whatsapp_agent_image='".$filename_1."' where whatsapp_id='".$lastinsert_id."'");
				}
			}
		}		
	}
	if($query_insert_whatsapp)
	{
		$message_success .= constant('TI_MESSAGE_WHATSAPP_ADD_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_WHATSAPP_ADD_ERROR');
	}		
}


?>

	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                       <i class="fab fa-whatsapp icon-1x"></i>
                        <?php echo constant('TI_MAIN_HEADING_WHATSAPP');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_WHATSAPP');?></a>
							</li>
							<li>
							
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_WHATSAPP');?></a>
							
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_WHATSAPP_NAME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_WHATSAPP_TYPES_OF_SUPPORT');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_WHATSAPP_IMAGE');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_WHATSAPP_SUPPORT_TIME');?></div></th>
										
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
									<?php 
									$query=mysqli_query($con,"select * from whatsapp");
									$i=0;
									while($row=mysqli_fetch_array($query))
									{ 
																					
									?>
									<tr>
										<td><?php echo $row['whatsapp_name'];?></td>
										<td><?php echo $row['whatsapp_types_of_support'];?></td>
										<td><?php 
										if($row['whatsapp_agent_image']!="")
										{
											$image_whatsapp_agents="../images/wahtsup/".$row['whatsapp_agent_image'];
										}
										else
										{
											$image_whatsapp_agents="../images/wahtsup/draft/person_1.jpg";
										}
										?>
											<img src="<?php echo $image_whatsapp_agents;?>" width="100px" alt="">	
									
										</td>
										<td><?php echo $row['whatsapp_agent_phone'];?></td>
										
									<td align="center">
									<?php
									if($row['whatsapp_status']==1)
									{?>														

									<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('whatsapp-status.php?wid=<?php echo encrypt_string($row['whatsapp_id']);?>')" class="btn btn-green btn-small" rel="tooltip" 			data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
									<?php }
									else
									{?>													

									<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('whatsapp-status.php?wid=<?php echo encrypt_string($row['whatsapp_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
									<?php }?>


									<a data-toggle="modal" href="whatsapp-edit.php?wid=<?php echo encrypt_string($row['whatsapp_id']); ?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>	

									<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('whatsapp-delete.php?wid=<?php echo encrypt_string($row['whatsapp_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
									</td>
								</tr>
							<?php } ?>                                
						</tbody>
					</table>
				</div>
         
			<div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                	<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_WHATSAPP_NAME');?></label>
                                <div class="controls">
                                   <input type="text" name="whatsapp_name" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_WHATSAPP_NAME');?>"/>
                                </div>
                            </div>
                        </div>
						
						
						<div class="padded">  
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_TYPES_OF_SUPPORT');?></label>
                                <div class="controls">                                   
									<div class="box-content">
										<input type="text" name="whatsapp_types_of_support" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_TYPES_OF_SUPPORT');?>"/>
									</div>                                    
                                </div>
                            </div>
						 </div>
						 <div class="padded">  
							 <div class="control-group">
								<label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_AGENT_IMAGE');?></label>
								<div class="controls">
									<input type="file" class="" name="whatsapp_agent_image" id="imgInp" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_AGENT_IMAGE');?>"/>
								</div> 
							</div>
						</div>
						 <div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_PHONE');?></label>
                                <div class="controls">
                                   <input type="text" name="whatsapp_agent_phone" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_PHONE');?>"/>
                                </div>
                            </div>
                        </div>

						 <div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS');?></label>
                                <div class="controls">
                                   <span class="span4"><?php echo constant("TI_WHATSAPP_LABEL_START_TIME")?></span>
								   <span class="span4"><?php echo constant("TI_WHATSAPP_LABEL_END_TIME")?></span>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_1');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
											<?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="monday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="monday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="monday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="monday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>

							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_2');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="tuesday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="tuesday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="tuesday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="tuesday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>

							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_3');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="wednesday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="wednesday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="wednesday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="wednesday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>

							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_4');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="thursday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="thursday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="thursday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="thursday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>


							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_5');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="friday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="friday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="friday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="friday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>

							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_6');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="saturday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="saturday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="saturday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="saturday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>

							<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_DAYS_NAME_7');?></label>
                                <div class="controls">
                                   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="sunday_start_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="sunday_start_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
								   <span class="span4">
									   <span class="span1">
									   <?php echo constant("TI_WHATSAPP_LABEL_HOURS");?>
											<select name="sunday_end_time_hours">
										   <?php 
										   for($a=0; $a<24; $a++)
										   {
											?>
											<option value="<?php echo $a?>"><?php echo $a?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
									    <span class="span1">
										<?php echo constant("TI_WHATSAPP_LABEL_MINUTE");?>
											<select name="sunday_end_time_minitus">
										   <?php 
										   for($s=0; $s<=59; $s++)
										   {
											?>
											<option value="<?php echo $s?>"><?php echo $s?></option>
											<?php
										   }
										   ?>
										   </select>
									   </span>
								   
								  </span>
                                </div>
                            </div>
                        </div>                     
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_WHATSAPP_WHATSAPP_ADD');?></button>
							<input type="hidden" value="Add new Agents" name="submit">
                        </div>
                    </form>                
                </div>                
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


<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_WHATSAPP_DELETE');?></div>
    <div class="modal-footer">
    	<a href="faculty_delete.php?faculty_id=<?php echo $row['faculty_id'];?>" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="user_status.php?u_id=<?php echo $row['u_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="user_status.php?u_id=<?php echo $row['u_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>






<script>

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