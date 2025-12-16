<!-- <body oncontextmenu="return false;" onkeydown="return false;" onmousedown="return false;"> -->
<body>
	<div id="main_body">
		<div class="navbar navbar-top navbar-inverse">
	<div class="navbar-inner">
		<div class="container-fluid">
			<a class="brand" href="home.php">
			<?php 						
				echo $query_general_setting['g_organization']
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
									
									<div class="it_circle">
									 <i class="icon-user icon-5x" style="color:#34495E;"></i>
									 </div>
								</div>
								<span><?php echo "&nbsp;".ucwords($_SESSION['student_username']);?></span>
							</li>
							
							
							
						</ul>
                	
					</li>
				</ul>
				
				

				<?php $query_lan=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='".$_SESSION['student_languages_id']."'"));?>
				<ul class="nav pull-right">
					<li class="dropdown">
						<a>
						<img src="include/languages/<?php echo $_SESSION['student_languages_directory'];?>/images/<?php echo $query_lan['image'];?>">
						<?php

						echo '&nbsp;'.$_SESSION['student_languages_name'];
						
						?>
						</a>                	
					</li>
				</ul>		

					
                <ul class="nav pull-right">
					<li class="dropdown">
					<a href="#" ><i class="icon-building"></i><?php echo constant('TI_MAIN_HEADER_STUDENT_PANEL');?> </a>
					</li>
				</ul>
				
			</div>
		</div>
	</div>
   </div> 