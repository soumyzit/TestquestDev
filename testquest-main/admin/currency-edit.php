<?php
include('include/configure.php');
if(!in_array("16.6", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';
if(isset($_POST['currency_id']))
{	
	$name = isset($_POST['languages_name'])? $_POST['languages_name']: false;	
	$code = isset($_POST['languages_code'])? $_POST['languages_code']: false;	
	$image = isset($_POST['languages_image'])? $_POST['languages_image']: false;
	$directory = isset($_POST['languages_directory'])? strtolower($_POST['languages_directory']): false;
	$sort_order = isset($_POST['languages_sort_ordery'])? $_POST['languages_sort_ordery']: false;

	$currency_name = isset($_POST['currency_name'])? $_POST['currency_name']: false;
	$currency_code = isset($_POST['currency_code'])? $_POST['currency_code']: false;
	$currency_symbols = isset($_POST['currency_symbols'])? $_POST['currency_symbols']: false;
	$currency_sort_ordery = isset($_POST['currency_sort_ordery'])? $_POST['currency_sort_ordery']: false;
	$currency_set_as_default = isset($_POST['currency_set_as_default'])? $_POST['currency_set_as_default']: false;
	
	$query_update_language=mysqli_query($con,"update currency set currency_name='".$currency_name."',currency_code='".$currency_code."',currency_symbols='".$currency_symbols."',currency_sort_ordery='".$currency_sort_ordery."' where currency_id='".decrypt_string($_POST['currency_id'])."'");	

		
	if($currency_set_as_default=="on")
	{
		
		$query_update_general_setting=mysqli_query($con,"update general_setting set g_currency_default_name='".$currency_name."',g_currency_default_code='".$currency_code."',g_currency_default_id='".decrypt_string($_POST['currency_id'])."', g_currency_default_symbol='".$currency_symbols."' where g_id=1");

		$query_general_currency=mysqli_fetch_array(mysqli_query($con,"select g_currency_default_id, g_currency_default_code, g_currency_default_name, g_currency_default_symbol from general_setting where g_id=1"));

		$_SESSION['admin_currency_id'] = $query_general_currency['g_currency_default_id'];
		$_SESSION['admin_currency_code'] = $query_general_currency['g_currency_default_code'];
		$_SESSION['admin_currency_name'] = $query_general_currency['g_currency_default_name'];
		$_SESSION['admin_currency_symbol'] = $query_general_currency['g_currency_default_symbol'];


	}
	if($query_update_language)
	{
		$message_success .=constant('TI_MESSAGE_CURRENCY_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_CURRENCY_EDIT_ERROR');
	}
	
}
if($_GET['cid']!="")
{
	$currency_id=decrypt_string($_GET['cid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM currency where currency_id='".$currency_id."'"));	

	$query_general_setting_currency=mysqli_fetch_array(mysqli_query($con,"select g_currency_default_name,g_currency_default_code,g_currency_default_id from general_setting where g_id=1"));	
}

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-money"></i>
					<?php echo constant('TI_MAIN_HEADING_CURRENCY');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_CURRENCY');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">					
						
                        <div class="padded">                 
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_CURRENCY_TITLE');?></label>
                                <div class="controls">
								<input type="text" class="validate[required]" name="currency_name" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_CURRENCY_TITLE');?>" value="<?php echo $query_result['currency_name'];?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_CURRENCY_CODE');?></label>
                                <div class="controls">
									<input type="text" class="validate[required]" name="currency_code" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_CURRENCY_CODE');?>" value="<?php echo $query_result['currency_code'];?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_CURRENCY_SYMBOL');?></label>
                                <div class="controls">                                   
									 <input type="text" class="validate[required]" name="currency_symbols" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_CURRENCY_SYMBOL');?>" value="<?php echo $query_result['currency_symbols'];?>"/>
                                </div>
                            </div>
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_SORT_ORDERY');?></label>
                                <div class="controls">
									<input type="text" class="validate[required]" name="currency_sort_ordery" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_SORT_ORDERY');?>" value="<?php echo $query_result['currency_sort_ordery'];?>"//>
                                </div>
                            </div>
							<?php if($query_general_setting_currency['g_currency_default_name']!=$query_result['currency_name'] && $query_general_setting_currency['g_currency_default_code']!=$query_result['currency_code'] && $query_general_setting_currency['g_currency_default_id']!=$query_result['currency_id'])
							{?>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_SET_AS_DEFAULT');?></label>
                                <div class="controls">                                   
									 <input type="checkbox" name="currency_set_as_default" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT');?>"/>
                                </div>
                            </div>
							<?php } ?>
                      
							
						</div>		
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CURRENCY_EDIT_CURRENCY');?></button>
							<input type="hidden" name="currency_id" value="<?php echo $_GET['cid'];?>">
							<a href="currency.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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