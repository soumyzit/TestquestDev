<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title><?php echo $query_general_setting['g_title']; ?></title>
	<meta name="description" content="<?php echo $query_general_setting['g_description']; ?>">
	<meta name="keywords" content="<?php echo $query_general_setting['g_keywords']; ?>">
	<?php echo add_my_google_analytics($query_general_setting['g_google_analytics']); ?>
	<link rel="apple-touch-icon" sizes="180x180" href="https://www.testquest.in/favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="https://www.testquest.in/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="https://www.testquest.in/favicon/favicon-16x16.png">
	<link rel="manifest" href="https://www.testquest.in/favicon/site.webmanifest">
	<link rel="mask-icon" href="https://www.testquest.in/favicon/safari-pinned-tab.svg" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#da532c">
	<meta name="theme-color" content="#ffffff">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Saira:ital,wght@0,100..900;1,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="css/entypo.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/theme-styles.css">
	<link rel="stylesheet" type="text/css" href="css/blocks.css">
	<link rel="stylesheet" type="text/css" href="css/widgets.css">
	<link rel="stylesheet" type="text/css" href="css/table-style-1.css">
	<link rel="stylesheet" type="text/css" href="css/all.css" media="screen" />
	<!-- <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet"> -->


	<link rel="stylesheet" type="text/css" href="css/style.css">
	<!--External fonts-->
	<!-- <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700,900" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Baloo+Paaji" rel="stylesheet"> -->

	<!-- Styles for Plugins -->
	<!-- <link rel="stylesheet" type="text/css" href="css/swiper.min.css"> -->

	<!-- Swiper JS CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

	<!--Styles for RTL-->



	<link rel="stylesheet" href="plugin/whatsapp-chat-support.css">
	<link rel="stylesheet" href="plugin/components/Font Awesome/css/font-awesome.min.css">



	<!-- Default Statcounter code for Oesproplus.Demo
http://oesproplus.onlineexam.website/demo/ -->
	<script type="text/javascript">
		var sc_project = 12095599;
		var sc_invisible = 1;
		var sc_security = "f235ba83";
	</script>
	<script type="text/javascript" src="https://www.statcounter.com/counter/counter.js" async></script>
	<noscript>
		<div class="statcounter"><a title="Web Analytics"
				href="https://statcounter.com/" target="_blank"><img
					class="statcounter"
					src="https://c.statcounter.com/12095599/0/f235ba83/1/"
					alt="Web Analytics"></a></div>
	</noscript>
	<!-- End of Statcounter Code -->
</head>

<body class="crumina-grid">

	<!-- Preloader -->

	<!-- <div id="hellopreloader" style="display: block; position: fixed;z-index: 99999;top: 0;left: 0;width: 100%;height: 100%;min-width: 100%;background: #f89101 url(images/img/loader/loader.gif) center center no-repeat;background-size: 412px;opacity: 1;"></div> -->
	<!-- <div id="hellopreloade" style="display: block; position: fixed;z-index: 99999;top: 0;left: 0;width: 100%;height: 100%;min-width: 100%;background:rgba(248, 145, 1, 0.1) url(images/img/loader/loader.gif) center center no-repeat;background-size: 412px;opacity: 1;"></div> -->

	<!-- ... end Preloader -->

	<!-- Header -->

	<header class="header header-has-topbar" id="site-header">

		<!-- <div class="header-lines-decoration">
			<span class="bg-secondary-color"></span>
			<span class="bg-blue"></span>
			<span class="bg-blue-light"></span>
			<span class="bg-orange-light"></span>
			<span class="bg-red"></span>
			<span class="bg-green"></span>
			<span class="bg-secondary-color"></span>
		</div> -->

		<div class="top-bar">
			<div class="container">
				<div class="flex">

					<div class="top-bar-contact">

						<div class="contact-item">
							<svg data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
							</svg>
							<?php echo $query_general_setting['g_day_time']; ?>
						</div>

						<div class="contact-item">
							<svg data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"></path>
							</svg>
							<span><?php echo $query_general_setting['g_phone']; ?></span>
						</div>

						<div class="contact-item">
							<svg data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"></path>
							</svg>
							<a href="#"><?php echo $query_general_setting['g_email']; ?></a>
						</div>

					</div>

					<div class="follow_us">
						<?php if ($query_general_setting['g_center_button'] == 1) { ?>
							<a href="center/index.php" class="btn-header btn--green"><?php echo constant("TI_WEBSITE_HEADER_BUTTON_CENTER"); ?></a>
						<?php } ?>
						<?php if ($query_general_setting['g_faculty_button'] == 1) { ?>
							<a href="faculty/index.php" class="btn-header btn--lime"><?php echo constant("TI_WEBSITE_HEADER_BUTTON_FACULTY"); ?></a>
						<?php } ?>

						<?php if ($query_general_setting['g_student_button'] == 1) { ?>
							<a href="student/index.php" class="btn-header btn--orange-light"><?php echo constant("TI_WEBSITE_HEADER_BUTTON_STUDENT"); ?></a>
						<?php } ?>
					</div>

					<a href="#" class="top-bar-close" id="top-bar-close-js">
						<svg class="utouch-icon utouch-icon-cancel-1">
							<use xlink:href="#utouch-icon-cancel-1"></use>
						</svg>
					</a>

				</div>
			</div>
		</div>

		<div class="container ">

			<a href="#" id="top-bar-js" class="top-bar-link">
				<svg class="utouch-icon utouch-icon-arrow-top">
					<use xlink:href="#utouch-icon-arrow-top"></use>
				</svg>
			</a>

			<div class="header-content-wrapper ">

				<div class="site-logo">
					<a href="index.php" class="full-block"></a>
					<?php if ($query_general_setting['g_website_logo']) { ?>
						<img src="images/img/logo/<?php echo $query_general_setting['g_website_logo']; ?>" alt="TestQuest" style="max-height:200px; max-width:180px;">
					<?php } else { ?>
						<h2>TestQUest</h2>
					<?php } ?>

				</div>

				<nav id="primary-menu" class="primary-menu">

					<!-- menu-icon-wrapper -->

					<a href='javascript:void(0)' id="menu-icon-trigger" class="menu-icon-trigger showhide">
						<span class="mob-menu--title"><?php echo constant('TI_WEBSITE_HEADER_HEADING_MENU'); ?></span>
						<span id="menu-icon-wrapper" class="menu-icon-wrapper">
							<svg width="1000px" height="1000px">
								<path id="pathD" d="M 300 400 L 700 400 C 900 400 900 750 600 850 A 400 400 0 0 1 200 200 L 800 800"></path>
								<path id="pathE" d="M 300 500 L 700 500"></path>
								<path id="pathF" d="M 700 600 L 300 600 C 100 600 100 200 400 150 A 400 380 0 1 1 200 800 L 800 200"></path>
							</svg>
						</span>
					</a>

					<ul class="primary-menu-menu">
						<li class=""><a href="index.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_HOME'); ?></a></li>
						<li class=""><a href="download-app.php">Download App</a></li>
						<!--
					<li class=""><a href="about-us.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_ABOUT_US'); ?></a></li>
					<li class=""><a href="our-team.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_OUR_TEAM'); ?></a></li>
					<li class=""><a href="blog.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_BLOG'); ?></a></li>
					-->
						<li class=""><a href="contacts.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_CONTACT_US'); ?></a></li>
					</ul>

				</nav>
			</div>

		</div>

	</header>
	<div class="header-spacer"></div>