<?php
error_reporting(E_ALL ^ E_NOTICE);
include("mysql_connection.php");
$query_general_setting = mysqli_fetch_array(mysqli_query($con, "select * from general_setting where g_id=1"));
if ($query_general_setting['Home_Page_Status'] != 1) {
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
// if (basename(url()) != "index.php" or basename(url()) != "index.php?log=1") {
// 	$explode_permistion = explode(",", $_SESSION['area_permistion']);
// }

// Check if the session variable exists before trying to access it
if (isset($_SESSION['area_permistion']) && (basename($_SERVER['PHP_SELF']) != "index.php" && basename($_SERVER['PHP_SELF']) != "index.php?log=1")) {
    $explode_permistion = explode(",", $_SESSION['area_permistion']);
}

$query_con = mysqli_fetch_array(mysqli_query($con, "select * from contact_us where con_id=1"));
?>
<?php include('header.php'); ?>
<div class="crumina-stunning-header crumina-stunning-header--small stunning-header--content-inline bg-orange-light">
	<div class="container">
		<div class="stunning-header-content c-white custom-color">
			<div class="inline-items">
				<h4 class="stunning-header-title"><?php echo constant('TI_WEBSITE_BREADCRUMB_HEADING_CONTACTUS'); ?></h4>
			</div>
		</div>
	</div>
</div>


<!-- Skew-row Info Boxes-->

<section class=" c-white not-top-element ">
	<div class="container">
		<div class="row">
			<?php if ($query_con['con_status'] == 1) { ?>
				<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" type="text/javascript"></script>

				<div class="col-lg-6 col-lg-12 col-sm-12 col-xs-12 no-padding">
					<div id="map" style="height: 820px"></div>
					<script>
						var map;

						function initMap() {
							map = new google.maps.Map(document.getElementById('map'), {
								center: {
									lat: <?php echo $query_con['latitude']; ?>,
									lng: <?php echo $query_con['longitude']; ?>
								},
								zoom: 12,
								scrollwheel: false //set to true to enable mouse scrolling while inside the map area
							});
						}
					</script>
					<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $query_con['api_key']; ?>&amp;callback=initMap" async defer></script>
				</div>
			<?php } else {
			?>
				<div class="col-lg-6 col-lg-12 col-sm-12 col-xs-12 medium-padding80">
					<img src="images/img/contact/ab4618ecdede9e0df35b00bacbe57b83.png">
				</div>
			<?php
			}
			?>

			<div class="col-lg-4 col-lg-offset-1 col-md-12 col-sm-12 pt100 pb100">
				<div class="crumina-module crumina-heading">
					<h3 class="heading-title"><?php echo constant('TI_WEBSITE_HOME_HEADING_CONTACTUS'); ?></h3>
					<div class="heading-text" <?php echo constant('TI_WEBSITE_HOME_HEADING_SUB_CONTACTUS'); ?></div>
					</div>
					<div class="widget w-contacts w-contacts--style2 ">
						<?php if ($query_con['con_address'] != "") { ?>
							<div class="contact-item display-flex">
								<svg class="utouch-icon-1 utouch-icon-placeholder-3">
									<use xlink:href="#utouch-icon-placeholder-3"></use>
								</svg>
								<span class="info"><?php echo $query_con['con_address']; ?></span>
							</div>
						<?php } ?>

						<?php if ($query_con['con_phone'] != "" or $query_con['con_fex'] != "") { ?>
							<div class="contact-item display-flex">
								<svg class="utouch-icon-1 utouch-icon-telephone-keypad-with-ten-keys">
									<use xlink:href="#utouch-icon-telephone-keypad-with-ten-keys"></use>
								</svg>
								<div class="info-wrap">
									<?php if ($query_con['con_phone'] != "") { ?>
										<span class="info"><?php echo $query_con['con_phone']; ?> <span>- Office</span></span>
									<?php } ?>
									<?php if ($query_con['con_fex'] != "") { ?>
										<span class="info"><?php echo $query_con['con_fex']; ?> <span>- Fax </span></span>
									<?php } ?>
								</div>
							</div>
						<?php } ?>
						<?php if ($query_con['con_email'] != "") { ?>
							<div class="contact-item display-flex">
								<svg class="utouch-icon-1 utouch-icon-message">
									<use xlink:href="#utouch-icon-message"></use>
								</svg>
								<a href="#" class="info"><?php echo $query_con['con_email']; ?></a>
							</div>
						<?php } ?>
					</div>
				</div>


			</div>
		</div>
</section>



<section class="medium-padding120 align-center bg-rose bg-contactus-1 not-bottom-element">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 col-lg-offset-1 col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
				<div class="crumina-module crumina-heading custom-color c-white align-center">
					<h3 class="heading-title"><?php echo constant('TI_WEBSITE_HOME_HEADING_CONTACTUS_FORM'); ?></h3>
					<h6 class="heading-sup-title faq-102"><img src="images/img/arrow-2.png"></h6>
					<div class="h5 heading-text"><?php echo constant('TI_WEBSITE_HOME_HEADING_SUB_CONTACTUS_FORM'); ?></div>
				</div>
				<!-- Send Message Popup -->


				<form class="contact-form" method="post" action="mailer.php">
					<div class="with-icon">
						<input name="name" placeholder="Your Name" type="text" required="required">
						<svg class="utouch-icon utouch-icon-user">
							<use xlink:href="#utouch-icon-user"></use>
						</svg>
					</div>

					<div class="with-icon">
						<input name="email" placeholder="Email Adress" type="text" required="required">
						<svg class="utouch-icon utouch-icon-message-closed-envelope-1">
							<use xlink:href="#utouch-icon-message-closed-envelope-1"></use>
						</svg>
					</div>

					<div class="with-icon">
						<input class="with-icon" name="phone" placeholder="Phone Number" type="tel" required="required">
						<svg class="utouch-icon utouch-icon-telephone-keypad-with-ten-keys">
							<use xlink:href="#utouch-icon-telephone-keypad-with-ten-keys"></use>
						</svg>
					</div>

					<div class="with-icon">
						<input class="with-icon" name="subject" placeholder="Subject" type="text" required="required">
						<svg class="utouch-icon utouch-icon-icon-1">
							<use xlink:href="#utouch-icon-icon-1"></use>
						</svg>
					</div>

					<div class="with-icon">
						<textarea name="message" required="" placeholder="Your Message" style="height: 180px;"></textarea>
						<svg class="utouch-icon utouch-icon-edit">
							<use xlink:href="#utouch-icon-edit"></use>
						</svg>
					</div>

					<button class="btn btn--green btn--with-shadow full-width">
						<?php echo constant('TI_WEBSITE_HOME_BUTTON_CONTACTUS_FORM'); ?>
					</button>

				</form>




			</div>
		</div>
	</div>
</section>
</div>

<!-- Footer -->


<?php include('footer.php'); ?>