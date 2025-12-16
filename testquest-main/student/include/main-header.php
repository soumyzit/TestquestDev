<?php 
$ex_url=explode('?',basename(url()));		
if($ex_url[0]=="objective-exam-terms-and-conditions.php"){ ?>
<body onload="OnLoadData();">
<?php 
} 
else if($ex_url[0]=="subjective-exam-terms-and-conditions.php")
{?>
<body onload="OnLoadData_desc();">
<?php }
else
{?>
<body onload="AjaxWalletFunction();">
<?php }
//print_R($_SESSION);
?>
<div id="main_body">
	<div class="navbar navbar-top navbar-inverse">
		<div class="navbar-inner">
			<div class="container-fluid">
				<a class="brand" href="home.php"><?php 	echo $query_general_setting['g_organization'];
				
				if(!empty(CenterDetails($_SESSION['center_id'])[1]))
				{
					echo '&nbsp;:&nbsp;'.ucfirst(CenterDetails($_SESSION['center_id'])[1]);
				}
				?></a>			
				<ul class="nav pull-right">
					<li class="toggle-primary-sidebar hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-primary"><button type="button" class="btn btn-navbar"><i class="icon-th-list"></i></button></li>
					<li class="hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-top"><button type="button" class="btn btn-navbar"><i class="icon-align-justify"></i></button></li>
				</ul>
				<div class="nav-collapse nav-collapse-top collapse">
            		<ul class="nav pull-right">
						<li class="dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo constant('TI_MAIN_HEADER_ACCOUNT');?> <b class="caret"></b></a>			
							<ul class="dropdown-menu">
								<li class="with-image">
									<div class="avatar">									
									<?php if(avatar($_SESSION['student_id'])==0){?>
										<div class="it_circle">
										<i class="icon-user icon-5x" style="color:#34495E;"></i>
										</div>
										<?php } 
										else{?>
										<div class="it_circle">
										<img id="blah" src="../images/student/avatar/<?php echo avatar($_SESSION['student_id']);?>" alt="<?php echo avatar($_SESSION['student_id']);?>" height="100" />
										</div>							 
									<?php }?>
									</div>
									<span><?php echo "&nbsp;".ucwords(StudentDetails($_SESSION['student_id'])[0].' '.StudentDetails($_SESSION['student_id'])[2]);?></span>
								</li>
								<li class="divider"></li>								
								<li>
									<a href="#">
									<i class="icon-key"></i>&nbsp;&nbsp;<span><?php echo $_SESSION['student_account_number'];?></span></a>
								</li>							
								<li>
									<a href="profile.php"><i class="icon-user"></i>&nbsp;&nbsp;<span><?php echo constant('TI_MAIN_HEADER_PROFILE');?></span></a>
								</li>
								<li>
									<a href="change_password.php"><i class="icon-lock"></i>&nbsp;&nbsp;<span><?php echo constant('TI_MAIN_HEADER_CHANGE_PASSWORD');?></span></a>
								</li>
								<li>
									<a href="wallet-history.php"><i class="fas fa-wallet icon-1x" ></i><span>&nbsp;&nbsp;<?php echo constant('TI_MAIN_HEADER_WALLET_HISTORY');?></span></a>
								</li>
								<li>
									<a href="logout.php"><i class="icon-off"></i>&nbsp;&nbsp;<span><?php echo constant('TI_MAIN_HEADER_LOGOUT');?></span></a>
								</li>
							</ul>
						</li>
					</ul>
					<div id="msg"></div>
					<?php $query_lan=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='".$_SESSION['student_languages_id']."'"));?>
					<ul class="nav pull-right">
						<li class="dropdown">
							<a href="languages.php"><img src="include/languages/<?php echo $_SESSION['student_languages_directory'];?>/images/<?php echo $query_lan['image'];?>">
							<?php echo '&nbsp;'.$_SESSION['student_languages_name'];?></a>      	
						</li>
					</ul>				
					<ul class="nav pull-right">
						<li class="dropdown"><a href="#" >
							<i class="fas fa-user-graduate"></i> <?php echo constant('TI_MAIN_HEADER_STUDENT_PANEL');?> </a>
						</li>
					</ul>				
				</div>
			</div>
		</div>
   </div> 