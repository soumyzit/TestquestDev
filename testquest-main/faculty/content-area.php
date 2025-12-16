<?php 
$current_date_time=date("Y-m-d");//date and time
$queryAddsTop=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='top' and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
$qudery_ads_top=mysqli_fetch_array($queryAddsTop);
if(mysqli_num_rows($queryAddsTop))
{?>


<div class="container-fluid padded">
	<div class="container-fluid padded">
		<div class="row-fluid ">
			<div class="span12">
				<div class="box">
					<?php if($qudery_ads_top['ads_type']=="image"){?>
					<a href="<?php echo $qudery_ads_top['ac_url'];?>" target="_blank"><img src="../addimages/<?php echo $qudery_ads_top['ads_image']?>"></a>
					<?php } else{?>
						<a href="<?php echo $qudery_ads_top['ac_url'];?>" target="_blank"><?php echo $qudery_ads_top['ads_text_advertiesment'];?></a>
					<?php } ?>

				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>

<div class="container-fluid padded">
   	<div class="container-fluid padded">
		<div class="row-fluid">
			<div class="span30">				
				<div class="action-nav-normal">
					<div class="row-fluid">
						<div class="span2 action-nav-button">
							<a href="dashboard.php">
                            <i class="fas fa-chalkboard-teacher"></i>    
							<span><?php echo constant('TI_DESBOARD_ICON_DASHBOARD');//1?></span>        
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="subject.php">
                           
							<i class="fas fa-book"></i>
							<span><?php echo constant('TI_DESBOARD_ICON_SUBJECT');//1?></span>        
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="examevaluate.php">
                            <i class="fas fa-pen-fancy"></i>  
							<span><?php echo constant('TI_DESBOARD_ICON_EXAM_EVALUATE');//1?></span>        
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="contact.php">
                            <i class="fas fa-envelope-open-text"></i>      
							<span><?php echo constant('TI_DESBOARD_ICON_CONTACTUS');//1?></span>        
							</a>
						</div>
						<div class="span2 action-nav-button">
							<a href="languages.php">
                            <i class="fas fa-language"></i>    
							<span><?php echo constant('TI_DESBOARD_ICON_LANGUAGES');//1?></span>        
							</a>
						</div>
					
					</div>
<?php 
$QueryAddsMiddle=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='middle' and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
$qudery_ads_middle=mysqli_fetch_array($QueryAddsMiddle);

if(mysqli_num_rows($QueryAddsMiddle)>0)
{
?>
<div class="row-fluid ">
<div class="span12">
<div class="box">
<?php if($qudery_ads_middle['ads_type']=="image"){?>
<a href="<?php echo $qudery_ads_middle['ac_url'];?>" target="_blank"><img src="../addimages/<?php echo $qudery_ads_middle['ads_image']?>"></a>
<?php } else{?>
<a href="<?php echo $qudery_ads_middle['ac_url'];?>" target="_blank"><?php echo $qudery_ads_middle['ads_text_advertiesment'];?></a>
<?php } ?>

</div>
</div>
</div>
<?php } ?>




	<?php 
	
	$QueryAddsBottom=mysqli_query($con,"select * from advertisements where ads_status=1 and ads_position='bottom'  and ads_start_date <='".$current_date_time."' and ads_end_date>='".$current_date_time."' ORDER BY RAND()");
	$qudery_ads_bottom=mysqli_fetch_array($QueryAddsBottom);
	
if(mysqli_num_rows($QueryAddsBottom)>0)
{?>

	<div class="row-fluid ">
		<div class="span12">
			<div class="box">
				<?php if($qudery_ads_bottom['ads_type']=="image"){?>
				<a href="<?php echo $qudery_ads_bottom['ac_url'];?>" target="_blank"><img src="../addimages/<?php echo $qudery_ads_bottom['ads_image']?>"></a>
				<?php } else{?>
					<a href="<?php echo $qudery_ads_bottom['ac_url'];?>" target="_blank"><?php echo $qudery_ads_bottom['ads_text_advertiesment'];?></a>
				<?php } ?>
			</div>
		</div>
	</div>
<?php } ?>





				</div>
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