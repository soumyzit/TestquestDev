<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
		
		<link rel="manifest" href="../favicon/manifest.json">
		<meta name="msapplication-TileColor" content="#ffffff">
		<meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
		<meta name="theme-color" content="#ffffff">
		<?php echo favicon();?>
		<link rel="stylesheet" href="css/studentfont.css">
		<link href="css/jquery/jquery-ui-1.10.3.custom.css" media="screen" rel="stylesheet" type="text/css" />
		<link href="css/student.css" media="screen" rel="stylesheet" type="text/css" />
		<!--[if lt IE 9]>
		<script src="../js/html5shiv.js" type="text/javascript"></script>
		<script src="../js/excanvas.js" type="text/javascript"></script>
		<![endif]-->
		<script src="../js/textusintentio.js" type="text/javascript"></script>	
		<title><?php echo constant('TI_MANAGE_MATATAG_TITLE'). $query_general_setting['g_title'];?></title>
		<meta name="description" content="<?php echo $query_general_setting['g_description'];?>">
		<meta name="keywords" content="<?php echo $query_general_setting['g_keywords'];?>">	
		<?php echo add_my_google_analytics($query_general_setting['g_google_analytics']);?>
		<script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
		<script src="ckeditor/ckeditor.js"></script>
		<link rel="ckeditor/samples/stylesheet" href="sample.css">		
		<link rel="stylesheet" type="text/css" href="../css/all.css">
		<script>
		// Remove advanced tabs for all editors.
		CKEDITOR.config.removeDialogTabs = 'image:advanced;link:advanced;flash:advanced;creatediv:advanced;editdiv:advanced';
		</script>
		
		<script type="text/javascript">
		function AjaxWalletFunction()
		{
			var httpxml;
			try
			{
			  // Firefox, Opera 8.0+, Safari
			  httpxml=new XMLHttpRequest();
			}
			catch (e)
			{
				// Internet Explorer
				try
				{
					httpxml=new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch (e)
				{
					try
					{
						httpxml=new ActiveXObject("Microsoft.XMLHTTP");
					}
					catch (e)
					{
						alert("Your browser does not support AJAX!");
						return false;
					}
				}
			}
			function stateck() 
			{
			   if(httpxml.readyState==4)
			   {
					document.getElementById("msg").innerHTML=httpxml.responseText;
					document.getElementById("msg").style.background='#FFFFFF';
			   }
			}
			var url="wallet_balance.php";			
			url=url+"?sid="+Math.random();
			httpxml.onreadystatechange=stateck;
			httpxml.open("GET",url,true);
			httpxml.send(null);
			tt=timer_function();
		}
		
		function timer_function()
		{
			var refresh=1000; // Refresh rate in milli seconds
			mytime=setTimeout('AjaxWalletFunction();',refresh)
		}
		</script>
		<?php if(isset($_GET['eid']) and isset($_GET['token'])){?>

		<script type="text/javascript">
		function AjaxFunction()
		{
			
		var httpxml;
		try
		  {
		  // Firefox, Opera 8.0+, Safari
		  httpxml=new XMLHttpRequest();
		  }
		catch (e)
		  {
		  // Internet Explorer
				  try
							{
						 httpxml=new ActiveXObject("Msxml2.XMLHTTP");
							}
					catch (e)
							{
						try
					{
					httpxml=new ActiveXObject("Microsoft.XMLHTTP");
					 }
						catch (e)
					{
					alert("Your browser does not support AJAX!");
					return false;
					}
					}
		  }
			function stateck2() 
			{
			  if(httpxml.readyState==4)
			  {
				document.getElementById("activebutton").innerHTML=httpxml.responseText;
				document.getElementById("activebutton").style.background='#FFFFFF';
			  }
			}
			var url="check_exam_status.php?eid=<?php echo $_GET['eid']?>&token=<?php echo $_GET['token']?>";
			url=url+"&sid="+Math.random();
			httpxml.onreadystatechange=stateck2;
			httpxml.open("GET",url,true);
			httpxml.send(null);
			tt=timer_function_ajaxfunction();
		  }

		///////////////////////////
		function timer_function_ajaxfunction(){
		var refresh=1000; // Refresh rate in milli seconds
		mytime=setTimeout('AjaxFunction();',refresh)
		}
		</script>
		<script type="text/javascript">
		function AjaxFunction_desc()
		{

			
		var httpxml;
		try
		  {
		  // Firefox, Opera 8.0+, Safari
		  httpxml=new XMLHttpRequest();
		  }
		catch (e)
		  {
		  // Internet Explorer
				  try
							{
						 httpxml=new ActiveXObject("Msxml2.XMLHTTP");
							}
					catch (e)
							{
						try
					{
					httpxml=new ActiveXObject("Microsoft.XMLHTTP");
					 }
						catch (e)
					{
					alert("Your browser does not support AJAX!");
					return false;
					}
					}
		  }
			function stateck2_desc() 
			{
			  if(httpxml.readyState==4)
			  {
				document.getElementById("activebutton_desc").innerHTML=httpxml.responseText;
				document.getElementById("activebutton_desc").style.background='#FFFFFF';
			  }
			}
			var url="check_exam_status_desc.php?exam_id=<?php echo $_GET['eid']?>&token=<?php echo $_GET['token']?>";
			url=url+"&sid="+Math.random();
			httpxml.onreadystatechange=stateck2_desc;
			httpxml.open("GET",url,true);
			httpxml.send(null);
			tt=timer_function_ajaxfunction_desc();
		  }

		///////////////////////////
		function timer_function_ajaxfunction_desc(){
		var refresh=1000; // Refresh rate in milli seconds
		mytime=setTimeout('AjaxFunction_desc();',refresh)
		}
		</script>
		<?php } ?>

		<script>
		function OnLoadData(){
			AjaxWalletFunction();
			AjaxFunction();
			AjaxFunction_desc(); 
		}
		function OnLoadData_desc(){
			AjaxWalletFunction();

			AjaxFunction_desc(); 
		}
		</script>
<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet"> 
<link rel="stylesheet" href="../bookshelf/css/bookshelf.css">
<script src="../bookshelf/js/hex-rgb.src.js"></script>
<script src="../bookshelf/js/bookshelf.js"></script>  
	</head>