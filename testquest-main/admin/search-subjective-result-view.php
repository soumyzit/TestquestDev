<?php
include('include/configure.php');
if(!in_array("7.1", $explode_permistion))//100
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
$total_second="";
$total_first="";
if(!empty($_GET['eid']))
{
	$exam_id= decrypt_string($_GET['eid']);
	$token= $_GET['token'];		
	$student_id=decrypt_string($_GET['sid']);
	$center_id=decrypt_string($_GET['ceid']);
}

?>
<script type="text/javascript"
src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>
<style>
.amit table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
}

.amit table th div {
    border: 0px solid #ddd;
    text-align: center;
    padding: 8px;
	color:#707070;	
	font-size:15px;
}


.amit table td {
    border: 1px solid #ddd;    
}
.amit table table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 0px solid #ddd;
}
.amit table table th, td {
    border: none;
    text-align: left;
    padding: 8px;
}

amit.table tr:last-child{

	background: #ff0000;
	
}


/*.amit table tr:nth-child(even){background-color: #f2f2f2}
.amit table tr:nth-child(odd){background-color: #FFFFFF}*/
</style>

<?php

$query_main_exam_status_result=mysqli_fetch_array(mysqli_query($con,"select * from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$student_id."'"));

$query_exam_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM catigories_description where categories_id='".$query_main_exam_status_result['category_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));


$query_main_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam where exam_id='".$exam_id."'"));

$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['admin_languages_id']."'"));
?>
<div id="dvContents">

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
						<i class="icon-lightbulb"></i>
						<?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_EXAM_VIEW_RESULT')." ".$query_exam_description['exam_name'];?>
					</h3>
				</div>
			</div>
		</div>
	</div>
        
     
	<div class="container-fluid padded">
			<div class="box">				
				<div class="box-header">    
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-bell"></i><?php echo constant('TI_SUB_HEADING1_MAIN_EXAM_RESULT_INFORMATION');?></a>
						</li>
						
					</ul>  
					<div style="float:right;margin-top:3px;margin-right:3px"><input type="button" id="btnPrint" value="<?php echo constant('TI_BUTTON_HISTORY_MAIN_RESULT_PRINT');?>" class="btn btn-green"/>&nbsp;
				
					<a href="search-subjective-result-details.php?eid=<?php echo $_GET['eid'];?>&sid=<?php echo $_GET['sid'];?>&ceid=<?php echo $_GET['ceid'];?>&token=<?php echo $_GET['token'];?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>


	

				</div>
				<div class="box-content padded">
					<div class="tab-content">        
						<div class="tab-pane box active amit" id="list" style="margin-top:10px">
							<table cellpadding="0" cellspacing="0" border="0" >
								<tbody>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_EXAM_NAME');?></td>
										<td><?php echo $query_exam_description['exam_name'];?></td>
									</tr>									
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_SUBJECT');?></td>
										<td>
										<?php 
											$topic_name="";
											$topic_id_explode=explode(',',$query_main_exam_status_result['subject_choose']);
											$count_topic_id=count($topic_id_explode);
											for($tab=0; $tab<$count_topic_id; $tab++)
											{

												$query_topic=mysqli_fetch_array(mysqli_query($con,"select subject_name from subjects_description where subjects_id='".$topic_id_explode[$tab]."' and languages_id='".$_SESSION['admin_languages_id']."'"));
												$topic_name.= $query_topic['subject_name'].', ';
											}
											echo substr($topic_name,0,-2);
											?>
										</td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_QUESTIOIN');?></td>
										<td><?php echo $query_main_exam_status_result['total_question'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_MARKS');?></td>
										<td><?php echo floatval($query_main_exam_status_result['total_score']);?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_SCORE');?></td>
										<td><?php echo floatval($query_main_exam_status_result['user_score']);?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_RANK');?></td>
										<td><?php echo floatval($query_main_exam_status_result['student_rank']);?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_PASSING_SCORE');?></td>
										<td><?php echo floatval($query_main_exam_status_result['passing_score']);?></td>
									</tr>
										
									
									
									
									
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div> 





        
		<div class="container-fluid padded">
			<div class="box">			
				<div class="box-header"> 		

					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-balance-scale"></i>&nbsp;<?php echo constant('TI_SUB_HEADING2_MAIN_EXAM_RESULT_INFORMATION');?></a>
						</li>
						
					</ul>  
						
					
				</div>
				<div class="box-content padded" style="padding-top:20px">
					<div class="tab-content">
						<div class="amit">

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





	$query_details=mysqli_query($con,"SELECT descriptive_question.subjects_id, descriptive_question.question_status, descriptive_question.Marks, descriptive_question_description.languages_id,descriptive_question_description.question, descriptive_question_description.answer FROM descriptive_question INNER join descriptive_question_description ON descriptive_question.question_id = descriptive_question_description.question_id where languages_id='".$_SESSION['admin_languages_id']."' and descriptive_question.question_id='".$questions_id[$qq]."'");
	$question_result=mysqli_fetch_array($query_details);

	$query_student_ans=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam_result where exam_id='".$exam_id."' and token='".$token."' and question_id='".$questions_id[$qq]."' and student_id='".$student_id."'"));





							?>
							<tr class="Row">
							<td style="width:20px"><?php echo $i;?></td>
							<td >
								<table class="RedTable">
									<tr>
										<td><?php echo constant("TI_TABLE_HEADING_VIEWQUESTION_QUESTION");?></td><td><?php echo $question_result['question'];?></td>
									</tr>
									<tr>
										<td><?php echo constant("TI_TABLE_HEADING_VIEWQUESTION_CORRECT_ANSWER");?></td><td><?php echo $question_result['answer'];?></td>
									</tr>
									<tr>
										<td><?php echo constant("TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER");?></td>
										<td>
										<?php 
											if(isset($query_student_ans['user_answer']))
											{
												echo $query_student_ans['user_answer'];
											}
											else
											{
												echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED');
											}
										?>
										
										</td>
									</tr>
									<tr>
										<td><?php echo constant("TI_TABLE_HEADING_SUBJECTIVE_MAX_MARKS");?></td><td><?php echo floatval($question_result['Marks']);?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_MARKS');?></td>
										<td>
											<?php
											if(isset($query_student_ans['user_answer']))
											{
											echo floatval($query_student_ans['obtain_marks']);	
											}
											else
											{
											echo floatval('0.00');
											}
											?>

										</td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_REMARKS');?></td>
										<td>
											<?php echo $query_student_ans['remarks'];?>
												
										</td>
									</tr>
								</table>
									<br/><br/>
							
							</td>
							</tr>
							<?php $i++; 
							
						
							
							}	
							
					
							
							
							
							?>


						</table>

<br/><br/>
			
						
						</div>				
					</div>
				</div>
			</div>           
		</div>       
		 <?php include("copyright.php");?>     
	</div>
</div>
</body> 

<script type="text/javascript">
        $(function () {
            $("#btnPrint").click(function () {
                var contents = $("#dvContents").html();
                var frame1 = $('<iframe />');
                frame1[0].name = "frame1";
                frame1.css({ "position": "absolute", "top": "-1000000px" });
                $("body").append(frame1);
                var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
                frameDoc.document.open();
                //Create a new HTML document.
                frameDoc.document.write('<html><head><title>Print Result</title>');
                frameDoc.document.write('</head><body>');
                //Append the external CSS file.
                frameDoc.document.write('<link href="css/student.css" rel="stylesheet" type="text/css" />');
                //Append the DIV contents.
                frameDoc.document.write(contents);
                frameDoc.document.write('</body></html>');
                frameDoc.document.close();
                setTimeout(function () {
                    window.frames["frame1"].focus();
                    window.frames["frame1"].print();
                    frame1.remove();
                }, 500);
            });
        });
    </script>


</html>