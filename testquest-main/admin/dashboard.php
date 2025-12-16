<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-desktop"></i>
					<?php echo constant('TI_MANAGE_HEADING_HOME');?></h3>
				</div>
			</div>
		</div>
	</div>
<div class="container-fluid padded">
   	<div class="container-fluid padded">
		<div class="row-fluid">
			<div class="span30">				
				<div class="action-nav-normal">
					<div class="row-fluid">
						<div class="span2 action-nav-button">
							<a href="dashboard.php">
                            <i class="fas fa-desktop"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_DASHBOARD');//1?></span>        
							</a>
						</div>
						<?php 
						if(in_array("2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="categories.php"><i class="fab fa-linode"></i><span><?php echo constant('TI_DESBOARD_ICON_CATEGORY');//2?></span></a>
						</div>
						<?php 
						}
						if(in_array("3", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

						<div class="span2 action-nav-button">						
							<a href="subject.php"><i class="fas fa-cube"></i><span><?php echo constant('TI_DESBOARD_ICON_SUBJECT');//3?></span></a>
						</div>
						<?php 
						} 
						if(in_array("4.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

						<div class="span2 action-nav-button">						
							<a href="subjective-questions.php"><i class="far fa-sticky-note"></i><span><?php echo constant('TI_DESBOARD_ICON_SUBJECT_QUESTION');//3?></span></a>
						</div>
						<?php 
						}
						if(in_array("4.2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

						<div class="span2 action-nav-button">						
							<a href="objective-questions.php"><i class="fas fa-braille"></i><span><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_QUESTION');//3?></span></a>
						</div>
						<?php 
						}				
						if(in_array("5", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="sub-category.php"><i class="fas fa-cubes"></i><span><?php echo constant('TI_DESBOARD_ICON_SUB_CATEGORY');//4?></span></a>
						</div>
						<?php 
						}?>
                    </div>

					<div class="row-fluid">	
						<?php
						if(in_array("6.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="subjective-exam.php"><i class="fas fa-clipboard"></i><span><?php echo constant('TI_DESBOARD_ICON_SUBJECT_EXAM');//5?></span></a>
						</div>

						<?php 
						}
						if(in_array("6.2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="objective-exam.php"><i class="fas fa-tasks"></i><span><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_EXAM');//5?></span></a>
						</div>

						<?php 
						}

						if(in_array("7.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="search-subjective-result-by-category.php"><i class="fas fa-ellipsis-v"></i><span><?php echo constant('TI_DESBOARD_ICON_SUBJECT_RESULT');//5?></span></a>
						</div>

						<?php 
						} 
						if(in_array("7.2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="search-objective-result-by-category.php"><i class="fas fa-ellipsis-h"></i><span><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_RESULT');//6?></span></a>
						</div>
						<?php 
						} 						 
						if(in_array("8", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="exam-packages.php"><i class="fas fa-paw"></i><span><?php echo constant('TI_DESBOARD_ICON_EXAM_PACKAGES');//7?></span></a>
						</div>
						<?php 
						} 
						if(in_array("9", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="center.php"><i class="far fa-building"></i><span><?php echo constant('TI_DESBOARD_ICON_CENTER');//8?></span></a>
						</div>						
						<?php } ?>
					</div>

					<div class="row-fluid">						
						<?php 
						if(in_array("10", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

						<div class="span2 action-nav-button">						
							<a href="faculty.php"><i class="fas fa-chalkboard-teacher"></i><span><?php echo constant('TI_DESBOARD_ICON_FACULTY');//9?></span></a>
						</div>
						<?php 
						} 
						if(in_array("11", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

						<div class="span2 action-nav-button">						
							<a href="student.php"><i class="fas fa-male"></i><span><?php echo constant('TI_DESBOARD_ICON_STUDENT');//9?></span></a>
						</div>
						<?php 
						}
						if(in_array("12", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

						<div class="span2 action-nav-button">						
							<a href="notice.php"><i class="fas fa-comment-dots"></i><span><?php echo constant('TI_DESBOARD_ICON_NOTICE');//10?></span></a>
						</div>
						<?php 
						} 
						if(in_array("13.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">
							<a href="wallet-refill-student.php">
							<i class="fab fa-google-wallet"></i>&nbsp;<i class="fas fa-male"></i>
							<span><?php echo constant('TI_DESBOARD_WALLET_REFILL_STUDENT');//20?></span>	</a>
						</div>
						<?php 
						}
						if(in_array("13.2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">
							<a href="wallet-refill-center.php">
							<i class="fab fa-google-wallet"></i>&nbsp;<i class="far fa-building"></i>
							<span><?php echo constant('TI_DESBOARD_WALLET_REFILL_CENTER');//21?></span>	</a>
						</div>
						<?php 
						} 
						if(in_array("13.3", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">
							<a href="wallet-refill-paasbook.php">
							<i class="fab fa-google-wallet"></i>&nbsp;<i class="fas fa-money-bill-alt"></i>
							<span><?php echo constant('TI_DESBOARD_WALLET_REFILL_HISTORY');//22?></span>
							
							</a>
						</div>
						<?php 
						} 					
						?>
					</div>
					<div class="row-fluid">	
						<?php
						if(in_array("14.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">
							<a href="advertisement-client.php">
							<i class="fas fa-ad"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_ADVERTISEMENT');//24?></span>
							
							</a>
						</div>
						<?php 
						}	 							
						if(in_array("15.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
						<div class="span2 action-nav-button">						
							<a href="web-setting.php"><i class="fas fa-toolbox"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_SETTING');//11?></span></a>
						</div>
						<?php 
						} 

						if(in_array("15.2.1", $explode_permistion) or in_array("0", $explode_permistion))
						{
						?>
							<div class="span2 action-nav-button">						
							<a href="home-slider.php"><i class="fas fa-hockey-puck"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_IMAGE_SLIDER');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.2.2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

							<div class="span2 action-nav-button">						
							<a href="feacture.php"><i class="fab fa-keycdn"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_KEYFEATURES');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.2.3", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

							<div class="span2 action-nav-button">						
							<a href="home-about-us.php"><i class="fas fa-eject"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_HOMEABOUTUS');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.2.4", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

							<div class="span2 action-nav-button">						
							<a href="number.php"><i class="fas fa-info-circle"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_COUNTER');//11?></span></a>
							</div>
						<?php 
						}
						?>
						</div>

						<div class="row-fluid">	
						<?php 						
						if(in_array("15.2.5", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

							<div class="span2 action-nav-button">						
							<a href="youtub.php"><i class="fab fa-youtube"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_YOUTUB_VIDEO');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.2.6", $explode_permistion) or in_array("0", $explode_permistion))
						{?>

							<div class="span2 action-nav-button">						
							<a href="faq.php"><i class="fas fa-question"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_FAQ');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.2.7", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
							<div class="span2 action-nav-button">						
							<a href="newsletter-subscribers.php"><i class="far fa-newspaper"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_NEWSLETTER_SUBSCRIBERS');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.2.8", $explode_permistion) or in_array("0", $explode_permistion))
						{?>	
							<div class="span2 action-nav-button">						
							<a href="exam-covered.php"><i class="fas fa-atom"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_EXAMCOVERED');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.3.1", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
							<div class="span2 action-nav-button">						
							<a href="about-us.php"><i class="fas fa-infinity"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_ABOUTUS');//11?></span></a>
							</div>
						<?php 
						}
						if(in_array("15.3.2", $explode_permistion) or in_array("0", $explode_permistion))
						{?>
							<div class="span2 action-nav-button">						
							<a href="short-story.php"><i class="fas fa-memory"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_STORY');//11?></span></a>
							</div>							
						<?php 
						}
						?>
					</div>
					<div class="row-fluid">	
					<?php 						
					if(in_array("15.4", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="team.php"><i class="fas fa-users"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_OUR_TEAM');//11?></span></a>
						</div>
					<?php 
					}
					if(in_array("15.5.1", $explode_permistion) or in_array("0", $explode_permistion))
					{?>	
						<div class="span2 action-nav-button">						
						<a href="blog-category.php"><i class="fab fa-usps"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_BLOG_CATEGORY');//11?></span></a>
						</div>
					<?php 
					}
					if(in_array("15.5.2", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
						<a href="blog.php"><i class="fab fa-blogger"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_BLOG');//11?></span></a>
						</div>
					<?php 
					}
					if(in_array("15.6", $explode_permistion) or in_array("0", $explode_permistion))
					{?>

						<div class="span2 action-nav-button">						
							<a href="contact-us.php"><i class="fas fa-id-card-alt"></i><span><?php echo constant('TI_DESBOARD_ICON_WEBSITE_CONTACTUS');//11?></span></a>
						</div>
					<?php 
					}
					if(in_array("16.1", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="general-setting.php"><i class="fas fa-tools"></i><span><?php echo constant('TI_DESBOARD_ICON_GENERAL_SETTINGS');//11?></span></a>
						</div>
					<?php 
					} 
					if(in_array("16.2", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="seo-setting.php"><i class="fas fa-globe-europe"></i><span><?php echo constant('TI_DESBOARD_ICON_SEO_SETTINGS');//12?></span></a>
						</div>
					<?php
					}
					?>

					</div>
					<div class="row-fluid">	
					<?php 					
					if(in_array("16.3", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="smtp-setting.php"><i class="far fa-envelope"></i><span><?php echo constant('TI_DESBOARD_ICON_MAIL_SETTINGS');//13?></span></a>
						</div>
					<?php 
					}
					if(in_array("16.4", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="admin-user.php"><i class="fas fa-user"></i><span><?php echo constant('TI_DESBOARD_ICON_USER');//14?></span></a>
						</div>
					<?php 
					}
					if(in_array("16.5", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="social-icon.php"><i class="fab fa-wpexplorer"></i><span><?php echo constant('TI_DESBOARD_ICON_SOCIAL_ICON');//15?></span></a>
						</div>
					<?php 
					}  
					if(in_array("16.6", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="currency.php"><i class="fas fa-money-bill-alt"></i><span><?php echo constant('TI_DESBOARD_ICON_CURRENCY');//16?></span></a>
						</div>
					<?php 
					}
					if(in_array("16.7", $explode_permistion) or in_array("0", $explode_permistion))
					{?>

						<div class="span2 action-nav-button">						
							<a href="languages.php"><i class="fas fa-language"></i><span><?php echo constant('TI_DESBOARD_ICON_LANGUAGES');//17?></span></a>
						</div>
					<?php 
					}
					if(in_array("16.8", $explode_permistion) or in_array("0", $explode_permistion))
					{?>

						<div class="span2 action-nav-button">						
							<a href="payumoney-setting.php"><i class="fab fa-pied-piper-hat"></i><span><?php echo constant('TI_DESBOARD_ICON_PAYUMONEY');//18?></span></a>
						</div>
					<?php }	?>
					</div>			

					<div class="row-fluid">	
					<?php
					if(in_array("16.9", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">						
							<a href="paypal-setting.php"><i class="fab fa-paypal"></i><span><?php echo constant('TI_DESBOARD_ICON_PAYPAL');//19?></span></a>
						</div>
					<?php 
					} 
					if(in_array("17", $explode_permistion) or in_array("0", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">
							<a href="export-data.php">
							<i class="far fa-arrow-alt-circle-down"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_EXPORT');//23?></span>
							
							</a>
						</div>	
					<?php 
					}
					if(in_array("18.1", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">
							<a href="country.php">
							<i class="fas fa-globe"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_LOCALISATION_COUNTRY');//23?></span>
							
							</a>
						</div>	
					<?php 
					}
					if(in_array("18.2", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">
							<a href="zone.php">
							 <i class="fas fa-map-marker-alt"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_LOCALISATION_ZONE');//23?></span>
							
							</a>
						</div>	
					<?php 
					}
					if(in_array("19", $explode_permistion))
					{?>
						<div class="span2 action-nav-button">
							<a href="e-book.php">
							 <i class="fas fa-book-reader"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_FLIP_BOOK');//19?></span>
							
							</a>
						</div>	
					<?php 
					}
					?>
					
					</div>



	<div class="row-fluid">
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-bar-chart"></i>&nbsp;<?php echo constant('TI_CHART_HEADING_CATEGORY_STUDENT_EXAM');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
						<?php
						$query_category=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['admin_languages_id']."'");
						


						while($result_category=mysqli_fetch_array($query_category))
						{	
							$Category_name[]=$result_category['categories_name'];
							$query_student=mysqli_query($con,"select * from student where category_id='".$result_category['categories_id']."'");
							$count_num_row_student[]=mysqli_num_rows($query_student);



							$query_exam=mysqli_query($con,"select * from main_exam where category_id='".$result_category['categories_id']."'");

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
						$query_subject=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['admin_languages_id']."'");
						while($result_subject=mysqli_fetch_array($query_subject))
						{	
							$subject_name[]=$result_subject['subject_name'];

							$query_question=mysqli_fetch_array(mysqli_query($con,"select sum(total_questions) as total_questions from question where subjects_id='".$result_subject['subjects_id']."'"));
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




<div class="row-fluid">
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-bar-chart"></i>&nbsp;<?php echo constant('TI_CHART_HEADING_SALE_PACKAGES');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">
						
							<?php 
							$query_packages=mysqli_query($con,"SELECT packages.packages_id, packages.category_id, packages.subcategories_id, packages.start_date,packages.end_date,packages.end_date, packages.package_validity_days,packages.exam_id, packages.exam_price, packages. packages_status, packages_description.package_name, packages_description.languages_id FROM packages INNER join packages_description ON packages.packages_id = packages_description.packages_id where languages_id='".$_SESSION['admin_languages_id']."'");
						while($result_packages=mysqli_fetch_array($query_packages))
						{	
							$packages_name[]=$result_packages['package_name'];

							$query_student_buy_packages=mysqli_query($con,"select * from student_buy_packages where packages_id='".$result_packages['packages_id']."' and package_free_paid=1");
							$count_num_row_packages[]=mysqli_num_rows($query_student_buy_packages);
						}
						if(!empty($packages_name))
						{
							$count_packages_array_size=count($packages_name);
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
						data.addColumn('string', 'Packages Name');
						data.addColumn('number', 'Number of student Buy ');

						data.addRows([			

						<?php
						for($i=0;$i<$count_packages_array_size;$i++)
						{
							echo "['".$packages_name[$i]."',".$count_num_row_packages[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo TI_CHART_HEADING_SALES_PACKAGES;?>', 'width':450,'height':300,is3D: true};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.ColumnChart(document.getElementById('packages_buy_div'));
						chart.draw(data, options);
					  }
					</script>
					<!--Div that will hold the pie chart-->
					<div id="packages_buy_div"></div>

					</div>
				</div>
			</div>
		</div>
		<div class="span6">
			<div class="box">
				<div class="box-header">
					<span class="title"><i class="icon-bar-chart"></i>&nbsp;<?php echo constant('TI_CHART_HEADING_STUDENT_GIVEN_EXAM');?></span>
				</div>
				<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
					<div class="box-section news with-icons">

					<?php 
						$query_exam=mysqli_query($con,"SELECT main_exam.exam_id, main_exam.category_id,	main_exam.subcategories_id,	main_exam.subject_choose, main_exam.exam_date, main_exam.exam_status, main_exam_description.exam_name, main_exam_description.terms_condition,	main_exam_description.languages_id 	FROM main_exam INNER join main_exam_description ON main_exam.exam_id = main_exam_description.exam_id where languages_id='".$_SESSION['admin_languages_id']."'");
						while($result_exam=mysqli_fetch_array($query_exam))
						{	
							$exam_name[]=$result_exam['exam_name'];

							$query_main_exam_status=mysqli_query($con,"select * from main_exam_status where exam_id='".$result_exam['exam_id']."'");
							if(mysqli_num_rows($query_main_exam_status)>0)
							{
								$count_num_row_main_exam_status[]=mysqli_num_rows($query_main_exam_status);
							}
							else
							{
								$count_num_row_main_exam_status[]=0;
							}


							
						}
						if(!empty($exam_name))
						{
						 $count_exam_name_array_size=count($exam_name);
						}
						else
						{
							$count_exam_name_array_size=0;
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
						data.addColumn('number', 'Number of students Attempted Exam');

						data.addRows([			

						<?php
						for($i=0;$i<$count_exam_name_array_size;$i++)
						{
							echo "['".$exam_name[$i]."',".$count_num_row_main_exam_status[$i]."],";
						}
						?>         
						]);

						// Set chart options
						var options = {'title':'<?php echo TI_CHART_HEADING_NUMBER_OF_EXAM;?>', 'width':450,'height':300,is3D: true};

						// Instantiate and draw our chart, passing in some options.
						var chart = new google.visualization.ColumnChart(document.getElementById('main_exam_div'));
						chart.draw(data, options);
					  }
					</script>
					<!--Div that will hold the pie chart-->
					<div id="main_exam_div"></div>


					</div>
				</div>
			</div>
		</div>    
   </div>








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