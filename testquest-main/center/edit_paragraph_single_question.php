<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
$option_1='';
$option_2='';
$option_3='';
$option_4='';
$option_5='';
$option_6='';
$Answer_1='';
$Answer_2='';
$Answer_3='';
$Answer_4='';
$Answer_5='';
$Answer_6='';


if (isset($_POST['submit']) and $_POST['subjects_id']!=""  and $_POST['question_id']!="") 
{ 
	
	$subjects_id= decrypt_string($_POST['subjects_id']);
	$question_id= decrypt_string($_POST['question_id']);
	$total_questions=$_POST['total_questions'];

	$query_update_question=mysqli_query($con,"update question set difficulty_level='".$_POST['difficulty_level']."',total_questions='".$_POST['total_questions']."', total_options='".$_POST['total_options']."' where question_id='".$question_id."' and subjects_id='".$subjects_id."'");
	
	$query_question_description_delete=mysqli_query($con,"delete from question_description where question_id='".$question_id."'");

	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_question_description = mysqli_query($con,"INSERT INTO question_description (question_id, subjects_id, languages_id, main_question) VALUES('".$question_id."','".$subjects_id."','".$languages[$i]['id']."','".$_POST['question'][$languages[$i]['id']]."')"); 
	}

		
	$query_question_audio_video_paragraph_delete=mysqli_query($con,"delete from question_audio_video_paragraph where question_id='".$question_id."'");

	for ($k = 1, $r = $total_questions; $k <= $r; $k++) 
	{
		for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
		{
			$sub_questins="question_".$k;
			$hint="hint_".$k;
			$explanation="explanation_".$k;
			$marks="marks_".$k;	


			for ($o = 1, $p = $_POST['total_options']; $o <= $p; $o++) 
			{
				if($o ==1)
				{
					$option_11='option_'.$k.'_'.$o;
					$option_1 = isset($_POST[$option_11][$languages[$i]['id']])? $_POST[$option_11][$languages[$i]['id']]: false;
				}
				if($o ==2)
				{
					$option_22='option_'.$k.'_'.$o;
					$option_2 = isset($_POST[$option_22][$languages[$i]['id']])? $_POST[$option_22][$languages[$i]['id']]: false;	
				}
				if($o ==3)
				{
					$option_33='option_'.$k.'_'.$o;
					$option_3 = isset($_POST[$option_33][$languages[$i]['id']])? $_POST[$option_33][$languages[$i]['id']]: false;	
				}
				if($o ==4)
				{
					$option_44='option_'.$k.'_'.$o;
					$option_4 = isset($_POST[$option_44][$languages[$i]['id']])? $_POST[$option_44][$languages[$i]['id']]: false;	
				}
				if($o ==5)
				{
					$option_55='option_'.$k.'_'.$o;
					$option_5 = isset($_POST[$option_55][$languages[$i]['id']])? $_POST[$option_55][$languages[$i]['id']]: false;	
				}
				if($o ==6)
				{
					$option_66='option_'.$k.'_'.$o;
					$option_6 = isset($_POST[$option_66][$languages[$i]['id']])? $_POST[$option_66][$languages[$i]['id']]: false;	
				}
				
				
			}
			if($_POST['answer_type']=='101')
				{
					//$answer_11='Answer_'.$k.'_'.$o;
					$answer_11='Answer_'.$k;
					if(!empty($_POST[$answer_11]))
					{					
						$correct_answer = isset($_POST[$answer_11])? $_POST[$answer_11]: false;
					}
				}
			if($_POST['answer_type']=='101')
			{
				$query_question_description = mysqli_query($con,"INSERT INTO question_audio_video_paragraph (question_id,subjects_id, languages_id, sub_question_id, sub_question, hint, explanation, options_1, options_2, options_3, options_4, options_5, options_6, Marks, correct_answer) VALUES('".$question_id."','".$subjects_id."', '".$languages[$i]['id']."','".$k."', '".$_POST[$sub_questins][$languages[$i]['id']]."', '".$_POST[$hint][$languages[$i]['id']]."', '".$_POST[$explanation][$languages[$i]['id']]."',	'".$option_1."', '".$option_2."', '".$option_3."', '".$option_4."', '".$option_5."', '".$option_6."', '".$_POST[$marks]."','".$correct_answer."')");
			}
		}
	}
	if($query_question_description)
	{
		$message_success .= constant('TI_QUESTION_EDIT_MESSAGE');			
	}
	else
	{
		$error .=  constant('TI_QUESTION_EDIT_MYSQL_ERROR');
	}

}
if(!empty($_GET['question_id']) and !empty($_GET['subjects_id']))
{
	 $question_id= decrypt_string($_GET['question_id']);
	 $subjects_id= decrypt_string($_GET['subjects_id']);

	$query_question=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question where question_id='".$question_id."' and  subjects_id='".$subjects_id."'"));

	$query_question_audio_video_paragrap_answer=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."'"));	
}
else
{	
	redirect_to('subject.php');
}

	
?>

<script language="javascript" type="text/javascript">

function getXMLHTTP() { 
		var xmlhttp=false;	
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}
		 	
		return xmlhttp;
    }
	function getAnswertype(total_questions) {		
		
		var strURL="answer-type.php?total_questions="+total_questions;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('answertypediv').innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}
	function getOptions(total_questions,answer_type,question_id) {		
		
		var strURL="paragraph_totla_options_single.php?total_questions="+total_questions+"&answer_type="+answer_type+"&question_id="+question_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subcategorydiv').innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}
	
	function getsubject(total_questions,answer_type,total_options,question_id,sizeoflanguages,lang_id) {
		var language_id = lang_id.toString().split(""); 
		var strURL="paragraph_total_question_options_single.php?total_questions="+total_questions+"&answer_type="+answer_type+"&total_options="+total_options+"&question_id="+question_id;

		var AddOne=1;
		var TotalQuestions=Number(total_questions)+Number(AddOne);
		var TotalOptions=Number(total_options)+Number(AddOne);	
		var SizeOfLanguage=sizeoflanguages;

		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subjectdiv').innerHTML=req.responseText;	
						for (j = 1, r = TotalQuestions; j < r; j++) 
						{
							for (i = 0, n = SizeOfLanguage; i < n; i++) 
							{		

								CKEDITOR.replace("question_"+j+"["+language_id[i]+"]");

								CKEDITOR.replace("hint_"+j+"["+language_id[i]+"]");

								CKEDITOR.replace("explanation_"+j+"["+language_id[i]+"]");
								 CKEDITOR.config.allowedContent = true;
								
							}							
						}
						for (p = 1, k = TotalQuestions; p < k; p++) 
						{
							for (q = 1, m = TotalOptions; q < m; q++) 
							{
								for (t = 0, d = SizeOfLanguage; t < d; t++) 
								{ 
									CKEDITOR.replace("option_"+p+"_"+q+"["+language_id[t]+"]");
									 CKEDITOR.config.allowedContent = true;
								
								}
							}
							
						}
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}	
			
			req.open("GET", strURL, true);
			req.send(null);
		}
				
	}
</script>









<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"> <i class="icon-question-sign"></i><?php echo constant('TI_MAIN_HEADING_VIEWQUESTION');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING2_VIEWQUESTION').constant('TI_SUB_HEADING3_VIEWQUESTION_TYPE_4');?></a>
					</li>
					
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">
				<div class="tab-pane active" id="add" style="padding: 5px">
				  <?php include("message.php");?> 	
				  <form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">	
				<div class="padded">  
					<div class="control-group">
						<label class="control-label"></label>
						<div class="controls">
							<div class="box closable-chat-box">
								<div class="box-content padded"></div>									
							</div>
						</div>
					</div>					 
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS_PARAGRAPH');?></label>
						<div class="controls">
						<?php
							echo get_question_for_edit($question_id);
						?>
						</div>
					</div>	
				</div>				
		
				
				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></label>
						<div class="controls">
							<select name="difficulty_level">								
								<option value="Easy" <?php if($query_question['difficulty_level']=='Easy'){echo 'selected="selected"';}?>><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_EASY');?></option>
								<option value="Medium" <?php if($query_question['difficulty_level']=='Medium'){echo 'selected="selected"';}?>><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM');?></option>
								<option value="Hard" <?php if($query_question['difficulty_level']=='Hard'){echo 'selected="selected"';}?>><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_HARD');?></option>
							</select>
						</div>
					</div>
				</div>		
				
			

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_TOTAL_QUESTIONS');?></label>
						<div class="controls">
								<select name="total_questions" onChange="getOptions(this.value,101,<?php echo $question_id;?>)">
									<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_QUESTIONS');?></option>
									<option value="1" <?php if($query_question['total_questions']=='1'){echo 'selected="selected"';}?>>1</option>
									<option value="2" <?php if($query_question['total_questions']=='2'){echo 'selected="selected"';}?>>2</option>
									<option value="3" <?php if($query_question['total_questions']=='3'){echo 'selected="selected"';}?>>3</option>
									<option value="4" <?php if($query_question['total_questions']=='4'){echo 'selected="selected"';}?>>4</option>
									<option value="5" <?php if($query_question['total_questions']=='5'){echo 'selected="selected"';}?>>5</option>
									<option value="6" <?php if($query_question['total_questions']=='6'){echo 'selected="selected"';}?>>6</option>
									<option value="7" <?php if($query_question['total_questions']=='7'){echo 'selected="selected"';}?>>7</option>
									<option value="8" <?php if($query_question['total_questions']=='8'){echo 'selected="selected"';}?>>8</option>
									<option value="9" <?php if($query_question['total_questions']=='9'){echo 'selected="selected"';}?>>9</option>
									<option value="10" <?php if($query_question['total_questions']=='10'){echo 'selected="selected"';}?>>10</option>
									
								</select>
						</div>
					</div>
				</div>	

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_ANSWER_TYPE');?></label>
						<div class="controls">
							<select name="answer_type">
							<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE');?></option>
							<option value="101" <?php if($query_question['answer_type']=='101'){echo 'selected="selected"';}?>><?php echo constant('TI_DROPDOWN_SINGLE_SELECTION_RADIO_BUTTON_TYPE');?></option>				
							</select>
						</div>
					</div>
				</div>		

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_TOTAL_OPTIONS');?></label>
						<div class="controls" id="subcategorydiv">
							<select name="total_options" onChange="getsubject(<?php echo $query_question['total_questions'];?>,<?php echo $query_question['answer_type'];?>,this.value,<?php echo $question_id;?>)">
							<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_OPTIONS');?></option>
							<option value="1" <?php if($query_question['total_options']=='1'){echo 'selected="selected"';}?>>1</option>
							<option value="2" <?php if($query_question['total_options']=='2'){echo 'selected="selected"';}?>>2</option>
							<option value="3" <?php if($query_question['total_options']=='3'){echo 'selected="selected"';}?>>3</option>
							<option value="4" <?php if($query_question['total_options']=='4'){echo 'selected="selected"';}?>>4</option>
							<option value="5" <?php if($query_question['total_options']=='5'){echo 'selected="selected"';}?>>5</option>
							<option value="6" <?php if($query_question['total_options']=='6'){echo 'selected="selected"';}?>>6</option>
							</select>
							
						</div>
					</div>
				</div>			

			
				<div class="padded" id="subjectdiv">                   
					
						 <!-- <div id="subjectdiv"></div> -->
<?php
 $total_questions=$query_question['total_questions'];
 $total_options=$query_question['total_options'];
if($query_question['answer_type']=='101')//Radio Button Type
{
	
	for ($j = 1, $r = $total_questions; $j <= $r; $j++) 
	{

	?>
		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
		<tr>
		<td>
		<?php 
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
			{
				$query_question_audio_video_paragraph_question=mysqli_fetch_array(mysqli_query($con,"SELECT sub_question FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));

			?>
				
				<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>&nbsp;<?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
				<div class="chat-message-box">

				<textarea rows="5" cols="50" name="question_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>"><?php echo $query_question_audio_video_paragraph_question['sub_question'];?></textarea>



				<script>
				CKEDITOR.replace( "question_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]");
				 CKEDITOR.config.allowedContent = true;
				</script> 

				</div>		
					
				
			<?php														 
			}
			?>
		</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{
							$query_question_audio_video_paragraph_hint=mysqli_fetch_array(mysqli_query($con,"SELECT hint FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));	
						?>
						<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>&nbsp;<?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="hint_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>"><?php echo $query_question_audio_video_paragraph_hint['hint'];?></textarea>
							<script>
							CKEDITOR.replace( "hint_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]");
						 CKEDITOR.config.allowedContent = true;
							</script> 
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{
							$query_question_audio_video_paragraph_explanation=mysqli_fetch_array(mysqli_query($con,"SELECT explanation FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));	
						?>
							<span style="font-weight:500;"><?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>&nbsp;<?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="explanation_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>"><?php echo $query_question_audio_video_paragraph_explanation['explanation'];?></textarea>
							<script>
							CKEDITOR.replace( "explanation_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]");
						 CKEDITOR.config.allowedContent = true;
							</script> 
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q <= $m; $q++) 
				{				
					$query_question_audio_video_paragrap_answer=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."' and sub_question_id='".$j."'"));	
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center"><input type="radio" name="Answer_<?php echo $j;?>" value="<?php echo $q;?>"<?php if($query_question_audio_video_paragrap_answer['correct_answer']==$q){echo 'checked="checked"';}?> ></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
						$query_question_audio_video_paragrap_options=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$languages[$i]['id']."' and sub_question_id='".$j."'"));
						$options='options_'.$q;
				?>
				
					<td>
							<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?><i class="icon-long-arrow-right"></i><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
							<div class="chat-message-box">
							<textarea rows="5" cols="50" name="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"><?php echo $query_question_audio_video_paragrap_options[$options];?></textarea>

							<script>
							CKEDITOR.replace( "option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]");
							 CKEDITOR.config.allowedContent = true;
							</script> 			
						
					</td>
				
				<?php 
					}
						?>
							</tr>
							
							</table><!-- second end -->
						<?php
				}?>
			
		</td>
		</tr>
		<tr>
		<td>
			<?php 
		$query_question_audio_video_paragrap_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$question_id."' and languages_id='".$_SESSION['center_languages_id']."'  and sub_question_id='".$j."'"));		
		?>
		<input type="text" class="validate[required,custom[integer]]" name="marks_<?php echo $j;?>" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>" value="<?php echo $query_question_audio_video_paragrap_marks['Marks']?>"/>
		</td>
		</tr>
	</table>
	</div>
					</div>
		<br><br>
	
	
	
	
	
<?php }

}


if($query_question['answer_type']=='102')//Check Box Button Type
{
	for ($j = 1, $r = $total_questions; $j < $r; $j++) 
	{
	?>
		<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?></label>
		<div class="controls">

		<table class="QuestionTableGenerator"><!-- fitst start -->
		<tr>
		<td>
		<?php 
			for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
			{
			?>
				
				<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
				<div class="chat-message-box">

				<textarea rows="5" cols="50" name="question_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION').$j;?>"></textarea>
				</div>		
					
				
			<?php														 
			}
			?>
		</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="hint_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_HINT').$j;?>"></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
			<td>
				<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
							<textarea  name="explanation_<?php echo $j;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_EXPLANATION').$j;?>"></textarea>
							
						</div>
								
							
							<?php														 
						}
						?>
			</td>
		</tr>
		<tr>
		<td>
			
			<?php
				for ($q = 1, $m = $total_options; $q < $m; $q++) 
				{
				?>
					<table><!-- second start -->
					<tr>
					<td style="text-align:center"><input type="checkbox" name="Answer_<?php echo $j;?>_<?php echo $q;?>" value="<?php echo $q;?>"></td>
				<?php
					for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
					{
	
				?>
				
					<td>
						<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS').$j;?><i class="icon-long-arrow-right"></i><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION').$q;?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name']?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
						<div class="chat-message-box">
						<textarea rows="5" cols="50" name="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" class="validate[required]" id="option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION').$q;?>"><?php echo $query_question_audio_video_paragrap_options[$options];?></textarea>

						<script>
						CKEDITOR.replace( "option_<?php echo $j;?>_<?php echo $q;?>[<?php echo $languages[$i]['id'];?>]");
						 CKEDITOR.config.allowedContent = true;
						</script> 
						
					</td>
				
				<?php 
					}
						?>
							</tr>
							
							</table><!-- second end -->
						<?php
				}?>
			
		</td>
		</tr>
		<tr>
		<td>
		 <input type="text" class="validate[required,custom[integer]]" name="marks_<?php echo $j;?>" maxlength="2"  placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_SETMARKS');?>"/>
		</td>
		</tr>
	</table>
	</div>
					</div>
		<br><br>
	
	
	
	
	
<?php }

}
 ?>
						
				</div>
				
				

				<div class="padded">                   
					<div class="control-group" id="total_options_show">
						
					</div>
				</div>	

				<div class="form-actions">
					<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_VIEWQUESTION_EDIT_QUESTION');?></button>
					<input type="hidden" value="Add Question" name="submit">
					<input type="hidden" value="<?php echo $_REQUEST['subjects_id'];?>" name="subjects_id">
					<input type="hidden" value="<?php echo $_REQUEST['question_id'];?>" name="question_id">
					
				</div>
                 </form>                
                </div>                
			</div>
		
            
		</div>
	</div>
</div>
  </div>       
<?php include("copyright.php");?>           
</div>
</div>
</body> 
</html>