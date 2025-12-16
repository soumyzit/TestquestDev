<?php
include('include/configure.php');
if(!in_array("16.5", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');


$message_success='';
$error='';
if(isset($_POST['submit']) && $_POST['social_id']!="")
{	
	$social_id=decrypt_string($_POST['social_id']);
	
	$query_update_category = mysqli_query($con,"UPDATE social_icon SET social_url='".$_POST['social_url']."' where social_id='".$social_id."'");     
    	

	if($query_update_category)
	{			
		$message_success .= constant('TI_MESSAGE_SOCIALICON_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_SOCIALICON_ERROR');
	}	
}

if($_GET['sid']!="")
{
	$social_id=decrypt_string($_GET['sid']);
	$query=mysqli_fetch_array(mysqli_query($con,"select * from social_icon where social_id='".$social_id."'"));
}
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-wpexplorer"></i> <?php echo constant('TI_MAIN_HEADING_SOCIALICON');?></h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_SOCIALICON');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form method="post" action="<?php $PHP_SELF ?>" class="form-horizontal validatable" enctype="multipart/form-data">
							<div class="padded">
								<div class="control-group">
									<label class="control-label"><?php echo $query['social_name'].constant('TI_LABEL_SOCIALICON_URL');?></label>
									<div class="controls">
									
									<input type="text" class="validate[required]" name="social_url" placeholder="<?php echo $query['social_name'].constant('TI_LABEL_SOCIALICON_URL');?>" value="<?php echo $query['social_url'];?>"/>


									</div>
								</div>						
							</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo 'Social Icon Edit';?></button>
								<input type="hidden" value="Edit_social_icon" name="submit">
								<input type="hidden" value="<?php echo $_GET['sid'];?>" name="social_id">
								<a href="social-icon.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
								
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