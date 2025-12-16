<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
//print_R($_SESSION);
if(isset($_GET['eid']) and !empty($_GET['eid']) and isset($_GET['token']))
{
	$exam_id=decrypt_string($_GET['eid']);
	$exam_id_take_exam=$_GET['eid'];
	$query_result_main_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT terms_condition,exam_name FROM main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));
}
else
{
	redirect_to('objective-exam-list.php');
}


?>
<link href="css/question.css" media="screen" rel="stylesheet" type="text/css" />
<div class="main-content">
	 <div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-bell-alt"></i><?php echo constant('TI_MAIN_HEADING_TERMSANDCONDITIONS');?> : <?php echo $query_result_main_exam_description['exam_name'];?></h3>
				</div>

			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-bell-alt"></i><?php echo constant('TI_SUB_HEADING1_TERMSANDCONDITIONS');?> </a></li>
				</ul>        
			</div>
			<div class="box-content padded">
				<div class="tab-pane  active" id="list">
					<script>
						function isChecked()
						{					
							if (document.getElementById("exam_chkbox").checked == true) {
							//window.location = 'mainpaper.php?exam_id=<?php echo encrypt_string($exam_id)?>';

								var sw=screen.width;
								var sh=screen.height;


							window.open('objective-exam.php?eid=<?php echo $exam_id_take_exam;?>&token=<?php echo $_GET["token"]?>','PoP_Up','directories=no,titlebar=no,toolbar=no,location=no,status=no,menubar=no,minimizable=no,scrollbars=yes,resizable=no,width='+sw+',height='+sh+'');
							}
							else 
							{
								alert('<?php echo constant("TI_MESSAGE_TERMSANDCONDITIONS_ACCEPTTHETERMS")?>');
								return false; 
							}
						}

						</script>		 
			 

					<table  border="0" width="100%">
						<tr>
							<td><?php echo $query_result_main_exam_description['terms_condition'];?></td>
						</tr>
					</table>
					<hr/>
					<table border="0" width="100%" class="">
						<tbody>
							<tr>
							   <td colspan="2">	
									<div class="area-top-ti clearfix">
										<div class="pull-left header">
											<h3 class="title"> <i class="icon-warning-sign"></i><?php echo constant('TI_HEADING_TERMSANDCONDITIONS_LEGEND');?> </h3>
										</div>
									</div>           
								</td>		   
							</tr>
							<tr>
							   <td>
									<a href="#" class="green"><div><?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_ANSWERED');?></div></a>				
							   </td>
							   <td>
								   <a href="#" class="red"><div> <?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_NOTANSWERED');?></div></a>						 
							   </td>
							</tr>	
							<tr>
							   <td colspan="2">
									&nbsp;		
							   </td>
							  
							</tr>	
							<tr>
							   <td>
									<a href="#" class="orange"><div> <?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_ANSWERED_MARKED');?></div></a>						  
							   </td>
							   <td>
								   <a href="#" class="blue"><div><?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_NOTVISITED');?></div> </a>						 
							   </td>
							</tr>
							<tr>
							   <td colspan="2">
									&nbsp;		
							   </td>
							  
							</tr>	
							<tr>
							   <td>
									<a href="#" class="purpul"><div> <?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_MARKED');?></div></a>						  
							   </td>
							   <td>
												 
							   </td>
							</tr>
						</tbody>
					</table>
					<hr/>
					<table border="0" width="100%" class="">
						<tr>
						  <td width="5%">
							 <form name="form1" method="post" action="">
								<input type="checkbox" name="checkbox" id="exam_chkbox" >
								<label for="checkbox"></label>
							 </form>
						  </td>
						  <td><?php echo constant('TI_TERMSANDCONDITIONS_CHECKBOK_MESSAGE');?></td>
					   </tr>
					   <tr>  
							<td>&nbsp;</td>
							<td style="float:right">								
								<div id="activebutton"></div>
							</td>                 
					   </tr>
					</table>	
					<br/>
			</div>
		</div>
	</div>
</div>
    <?php include("copyright.php");?>        
	</div>
	</div>





</body> 
</html>