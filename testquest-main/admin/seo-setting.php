<?php
include('include/configure.php');
if(!in_array("16.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';

if(isset($_POST['submit']))
{	
	$g_title = isset($_POST['g_title'])? mysqli_real_escape_string($con,$_POST['g_title']): false;
	$g_description = isset($_POST['g_description'])? mysqli_real_escape_string($con,$_POST['g_description']): false;
	$g_keywords = isset($_POST['g_keywords'])? mysqli_real_escape_string($con,$_POST['g_keywords']): false;
	$g_google_analytics = isset($_POST['g_google_analytics'])? mysqli_real_escape_string($con,$_POST['g_google_analytics']): false;

	$query_update_seo_setting=mysqli_query($con,"update general_setting set g_title='".$g_title."',g_description='".$g_description."',	g_keywords='".$g_keywords."',g_google_analytics='".$g_google_analytics."' where g_id=1");	
	
	if($query_update_seo_setting)
	{
		$message_success .= constant('TI_MESSAGE_SEO_SETTING_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_SEO_SETTING_ERROR');
	}	
}
$query_seo_setting=mysqli_fetch_array(mysqli_query($con,"select g_title,g_description,g_keywords,g_google_analytics from general_setting where g_id=1"));
	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-globe"></i><?php echo constant('TI_MAIN_HEADING_SEO_SETTING');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_SEO_SETTING');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_SEO_SETTING_SITE_TITLE');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_title" value="<?php echo $query_seo_setting['g_title']; ?>"/>
                                </div>
                            </div>							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SEO_SETTING_SITE_DESCRIPTION');?> </label>
                                <div class="controls">
                                    <textarea name="g_description"><?php echo $query_seo_setting['g_description'];?></textarea>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SEO_SETTING_SITE_KEYWORDS');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_keywords" value="<?php echo $query_seo_setting['g_keywords']; ?>"/>
                                </div>
                            </div>			
							 
							 <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SEO_SETTING_GOOGLE_ANALYTICS');?> </label>
                                <div class="controls">
                                    <textarea name="g_google_analytics"><?php echo $query_seo_setting['g_google_analytics']; ?></textarea><br><?php echo constant('TI_INFORMATION_SEO_SETTING_GOOGLE_ANALYTICS_ID_CODE');?>
									
                                </div>
                            </div> 
						</div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_SEO_SETTING_UPDATE');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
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