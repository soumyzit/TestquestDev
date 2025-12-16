<?php 
$current_date_time=date("Y-m-d");//date and time


$queryAddsTop=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='top' and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
$qudery_ads_top=mysqli_fetch_array($queryAddsTop);
if(mysqli_num_rows($queryAddsTop))
{?>
<div class="container-fluid padded">
	<div class="container-fluid padded">
		<div class="row-fluid ">
			<div class="span12">
				<div class="box">
					<?php if($qudery_ads_top['ads_type']=="image"){?>
					<a href="<?php echo $qudery_ads_top['ac_url'];?>" target="_blank"><img src="../addimages/<?php echo $qudery_ads_top['ads_image']?>"></a>
					<?php } else{?>
						<a href="<?php echo $qudery_ads_top['ac_url'];?>" target="_blank"><?php echo $qudery_ads_top['ads_text_advertiesment'];?></a>
					<?php } ?>

				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>
<div class="container-fluid padded">
                	<div class="container-fluid padded">
		<div class="row-fluid">
			<div class="span30">				
				<div class="action-nav-normal">
					<div class="row-fluid">
						<div class="span2 action-nav-button">
							<a href="dashboard.php">
                            <i class="icon-desktop"></i>      
							<span>							
							<?php echo constant('TI_DESBOARD_ICON_DASHBOARD');?></span>          
							</a>
						</div>
						
						<div class="span2 action-nav-button">
							<a href="e-book.php">
                           <i class="fas fa-book-reader"></i>    
							<span>							
							<?php echo constant('TI_DESBOARD_ICON_EBOOKS');?></span>          
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="categories.php">
                            <i class="icon-linode"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_CATEGORY');?></span>          
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="subject.php">
                            <i class="icon-cube"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_SUBJECT');?></span>          
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="subcategory.php">
                            <i class="icon-cubes"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_SUB_CATEGORY');?></span>          
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="exam.php">
                            <i class="icon-book"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_EXAM');?></span>          
							</a>
						</div>

						
                    </div>
					<div class="row-fluid">	
						<div class="span2 action-nav-button">
							<a href="student.php">
                            <i class="icon-male"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_STUDENT');?></span>          
							</a>
						</div>
					
						<div class="span2 action-nav-button">
							<a href="selectresult.php">
							<i class="far fa-dot-circle"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_OBJECTIVE_RESULT');?></span>	
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="search-subjective-result-by-category.php">
							<i class="fas fa-pen-square"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_SUBJECTIVE_RESULT');?></span>	
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="search-practice-result.php">
							<i class="icon-superpowers"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_PRACTICE_RESULT');?></span>	
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="languages.php">
							<i class="icon-language"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_LANGUAGES');?></span>	
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="payumoney-wallet-deposite.php">
							<i class="icon-pied-piper"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYUMONEY');?></span>	
							</a>
						</div>
                    </div>
					<div class="row-fluid">
						<div class="span2 action-nav-button">
							<a href="paypal-wallet-deposite.php">
							<i class="icon-paypal"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYPAL');?></span>	
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="student-wallet-refile.php">
							<i class="icon-google-wallet"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_WALLET_REFILL_STUDENT');?></span>	
							</a>
						</div>

						<div class="span2 action-nav-button">
							<a href="notice.php">
							<i class="icon-commenting"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_NOTICE');?></span>	
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="notice-from-admin.php">
							<i class="icon-envelope-alt"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_NOTICETOADMIN');?></span>	
							</a>
						</div>

					</div>



<?php 
$QueryAddsMiddle=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='middle' and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
$qudery_ads_middle=mysqli_fetch_array($QueryAddsMiddle);

if(mysqli_num_rows($QueryAddsMiddle)>0)
{
?>
<div class="row-fluid ">
	<div class="span12">
		<div class="box">
			<?php if($qudery_ads_middle['ads_type']=="image"){?>
			<a href="<?php echo $qudery_ads_middle['ac_url'];?>" target="_blank"><img src="../addimages/<?php echo $qudery_ads_middle['ads_image']?>"></a>
			<?php } else{?>
				<a href="<?php echo $qudery_ads_middle['ac_url'];?>" target="_blank"><?php echo $qudery_ads_middle['ads_text_advertiesment'];?></a>
			<?php } ?>

		</div>
	</div>
</div>
<?php } ?>


<div class="row-fluid">
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-bar-chart"></i>&nbsp;<?php echo constant('TI_CHART_HEADING_CATEGORY_STUDENT_EXAM');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
						<?php
						$query_category=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['center_languages_id']."'");
						while($result_category=mysqli_fetch_array($query_category))
						{	
							$Category_name[]=$result_category['categories_name'];
							$query_student=mysqli_query($con,"select * from student where category_id='".$result_category['categories_id']."' and center_id='".$_SESSION['center_id']."'");
							$count_num_row_student[]=mysqli_num_rows($query_student);



							$query_exam=mysqli_query($con,"select * from practice_exam where category_id='".$result_category['categories_id']."'");

							$count_num_row_exam[]=mysqli_num_rows($query_exam);
						}

						if(!empty($count_num_row_student))
						{
							$count_array_size=count($count_num_row_student);
						}
						else
						{
							$count_array_size=0;
						}

						

						?>

					<script type="text/javascript" src="https://www.google.com/jsapi"></script>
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
						data.addColumn('string', 'Category Name');
						data.addColumn('number', 'Total Student');
						data.addColumn('number', 'Total Exam');
						

						data.addRows([			

						<?php
						for($i=0;$i<$count_array_size;$i++)
						{
							echo "['".$Category_name[$i]."',".$count_num_row_student[$i].",".$count_num_row_exam[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo TI_CHART_HEADING_CATEGORY_ADMIN;?>', 'width':450,'height':300, 'is3D': true};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
						chart.draw(data, options);
					  }
					</script>
				<!--Div that will hold the pie chart-->
				<div id="chart_div"></div>


					</div>
				</div>
			</div>
		</div>
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-bar-chart"></i>&nbsp;<?php echo constant('TI_CHART_HEADING_QUESTION_IN_SUBJECT');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">				
					
					<?php 
						$query_subject=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['center_languages_id']."'");
						while($result_subject=mysqli_fetch_array($query_subject))
						{	
							$subject_name[]=$result_subject['subject_name'];

							$query_question=mysqli_fetch_array(mysqli_query($con,"select sum(total_questions) as total_questions from question where subjects_id='".$result_subject['subjects_id']."' and center_id='".$_SESSION['center_id']."' and create_by=1"));//1=center
							if($query_question['total_questions']!="")
							{
								$value_total=$query_question['total_questions'];
							}
							else
							{
								$value_total=0;
							}
							
							$total_questions[]=$value_total;
						}

					

						if(!empty($subject_name))
						{
							$count_subject_array_size=count($subject_name);
						}
						else
						{
							$count_subject_array_size=0;
						}

					
						?>

					<script type="text/javascript" src="https://www.google.com/jsapi"></script>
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
						data.addColumn('string', 'Subject Name');
						data.addColumn('number', 'Total Question');

						data.addRows([			

						<?php
						for($i=0;$i<$count_subject_array_size;$i++)
						{
							echo "['".$subject_name[$i]."',".$total_questions[$i]."],";

							
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo TI_CHART_HEADING_SUBJECT_QUESTION_ADMIN;?>', 'width':450,'height':300};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.ColumnChart(document.getElementById('subject_question_div'));
						chart.draw(data, options);
					  }
					</script>
					<!--Div that will hold the pie chart-->
					<div id="subject_question_div"></div>


					</div>
				</div>
			</div>
		</div>    
   </div>


	<?php 
	
	$QueryAddsBottom=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='bottom'  and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
	$qudery_ads_bottom=mysqli_fetch_array($QueryAddsBottom);
	
if(mysqli_num_rows($QueryAddsBottom)>0)
{	
	
	
	?>

	<div class="row-fluid ">
		<div class="span12">
			<div class="box">
				<?php if($qudery_ads_bottom['ads_type']=="image"){?>
				<a href="<?php echo $qudery_ads_bottom['ac_url'];?>" target="_blank"><img src="../addimages/<?php echo $qudery_ads_bottom['ads_image']?>"></a>
				<?php } else{?>
					<a href="<?php echo $qudery_ads_bottom['ac_url'];?>" target="_blank"><?php echo $qudery_ads_bottom['ads_text_advertiesment'];?></a>
				<?php } ?>
			</div>
		</div>
	</div>
<?php }?>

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