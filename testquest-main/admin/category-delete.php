<?php
include('include/configure.php');
if(!in_array("2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$categories_id=decrypt_string($_GET['cid']);

	if ($stmt = $con->prepare("delete from cat, catdep using catigories cat, catigories_description catdep where cat.categories_id = ? and cat.categories_id=catdep.categories_id"))
	{ 
		// Bind the variable to the parameter as a string. 
		$stmt->bind_param("i", $categories_id);	 
		// Execute the statement.   
		if( $stmt->execute())
		{
			redirect_to("categories.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>