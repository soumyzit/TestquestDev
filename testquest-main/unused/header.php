<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title><?php echo $query_general_setting['g_title'];?></title>
	<meta name="description" content="<?php echo $query_general_setting['g_description'];?>">
	<meta name="keywords" content="<?php echo $query_general_setting['g_keywords'];?>">	
	<?php echo add_my_google_analytics($query_general_setting['g_google_analytics']);?>
<link rel="apple-touch-icon" sizes="180x180" href="https://www.eedumaster.com/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://www.eedumaster.com/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://www.eedumaster.com/favicon/favicon-16x16.png">
<link rel="manifest" href="https://www.eedumaster.com/favicon/site.webmanifest">
<link rel="mask-icon" href="https://www.eedumaster.com/favicon/safari-pinned-tab.svg" color="#5bbad5">
<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">
	
	

	<link rel="stylesheet" href="css/entypo.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/theme-styles.css">
	<link rel="stylesheet" type="text/css" href="css/blocks.css">
	<link rel="stylesheet" type="text/css" href="css/widgets.css">
	<link rel="stylesheet" type="text/css" href="css/table-style-1.css">
	<link rel="stylesheet" type="text/css" href="css/all.css" media="screen"/>
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
	<!--External fonts-->
	<link rel="stylesheet" type="text/css" href="css/all.css">
	<link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700,900" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Baloo+Paaji" rel="stylesheet">

	<!-- Styles for Plugins -->
	<link rel="stylesheet" type="text/css" href="css/swiper.min.css">

	<!--Styles for RTL-->


	
<link rel="stylesheet" href="plugin/whatsapp-chat-support.css">
<link rel="stylesheet" href="plugin/components/Font Awesome/css/font-awesome.min.css">



<!-- Default Statcounter code for Oesproplus.Demo
http://oesproplus.onlineexam.website/demo/ -->
<script type="text/javascript">
var sc_project=12095599; 
var sc_invisible=1; 
var sc_security="f235ba83"; 
</script>
<script type="text/javascript"
src="https://www.statcounter.com/counter/counter.js"
async></script>
<noscript><div class="statcounter"><a title="Web Analytics"
href="https://statcounter.com/" target="_blank"><img
class="statcounter"
src="https://c.statcounter.com/12095599/0/f235ba83/1/"
alt="Web Analytics"></a></div></noscript>
<!-- End of Statcounter Code -->
</head>
<body class="crumina-grid">

<!-- Preloader -->

<div id="hellopreloader" style="display: block; position: fixed;z-index: 99999;top: 0;left: 0;width: 100%;height: 100%;min-width: 100%;background: #f89101 url(images/img/loader/loader.gif) center center no-repeat;background-size: 412px;opacity: 1;"></div>

<!-- ... end Preloader -->

<!-- Header -->

<header class="header header--dark header-has-topbar bg-40" id="site-header">

	<div class="header-lines-decoration">
		<span class="bg-secondary-color"></span>
		<span class="bg-blue"></span>
		<span class="bg-blue-light"></span>
		<span class="bg-orange-light"></span>
		<span class="bg-red"></span>
		<span class="bg-green"></span>
		<span class="bg-secondary-color"></span>
	</div>

	<div class="top-bar  bg-37">
		<div class="container">

			<div class="top-bar-contact">
				
				<div class="contact-item">
					<?php echo $query_general_setting['g_day_time'];?>
				</div>

				<div class="contact-item">
					<svg class="utouch-icon utouch-icon-telephone-keypad-with-ten-keys"><use xlink:href="#utouch-icon-telephone-keypad-with-ten-keys"></use></svg>
					<span><?php echo $query_general_setting['g_phone'];?></span>
				</div>
                
				<div class="contact-item">
					<svg class="utouch-icon utouch-icon-letter"><use xlink:href="#utouch-icon-letter"></use></svg>
					<a href="#"><?php echo $query_general_setting['g_email']; ?></a>
				</div>

			</div>

			<div class="follow_us">
				<?php if( $query_general_setting['g_center_button']==1){?>
				<a href="center/index.php" class="btn-header btn--green" style="margin-bottom: 20px; margin-left: 0;color:#ffffff"><?php echo constant("TI_WEBSITE_HEADER_BUTTON_CENTER");?></a>
				<?php } ?>
				<?php if( $query_general_setting['g_faculty_button']==1){?>
				<a href="faculty/index.php" class="btn-header btn--lime" style="margin-bottom: 20px; margin-left: 0;color:#ffffff"><?php echo constant("TI_WEBSITE_HEADER_BUTTON_FACULTY");?></a>
				<?php } ?>

				<?php if( $query_general_setting['g_student_button']==1){?>
				<a href="student/index.php" class="btn-header btn--orange-light" style="margin-bottom: 20px; margin-left: 0;color:#ffffff"><?php echo constant("TI_WEBSITE_HEADER_BUTTON_STUDENT");?></a>
				<?php } ?>
			</div>

			<a href="#" class="top-bar-close" id="top-bar-close-js">
				<svg class="utouch-icon utouch-icon-cancel-1"><use xlink:href="#utouch-icon-cancel-1"></use></svg>
			</a>

		</div>
	</div>

	<div class="container ">

		<a href="#" id="top-bar-js" class="top-bar-link"><svg class="utouch-icon utouch-icon-arrow-top"><use xlink:href="#utouch-icon-arrow-top"></use></svg></a>

		<div class="header-content-wrapper ">

			<div class="site-logo">
				<a href="index.php" class="full-block"></a>
				<?php if($query_general_setting['g_website_logo']){?>
				<img src="images/img/logo/<?php echo $query_general_setting['g_website_logo'];?>" alt="eEdumaster" style="max-height:200px; max-width:200px;">
				<?php } else{?>
				<img src="images/img/logo/default/tilogo.png" alt="eEdumaster" style="max-height:200px; max-width:200px;">

				<?php } ?>
		
			</div>

			<nav id="primary-menu" class="primary-menu primary-menu--dark">

				<!-- menu-icon-wrapper -->

				<a href='javascript:void(0)' id="menu-icon-trigger" class="menu-icon-trigger showhide">
					<span class="mob-menu--title"><?php echo constant('TI_WEBSITE_HEADER_HEADING_MENU');?></span>
					<span id="menu-icon-wrapper" class="menu-icon-wrapper">
						<svg width="1000px" height="1000px">
							<path id="pathD" d="M 300 400 L 700 400 C 900 400 900 750 600 850 A 400 400 0 0 1 200 200 L 800 800"></path>
							<path id="pathE" d="M 300 500 L 700 500"></path>
							<path id="pathF" d="M 700 600 L 300 600 C 100 600 100 200 400 150 A 400 380 0 1 1 200 800 L 800 200"></path>
						</svg>
					</span>
				</a>

				<ul class="primary-menu-menu bg-40">
					<li class=""><a href="index.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_HOME');?></a></li>
					<li class=""><a href="about-us.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_ABOUT_US');?></a></li>
					<li class=""><a href="our-team.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_OUR_TEAM');?></a></li>
					<li class=""><a href="blog.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_BLOG');?></a></li>
					<li class=""><a href="contacts.php"><?php echo constant('TI_WEBSITE_HEADER_MANUE_CONTACT_US');?></a></li>
				</ul>
				
			</nav>
		</div>

	</div>

</header>
<div class="header-spacer"></div>