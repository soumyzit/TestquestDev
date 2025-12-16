<?php 
error_reporting (E_ALL ^ E_NOTICE);
include("mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));
date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();
include('english.php');
include("admin/include/function.php");
if(basename(url())!="index.php" or basename(url())!="index.php?log=1"){
$explode_permistion=explode(",",$_SESSION['area_permistion']);
}

?>
<?php include('header.php');?>

<div class="content-wrapper">
	<?php 
	$tt=1;
	$exam_id_explode="";
	$current_date=date('Y-m-d');
	$query=mysqli_query($con,"SELECT * FROM packages INNER join packages_description ON packages.packages_id = packages_description.packages_id where languages_id='".$query_general_setting['g_language_default_id']."' and packages_status=1 and end_date >='".$current_date."'");
	$col=1;
	while($row_result=mysqli_fetch_array($query))
	{	
		$query_buy_packages=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM student_buy_packages where packages_id='".$row_result['packages_id']."' and status=1"));

		$currency = $row_result['exam_price'];

		if($row_result['exam_id']!="")
		{
			$exam_id_explode=explode(",",$row_result['exam_id']);
		}
		$exam_id_count=count($exam_id_explode);
		
		if($col==1)
		{
		?>
		<section class="bg-blue-lighteen medium-padding20 crumina-pricings">
			<div class="container">
				<div class="row">
					<div class="pricing-wrap">
		<?php } ?>
						<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
							<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-green">
							<?php if(number_format($currency,2)=='0.00'){?>
								
								<h2 class="h1 rate"><?php echo 'Free';?></h2>

							<?php }else{?>
							<h2 class="h1 rate"><?php echo $query_general_setting['g_currency_default_symbol']?><span class="price"><?php echo number_format($currency,2)?></span></h2>


							<?php }?>								
								<div class="main-pricing-content">
									<h5 class="pricing-title"><?php echo $row_result['package_name'];?></h5>

									<div class="pricing-line bg-green"></div>
									<ul class="pricing-tables-position">
											<?php for($ii=0;$ii<$exam_id_count;$ii++){				
							
							$query2=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam where exam_id='".$exam_id_explode[$ii]."'"));

							$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id_explode[$ii]."' and languages_id='".$query_general_setting['g_language_default_id']."'"));

							$subject_id_explode=explode(',',$query2['subject_choose']);
							
							$count_subjcht_id=count($subject_id_explode);
							$question_ids_for_exam="";

							for($t=0; $t<$count_subjcht_id; $t++)
							{								
								$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from main_exam_tab where exam_id='".$exam_id_explode[$ii]."' and exam_tab_subject_id='".$subject_id_explode[$t]."'"));
								$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';
							}		
							$tab_questions_id=substr($question_ids_for_exam,0,-1);
							$queestion_explode_1=explode(',',$tab_questions_id);
							$all_question_ids=array_unique($queestion_explode_1);	
							$count_queestin_ids=count($all_question_ids);									
					
							$Easy=array();
							$Medium=array();
							$Hard=array();
							$Easy_question=array();
							$hard_question=array();
							$Medium_question=array();
							for($JJ=0;$JJ<$count_queestin_ids;$JJ++)
							{

								$query_exam_info=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question where question_id='".$queestion_explode_1[$JJ]."'"));
								
								
								if($query_exam_info['difficulty_level']=='Easy')
								{
									//$Easy[]=$query_exam_info['difficulty_level'];
									$Easy[]=$query_exam_info['total_questions'];
								}
								if($query_exam_info['difficulty_level']=='Medium')
								{
									//$Medium[]=$query_exam_info['difficulty_level'];
									$Medium[]=$query_exam_info['total_questions'];
								}
								if($query_exam_info['difficulty_level']=='Hard')
								{
									//$Hard[]=$query_exam_info['difficulty_level'];
									$Hard[]=$query_exam_info['total_questions'];
								}
								
								
								$total_questions[]=$query_exam_info['total_questions'];
								
								$query_exam_info_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$queestion_explode_1[$JJ]."' and languages_id='".$query_general_setting['g_language_default_id']."'"));
									
								$total_marks[]=$query_exam_info_marks['Marks'];
							}						
							if(empty($Hard))
							{
								$hard_question=0;
							}
							else
							{
								$hard_question= array_sum($Hard);
							}

							if(empty($Medium))
							{
								$Medium_question=0;
							}
							else
							{
								$Medium_question= array_sum($Medium);
							}

							if(empty($Easy))
							{
								$Easy_question=0;
							}
							else
							{
								$Easy_question= array_sum($Easy);
							}
							?>
							<li class="position-item"><a rel="tooltip" data-placement="top" data-original-title="<?php echo '<table>
							<tr><td>Total Questions&nbsp;:&nbsp;'.array_sum($total_questions).'</td></tr>
							<tr><td>Hard Questions&nbsp;:&nbsp;'.$hard_question.'</td></tr>
							<tr><td>Medium Questions&nbsp;:&nbsp;'.$Medium_question.'</td></tr>
							<tr><td>Easy Questions&nbsp;:&nbsp;'.$Easy_question.'</td></tr></table>';?>"><?php echo $query_exam_description['exam_name'];?></a></li>
						<?php 
							unset($total_questions);
							unset($Easy);
							unset($Medium);
							unset($Hard);
							
							} ?> 
							</ul>
									
							

								<?php														         if(strtotime($current_date)>strtotime($query_buy_packages['packges_expiry_date']))
								{
									if($Walet_Balance_amount>=number_format($currency,2))
									{?>						
										

										<a  class="btn btn--black btn--with-shadow" onclick="modal_delete('packages_buy.php?packages_id=<?php echo encrypt_string($row_result['packages_id']);?>')"><?php echo 'Buy Now';?></a>
									<?php }
									else
									{
									?>
										<a href="#" class="btn btn--black btn--with-shadow"><?php echo 'Buy Now';?></a>
									<?php
									}
								}
								else
								{	
									?>
									<a href="#" class="btn btn--black btn--with-shadow"><?php echo 'Already Purchased & Expiry On: '.date_convert_fech($query_buy_packages['packges_expiry_date']);?></a>
								<?php
								}
								?>	







								</div>
							</div>
						</div>
				<?php if($col==3){?>
					</div>
				</div>
			</div>
		</section>
		<?php
						$col=0;		}
		$col++;
	}

	?>	
</div>
	
	
	<!-- Pricing Tables -->

	<section class="bg-blue-lighteen medium-padding120 crumina-pricings">
		<div class="container">
			<div class="row mb60">
				<div class="col-lg-6 col-lg-offset-3 col-md-6 col-md-offset-3 col-sm-12 col-xs-12 align-center">
					<div class="crumina-module crumina-heading">
						<h6 class="heading-sup-title">Our Plans</h6>
						<h2 class="heading-title">Choose Pricing Tables</h2>
					</div>
					<!-- <label class="tgl tgl--text-both">
						<input type="checkbox" checked />
						<span class="js-pricing-switcher" data-on="Annually" data-off="Monthly"></span>
					</label> -->
				</div>
			</div>
			<div class="row">
				<div class="pricing-wrap">
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-green">
							<h2 class="h1 rate">$<span class="price" data-annually="299" data-monthly="29">29</span>.00</h2>
							<h6 class="period">per Month</h6>
							<div class="main-pricing-content">
								<h5 class="pricing-title">Starter</h5>

								<div class="pricing-line bg-green"></div>

								<ul class="pricing-tables-position">
									<li class="position-item del">
										Unlimited Free Update
									</li>
									<li class="position-item">
										Unlimited Disk Dreator
									</li>
									<li class="position-item">
										Unlimited User Support
									</li>
									<li class="position-item del">
										Money Transfer System
									</li>
									<li class="position-item del">
										Unlimited Support
									</li>
								</ul>

								<a href="#" class="btn btn--black btn--with-shadow">
									Order Now
								</a>

							</div>

						</div>
					</div>
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-orange-light">
							<h2 class="h1 rate">$<span class="price" data-annually="499" data-monthly="89">89</span>.99</h2>
							<h6 class="period">per Month</h6>
							<div class="main-pricing-content">
								<h5 class="pricing-title">Unlimited</h5>

								<div class="pricing-line bg-orange-light"></div>

								<ul class="pricing-tables-position">
									<li class="position-item">
										Unlimited Free Update
									</li>
									<li class="position-item">
										Unlimited Disk Dreator
									</li>
									<li class="position-item">
										Unlimited User Support
									</li>
									<li class="position-item">
										Money Transfer System
									</li>
									<li class="position-item">
										Unlimited Support
									</li>
								</ul>

								<a href="#" class="btn btn--orange btn--with-shadow">
									Order Now
								</a>

							</div>

						</div>
					</div>


					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-red">
							<h2 class="h1 rate">$<span class="price" data-annually="199" data-monthly="60">60</span>.99</h2>
							<h6 class="period">per Month</h6>
							<div class="main-pricing-content">
								<h5 class="pricing-title">Premium</h5>

								<div class="pricing-line bg-red"></div>

								<ul class="pricing-tables-position">
									<li class="position-item del">
										Unlimited Free Update
									</li>
									<li class="position-item">
										Unlimited Disk Dreator
									</li>
									<li class="position-item">
										Unlimited User Support
									</li>
									<li class="position-item">
										Money Transfer System
									</li>
									<li class="position-item">
										Unlimited Support
									</li>
								</ul>

								<a href="#" class="btn btn--black btn--with-shadow">
									Order Now
								</a>

							</div>

						</div>
					</div>
				</div>
			</div>



			<div class="row" style="padding-top:100px">
				<div class="pricing-wrap">
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-green">
							<h2 class="h1 rate">$<span class="price" data-annually="299" data-monthly="29">29</span>.00</h2>
							<h6 class="period">per Month</h6>
							<div class="main-pricing-content">
								<h5 class="pricing-title">Starter</h5>

								<div class="pricing-line bg-green"></div>

								<ul class="pricing-tables-position">
									<li class="position-item del">
										Unlimited Free Update
									</li>
									<li class="position-item">
										Unlimited Disk Dreator
									</li>
									<li class="position-item">
										Unlimited User Support
									</li>
									<li class="position-item del">
										Money Transfer System
									</li>
									<li class="position-item del">
										Unlimited Support
									</li>
								</ul>

								<a href="#" class="btn btn--black btn--with-shadow">
									Order Now
								</a>

							</div>

						</div>
					</div>
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-orange-light">
							<h2 class="h1 rate">$<span class="price" data-annually="499" data-monthly="89">89</span>.99</h2>
							<h6 class="period">per Month</h6>
							<div class="main-pricing-content">
								<h5 class="pricing-title">Unlimited</h5>

								<div class="pricing-line bg-orange-light"></div>

								<ul class="pricing-tables-position">
									<li class="position-item">
										Unlimited Free Update
									</li>
									<li class="position-item">
										Unlimited Disk Dreator
									</li>
									<li class="position-item">
										Unlimited User Support
									</li>
									<li class="position-item">
										Money Transfer System
									</li>
									<li class="position-item">
										Unlimited Support
									</li>
								</ul>

								<a href="#" class="btn btn--orange btn--with-shadow">
									Order Now
								</a>

							</div>

						</div>
					</div>


					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-pricing-tables-item pricing-tables-item-colored bg-red">
							<h2 class="h1 rate">$<span class="price" data-annually="199" data-monthly="60">60</span>.99</h2>
							<h6 class="period">per Month</h6>
							<div class="main-pricing-content">
								<h5 class="pricing-title">Premium</h5>

								<div class="pricing-line bg-red"></div>

								<ul class="pricing-tables-position">
									<li class="position-item del">
										Unlimited Free Update
									</li>
									<li class="position-item">
										Unlimited Disk Dreator
									</li>
									<li class="position-item">
										Unlimited User Support
									</li>
									<li class="position-item">
										Money Transfer System
									</li>
									<li class="position-item">
										Unlimited Support
									</li>
								</ul>

								<a href="#" class="btn btn--black btn--with-shadow">
									Order Now
								</a>

							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ... end Pricing Tables -->


	


	
</div>

<!-- Footer -->


<?php include('footer.php');?>