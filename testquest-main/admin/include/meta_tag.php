<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!DOCTYPE html>
<html lang="en">

<head>
	<meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
	<meta name="theme-color" content="#ffffff">
	<meta name="msapplication-TileColor" content="#ffffff">


	<!-- Bootstrap CSS CDN Link -->
	 <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"> -->

	<link rel="stylesheet" href="css/adminfont.css">
	<link href="css/jquery/jquery-ui-1.10.3.custom.css" media="screen" rel="stylesheet" type="text/css" />
	<link href="css/admin.css" media="screen" rel="stylesheet" type="text/css" />
	<!--[if lt IE 9]>
		<script src="../js/html5shiv.js" type="text/javascript"></script>
		<script src="../js/excanvas.js" type="text/javascript"></script>
		<![endif]-->
	<script src="../js/textusintentio.js" type="text/javascript"></script>
	<title><?php echo constant('TI_MANAGE_MATATAG_TITLE') . $query_general_setting['g_title']; ?></title>
	<meta name="description" content="<?php echo $query_general_setting['g_description']; ?>">
	<meta name="keywords" content="<?php echo $query_general_setting['g_keywords']; ?>">
	<?php echo add_my_google_analytics($query_general_setting['g_google_analytics']); ?>

	<!-- Old configuration of CKEditor -->
	<!-- <script src="ckeditor_old/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script> -->
	<!-- <script src="ckeditor_old/ckeditor.js"></script> -->


	<!-- MathType CDN -->
	<script src="https://www.wiris.net/demo/plugins/app/WIRISplugins.js?viewer=image"></script>

	<!-- CKeditor JS local file -->
	<!-- <script src="ckeditor/ckeditor.js"></script> -->

	<!-- CKeditor 4 LTS CDN - (Not Working, asking for license) -->
	<!-- <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>  -->
	<!-- CKeditor 4 Open Source CDN-->
	<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

	<link rel="ckeditor/samples/stylesheet" href="sample.css">
	<link rel="stylesheet" type="text/css" href="../css/all.css">
	<?php echo favicon(); ?>
	<script>
		// Add MathType Plugin from CDN
		CKEDITOR.plugins.addExternal('ckeditor_wiris', 'https://www.wiris.net/demo/plugins/ckeditor/', 'plugin.js');
		// Remove advanced tabs for all editors.
		CKEDITOR.config.removeDialogTabs = 'image:advanced;link:advanced;flash:advanced;creatediv:advanced;editdiv:advanced';
		// Add mathtype plugin
		CKEDITOR.config.extraPlugins = 'ckeditor_wiris';
		// Disabling version check
		CKEDITOR.config.versionCheck = false;
	</script>
	<link rel="stylesheet" media="all" type="text/css" href="../js/timepicker/jquery-ui.css" />
	<script type="text/javascript" src="../js/timepicker/jquery-ui.min.js"></script>
	<script type="text/javascript" src="../js/timepicker/jquery-ui-timepicker-addon.js"></script>

</head>