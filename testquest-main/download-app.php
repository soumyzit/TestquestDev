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

<div class="crumina-stunning-header crumina-stunning-header--small stunning-header--content-inline bg-orange-light">
	<div class="container">
		<div class="stunning-header-content c-white custom-color">
			<div class="inline-items">
				<h4 class="stunning-header-title">Download TestQuest Android App</h4>
			</div>
		</div>
	</div>
</div>

<div class="content-wrapper">



	<!-- Info Boxes -->
<?php $query_about=mysqli_query($con, 'Select * from about where about_status=3 ');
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
						<!--<h5 class="order-number"><?php echo $num;?></h5>-->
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

</div>

<?php include('footer.php');?>