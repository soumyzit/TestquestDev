<?php include('login_check.php');?>
<div class="sidebar-background">
	<div class="primary-sidebar-background">
	</div>
</div>
<div class="primary-sidebar">

<?php

if($query_general_setting['g_logo']!="")
{
?>	

    <br />
    <div style="text-align:center;">
    	<a href="dashboard.php"><img src="../images/logo/<?php echo $query_general_setting['g_logo'];?>"  style="max-height:200px; max-width:200px;"/> </a>
    </div>
   	<br />
<?php }else{?>

<br />
    <div style="text-align:center;">
    	<a href="dashboard.php"><img src="../images/logo/defaultlogo/your-logo.png"  style="max-height:200px; max-width:200px;"/> </a>
    </div>
   	<br />
<?php 
	}
	?>
	<ul class="nav nav-collapse collapse nav-collapse-primary">        


			<?php
			if(basename(url())=="dashboard.php")//1
			{ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
					<span class="glow"></span>
					<a href="dashboard.php" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_DASHBOARD');?>">
					
					<i class="fas fa-chalkboard-teacher icon-1x"></i>
					<span><?php echo constant('TI_LEFT_MENU_DASHBOARD');?> </span>
					</a>
				</li>

				<?php
				if(basename(url())=="subject.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="subject.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SUBJECT');?>">
				<i class="fas fa-book icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_SUBJECT');?> </span>
				</a>
				</li>
				<?php	
			
				if($ex_url[0]=="examevaluate.php" or $ex_url[0]=="student-exam-list.php" or $ex_url[0]=="check-exam.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="examevaluate.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_EXAM_EVALUATE');?>">
				<i class="fas fa-pen-fancy icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_EXAM_EVALUATE');?> </span>
				</a>
				</li>

				<?php 

				if(basename(url())=="contact.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
				<span class="glow"></span>
				<a href="contact.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_CONTACTUS');?>">
				<i class="fas fa-envelope-open-text icon-1x"></i>				
				<span><?php echo constant('TI_LEFT_MENU_CONTACTUS');?> </span>
				</a>
				</li>
				<?php
				if(basename(url())=="languages.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_first" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SETTINGS');?>">
				<i class="icon-cogs icon-1x"></i>                
				<span><?php echo constant('TI_LEFT_MENU_SETTINGS');?> <i class="icon-caret-down"></i></span>
				</a>
				<ul id="settings_submenu_first" class="collapse">			
				<li class="">
				<a href="languages.php"><i class="fas fa-language"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_LANGUAGES');?></a>
				</li>
				</ul>
				</li>
		
				
	</ul>
	
</div>