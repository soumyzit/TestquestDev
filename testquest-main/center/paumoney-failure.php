<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";
//print_R($_SESSION);
$student_account_number=$_SESSION['center_account_number'];
?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-edit"></i><?php echo constant('TI_MAIN_HEADING_PAYUMONEY_FAILURE');?> </h3>
				</div>
			</div>
		</div>
	</div>
	
			
    <div class="container-fluid padded">
		<div class="box">
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant('TI_SUB_HEADING1_PAYUMONEY_FAILURE');?>  </a></li>
				</ul>
				
			</div>
			<div class="box-content padded">
				<div class="tab-content">		
					<div class="box-content" style="height:100px"><br/>
						<?php
						if(isset($_POST['status'])=='failure')
						{	
							if($_POST['field9']!="")
							{
								echo '<h3 style="color:#888">'.$_POST['field9'].'</h3>';
							}
						}else{echo '<h3 style="color:#888">'.constant('TI_MESSAGE_PAYUMONEY_SORRY').'</h3>';}?>
					                
					</div>            
				</div>
			</div>
		</div>    
	</div>       
    <?php include("copyright.php");?>        
	</div>
</div>
</body>
</html>