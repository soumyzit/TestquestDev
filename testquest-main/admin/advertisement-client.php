<?php
include('include/configure.php');
if(!in_array("14.1", $explode_permistion))//100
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


if (isset($_POST['submit'])) 
{ 


	$ac_name = isset($_POST['ac_name'])? $_POST['ac_name']: false;	
	$ac_address = isset($_POST['ac_address'])? $_POST['ac_address']: false;	
	$ac_phone = isset($_POST['ac_phone'])? $_POST['ac_phone']: false;
	$ac_email = isset($_POST['ac_email'])? $_POST['ac_email']: false;	//$registration_date  = 'now()';	
	$ac_status =1;
	$account_number=accountNumber();


	$query_select_adv_client=mysqli_query($con,"SELECT * FROM advertisement_client where ac_email='".$ac_email."'");
	if(mysqli_num_rows($query_select_adv_client)>0)
	{
		$error .=constant('TI_ADVERTISEMENT_CLIENT_ERROR_ALLREADY_EXIT');
	}
	else
	{	
		$query_adv_client = "INSERT INTO advertisement_client (ac_name, ac_address, ac_phone, ac_email, ac_status, account_number) VALUES('{$ac_name}', '{$ac_address}','{$ac_phone}', '{$ac_email}', '{$ac_status}', '{$account_number}')";

		$result_adv_client=mysqli_query($con,$query_adv_client);	
		$lastinsert_id=mysqli_insert_id($con);
	
		if($result_adv_client)
		{
			$message_success .= constant('TI_ADVERTISEMENT_CLIENT_SUCCESSFULLY_MESSAGE');
		}
		else
		{
			$error .=  constant('TI_ADVERTISEMENT_CLIENTN_SUCCESSFULLY_MYSQL_ERROR');
		}

	
	}

}
	
?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-male"></i>
                        <?php echo constant('TI_MAIN_HEADING_ADVERTISEMNT_CLIENT');?> </h3>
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
				<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
				<?php echo constant('TI_SUB_HEADING1_ADVERTISEMNT_CLIENT');?>                	</a></li>
				<li>
				<a href="#add" data-toggle="tab"><i class="icon-plus"></i>
				<?php echo constant('TI_SUB_HEADING2_ADVERTISEMNT_CLIENT');?>              	</a></li>
				</ul>
				</div>
	<div class="box-content padded">
		<div class="tab-content">
           
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
							<th><div><?php echo constant('TI_TABLE_HEADING_CLIENT_NAME') ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_CLIENT_ADDRESS') ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_CLIENT_PHONE') ?></div></th>
							<!-- <th><div><?php echo constant('TI_TABLE_HEADING_CLIENT_NOFOADVERTISEMENT_ACTIVE') ?></div></th> --> 
                    		<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
						</tr>
					</thead>
                    <tbody>
							<?php 
								$query=mysqli_query($con,"select * from advertisement_client");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
										
							?>
								<tr>
								<td><?php echo $row['ac_name']?></td>
								<td><?php echo $row['ac_address']?></td>
								<td><?php echo $row['ac_phone']?></td>			
								<!-- <td><?php echo 'aaaa';?></td> -->

								<td align="center">
								<a data-toggle="modal" href="advertisement-client-edit.php?acid=<?php echo encrypt_string($row['ac_id']);?>" class="btn btn-gray btn-small"rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

								<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('advertisement-client-delete.php?acid=<?php echo encrypt_string($row['ac_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>			

								<a data-toggle="modal" href="advertisement.php?acid=<?php echo encrypt_string($row['ac_id']);?>" class="btn btn-black btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_LIST_OF_ADVERTISEMENT');?>"><i class="fas fa-ad"></i></a>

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
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_CLIENT_NAME');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="ac_name" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_CLIENT_CLIENT_NAME');?>"/>						
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_TABLE_HEADING_CLIENT_ADDRESS');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
											<div class="chat-message-box">
											<textarea name="ac_address" id="" rows="5" placeholder="<?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_CLIENT_ADDRESS') ?>"></textarea>
											</div>
                                        </div>
                                    </div>
                                </div>
                            </div>	

						</div>

						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_CLIENT_PHONE');?></label>
								<div class="controls">						
								<input type="text" class="" name="ac_phone" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_CLIENT_CLIENT_PHONE') ?>"/>						
								</div>
							</div>
						</div>

						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_EMAIL');?></label>
								<div class="controls">
									<input type="text" class="validate[required,custom[email]]" name="ac_email" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_CLIENT_EMAIL') ?>"/>
								</div>
							</div>
						</div>		

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_ADVERTISEMENT_ADD_CLIENT');?></button>
							<input type="hidden" value="Add new Advertisement Client" name="submit">

					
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
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>

<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_ADV_CLENT_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="category_status.php?c_id=<?php echo $row['c_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="category_status.php?c_id=<?php echo $row['c_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<script>
function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_student_profile(param1,param2 ) 
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="viewstudent.php?student_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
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