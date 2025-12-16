<?php
include('include/configure.php');
if(!in_array("16.9", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";
if(isset($_POST['submit']))
{	
	$query_update_mysql_setting=mysqli_query($con,"update general_setting set paypalURL='".$_POST['paypalURL']."', paypalID='".$_POST['paypalID']."' where g_id=1");


	if($query_update_mysql_setting)
	{
		$message_success .= constant('TI_MESSAGE_PAYPAL_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_PAYPAL_ERROR');
	}
	
}
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));

	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-paypal"></i><?php echo constant('TI_MAIN_HEADING_PAYPAL');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-paypal"></i><?php echo constant('TI_SUB_HEADING1_PAYPAL');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_PAYPAL_PAYPALURL');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="paypalURL" value="<?php echo $query_general_setting['paypalURL']; ?>" placeholder="<?php echo constant('TI_PLACEHOLDER_PAYPAL_PAYPALURL');?>"/>
                                </div>
                            </div>							
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_PAYPAL_PAYPALID');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="paypalID" value="<?php echo $query_general_setting['paypalID']; ?>" placeholder="<?php echo constant('TI_PLACEHOLDER_PAYPAL_PAYPALID');?>"/>
                                </div>
                            </div>									

							<div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                   <?php echo constant('TI_INFORMATION_PAYPAL_TESTING_URL');?>
								   <br/><br/>
								   <?php echo constant('TI_INFORMATION_PAYPAL_LIVE_URL');?>
                                </div>
                            </div>		








                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_GENERAL_SETTING_UPDATE');?> </button>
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