<?php
include('include/configure.php');
if(!in_array("15.5.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['bcid']))
{
	$cat_id=decrypt_string($_GET['bcid']);
	$select=mysqli_query($con,"select * from blog_categories where cat_id='$cat_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update blog_categories set status='".$status_state."' where cat_id='".$cat_id."'");
		if($update)
		{
			redirect_to("blog-category.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>