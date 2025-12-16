<?php
include('include/configure.php');
$languages = get_languages();
$total_questions=$_GET['total_questions'];
?>


<select name="answer_type" onChange="getOptions(<?php echo $total_questions;?>,this.value)">						<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE');?></option>
	<option value="101"><?php echo constant('TI_DROPDOWN_SINGLE_SELECTION_RADIO_BUTTON_TYPE');?></option>
	<option value="102"><?php echo constant('TI_DROPDOWN_MULTI_SELECTION_CHECK_BOX_BUTTON_TYPE');?></option>
	
</select>
