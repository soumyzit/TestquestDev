<?php include('login_check.php');?>
<div class="sidebar-background">
	<div class="primary-sidebar-background">
	</div>
</div>
<div class="primary-sidebar">

<?php

if(!empty($query_general_setting['g_logo']))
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
			if($ex_url[0]=="dashboard.php")//1
			{ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
					<span class="glow"></span>
					<a href="dashboard.php" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_DASHBOARD');?>">
					<i class="icon-desktop icon-1x "></i>                  
					<span><?php echo constant('TI_LEFT_MENU_DASHBOARD');?> </span>
					</a>
				</li>
			
			
			<?php
			if (in_array("2", $explode_permistion) or in_array("0", $explode_permistion))//2
			{
					if($ex_url[0]=="categories.php" or $ex_url[0]=='category-edit.php'){ ?>
					<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
					<span class="glow"></span>
					<a href="categories.php" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_CATEGORY');?>">
					<i class="icon-linode icon-1x"></i>                   
					<span><?php echo constant('TI_LEFT_MENU_CATEGORY');?> </span>
					</a>
					</li>
			<?php }
			if (in_array("3", $explode_permistion) or in_array("0", $explode_permistion))//3
			{
				if($ex_url[0]=="subject.php" or $ex_url[0]=='subject-edit.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="subject.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SUBJECT');?>">
				<i class="icon-cube icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_SUBJECT');?> </span>
				</a>
				</li>
			<?php }


			if (in_array("4.1", $explode_permistion) or in_array("4.2", $explode_permistion) or in_array("0", $explode_permistion))//100
			{	
				if(	$ex_url[0]=='objective-questions.php' or
					$ex_url[0]=='objective-questions-view.php' or $ex_url[0]=='objective-questions-fill-in-blanks-add.php' or			$ex_url[0]=='objective-questions-single-answer-add.php' or				$ex_url[0]=='objective-questions-comprehensive-paragraph-add.php' or 			$ex_url[0]=='objective-questions-multi-answer-add.php' or 				$ex_url[0]=='objective-question-video-add.php' or 	
					$ex_url[0]=='objective-question-audio-add.php' or 	
					$ex_url[0]=='objective-questions-audio-multi-option-edit.php' or 
					$ex_url[0]=='objective-questions-audio-single-edit.php' or 					
					$ex_url[0]=='objective-questions-video-single-edit.php' or 
					$ex_url[0]=='objective-questions-video-multi-option-edit.php' or
					$ex_url[0]=='objective-questions-single-multi-option-edit.php' or  $ex_url[0]=='objective-questions-fill-in-blanks-edit.php' or $ex_url[0]=='objective-questions-comprehensive-paragraph-multi-edit.php' or $ex_url[0]=='objective-questions-comprehensive-paragraph-single-edit.php' or
					$ex_url[0]=='objective-questions-single-answer-edit.php' or				$ex_url[0]=='question_video.php' or
					$ex_url[0]=='question_audio.php' or $ex_url[0]=='edit_paragraph_single_question.php' or $ex_url[0]=='edit_question_fill_in_blanks.php'	or 
					$ex_url[0]=='edit_question_multi_answer.php' or 
					$ex_url[0]=='edit_paragraph_video_multi_question.php' or $ex_url[0]=='subjective-questions.php' or $ex_url[0]=='subjective-questions-view.php' or $ex_url[0]=='subjective-questions-add.php' or $ex_url[0]=='subjective-questions-edit.php')
				{
				?>

				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_six" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_VIEW_ADD_VIEW_QUESTION');?>">
					<i class="fas fa-chess-queen icon-1x"></i>                
					<span>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_ADD_VIEW_QUESTION');?> <i class="icon-caret-down"></i></span>
				</a>
				<ul id="settings_submenu_six" class="collapse">
					<?php
					if (in_array("4.1", $explode_permistion) or in_array("0", $explode_permistion))//100
					{?>
					<li class="">
						<a href="subjective-questions.php"><i class="far fa-sticky-note icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_ADD_VIEW_SUBJECTIVE');?></a>
					</li>
					<?php
					}
					if (in_array("4.2", $explode_permistion) or in_array("0", $explode_permistion))//100
					{?>
					<li class="">
						<a href="objective-questions.php"><i class="fas fa-braille icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_ADD_VIEW_OBJECTIVE');?></a>
					</li>
					<?php } ?>				
				</ul>
			</li>
			<?php
			}
			if (in_array("5", $explode_permistion) or in_array("0", $explode_permistion))//4
			{
				if($ex_url[0]=="sub-category.php" or $ex_url[0]=='sub-category-edit.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="sub-category.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SUB_CATEGORY');?>">
				<i class="icon-cubes icon-1x"></i>                    
				<span><?php echo constant('TI_LEFT_MENU_SUB_CATEGORY');?> </span>
				</a>
				</li>
			<?php }		
				

			if (in_array("6.1", $explode_permistion) or in_array("6.2", $explode_permistion) or in_array("0", $explode_permistion))//100
			{			

				if($ex_url[0]=="subjective-exam.php" or $ex_url[0]=='subjective-exam-edit.php' or $ex_url[0]=='subjective-exam-question-view.php' or $ex_url[0]=='view_descriptive_exam_question.php' or $ex_url[0]=='viewexamquestion.php' or $ex_url[0]=="objective-exam.php" 
				or $ex_url[0]=="objective-exam-edit.php" 
					
				or $ex_url[0]=="objective-questions-view-as-subject.php"
				or $ex_url[0]=="objective-exam-question-view.php"
				or $ex_url[0]=='exam_edit.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span> 
				<a class="accordion-toggle  active" data-toggle="collapse" href="#settings_submenu_exam" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_EXAM');?>">
					<i class="fas fa-clipboard icon-1x"></i>               
					<span>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM');?> <i class="icon-caret-down"></i></span>
				</a>
            
				<ul id="settings_submenu_exam" class="collapse">	
					<?php
					if(in_array("6.1", $explode_permistion) or in_array("0", $explode_permistion))//100
					{?>
					<li <?php if($ex_url[0]=="subjective-exam.php"){ echo 'class="active"';}?>>
						<a href="subjective-exam.php"><i class="fas fa-clipboard icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_SUBJECTIVE');?></a>
					</li>	
					<?php
					}
					if (in_array("6.2", $explode_permistion) or in_array("0", $explode_permistion))//100
					{?>
					<li class="">
						<a href="objective-exam.php"><i class="fas fa-tasks icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_EXAM_OBJECTIVE');?></a>
					</li>
				<?php } ?>
				</ul>
			</li>
			<?php
			}		
			if (in_array("7.1", $explode_permistion) or in_array("7.2", $explode_permistion) or in_array("0", $explode_permistion))//100
			{			

				if($ex_url[0]=="search-objective-result-by-category.php" or $ex_url[0]=="search-objective-result-view.php" or $ex_url[0]=='search-objective-result-list.php' or   $ex_url[0]=='search-objective-result-details.php' or $ex_url[0]=="search-subjective-result-list.php" or $ex_url[0]=='search-subjective-result-by-category.php' or $ex_url[0]=='search-subjective-result-view.php' or $ex_url[0]=='search-subjective-result-details.php' ){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
					<span class="glow"></span>
					<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_view_exam" rel="tooltip" data-placement="right" 
						data-original-title="<?php echo constant('TI_LEFT_MENU_VIEW_RESULT');?>">
						<i class="icon-trophy icon-1x"></i>               
						<span>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT');?> <i class="icon-caret-down"></i></span>
					</a>            
					<ul id="settings_submenu_view_exam" class="collapse">				
					<?php
					if(in_array("7.1", $explode_permistion) or in_array("0", $explode_permistion))//100
					{?>
						<li class="">
							<a href="search-subjective-result-by-category.php"><i class="fas fa-ellipsis-v icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_SUBJECTIVE');?></a>
						</li>
					<?php
					}
					if (in_array("7.2", $explode_permistion) or in_array("0", $explode_permistion))//100
					{?>
						<li class="">
							<a href="search-objective-result-by-category.php"><i class="fas fa-ellipsis-h icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_VIEW_RESULT_OBJECTIVE');?></a>
						</li>
					<?php } ?>
					</ul>
				</li>
			<?php
			}
			if (in_array("8", $explode_permistion) or in_array("0", $explode_permistion))//7
			{
				if(basename(url())=="exam-packages.php" or $ex_url[0]=='exam-packages-edit.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="exam-packages.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_EXAM_PACKAGES');?>">
				<i class="icon-paw icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_EXAM_PACKAGES');?> </span>
				</a>
				</li>
			<?php
			}

			if (in_array("9", $explode_permistion) or in_array("0", $explode_permistion))//8
			{		
				if($ex_url[0]=="center.php" or $ex_url[0]=='center-edit.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="center.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_CENTER');?>">
				<i class="icon-building icon-1x"></i>
				<span><?php echo constant('TI_LEFT_MENU_CENTER');?> </span>
				</a>
				</li>
			<?php }

				if (in_array("10", $explode_permistion) or in_array("0", $explode_permistion))
				{
				if($ex_url[0]=="faculty.php" or $ex_url[0]=='faculty-edit.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
				<span class="glow"></span>
					<a href="faculty.php" rel="tooltip" data-placement="right" 
						data-original-title="<?php echo constant('TI_LEFT_MENU_FACULTY');?>">
						<i class="fas fa-chalkboard-teacher icon-1x"></i><span>&nbsp;<?php echo constant('TI_LEFT_MENU_FACULTY');?> </span>
					</a>
				</li>
				<?php }			
			
			if (in_array("11", $explode_permistion) or in_array("0", $explode_permistion))//9
			{
				if($ex_url[0]=="student.php" or $ex_url[0]=='student-edit.php' or $ex_url[0]=='objective-result-list.php' or $ex_url[0]=='objective-exam-result-details.php' or $ex_url[0]=='objective-exam-result-view.php' or $ex_url[0]=='subjective-result-list.php' or $ex_url[0]=='subjective-result-details.php' or $ex_url[0]=='subjective-result-view.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a href="student.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_STUDENT');?>">
				<i class="icon-male icon-1x"></i><span>&nbsp;<?php echo constant('TI_LEFT_MENU_STUDENT');?> </span>
				</a>
				</li>
			<?php
			}
			
			if (in_array("12", $explode_permistion) or in_array("0", $explode_permistion))//10
			{
				if($ex_url[0]=="notice.php" or $ex_url[0]=='notice-edit.php' or $ex_url[0]=='notice-for-student.php' or $ex_url[0]=='notice-for-center.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
				<span class="glow"></span>
				<a href="notice.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_NOTICE');?>">
				<i class="fas fa-comment-dots icon-1x"></i>					
				<span><?php echo constant('TI_LEFT_MENU_NOTICE');?> </span>
				</a>
				</li>
		<?php } 

		if (in_array("13.1", $explode_permistion) or in_array("13.2", $explode_permistion) or in_array("13.3", $explode_permistion) or in_array("0", $explode_permistion))//100
		{

			if($ex_url[0]=="wallet-refill-student.php" or $ex_url[0]=="wallet-refill-center.php" or $ex_url[0]=="wallet-refill-paasbook.php" )
			{
				?>

				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_third" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_WALLET_REFILL');?>">
					<i class="icon-google-wallet icon-1x"></i>                
					<span><?php echo constant('TI_LEFT_MENU_WALLET_REFILL');?> <i class="icon-caret-down"></i></span>
				</a>
            
				<ul id="settings_submenu_third" class="collapse">
					<?php
					if (in_array("13.1", $explode_permistion) or in_array("0", $explode_permistion))//20
					{?>
					<li class="">
						<a href="wallet-refill-student.php"><i class="icon-male"></i>&nbsp;<?php echo constant("TI_LEFT_SUB_MENU_WALLET_REFILL_STUDENT");?></a>
					</li>
					<?php }
					if (in_array("13.2", $explode_permistion)  or in_array("0", $explode_permistion))//21
					{?>
					<li class="">
						<a href="wallet-refill-center.php"><i class="icon-building"></i>&nbsp;<?php echo constant("TI_LEFT_SUB_MENU_WALLET_REFILL_CENTER");?></a>
					</li>
					<?php }
					if (in_array("13.3", $explode_permistion) or in_array("0", $explode_permistion))//22
					{?>
					<li class="">
						<a href="wallet-refill-paasbook.php"><i class="icon-money"></i>&nbsp;<?php echo constant("TI_LEFT_SUB_MENU_WALLET_REFILL_HISTORY");?></a>
					</li>
					<?php } ?>
				</ul>
			</li>
		<?php
		}
		if (in_array("14.1", $explode_permistion) or in_array("0", $explode_permistion))//100
		{

		if(basename(url())=="advertisement-client.php" or $ex_url[0]=="advertisement-client-edit.php" or $ex_url[0]=="advertisement-edit.php" or $ex_url[0]=="advertisement.php"){
		?>

		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
		<span class="glow"></span>
		<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_forth" rel="tooltip" data-placement="right" 
			data-original-title="<?php echo constant('TI_LEFT_MENU_ADVERTISEMENT');?>">
			<i class="fas fa-ad icon-1x"></i>                
			<span><?php echo constant('TI_LEFT_MENU_ADVERTISEMENT');?> <i class="icon-caret-down"></i></span>
		</a>

		<ul id="settings_submenu_forth" class="collapse">
			<?php
			if (in_array("14.1", $explode_permistion) or in_array("0", $explode_permistion))//20
			{?>
			<li class="">
				<a href="advertisement-client.php"><i class="icon-picture"></i>&nbsp;<?php echo constant("TI_LEFT_MENU_ADVERTISEMENT_CLIENT");?></a>
			</li>
			<?php }
			?>
		</ul>
	</li>

	<?php
		}	
		
	if(in_array("15.1", $explode_permistion) or in_array("15.2.1", $explode_permistion) or in_array("15.2.2", $explode_permistion) or in_array("15.2.3", $explode_permistion) or in_array("15.2.4", $explode_permistion) or in_array("15.2.5", $explode_permistion) or in_array("15.2.6", $explode_permistion) or in_array("15.2.7", $explode_permistion) or in_array("15.2.8", $explode_permistion) or in_array("15.3.1", $explode_permistion) or in_array("15.3.2", $explode_permistion) or in_array("15.4",  $explode_permistion) or in_array("15.5.1", $explode_permistion) or in_array("15.5.2", $explode_permistion) or in_array("15.6", $explode_permistion) or  in_array("0", $explode_permistion))//100
	{
		
		if($ex_url[0]=="whatsapp-edit.php" or $ex_url[0]=="whatsapp.php" or $ex_url[0]=='blog-category.php' or $ex_url[0]=='blog-category-edit.php' or $ex_url[0]=='blog.php' or $ex_url[0]=='blog-edit.php' or $ex_url[0]=='contact-us.php' or $ex_url[0]=='team.php' or $ex_url[0]=='team-edit.php' or $ex_url[0]=='about-us.php' or $ex_url[0]=='about-us-edit.php' or $ex_url[0]=='short-story.php' or $ex_url[0]=='short-story-edit.php' or $ex_url[0]=='exam-covered.php' or $ex_url[0]=="home-slider.php" or $ex_url[0]=='home-slider-edit.php' or $ex_url[0]=='exam-covered-edit.php' or $ex_url[0]=='newsletter-subscribers.php' or $ex_url[0]=='faq.php' or $ex_url[0]=='faq-edit.php' or $ex_url[0]=="web-setting.php" or   $ex_url[0]=="feacture.php" or $ex_url[0]=='feacture-edit.php' or $ex_url[0]=='home-about-us.php' or $ex_url[0]=='number.php' or $ex_url[0]=='youtub.php' )
		{
		?>
			<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>	
			<span class="glow"></span>
			<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_website" rel="tooltip" data-placement="right" data-original-title="<?php echo constant("TI_LEFT_MENU_WEBSITE");?>"><i class="fas fa-globe-asia icon-1x"></i>         
			<span><?php echo constant("TI_LEFT_MENU_WEBSITE");?> <i class="icon-caret-down"></i></span></a>
			<ul id="settings_submenu_website" class="collapse">	
				<?php
				if (in_array("15.1", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>
				<li class="">
					<a href="web-setting.php"><i class="fas fa-toolbox icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_WEBSITE_SETTING');?></a>
				</li>
			<?php } 
				
			if(in_array("15.2.1", $explode_permistion) or in_array("15.2.2", $explode_permistion) or in_array("15.2.3", $explode_permistion) or in_array("15.2.4", $explode_permistion) or in_array("15.2.5", $explode_permistion) or in_array("15.2.6", $explode_permistion) or in_array("15.2.7", $explode_permistion) or in_array("15.2.8", $explode_permistion)  or  in_array("0", $explode_permistion))//100
			{
			?>
			<li class="">
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_website_home" rel="tooltip" data-placement="right" data-original-title="<?php echo constant("TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE");?>"><i class="fas fa-home icon-1x"></i>&nbsp;<span><?php echo constant("TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE");?><i class="icon-caret-down"></i></span></a>
				<ul id="settings_submenu_website_home" class="collapse" style="padding-left:0px;background:#35404d">
				<?php
				if (in_array("15.2.1", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>
					<li><a href="home-slider.php"><i class="fas fa-hockey-puck icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_IMAGESLIDER');?></a></li>
				<?php }
				if (in_array("15.2.2", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>	
					<li><a href="feacture.php"><i class="fab fa-keycdn icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_KEYFEATURE');?></a></li>
				<?php }
				if (in_array("15.2.3", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>	
					<li><a href="home-about-us.php"><i class="fas fa-eject icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_ABOUTUS');?></a></li>
				<?php }
				if (in_array("15.2.4", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>	
					<li><a href="number.php"><i class="fas fa-info-circle icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_COUNTER');?></a></li>
				<?php }
				if (in_array("15.2.5", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>	

					<li><a href="youtub.php"><i class="fab fa-youtube icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_YOUTUBVIDEO');?></a></li>
				<?php }
				if (in_array("15.2.6", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>					
					<li class=""><a href="faq.php"><i class="fas fa-question icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_FAQ');?></a></li>
				<?php }
				if (in_array("15.2.7", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>	
					<li><a href="newsletter-subscribers.php"><i class="fas fa-newspaper icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_NEWSLETTER_SUBSCRIBERS');?></a></li>
				<?php }
				if (in_array("15.2.8", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>	
					<li><a href="exam-covered.php"><i class="fas fa-atom icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_HOME_PAGE_EXAM_COVERED');?></a>	</li>
				<?php } ?>
				</ul>
			</li>
		<?php } 
			if(in_array("15.3.1", $explode_permistion) or in_array("15.3.2", $explode_permistion) or in_array("0", $explode_permistion))//100
			{
			?>
				<li class="">
					<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_website_about" rel="tooltip" data-placement="right" data-original-title="<?php echo constant("TI_LEFT_MENU_WEBSITE_SUB_ABOUT_US");?>"><i class="fas fa-highlighter icon-1x"></i>&nbsp;<span><?php echo constant("TI_LEFT_MENU_WEBSITE_SUB_ABOUT_US");?> <i class="icon-caret-down"></i></span></a>
					<ul id="settings_submenu_website_about" class="collapse" style="padding-left:0;background:#35404d">
					<?php
					if (in_array("15.3.1", $explode_permistion) or in_array("0", $explode_permistion))//20
					{?>
						<li><a href="about-us.php"><i class="fas fa-infinity icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_ABOUT_US_ABOUT');?></a>	</li>
					<?php
					}
					if (in_array("15.3.2", $explode_permistion) or in_array("0", $explode_permistion))//20
					{?>		
						<li><a href="short-story.php"><i class="fas fa-memory icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_ABOUT_US_SHORTSTROY');?></a>	</li>				
					<?php } ?>			
						
					</ul>
				</li>
			<?php } 
			if(in_array("15.4", $explode_permistion) or in_array("0", $explode_permistion))//100
			{
			?>	
					
				<li class="">
					<a href="team.php"><i class="fas fa-users icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_OURTEAM');?></a>
				</li>
		<?php }
			
			if(in_array("15.5.1", $explode_permistion) or in_array("15.5.2", $explode_permistion) or in_array("0", $explode_permistion))//100
			{
			?>
			
		

				<li class="">
					<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_website_1" rel="tooltip" data-placement="right" data-original-title="<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_BLOG');?>"><i class="fab fa-blogger icon-1x"></i><span><?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_BLOG');?>&nbsp;<i class="icon-caret-down"></i></span></a>
					<ul id="settings_submenu_website_1" class="collapse" style="padding-left:px;background:#35404d">
					<?php
					
					if (in_array("15.5.1", $explode_permistion) or in_array("0", $explode_permistion))//20
					{?>
						<li><a href="blog-category.php"><i class="fab fa-usps icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_BLOG_CATEGORY');?></a></li>		
					<?php
					}
					if (in_array("15.5.2", $explode_permistion) or in_array("0", $explode_permistion))//20
					{?>
						<li><a href="blog.php"><i class="far fa-clipboard icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_BLOG_ADD_POST');?></a></li>		
					<?php } ?>
					</ul>
				</li>
				<?php 
				if (in_array("15.6", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>
				<li class="">
					<a href="contact-us.php"><i class="fas fa-id-card-alt icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_CONTACT_US');?></a>
				</li>
				<?php }
				
				if (in_array("15.6", $explode_permistion) or in_array("0", $explode_permistion))//20
				{?>
				<li class="">
					<a href="whatsapp.php"><i class="fab fa-whatsapp icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_WEBSITE_SUB_WHATSAPP');?></a>
				</li>
				<?php }
				
				
				?>
			</ul>
		</li>
	<?php
	}
	}
			if(in_array("16.1", $explode_permistion) or in_array("16.2", $explode_permistion) or in_array("16.3", $explode_permistion) or in_array("16.4", $explode_permistion) or in_array("16.5", $explode_permistion) or in_array("16.6", $explode_permistion) or in_array("16.7", $explode_permistion) or in_array("16.8", $explode_permistion) or in_array("16.9", $explode_permistion) or  in_array("0", $explode_permistion))//100
			{
		
				if($ex_url[0]=="general-setting.php" or $ex_url[0]=='seo-setting.php' or $ex_url[0]=='seo-setting.php' or $ex_url[0]=='smtp-setting.php' or $ex_url[0]=='admin-user.php' or $ex_url[0]=='admin-user_edit.php' or $ex_url[0]=='social-icon.php' or $ex_url[0]=='socail-icon-edit.php' or $ex_url[0]=='currency.php' or $ex_url[0]=='languages.php' or $ex_url[0]=='languages-edit.php' or $ex_url[0]=='payumoney-setting.php' or $ex_url[0]=='paypal-setting.php' or $ex_url[0]=='ebook-menu-setting.php'){ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_first" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_SETTINGS');?>">
				<i class="icon-cogs icon-1x"></i>                
				<span><?php echo constant('TI_LEFT_MENU_SETTINGS');?> <i class="icon-caret-down"></i></span>
				</a>

				<ul id="settings_submenu_first" class="collapse">
				<?php if(in_array("16.1", $explode_permistion) or in_array("0", $explode_permistion))//11
				{?>
				<li class="">
				<a href="general-setting.php">                  		
				<i class="fas fa-tools icon-1x"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_GENERAL_SETTINGS');?></a>
				</li>
				<?php }

				if (in_array("16.2", $explode_permistion) or in_array("0", $explode_permistion))//12
				{?>
				<li class="">
				<a href="seo-setting.php">                  		
				<i class="icon-globe"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_SEO_SETTINGS');?></a>
				</li>
				<?php }

				if (in_array("16.3", $explode_permistion) or in_array("0", $explode_permistion))//13
				{?>
				<li class="">
				<a href="smtp-setting.php">                  		
				<i class="icon-envelope"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_MAIL_SETTINGS');?></a>
				</li>
				<?php }

				if (in_array("16.4", $explode_permistion) or in_array("0", $explode_permistion))//14
				{?>
				<li class="">
				<a href="admin-user.php"><i class="icon-user"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_USER');?></a>
				</li>

				<?php
					}
				if (in_array("16.5", $explode_permistion) or in_array("0", $explode_permistion))//15
				{?>
				<li class="">
				<a href="social-icon.php"><i class="icon-wpexplorer"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_SOCIAL_ICON');?></a>
				</li>

				<?php
					}
				
				if (in_array("16.6", $explode_permistion) or in_array("0", $explode_permistion))//16
				{?>
				<li class="">
				<a href="currency.php"><i class="icon-money"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_CURRENCY');?></a>
				</li>

				<?php
					}
				if (in_array("16.7", $explode_permistion) or in_array("0", $explode_permistion))//17
				{?>
				<li class="">
				<a href="languages.php"><i class="icon-language"></i>&nbsp;<?php echo constant('TI_LEFT_MENU_LANGUAGES');?></a>
				</li>

				<?php }

				if (in_array("16.8", $explode_permistion) or in_array("0", $explode_permistion))//18
				{?>

				<li class="">
					<a href="payumoney-setting.php"><i class="icon-pied-piper"></i>&nbsp;<?php echo constant("TI_LEFT_MENU_PAYUMONEY");?></a>
                </li>
				<?php }
				if (in_array("16.9", $explode_permistion) or in_array("0", $explode_permistion))//19
				{?>
				<li class="<?php if($ex_url[0]=='paypal-setting.php'){echo 'active';}?>">
					<a href="paypal-setting.php"><i class="icon-paypal"></i>&nbsp;<?php echo constant("TI_LEFT_MENU_PAYPAL");?></a>
                </li>
				<?php } ?>   
				<li class="<?php if($ex_url[0]=='ebook-menu-setting.php'){echo 'active';}?>">
					<a href="ebook-menu-setting.php"><i class="fas fa-book-reader icon-1x"></i>&nbsp;<?php echo constant("TI_LEFT_MENU_E_BOOK_MENU_SETTING");?></a>
                </li>
				</ul>
				</li>
			<?php }

		if (in_array("17", $explode_permistion) or in_array("0", $explode_permistion))//23
			{
				if($ex_url[0]=="export-data.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
				<span class="glow"></span>
				<a href="export-data.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_EXPORT');?>">
				<i class="icon-download icon-1x"></i>					
				<span><?php echo constant('TI_LEFT_MENU_EXPORT');?> </span>
				</a>
				</li>
			<?php }


		if (in_array("20", $explode_permistion) or in_array("0", $explode_permistion))//23
			{
				if($ex_url[0]=="import-data.php"){ ?>
				<li class="dark-nav active"><?php }else { ?><li><?php } ?>	
				<span class="glow"></span>
				<a href="import-data.php" rel="tooltip" data-placement="right" 
				data-original-title="<?php echo constant('TI_LEFT_MENU_IMPORT');?>">
				<i class="icon-upload icon-1x"></i>					
				<span><?php echo constant('TI_LEFT_MENU_IMPORT');?> </span>
				</a>
				</li>
			<?php }


		if (in_array("18.1", $explode_permistion) or in_array("18.2", $explode_permistion))//100
		{

			if($ex_url[0]=="country.php" or $ex_url[0]=="country-edit.php" or $ex_url[0]=="zone.php" or $ex_url[0]=="zone-edit.php")
			{
			?>

				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
				<span class="glow"></span>
				<a class="accordion-toggle  " data-toggle="collapse" href="#settings_submenu_localisation" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_LOCALISATION');?>">
					<i class="fas fa-street-view icon-1x"></i>               
					<span><?php echo constant('TI_LEFT_MENU_LOCALISATION');?> <i class="icon-caret-down"></i></span>
				</a>

				<ul id="settings_submenu_localisation" class="collapse">
					<?php
					if (in_array("18.1", $explode_permistion))//20
					{?>
					<li class="">
						<a href="country.php"><i class="fas fa-globe"></i>&nbsp;<?php echo constant("TI_LEFT_MENU_LOCALISATION_COUNTRY");?></a>
					</li>
					<?php }

					
					if (in_array("18.2", $explode_permistion))//20
					{?>
					<li class="">
						<a href="zone.php"><i class="fas fa-map-marker-alt"></i>&nbsp;<?php echo constant("TI_LEFT_MENU_LOCALISATION_ZONE");?></a>
					</li>
					<?php }
					?>
				</ul>
			</li>
		<?php
		}
		

		if (in_array("19", $explode_permistion) or in_array("0", $explode_permistion))//100
		{

			if($ex_url[0]=="e-book.php" or $ex_url[0]=="ebook-edit.php")//1
			{ ?>
				<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
					<span class="glow"></span>
					<a href="e-book.php" rel="tooltip" data-placement="right" 
					data-original-title="<?php echo constant('TI_LEFT_MENU_E_BOOKS');?>">
					<i class="fas fa-book-reader  icon-1x "></i>                 
					<span><?php echo constant('TI_LEFT_MENU_E_BOOKS');?></span>
					</a>
				</li>
		<?php
		}
		?>

	</ul>
	
</div>