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
$choose_subjec_id_by_user="";
if (isset($_POST['submit'])) 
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
	else
	{
		$subject_choose="";
	}

//print_r($_POST);exit;

	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;
	$subcategories_id = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: false;
	$subject_id = isset($_POST['subject_id'])? $_POST['subject_id']: false;
	$exam_date = isset($_POST['exam_date'])? $_POST['exam_date']: false;
	$exam_duration = isset($_POST['exam_duration'])? $_POST['exam_duration']: false;
	$passing_percentage = isset($_POST['passing_percentage'])? $_POST['passing_percentage']: false;
	$re_exam_day = isset($_POST['re_exam_day'])? $_POST['re_exam_day']: 0;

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
		$error .= constant('TI_MESSAGE_EXAM_EXAM_ERROR_ALLREADY_EXIT') ;
	}
	else
	{
		if($exam_date!="")
		{			
			$exam_date_create=date_convert($exam_date);
		}


		 $query_insert_main_exam = "INSERT INTO main_exam (category_id,subcategories_id,subject_choose,subject_id,exam_date,exam_duration,passing_percentage,re_exam_day,neg_mark_status, negative_marks,result_show_on_mail,after_exam_show_result, exam_status, sale_exam_without_packages_status, exam_price) VALUES('".$category_id."','".$subcategories_id."','".$subject_choose."','".$subject_id."','".$exam_date_create."','".$exam_duration."','".$passing_percentage."','".$re_exam_day."','".$neg_mark_status."','".$negative_marks."','".$result_show_on_mail."','".$after_exam_show_result."',1, '".$sale_exam_without_packages_status."','".$exam_price."')";

		$result_exam=mysqli_query($con,$query_insert_main_exam);

		$lastinsert_id=mysqli_insert_id($con);

if($lastinsert_id>0)
{
		for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_insert_exam = mysqli_query($con,"INSERT INTO main_exam_description (exam_id, languages_id, exam_name, terms_condition) VALUES('".$lastinsert_id."','".$languages[$i]['id']."','".mysqli_real_escape_string($con,$_POST['exam_name'][$languages[$i]['id']])."','".mysqli_real_escape_string($con,$_POST['terms_condition'][$languages[$i]['id']])."')");     
		}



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
					
					$query_insert_main_exam = mysqli_query($con,"INSERT INTO main_exam_tab (exam_id,exam_tab_subject_id,tab_questions_id) VALUES('".$lastinsert_id."','".$subject_choose_id."','".$Question_choose_id_in_subject."')");
					
				}
			}
			
		}


	$query_select_main_exam=mysqli_fetch_array(mysqli_query($con,"Select subject_choose from main_exam where exam_id='".$lastinsert_id."'"));
	$subject_explode=explode(',',$query_select_main_exam['subject_choose']);
	$count_subjcht_id=count($subject_explode);
	$question_ids_for_exam="";


	for($t=0; $t<$count_subjcht_id; $t++)
	{
		$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from main_exam_tab where exam_id='".$lastinsert_id."' and exam_tab_subject_id='".$subject_explode[$t]."'"));
		$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';

	}

	$tab_questions_id=substr($question_ids_for_exam,0,-1);
	$queestion_explode_1=explode(',',$tab_questions_id);
	$all_question_ids=array_unique($queestion_explode_1);
	
	$count_queestin_ids=count($all_question_ids);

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

			$main_exam_to_question= mysqli_query($con,"insert into main_exam_to_question (exam_id, question_id, subjects_id, sub_question_id, total_options, correct_answer, Marks, answer_type, difficulty_leve, question_type ) values('".$lastinsert_id."', '".$all_question_ids[$JJ]."', '".$subjects_id."', '".$sub_question_no."','".$query_exam_info['total_options']."','".$query_question_audio_video_paragraph_result['correct_answer']."','".$query_question_audio_video_paragraph_result['Marks']."','".$query_exam_info['answer_type']."','".$query_exam_info['difficulty_level']."','".$query_exam_info['question_type']."')");

		}
		$sub_question_no="";		
		
	}

	//print_R($_POST);
}
		
		if($result_exam)
		{
			$message_success .=constant('TI_MESSAGE_EXAM_SUCCESSFULLY') ;;
		}
		else
		{
			$error .= constant('TI_MESSAGE_EXAM_ERROR') ;
		}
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
					<h3 class="title">
					<i class="icon-braille"></i>
					<?php echo constant('TI_MAIN_HEADING_EXAM');?> </h3>
				</div>
			</div>
		</div>
	</div>
    <div class="container-fluid padded">
		<div class="box">
			<div class="box-header">  
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_EXAM');?></a>
					</li>
					<li>
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_EXAM');?>	</a> 
					</li>
				</ul>        
			</div>
			<div class="box-content padded">
				<div class="tab-content">          
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                			<thead>
								<tr>	
									<th><div><?php echo constant('TI_TABLE_HEADING_EXAM_EXAM_NAME') ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_EXAM_CATEGORY_NAME') ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_EXAM_SUBCATEGORY_NAME') ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_EXAM_SUBJECT_NAME') ?></div></th>
									
									<th><div><?php echo constant('TI_TABLE_HEADING_EXAM_DATE') ?></div></th>

									<th><div><?php echo constant('TI_TABLE_HEADING_EXAM_PRICE');?></div></th>			 
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
							</thead>
							<tbody>
							<?php 
							$query=mysqli_query($con,"SELECT main_exam.exam_id, main_exam.sale_exam_without_packages_status, main_exam.exam_price, main_exam.category_id,	main_exam.subcategories_id,	main_exam.subject_choose, main_exam.exam_date, main_exam.exam_status, main_exam_description.exam_name, main_exam_description.terms_condition,	main_exam_description.languages_id 	FROM main_exam INNER join main_exam_description ON main_exam.exam_id = main_exam_description.exam_id where languages_id='".$_SESSION['admin_languages_id']."'");

							$i=0;
							while($row=mysqli_fetch_array($query))
							{ 

								$query_category_name=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$row['category_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$query_subcategory_name=mysqli_fetch_array(mysqli_query($con,"select * from subcategories_description where subcategories_id='".$row['subcategories_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$query_subject_name=mysqli_fetch_array(mysqli_query($con,"select * from subjects_description where subjects_id='".$row['subject_choose']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$exam_date= $row['exam_date'];
								if($exam_date!="")
								{
									$date_explode=explode("-",$exam_date);									
									$date_month=$date_explode[1];
									$date_year=$date_explode[0];
									$date_day=$date_explode[2];
									$exam_date_format=$date_day.'-'.$date_month.'-'.$date_year;
								}
								$i++;										
							?>
								<tr>	
								<td><?php echo $row['exam_name'];?> </td>
								<td><?php echo $query_category_name['categories_name'];?></td>
								<td><?php echo $query_subcategory_name['subcategories_name'];?> </td>
								<td><?php echo $query_subject_name['subject_name'];?> </td>
								
								<td><?php echo $exam_date_format;?> </td>
								
								<td>
								<?php
								if($row['sale_exam_without_packages_status']==1)
								{
									echo floatval($row['exam_price']);

								}
								else
								{
									echo 'For Packages';
								}
								?>
								</td>

								
								 <td align="center">

									<?php
									if($row['exam_status']==1)
									{?>

									<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('objective-exam-status.php?eid=<?php echo encrypt_string($row['exam_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
								<?php }
									else
									{?>
										
									<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('objective-exam-status.php?eid=<?php echo encrypt_string($row['exam_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
								<?php }?>
									<a data-toggle="modal" href="objective-exam-edit.php?eid=<?php echo encrypt_string($row['exam_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>


									<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('objective-exam-delete.php?eid=<?php echo encrypt_string($row['exam_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>

								
									<a data-toggle="modal" href="objective-exam-question-view.php?eid=<?php echo encrypt_string($row['exam_id']);?>"  class="btn btn-blue btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_VIEW_QUESTION');?>"><i class="fas fa-binoculars"></i><i class="fas fa-question"></i></a>  
								</td>
								</tr>
							<?php } ?>	                              
							</tbody>
						</table>
					</div>  
					<div class="tab-pane box" id="add" style="padding: 5px">
						<div class="box-content">
							<?php include("message.php");?>
                			<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">					
								<div class="padded">       
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_CATEGORY_NAME');?></label>
										<div class="controls">
											<select name="category_id" onChange="getState(this.value)" class="validate[required]">
											<option value="" ><?php echo constant('TI_DROPDOWN_EXAM_CATEGORY_NAME');?></option>  
												<?php
												$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['admin_languages_id']."' and categories_status=1");


												while($result_category=mysqli_fetch_array($query))
												{
												?>
												<option value="<?php echo $result_category['categories_id'];?>"><?php echo $result_category['categories_name'];?></option>
												
												<?php }?>
											</select>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUB_CATEGORY_NAME');?></label>
										 <div class="controls" id="subcategorydiv">
											<select name="subcategory_id" class="validate[required]" >	
												<option value=""><?php echo constant('TI_DROPDOWN_EXAM_SELECT_CATEGORY_FIRST');?></option>			
											</select>
										</div>
									</div>
								</div>
								<div class="padded">                   
									<div class="control-group">
										<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUBJECT_NAME');?></label>
										 <div class="controls" id="subjectdiv">									
												<?php echo constant('TI_DROPDOWN_EXAM_SELECT_SUB_CATEGORY_FIRST');?>    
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

										?>
										<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>">
										
										<input type="text" class="validate[required]" name="exam_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_EXAMNAME');?>"/><br/><br/>
														
										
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
                                 
								    <input type="text" name="exam_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_LABEL_EXAM_EXAM_DATE_FROM');?>"/>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_EXAM_DURATION');?></label>
                                <div class="controls">
                                   <input type="text"  name="exam_duration" class="validate[required,custom[integer]]"  placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_EXAM_DURATION');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_PASSING_PERCENTAGE');?></label>
                                <div class="controls">
                                   <input type="text"  name="passing_percentage" class="validate[required,custom[integer]]" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_PASSING_PERCENTAGE');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RE_EXAM_DAY');?></label>
                                <div class="controls">
                                   <input type="text"  name="re_exam_day" class="validate[required,custom[integer]]" maxlength="3" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_RE_EXAM_DAY');?>"/><?php echo constant('TI_INFORMATION_EXAM_RE_EXAM_DAY_NOTICE');?>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_NEGATIVE_MARKING');?></label>
                                <div class="controls">
                                <input type="checkbox" name="neg_mark_status"  value="1" onclick="showMe('div1', this)" />
								</div>
                            </div>
                        </div>
						
						<div  id="div1" style="display:none">
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_EXAM_NEGATIVE_MARKS');?></label>
									<div class="controls">
										<input type="text"  name="negative_marks" class="validate[required,custom[number]]" id="pr_departuretime_airlines" placeholder="<?php echo constant('TI_LABEL_EXAM_NEGATIVE_MARKS');?>"/>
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

								?>
								<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
									<div class="box closable-chat-box">
										<div class="box-content">
											<div class="chat-message-box">
												<textarea  name="terms_condition[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TERMS_CONDITION');?>"></textarea>
												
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
								<input type="checkbox" name="sale_exam_without_packages_status"  value="1" onclick="showMe('div2', this)" />
								</div>
							</div>
						</div>

						<div  id="div2" style="display:none">
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_EXAM_TAB_SALE_SINGLE_EXAM_PRICE');?></label>
									<div class="controls">
									<input type="text" name="exam_price" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_SALE_SINGLE_EXAM_PRICE');?>"/>
									
									</div>
								</div>
							</div>
						</div>








						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RESULT_ONMAIL');?></label>
                                <div class="controls">
                                <input type="checkbox" name="result_show_on_mail"  value="1" />
								</div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RESULT_DISPLAY_AFTER_EXAM');?></label>
                                <div class="controls">
                                <input type="checkbox" name="after_exam_show_result"  value="1" />
								</div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EXAM_CREATE_EXAM');?></button>
							<input type="hidden" value="Add new exam" name="submit">
                        </div>
                    </form>                
                </div>                
			</div>
			<!----CREATION FORM ENDS--->
            
		</div>
	</div>
</div>    
</div>       
    <?php include("copyright.php");?>        
	</div>
	</div>




</body>

<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CLOSE');?></button>
    </div>
</div>


<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
     
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>






<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_EXAM_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL ACTIVE STATUS CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_CATEGORY_DELETE');?></div>
    <div class="modal-footer">
    	<a href="#" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="#" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>





<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-form-popup" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question_popoup" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question-popup"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>
<script>
function modal_question_form_popup(param1,param2 ) 
{
	
	document.getElementById('modal-body-question-popup').innerHTML = 
		'<iframe id="frame1" src="viewquestionpopup.php?subjects_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question_popoup').innerHTML = param1.replace("_"," ");
}

function modal_questions_paper(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="question_add.php?e_id='+param2+'&g_id='+param3+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}

function modal_status_active(param1)
{	
	document.getElementById('active_link').href = param1;
}

function modal_status_deactive(param1)
{	
	document.getElementById('deactive_link').href = param1;
}

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_question_profile(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="viewquestion.php?q_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}

</script>
</html>