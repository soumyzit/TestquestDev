<?php 
include('include/configure.php');
if(!in_array("19", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['ebid']))
{
	$ebook_id=decrypt_string($_GET['ebid']);
	$query=mysqli_query($con,"select * from ebook where ebook_id='$ebook_id'");
	while($result=mysqli_fetch_object($query))
	{
		$status=$result->ebook_status;
		if($status=='0')
		{
			$exam_status=1;
        }
		else
		{
			$exam_status=0;
		}
		$update=mysqli_query($con,"update ebook set ebook_status='$exam_status' where ebook_id='$ebook_id'");
		if($update)
		{
			redirect_to("e-book.php");
		}
		else
		{
			echo mysqli_error($con);
		}
   }
}

?>