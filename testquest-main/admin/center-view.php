<?Php
include('include/configure.php');
if(!in_array("9", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
if($_GET['cid']!="")
{
	//$center_id=decrypt_string($_GET['cid']);	
	$center_id=$_GET['cid'];
	$query=mysqli_query($con,"select * from center where center_id='{$center_id}'");
	$res=mysqli_fetch_array($query);
}

?>

<body>
  
<div class="tab-pane box active" id="edit" style="padding: 5px">
	<div class="box-content">
		<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_ACCOUNT_NO');?></label>
                                <div class="controls" style="padding: 5px">
                                    <?php echo $res['account_number'];?>
                                </div>
                            </div>
                        </div>	
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_NAME_2');?></label>
                                <div class="controls" style="padding: 5px">
                                    <?php echo $res['name'];?>
                                </div>
                            </div>
                        </div>	
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_NAME');?></label>
                                <div class="controls" style="padding: 5px">									   
									<?php echo $res['institution_name'];?>
								  
                                </div>
                            </div>
                        </div>
						<?php if( $res['about_center']!=''){?>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_ABOUT_US');?></label>
                                <div class="controls" style="padding: 5px">						   
									<?php echo $res['about_center'];?>
								  
                                </div>
                            </div>
                        </div>
						<?php }?>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_ADDRESS');?></label>
                                <div class="controls" style="padding: 5px">                                  
								  <?php echo $res['adress'];?>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTY_STATE');?></label>
                                <div class="controls" style="padding: 5px">                                  
								  <?php
									$query_state=mysqli_fetch_array(mysqli_query($con,"select * from zone where status=1 and zone_id='".$res['state']."'"));		
									echo $query_state['name'];
								  ?>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTRY');?></label>
                                <div class="controls" style="padding: 5px">                            
								  <?php
									$query_country=mysqli_fetch_array(mysqli_query($con,"select * from country where status=1 and country_id='".$res['country']."'"));	 echo $query_country['name'];
								  ?>
                                </div>
                            </div>
                        </div>

						<?php if($res['phoneno']!=''){?>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_PHONE');?></label>
                                <div class="controls" style="padding: 5px">                                  
								  <?php echo $res['phoneno'];?>
                                </div>
                            </div>
                        </div>
						<?php }?>
					
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_EMAIL');?></label>
                                <div class="controls" style="padding: 5px">          
								<?php 							
								    echo $res['email_address'];							 
								   ?>
                                </div>
                            </div>
                        </div>
						<?php if(!empty($res['logo'])){?>
						<div class="padded">   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_LOGO_ADD');?></label>
								<div class="controls" style="width:210px;">
									<img id="blah" src="../images/center/logo/<?php echo $res['logo'];?>" alt="Logo" height="100" />
								</div>
							</div>
						</div>
						<?php }?>

						<?php if(!empty($res['avatar'])){?>
						<div class="padded">   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_AVATAR');?></label>
								<div class="controls" style="width:210px;">
									<img id="blah" src="../images/center/avatar/<?php echo $res['avatar'];?>" alt="Logo" height="100" />
								</div>
							</div>
						</div>
						<?php }?>



						

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_PASSWORD');?></label>
                                <div class="controls" style="padding: 5px">
									<?php echo $res['password'];?>                                   
                                </div>
                            </div>
                        </div>				
					
		</form>
	</div>
</div>
</body>
</html>