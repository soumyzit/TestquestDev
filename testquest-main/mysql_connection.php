<?php
function dbconnect()
{ 
	global $con;

	// Start Valid PHP Version?
	$minPHPVersion = '7.3';
	if (phpversion() < $minPHPVersion)
	{
		die("Your PHP version must be {$minPHPVersion} or higher to run Ti Online exam script. Current version: " . phpversion());
	}
	unset($minPHPVersion);
	//End  Valid PHP Version?

	// $SERVER_SERVER = "localhost";//your host name
	// $SERVER_USER = "u495732689_user_testquest";//Your database username
	// $SERVER_PASSWORD = "5pW^2iMFq;P0";//your database passwo
	// $DATABASE_NAME = "u495732689_testquest";//your database name

	// For Local Development
	$SERVER_SERVER = "localhost";//your host name
	$SERVER_USER = "root";//Your database username
	$SERVER_PASSWORD = "";//your database passwo
	$DATABASE_NAME = "testquest";//your database name

	$con = mysqli_connect($SERVER_SERVER,$SERVER_USER,$SERVER_PASSWORD, $DATABASE_NAME);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		exit;
	}	
}

dbconnect();
?>