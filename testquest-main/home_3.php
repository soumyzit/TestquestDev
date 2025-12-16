<?php
date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();
include('english.php');
include("admin/include/function.php");
?>

<?php include('header.php'); ?>


<!-- ... End Header -->

<?php
$query_slider = mysqli_query($con, "select * from image_slider where slider_status=1");
if (mysqli_num_rows($query_slider) >= 1) {
?>

	<div class="content-wrapper">
		<!-- Main Slider -->

		<div class="crumina-module crumina-module-slider container-full-width">
			<div class="swiper-container main-slider navigation-center-both-sides" data-effect="fade">

				<!-- Additional required wrapper -->
				<div class="swiper-wrapper">
					<?php

					while ($slider_result = mysqli_fetch_array($query_slider)) {
						if ($slider_result['slider_image_position'] == 1) {
					?>
							<!-- Slides 1-->
							<div class="swiper-slide main-slider-bg-light" style="background-image: url('images/img/slider/<?php echo $slider_result['slider_background_image']; ?>')">
								<div class="container">
									<div class="row table-cell">
										<div class="col-lg-12  col-md-12 col-md-offset-2 col-sm-12 col-sm-offset-0 col-xs-12">
											<div class="slider-content align-center">
												<h1 class="slider-content-title with-decoration" data-swiper-parallax="-100"><?php echo $slider_result['slider_title']; ?></h1>
												<h6 class="slider-content-text" data-swiper-parallax="-200"><?php echo $slider_result['slider_description']; ?></h6>

												<?php if ($slider_result['slider_button_status'] == 1) { ?>
													<div class="main-slider-btn-wrap" data-swiper-parallax="-300">
														<?php if ($slider_result['slider_button_name_1'] != "") { ?>

															<a href="<?php echo $slider_result['slider_button_link_1']; ?>" class="btn btn--yellow btn--with-shadow"><?php echo $slider_result['slider_button_name_1']; ?></a>
														<?php }
														if ($slider_result['slider_button_name_2'] != "") { ?>

															<a href="<?php echo $slider_result['slider_button_link_2']; ?>" class="btn btn-border btn--with-shadow c-primary"><?php echo $slider_result['slider_button_name_2']; ?></a>
														<?php
														} ?>
													</div>
												<?php } ?>
											</div>
										</div>
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
											<div class="slider-thumb" data-swiper-parallax="-100" data-swiper-parallax-duration="600">
												<img src="images/img/slider/<?php echo $slider_result['slider_image']; ?>" alt="slider">
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- Slides end 1-->
						<?php } ?>

						<?php
						if ($slider_result['slider_image_position'] == 2) { ?>
							<div class="swiper-slide thumb-left main-slider-bg-light " style="background-image: url('images/img/slider/<?php echo $slider_result['slider_background_image']; ?>')">
								<div class="container table full-height">
									<div class="row table-cell">
										<div class="col-lg-6 col-sm-12 table-cell">
											<div class="slider-content align-both">
												<h2 class="slider-content-title" data-swiper-parallax="-100"><?php echo $slider_result['slider_title']; ?></h2>
												<h6 class="slider-content-text" data-swiper-parallax="-200"><?php echo $slider_result['slider_description']; ?></h6>
												<?php if ($slider_result['slider_button_status'] == 1) { ?>
													<div class="main-slider-btn-wrap" data-swiper-parallax="-300">
														<?php if ($slider_result['slider_button_name_1'] != "") { ?>

															<a href="<?php echo $slider_result['slider_button_link_1']; ?>" class="btn btn--yellow btn--with-shadow"><?php echo $slider_result['slider_button_name_1']; ?></a>
														<?php }
														if ($slider_result['slider_button_name_2'] != "") { ?>

															<a href="<?php echo $slider_result['slider_button_link_2']; ?>" class="btn btn--lime btn--with-shadow"><?php echo $slider_result['slider_button_name_2']; ?></a>
														<?php
														} ?>
													</div>
												<?php } ?>
											</div>
										</div>
										<div class="col-lg-6 col-sm-12 table-cell">
											<div class="slider-thumb" data-swiper-parallax="-300" data-swiper-parallax-duration="500">
												<img src="images/img/slider/<?php echo $slider_result['slider_image']; ?>" alt="slider">

											</div>
										</div>
									</div>
								</div>
							</div>
						<?php } ?>

						<?php
						if ($slider_result['slider_image_position'] == 3) { ?>
							<div class="swiper-slide main-slider-bg-light" style="background-image: url('images/img/slider/<?php echo $slider_result['slider_background_image']; ?>')">
								<div class="container table">
									<div class="row table-cell">
										<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
											<div class="slider-content align-both">
												<h2 class="slider-content-title" data-swiper-parallax="-100"><?php echo $slider_result['slider_title']; ?></h2>
												<h6 class="slider-content-text" data-swiper-parallax="-200"><?php echo $slider_result['slider_description']; ?></h6>
												<?php if ($slider_result['slider_button_status'] == 1) { ?>
													<div class="main-slider-btn-wrap" data-swiper-parallax="-300">
														<?php if ($slider_result['slider_button_name_1'] != "") { ?>

															<a href="<?php echo $slider_result['slider_button_link_1']; ?>" class="btn btn--yellow btn--with-shadow"><?php echo $slider_result['slider_button_name_1']; ?></a>
														<?php }
														if ($slider_result['slider_button_name_2'] != "") { ?>

															<a href="<?php echo $slider_result['slider_button_link_2']; ?>" class="btn btn--lime btn--with-shadow"><?php echo $slider_result['slider_button_name_2']; ?></a>
														<?php
														} ?>
													</div>
												<?php } ?>
											</div>
										</div>
										<div class="col-lg-6 col-sm-12 table-cell">
											<div class="slider-thumb" data-swiper-parallax="-300" data-swiper-parallax-duration="500">
												<img src="images/img/slider/<?php echo $slider_result['slider_image']; ?>" alt="slider">
											</div>
										</div>
									</div>
								</div>
							</div>

						<?php } ?>


					<?php } ?>





				</div>

				<!--Prev next buttons-->

				<div class="btn-prev with-bg">
					<svg class="utouch-icon icon-hover utouch-icon-arrow-left-1">
						<use xlink:href="#utouch-icon-arrow-left-1"></use>
					</svg>
					<svg class="utouch-icon utouch-icon-arrow-left1">
						<use xlink:href="#utouch-icon-arrow-left1"></use>
					</svg>
				</div>

				<div class="btn-next with-bg">
					<svg class="utouch-icon icon-hover utouch-icon-arrow-right-1">
						<use xlink:href="#utouch-icon-arrow-right-1"></use>
					</svg>
					<svg class="utouch-icon utouch-icon-arrow-right1">
						<use xlink:href="#utouch-icon-arrow-right1"></use>
					</svg>
				</div>

			</div>
		</div>
	<?php } ?>
	<!-- ... end Main Slider -->

	<!-- New Slider -->
	 <!-- Swiper Container -->
    <div class="swiper hero-slider">
        <div class="swiper-wrapper">
            <!-- Slide 1: Main Hero -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1588072432836-e10032774350?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h1>Ace Your Exams with Smart Practice</h1>
                    <p>Access 10,000+ mock tests, chapter-wise quizzes, and full-length exams tailored for classes 6–12.</p>
                    <a href="#" class="cta-button">Start Free Trial</a>
                </div>
            </div>
            
            <!-- Slide 2: Video Learning -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1471&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h1>Master Concepts with Engaging Videos</h1>
                    <p>High-quality video lessons for CBSE, ICSE & State Boards—explain complex topics simply.</p>
                    <a href="#" class="cta-button">Explore Videos</a>
                </div>
            </div>
            
            <!-- Slide 3: JEE/NEET Focus -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1635070041078-e363dbe005cb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h1>Your Ultimate JEE & NEET Companion</h1>
                    <p>Chapter-wise PYQs, full-length mocks, and video lectures by IIT/NIT alumni.</p>
                    <a href="#" class="cta-button">Start JEE/NEET Prep</a>
                </div>
            </div>
            
            <!-- Slide 4: CBSE/ICSE Focus -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h1>CBSE/ICSE Exam Mastery Made Easy!</h1>
                    <p>Strictly syllabus-aligned mock tests, NCERT-based videos, and sample papers with solutions.</p>
                    <a href="#" class="cta-button">Explore CBSE/ICSE Courses</a>
                </div>
            </div>
            
            <!-- Slide 5: State Boards -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h1>Maharashtra, Tamil Nadu, Karnataka & More!</h1>
                    <p>State-board specific mock tests & videos in regional languages.</p>
                    <a href="#" class="cta-button">Select Your State Board</a>
                </div>
            </div>
        </div>
        
        <!-- Navigation buttons -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
    </div>


		<!-- End of new slider -->



	<!-- Zoom Image -->
	<?php
	$query_number = mysqli_fetch_array(mysqli_query($con, "select * from number where number_id=1"));
	if ($query_number['about_status'] == 1) {
	?>
		<section class="bg-primary-color medium-padding120">
			<div class="container">
				<div class="row">
					<?php if (!empty($query_number['about_img_1'])) { ?>
						<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
							<div class="">
								<img src="images/img/number/<?php echo $query_number['about_img_1']; ?>" alt="zoom">
								<!-- <img src="images/img/smartphone.png" alt="smartphone">
						<div class="zoom-round-img">
							<img src="images/img/zoom-img.png" alt="zoom">
						</div> -->
							</div>
						</div>
					<?php } ?>
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="text-align:justify">
						<?php echo $query_number['about_txt']; ?>


					</div>
				</div>
			</div>
		</section>
	<?php } ?>
	<!-- ... end Zoom Image -->



	<!-- Info Boxes -->
	<?php
	$query_feacture = mysqli_query($con, "select * from feacture where status=1");
	if (mysqli_num_rows($query_feacture) > 0) {
	?>
		<section class="bg-blue-lighteen medium-padding120 bg-43 ">
			<div class="container">
				<div class="crumina-module crumina-heading align-center">
					<h2 class="heading-title"><?php echo constant("TI_WEBSITE_HOME_HEADING_KEY_FECTURE"); ?></h2>
					<h6 class="heading-sup-title faq-102"><img src="images/img/arrow.png"></h6>
					<div class="h5 heading-text"><?php echo constant("TI_WEBSITE_HOME_HEADING_SUB_KEY_FECTURE"); ?></div>
				</div>
				<div class="row">
					<?php

					while ($feacture_result = mysqli_fetch_array($query_feacture)) {
					?>
						<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
							<div class="crumina-module crumina-info-box info-box--classic" data-mh="box--classic">

								<div class="info-box-image bg-color-1">
									<?php if ($feacture_result['img_icon'] != "") { ?>
										<img src="images/img/feacture/<?php echo $feacture_result['img_icon']; ?>">
									<?php } ?>

								</div>
								<div class="info-box-content">
									<h5 class="info-box-title"><?php echo $feacture_result['title'] ?></h5>
									<p class="info-box-text"><?php echo $feacture_result['smalltext'] ?></p>
								</div>
							</div>
						</div>

					<?php } ?>
				</div>
			</div>
		</section>
	<?php } ?>
	<!-- ... Info Boxes -->



	<?php
	//$query_number=mysqli_fetch_array(mysqli_query($con,"select * from number where number_id=1"));
	if ($query_number['number_status'] == 1) {
	?>


		<!--<section class=" background-contain bg-number">-->
		<section class="">

			<div class="container">
				<div class="row">
					<div class="counters">
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="crumina-module crumina-counter-item counter-item-colored">
								<div class="counter-numbers counter c-primary">
									<span data-speed="2000" data-refresh-interval="3" data-to="<?php echo $query_number['first_number']; ?>" data-from="2"><?php echo $query_number['first_number']; ?></span>
								</div>
								<h5 class="counter-title"><?php echo $query_number['first_text']; ?></h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="crumina-module crumina-counter-item counter-item-colored">
								<div class="counter-numbers counter c-rose">
									<span data-speed="2000" data-refresh-interval="3" data-to="<?php echo $query_number['second_number']; ?>" data-from="2"><?php echo $query_number['second_number']; ?></span>
								</div>
								<h5 class="counter-title"><?php echo $query_number['second_text']; ?></h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="crumina-module crumina-counter-item counter-item-colored">
								<div class="counter-numbers counter c-red">
									<span data-speed="2000" data-refresh-interval="3" data-to="<?php echo $query_number['third_number']; ?>" data-from="2"><?php echo $query_number['third_number']; ?></span>
									<!-- <div class="units">M+</div> -->
								</div>
								<h5 class="counter-title"><?php echo $query_number['third_text']; ?></h5>
							</div>
						</div>

						<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
							<div class="crumina-module crumina-counter-item counter-item-colored">
								<div class="counter-numbers counter c-green">
									<span data-speed="2000" data-refresh-interval="3" data-to="<?php echo $query_number['four_number']; ?>" data-from="2"><?php echo $query_number['four_number']; ?></span>
									<!-- <div class="units">M+</div> -->
								</div>
								<h5 class="counter-title"><?php echo $query_number['four_text']; ?></h5>
							</div>
						</div>
					</div>
				</div>
				<?php if ($query_number['img_1'] != "" and $query_number['img_2'] != "" and $query_number['img_3'] != "") { ?>

				<?php } ?>
			</div>
		</section>
	<?php } ?>
	<!-- Smartphone Video -->
	<?php
	if ($query_number['youtub_video_status'] == 1) {
	?>
		<section class=" not-top-element medium-padding100 align-center bg-rose">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 col-lg-offset-1 col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-heading custom-color c-white align-center">
							<h3 class="heading-title"><?php echo constant('TI_WEBSITE_HOME_HEADING_YOUTUB') ?></h3>
							<h6 class="heading-sup-title faq-102"><img src="images/img/arrow-2.png"></h6>
							<div class="h5 heading-text"><?php echo constant('TI_WEBSITE_HOME_HEADING_SUB_YOUTUB') ?></div>
						</div>
						<div class="crumina-module crumina-smartphone-video">
							<div class="video-thumb">

								<img src="images/img/video-thumb2.png" alt="video">

								<a href="https://www.youtube.com/watch?v=DeuBlDk1Gok" class="video-control muted js-popup-iframe">

									<img src="images/img/play.png" alt="play">
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ... end Smartphone Video -->

	<?php } ?>








	<!-- Accordion -->
	<?php
	$faq_row = 1;
	$query_faq = mysqli_query($con, "SELECT * FROM faq WHERE faq_status = 1");
	if (mysqli_num_rows($query_faq) > 0) { ?>
		<section class="medium-padding120 bg-42">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="crumina-module crumina-heading align-center">
							<h2 class="heading-title"><?php echo constant('TI_WEBSITE_HOME_HEADING_FAQ'); ?></h2>
							<h6 class="heading-sup-title faq-102"><img src="images/img/arrow-ask.png"></h6>
							<div class="h5 heading-text"><?php echo constant('TI_WEBSITE_HOME_HEADING_SUB_FAQ'); ?></div>
						</div>


						<ul class="crumina-module crumina-accordion" id="accordion">
							<?php

							while ($result_faq = mysqli_fetch_array($query_faq)) {
							?>

								<li class="accordion-panel">
									<div class="panel-heading">
										<a href="#<?php echo 'FAQ-' . $faq_row; ?>" class="accordion-heading collapsed" data-toggle="collapse" data-parent="#accordion" aria-expanded="false">
											<span class="icons">
												<svg class="utouch-icon utouch-icon-add">
													<use xlink:href="#utouch-icon-add"></use>
												</svg>
												<svg class="utouch-icon active utouch-icon-minus">
													<use xlink:href="#utouch-icon-minus"></use>
												</svg>
											</span>
											<span class="ovh title"><?php echo $result_faq['faq_question']; ?></span>
										</a>
									</div>

									<div id="<?php echo 'FAQ-' . $faq_row; ?>" class="panel-collapse collapse" aria-expanded="false" role="tree">
										<div class="panel-info">
											<?php echo $result_faq['faq_answer']; ?>
										</div>
									</div>
								</li>
							<?php
								$faq_row++;
							}
							?>

						</ul>
					</div>


				</div>
			</div>
		</section>
	<?php } ?>

	<!-- ... end Accordion -->









	<!-- Subscribe Form -->
	<script src="js/jquery.min.js"></script>
	<script>
		$(document).ready(function() {
			var delay = 2000;
			$('.btn-js-news').click(function(e) {
				e.preventDefault();

				var email = $('#email').val();
				if (email == '') {
					$('.message_box').html(
						'<span style="color:red;"><?php echo constant("TI_WEBSITE_HOME_NEWSLETTER_MESSAGE_ENTER_EMAIL_ADDRESS") ?></span>'
					);
					$('#email').focus();
					return false;
				}
				if ($("#email").val() != '') {
					if (!isValidEmailAddress($("#email").val())) {
						$('.message_box').html(
							'<span style="color:red;"><?php echo constant("TI_WEBSITE_HOME_NEWSLETTER_MESSAGE_ENTER_EMAIL_ADDRESS_2"); ?></span>'
						);
						$('#email').focus();
						return false;
					}
				}


				$.ajax({
					type: "POST",
					url: "newsletter.php",
					data: "email=" + email,
					beforeSend: function() {
						$('.message_box').html(
							'<img src="images/img/Loader.gif" width="25" height="25"/>'
						);
					},
					success: function(data) {
						setTimeout(function() {
							$('.message_box').html(data);
						}, delay);

					}
				});
			});

		});

		//Email validation Function	
		function isValidEmailAddress(emailAddress) {
			var pattern = /^([a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+(\.[a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+)*|"((([ \t]*\r\n)?[ \t]+)?([\x01-\x08\x0b\x0c\x0e-\x1f\x7f\x21\x23-\x5b\x5d-\x7e\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|\\[\x01-\x09\x0b\x0c\x0d-\x7f\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))*(([ \t]*\r\n)?[ \t]+)?")@(([a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.)+([a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.?$/i;
			return pattern.test(emailAddress);
		};
	</script>
	<section class="bg-green background-contain bg-14 crumina-module crumina-module-subscribe-form">
		<div class="container">
			<div class="row">
				<div class="subscribe-form">
					<div class="subscribe-main-content">
						<img class="subscribe-img" src="images/img/subscribe-img.png" alt="subscribe">

						<div class="col-lg-7 col-md-12 col-sm-12 col-xs-12">
							<div class="crumina-module crumina-heading">
								<h2 class="heading-title"><?php echo constant('TI_WEBSITE_HOME_HEADING_NEWSLETTER'); ?></h2>
								<p class="heading-text"><?php echo constant('TI_WEBSITE_HOME_HEADING_SUB_NEWSLETTER'); ?></p>
							</div>

							<form name="ContactForm" method="post" action="" class="form-inline">
								<input type="email" class="form-control" id="email" placeholder="<?php echo constant('TI_WEBSITE_HOME_NEWSLETTER_PLACEHOLDER'); ?>" name="email">
								<button class="btn btn--green-light btn-js-news"><?php echo constant('TI_WEBSITE_HOME_NEWSLETTER_BUTTON'); ?></button>
							</form>

							<div class="message_box" style="margin:10px 0px;text-align:center"></div>
						</div>

					</div>
					<div class="subscribe-layer"></div>
				</div>
			</div>
		</div>
	</section>

	<!-- End Subscribe Form -->




	<!-- Curriculum Events -->
	<?php
	$query_exam_covered = mysqli_query($con, "SELECT * FROM exam_covered WHERE exam_covered_status = 1");
	if (mysqli_num_rows($query_exam_covered) > 0) { ?>
		<section class="crumina-module crumina-module-slider  bg-yellow">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<h3><?php echo constant('TI_WEBSITE_HOME_HEADING_EXAMS_COVERED'); ?></h3>

						<div class="swiper-container top-navigation" data-show-items="6" style="padding-top:120px">
							<div class="swiper-wrapper">
								<?php
								while ($result_exam_covered = mysqli_fetch_array($query_exam_covered)) {
								?>

									<div class="swiper-slide">
										<a class="clients-item" href="<?php echo $result_exam_covered['URL']; ?>">
											<span class="clients-images">
												<?php if ($result_exam_covered['img_1'] != '') { ?>
													<img src="images/img/exam_corved/<?php echo $result_exam_covered['img_1']; ?>" class="grayscale" alt="logo">
												<?php } ?>

												<?php if ($result_exam_covered['img_1'] != '' and $result_exam_covered['img_2'] != '') { ?>
													<img src="images/img/exam_corved/<?php echo $result_exam_covered['img_2']; ?>" class="hover" alt="logo">
												<?php } ?>
											</span>
										</a>
									</div>
								<?php } ?>
							</div>
							<div class="btn-slider-wrap navigation-top-right">

								<div class="btn-prev">
									<svg class="utouch-icon icon-hover utouch-icon-arrow-left-1">
										<use xlink:href="#utouch-icon-arrow-left-1"></use>
									</svg>
									<svg class="utouch-icon utouch-icon-arrow-left1">
										<use xlink:href="#utouch-icon-arrow-left1"></use>
									</svg>
								</div>

								<div class="btn-next">
									<svg class="utouch-icon icon-hover utouch-icon-arrow-right-1">
										<use xlink:href="#utouch-icon-arrow-right-1"></use>
									</svg>
									<svg class="utouch-icon utouch-icon-arrow-right1">
										<use xlink:href="#utouch-icon-arrow-right1"></use>
									</svg>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="bg-children" style="height:250px;"></div>
			<!-- <img src="images/img/child.png"> -->
		</section>
	<?php } ?>
	<!-- ... end Curriculum Events -->






	<!-- Clients Block -->



	<!-- ... end Clients Block -->
	</div>




										
	<!-- Footer -->

	<?php include('footer.php'); ?>