<?Php
include('include/configure.php');
$quryWalet=mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$_SESSION['center_account_number']."' ORDER BY w_id DESC LIMIT 1");
if(mysqli_num_rows($quryWalet)>0)
{
	$result=mysqli_fetch_array($quryWalet);
	if($result['w_account_number']==$_SESSION['center_account_number'])
	{
		$Balance_amount=$_SESSION['center_currency_symbol'].' '.number_format($result['w_net_balance'],2)	;
	}
	else
	{
		$Balance_amount=$_SESSION['center_currency_symbol'].' '.'0.00';
	}
	
}
else{
	
	$Balance_amount=$_SESSION['center_currency_symbol'].' '.'0.00';
}
	?>

	<ul class="nav pull-right">
		<li class="dropdown" ><a href="wallet-history.php" class="dropdown-toggle" data-toggle="dropdown"><i class="fas fa-wallet"></i> <?php echo $Balance_amount;?> </a></li>
	</ul>