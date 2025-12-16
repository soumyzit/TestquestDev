<?php
include('include/configure.php');
if(!in_array("13.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";
if (isset($_POST['submit'])) 
{	

	$checkBox = isset($_POST['cbg1'])? $_POST['cbg1']: false;
	
	if(is_array($checkBox) and  sizeof($checkBox) > 0 and !empty($checkBox))	
	{
		for ($i=0; $i<sizeof($checkBox); $i++)
		{
			$checkbox_explode=explode("_",$_POST['cbg1'][$i]);
			$center_accountnumber="";
			$student_id="";
			if($checkbox_explode)
			{
				$center_accountnumber=$checkbox_explode[0];
				$center_id=$checkbox_explode[1];
			}
			$center_accountnumber;
			$walletamount_variable='walletamount_'.$_POST['cbg1'][$i];
			
			//$center_post_wallet_amount_total =$_POST[$walletamount_variable];	
			
			$center_post_wallet_amount_total = !empty($_POST[$walletamount_variable])? $_POST[$walletamount_variable]: 0;
			
			
			

			//$query_wallet_center=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$center_accountnumber."' ORDER BY w_id DESC LIMIT 1"));
	
			//$wallet_balance_amount_center= $query_wallet_center['w_net_balance'];
			
			$wallet_balance_amount_center= walletBalance($center_accountnumber);
			

			$netbalanc_center_after_make_payment=$wallet_balance_amount_center+$center_post_wallet_amount_total;

			$query_center_wallet=mysqli_query($con,"insert into wallet (w_account_number, w_amount_in,	w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$center_accountnumber."','".$center_post_wallet_amount_total."','0.00','".$netbalanc_center_after_make_payment."',now(),'1','Payment deposite by admin in center account(By Cash)')");//for center wallet

			$query_off_line_payment_by_admin=mysqli_query($con,"insert into off_line_payment_by_admin (center_id, student_account_no,	deposite_amount, deposite_date, student_id) values('".$center_id."','".$center_accountnumber."','".$center_post_wallet_amount_total."',now(),'0')");	
							
		}

		$message_success.=Constant("TI_MESSAGE_CENTER_REFILL_SUCCESS_MESSAGE");			
	}
	else
	{
		$error.=Constant('TI_MESSAGE_CENTER_REFILL_ERROR');
	}
	
}
	
?>
<script> 
function togglecheckboxes(master,group)
{ 
	var cbarray = document.getElementsByName(group); 
	for(var i = 0; i < cbarray.length; i++)
	{
		cbarray[i].checked = master.checked; 
	}
} 
</script>

<div class="main-content">
          <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-google-wallet"></i>
                        <?php echo constant('TI_MAIN_HEADING_CENTER_WALLET_REFILL');?> </h3>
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
				<a href="#list" data-toggle="tab"><i class="icon-building"></i> 
				<?php echo constant('TI_SUB_HEADING1_CENTER_WALLET_REFILL');?>                	</a></li>
				
				</ul>
				</div>
	<div class="box-content padded">
		<div class="tab-content">
         
            <div class="tab-pane box active" id="list">
				<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
														
							<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_WALLET_REFILL_CENTER_NAME') ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_WALLET_REFILL_ACCOUNTNO')?></div></th>		<th><div><?php echo constant('TI_TABLE_HEADING_STUDENT_WALLET_BALANCE_AMOUNT');?></div></th>
									
                    		<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_WALLET_REFILL_AMOUNT');?></div></th>
							<th><div></div></th>

						</tr>
					</thead>
                    <tbody>
							<?php 						
								$query=mysqli_query($con,"select * from center");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 								
									
										
							?>
								<tr>
								
								<td><?php echo ucfirst($row['institution_name']);?> </td>
								<td><?php echo $row['account_number'];?> </td>
								
								<td>
								<?php echo walletBalanceShow($row['account_number']);?>
								
								</td>
														
								<td align="center">	
								<?php echo $_SESSION['admin_currency_symbol'].'&nbsp;'?><input type="text" style="width:50px" name="<?php echo 'walletamount'."_".$row['account_number']."_".$row['center_id'];?>">

								

								</td>
								<td><input type="checkbox" id="cb1_1" class="cbgroup1" name="cbg1[]" value="<?php echo $row['account_number']."_".$row['center_id'];?>"> </td>
								</tr>
						<?php } ?>
                                
							</tbody>
                </table>

						<div class="tab-pane box active" id="list">
								

									<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_STUDENT_CENTER_REFILL_ADDINWALLET');?></button>
								<input type="hidden" value="Add amount" name="submit">

								<span class="btn btn-blue" style="float:right"><?php echo constant('TI_BUTTON_NOTICESTUDENT_CHECKALL');?>&nbsp;&nbsp;<input type="checkbox" id="cbgroup1_master" onchange="togglecheckboxes(this,'cbg1[]')"></span>
								
								</div>
								</div>
				</form>    
			</div>
           
		
            
		</div>
	</div>
</div>            </div>       
    <?php include("copyright.php");?>        
	</div>
	</div>

</body>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_DELETE_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_POPUP_STUDENT_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_CONFIRME_BUTTON');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL_BUTTON');?></button>
    </div>
</div>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_DELETE_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="student_status.php?s_id=<?php echo $row['student_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_CONFIRME_BUTTON');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL_BUTTON');?></button>
    </div>
</div>

<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_DELETE_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_STATUS_DATA_DEACTIVE');?></div>
    <div class="modal-footer">
    	<a href="student_status.php?s_id=<?php echo $row['student_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_CONFIRME_BUTTON');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL_BUTTON');?></button>
    </div>
</div>

<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CLOSE');?></button>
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

function modal_view_student_profile(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="student_view.php?s_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}

</script>
 
</html>