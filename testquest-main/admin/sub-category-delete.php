<?php
include('include/configure.php');
if(!in_array("5", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['scid']))
{
	$subcategories_id=decrypt_string($_GET['scid']);
	
	$update=mysqli_query($con,"delete from subcat, subcatdep using subcategories subcat, subcategories_description subcatdep where subcat.subcategories_id = '".$subcategories_id."' and subcat.subcategories_id=subcatdep.subcategories_id");

	if($update)
	{
		redirect_to("sub-category.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>