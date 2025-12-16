<?php
include('include/configure.php');
if(!in_array("4.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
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
$error='';


if (isset($_POST['submit']) and $_POST['subjects_id']!="") 
{ 	
	
	$subjects_id= decrypt_string($_POST['subjects_id']);
	$total_questions=$_POST['total_questions'];
	$difficulty_level = isset($_POST['difficulty_level'])? $_POST['difficulty_level']: false;
	$total_questions = isset($_POST['total_questions'])? $_POST['total_questions']: false;
	$answer_type = isset($_POST['answer_type'])? $_POST['answer_type']: false;
	$total_options = isset($_POST['total_options'])? $_POST['total_options']: false;

	$query_insert_question = mysqli_query($con,"INSERT INTO question (subjects_id, difficulty_level, total_questions, answer_type, question_type, total_options, question_status,center_id,create_by,approval) VALUES('".$subjects_id."', '".$difficulty_level."', '".$total_questions."', '".$answer_type."','503', '".$total_options."','1',0,0,0)");

	$lastinsert_id=mysqli_insert_id($con);	
	$random_digit=rand(0000,9999);
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{			
		$file_name='question_'.$languages[$i]['id'];
		$img_dir="../audio/";
		$audiofilename=$random_digit.$_FILES[$file_name]['name'];
		$originalImage=$img_dir.$audiofilename;
		$fileupload=move_uploaded_file ($_FILES[$file_name]['tmp_name'],$originalImage);


		$query_question_description = mysqli_query($con,"INSERT INTO question_description (question_id, subjects_id, languages_id, main_question) VALUES('".$lastinsert_id."','".$subjects_id."','".$languages[$i]['id']."','".$audiofilename."')");
	}
		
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
				
				if($_POST['answer_type']=='101')
				{
					$answer_11='Answer_'.$k;
					if(!empty($_POST[$answer_11]))
					{					
						$correct_answer = isset($_POST[$answer_11])? $_POST[$answer_11]: false;
					}
					else
					{
						$correct_answer = '';
					}
				}
				if($_POST['answer_type']=='102')
				{
					if($o ==1)
					{
						
						$Answer_11='Answer_'.$k.'_'.$o;
						$Answer_1 = isset($_POST[$Answer_11])? $_POST[$Answer_11]: false;
					}

					if($o ==2)
					{
						$Answer_22='Answer_'.$k.'_'.$o;
						$Answer_2 = isset($_POST[$Answer_22])? $_POST[$Answer_22]: false;	
					}
					if($o ==3)
					{
						$Answer_33='Answer_'.$k.'_'.$o;
						$Answer_3 = isset($_POST[$Answer_33])? $_POST[$Answer_33]: false;	
					}
					if($o ==4)
					{
						$Answer_44='Answer_'.$k.'_'.$o;
						$Answer_4 = isset($_POST[$Answer_44])? $_POST[$Answer_44]: false;	
					}
					if($o ==5)
					{
						$Answer_55='Answer_'.$k.'_'.$o;
						$Answer_5 = isset($_POST[$Answer_55])? $_POST[$Answer_55]: false;	
					}
					if($o ==6)
					{
						$Answer_66='Answer_'.$k.'_'.$o;
						$Answer_6 = isset($_POST[$Answer_66])? $_POST[$Answer_66]: false;	
					}
				}
			}
			
			if($_POST['answer_type']=='101')
			{
				$query_question_description = mysqli_query($con,"INSERT INTO question_audio_video_paragraph (question_id, subjects_id, languages_id, sub_question_id, sub_question, hint, explanation, options_1, options_2, options_3, options_4, options_5, options_6, Marks, correct_answer) VALUES('".$lastinsert_id."', '".$subjects_id."', '".$languages[$i]['id']."','".$k."', '".$_POST[$sub_questins][$languages[$i]['id']]."', '".$_POST[$hint][$languages[$i]['id']]."', '".$_POST[$explanation][$languages[$i]['id']]."',	'".$option_1."', '".$option_2."', '".$option_3."', '".$option_4."', '".$option_5."', '".$option_6."', '".$_POST[$marks]."','".$correct_answer."')");
			}
			if($_POST['answer_type']=='102')
			{
				$correct_answer=$Answer_1.','.$Answer_2.','.$Answer_3.','.$Answer_4.','.$Answer_5.','.$Answer_6;

				$query_question_description = mysqli_query($con,"INSERT INTO question_audio_video_paragraph (question_id,subjects_id, languages_id, sub_question_id, sub_question, hint, explanation, options_1, options_2, options_3, options_4, options_5, options_6, Marks, correct_answer) VALUES('".$lastinsert_id."', '".$subjects_id."', '".$languages[$i]['id']."','".$k."', '".$_POST[$sub_questins][$languages[$i]['id']]."', '".$_POST[$hint][$languages[$i]['id']]."', '".$_POST[$explanation][$languages[$i]['id']]."', '".$option_1."', '".$option_2."', '".$option_3."', '".$option_4."', '".$option_5."', '".$option_6."', '".$_POST[$marks]."', '".$correct_answer."')");

			}		

		}
	}
	if($query_question_description)
	{
		$message_success .= constant('TI_QUESTION_ADD_MESSAGE');			
	}
	else
	{
		$error .=  constant('TI_QUESTION_ADD_MYSQL_ERROR');
	}

}
if(!empty($_GET['subjects_id']))
{
	$subjects_id= decrypt_string($_GET['subjects_id']);
}

	
?>
<script type="text/javascript"
  src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>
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
		
		var strURL="audio-answer-type.php?total_questions="+total_questions;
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
	function getOptions(total_questions,answer_type) {		
		
		var strURL="audio_paragraph_totla_options.php?total_questions="+total_questions+"&answer_type="+answer_type;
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
	
	function getsubject(total_questions,answer_type,total_options,sizeoflanguages,lang_id) {
		var language_id = lang_id.toString().split("");   
		var strURL="audio_paragraph_total_question_options.php?total_questions="+total_questions+"&answer_type="+answer_type+"&total_options="+total_options;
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
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING3_VIEWQUESTION').constant('TI_SUB_HEADING3_VIEWQUESTION_TYPE_7');?></a>
					</li>
					
				</ul>	
				<div style="float:right;margin-top:3px;margin-right:3px"><a href="objective-questions.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
		
				<div class="tab-pane active" id="add" style="padding: 5px">
				<?php include("message.php");?>
				  <form action="<?php $PHP_SELF ?>" method="post"  class="form-horizontal validatable" target="_top" enctype="multipart/form-data">	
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
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS');?></label>
						<div class="controls">

						
								<?php
						for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
						{

						?>
						<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/>
						<input type="file" accept="audio/*"  name="question_<?php echo $languages[$i]['id'];?>"><br/><br/>

					

						<?php														 
						}
						?>					

					
						</div>
					</div>	
				</div>
				
				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL');?></label>
						<div class="controls">
							<select name="difficulty_level">								
								<option value="Easy"><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_EASY');?></option>
								<option value="Medium"><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM');?></option>
								<option value="Hard"><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_HARD');?></option>
							</select>
						</div>
					</div>
				</div>		
				

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_TOTAL_QUESTIONS');?></label>
						<div class="controls">
								<select name="total_questions" onChange="getAnswertype(this.value)">
									<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_QUESTIONS');?></option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
									<option value="6">6</option>
									<option value="7">7</option>
									<option value="8">8</option>
									<option value="9">9</option>
									<option value="10">10</option>
									
								</select>
						</div>
					</div>
				</div>	

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_ANSWER_TYPE');?></label>
						<div class="controls" id="answertypediv">
							<select name="difficulty_level" >
							<option><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_QUESTIONS');?>	</option>							
							</select>
						</div>
					</div>
				</div>		

				<div class="padded">                   
					<div class="control-group">
						<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_TOTAL_OPTIONS');?></label>
										<div class="controls" id="subcategorydiv">
							 <select name="subcategory_id">										
								<option><?php echo constant('TI_DROPDOWN_VIEWQUESTION_ANSWER_TYPE');?></option>
								
							</select>
						</div>
					</div>
				</div>			

			
				<div class="padded">                   
					
						 <div id="subjectdiv"></div>
						
				</div>
				
				

				<div class="padded">                   
					<div class="control-group" id="total_options_show">
						
					</div>
				</div>

				<div class="form-actions">
					<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_VIEWQUESTION_ADD_QUESTION');?></button>
					<input type="hidden" value="Add Question" name="submit">					
					<input type="hidden" value="<?php echo $_REQUEST['sid'];?>" name="subjects_id">
					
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