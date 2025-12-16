<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
		<link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="../favicon/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="../favicon/favicon-16x16.png">
		<link rel="manifest" href="../favicon/site.webmanifest">
		<link rel="mask-icon" href="../favicon/safari-pinned-tab.svg" color="#5bbad5">
		<meta name="msapplication-TileColor" content="#da532c">
		<meta name="theme-color" content="#ffffff">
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
		<script src="ckeditor/ckeditor.js"></script>


		<link rel="ckeditor/samples/stylesheet" href="sample.css">
		<!-- <link rel="ckeditor/samples/css" href="sample.css"> -->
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

			///////////////////////////
			function timer_function()
			{
				var refresh=1000; // Refresh rate in milli seconds
				mytime=setTimeout('AjaxWalletFunction();',refresh)
			}






		</script>

<script type="text/javascript">
function PracticeAjaxFunction()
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
	function stateck3() 
    {
	  if(httpxml.readyState==4)
      {
		document.getElementById("practiceactivebutton").innerHTML=httpxml.responseText;
		document.getElementById("practiceactivebutton").style.background='#FFFFFF';
      }
    }
	var url="check_practice_exam_status.php?exam_id=<?php echo $_GET['exam_id']?>&token=<?php echo $_GET['token']?>";
	url=url+"&sid="+Math.random();
	httpxml.onreadystatechange=stateck3;
	httpxml.open("GET",url,true);
	httpxml.send(null);
	tt=timer_function();
  }

///////////////////////////
function timer_function(){
var refresh=1000; // Refresh rate in milli seconds
mytime=setTimeout('PracticeAjaxFunction();',refresh)
}
</script>



<script>
function OnLoadData(){
    AjaxWalletFunction();   
	PracticeAjaxFunction();
	
   
}
</script>
	</head>