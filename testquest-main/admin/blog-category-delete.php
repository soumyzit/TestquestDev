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

	$stmt = $con->prepare("DELETE FROM blog_categories WHERE cat_id = ?");
	$stmt->bind_param("i", $cat_id);	

	if( $stmt->execute())
	{	
		$stmt->close();
		redirect_to("blog-category.php");
	}
	else
	{
		echo mysqli_error($con);
	}
	
}
?>