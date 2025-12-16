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
$message_success="";
$error="";
if(!empty($_GET['eid']))
{
	$exam_id= decrypt_string($_GET['eid']);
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
					<h3 class="title"><i class="fas fa-binoculars"></i> <?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_EXAM_VIEW');?></h3>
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
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant('TI_SUB_HEADING1_SUBJECTIVE_EXAM_VIEW');?>             	</a></li>				
					</ul>
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="subjective-exam.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
				<div class="box-content padded">
					<div class="tab-content">
						<div class="tab-pane box active" id="list">					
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
							?>
							<tr class="Row">
							<td style="width:20px"><?php echo $i;?></td>
							<td >
								<table class="RedTable">
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_VIEW_QUESTION');?></td><td><?php echo $question_result['question'];?></td>
									</tr>
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_VIEW_CORRECT_ANSWER');?></td><td><?php echo $question_result['answer'];?></td>
									</tr>
									
									<tr>
										<td><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_VIEW_MAX_MARKS');?></td><td><?php echo $question_result['Marks'];?></td>
									</tr>
									
								</table>
									<br/>
							
							</td>
							</tr>
							<?php $i++; 
							
						
							
							}	
							
					
							
							
							
							?>


						</table>

						
			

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