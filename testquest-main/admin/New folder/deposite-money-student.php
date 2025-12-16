<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";

//print_R($_SESSION);
if (isset($_POST['submit'])) 
{	
	$checkBox=$_POST['cbg1'];
	if(sizeof($checkBox) > 0 and !empty($checkBox))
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
			$student_post_wallet_amount_total =$_POST[$walletamount_variable];	

			$query_wallet_student=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$student_accountnumber."' ORDER BY w_id DESC LIMIT 1"));
	
			$wallet_balance_amount_student= $query_wallet_student['w_net_balance'];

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
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-male"></i> <?php echo constant('TI_SUB_HEADING1_STUDENT_WALLET_REFILL');?> </a></li>
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">          
					<div class="tab-pane box active" id="list">

				  ssssssssssssssssssssssssssssssssss
					</div>        
				</div>
			</div>
		</div> 
	</div>
	



<div class="container-fluid padded">
	<div class="row-fluid">
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-calculator"></i>&nbsp;<?php echo constant('TI_HEADER_CURRENCY_CALCULATER');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
				
      
       <script type="text/javascript">
               $(document).ready(function(){
                    $("#button").click(function(){
 
                          var currency_code_from=$("#currency_code_from").val();
                          var currency_code_to=$("#currency_code_to").val();
						  var amount=$("#amount").val();
 
                          $.ajax({
                              type:"post",
                              url:"updatestatus.php",
                              data:"currency_code_from="+currency_code_from+"&currency_code_to="+currency_code_to+"&amount="+amount,
                              success:function(data){
                              $("#info").html(data);
                              }
 
                          });
 
                    });
               });
       </script>

					<form>
                       <div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CALCULATER_CURRENCY_CODE_FROM');?></label>
                                <div class="controls">
									<select name="currency_code_from" class="validate[required]" id="currency_code_from">
									<?php
									$query_currency_symbol=mysqli_query($con,"SELECT * from currency_symbol");
									?>
									<option value=""><?php echo constant('TI_DROPDOWN_CALCULATER_CURRENCY_CODE');?></option>
									<?php while($row_symbol=mysqli_fetch_array($query_currency_symbol)) { ?>

									<option value="<?php echo $row_symbol['currency_code']?>"><?php echo ucfirst($row_symbol['currency_code']);?>&nbsp;(&nbsp;<?php echo ucfirst($row_symbol['currency_name']);?>&nbsp;)</option>

									<?php } ?>		
									</select>
                                </div>
                            </div>
						</div>
					

						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_CALCULATER_CURRENCY_CODE_TO');?></label>
								 <div class="controls" id="subcategorydiv">
									<select name="currency_code_to" class="validate[required]" id="currency_code_to">
									<?php
									$query_currency_symbol=mysqli_query($con,"SELECT * from currency_symbol");
									?>
									<option value=""><?php echo constant('TI_DROPDOWN_CALCULATER_CURRENCY_CODE');?></option>
									<?php while($row_symbol=mysqli_fetch_array($query_currency_symbol)) { ?>

									<option value="<?php echo $row_symbol['currency_code']?>"><?php echo ucfirst($row_symbol['currency_code']);?>&nbsp;(&nbsp;<?php echo ucfirst($row_symbol['currency_name']);?>&nbsp;)</option>

									<?php } ?>		
									</select>
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_CALCULATER_AMOUNT');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="amount" id="amount"/>						
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"></label>
								<div class="controls">						
								<div id="info"></div>						
								</div>
							</div>
						</div>
						<div class="form-actions">
                            <!-- <button type="submit" class="btn btn-gray" id="button"><?php echo constant('TI_BUTTON_STUDENT_CALCULATE');?> </button> -->
							<input type="hidden" value="Calculate" name="submit">
							<input type="button" value="<?php echo constant('TI_BUTTON_STUDENT_CALCULATE');?>" id="button" class="btn btn-gray">
                        </div>

						
                    </form>     
					


  

 
 
     






					</div>
				</div>
			</div>
		</div>
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-male"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_STUDENT_WALLET_REFILL');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
					<?php

						$query_student=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".decrypt_string($_GET['student_id'])."'"));
						$query_center=mysqli_fetch_array(mysqli_query($con,"select institution_name from center where center_id='".$query_student['center_id']."'"));

						$query_wallet=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$query_student['account_number']."' ORDER BY w_id DESC LIMIT 1"));
								
					?>
					<table cellpadding="0" cellspacing="0" border="0" class="responsive">
						
						<tr>
								<td><?php echo 'Student Name';?> </td><td><?php echo ucfirst($query_student['first_name']." ".$query_student['second_name']." ".$query_student['surname_name']);?> </td>
								
						</tr>
						<tr>
								<td><?php echo 'Center Name';?> </td><td><?php echo  ucfirst($query_center['institution_name']);;?> </td>
								
						</tr>
						<tr>
								<td><?php echo 'Account Number';?> </td><td><?php echo $query_student['account_number'];?> </td>
								
						</tr>
						<tr>
								<td><?php echo 'Walet Balance';?> </td>
								<td>
									<?php 
										if($query_wallet['w_net_balance']!="")
										{
											echo  $query_student['student_currency_default_symbol'].' '.$query_wallet['w_net_balance'];
										}
										else
										{
											echo  $query_student['student_currency_default_symbol'].' 0.00';
										}
									?>
								</td>
								
						</tr>
					</table>



						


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