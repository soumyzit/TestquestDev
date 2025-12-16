<?php 
error_reporting (E_ALL ^ E_NOTICE);
include("mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));
if($query_general_setting['Home_Page_Status']!=1)
{
	?>
		<script type="text/javascript">
		var url = 'index.php';
		window.location.href = url;
		</script>
	<?php
}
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
				<h4 class="stunning-header-title"><?php echo constant('TI_WEBSITE_BREADCRUMB_HEADING_OURTEAM');?></h4>
			</div>
		</div>
	</div>
</div>

<div class="content-wrapper">

	<!-- Teammembers -->

	<section class="medium-padding100">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-lg-offset-3 col-md-6 col-md-offset-3 col-sm-12 col-xs-12">
					<div class="crumina-module crumina-heading align-center">
						<h2 class="heading-title"><?php echo constant('TI_WEBSITE_HOME_HEADING_OURTEAM');?></h2>

						<div class="heading-text">&nbsp;<?php //echo constant('TI_WEBSITE_HOME_HEADING_SUB_OURTEAM');?></div>
					</div>
				</div>
				<div class="teammembers-wrap" style="margin-bottom: 30px;">
				<?php
				$rr=1;
				$query=mysqli_query($con,"SELECT * from our_team");
				while($row=mysqli_fetch_array($query))
				{

				?>
					<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" >
						<div class="crumina-module crumina-teammembers-item"  style="margin-bottom: 30px;">
							<div class="teammembers-thumb" style="width: 60px;  height: 60px;  margin-right: 0px;margin-bottom: 0px; ">
								<img src="images/img/our_team/<?php echo $row['our_team_img']?>" alt="team member" style="bottom: 0px;object-fit: cover;   border-radius: 50%;">
							</div>
							<div class="teammember-content" style="padding-top: 15px;padding-left:5px;padding-bottom:20px;">
								<div class="teammembers-item-prof" style="margin-bottom: 10px;"><?php echo $row['our_team_position']?></div>
								<a href="#"  class="h6 teammembers-item-name"><?php echo $row['our_team_name']?></a>
								<p><small><?php echo $row['our_team_desc']?></small></p>
								<ul class="socials socials--round">
			<?php if($row['our_team_facebook_url']!=""){?>
			<li>
				<a href="<?php echo $row['our_team_facebook_url']?>" class="social__item facebook">
					<svg class="utouch-icon" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="1.414"><path d="M15.117 0H.883C.395 0 0 .395 0 .883v14.234c0 .488.395.883.883.883h7.663V9.804H6.46V7.39h2.086V5.607c0-2.066 1.262-3.19 3.106-3.19.883 0 1.642.064 1.863.094v2.16h-1.28c-1 0-1.195.48-1.195 1.18v1.54h2.39l-.31 2.42h-2.08V16h4.077c.488 0 .883-.395.883-.883V.883C16 .395 15.605 0 15.117 0" fill-rule="nonzero"></path></svg>
				</a>
			</li>
			<?php } ?>
			<?php if($row['our_team_twitter_url']!=""){?>
			<li>
				<a href="<?php echo $row['our_team_twitter_url']?>" class="social__item twitter">
					<svg class="utouch-icon" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="1.414"><path d="M16 3.038c-.59.26-1.22.437-1.885.517.677-.407 1.198-1.05 1.443-1.816-.634.37-1.337.64-2.085.79-.598-.64-1.45-1.04-2.396-1.04-1.812 0-3.282 1.47-3.282 3.28 0 .26.03.51.085.75-2.728-.13-5.147-1.44-6.766-3.42C.83 2.58.67 3.14.67 3.75c0 1.14.58 2.143 1.46 2.732-.538-.017-1.045-.165-1.487-.41v.04c0 1.59 1.13 2.918 2.633 3.22-.276.074-.566.114-.865.114-.21 0-.41-.02-.61-.058.42 1.304 1.63 2.253 3.07 2.28-1.12.88-2.54 1.404-4.07 1.404-.26 0-.52-.015-.78-.045 1.46.93 3.18 1.474 5.04 1.474 6.04 0 9.34-5 9.34-9.33 0-.14 0-.28-.01-.42.64-.46 1.2-1.04 1.64-1.7z" fill-rule="nonzero"></path></svg>
				</a>
			</li>
			<?php } ?>
			<?php if($row['our_team_googleplus_url']!=""){?>
			<li>
				<a href="<?php echo $row['our_team_googleplus_url']?>" class="social__item googlePlus">
					<svg class="utouch-icon" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="1.414"><path d="M8.16 6.857V9.6h4.537c-.183 1.177-1.37 3.45-4.537 3.45-2.73 0-4.96-2.26-4.96-5.05s2.23-5.05 4.96-5.05c1.554 0 2.594.66 3.19 1.233l2.17-2.092C12.126.79 10.32 0 8.16 0c-4.423 0-8 3.577-8 8s3.577 8 8 8c4.617 0 7.68-3.246 7.68-7.817 0-.526-.057-.926-.126-1.326H8.16z"></path></svg>
				</a>
			</li>
			<?php } ?>
		</ul>
		
							</div>
						</div>
					</div>
					
		  <?php 
			  if($rr==3)
				{
					$rr=1;					
					echo '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 member-spacer"></div>';
				}
				else
				{
					$rr++;
				}
		  
		  
		  }?>
				</div>
			</div>
		</div>
	</section>

	<!-- ... end Teammembers -->
</div>

<?php include('footer.php');?>