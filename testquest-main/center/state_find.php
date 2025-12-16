<?php
include('include/configure.php');
$languages = get_languages();
$country_id=$_GET['country_id'];
$query_state=mysqli_query($con,"select * from zone where country_id='".$country_id."' and status=1");
?>



<select name="state"  class="validate[required]">	
	<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE');?></option>
	<?php
	while($res_state=mysqli_fetch_array($query_state))
	{
		?>
		<option value="<?php echo $res_state['zone_id'];?>"><?php echo $res_state['name']; ?></option>
		<?php
	}
	?>
</select>
