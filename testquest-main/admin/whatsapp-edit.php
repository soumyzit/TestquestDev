<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';


if (isset($_POST['submit']) and isset($_POST['whatsapp_id'])) 
{ 
	$whatsapp_id= decrypt_string($_POST['whatsapp_id']);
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
	

	$query_update_whatsapp =mysqli_query($con, "update whatsapp set whatsapp_name='".$whatsapp_name."', whatsapp_types_of_support='".$whatsapp_types_of_support."', whatsapp_agent_phone='".$whatsapp_agent_phone."', monday_time='".$monday."', tuesday_time='".$tuesday."', wednesday_time='".$wednesday."', thursday_time='".$thursday."', friday_time='".$friday."', saturday_start='".$saturday."', sunday_time='".$sunday."' where whatsapp_id='".$whatsapp_id."'");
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
					$query_update_image=mysqli_query($con,"update whatsapp set whatsapp_agent_image='".$filename_1."' where whatsapp_id='".$whatsapp_id."'");
				}
			}
		}		
	}
	
	if($query_update_whatsapp)
	{
		$message_success .= constant('TI_MESSAGE_WHATSAPP_EDIT_SUCCESS');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_WHATSAPP_EDIT_MYSQL_ERROR');
	}
		
}

if(isset($_GET['wid']))
{
	$whatsapp_id=decrypt_string($_GET['wid']);
	$query_whatsapp=mysqli_query($con,"SELECT * FROM whatsapp where whatsapp_id='".$whatsapp_id."'");
	$whatsapp_result=mysqli_fetch_array($query_whatsapp);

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
								<a href="#list" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_WHATSAPP');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<div class="box-content">
									
<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_WHATSAPP_NAME');?></label>
			<div class="controls">
			   <input type="text" name="whatsapp_name" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_WHATSAPP_NAME');?>" value="<?php echo $whatsapp_result['whatsapp_name']?>"/>
			</div>
		</div>
	</div>


	<div class="padded">  
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_WHATSAPP_LABEL_TYPES_OF_SUPPORT');?></label>
			<div class="controls">                                   
				<div class="box-content">
					<input type="text" name="whatsapp_types_of_support" value="<?php echo $whatsapp_result['whatsapp_types_of_support']?>" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_TYPES_OF_SUPPORT');?>"/>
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
			   <input type="text" name="whatsapp_agent_phone" value="<?php echo $whatsapp_result['whatsapp_agent_phone']?>" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_WHATSAPP_PHONE');?>"/>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['monday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(start_minitues($whatsapp_result['monday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['monday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['monday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['tuesday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(start_minitues($whatsapp_result['tuesday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['tuesday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['tuesday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['wednesday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(start_minitues($whatsapp_result['wednesday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['wednesday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['wednesday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['thursday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(start_minitues($whatsapp_result['thursday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['thursday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['thursday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['friday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(start_minitues($whatsapp_result['friday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['friday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['friday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['saturday_start'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>"  <?php if(start_minitues($whatsapp_result['saturday_start'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['saturday_start'])==$a){echo 'selected="selected"';}?>> <?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['saturday_start'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(start_hours($whatsapp_result['sunday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(start_minitues($whatsapp_result['sunday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
						<option value="<?php echo $a?>" <?php if(end_hours($whatsapp_result['sunday_time'])==$a){echo 'selected="selected"';}?>><?php echo $a?></option>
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
						<option value="<?php echo $s?>" <?php if(end_minitues($whatsapp_result['sunday_time'])==$s){echo 'selected="selected"';}?>><?php echo $s?></option>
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
		<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_WHATSAPP_WHATSAPP_EDIT');?></button>
		<input type="hidden" value="Edit Agents" name="submit">
		<input type="hidden" value="<?php echo $_GET['wid'];?>" name="whatsapp_id">
		<a href="whatsapp.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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



</html>