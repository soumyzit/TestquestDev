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

if(isset($_GET['token']) and isset($_GET['eid']))
{
	$student_id=decrypt_string($_GET['sid']);
	$exam_id=decrypt_string($_GET['eid']);	
	$token=$_GET['token'];
	$center_id=decrypt_string($_GET['ceid']);
		
	$query_mock_exam=mysqli_fetch_array(mysqli_query($con, "select * from descriptive_main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['admin_languages_id']."'"));

	$query_student=mysqli_fetch_array(mysqli_query($con, "select * from student where student_id='".$student_id."' "));
	$center_id=$query_student['center_id'];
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
					<?php echo constant("TI_MAIN_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_DETAIL_VIEW");?>
					</h3>
				</div>
			</div>
		</div>
	</div> 

<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant("TI_SUB_HEADING1_SUBJECTIVE_EXAM_RESULT_HISTORY_HISTORY_DETAIL_VIEW").$query_mock_exam['exam_name'];?> </a></li>
				</ul>
				<div style="float:right;margin-top:3px;margin-right:3px"><a href="subjective-result-list.php?sid=<?php echo $_GET['sid'];?>&cid=<?php echo encrypt_string($center_id);?>&ceid=<?php echo $_GET['ceid'];?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>



			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
							<thead>
                				<tr>							
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_EXAM_NAME');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_NO_OF_ATTEMPS');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_MARKS'); ?></div></th> 	
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_AVERAGE'); ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_STAND_DEVIATION');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_Z_SCORE');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_STANSTANDARDISED_SCORE');?></div></th>
								
									<th><div><?php echo constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_RANK');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECTIVE_EXAM_RESULT_HISTORY_EXAM_ATTEMPTED_DATE');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								
									
								</tr>
							</thead>
							<tbody>
							<?php 		
						
								$query=mysqli_query($con,"select * from descriptiv_main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."'" );
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$query_exam_name=mysqli_fetch_array(mysqli_query($con,"select exam_name from descriptive_main_exam_description where exam_id='".$row['exam_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));	
									

									

								
								?>
								<tr>								
								<td><?php echo $query_exam_name['exam_name'];?> </td>
								<td><?php echo OrdinalNumberSuffix($row['noofattemps']);?></td>
								<td><?php echo $row['user_score']."/".$row['total_score'];?> </td>
								<td><?php echo subjective_count_average($row['exam_id']);?></td>
								<td><?php echo subjective_Stand_Deviation($row['exam_id']);?></td>	
								<td><?php echo subjective_z_score($row['user_score'],$row['exam_id']) ;?></td>
								<td align="center"><?php echo subjective_stanstandardised_score($row['user_score'],$row['exam_id']) ;?></td>
								<td><?php echo $row['student_rank'];?> </td>
								<td><?php echo date_convert_fech($row['exam_date']);?> </td>
								<td>
					
									<a data-toggle="modal" href="subjective-result-view.php?eid=<?php echo encrypt_string($row['exam_id']);?>&edy=<?php echo encrypt_string($row['exam_date']);?>&estid=<?php echo encrypt_string($row['id']);?>&sid=<?php echo encrypt_string($student_id);?>&ceid=<?php echo encrypt_string($center_id);?>&token=<?php echo $row['token'];?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW_RESULT') ?></a>			
								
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
							$query_graph_stand=mysqli_query($con,"select * from descriptiv_main_exam_status where student_id='".$student_id."' and status=2 and exam_id='".$exam_id."'" );
								$atp=1;
								while($row_graph_stand=mysqli_fetch_array($query_graph_stand))
								{ 
									$stanstandardised_score[]=subjective_stanstandardised_score($row_graph_stand['user_score'],$row_graph_stand['exam_id']);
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
						data.addColumn('number', 'Standard Score');

						data.addRows([			

						<?php
						for($i=0;$i<$count_stanstandardised_score_array_size;$i++)
						{
							

							echo "['".$atempNumber[$i]."',".$stanstandardised_score[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo $exam_name;?> Exam Graph',hAxis:{ title: 'Number of Attempts'},vAxis: {title: 'Standard Score'},'width':450,'height':300,pointsVisible: true};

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
    <?php include("copyright.php");?>        
	</div>
	</div>

</body> 
</html>