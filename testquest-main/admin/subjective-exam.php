<?php
include('include/configure.php');
if(!in_array("6.1", $explode_permistion))//100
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
	$subject_choose = isset($_POST['subject_choose'])? $_POST['subject_choose']: false;
	$question_id_Po='show_question_tab_'.$subject_choose;
	$Question_choose_id_in_subject=$_POST[$question_id_Po];
	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;
	$subcategories_id = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: false;
	
	$exam_date = isset($_POST['exam_date'])? $_POST['exam_date']: false;
	$exam_duration = isset($_POST['exam_duration'])? $_POST['exam_duration']: false;
	$passing_percentage = isset($_POST['passing_percentage'])? $_POST['passing_percentage']: false;
	$re_exam_day = 0;
	$Show_result_date = isset($_POST['Show_result_date'])? $_POST['Show_result_date']: false;
	$faculty_id = isset($_POST['faculty_id'])? $_POST['faculty_id']: false;
	$exam_time = isset($_POST['exam_time'])? $_POST['exam_time']: false;

	if($exam_date!="")
	{

		$exam_date_create=date_convert($exam_date);
		
	}
	if($Show_result_date!="")
	{
		$display_result_date=date_convert($Show_result_date);
		
	}


	 $query_insert_descriptive_main_exam = "INSERT INTO descriptive_main_exam (category_id,subcategories_id,subject_choose,exam_date,exam_duration,passing_percentage,re_exam_day,exam_status,faculty_id,display_result_date,questions_id,exam_time) VALUES('".$category_id."','".$subcategories_id."','".$subject_choose."','".$exam_date_create."','".$exam_duration."','".$passing_percentage."','".$re_exam_day."',1,'".$faculty_id."','".$display_result_date."','".$Question_choose_id_in_subject."','".$exam_time."')";

	$result_exam=mysqli_query($con,$query_insert_descriptive_main_exam);	
	$lastinsert_id=mysqli_insert_id($con);

	if($result_exam)
	{
		for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_insert_exam = mysqli_query($con,"INSERT INTO descriptive_main_exam_description (exam_id, languages_id, exam_name, terms_condition) VALUES('".$lastinsert_id."','".$languages[$i]['id']."','".mysqli_real_escape_string($con,$_POST['exam_name'][$languages[$i]['id']])."','".mysqli_real_escape_string($con,$_POST['terms_condition'][$languages[$i]['id']])."')"); 

		}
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
		var strURL="descriptive_subject_find.php?category_id="+category_id+"&subcategory_id="+subcategory_id;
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


	function getfaculty(faculty_id) {		
		var strURL="faculty-find.php?faculty_id="+faculty_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('facultydiv').innerHTML=req.responseText;						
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
					<?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_EXAM');?> </h3>
				</div>
			</div>
		</div>
	</div>
    <div class="container-fluid padded">
		<div class="box">
<?php		
if(!empty($_GET['r']))
{?>

<script>
$(document).ready(function() {
function ask()
{
Growl.info({title:"Rank Calculate successfully",text:" "});
}
setTimeout(ask, 500);
});
</script>
<?php }?>
		
		
		

			<div class="box-header">  
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_SUBJECTIVE_EXAM');?></a>
					</li>
					<li>
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_SUBJECTIVE_EXAM');?>	</a> 
					</li>
				</ul>        
			</div>
			<div class="box-content padded">
				<div class="tab-content">          
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                			<thead>
								<tr>	
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_EXAM_NAME') ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_CATEGORY_NAME') ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_SUBCATEGORY_NAME') ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_SUBJECT_NAME') ?></div></th>									
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_DATE') ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_TIME'); ?></div></th>
								
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
							</thead>
							<tbody>
							<?php 
								$query=mysqli_query($con,"SELECT descriptive_main_exam.exam_id, descriptive_main_exam.exam_duration, descriptive_main_exam.exam_time, descriptive_main_exam.category_id,	descriptive_main_exam.subcategories_id,	descriptive_main_exam.subject_choose, descriptive_main_exam.exam_date, descriptive_main_exam.exam_status,descriptive_main_exam.faculty_id, descriptive_main_exam_description.exam_name, descriptive_main_exam_description.terms_condition,	descriptive_main_exam_description.languages_id 	FROM descriptive_main_exam INNER join descriptive_main_exam_description ON descriptive_main_exam.exam_id = descriptive_main_exam_description.exam_id where languages_id='".$_SESSION['admin_languages_id']."'");

							$i=0;
							while($row=mysqli_fetch_array($query))
							{ 

								$query_category_name=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$row['category_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$query_subcategory_name=mysqli_fetch_array(mysqli_query($con,"select * from subcategories_description where subcategories_id='".$row['subcategories_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

								$query_subject_name=mysqli_fetch_array(mysqli_query($con,"select * from subjects_description where subjects_id='".$row['subject_choose']."' and languages_id='".$_SESSION['admin_languages_id']."'"));
								$i++;										
							?>
								<tr>	
								<td><?php echo $row['exam_name'];?> </td>
								<td><?php echo $query_category_name['categories_name'];?></td>
								<td><?php echo $query_subcategory_name['subcategories_name'];?> </td>
								<td><?php echo $query_subject_name['subject_name'];?> </td>
								
								<td><?php echo date_convert_fech($row['exam_date']);?> </td>
								<td><?php echo $time_in_12_hour_format  = DATE("g:i a", STRTOTIME($row['exam_time'])).'-'.examendtime($row['exam_time'],$row['exam_duration']);?>
								
								
								
								
								</td>
								
								 <td align="center">
									<?php
									if($row['exam_status']==1)
									{?>

									<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('subjective-exam-status.php?eid=<?php echo encrypt_string($row['exam_id']);?>')"class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
								<?php }
									else
									{?>
										
									<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('subjective-exam-status.php?eid=<?php echo encrypt_string($row['exam_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
								<?php }?>	
									
									<a data-toggle="modal" href="subjective-exam-edit.php?eid=<?php echo encrypt_string($row['exam_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

									<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('subjective-exam-delete.php?eid=<?php echo encrypt_string($row['exam_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>

								
									<a data-toggle="modal" href="subjective-exam-question-view.php?eid=<?php echo encrypt_string($row['exam_id']);?>"  class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_VIEW_QUESTION');?>"><i class="fas fa-binoculars"></i><i class="fas fa-question"></i></a>
			 						

									<a data-toggle="modal" href="subjective-exam-rank.php?eid=<?php echo encrypt_string($row['exam_id']);?>"  class="btn btn-black btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_SUBJECTIVE_EXAM_CALCULATE_RANK');?>"><i class="fas fa-sort-numeric-up"></i></a>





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
										<label class="control-label"><?php echo constant('TI_LABEL_SUBJECTIVE_EXAM_FACULTY');?></label>
										 <div class="controls" id="facultydiv">	
										 <?php echo constant('TI_DROPDOWN_EXAM_SELECT_SUB_SUBJECT_FIRST');?>
												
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
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_EXAM_TIME');?></label>
                                <div class="controls">                                   
									<input type="text" name="exam_time" id="pr_departuretime_airlines" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TIME');?>"/>
									<script type="text/javascript">
									$(document).ready(function(){
									$('#pr_departuretime_airlines').timepicker({
									//hourGrid: 5,
									//minuteGrid: 10
									});
									});
									</script>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_RE_EXAM_DATE_FOR_RESULT');?></label>
                                <div class="controls">                                 
								    <input type="text" name="Show_result_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_RE_EXAM_DATE_FOR_RESULT');?>"/>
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
    	<a href="#" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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