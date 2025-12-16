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
	$message_success.=constant('TI_MESSAGE_PAYUMONEY_SUCCESSFULLY');
}

?>



<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-google-wallet"></i>
					<?php echo constant('TI_MAIN_HEADING_PAYUMONEY');?> </h3>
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
						<a href="#list" data-toggle="tab"><i class="icon-pied-piper"></i><?php echo constant('TI_SUB_HEADING1_PAYUMONEY');?></a>
					</li>
					
				</ul>  
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<div class="tab-pane box active" id="list">
						<div class="box-content"><br/>
							<form action="payumoney-wallet-deposite.php" name="payuForm" method="post" class="form-horizontal validatable">
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_PAYUMONEY_DEPOSITE_AMOUNT_IN_WALLET');?></label>
										<div class="controls">
										<input type="text" name="amount" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_PAYUMONEY_DEPOSITE_AMOUNT_IN_WALLET');?>"/>		

										</div>
									</div>
								</div>	
								<div class="form-actions">
									<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_PAYUMONEY_DEPOSITE_AMOUNT');?></button>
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


if(isset($_POST['amount'])){
	$MERCHANT_KEY = $query_general_setting['MerchantKey'];//payU marchant Key
$SALT = $query_general_setting['MerchantSalt'];//payU marchant Salt
$PAYU_BASE_URL = "https://secure.payu.in";//payU LIVE mode
//$PAYU_BASE_URL = "https://test.payu.in";

$query=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$_SESSION['center_id']."'"));


$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
$key = $MERCHANT_KEY;
$txnid = $txnid;

$productinfo = 'Deposite amount in a center wallet';
$first_name = $query['institution_name'];
$email = $query['email_address'];
$udf1 = $query['account_number'];
$udf2=$_SESSION['center_id'];
$action = '';
$amount=$_POST['amount'];

$hash = '';
// Hash Sequence
$hashSequence = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5|udf6|udf7|udf8|udf9|udf10";
//echo $hash_string=$key.'|'.$txnid.'|'.$amount.'|'.$productinfo.'|'.$first_name.'|'.$email.'|||||||||||'.$SALT;


 $hash_string=$key.'|'.$txnid.'|'.$amount.'|'.$productinfo.'|'.$first_name.'|'.$email.'|'.$udf1.'|'.$udf2.'|||||||||'.$SALT;



$hash = strtolower(hash('sha512', $hash_string));
$action = $PAYU_BASE_URL . '/_payment';
	
	
	
	?>

	<div class="container-fluid padded">
		<div class="box">			
			<div class="box-header">    
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-pied-piper"></i><?php echo constant('TI_SUB_HEADING2_PAYUMONEY');?></a>
					</li>
					
				</ul>  
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<div class="tab-pane box active" id="list">
						<div class="box-content"><br/>
							<form action="<?php echo $action;?>" name="payuForm" method="post" class="form-horizontal validatable">
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"></label>
										<div class="controls">
										<input type="hidden" name="amount" value="<?php echo $amount;?>"/>		
										<?php echo constant('TI_LABEL_PAYUMONEY_DEPOSITE_SUREWALLETWITH');?> <?php	echo $_SESSION['center_currency_symbol'].' '.number_format($amount,2);?>
										</div>
									</div>
								</div>	
								<div class="form-actions">
									<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_PAYUMONEY_SURE');?></button>
									<input type="hidden" value="gopaymentgetway" name="submit">

									<input type="hidden" name="service_provider" value="payu_paisa" size="64" />
									<input type="hidden" name="key" value="<?php echo $MERCHANT_KEY ?>" />
									<input type="hidden" name="hash" value="<?php echo $hash ?>"/>
									<input type="hidden" name="txnid" value="<?php echo $txnid ?>" />

									<input type="hidden" name="firstname" value="<?php echo $query['institution_name'];?>" />
									<input type="hidden" name="email" value="<?php echo $query['email_address']; ?>" />
									<input type="hidden" name="phone" value="<?php echo $query['phoneno'] ?>" />
									<input type="hidden" name="udf1" value="<?php echo $query['account_number'];?>" />
									<input type="hidden" name="udf2" value="<?php echo $_SESSION['center_id'];?>" />
									<input type="hidden" value="Deposite amount in a center wallet" name="productinfo">

									<input type="hidden" value="<?php echo $query_general_setting['g_url']?>/center/paumoney-success.php" name="surl">
									<input type="hidden" value="<?php echo $query_general_setting['g_url']?>/center/paumoney-failure.php" name="furl">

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