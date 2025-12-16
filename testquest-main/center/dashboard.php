<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-desktop"></i>
					<?php
					if(!empty(CenterDetails($_SESSION['center_id'])[1]))
					{
						echo ucfirst(CenterDetails($_SESSION['center_id'])[1]);
					}?>
					<?php echo constant('TI_MANAGE_HEADING_HOME');?></h3>
				</div>
			</div>
		</div>
	</div>
<?php

include('content-area.php');
?>