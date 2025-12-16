<?php
include('include/configure.php');
if(!in_array("18.2", $explode_permistion))//100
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

if(isset($_POST['submit'])&& $_POST['zone_id']!="")
{
	$zone_id=decrypt_string($_POST['zone_id']);
	$country_id = isset($_POST['country_id'])? $_POST['country_id']: false;
	$state_name = isset($_POST['state_name'])? $_POST['state_name']: false;
	$query_update_state = mysqli_query($con,"update zone set country_id='".$country_id."', name='".$state_name."' where zone_id='".$zone_id."'");
 
	if($query_update_state)
	{
		$message_success .= constant('TI_MESSAGE_ZONE_EDIT_SUCCESSFULLY');			
	}
	else
	{
		$error .=  constant('TI_MESSAGE_ZONE_ERROR_EDIT');
	}
}
if($_GET['zid']!="")
{
	$zone_id=decrypt_string($_GET['zid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"select * from zone where zone_id='".$zone_id."'"));
	
	
}

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-map-marker-alt"></i><?php echo constant('TI_MAIN_HEADING_ZONE');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_ZONE');?></a>
					</li>
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
						
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ZONE_COUNTRY_NAME');?></label>
                                <div class="controls">
									<select name="country_id"  class="chzn-select">
									<option><?php echo constant('TI_DROPDOWN_COUNTRY_NAME');?></option>
										<?php 						

										$query_country=mysqli_query($con,"SELECT * from country");

										while($result_country=mysqli_fetch_array($query_country))
										{
										?>
                                    	<option value="<?php echo $result_country['country_id'];?>" <?php if($result_country['country_id']==$query_result['country_id']){echo "selected='selected'";}?>><?php echo ucfirst($result_country['name']);?></option>
										
										<?php }?>
                                                
                                    </select>
                                </div>
                            </div>
						</div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ZONE_STATE_NAME');?></label>
                                <div class="controls">
								<input type="text" class="validate[required]" name="state_name" placeholder="<?php echo constant('TI_PLACEHOLDER_ZONE_STATENAME');?>" value="<?php echo $query_result['name'];?>"/>								
                                </div>
                            </div>
                        </div>

					<div class="form-actions">
						<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_ZONE_EDIT_ZONE');?> </button>
						<input type="hidden" value="edit state" name="submit">
						<input type="hidden" value="<?php echo $_GET['zid'];?>" name="zone_id">
						<a href="zone.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
					</div>
				</form>                
			</div>                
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