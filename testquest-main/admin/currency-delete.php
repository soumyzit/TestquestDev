<?php
include('include/configure.php');
if(!in_array("16.6", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$currency_id=decrypt_string($_GET['cid']);
	$update=mysqli_query($con,"DELETE FROM currency where currency_id='$currency_id'");
	if($update)
	{
		redirect_to("currency.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>