<?php
include('include/configure.php');
if(!in_array("19", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
$languages = get_languages();
if(isset($_GET['ebid']))
{
	$ebook_id=decrypt_string($_GET['ebid']);
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{

		$query_select=mysqli_fetch_array(mysqli_query($con,"select * from ebook_description where ebook_id='".$ebook_id."' and languages_id='".$languages[$i]['id']."'"));
		
		if(file_exists("../images/book/cover/".$query_select['ebook_cove_image']))
		{		
			unlink("../images/book/cover/".$query_select['ebook_cove_image']);
		}
		if(file_exists("../images/book/pdf/".$query_select['ebook_PDF']))
		{
			unlink("../images/book/pdf/".$query_select['ebook_PDF']);
		}
	}
	$query=mysqli_query($con,"delete from ebook where ebook_id='$ebook_id'");
	$query_des=mysqli_query($con,"delete from ebook_description where ebook_id='$ebook_id'");
	if($query)
	{
		redirect_to("e-book.php");
	}
	else
	{
		mysqli_error($con);
	}
}
?>