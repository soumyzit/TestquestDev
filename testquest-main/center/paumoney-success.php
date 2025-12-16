<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
//'print_R($_SESSION);
//print_R($_POST);
$languages = get_languages();
$message_success='';
$error='';

$status = isset($_POST['status'])? $_POST['status']: false;
$udf1 = isset($_POST['udf1'])? $_POST['udf1']: false;
$center_account_number=$_SESSION['center_account_number'];
$center_accountnumber=$udf1;

if($status=='success')
{
	if($_SESSION['center_account_number']==$center_accountnumber)
	{
		$query_wallet_center=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$center_account_number."' ORDER BY w_id DESC LIMIT 1"));
		$wallet_balance_amount_center= $query_wallet_center['w_net_balance'];

		$depositeamount=$_POST['amount'];
		$totalnetbalance=$wallet_balance_amount_center+$depositeamount;

		$query_student_wallet=mysqli_query($con,"insert into wallet (w_account_number, w_amount_in, w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$center_account_number."','".$depositeamount."','0.00','".$totalnetbalance."',now(),'2','Payment deposited online in center wallet')");//for center wallet	
	
		//redirect_to('successpages.php');		
		
	}

?>
<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-linode"></i>
                        <?php echo constant('TI_MAIN_HEADING_PAYUMONEY_SUCCESS');?> </h3>
                    </div>
                </div>
            </div>
        </div>       
		<div class="container-fluid padded">
			<div class="box">
				
					<div class="box-header">    
						<ul class="nav nav-tabs nav-tabs-left">
							<li class="active">
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_PAYUMONEY_SUCCESS');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<div class="box-content">
								<br/>
								<?php echo constant('TI_MESSAGE_PAYUMONEY_SUCCESS');?>

								<script>
								$(window).load(function () {
								window.setTimeout(function () {
								window.location.href = "payumoney-wallet-deposite.php?message=suc";
								}, 8000)
								});
								</script>	
														   
								</div> 				
							</div>      
						</div>
					</div>
				</div>            
			</div>       
			<?php include("copyright.php");?>
		</div>
	</div>




<?php }?>


</body>
</html>