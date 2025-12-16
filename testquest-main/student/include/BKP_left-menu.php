<?php include('login_check.php');?>
<div class="sidebar-background">
	<div class="primary-sidebar-background"></div>
</div>
<div class="primary-sidebar">
<?php


if(!empty(CenterDetails($_SESSION['center_id'])[4]))
{?>	
	<br />
	<div style="text-align:center;">
		<a href="dashboard.php"><img src="../images/center/logo/<?php echo CenterDetails($_SESSION['center_id'])[4];?>"  style="max-height:200px; max-width:200px;"/> </a>
	</div>
	<br />
<?php
	
}
else
{
	 if($query_general_setting['g_logo']!="")
	{
	?>
		<br />
		<div style="text-align:center;">
			<a href="dashboard.php"><img src="../images/logo/<?php echo $query_general_setting['g_logo'];?>"  style="max-height:200px; max-width:200px;"/> </a>
		</div>
		<br />
	<?php 
	}
	else
	{?>
		<br />
		<div style="text-align:center;">
			<a href="dashboard.php"><img src="../images/logo/defaultlogo/your-logo.png"  style="max-height:100px; max-width:100px;"/> </a>
		</div>
		<br />
	<?php 
	}

}
	?>
	<ul class="nav nav-collapse collapse nav-collapse-primary">        
	<?php
		if($ex_url[0]=="dashboard.php")//1
		{ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			<a href="dashboard.php" rel="tooltip" data-placement="right" 
			data-original-title="<?php echo constant('TI_LEFT_MENU_DASHBOARD');?>">
			<i class="icon-desktop icon-1x"></i>                  
			<span><?php echo constant('TI_LEFT_MENU_DASHBOARD');?> </span>
			</a>
		</li>	
		<?php
		if($ex_url[0]=="e-book.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
		<span class="glow"></span>
		<a href="e-book.php" rel="tooltip" data-placement="right" 
		data-original-title="<?php echo constant('TI_LEFT_MENU_E_BOOKS');?>">
		<i class="fas fa-book-reader icon-1x"></i>                  
		<span><?php echo constant('TI_LEFT_MENU_E_BOOKS');?></span>
		</a>
		</li>
	<?php			
		if(basename(url())=="exam-packages.php" or basename(url())=="exam-buy.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			<a class="accordion-toggle  " data-toggle="collapse" href="#exam_buy" rel="tooltip" data-placement="right" data-original-title="<?php echo constant('TI_LEFT_MENU_HEADING_BUY_EXAM');?>"><i class="fas fa-box icon-1x"></i> <span><?php echo constant('TI_LEFT_MENU_HEADING_BUY_EXAM');?> <i class="icon-caret-down"></i></span></a>
			<ul id="exam_buy" class="collapse">			
				<li class=""><a href="exam-packages.php"><i class="fas fa-box-open icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_BUY_EXAM_PACKAGES');?></a></li>
				<li class=""><a href="exam-buy.php"><i class="fab fa-first-order icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_BUY_EXAM_SINGLE');?></a></li>
			</ul>
		</li>
	<?php			
		if($ex_url[0]=="objective-exam-list.php" or $ex_url[0]=="objective-exam-terms-and-conditions.php" or 
		$ex_url[0]=="subjective-exam-list.php" or 	
		$ex_url[0]=="subjective-exam-terms-and-conditions.php" or 
		$ex_url[0]=="practice_test_list.php" or 
		$ex_url[0]=="pterms_and_pconditions.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_exam" rel="tooltip" data-placement="right" data-original-title="<?php echo constant('TI_LEFT_MENU_EXAM');?>"><i class="fab fa-elementor  icon-1x"></i> <span><?php echo constant('TI_LEFT_MENU_EXAM');?> <i class="icon-caret-down"></i></span></a>
			<ul id="settings_submenu_exam" class="collapse">			
				<li class="">
					<a href="objective-exam-list.php"><i class="fas fa-bullseye icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_OBJECTIVE');?></a>
				</li>
				<li class="">
					<a href="subjective-exam-list.php"><i class="fas fa-pencil-ruler icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_SUBJECTIVE');?></a>
				</li> 
				<li class="">
					<a href="practice_test_list.php"><i class="fab fa-red-river icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_PRACTICE');?></a>
				</li>
			</ul>
		</li>
	<?php			
		if(basename(url())=="practice_test_result_list.php" or $ex_url[0]=="history-practice-result.php" or $ex_url[0]=="objective-exam-result.php" or $ex_url[0]=="objective-exam-result-details.php" or $ex_url[0]=="objective-exam-result-view.php" or $ex_url[0]=="subjective-result-list.php" or $ex_url[0]=="subjective-result-details.php" or $ex_url[0]=="subjective-result-view.php" ){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_result" rel="tooltip" data-placement="right" data-original-title="<?php echo constant('TI_LEFT_MENU_EXAM_RESULT');?>"><i class="fab fa-resolving icon-1x"></i><span><?php echo constant('TI_LEFT_MENU_EXAM_RESULT');?> <i class="icon-caret-down"></i></span></a>
			<ul id="settings_submenu_result" class="collapse">			
				<li class="">
					<a href="objective-exam-result.php"><i class="fas fa-bullseye icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_RESULT_OBJECTIVE');?></a>
				</li>
				<li class="">
					<a href="subjective-result-list.php"><i class="fas fa-pencil-ruler icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_RESULT_SUBJECTIVE');?></a>
				</li> 
				<li class="">
					<a href="practice_test_result_list.php"><i class="fab fa-red-river icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_RESULT_PRACTICE');?></a>
				</li> 
			</ul>
		</li>
	<?php			
		if($ex_url[0]=="payumoney-wallet-deposite.php" or $ex_url[0]=="paypal-wallet-deposite.php" or $ex_url[0]=="paypal-failure.php" or $ex_url[0]=="paypal-success.php" or $ex_url[0]=="paumoney-failure.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_second" rel="tooltip" data-placement="right" 
			data-original-title="<?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES');?>">
			<i class="icon-google-wallet icon-1x"></i>                
			<span><?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES');?> <i class="icon-caret-down"></i></span></a>
			<ul id="settings_submenu_second" class="collapse">			
				<li class="">
					<a href="payumoney-wallet-deposite.php"><i class="icon-pied-piper"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES_PAYUMONEY');?></a>
				</li>
				<li class="">
					<a href="paypal-wallet-deposite.php"><i class="icon-paypal"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES_PAYPAL');?></a>
				</li> 			
			</ul>
		</li>
	<?php
		if(basename(url())=="languages.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_first" rel="tooltip" data-placement="right" 
			data-original-title="<?php echo constant('TI_LEFT_MENU_SETTINGS');?>">
			<i class="icon-cogs icon-1x"></i>                
			<span><?php echo constant('TI_LEFT_MENU_SETTINGS');?> <i class="icon-caret-down"></i></span></a>
			<ul id="settings_submenu_first" class="collapse">			
				<li class="">
					<a href="languages.php"><i class="icon-language"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_LANGUAGES');?></a>
				</li>
			</ul>
		</li>
	<?php 
		if(basename(url())=="notice.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
			<span class="glow"></span>
			<a href="notice.php" rel="tooltip" data-placement="right" 				data-original-title="<?php echo constant('TI_LEFT_MENU_NOTICE');?>">
			<i class="icon-list-ol icon-1x"></i>					
			<span><?php echo constant('TI_LEFT_MENU_NOTICE');?> </span></a>
		</li>
	<?php 
		if(basename(url())=="contact.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
			<span class="glow"></span>
			<a href="contact.php" rel="tooltip" data-placement="right" 
			data-original-title="<?php echo constant('TI_LEFT_MENU_CONTACTUS');?>">
			<i class="icon-envelope icon-1x"></i>					
			<span><?php echo constant('TI_LEFT_MENU_CONTACTUS');?> </span>
			</a>
		</li>			
	</ul>	
</div>