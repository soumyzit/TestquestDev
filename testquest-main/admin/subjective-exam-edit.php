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
$record_question_id="";
$record_question_ids="";
$subid="";
$show_hide_div="";
$subject_ids="";
$choose_subjec_id_by_user="";

if(isset($_POST['submit']) && $_POST['exam_id']!="")
{	
	$exam_id = isset($_POST['exam_id'])? decrypt_string($_POST['exam_id']): false;

	$subject_choose = isset($_POST['subject_choose'])? $_POST['subject_choose']: false;
	$question_id_Po='show_question_tab_'.$subject_choose;
	//$Question_choose_id_in_subject=$_POST[$question_id_Po];

	$Question_choose_id_in_subject = isset($_POST[$question_id_Po])? $_POST[$question_id_Po]: false;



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

	 $query_updat_descriptive_main_exam = mysqli_query($con,"update descriptive_main_exam set category_id='".$category_id."', subcategories_id='".$subcategories_id."', subject_choose='".$subject_choose."', exam_date='".$exam_date_create."', exam_duration='".$exam_duration."', passing_percentage='".$passing_percentage."', re_exam_day='".$re_exam_day."', faculty_id='".$faculty_id."', exam_time='".$exam_time."',display_result_date='".$display_result_date."', questions_id='".$Question_choose_id_in_subject."' where exam_id='".$exam_id."'");

	for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
	{		
		$query_update_main_exam_description = mysqli_query($con,"UPDATE descriptive_main_exam_description SET terms_condition='".mysqli_real_escape_string($con,$_POST['terms_condition'][$languages[$i]['id']])."',  exam_name='".mysqli_real_escape_string($con,$_POST['exam_name'][$languages[$i]['id']])."'  where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'");   
	}
	

	if($query_updat_descriptive_main_exam)
	{
		$message_success .=constant('TI_MESSAGE_EXAM_EDIT_SUCCESS_MESSAGE') ;;
	}
	else
	{
		$error .= constant('TI_MESSAGE_EXAM_EDIT_ERROR') ;
	}

	




}
if(!empty($_GET['eid']))
{
	$exam_id= decrypt_string($_GET['eid']);
	$query_exam_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam where exam_id='".$exam_id."'"));	
	if($query_exam_result['exam_date']!="")
	{		
		$exam_date=date_convert_fech_calender($query_exam_result['exam_date']);
	}
	if($query_exam_result['display_result_date']!="")
	{
		$exam_display_date=date_convert_fech_calender($query_exam_result['display_result_date']);	
	}
	if($query_exam_result['subject_choose']!="")
	{
		$subject_choose_explode=explode(",",$query_exam_result['subject_choose']);//subject id
		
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
					<h3 class="title"><i class="icon-braille"></i><?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_EXAM');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_SUBJECTIVE_EXAM');?></a>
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
													<option value="<?php echo $result_category['categories_id'];?>" <?php if($result_category['categories_id']==$query_exam_result['category_id']){echo 'selected="selected"';}?>><?php echo $result_category['categories_name'];?></option>
												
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
											<option value="<?php echo $row['subcategories_id']?>" <?php if($row['subcategories_id']==$query_exam_result['subcategories_id']){echo 'selected="selected"';}?>><?php echo $row['subcategories_name'];?></option>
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
$result_subcat=mysqli_query($con,"SELECT * FROM subcategories WHERE categories_id=".$query_exam_result['category_id']." AND subcategories_id=".$query_exam_result['subcategories_id']." AND subcategories_status=1");	
while($row_subcat=mysqli_fetch_array($result_subcat))
{ 
	if($row_subcat['subjects_id']!="")
	{
		$subject_id_explode=explode(",",$row_subcat['subjects_id']);
		$subject_id_length=count($subject_id_explode);
		for($j=0;$j<$subject_id_length;$j++)
		{
			$query_subject=mysqli_fetch_array(mysqli_query($con, "SELECT * from subjects_description where languages_id='".$_SESSION['admin_languages_id']."' and subjects_id ='".$subject_id_explode[$j]."'"));		

			$query_question_count=mysqli_fetch_array(mysqli_query($con,"select count(1) from descriptive_question where subjects_id='".$subject_id_explode[$j]."'"));

			$query_question_id=mysqli_query($con, "SELECT question_id from descriptive_question where subjects_id ='".$subject_id_explode[$j]."' and question_status=1");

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
			
			?>
			<div class="control-group">
				<label class="control-label">			
					<input type="radio" name="subject_choose" onclick="getfaculty('<?php echo $subject_id_explode[$j];?>', this)" value="<?php echo $subject_id_explode[$j];?>" <?php if(in_array($subject_id_explode[$j],$subject_choose_explode)){echo 'checked="checked"';}?>>&nbsp;&nbsp;<?php echo $query_subject['subject_name'];?>
					
					<?php if($query_question_count[0]>0)
					{
						echo "(".$query_question_count[0].")";
					}
					else 
					{
						echo '(0)';
					}
					?>
				</label>
				<div class="controls"  id="<?php echo $subject_id_explode[$j];?>">	
					<span class="span3">
					<?php if(in_array($subject_id_explode[$j],$subject_choose_explode)){?>
						<input type="text" name="show_question_tab_<?php echo $subject_id_explode[$j];?>" class="validate[required]" value="<?php echo $query_exam_result['questions_id'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TAB_QUESTION_IDS');?>" id="txtSel_<?php echo $subject_id_explode[$j];?>">
					<?php } 
					else
					{?>
						<input type="text" name="show_question_tab_<?php echo $subject_id_explode[$j];?>" class="validate[required]" value="<?php echo $record_question_ids;?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TAB_QUESTION_IDS');?>" id="txtSel_<?php echo $subject_id_explode[$j];?>">
					<?php
					}
					?>
					</span>
					<span class="span_2">
					<input name="btnSelect" type="button" class="btn btn-gray" id="btnSelect" value="<?php echo constant('TI_BUTTON_MAIN_EXAM_OPEN_POPOUP');?>" 
					onClick="javascript:MM_openBrWindow('subjective-question-add-in-exam.php?sid=<?php echo encrypt_string($subject_id_explode[$j]);?>&id=txtSel_<?php echo encrypt_string($subject_id_explode[$j]);?>','Question', 'scrollbars=yes,width=350,height=210')" title="<?php echo constant('TI_BUTTON_MAIN_EXAM_OPEN_POPOUP');?>">
					</span>
				</div>
			</div>


		<?php
			$record_question_ids="";
			$record_question_id="";
		}
	}
}
?>
											
										</div>
									</div>
								</div>


<div class="padded">                   
	<div class="control-group">
		<label class="control-label"><?php echo constant('TI_LABEL_SUBJECTIVE_EXAM_FACULTY');?></label>
		 <div class="controls" id="facultydiv">	
<?php		
		
$faculty_id=$query_exam_result['faculty_id'];
$subject_choose=$query_exam_result['subject_choose'];

$query_faculty_subject_name=mysqli_query($con,"select * from faculty  where faculty_subject_name LIKE '%".$subject_choose."%'") ;
$numrows=mysqli_num_rows($query_faculty_subject_name);
if($numrows>0)
{
?>
	<select name="faculty_id">
	<option ><?php echo constant('TI_DROPDOWN_EXAM_SUBJECTIVE_FACULTY_NAME');?></option>
	<?php
	while($result_faculty=mysqli_fetch_array($query_faculty_subject_name))
	{?>

	<option value="<?php echo $result_faculty['faculty_id']?>" <?php if($result_faculty['faculty_id']==$query_exam_result['faculty_id']){echo 'selected="selected"';}?>><?php echo $result_faculty['faculty_name'];?></option>
	<?php
	}
	?>
	</select>
<?php 
}?>
				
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
											if($_GET['eid']!="")
											{
												$exam_id=decrypt_string($_GET['eid']);
												$query_result_exam_name=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'"));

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
                                
								    <input type="text" name="exam_date"  class="validate[required,custom[dateFormat]] datepicker" value="<?php echo $exam_date;?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBJECTIVE_EXAM_TIME');?></label>
                                <div class="controls">                                   
									<input type="text" name="exam_time" id="pr_departuretime_airlines" class="validate[required]" value="<?php echo $query_exam_result['exam_time'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_TIME');?>"/>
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
                                   <input type="text"  name="exam_duration" class="validate[required,custom[integer]]"  placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_EXAM_DURATION');?>" value="<?php echo $query_exam_result['exam_duration'];?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAM_PASSING_PERCENTAGE');?></label>
                                <div class="controls">
                                   <input type="text"  name="passing_percentage" class="validate[required,custom[integer]]" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAM_PASSING_PERCENTAGE');?>" value="<?php echo $query_exam_result['passing_percentage'];?>"/>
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


									if($_GET['eid']!="")
									{
										$exam_id=decrypt_string($_GET['eid']);
										$query_result_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$languages[$i]['id']."'"));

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
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBJECTIVE_EXAM_DATE_FOR_DID');?></label>
                                <div class="controls">                                 
								    <input type="text" name="Show_result_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_SUBJECTIVE_EXAM_TIME_DATE_FOR_DID');?>" value="<?php echo $exam_display_date;?>"/>
                                </div>
                            </div>
                        </div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EXAM_CREATE_EXAM_EDIT');?></button>
								<input type="hidden" value="Edit_exam" name="submit">
								<input type="hidden" value="<?php echo $_GET['eid'];?>" name="exam_id">
								<a href="subjective-exam.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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