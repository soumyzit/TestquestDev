<?php 
$current_date_time=date("Y-m-d");//date and time
$query_add_top=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='top' and ads_start_date <= '".$current_date_time."' and ads_end_date >= '".$current_date_time."' ORDER BY RAND()");
if(mysqli_num_rows($query_add_top)>0)
{
	$qudery_ads_top=mysqli_fetch_array($query_add_top);

?>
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
							<span><?php echo constant('TI_DESBOARD_ICON_DASHBOARD');?></span>      
							</a>
						</div>							
						<div class="span2 action-nav-button">
							<a href="exam-packages.php"> 							
							<i class="fas fa-box"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_BUY_EXAM');?></span>    
							</a>
						</div>	
						<div class="span2 action-nav-button">
							<a href="objective-exam-list.php">
							<i class="fas fa-bullseye icon-1x"></i>     
							<span><?php echo constant('TI_DESBOARD_ICON_EXAM');?></span>           
							</a>
						</div>	
						<div class="span2 action-nav-button">
							<a href="descriptive_main_exam_list.php">
                            <i class="fas fa-pencil-ruler icon-1x"></i>  
							<span><?php echo constant('TI_DESBOARD_ICON_EXAM_SUBJECTIVE');?></span>
							</a>
						</div>	
						<div class="span2 action-nav-button">
							<a href="practice_test_list.php">
                            <i class="fab fa-red-river icon-1x"></i> 
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_PRACTICE_TEST');?></span>
							</a>
						</div>	
						<div class="span2 action-nav-button">
							<a href="objective-exam-result.php">
                            <i class="icon-trophy"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_RESULT');?></span>  
							</a>
						</div>
					</div>
					<div class="row-fluid">	
						<div class="span2 action-nav-button">
							<a href="subjective-result-list.php">
                            <i class="fas fa-pen-square"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_RESULT_SUBJECTIVE');?></span>
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="practice_test_result_list.php">
							<i class="icon-superpowers"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_VIEW_PRACTICE_TEST_HISTORY');?></span>
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="payumoney-wallet-deposite.php">
							<i class="icon-pied-piper"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYUMONEY');?></span>
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="paypal-wallet-deposite.php">
							<i class="icon-paypal"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_PAYMENT_MODULES_PAYPAL');?></span>		</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="languages.php">
							<i class="icon-language"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_LANGUAGES');?></span>	</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="notice.php">
							<i class="icon-list-ol"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_NOTICE');?></span>		
							</a>
						</div>
					</div>
					<div class="row-fluid">	
						<div class="span2 action-nav-button">
							<a href="contact.php">
							<i class="icon-envelope"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_CONTACTUS');?></span>	</a>
						</div>					
                    </div>

					<?php $qudery_ads_middle=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='middle' and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
					
		if(mysqli_num_rows($qudery_ads_middle)>0)
		{			
					$qudery_ads_middle=mysqli_fetch_array($qudery_ads_middle);
					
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
		<?PHP }?>

<div class="row-fluid">
	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_CONTENT_AREA_HEADING1');?></span>
			</div>
			<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
				<div class="box-section news with-icons">
					<div class='package'>
						<table cellpadding='0' cellspacing='0' border='0'>
						<?php
						$query=mysqli_query($con,"select noticestudent.ns_id, noticestudent.student_id, noticestudent.notice_id as nsid, noticestudent.notice_date, noticestudent.read_unread_notice, notice.notice_date, notice.notice_status, notice_description.notice_subject, notice_description.notice from noticestudent INNER join notice ON noticestudent.notice_id=notice.notice_id JOIN notice_description ON notice.notice_id = notice_description.notice_id where noticestudent.student_id='".$_SESSION['student_id']."' and noticestudent.read_unread_notice=1 and notice_description.languages_id='".$_SESSION['student_languages_id']."' and notice.notice_status=1 ORDER BY noticestudent.notice_date DESC ");
						
						if(mysqli_num_rows($query)>0)
						{
							while($row=mysqli_fetch_array($query))
							{ 
							?>
							<tr>
								<td>
									<?php echo $row['notice_subject'];?>
									<span style="float:right;"><?php echo date_convert_fech($row['notice_date']);?></span>
								</td>
							</tr>						
							<?php
								
							}
						}
						else
						{
							?>
							<tr>
								<td>
									No, New Notice
								</td>
							</tr>						
							<?php
						}
						?>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_CONTENT_AREA_HEADING2');?></span>
			</div>
			<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
				<div class="box-section news with-icons">
					<div class='package'>
						<table cellpadding='0' cellspacing='0' border='0'>					
						<?php
						$query_student=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM student where student_id='".$_SESSION['student_id']."'"));
						$exam_id_explode="";
						$current_date=date('Y-m-d');
						$query=mysqli_query($con,"SELECT * FROM packages INNER join packages_description ON packages.packages_id = packages_description.packages_id where languages_id='".$_SESSION['student_languages_id']."' and packages_status=1 and end_date >='".$current_date."' and packages.category_id='".$query_student['category_id']."' and packages.subcategories_id='".$query_student['subcategories_id']."'");
						while($row_result=mysqli_fetch_array($query))
						{	
							$query_student_buy_packages=mysqli_fetch_array(mysqli_query($con,"select packages_id from student_buy_packages where packages_id='".$row_result['packages_id']."' and student_id='".$_SESSION['student_id']."'"));
							if($row_result['packages_id']!=$query_student_buy_packages['packages_id'])
							{
							?>
							<tr>
								<td><?php echo $row_result['package_name'];	?></td>
							</tr>
							<?php
							}			
						}
						?>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>




<div class="row-fluid">
	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_CONTENT_AREA_HEADING3');?></span>
			</div>
			<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
				<div class="box-section news with-icons">
					<?php
					$query_main_exam_status=mysqli_query($con,"SELECT exam_id, max( noofattemps ) as max_noofattemps FROM main_exam_status where student_id='".$_SESSION['student_id']."' GROUP BY exam_id");

					while($result_main_exam_status=mysqli_fetch_array($query_main_exam_status))
					{	
						$query_main_exam_des=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$result_main_exam_status['exam_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));


						$main_exam_name[]=$query_main_exam_des['exam_name'];
						$main_max_noofattemps[]=$result_main_exam_status['max_noofattemps'];

					}
					if(!empty($main_exam_name))
					{
						$count_main_exam_array_size=count($main_exam_name);
					}
					else
					{
						$count_main_exam_array_size=0;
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
						data.addColumn('string', 'Exam Name');
						data.addColumn('number', 'No. of Attempts');

						data.addRows([			

						<?php
						for($i=0;$i<$count_main_exam_array_size;$i++)
						{
							echo "['".$main_exam_name[$i]."',".$main_max_noofattemps[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo "number of attempts for any exam taken by you";?>', 'width':450,'height':300};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.ColumnChart(document.getElementById('exam_count_div'));
						chart.draw(data, options);
					  }
					</script>
				<!--Div that will hold the pie chart-->
				<div id="exam_count_div"></div>


					</div>
				</div>
			</div>
		</div>
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_CONTENT_AREA_HEADING4');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
					<?php
						$query_main_exam_score=mysqli_query($con,"SELECT exam_id, max( user_score ) as max_user_score FROM main_exam_status where student_id='".$_SESSION['student_id']."' GROUP BY exam_id");

						while($result_main_exam_score=mysqli_fetch_array($query_main_exam_score))
						{	

							$query_main_exam_des=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$result_main_exam_score['exam_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));


							$main_exam_name_exam[]=$query_main_exam_des['exam_name'];
							$main_max_score[]=$result_main_exam_score['max_user_score'];

						}
						if(!empty($main_exam_name_exam))
						{
							$count_main_exam_score_array_size=count($main_exam_name_exam);
						}
						else
						{
							$count_main_exam_score_array_size=0;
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
						data.addColumn('string', 'Exam Name');
						data.addColumn('number', 'Max Marks');

						data.addRows([			

						<?php
						for($i=0;$i<$count_main_exam_score_array_size;$i++)
						{
							echo "['".$main_exam_name_exam[$i]."',".$main_max_score[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo "Marks scored in exam";?>', 'width':450,'height':300};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.ColumnChart(document.getElementById('exam_count_score_div'));
						chart.draw(data, options);
					  }
					</script>
				<!--Div that will hold the pie chart-->
				<div id="exam_count_score_div"></div>
					
					</div>
				</div>
			</div>
		</div>    
   </div>

	<?php $qudery_ads_bottom=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='bottom'  and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
	
	
if(mysqli_num_rows($qudery_ads_bottom)>0)
{
	$qudery_ads_bottom=mysqli_fetch_array($qudery_ads_bottom);
	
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
<?php } ?>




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