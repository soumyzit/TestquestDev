<?php
include('include/configure.php');
if(!in_array("15.4", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['tid']))
{
	$our_team_id=decrypt_string($_GET['tid']);

	$stmt = $con->prepare("DELETE FROM our_team WHERE our_team_id = ?");
	$stmt->bind_param("i", $our_team_id);	

	if( $stmt->execute())
	{	
		$stmt->close();
		redirect_to("team.php");
	}
	else
	{
		echo mysqli_error($con);
	}
	
}
?>