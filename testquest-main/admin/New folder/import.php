<?php
ini_set ( 'memory_limit', '256M' );
include('include/configure.php');
//error_reporting(E_ALL ^ E_NOTICE);
require_once 'excel_reader2.php';

$filename=$_GET['import'];
$directory="import/".$filename;
$data = new Spreadsheet_Excel_Reader($directory);

	$category_rows = $data->rowcount(0);

for ($i=2; $i<=$category_rows; $i++)
{	
	$c_id = $data->val($i, 1, 0);	
	$category_name = $data->val($i, 2, 0);
	$category_status = $data->val($i, 3, 0);

	if($c_id=="")
	{
		$query_category  = "INSERT INTO category (category_name,category_status) VALUES ('$category_name', '$category_status')";
		mysqli_query($con,$query_category);
	}
	else
	{
		$query_category  = "update category set category_name='$category_name',category_status='$category_status' where c_id='$c_id'";
		mysqli_query($con,$query_category);
	}
}



$subcategory_rows = $data->rowcount(1);
for ($j=2; $j<=$subcategory_rows; $j++)
{
	
	$s_c_id = $data->val($j, 1, 1);	
	$category_id = $data->val($j, 2, 1);
	$subcategory_name = $data->val($j, 3, 1);	
	$subcategory_status = $data->val($j, 4, 1);


	if($s_c_id=="")
	{
		$query_subcategory  = "INSERT INTO subcategory (category_id,subcategory_name,subcategory_status) VALUES ('$category_id', '$subcategory_name', '$subcategory_status')";
		mysqli_query($con,$query_subcategory);
	}
	else
	{
		$query_subcategory= "update subcategory set category_id='$category_id',subcategory_name='$subcategory_name',subcategory_status='$subcategory_status' where s_c_id='$s_c_id'";
		mysqli_query($con,$query_subcategory);
	}
}


$subject_rows = $data->rowcount(2);
for ($k=2; $k<=$subject_rows; $k++)
{
	
	$s_id = $data->val($k, 1, 2);
	$category_id = $data->val($k, 2, 2);
	$subcategory_id = $data->val($k, 3, 2);
	$subject_name = $data->val($k, 4, 2);
	$subject_status = $data->val($k, 5, 2);

	if($s_id=="")
	{
		$query_subject  = "INSERT INTO subject (category_id,subcategory_id,subject_name,subject_status) VALUES ('$category_id', '$subcategory_id', '$subject_name','$subject_status')";
		mysqli_query($con,$query_subject);
	}
	else
	{
		$query_subject= "update subject set category_id='$category_id',subcategory_id='$subcategory_id',subject_name='$subject_name',subject_status='$subject_status' where s_id='$s_id'";
		mysqli_query($con,$query_subject);
	}
}


############ QUESTION ############
$question_rows = $data->rowcount(3);
for ($l=2; $l<=$question_rows; $l++)
{
	
	$q_id = $data->val($l, 1, 3);
	$s_id = $data->val($l, 2, 3);
	$c_id = $data->val($l, 3, 3);
	$s_c_id = $data->val($l, 4, 3);
	$question = $data->val($l, 5, 3);
	$typeofquestion = $data->val($l, 6, 3);
	$option_a = $data->val($l, 7, 3);
	$option_b = $data->val($l, 8, 3);
	$option_c = $data->val($l, 9, 3);
	$option_d = $data->val($l, 10, 3);
	$correct_ans = $data->val($l, 11, 3);
	$question_status = $data->val($l, 12, 3);
	$marks = $data->val($l, 13, 3);

	if($q_id=="")
	{
		$query_question = "INSERT INTO question (s_id,c_id,s_c_id,question,typeofquestion,option_a,option_b,option_c,option_d,correct_ans,question_status,marks) VALUES ('$s_id', '$c_id', '$s_c_id','$question','$typeofquestion', '$option_a', '$option_b','$option_c','$option_d', '$correct_ans', '$question_status', '$marks')";
		mysqli_query($con,$query_question);
	}
	else
	{
		$query_question = "update question set s_id='$s_id',c_id='$c_id',s_c_id='$s_c_id',question='$question',typeofquestion='$typeofquestion',option_a='$option_a',option_b='$option_b',option_c='$option_c',option_d='$option_d',correct_ans='$correct_ans',question_status='$question_status',marks='$marks' where q_id='$q_id'";
		mysqli_query($con,$query_question);
	}
	
	
}

redirect_to("import_table.php");


?>