<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['currency_id']))
{
	
	$currency_id=decrypt_string($_GET['currency_id']);
	$select_currency=mysqli_fetch_array(mysqli_query($con,"select * from currency where currency_id='$currency_id'"));

	$update=mysqli_query($con,"update student set student_currency_default_name='".$select_currency['currency_name']."',student_currency_default_code='".$select_currency['currency_code']."',student_currency_default_id='".$select_currency['currency_id']."',student_currency_default_symbol='".$select_currency['currency_symbols']."' where student_id='".$_SESSION['student_id']."'");

	if($update)
	{
			$query_student_set_curren=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$_SESSION['student_id']."'"));	

			$_SESSION['student_currency_default_name'] = $query_student_set_curren['student_currency_default_name'];
			$_SESSION['student_currency_default_code'] = $query_student_set_curren['student_currency_default_code'];
			$_SESSION['student_currency_default_id'] = $query_student_set_curren['student_currency_default_id'];
			$_SESSION['student_currency_symbol'] = $query_student_set_curren['student_currency_default_symbol'];


			redirect_to("currency.php");
		}
		else
		{
			echo mysqli_error($con);
		}



}
?>