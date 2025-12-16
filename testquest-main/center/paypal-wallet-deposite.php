<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');

//print_R($_SESSION);
$languages = get_languages();
$message_success='';
$error='';
$status_deposite = isset($_GET['message'])? $_GET['message']: false;
if($status_deposite=='suc')
{
	$message_success.=constant('TI_MESSAGE_PAYPAL_SUCCESSFULLY');
}

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-google-wallet"></i>
					<?php echo constant('TI_MAIN_HEADING_PAYPAL');?> </h3>
				</div>
			</div>
		</div>
	</div>   
	<?php if(!isset($_POST['amount']))
	{?>
	<div class="container-fluid padded">
		<div class="box">
			<?php include("message.php");?>
			<div class="box-header">    
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-paypal"></i><?php echo constant('TI_SUB_HEADING1_PAYPAL');?></a>
					</li>
					
				</ul>  
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<div class="tab-pane box active" id="list">
						<div class="box-content"><br/>
							<form action="paypal-wallet-deposite.php" name="payuForm" method="post" class="form-horizontal validatable">
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PAYPAL_DEPOSITE_AMOUNT_IN_WALLET');?></label>
										<div class="controls">
										<input type="text" name="amount" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_PAYPAL_DEPOSITE_AMOUNT_IN_WALLET');?>"/>		

										</div>
									</div>
								</div>	
								<div class="form-actions">
									<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_PAYPAL_DEPOSITE_AMOUNT');?></button>
									<input type="hidden" value="Add new money" name="submit">							

								</div>
							</form>                           
						</div>								
					</div>      
				</div>
			</div>
		</div>            
	</div>  
	



<?php 
}


if(isset($_POST['amount']))
{
	//print_R($_SESSION);	
	//$paypal_url='https://www.sandbox.paypal.com/cgi-bin/webscr'; 	
	//$paypal_id='gkhanjan@gmail.com';
	$query=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$_SESSION['center_id']."'"));
	$paypal_url=$query_general_setting['paypalURL'];
	$paypal_id=$query_general_setting['paypalID'];
	?>

	<div class="container-fluid padded">
		<div class="box">			
			<div class="box-header">    
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-paypal"></i><?php echo constant('TI_SUB_HEADING2_PAYPAL');?></a>
					</li>
					
				</ul>  
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<div class="tab-pane box active" id="list">
						<div class="box-content"><br/>
							<form action="<?php echo $paypal_url; ?>" name="frmPayPal1" method="post" class="form-horizontal validatable">
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"></label>
										<div class="controls">
										<input type="hidden" name="amount" value="<?php echo $_POST['amount'];?>"/>		
										<?php echo constant('TI_LABEL_PAYPAL_DEPOSITE_SUREWALLETWITH');?> <?php	echo $_SESSION['center_currency_symbol'].' '.number_format($_POST['amount'],2);?>
										</div>
									</div>
								</div>	
								<div class="form-actions">
									<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_PAYPAL_SURE');?></button>
														

								
<?php
##################################################################################
?>


					<input type='hidden' name='business' value='<?php echo $paypal_id;?>'>
                    <input type='hidden' name='cmd' value='_xclick'>

                    <input type='hidden' name='item_name' value='Deposite amount in a center wallet'>

                    <input type='hidden' name='item_number' value='<?php echo $_SESSION['center_account_number'];?>'>

                     <input type='hidden' name='amount' value='<?php echo $_POST['amount'];?>'>

                    <input type='hidden' name='no_shipping' value='1'>
                    <input type='hidden' name='currency_code' value='<?php echo $_SESSION['center_currency_default_code'];?>'>
                    <input type='hidden' name='handling' value='0'>
					<input type="hidden" value="<?php echo $query_general_setting['g_url']?>/center/paypal-failure.php" name="cancel_return">		
					
				<input type="hidden" name="email" value="<?php echo $query['email_address']; ?>" />
			
				<input type="hidden" name="udf2" value="<?php echo $_SESSION['center_id'];?>" />



					<input type='hidden' name='rm' value='2'>

					<input type="hidden" value="<?php echo $query_general_setting['g_url']?>/center/paypal-success.php" name="return">
									
									


									

								</div>
							</form>                           
						</div>								
					</div>      
				</div>
			</div>
		</div>            
	</div>       

<?php }?>

	<?php include("copyright.php");?>
</div>
	</div>

</body>
</html>