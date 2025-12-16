<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";
$center_account_number=$_SESSION['center_account_number'];
//print_R($_SESSION);
if (isset($_POST['submit'])) 
{
	$need_total_amount_to_center_wallet = isset($_POST['need_total_amount_to_center_wallet'])? $_POST['need_total_amount_to_center_wallet']: 0;
	
	
	

	//$query_wallet_center=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$center_account_number."' ORDER BY w_id DESC LIMIT 1"));
	
	//$wallet_net_balance_in_center_account= $query_wallet_center['w_net_balance'];
	
	
	$wallet_net_balance_in_center_account= walletBalance($center_account_number);
	
	if($wallet_net_balance_in_center_account >=$need_total_amount_to_center_wallet)
	{
		$checkBox = isset($_POST['cbg1'])? $_POST['cbg1']: false;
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

				
				
				$wallet_balance_amount_student=walletBalance($student_accountnumber);
				

				$netbalanc_stuent_after_make_payment=$wallet_balance_amount_student+$student_post_wallet_amount_total;

				$query_student_wallet=mysqli_query($con,"insert into wallet (w_account_number, w_amount_in,	w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$student_accountnumber."','".$student_post_wallet_amount_total."','0.00','".$netbalanc_stuent_after_make_payment."',now(),'6','Payment deposited by center in student account (By Cash)')");//for student wallet

				
				$wallet_net_balance_in_center_account=walletBalance($center_account_number);
				
				$center_net_balance=$wallet_net_balance_in_center_account-$student_post_wallet_amount_total;

				$query_center_wallet=mysqli_query($con,"insert into wallet (w_account_number, w_amount_in,	w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$center_account_number."','0.00','".$student_post_wallet_amount_total."','".$center_net_balance."',now(),'6','Payment deposited by center in student account (By Cash)')");//for center wallet							
			}

			$message_success.=constant('TI_MESSAGE_STUDENT_WALLET_REFILL_SUCCESS_MESSAGE');			
		}
		else
		{
			$error.=constant('TI_MESSAGE_STUDENT_WALLET_REFILL_ERROR');
		}
	}
	else
	{
		$error.=constant('TI_MESSAGE_STUDENT_WALLET_REFILL_ERROR_1');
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
<script>
	$(document).ready(function(){

		//iterate through each textboxes and add keyup
		//handler to trigger sum event
		$(".txt").each(function() {

			$(this).keyup(function(){
				calculateSum();
			});
		});

	});

	function calculateSum() {

		var sum = 0;
		//iterate through each textboxes and add the values
		$(".txt").each(function() {

			//add only if the value is number
			if(!isNaN(this.value) && this.value.length!=0) {
				sum += parseFloat(this.value);
			}

		});
		//.toFixed() method will roundoff the final sum to 2 decimal places
		$("#sum").html(sum.toFixed(2));

		document.getElementById("main").value = sum.toFixed(2);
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
							<th><div><?php echo '#' ?></div></th>							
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
								$query=mysqli_query($con,"select * from student where center_id='".$_SESSION['center_id']."'");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{
									$query_wallet=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$row['account_number']."' ORDER BY w_id DESC LIMIT 1"));
									$i++;
										
							?>
								<tr>
								<td><?php echo $i;?></td>
								<td><?php echo ucfirst($row['first_name']).' '.ucfirst($row['second_name']).' '.ucfirst($row['surname_name']);?> </td>
								
							
								

								<td><?php								
									$query_center=mysqli_query($con,"select institution_name from center where center_id='".$row['center_id']."'");
									$center_result=mysqli_fetch_array($query_center);
									
										echo  ucfirst($center_result['institution_name']);
									?> 
								</td>		
								<td><?php echo $row['account_number'];?> </td>
								<td><?php 
										if($query_wallet['w_net_balance']!="")
										{
											echo  $_SESSION['center_currency_symbol'].' '.$query_wallet['w_net_balance'];
										}
										else
										{
											echo  $_SESSION['center_currency_symbol'].' 0.00';
										}
									
									
									
									
									?> </td>
								<td align="center">	
								<?php echo $_SESSION['center_currency_symbol'].'&nbsp;'?><input type="text" style="width:50px" name="<?php echo 'walletamount'."_".$row['account_number']."_".$row['student_id'];?>" class="txt">							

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

								<span class="btn btn-blue" style="float:right"><?php echo constant('TI_BUTTON_NOTICESTUDENT_CHECKALL');?>&nbsp;&nbsp;<input type="checkbox" id="cbgroup1_master" onchange="togglecheckboxes(this,'cbg1[]')"></span>&nbsp;&nbsp;
								

								<div style="float:right"><?php echo constant('TI_LABEL_STUDENT_WALLET_REFILL_EXAM_NAME');?><input class="txt1" type="text" name="need_total_amount_to_center_wallet" id="main" readonly style="width:80px"/>&nbsp;&nbsp;</div>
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