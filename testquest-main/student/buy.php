<?php
include('include/configure.php');
include('login_check.php');

if(isset($_GET['exam_id']))
{
	$exam_id=decrypt_string($_GET['exam_id']);
	$curent_date=date('Y-m-d');
	$student_account_number=$_SESSION['student_account_number'];


	$select_exam_description=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

	$examname_buy='Bought exam &#45; '.$select_exam_description['exam_name'];



	$select_exam=mysqli_fetch_array(mysqli_query($con,"select * from main_exam where exam_id='".$exam_id."' and exam_status=1"));
	if($select_exam['exam_price']=='0.00')
	{
		$exam_free_paid='0';//Free
	}
	else
	{
		$exam_free_paid='1';//paid
	}


	$query_insert=mysqli_query($con,"insert into student_buy_packages (packages_id, exam_id, package_validity_days, packges_buy_date, packges_expiry_date, student_id, status, package_free_paid, package_or_individual_exam_buy_status) values('0', '".$exam_id."', '0', now(), now(), '".$_SESSION['student_id']."', '1','".$exam_free_paid."', '1')");


	$exam_check=mysqli_query($con,"select * from student_exam_available where exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'");

	if(mysqli_num_rows($exam_check)>0)
	{
				
	}
	else
	{


		$query_student_exam_available=mysqli_query($con,"insert into student_exam_available(exam_id, student_id, exam_expiry_date, package_or_individual_exam_buy_status) values('".$exam_id."', '".$_SESSION['student_id']."', now(),'1')");
	}


	$query_wallet=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$_SESSION['student_account_number']."' ORDER BY w_id DESC LIMIT 1"));

	$w_net_balance=$query_wallet['w_net_balance']-$select_exam['exam_price'];




	$query_wallet_insert=mysqli_query($con,"insert into wallet(w_account_number, w_amount_in, w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$_SESSION['student_account_number']."','0.00', '".$select_exam['exam_price']."', '".$w_net_balance."', now(), 8, '".$examname_buy."')");

	if($query_wallet_insert)
	{
		redirect_to("exam-buy.php");
	}
	else
	{
		echo mysqli_error($con);
	}	
	
}
?>