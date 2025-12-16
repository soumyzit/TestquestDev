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
if(isset($_POST['submit'])) 
{ 	
	$currency_name = isset($_POST['currency_name'])? $_POST['currency_name']: false;
	$currency_code = isset($_POST['currency_code'])? $_POST['currency_code']: false;
	$currency_symbols = isset($_POST['currency_symbols'])? $_POST['currency_symbols']: false;
	$currency_sort_ordery = isset($_POST['currency_sort_ordery'])? $_POST['currency_sort_ordery']: false;
	$currency_set_as_default = isset($_POST['currency_set_as_default'])? $_POST['currency_set_as_default']: false;	
	
	$query_insert_currency = "INSERT INTO currency (currency_name, currency_code, currency_symbols, currency_sort_ordery) VALUES('{$currency_name}', '{$currency_code}', '{$currency_symbols}', '{$currency_sort_ordery}')";
	$result_currency=mysqli_query($con,$query_insert_currency);

	$lastinsertid=mysqli_insert_id($con);

	if($currency_set_as_default=="on")
	{
		$query_update_general_setting=mysqli_query($con,"update general_setting set g_currency_default_name='".$currency_name."',g_currency_default_code='".$currency_code."',g_currency_default_id='".$lastinsertid."', g_currency_default_symbol='".$currency_symbols."' where g_id=1");	
	}
	if($result_currency)
	{
		$message_success .=constant('TI_MESSAGE_CURRENCY_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_CURRENCY_ERROR');
	}
	
}
$query_general_setting_currency=mysqli_fetch_array(mysqli_query($con,"select g_currency_default_name,g_currency_default_code,g_currency_default_id from general_setting where g_id=1"));	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-money"></i>
					<?php echo constant('TI_MAIN_HEADING_CURRENCY');?>
					</h3>
				</div>
			</div>
		</div>
	</div> 
	<div class="container-fluid padded">
		<div class="box">
			<?php include("message.php");?>
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_CURRENCY');?></a></li>
					<li><a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_CURRENCY');?></a></li>
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">           
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                			<thead>
                				<tr>							
									<th><div><?php echo constant('TI_TABLE_HEADING_CURRENCY_NAME'); ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_CURRENCY_CODE'); ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_CURRENCY_SET_AS_DEFAULT');?> </div> </th>						
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
							</thead>
							<tbody>
							<?php 
								$query=mysqli_query($con,"select * from currency");							
								while($row=mysqli_fetch_array($query))
								{ 													
							?>
								<tr>								
								<td><?php echo $row['currency_name'];?></td>
								<td><?php echo $row['currency_code'];?> </td>

								<td>
									<?php if($query_general_setting_currency['g_currency_default_name']==$row['currency_name'] && $query_general_setting_currency['g_currency_default_code']==$row['currency_code'] && $query_general_setting_currency['g_currency_default_id']==$row['currency_id'])
									{
										echo constant('TI_TABLE_HEADING_CURRENCY_ANS_SET_AS_DEFAULT');
									}
									
									?>
								
								
								</td>
								
								
							
								<td align="center">
								<a data-toggle="modal" href="currency-edit.php?cid=<?php echo encrypt_string($row['currency_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>
								<?php
									if($query_general_setting_currency['g_currency_default_name']==$row['currency_name'] && $query_general_setting_currency['g_currency_default_code']==$row['currency_code'] && $query_general_setting_currency['g_currency_default_id']==$row['currency_id'])
									{
									}else
									{?>
										<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('currency-delete.php?cid=<?php echo encrypt_string($row['currency_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
									<?php }	?>
										
									</td>
								</tr>
						<?php } ?>
                                
							</tbody>
                </table>
			</div>
           
			<div class="tab-pane box" id="add" style="padding: 5px">
               <div class="box-content">
                  <form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
						<div class="padded">                 
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_CURRENCY_TITLE');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="currency_name" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_CURRENCY_TITLE');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_CURRENCY_CODE');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="currency_code" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_CURRENCY_CODE');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_CURRENCY_SYMBOL');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="currency_symbols" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_CURRENCY_SYMBOL');?>"/>
                                </div>
                            </div>
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_SORT_ORDERY');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="currency_sort_ordery" placeholder="<?php echo constant('TI_PLACEHOLDER_CURRENCY_SORT_ORDERY');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CURRENCY_SET_AS_DEFAULT');?></label>
                                <div class="controls">
                                    <input type="checkbox" name="currency_set_as_default" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT');?>"/>
                                </div>
                            </div>
                      
							
						</div>			
						
						
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CURRENCY_ADD_CURRENCY');?></button>
							<input type="hidden" value="Add new currency" name="submit">

							
                        </div>
                    </form>                           
                </div>                
			</div>
			
		</div>
	</div>
</div>            </div>       
    <?php include("copyright.php");?>        
	</div>
	</div>

</body>


<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">  
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>

<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_CURRENCY_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>




<script>
function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}





</script>
 
</html>