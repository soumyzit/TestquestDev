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
		if(basename(url())=="exam-packages.php" or basename(url())=="exam-buy.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			
	        <a href="exam-packages.php" rel="tooltip" data-placement="right" 
			data-original-title="Register Exam">
			<i class="fa fa-edit icon-1x"></i>                  
			<span>Register Exam</span>
			</a>
		</li>
	<?php			
		if($ex_url[0]=="objective-exam-list.php" or $ex_url[0]=="objective-exam-terms-and-conditions.php" or 
		$ex_url[0]=="subjective-exam-list.php" or 	
		$ex_url[0]=="subjective-exam-terms-and-conditions.php" or 
		$ex_url[0]=="practice_test_list.php" or 
		$ex_url[0]=="pterms_and_pconditions.php"){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>
			
	        <a href="objective-exam-list.php" rel="tooltip" data-placement="right" 
			data-original-title="Self Test">
			<i class="fas fa-bullseye icon-1x"></i>                  
			<span>Self Test</span>
			</a>
		</li>
	<?php			
		if(basename(url())=="practice_test_result_list.php" or $ex_url[0]=="history-practice-result.php" or $ex_url[0]=="objective-exam-result.php" or $ex_url[0]=="objective-exam-result-details.php" or $ex_url[0]=="objective-exam-result-view.php" or $ex_url[0]=="subjective-result-list.php" or $ex_url[0]=="subjective-result-details.php" or $ex_url[0]=="subjective-result-view.php" ){ ?>
		<li class="dark-nav active"><?php }else { ?><li class="dark-nav"><?php } ?>
			<span class="glow"></span>

	        <a href="objective-exam-result.php" rel="tooltip" data-placement="right" 
			data-original-title="Self Test">
			<i class="fas fa-list-alt icon-1x"></i>                  
			<span>Test Result</span>
			</a>
		</li>
	</ul>	
</div>