<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
//print_R($_SESSION);
if(isset($_GET['token']) and isset($_GET['eid']) and isset($_GET['sid']))
{
	$student_id=decrypt_string($_GET['sid']);
	$exam_id=decrypt_string($_GET['eid']);	
		
	$query_mock_exam=mysqli_fetch_array(mysqli_query($con, "select * from main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['center_languages_id']."'"));

	$query_student=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$student_id."'"));
}
?>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<style type="text/css">
table.ChildTable {
	
  border: 0px solid #1C6EA4;
  /*background-color: #EEEEEE;*/
  width: 100%;
  /*height: 300px;*/
  text-align: left;
  border-collapse: collapse;
}
table.ChildTable th{
  border: 1px solid #EAEDF1;
  color:#666666;
  text-align:center; 
  padding-top:6px;
  padding-bottom:6px;
  padding-left:10px;
  padding-right:10px;
  font-size:12px;
  font-weight:400;
  background-color: #f2f3f7;
}


table.ChildTable td{
  border: 0px solid #AAAAAA;
 
  height:10px;
  padding-left:10px;
  padding-right:10px;
  text-align:center;
}

 

table.ChildTable td:first-child{

	text-align:left;
}



table.ChildTable tbody td {
  font-size: 13px;
  
}
table.ChildTable tr:nth-child(even) {
  background: #d9e6e9;
  color:#7087a3;
}

table.ChildTable tr:last-child{

	background: #707070;
	 color:#ffffff;
}

</style>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-trophy"></i>
					<?php echo constant("TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_DETAIL_VIEW");?>
					</h3>
				</div>
			</div>
		</div>
	</div> 

<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant("TI_SUB_HEADING1_OBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW") .$query_mock_exam['exam_name'];?> </a></li>
				</ul>

				<div style="float:right;margin-top:3px;margin-right:3px"><a href="search-objective-result-list.php?sid=<?php echo $_GET['sid'];?>&cid=<?php echo encrypt_string($query_student['category_id']);?>&ceid=<?php echo encrypt_string($query_student['center_id']);?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>


			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
							<thead>
                				<tr>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NAME');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_ATTEMPS');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_MARKS'); ?></div></th> 	
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_AVERAGE'); ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_STAND_DEVIATION');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_Z_SCORE');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_STANSTANDARDISED_SCORE');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_ATTEMPTED_DATE');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NEGATIVE_MARKS_STATUS');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
							</thead>
							<tbody>
							<?php
								$query=mysqli_query($con,"select * from main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."'" );
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$query_exam_name=mysqli_fetch_array(mysqli_query($con,"select exam_name from main_exam_description where exam_id='".$row['exam_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));

									$query_exam=mysqli_fetch_array(mysqli_query($con,"select after_exam_show_result from main_exam where exam_id='".$row['exam_id']."'"));
								?>
								<tr>
								<td><?php echo $query_exam_name['exam_name'];?> </td>
								<td><?php echo OrdinalNumberSuffix($row['noofattemps']);?></td>
								<td><?php echo $row['user_score']."/".$row['total_score'];?> </td>
								<td><?php echo count_average($row['exam_id']);?></td>
								<td><?php echo Stand_Deviation($row['exam_id']);?></td>	
								<td><?php echo z_score($row['user_score'],$row['exam_id']) ;?></td>
								<td align="center"><?php echo stanstandardised_score($row['user_score'],$row['exam_id']) ;?></td>
								<td><?php echo date_convert_fech($row['exam_date']);?> </td>
								<td>
								<?php 
									if($row['neg_mark_status']==1)
									{
										echo constant('TI_OBJECTIVE_EXAM_RESULT_HISTORY_DETAILS_HISTORY_MARKS').' '.$row['negative_mark'];
									}
									else
									{
										echo constant('TI_OBJECTIVE_EXAM_RESULT_HISTORY_DETAILS_HISTORY_MARKS').' 0';
									}
								
								
								?>
								
								
								
								</td>
								<td>
									<a data-toggle="modal" href="search-objective-result-view.php?eid=<?php echo encrypt_string($row['exam_id']);?>&edy=<?php echo encrypt_string($row['exam_date']);?>&estid=<?php echo encrypt_string($row['id']);?>&token=<?php echo $row['token'];?>&sid=<?php echo encrypt_string($row['student_id']);?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW_RESULT') ?></a>
								
								</td>
								
								
								</tr>
								<?php 
								} ?>
							</tbody>
						</table>
					</div>	            
				</div>
			</div>
		</div>    
	</div>

<?php
$query_main=mysqli_query($con,"select * from main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."'" );
$i=0;
while($row_main=mysqli_fetch_array($query_main))
{
?>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant("TI_SUB_HEADING1_OBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW").' '.$query_mock_exam['exam_name']."&nbsp;(".date_convert_fech($row_main['exam_date']).")";?> </a></li>
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<div class="tab-pane box active" id="list">
						
						<br/>
						<table cellpadding="0" cellspacing="0" border="0" class="responsive ChildTable">
						<thead>
						<tr>							
						<th><div><?php echo constant("TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_TOPIC");?></div></th>
						<th><div><?php echo constant("TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_MARKS");?></div></th>
						<th><div><?php echo constant("TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_QUESTION");?></div></th>
						</tr>
						</thead>
						<tbody>
							<?php 
							$query_mock_exam_tab=mysqli_query($con, "select * from main_exam_tab where exam_id='".$exam_id."'");	
							while($result_mock_exam_tab=mysqli_fetch_array($query_mock_exam_tab))
							{
								$subject_id= $result_mock_exam_tab['exam_tab_subject_id'];

								$result_subject=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM subjects_description where subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));

								$query_mock_exam_to_question=mysqli_query($con, "select * from main_exam_to_question where exam_id='".$exam_id."' and subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."'");	
								$num_rows_Question=mysqli_num_rows($query_mock_exam_to_question);


								$result_mock_exam_result=mysqli_fetch_array(mysqli_query($con, "SELECT sum(Marks) as Marks FROM main_exam_result where exam_id='".$exam_id."' and student_id='".$student_id."' and subjects_id='".$result_mock_exam_tab['exam_tab_subject_id']."' and result=1 and token='".$row_main['token']."'"));

								$marks[]=$result_mock_exam_result['Marks'];
								$Question[]=$num_rows_Question;	

							?>
								<tr>
								<td><?php echo $result_subject['subject_name'];?></td>
								<td><?php if($result_mock_exam_result['Marks']==''){echo '0.00';}else {echo number_format($result_mock_exam_result['Marks'],2);}?></td>
								<td><?php echo $num_rows_Question;?></td>
							</tr>
							<?php } ?>
							<tr style="background: #9ec421;color:#ffffff">							
							<td><?php echo constant('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_CORRECT_MARKS');?></td>
							<td><?php echo number_format($row_main['correct_answer_marks'],2);?></td>
							<td></td>
							</tr>

							<tr style="background: #e00f0f;color:#ffffff">							
							<td><?php echo constant('TI_TABLE_FOOTER_HEADING_HISTORY_MAIN_RESULT_TOTAL_NEGATIVE_MARKS');?></td>
							<td><?php echo number_format($row_main['negative_marks_total'],2);?></td>
							<td></td>
							</tr>

							<tr>							
							<td><?php echo constant("TI_TABLE_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_TOTAL");?></td>
							<td><?php echo number_format(array_sum($marks),2)?></td>
							<td><?php echo array_sum($Question);?></td>
							</tr>
							</tbody>
							</table>
						</div>	            
				</div>
			</div>
		</div>    
	</div>  
<?php 
	$marks=array();	
	$Question=array();
					
					} 
					
?>


<div class="box-content padded">
	<div class="row-fluid">
		<div class="span12">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_GRAPH_STANSTANDARDISED_SCORE');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
					<?php
							$query_graph_stand=mysqli_query($con,"select * from main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."'" );
								$atp=1;
								while($row_graph_stand=mysqli_fetch_array($query_graph_stand))
								{ 
									$stanstandardised_score[]=stanstandardised_score($row_graph_stand['user_score'],$row_graph_stand['exam_id']);
									$atempNumber[]='Attempt '.$atp;
									$atp++;
								}
								if(!empty($stanstandardised_score))
								{
									$count_stanstandardised_score_array_size=count($stanstandardised_score);
								}
								else
								{
									$count_stanstandardised_score_array_size=0;
								}
								
							$exam_name= $query_mock_exam['exam_name'];						
								?>



					
					<script type="text/javascript">

					  // Load the Visualization API and the piechart package.
					  google.load('visualization', '1.0', {'packages':['corechart']});

					  // Set a callback to run when the Google Visualization API is loaded.
					  google.setOnLoadCallback(drawChart);

					  // Callback that creates and populates a data table,
					  // instantiates the pie chart, passes in the data and
					  // draws it.
					  function drawChart() {

						// Create the data table.
						var data = new google.visualization.DataTable();
						data.addColumn('string', 'Exam Name');
						data.addColumn('number', 'Standardized Score');

						data.addRows([			

						<?php
						for($i=0;$i<$count_stanstandardised_score_array_size;$i++)
						{
							

							echo "['".$atempNumber[$i]."',".$stanstandardised_score[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'Objective Exam: <?php echo $exam_name;?>',hAxis:{ title: 'Number of Attempts'},vAxis: {title: 'Standardized Score'},'width':450,'height':300,pointsVisible: true};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.LineChart(document.getElementById('stanstandardised_div'));
						chart.draw(data, options);
					  }
					</script>
				<!--Div that will hold the pie chart-->
				<div id="stanstandardised_div"></div>		


					</div>
				</div>
			</div>
		</div>
		 
   </div>
</div>	            
		
 
<?php

$query_mock_exam_tab_graph=mysqli_query($con, "select * from main_exam_tab where exam_id='".$exam_id."'");	
$box=1;
while($result_mock_exam_tab_graph=mysqli_fetch_array($query_mock_exam_tab_graph))
{	
	$result_subcategory_graph=mysqli_fetch_array(mysqli_query($con, "SELECT * FROM subjects_description where subjects_id='".$result_mock_exam_tab_graph['exam_tab_subject_id']."' and languages_id='".$_SESSION['center_languages_id']."'"));


	$query_mock_exam_to_question_graph=mysqli_fetch_array(mysqli_query($con, "select sum(Marks) as totalMarks from main_exam_to_question where exam_id='".$exam_id."' and subjects_id='".$result_mock_exam_tab_graph['exam_tab_subject_id']."'"));
	$totalMarks= $query_mock_exam_to_question_graph['totalMarks'];

	if($box % 2 != 0)//odd
	{
		
	?>

	<div class="box-content padded">
	<div class="row-fluid">
<?php } ?>
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_MAIN_HEADING_OBJECTIVE_EXAM_RESULT_HISTORY_GRAPH_MARKS_PERCENTAGE').$result_subcategory_graph['subject_name'];?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">

<?php

$query_main_graph=mysqli_query($con,"select * from main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."'");
$numofattemps=mysqli_num_rows($query_main_graph);

while($result_graph=mysqli_fetch_array($query_main_graph))
{
	//echo $result_graph['$query_main_graph'].'<br/>';

	
	$result_mock_exam_result_graph=mysqli_fetch_array(mysqli_query($con, "SELECT sum(Marks) as getMarks FROM main_exam_result where exam_id='".$exam_id."' and student_id='".$student_id."' and subjects_id='".$result_mock_exam_tab_graph['exam_tab_subject_id']."' and result=1 and token='".$result_graph['token']."'"));

	$percentage=(($result_mock_exam_result_graph['getMarks']*100)/$totalMarks);


	//$get_getMarks[]=$result_mock_exam_result_graph['getMarks'];

	$get_getMarks[]=$percentage;
}
//print_r(array_sum($get_getMarks));

if(!empty($get_getMarks))
{
$count_get_getMarks_array_size=count($get_getMarks);
}
else
{
$count_get_getMarks_array_size=0;
}


?>



<script type="text/javascript">

  // Load the Visualization API and the piechart package.
  google.load('visualization', '1.0', {'packages':['corechart']});

  // Set a callback to run when the Google Visualization API is loaded.
  google.setOnLoadCallback(drawChart);

  // Callback that creates and populates a data table,
  // instantiates the pie chart, passes in the data and
  // draws it.
  function drawChart() {

	// Create the data table.
	var data = new google.visualization.DataTable();
	data.addColumn('string', 'Exam Name');
	data.addColumn('number', 'Marks Percentage');

	data.addRows([			

	<?php
	for($i=0;$i<$count_get_getMarks_array_size;$i++)
	{
		

		echo "['".$atempNumber[$i]."',".$get_getMarks[$i]."],";
	}
	?>         
	]);

	// Set chart options
	var options = {'title':'Objective Exam: <?php echo $exam_name;?> ',hAxis:{ title: 'Number of Attempts'},vAxis: {title: 'Marks Percentage'},'width':450,'height':300,pointsVisible: true};

	// Instantiate and draw our chart, passing in some options.
	var chart = new google.visualization.LineChart(document.getElementById('percentage_div_<?php echo $box;?>'));
	chart.draw(data, options);
  }
</script>
<!--Div that will hold the pie chart-->
<div id="percentage_div_<?php echo $box;?>"></div>







					</div>
				</div>
			</div>
		</div>
	<?php
	if($box % 2 == 0)//even
	{?>
	</div>
</div>	
<?php } ?>

<?php 
	$box++;
$get_getMarks=array();
} ?>
    <?php include("copyright.php");?>        
	</div>
	</div>

</body> 
</html>