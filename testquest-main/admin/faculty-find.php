<?php
include('include/configure.php');
$languages = get_languages();
$faculty_id=intval($_GET['faculty_id']);

$query_faculty_subject_name=mysqli_query($con,"select * from faculty  where faculty_subject_name LIKE '%".$faculty_id."%'") ;
$numrows=mysqli_num_rows($query_faculty_subject_name);
if($numrows>0)
{
?>
	<select name="faculty_id" >
	<option ><?php echo constant('TI_DROPDOWN_EXAM_SELECT_FACULTY_NAME');?></option>
	<?php
	while($result_faculty=mysqli_fetch_array($query_faculty_subject_name))
	{?>

	<option value="<?php echo $result_faculty['faculty_id']?>"><?php echo $result_faculty['faculty_name'];?></option>
	<?php
	}
	?>
	</select>
<?php 
}
else
{
	echo constant("TI_ERROR_MESSAGE_FACULTY_NAME");
}
?>