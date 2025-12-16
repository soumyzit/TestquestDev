<?php 
error_reporting (E_ALL ^ E_NOTICE);
session_start(); // This must be at the very top of your script
include("mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));
date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();
include('english.php');
include("admin/include/function.php");

// if(basename(url())!="index.php" or basename(url())!="index.php?log=1"){
// $explode_permistion=explode(",",$_SESSION['area_permistion']);
// }


// Check if the session variable exists before trying to access it
if (isset($_SESSION['area_permistion']) && (basename($_SERVER['PHP_SELF']) != "index.php" && basename($_SERVER['PHP_SELF']) != "index.php?log=1")) {
    $explode_permistion = explode(",", $_SESSION['area_permistion']);
}

?>
<?php include('header.php');?>

<div class="crumina-stunning-header crumina-stunning-header--small stunning-header--content-inline bg-orange-light">
	<div class="container">
		<div class="stunning-header-content c-white custom-color">
			<div class="inline-items">
				<h4 class="stunning-header-title"><?php echo constant('TI_WEBSITE_BREADCRUMB_HEADING_ABOUT_US');?></h4>
			</div>
		</div>
	</div>
</div>

<div class="content-wrapper">



	<!-- Info Boxes -->
<?php $query_about=mysqli_query($con, 'Select * from about where about_status=1 ');
if(mysqli_num_rows($query_about)>0)
{

?>
	<section class="medium-padding100">
		<div class="container">
			<div class="row">
			<?php 
			$num=1;
			while($about_result=mysqli_fetch_array($query_about)){?>
				<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<div class="crumina-module crumina-info-box info-box--numbers">
						<h5 class="order-number"><?php echo $num;?></h5>
						<h3 class="h5 info-box-title"><?php echo $about_result['about_title']?></h3>
						<p class="info-box-text"><?php echo $about_result['about_text']?></p>
					</div>
				</div>
				<?php 
					$num++;
				} ?>

				
				
			</div>
		</div>
	</section>
<?php } ?>
	<!-- ... end Info Boxes -->


	<!-- Info Boxes -->
<?php $query_story=mysqli_query($con, 'Select * from about_story where story_status=1 order by story_year');
if(mysqli_num_rows($query_story)>0)
{

?>
	<section class="crumina-module crumina-module-slider bg-blue-lighteen medium-padding100">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 col-lg-offset-4 col-md-4 col-md-offset-4 col-sm-12 col-sm-offset-0">
					<div class="crumina-module crumina-heading align-center">
						<h2 class="heading-title"><?php echo constant('TI_WEBSITE_HEADING_ABOUT_US');?></h2>
					</div>
				</div>

				<div class="col-lg-12 col-sm-12 col-md-12">
					<div class="swiper-container pagination-bottom" data-show-items="4">
						<div class="swiper-wrapper">
						<?php 
							$color=1;
							while($story_result=mysqli_fetch_array($query_story)){?>
							<div class="swiper-slide">
								<div class="crumina-module crumina-info-box info-box--time-line">

									<div class="info-box-image bgs-<?php echo $color;?>">				
										<i class="fas <?php echo $story_result['story_fontawesome_icon']?> icon-3x c-white"></i>
										<svg class="utouch-icon utouch-icon-dot-arrow time-line-arrow"><use xlink:href="#utouch-icon-dot-arrow"></use></svg>
									</div>

									<div class="info-box-content">
										<h6 class="timeline-year cs-<?php echo $color;?>"><?php echo $story_result['story_year']?></h6>
										<a href="#" class="h6 info-box-title"><?php echo $story_result['story_title']?></a>
										<p class="info-box-text"><?php echo $story_result['story_smalltext']?>
										</p>
									</div>

								</div>
							</div>
							<?php 
								if($color==12)
								{
									$color=0;
								}

									$color++;
								} ?>

							
							
						</div>

						<!--Prev next buttons-->

						<div class="btn-slider-wrap navigation-center-bottom">

							<div class="btn-prev">
								<svg class="utouch-icon icon-hover utouch-icon-arrow-left-1"><use xlink:href="#utouch-icon-arrow-left-1"></use></svg>
								<svg class="utouch-icon utouch-icon-arrow-left1"><use xlink:href="#utouch-icon-arrow-left1"></use></svg>
							</div>

							<div class="btn-next">
								<svg class="utouch-icon icon-hover utouch-icon-arrow-right-1"><use xlink:href="#utouch-icon-arrow-right-1"></use></svg>
								<svg class="utouch-icon utouch-icon-arrow-right1"><use xlink:href="#utouch-icon-arrow-right1"></use></svg>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php } ?>
	<!-- ... end Info Boxes -->

	

	

	

</div>

<?php include('footer.php');?>