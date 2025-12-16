<?php
include('include/configure.php');
if(!in_array("15.4", $explode_permistion))//100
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
if(isset($_POST['submit']) && $_POST['our_team_id']!="")
{
	$our_team_id=decrypt_string($_POST['our_team_id']);

	$our_team_name = isset($_POST['our_team_name'])? $_POST['our_team_name']: false;
	$our_team_position = isset($_POST['our_team_position'])? $_POST['our_team_position']: false;
	$our_team_desc = isset($_POST['our_team_desc'])? $_POST['our_team_desc']: false;
	$our_team_googleplus_url = isset($_POST['our_team_googleplus_url'])? $_POST['our_team_googleplus_url']: false;	
	$our_team_facebook_url = isset($_POST['our_team_facebook_url'])? $_POST['our_team_facebook_url']: false;
	$our_team_twitter_url = isset($_POST['our_team_twitter_url'])? $_POST['our_team_twitter_url']: false;


	if($_FILES['our_team_img']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['our_team_img']['name'];
		$img_dir_1="../images/img/our_team/";
		
		
		$img_1 = explode('.', $_FILES['our_team_img']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['our_team_img']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_our_team_img=mysqli_query($con,"update our_team set our_team_img='".$filename_1."' where our_team_id='".$our_team_id."'");
				}
			}
		}
		
	}
	
	
	$stmt = $con->prepare("UPDATE our_team SET our_team_name=?, our_team_position=?, our_team_desc=?, our_team_googleplus_url=?, our_team_facebook_url=?, our_team_twitter_url=? where our_team_id=? ");
	$stmt->bind_param("sssssss",$our_team_name,$our_team_position,$our_team_desc,$our_team_googleplus_url,$our_team_facebook_url,$our_team_twitter_url,$our_team_id); 
	if($stmt->execute())
	{			
		$message_success .= constant('TI_MESSAGE_WEB_TEAM_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_WEB_TEAM_EDIT_ERROR');
	}
}

if($_GET['tid']!="")
{
	$our_team_id=decrypt_string($_GET['tid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM our_team where our_team_id='".$our_team_id."'"));
}
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"> <i class="fas fa-users"></i> <?php echo constant('TI_MAIN_HEADING_WEB_TEAM');?>  </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_WEB_TEAM');?></a>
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
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_NAME');?></label>
									<div class="controls">
										<input type="text" class="validate[required]" name="our_team_name" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_NAME');?>" value="<?php echo $query_result['our_team_name'];?>">
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_DESIGNATION');?></label>
									<div class="controls">
										<input type="text" class="validate[required]" name="our_team_position" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_DESIGNATION');?>" value="<?php echo $query_result['our_team_position'];?>">
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_ABOUT_YOUR_SELF');?></label>
									<div class="controls">	
										<div class="box closable-chat-box">
											<div class="box-content">
												<div class="chat-message-box">
													<textarea name="our_team_desc" id="our_team_desc" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_ABOUT_YOUR_SELF');?>"><?php echo $query_result['our_team_desc'];?></textarea>
												</div>
											</div>
										</div>

									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_ABOUT_AVATAR');?></label>
									<div class="controls">
										<input type="file" name="our_team_img">
									</div>
								</div>
								<?php if($query_result['our_team_img']){?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls">
									<img src="../images/img/our_team/<?php echo $query_result['our_team_img'];?>">	
									</div>
								</div>
								<?php } ?>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_GOOGLE');?></label>
									<div class="controls">
										<input type="text" name="our_team_googleplus_url" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_GOOGLE');?>" value="<?php echo $query_result['our_team_googleplus_url'];?>">
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_FACEBOOK');?></label>
									<div class="controls">
										<input type="text" name="our_team_facebook_url" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_FACEBOOK');?>" value="<?php echo $query_result['our_team_facebook_url'];?>">
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_TWITTER');?></label>
									<div class="controls">
										<input type="text" name="our_team_twitter_url" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_TWITTER');?>" value="<?php echo $query_result['our_team_twitter_url'];?>">
									</div>
								</div>
								
							</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_WEB_TEAM_EDIT_MEMBER');?></button>
								<input type="hidden" value="Edit_our_team" name="submit">
								<input type="hidden" value="<?php echo $_GET['tid'];?>" name="our_team_id">
								<a href="team.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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