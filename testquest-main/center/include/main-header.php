<?php
$ex_url=explode('?',basename(url()));
?>
<body onload="AjaxWalletFunction();">


	<div id="main_body">
		<div class="navbar navbar-top navbar-inverse">
	<div class="navbar-inner">
		<div class="container-fluid">
			<a class="brand" href="home.php">
			<?php 						
				echo $query_general_setting['g_organization'];
				if(!empty(CenterDetails($_SESSION['center_id'])[1]))
				{
					echo '&nbsp;:&nbsp;'.ucfirst(CenterDetails($_SESSION['center_id'])[1]);
				}
			?>

			</a>
			<!-- the new toggle buttons -->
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
									<?php if(avatar($_SESSION['center_id'])==0){?>
									<div class="it_circle">
									 <i class="icon-user icon-5x" style="color:#34495E;"></i>
									 </div>
									 <?php } 
									 else{?>
									 <div class="it_circle">
									 <img id="blah" src="../images/center/avatar/<?php echo avatar($_SESSION['center_id']);?>" alt="<?php echo avatar($_SESSION['center_id']);?>" height="100" />
									 </div>							 
									<?php }?>
								</div>
								<span><?php echo "&nbsp;".ucwords($_SESSION['name']);?></span>
							</li>
							<li class="divider"></li>
							
								<li><a href="#">
								<i class="icon-key"></i><span>&nbsp;&nbsp;<?php echo $_SESSION['center_account_number'];?></span></a></li>

								<li><a href="profile.php">
								<i class="icon-user"></i><span>&nbsp;&nbsp;<?php echo constant('TI_MAIN_HEADER_PROFILE');?></span></a></li>


								<li><a href="change-password.php">
								<i class="icon-lock"></i><span>&nbsp;&nbsp;<?php echo constant('TI_MAIN_HEADER_CHANGE_PASSWORD');?></span></a></li>
								<li><a href="wallet-history.php"><i class="fas fa-wallet icon-1x" ></i><span>&nbsp;&nbsp;<?php echo constant('TI_MAIN_HEADER_WALLET_HISTORY');?></span></a></li>


								<li><a href="logout.php">
								<i class="icon-off"></i><span>&nbsp;&nbsp;<?php echo constant('TI_MAIN_HEADER_LOGOUT');?></span></a></li>
						</ul>
                	
					</li>
				</ul>	
				<div id="msg"></div>
				<?php $query_lan=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='".$_SESSION['center_languages_id']."'"));?>
				<ul class="nav pull-right">
					<li class="dropdown">
						<a href="languages.php">
						<img src="include/languages/<?php echo $_SESSION['center_languages_directory'];?>/images/<?php echo $query_lan['image'];?>">
						<?php

						echo '&nbsp;'.$_SESSION['center_languages_name'];
						
						?>
						</a>                	
					</li>
				</ul>		

					
                <ul class="nav pull-right">
					<li class="dropdown">
					<a href="#" ><i class="icon-building"></i><?php echo constant('TI_MAIN_HEADER_CENTER_PANEL');?> </a>
					</li>
				</ul>
				
			</div>
		</div>
	</div>
   </div> 

