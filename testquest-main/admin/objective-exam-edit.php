<?php
include('include/configure.php');
if(!in_array("6.2", $explode_permistion))//100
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
$record_question_id="";
$record_question_ids="";
$subid="";
$show_hide_div="";
$subject_ids="";
$choose_subjec_id_by_user="";
if(isset($_POST['submit']) && $_POST['exam_id']!="")
{	
	
	if(!empty($_POST['subject_id']))
	{
		$explode_subject_id=explode(",",$_POST['subject_id']);
		$count_subject_id=count($explode_subject_id);
		for($i=0; $i<$count_subject_id;$i++)
		{
			$subject_id_Po='subject_choose_'.$explode_subject_id[$i];
			if(isset($_POST[$subject_id_Po]) and $_POST[$subject_id_Po]==$explode_subject_id[$i])
			{
				$question_id_Po='show_question_tab_'.$explode_subject_id[$i];
				$subject_choose_id=$_POST[$subject_id_Po];
				$Question_choose_id_in_subject=$_POST[$question_id_Po];				
				$choose_subjec_id_by_user.=$subject_choose_id.',';
			}
		}
		$subject_choose=substr($choose_subjec_id_by_user,0,-1);
	}

	$exam_id= decrypt_string($_POST['exam_id']);
	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;
	$subcategories_id = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: false;
	$subject_id = isset($_POST['subject_id'])? $_POST['subject_id']: false;
	$exam_date = isset($_POST['exam_date'])? $_POST['exam_date']: false;
	$exam_duration = isset($_POST['exam_duration'])? $_POST['exam_duration']: false;
	$passing_percentage = isset($_POST['passing_percentage'])? $_POST['passing_percentage']: false;
	$re_exam_day = isset($_POST['re_exam_day'])? $_POST['re_exam_day']: '0';
	$neg_mark_status = isset($_POST['neg_mark_status'])? $_POST['neg_mark_status']: '0';
	$negative_marks = isset($_POST['negative_marks'])? $_POST['negative_marks']: '0';
	$result_show_on_mail = isset($_POST['result_show_on_mail'])? $_POST['result_show_on_mail']: '0';
	$after_exam_show_result = isset($_POST['after_exam_show_result'])? $_POST['after_exam_show_result']: '0';	
	
	$sale_exam_without_packages_status = isset($_POST['sale_exam_without_packages_status'])? $_POST['sale_exam_without_packages_status']: '0';

	if($sale_exam_without_packages_status==1)
	{
		$exam_price = isset($_POST['exam_price'])? $_POST['exam_price']: '0.00';
	}
	else
	{
		$exam_price = '0.00';
	}
	$query_select_main_exam=mysqli_query($con,"SELECT * FROM main_exam_description where exam_name='".$_POST['exam_name'][$_SESSION['admin_languages_id']]."' and languages_id='".$_SESSION['admin_languages_id']."'");
	
	if(mysqli_num_rows($query_select_main_exam)>0)
	{		
		
		if($exam_date!="")
		{

			$exam_date_create=date_convert($exam_date);
		}	
		else
		{
			$exam_date_create='';
		}
		$query_insert_exam = "update main_exam set category_id='".$category_id."', subcategories_id='".$subcategories_id."', subject_choose='".$subject_choose."', subject_id='".$subject_id."', exam_date='".$exam_date_create."', exam_duration='".$exam_duration."', passing_percentage='".$passing_percentage."', re_exam_day='".$re_exam_day."', neg_mark_status='".$neg_mark_status."',	negative_marks='".$negative_marks."', result_show_on_mail='".$result_show_on_mail."', after_exam_show_result='".$after_exam_show_result."',sale_exam_without_packages_status='".$sale_exam_without_packages_status."', exam_price='".$exam_price."' where exam_id='".$exam_id."'";

		$result_exam=mysqli_query($con,$query_insert_exam);
		for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_update_main_exam_description = mysqli_query($con,"UPDATE main_exam_description SET terms_condition='".mysqli_real_escape_string($con,$_POST['terms_condition'][$languages[$i]['id']])."'  where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'");     
		}

		

		if(!empty($_POST['subject_id']))
		{
			$query_delete_main_exam_tab=mysqli_query($con,"delete from main_exam_tab where exam_id='".$exam_id."'");
			$explode_subject_id=explode(",",$_POST['subject_id']);
			$count_subject_id=count($explode_subject_id);
			for($i=0; $i<$count_subject_id;$i++)
			{
				$subject_id_Po='subject_choose_'.$explode_subject_id[$i];
				if(isset($_POST[$subject_id_Po]) and $_POST[$subject_id_Po]==$explode_subject_id[$i])
				{
					$question_id_Po='show_question_tab_'.$explode_subject_id[$i];
					$subject_choose_id=$_POST[$subject_id_Po];
					$Question_choose_id_in_subject=$_POST[$question_id_Po];	
					
					$query_insert_main_exam = mysqli_query($con,"INSERT INTO main_exam_tab (exam_id,exam_tab_subject_id,tab_questions_id) VALUES('".$exam_id."','".$subject_choose_id."','".$Question_choose_id_in_subject."')");
					
				}
			}
			
		}
		$query_select_main_exam=mysqli_fetch_array(mysqli_query($con,"Select subject_choose from main_exam where exam_id='".$exam_id."'"));
		$subject_explode=explode(',',$query_select_main_exam['subject_choose']);
		$count_subjcht_id=count($subject_explode);
		$question_ids_for_exam="";
		for($t=0; $t<$count_subjcht_id; $t++)
		{
			$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from main_exam_tab where exam_id='".$exam_id."' and exam_tab_subject_id='".$subject_explode[$t]."'"));
			$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';
		}

		
		$tab_questions_id=substr($question_ids_for_exam,0,-1);
		$queestion_explode_1=explode(',',$tab_questions_id);
		$all_question_ids=array_unique($queestion_explode_1);		
		$count_queestin_ids=count($all_question_ids);

		$query_delete_main_exam_to_question=mysqli_query($con,"delete from main_exam_to_question where exam_id='".$exam_id."'");
		
		for($JJ=0;$JJ<$count_queestin_ids;$JJ++)
		{
			$query_exam_info=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question where question_id='".$all_question_ids[$JJ]."'"));		
			$quextion_count=$query_exam_info['total_questions'];
			$subjects_id=$query_exam_info['subjects_id'];
			for($RR=1; $RR<=$quextion_count;$RR++)
			{
				if($quextion_count>1)
				{
					$sub_question_no=$RR;
				}
				else
				{
					$sub_question_no=0;

				}	
			
				$query_question_audio_video_paragraph_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$all_question_ids[$JJ]."' and sub_question_id='".$sub_question_no."' and  languages_id='".$_SESSION['admin_languages_id']."'"));

				$main_exam_to_question= mysqli_query($con,"insert into main_exam_to_question (exam_id, question_id, subjects_id, sub_question_id, total_options, correct_answer, Marks, answer_type,difficulty_leve, question_type) values('".$exam_id."', '".$all_question_ids[$JJ]."', '".$subjects_id."', '".$sub_question_no."','".$query_exam_info['total_options']."','".$query_question_audio_video_paragraph_result['correct_answer']."','".$query_question_audio_video_paragraph_result['Marks']."','".$query_exam_info['answer_type']."', '".$query_exam_info['difficulty_level']."', '".$query_exam_info['question_type']."')");

			}
			$sub_question_no="";
		}



		if($result_exam)
		{
			$message_success .=constant('TI_MESSAGE_EXAM_EDIT_SUCCESS_MESSAGE') ;;
		}
		else
		{
			$error .= constant('TI_MESSAGE_EXAM_EDIT_ERROR') ;
		}	
	}
	else
	{
	    $exam_date= $_POST['exam_date'];
		if($exam_date!="")
		{			
			$exam_date_from=date_convert($exam_date);
		}
		else
		{
			$exam_date_from='';
		}
				
		$query_insert_exam = "update main_exam set category_id='".$category_id."', subcategories_id='".$subcategories_id."', subject_choose='".$subject_choose."', subject_id='".$subject_id."', exam_date='".$exam_date_from."', exam_duration='".$exam_duration."', passing_percentage='".$passing_percentage."', re_exam_day='".$re_exam_day."', neg_mark_status='".$neg_mark_status."',	negative_marks='".$negative_marks."', result_show_on_mail='".$result_show_on_mail."' where exam_id='".$exam_id."'";

		$result_exam=mysqli_query($con,$query_insert_exam);	
		for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_update_main_exam_description = mysqli_query($con,"UPDATE main_exam_description SET exam_name='".mysqli_real_escape_string($con,$_POST['exam_name'][$languages[$i]['id']])."', terms_condition='".mysqli_real_escape_string($con,$_POST['terms_condition'][$languages[$i]['id']])."'  where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'"); 
			
			
		}
		if(!empty($_POST['subject_id']))
		{
			$query_delete_main_exam_tab=mysqli_query($con,"delete from main_exam_tab where exam_id='".$exam_id."'");
			$explode_subject_id=explode(",",$_POST['subject_id']);
			$count_subject_id=count($explode_subject_id);
			for($i=0; $i<$count_subject_id;$i++)
			{
				$subject_id_Po='subject_choose_'.$explode_subject_id[$i];
				if(isset($_POST[$subject_id_Po]) and $_POST[$subject_id_Po]==$explode_subject_id[$i])
				{
					$question_id_Po='show_question_tab_'.$explode_subject_id[$i];
					$subject_choose_id=$_POST[$subject_id_Po];
					$Question_choose_id_in_subject=$_POST[$question_id_Po];	
					
					$query_insert_main_exam = mysqli_query($con,"INSERT INTO main_exam_tab (exam_id,exam_tab_subject_id,tab_questions_id) VALUES('".$exam_id."','".$subject_choose_id."','".$Question_choose_id_in_subject."')");
					
				}
			}
			
		}
		$query_select_main_exam=mysqli_fetch_array(mysqli_query($con,"Select subject_choose from main_exam where exam_id='".$exam_id."'"));
		$subject_explode=explode(',',$query_select_main_exam['subject_choose']);
		$count_subjcht_id=count($subject_explode);
		$question_ids_for_exam="";
		for($t=0; $t<$count_subjcht_id; $t++)
		{
			$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from main_exam_tab where exam_id='".$exam_id."' and exam_tab_subject_id='".$subject_explode[$t]."'"));
			$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';
		}

		
		$tab_questions_id=substr($question_ids_for_exam,0,-1);
		$queestion_explode_1=explode(',',$tab_questions_id);
		$all_question_ids=array_unique($queestion_explode_1);		
		$count_queestin_ids=count($all_question_ids);

		$query_delete_main_exam_to_question=mysqli_query($con,"delete from main_exam_to_question where exam_id='".$exam_id."'");
		for($JJ=0;$JJ<$count_queestin_ids;$JJ++)
		{
			$query_exam_info=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question where question_id='".$all_question_ids[$JJ]."'"));		
			$quextion_count=$query_exam_info['total_questions'];
			$subjects_id=$query_exam_info['subjects_id'];
			for($RR=1; $RR<=$quextion_count;$RR++)
			{
				if($quextion_count>1)
				{
					$sub_question_no=$RR;
				}
				else
				{
					$sub_question_no=0;

				}	
			
				$query_question_audio_video_paragraph_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$all_question_ids[$JJ]."' and sub_question_id='".$sub_question_no."' and  languages_id='".$_SESSION['admin_languages_id']."'"));

				$main_exam_to_question= mysqli_query($con,"insert into main_exam_to_question (exam_id, question_id, subjects_id, sub_question_id, total_options, correct_answer, Marks, answer_type, difficulty_leve, question_type) values('".$exam_id."', '".$all_question_ids[$JJ]."', '".$subjects_id."', '".$sub_question_no."','".$query_exam_info['total_options']."','".$query_question_audio_video_paragraph_result['correct_answer']."','".$query_question_audio_video_paragraph_result['Marks']."','".$query_exam_info['answer_type']."', '".$query_exam_info['difficulty_level']."', '".$query_exam_info['question_type']."')");

			}
			$sub_question_no="";
		}

		if($result_exam)
		{
			$message_success .=constant('TI_MESSAGE_EXAM_EDIT_SUCCESS_MESSAGE') ;;
		}
		else
		{
			$error .= constant('TI_MESSAGE_EXAM_EDIT_ERROR') ;
		}
	}	
}
if(!empty($_GET['eid']))
{
	$exam_id= decrypt_string($_GET['eid']);
	$query_main_exam_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam where exam_id='".$exam_id."'"));	
	if(!empty($query_main_exam_result['exam_date']))
	{
		$exam_date=date_convert_fech_calender($query_main_exam_result['exam_date']);		
	}
	else
	{
		$exam_date='';
	}
	if(!empty($query_main_exam_result['subject_choose']))
	{
		$subject_choose_explode=explode(",",$query_main_exam_result['subject_choose']);		
	}
	else
	{
		$subject_choose_explode='';
	}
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
	
	function getState(category_id) {		
		
		var strURL="sub-category-find.php?category_id="+category_id;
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
	function getsubject(category_id,subcategory_id) {		
		var strURL="subject-find.php?category_id="+category_id+"&subcategory_id="+subcategory_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subjectdiv').innerHTML=req.responseText;						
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
<script type="text/javascript"> 
	<!-- 
	function showMe (it, box) { 
	  var vis = (box.checked) ? "block" : "none"; 
	  document.getElementById(it).style.display = vis;
	} 
	//--> 
</script>

<script type="text/javascript"> 
	<!-- 
	function showMe_check (it, box) { 
	  var vis = (box.checked) ? "block" : "none"; 
	  document.getElementById(it).style.display = vis;
	} 
	//--> 
</script>
<script type="text/JavaScript">

<!--
function show(id)
{
     if (document.getElementById(id).style.display == 'none')
     {
          document.getElementById(id).style.display = '';
     }
}
//-->

<!--
function hide(id)
{
          document.getElementById(id).style.display = 'none';

}
//-->
</script>
<script language="JavaScript">
	function MM_openBrWindow(theURL,winName,features2) { 
		var sw=screen.width;
		var sh=screen.height;
		window.open(theURL,winName,'scrollbars=yes,width='+sw+',height='+sh+'').focus();
	}
</script>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-braille"></i><?php echo constant('TI_MAIN_HEADING_EXAM');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_EXAM');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form method="post" action="<?php $PHP_SELF ?>" class="form-horizontal validatable" enctype="multipart/form-data">
									<div class="padded">       
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_CATEGORY_NAME');?></label>
										<div class="controls">
											<select name="category_id" onChange="getState(this.value)">
											<option><?php echo constant('TI_DROPDOWN_EXAM_CATEGORY_NAME');?></option>  
												<?php
												$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['admin_languages_id']."' and categories_status=1");


												while($result_category=mysqli_fetch_array($query))
												{
												?>
												<option value="<?php echo $result_category['categories_id'];?>" <?php if($result_category['categories_id']==$query_main_exam_result['category_id']){echo 'selected="selected"';}?>><?php echo $result_category['categories_name'];?></option>
												
												<?php }?>
											</select>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUB_CATEGORY_NAME');?></label>
										 <div class="controls" id="subcategorydiv">
											<select name="subcategories_id" class="chzn-select">
											<?php
											$query_subcategory=mysqli_query($con,"SELECT subcategories.subcategories_id, subcategories.subcategories_status, subcategories.subjects_id, subcategories.categories_id, subcategories_description.subcategories_name, subcategories_description.languages_id FROM subcategories INNER join subcategories_description ON subcategories.subcategories_id = subcategories_description.subcategories_id where languages_id='".$_SESSION['admin_languages_id']."' and subcategories_status=1");
											?>
											<option ><?php echo constant('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY');?></option>
											<?php while($row=mysqli_fetch_array($query_subcategory)) { ?>
											<option value="<?php echo $row['subcategories_id']?>" <?php if($row['subcategories_id']==$query_main_exam_result['subcategories_id']){echo 'selected="selected"';}?>><?php echo $row['subcategories_name'];?></option>
											<?php } ?>		
											</select>
										</div>
									</div>
								</div>
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUBJECT_NAME');?></label>
			 <div class="controls" id="subjectdiv">	
			 <?php
				$query_sub_cat="SELECT * FROM subcategories WHERE categories_id=".$query_main_exam_result['category_id']." AND subcategories_id=".$query_main_exam_result['subcategories_id']." AND subcategories_status=1";
				$result_subcat=mysqli_query($con,$query_sub_cat);	
				while($row_subcat=mysqli_fetch_array($result_subcat))
				{ 
					if($row_subcat['subjects_id']!="")
					{	
						$subject_id_explode=explode(",",$row_subcat['subjects_id']);
						
						$subject_id_length=count($subject_id_explode);
						for($j=0;$j<$subject_id_length;$j++)
						{
							$query_subject=mysqli_fetch_array(mysqli_query($con, "SELECT * from subjects_description where languages_id='".$_SESSION['admin_languages_id']."' and subjects_id ='".$subject_id_explode[$j]."'"));

							$query_question_count=mysqli_fetch_array(mysqli_query($con,"select sum( total_questions ) as totalquestion from question where subjects_id='".$subject_id_explode[$j]."'"));


							$subjects_id= $query_subject['subjects_id'];

							$query_question_audio_video_paragraph=mysqli_query($con, "SELECT question_id from question_audio_video_paragraph where languages_id='".$_SESSION['admin_languages_id']."' and subjects_id ='".$subject_id_explode[$j]."'");			

							$query_question_id=mysqli_query($con, "SELECT question_id from question where subjects_id ='".$subject_id_explode[$j]."' and question_status=1 and approval=0");
							while($result_question_id=mysqli_fetch_array($query_question_id))
							{			 
								$record_question_id.=$result_question_id['question_id'].',';
							}

							if(!empty($record_question_id))
							{
								$record_question_ids=substr($record_question_id,0,-1);
							}
							else
							{
								$record_question_ids=0;
							}
							// use for show and hide div	
							for($k=0; $k<$subject_id_length;$k++)
							{
								if($subject_id_explode[$k]==$subject_id_explode[$j])
								{
									$show_hide_div.= "show('".$subject_id_explode[$j]."');";
								}
								else
								{
									$show_hide_div.= "hide('".$subject_id_explode[$k]."');";
								}
							}

							
							?>
							<div class="control-group">
								<label class="control-label">
								
			
								
								<input type="checkbox" name="subject_choose_<?php echo $subject_id_explode[$j];?>" onclick="showMe('<?php echo $subject_id_explode[$j];?>', this)" value="<?php echo $subject_id_explode[$j];?>" <?php if(in_array($subject_id_explode[$j],$subject_choose_explode)){echo 'checked="checked"';}?>>&nbsp;&nbsp;<?php echo $query_subject['subject_name'];?><?php if($query_question_count['totalquestion']!=""){?>
						<?php	echo "(".$query_question_count['totalquestion'].")";
						
						}?>									
							
								</label>
								<div class="controls" id="<?php echo $subject_id_explode[$j];?>" <?php 										
								
								$query_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_tab where exam_id='".$exam_id."' and exam_tab_subject_id='".$subject_id_explode[$j]."'"));
								
								if(in_array($subject_id_explode[$j],$subject_choose_explode)){echo "";}else{echo 'style="display: none"';}?>>	
								
									<?php if(in_array($subject_id_explode[$j],$subject_choose_explode)){?>
									<span class="span3">

									<input type="text" name="show_question_tab_<?php echo $subject_id_explode[$j];?>" class="validate[required]" value="<?php echo $query_main_exam_tab['tab_questions_id'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TAB_QUESTION_IDS');?>" id="txtSel_<?php echo $subject_id_explode[$j];?>">
									<a href="objective-questions-view-as-subject.php?sid=<?php echo encrypt_string($subject_id_explode[$j]);?>" target="_new"><?php echo constant('TI_INFORMATION_VIEW');?><?php echo $query_subject['subject_name'];?> <?php echo constant('TI_INFORMATION_QUESTION');?></a>	
									<br/><?php echo constant('TI_INFORMATION_EXAM_QUESTION_IDS');?>

									</span>		
									<?php }else{?>
									<span class="span3">
									<input type="text" name="show_question_tab_<?php echo $subject_id_explode[$j];?>" class="validate[required]" value="<?php echo $record_question_ids;?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TAB_QUESTION_IDS');?>" id="txtSel_<?php echo $subject_id_explode[$j];?>">
									<a href="objective-questions-view-as-subject.php?sid=<?php echo encrypt_string($subject_id_explode[$j]);?>" target="_new"><?php echo constant('TI_INFORMATION_VIEW');?><?php echo $query_subject['subject_name'];?> <?php echo constant('TI_INFORMATION_QUESTION');?></a>
									<br/><?php echo constant('TI_INFORMATION_EXAM_QUESTION_IDS');?>
									</span>	
									<?php }?>
									



									<span class="span_2">
									<input name="btnSelect" class="btn btn-gray" type="button" id="btnSelect" value="<?php echo constant('TI_BUTTON_MAIN_EXAM_OPEN_POPOUP');?>" 
									onClick="javascript:MM_openBrWindow('objective-questions-view-in-popup.php?sid=<?php echo encrypt_string($subject_id_explode[$j]);?>','Question', 'scrollbars=yes,width=350,height=210')" title="<?php echo constant('TI_BUTTON_MAIN_EXAM_OPEN_POPOUP');?>">
									</span>




									</div>
							</div>
						<?php
						$subject_ids.=$query_subject['subjects_id'].',';
						$show_hide_div="";
						$record_question_ids="";
						$record_question_id="";
						}
					}
					if($subject_ids!="")
					{
						$subid=substr($subject_ids,0,-1);
					}
				}
				?>
				<input type="hidden" value="<?php echo $subid;?>" name="subject_id">
			</div>
		</div>
	</div>


						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_EXAMNAME');?></label>
                                <div class="controls">
                                    
									<?php
										for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
										{
											if(!empty($_GET['eid']))
											{
												$exam_id=decrypt_string($_GET['eid']);
												$query_result_exam_name=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'"));

											}
										?>
										<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">
										
										<input type="text" class="validate[required]" name="exam_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_EXAMNAME');?>" value="<?php echo $query_result_exam_name['exam_name']?>"/><br/><br/>
														
										
											<?php														 
										}
										?>
                                </div>
                            </div>
                        </div>

						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_EXAM_DATE_FROM');?></label>
                                <div class="controls">
                                   <!--  <input type="text" name="exam_date"  class="validate[required] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_EXAM_DATE_FROM');?>"/> -->
								    <input type="text" name="exam_date"  class="validate[required,custom[dateFormat]] datepicker" value="<?php echo $exam_date;?>"/>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_EXAM_DURATION');?></label>
                                <div class="controls">
                                   <input type="text"  name="exam_duration" class="validate[required,custom[integer]]"  placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_EXAM_DURATION');?>" value="<?php echo $query_main_exam_result['exam_duration'];?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_PASSING_PERCENTAGE');?></label>
                                <div class="controls">
                                   <input type="text"  name="passing_percentage" class="validate[required,custom[integer]]" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_PASSING_PERCENTAGE');?>" value="<?php echo $query_main_exam_result['passing_percentage'];?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RE_EXAM_DAY');?></label>
                                <div class="controls">
                                   <input type="text"  name="re_exam_day" class="validate[required,custom[integer]]" maxlength="3" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_RE_EXAM_DAY');?>" value="<?php echo $query_main_exam_result['re_exam_day'];?>"/><?php echo constant('TI_INFORMATION_EXAM_RE_EXAM_DAY_NOTICE');?>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_NEGATIVE_MARKING');?></label>
                                <div class="controls">
                                <input type="checkbox" name="neg_mark_status"  value="1" onclick="showMe('div1', this)" <?php if($query_main_exam_result['neg_mark_status']==1){echo 'checked="checked"';}?>/>
								</div>
                            </div>
                        </div>
						
						<div  id="div1" <?php if($query_main_exam_result['neg_mark_status']==1){}else{echo 'style="display:none"';}?>>
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_EXAM_NEGATIVE_MARKS');?></label>
									<div class="controls">
										<input type="text"  name="negative_marks" class="validate[required,custom[number]]" id="pr_departuretime_airlines" value="<?php echo $query_main_exam_result['negative_marks'];?>"/>
									</div>
								</div>
							</div>
						</div>

					

						<div class="padded">   
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_TERMS_CONDITION');?></label>
                                <div class="controls">
								<?php

								for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
								{
									if(!empty($_GET['eid']))
									{
										$exam_id=decrypt_string($_GET['eid']);
										$query_result_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'"));
									}

								?>
								<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
									<div class="box closable-chat-box">
										<div class="box-content">
											<div class="chat-message-box">
												<textarea  name="terms_condition[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TERMS_CONDITION');?>"><?php echo $query_result_exam['terms_condition'];?></textarea>
												
											</div>
										</div>
									</div>
								<?php														 
								}
								?>

                                </div>
                            </div>
						</div>
						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_EXAM_TAB_SALE_SINGLE_EXAM');?></label>
								<div class="controls">
								<input type="checkbox" name="sale_exam_without_packages_status"  value="1" onclick="showMe('div2', this)" <?php if($query_main_exam_result['sale_exam_without_packages_status']==1){echo 'checked="checked"';}?>/>
								</div>
							</div>
						</div>

						<div  id="div2" <?php if($query_main_exam_result['sale_exam_without_packages_status']==1){}else{echo 'style="display:none"';}?>>
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_EXAM_TAB_SALE_SINGLE_EXAM_PRICE');?></label>
									<div class="controls">
									<input type="text" name="exam_price" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_SALE_SINGLE_EXAM_PRICE');?>" value="<?php echo $query_main_exam_result['exam_price']?>"/>
									</div>
								</div>
							</div>
						</div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RESULT_ONMAIL');?></label>
                                <div class="controls">
                                <input type="checkbox" name="result_show_on_mail"  value="1" <?php if($query_main_exam_result['result_show_on_mail']==1){echo 'checked="checked"';}?>/>
								</div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RESULT_DISPLAY_AFTER_EXAM');?></label>
                                <div class="controls">
                                <input type="checkbox" name="after_exam_show_result"  value="1" <?php if($query_main_exam_result['after_exam_show_result']==1){echo 'checked="checked"';}?>/>
								</div>
                            </div>
                        </div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EXAM_CREATE_EXAM_EDIT');?></button>
								<input type="hidden" value="Edit_exam" name="submit">
								<input type="hidden" value="<?php echo $_GET['eid'];?>" name="exam_id">
								<a href="objective-exam.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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