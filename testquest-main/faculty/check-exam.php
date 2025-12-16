<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";

if(isset($_POST['exam_id']) and isset($_POST['token']) and isset($_POST['sid']))
{
	$exam_id=decrypt_string($_POST['exam_id']);
	$token=$_POST['token'];
	$student_id=decrypt_string($_POST['sid']);
	$query_descriptive_main_exam=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam where exam_id='".$exam_id."'"));
	$questions_id_array=explode(",",$query_descriptive_main_exam['questions_id']);
	$questions_id_count=count($questions_id_array);
	$marks_post=array();
	$question_marks=array();
	for($j=0;$j<$questions_id_count;$j++)
	{
		$marks_post_value="marks_".$questions_id_array[$j];
		$remarks_post_value="remarks_".$questions_id_array[$j];
		$query_update=mysqli_query($con,"update descriptive_main_exam_result set obtain_marks='".$_POST[$marks_post_value]."', remarks='".$_POST[$remarks_post_value]."' where exam_id='".$exam_id."' and token='".$token."' and student_id='".$student_id."' and question_id='".$questions_id_array[$j]."'");	
		$marks_post[]=$_POST[$marks_post_value];//post marks by faculty
		$query_question=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_question where question_id='".$questions_id_array[$j]."'"));
		$question_marks[]=$query_question['Marks'];//get marks in descriptive_question
	}

	$totalMarksexam=array_sum($question_marks);
	$passing_percentage=$query_descriptive_main_exam['passing_percentage'];//passing percentage
	$passing_score=round(($totalMarksexam*$passing_percentage)/100);
	$marksgivensum=array_sum($marks_post);
	if($marksgivensum >= $passing_score)
	{
		$pass_or_fail="1";
	}
	else
	{
		$pass_or_fail="0";
	}
	$query_update=mysqli_query($con,"update descriptiv_main_exam_status set check_by_teacher=1, user_score='".$marksgivensum."', pass_or_fail='".$pass_or_fail."' where exam_id='".$exam_id."' and token='".$token."' and student_id='".$student_id."'");	
}
if(!empty($_GET['eid'])and !empty($_GET['token']))
{
	$exam_id= decrypt_string($_GET['eid']);
	$exam_token= $_GET['token'];
	$student_id= decrypt_string($_GET['sid']);
}


?>	
<script type="text/javascript"
  src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>
 <style type="text/css">
table.blueTable {
  border: 1px solid #EAEDF1;
  background-color: #EEEEEE;
  width: 100%;
  height: 300px;
  text-align: left;
  border-collapse: collapse;
}
table.blueTable td, table.blueTable th {
  border: 1px solid #EAEDF1;
  padding: 3px 2px;
}
table.blueTable tbody td {
  font-size: 13px;
}
table.blueTable tr:nth-child(even) {
  background: #D0E4F5;
}
table.blueTable thead {
  background: #1C6EA4;
  border-bottom: 2px solid #444444;
}
table.blueTable thead th {
  font-size: 15px;
  font-weight: bold;
  color: #FFFFFF;
  border-left: 2px solid #D0E4F5;
}
table.blueTable thead th:first-child {
  border-left: none;
}

table.blueTable tfoot {
  font-size: 14px;
  font-weight: bold;
  color: #FFFFFF;
  background: #D0E4F5;
  background: -moz-linear-gradient(top, #dcebf7 0%, #d4e6f6 66%, #D0E4F5 100%);
  background: -webkit-linear-gradient(top, #dcebf7 0%, #d4e6f6 66%, #D0E4F5 100%);
  background: linear-gradient(to bottom, #dcebf7 0%, #d4e6f6 66%, #D0E4F5 100%);
  border-top: 2px solid #444444;
}
table.blueTable tfoot td {
  font-size: 14px;
}
table.blueTable tfoot .links {
  text-align: right;
}
table.blueTable tfoot .links a{
  display: inline-block;
  background: #1C6EA4;
  color: #FFFFFF;
  padding: 2px 8px;
  border-radius: 5px;
}


table.RedTable {
  border: 0px solid #1C6EA4;
  background-color: #EEEEEE;
  width: 100%;
  height: 300px;
  text-align: left;
  border-collapse: collapse;
}
table.RedTable td, table.RedTable th {
  border: 0px solid #AAAAAA;
  padding: 3px 2px;
}
/*table.RedTable tbody td {
  font-size: 13px;
}*/
table.RedTable tr:nth-child(even) {
  background: #D0E4F5;
}
table.RedTable thead {
  background: #1C6EA4;
  border-bottom: 2px solid #444444;
}
table.RedTable thead th {
  font-size: 15px;
  font-weight: bold;
  color: #FFFFFF;
  border-left: 2px solid #D0E4F5;
}
table.RedTable thead th:first-child {
  border-left: none;
}

table.RedTable tfoot {
  font-size: 14px;
  font-weight: bold;
  color: #FFFFFF;
  background: #D0E4F5;
  background: -moz-linear-gradient(top, #dcebf7 0%, #d4e6f6 66%, #D0E4F5 100%);
  background: -webkit-linear-gradient(top, #dcebf7 0%, #d4e6f6 66%, #D0E4F5 100%);
  background: linear-gradient(to bottom, #dcebf7 0%, #d4e6f6 66%, #D0E4F5 100%);
  border-top: 2px solid #444444;
}
table.RedTable tfoot td {
  font-size: 14px;
}
table.RedTable tfoot .links {
  text-align: right;
}
table.RedTable tfoot .links a{
  display: inline-block;
  background: #1C6EA4;
  color: #FFFFFF;
  padding: 2px 8px;
  border-radius: 5px;
}
</style>

<script>
function myFunction(marks,id)
{
	var maxmarks=marks;
	var ids=id;
	var givenmarks=document.getElementById(ids).value;
	if (givenmarks >  maxmarks)
	{
		alert('Marks are greater than max marks');
		document.getElementById(ids).focus(); 
		return false;
	}	
	return true;
}
</script>

<div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-pen-fancy"></i>
						<?php echo constant('TI_MAIN_HEADING_MARKS_EXAM_EVALUATE');?>
						</h3>
                    </div>

                </div>
            </div>
        </div>
		<div class="container-fluid padded">
			<div class="box">
			<?php include("message.php");?>
				<div class="box-header">    
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
							<?php echo constant('TI_MAIN_HEADING_SUB_1_MARKS_EXAM_EVALUATE');?> </a>
						</li>
					</ul>
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="student-exam-list.php?eid=<?php echo $_GET['eid'];?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
				<div class="box-content padded">
					<div class="tab-content">
						<div class="tab-pane box active" id="list">
							<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
								<table class="blueTable">
									<?php 
									$query_exam=mysqli_fetch_array(mysqli_query($con,"select questions_id from descriptive_main_exam where exam_id='".$exam_id."'"));
									$questions_id=explode(',',$query_exam['questions_id']);
									$count_question=count($questions_id);

									$i=1;
									$question_m_a_id="";
									$question_marks="";
									for($qq=0; $qq<$count_question; $qq++)
									{
										$query_details=mysqli_query($con,"SELECT descriptive_question.subjects_id, descriptive_question.question_status, descriptive_question.Marks, descriptive_question_description.languages_id,descriptive_question_description.question, descriptive_question_description.answer FROM descriptive_question INNER join descriptive_question_description ON descriptive_question.question_id = descriptive_question_description.question_id where languages_id='".$_SESSION['faculty_languages_id']."' and descriptive_question.question_id='".$questions_id[$qq]."'");
										$question_result=mysqli_fetch_array($query_details);

										$query_student_ans=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam_result where exam_id='".$exam_id."' and token='".$exam_token."' and question_id='".$questions_id[$qq]."' and student_id='".$student_id."'"));
										?>
								<tr class="Row">
									<td style="width:20px"><?php echo $i;?></td>
									<td>
										<table class="RedTable">
											<tr>
												<td><?php echo constant('TI_LABEL_MARKS_EXAM_EVALUATE_QUESTION');?></td><td><?php echo $question_result['question'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_MARKS_EXAM_EVALUATE_CORRECT_ANSWER');?></td><td><?php echo $question_result['answer'];?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_MARKS_EXAM_EVALUATE_STUDENT_ANSWER');?></td>
												<td>
													<?php 
													if(isset($query_student_ans['user_answer']))
													{
														echo $query_student_ans['user_answer'];
													}
													else
													{
														echo constant('TI_MESSAGE_MARKS_EXAM_EVALUATE_NOT_ATTEMPTED');
													}
													?>

												</td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_MARKS_EXAM_EVALUATE_MAX_MARKS')?></td>
												<td><?php echo floatval($question_result['Marks']);?></td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_MARKS_EXAM_EVALUATE_MARKS');?></td>
												<td>
													<?php
													if(isset($query_student_ans['user_answer']))
													{?>
														<input type="number" name="marks_<?php echo $questions_id[$qq];?>" value="<?php echo $query_student_ans['obtain_marks'];?>" id="<?php echo $questions_id[$qq];?>"  onkeyup="myFunction('<?php echo $question_result['Marks'];?>','<?php echo $questions_id[$qq];?>')" placeholder="1.00" step="0.10" min="0" max="<?php echo $question_result['Marks'];?>">
													<?php }
													else
													{
														?>
														<input type="number" name="marks_<?php echo $questions_id[$qq];?>" value="0.00" id="<?php echo $questions_id[$qq];?>"  onkeyup="myFunction('<?php echo $question_result['Marks'];?>','<?php echo $questions_id[$qq];?>')" placeholder="1.00" step="0.10" min="0" max="<?php echo $question_result['Marks'];?>">
													<?php }	?>
												</td>
											</tr>
											<tr>
												<td><?php echo constant('TI_LABEL_MARKS_EXAM_EVALUATE_REMARK')?></td>
												<td>										
													<div class="box closable-chat-box">
														<textarea name="remarks_<?php echo $questions_id[$qq];?>" id="text_for_signature" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_MARKS_EXAM_EVALUATE_REMARK');?>"><?php echo $query_student_ans['remarks'];?></textarea>
													</div>	
												</td>
											</tr>
										</table>
									<br/>							
									</td>
								</tr>
								<?php $i++; }?>
								</table>
								<div class="form-actions">
									<button type="submit" class="btn btn-gray"><?php echo constant("TI_BUTTON_MARKS_EDIT");?></button>
									<input type="hidden" value="Edit_exam" name="submit">
									<input type="hidden" value="<?php echo $_GET['eid'];?>" name="exam_id">
									<input type="hidden" value="<?php echo $_GET['token'];?>" name="token">
									<input type="hidden" value="<?php echo $_GET['sid'];?>" name="sid">	
								</div>
						</form>

					</div>
				</div>
			</div>
		</div>
	</div>
	 <?php include("copyright.php");?>
</div>
</body>
</html>