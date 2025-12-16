<?php
include('include/configure.php');
if(!in_array("5", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['scid']))
{
	$subcategories_id=decrypt_string($_GET['scid']);
	$select=mysqli_query($con,"select * from subcategories where subcategories_id='".$subcategories_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->subcategories_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update subcategories set subcategories_status='$status_state' where subcategories_id='".$subcategories_id."'");
		if($update)
		{
			redirect_to("sub-category.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>