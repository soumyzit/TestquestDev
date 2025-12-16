<?php
include('include/configure.php');
if(!in_array("13.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";

//print_R($_SESSION);
if (isset($_POST['submit'])) 
{	
	$checkBox = isset($_POST['cbg1'])? $_POST['cbg1']: '0';
	if(is_array($checkBox) and  sizeof($checkBox) > 0 and !empty($checkBox))
	{	
		
		for ($i=0; $i<sizeof($checkBox); $i++)
		{
			$checkbox_explode=explode("_",$_POST['cbg1'][$i]);
			$student_accountnumber="";
			$student_id="";
			if($checkbox_explode)
			{
				$student_accountnumber=$checkbox_explode[0];
				$student_id=$checkbox_explode[1];
			}
			$student_accountnumber;
			$walletamount_variable='walletamount_'.$_POST['cbg1'][$i];
					
			$student_post_wallet_amount_total = !empty($_POST[$walletamount_variable])? $_POST[$walletamount_variable]: 0;
				
			$wallet_balance_amount_student= walletBalance($student_accountnumber);

			$netbalanc_stuent_after_make_payment=$wallet_balance_amount_student+$student_post_wallet_amount_total;

			$query_student_wallet=mysqli_query($con,"insert into wallet (w_account_number, w_amount_in,	w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$student_accountnumber."','".$student_post_wallet_amount_total."','0.00','".$netbalanc_stuent_after_make_payment."',now(),'1','Payment deposite by admin in student account(By Cash)')");//for student wallet

			$query_off_line_payment_by_admin=mysqli_query($con,"insert into off_line_payment_by_admin (student_id, student_account_no,	deposite_amount, deposite_date,center_id) values('".$student_id."','".$student_accountnumber."','".$student_post_wallet_amount_total."',now(),'0')");							
		}	

		$message_success.=Constant("TI_MESSAGE_STUDENT_WALLET_REFILL_SUCCESS_MESSAGE");			
	}
	else
	{
		$error.=Constant('TI_MESSAGE_STUDENT_WALLET_REFILL_ERROR');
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
                        <?php echo Constant('TI_MAIN_HEADING_STUDENT_WALLET_REFILL');?> </h3>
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
				<a href="#list" data-toggle="tab"><i class="icon-male"></i> 
				<?php echo constant('TI_SUB_HEADING1_STUDENT_WALLET_REFILL');?> </a></li>
				
				</ul>
				</div>
	<div class="box-content padded">
		<div class="tab-content">
          
            <div class="tab-pane box active" id="list">
				<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
														
							<th><div><?php echo constant('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_STUDENT_NAME') ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_CENTER_NAME')?></div></th>							
							<th><div><?php echo constant('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_ACCOUNTNO'); ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_STUDENT_WALLET_BALANCE_AMOUNT');?></div></th>

                    		<th><div><?php echo constant('TI_TABLE_HEADING_STUDENT_WALLET_REFILL_AMOUNT');?></div></th>
							
							<th><div></div></th>

						</tr>
					</thead>
                    <tbody>
							<?php 

				
								$query=mysqli_query($con,"select * from student");
								
								while($row=mysqli_fetch_array($query))
								{
									
										
							?>
								<tr>
							
								<td><?php echo ucfirst($row['first_name']).' '.ucfirst($row['second_name']).' '.ucfirst($row['surname_name']);?> </td>
								
							
								

								<td><?php								
									$query_center=mysqli_query($con,"select institution_name from center where center_id='".$row['center_id']."'");
									$center_result=mysqli_fetch_array($query_center);
									
										echo  ucfirst($center_result['institution_name']);
									?> 
								</td>		
								<td><?php echo $row['account_number'];?> </td>
								<td>

								<?php echo walletBalanceShow($row['account_number']);?>




								</td>
								<td align="center">	
								<?php echo $_SESSION['admin_currency_symbol'].'&nbsp;'?><input type="text" style="width:50px" name="<?php echo 'walletamount'."_".$row['account_number']."_".$row['student_id'];?>">	
								

								<!-- <a data-toggle="modal" target="_new" href="deposite-money-student.php?student_id=<?php echo encrypt_string($row['student_id']);?>" class="btn btn-gray btn-small"><i class="icon-money"></i> <?php echo constant('TI_BUTTON_NOTICESTUDENT_DEPOSITE'); ?></a> -->

								</td>
								<td><input type="checkbox" id="cb1_1" class="cbgroup1" name="cbg1[]" value="<?php echo $row['account_number']."_".$row['student_id'];?>"> </td>
								</tr>
						<?php } ?>
                                
							</tbody>
                </table>

						<div class="tab-pane box active" id="list">							

									<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_STUDENT_WALLET_REFILL_ADDINWALLET');?></button>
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

 
</html>