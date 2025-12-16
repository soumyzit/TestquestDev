<?php
include('include/configure.php');
$languages = get_languages();
$sizeoflanguages=sizeof($languages);
$total_questions=$_GET['total_questions'];
$answer_type=$_GET['answer_type'];
$question_id=$_GET['question_id'];
$lan_id='';

for ($t = 0, $d = sizeof($languages); $t < $d; $t++) 
{ 	
	$lan_id .= $languages[$t]['id'];
}
$lang_id=$lan_id;

?>

<select name="total_options" onChange="getsubject(<?php echo $total_questions;?>,<?php echo $answer_type;?>,this.value,<?php echo $question_id;?>,<?php echo $sizeoflanguages;?>,<?php echo $lang_id;?>)">
	<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_OPTIONS');?></option>
	<option value="1">1</option>
	<option value="2">2</option>
	<option value="3">3</option>
	<option value="4">4</option>
	<option value="5">5</option>
	<option value="6">6</option>								
	
</select>