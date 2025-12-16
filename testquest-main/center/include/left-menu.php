<?php include('login_check.php');?>
<div class="sidebar-background">
	<div class="primary-sidebar-background">
	</div>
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
	<?php }else{?>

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
					if($ex_url[0]=="categories.php"){ ?>
					<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
					<span class="glow"></span>
					<a href="categories.php" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_CATEGORY');?>">
					<i class="icon-linode icon-1x"></i>                   
					<span><?php echo constant('TI_LEFT_MENU_CATEGORY');?> </span>
					</a>
					</li>
				<?php 		

				if($ex_url[0]=="subject.php" or $ex_url[0]=="objective-questions-view.php" or $ex_url[0]=="viewquestion.php" or $ex_url[0]=='question_fill_in_blanks.php' or $ex_url[0]=='question_audio.php' or $ex_url[0]=='question_video.php'  or $ex_url[0]=='question_single_answer.php' or $ex_url[0]=='question_multi_answer.php' or $ex_url[0]=='edit_paragraph_single_question.php' or $ex_url[0]=='edit_paragraph_audio_multi_question.php' or $ex_url[0]=='edit_paragraph_video_multi_question.php' or $ex_url[0]=='edit_paragraph_video_single_question.php' or $ex_url[0]=='edit_question_fill_in_blanks.php' or $ex_url[0]=='edit_question_multi_answer.php' or $ex_url[0]=='edit_paragraph_audio_single_question.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="subject.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SUBJECT');?>">
				<i class="icon-cube icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_SUBJECT');?> </span>
				</a>
				</li>
			<?php 		

				if($ex_url[0]=="subcategory.php" ){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="subcategory.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SUB_CATEGORY');?>">
				<i class="icon-cubes icon-1x"></i>                    
				<span><?php echo constant('TI_LEFT_MENU_SUB_CATEGORY');?> </span>
				</a>
				</li>
			<?php 				
			
				if($ex_url[0]=="exam.php" or $ex_url[0]=="exam_edit.php" or $ex_url[0]=='viewexamquestion.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="exam.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_EXAM');?>">
				<i class="icon-book icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_EXAM');?> </span>
				</a>
				</li>
			
			<?php 

				if($ex_url[0]=="student.php" or $ex_url[0]=="student-edit.php" or $ex_url[0]=="objective-result-list.php" or $ex_url[0]=="objective-exam-result-details.php" or $ex_url[0]=="objective-exam-result-view.php" or $ex_url[0]=="subjective-result-list.php" or $ex_url[0]=="subjective-result-details.php" or $ex_url[0]=="subjective-result-view.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="student.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_STUDENT');?>">
				<i class="icon-male icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_STUDENT');?> </span>
				</a>
				</li>


				<?php			
				if($ex_url[0]=="search-subjective-result-by-category.php" or $ex_url[0]=="search-subjective-result-list.php" or $ex_url[0]=="search-subjective-result-details.php" or $ex_url[0]=="search-subjective-result-view.php" or 
				$ex_url[0]=="search-objective-result-by-category.php" or 
				$ex_url[0]=="search-objective-result-list.php" or 
				$ex_url[0]=="practice-exam-result-list.php" or $ex_url[0]=="practice-exam-result-history.php" or 
				$ex_url[0]=='search-practice-result.php' or 
				$ex_url[0]=="search-objective-result-details.php" or 
				$ex_url[0]=="search-objective-result-view.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_forth" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_VIEW_RESULT');?>">
				<i class="icon-trophy icon-1x"></i>                
				<span><?php echo constant('TI_LEFT_MENU_VIEW_RESULT');?> <i class="icon-caret-down"></i></span>
				</a>
				<ul id="settings_submenu_forth" class="collapse">			
				<li class="">
				<a href="search-objective-result-by-category.php"><i class="far fa-dot-circle"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_OBJECTIVE');?></a>
				</li>
				<li class="">
				<a href="search-subjective-result-by-category.php"><i class="fas fa-pen-square"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_SUBJECTIVE');?></a>
				</li>


				<li class="">
				<a href="search-practice-result.php"><i class="icon-superpowers"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_PRATICE');?></a>
				</li> 			
			
				</ul>
				</li>
			

				<?php			
				if($ex_url[0]=="languages.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_first" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SETTINGS');?>">
				<i class="icon-cogs icon-1x"></i>                
				<span><?php echo constant('TI_LEFT_MENU_SETTINGS');?> <i class="icon-caret-down"></i></span>
				</a>
				<ul id="settings_submenu_first" class="collapse">			
				<li class="">
				<a href="languages.php"><i class="icon-language"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_LANGUAGES');?></a>
				</li>
			
				</ul>
				</li>



<?php





			
				if($ex_url[0]=="payumoney-wallet-deposite.php" or $ex_url[0]=="paumoney-failure.php" or $ex_url[0]=="paumoney-success.php" or $ex_url[0]=="paypal-wallet-deposite.php" or $ex_url[0]=="paypal-failure.php" or$ex_url[0]=="paypal-success.php" or $ex_url[0]=='student-wallet-refile.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_second" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES');?>">
				<i class="icon-google-wallet icon-1x"></i>                
				<span><?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES');?> <i class="icon-caret-down"></i></span>
				</a>
				<ul id="settings_submenu_second" class="collapse">			
				<li class="">
				<a href="payumoney-wallet-deposite.php"><i class="icon-pied-piper"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES_PAYUMONEY');?></a>
				</li>

				<li class="">
				<a href="paypal-wallet-deposite.php"><i class="icon-paypal"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_PAYMENT_MODULES_PAYPAL');?></a>
				</li> 

				<li class="">
				<a href="student-wallet-refile.php"><i class="icon-google-wallet"></i>&nbsp;<?php echo constant('TI_LEFT_SUB_MENU_WALLET_REFILL_STUDENT');?></a>
				</li> 
			
				</ul>
				</li>


				<?php
				if($ex_url[0]=="notice.php" or $ex_url[0]=='notice-edit.php' or $ex_url[0]=='notice-for-student.php' or $ex_url[0]=="notice-from-admin.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_third" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_NOTICE');?>">
				<i class="icon-list-ol icon-1x"></i>                
				<span><?php echo constant('TI_LEFT_MENU_NOTICE');?> <i class="icon-caret-down"></i></span>
				</a>
				<ul id="settings_submenu_third" class="collapse">			
				<li class="">
				<a href="notice.php"><i class="icon-commenting"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_NOTICETOSTUDENT');?></a>
				</li>
				<li class="">
				<a href="notice-from-admin.php"><i class="icon-envelope-alt"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_NOTICETOADMIN');?></a>
				</li>
			
				</ul>
				</li>
			
				
	</ul>
	
</div>