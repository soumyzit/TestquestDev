<?Php
include('include/configure.php');
if(!in_array("11", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');

if($_GET['student_id']!="")
{
	$student_id=$_GET['student_id'];	
	$query=mysqli_query($con,"select * from student where student_id='{$student_id}'");
	$res=mysqli_fetch_array($query);
	
}

?>

<body>
  
<div class="tab-pane box active" id="edit" style="padding: 5px">
	<div class="box-content">
		<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
						<div class="padded" >                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_FIRST_NAME');?></label>
                                <div class="controls" style="padding-top:5px">
								<?php                                   
								   echo $res['first_name'];
								   ?>
                                </div>
                            </div>
                        </div>			
						

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SECOND_NAME');?></label>
                                <div class="controls"  style="padding-top:5px" >                                  
								   <?php 
								   
								    echo $res['second_name'];							 
								   ?>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SURNAME');?></label>
                                <div class="controls"  style="padding-top:5px">                                  
								  <?php echo $res['surname_name'];;?>
                                </div>
                            </div>
                        </div>

                         
                         <div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_DATEOFBIRTH');?></label>
                                <div class="controls"  style="padding-top:5px">
									<?php echo date_convert_fech($res['birth_date']);?> 
                                </div>
                            </div>
                        </div>
                        
                             
						 <div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_PHONENO');?></label>
                                <div class="controls"  style="padding-top:5px">
									<?php echo $res['mobile_no'];?>
                                </div>
                            </div>
                        </div>

						
						 
									
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_STREET');?></label>
                                <div class="controls"  style="padding-top:5px">
                                    <?php echo $res['address'];?>
                                </div>
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTY_STATE');?></label>
                                <div class="controls"  style="padding-top:5px">
                                    <?php 
									$query_zone=mysqli_fetch_array(mysqli_query($con,"SELECT * from zone where status=1 and zone_id='".$res['state']."'"));								
									echo $query_zone['name'];?>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_COUNTRY');?></label>
                                <div class="controls"  style="padding-top:5px">
                                   <?php 
								   $query_country=mysqli_fetch_array(mysqli_query($con,"SELECT * from country where status=1 and country_id='".$res['country']."'"));						
									echo $query_country['name'];?>				 
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_NAME_OF_INSTITUTION');?></label>
                                <div class="controls"  style="padding-top:5px">
								<?php
								
								$query_center=mysqli_fetch_array(mysqli_query($con,"SELECT institution_name from center where center_id = '".$res['center_id']."'"));
								echo ucfirst($query_center['institution_name']);
								?>
                                </div> 
                            </div>
                        </div>

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_USER_NAME');?></label>
                                <div class="controls"  style="padding-top:5px">
									<?php echo $res['username'];?>
                                </div>
                            </div>
                        </div>

						

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_EMAIL');?></label>
                                <div class="controls"  style="padding-top:5px">
                                    <?php echo $res['email_address'];?>
                                </div>
                            </div>
                        </div>

						
						<div class="padded">  
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_PASSWORD');?></label>
                                <div class="controls"  style="padding-top:5px">
                                    <?php echo $res['password'];?>
                                </div>
                            </div>
						 </div>

						 <div class="padded">  
						<div class="control-group">
							<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_STATUS');?></label>
							<div class="controls"  style="padding-top:5px">
							<?php if($res['status']==1)
							{ 
								echo constant('TI_INFORMATION_STUDENT_PROFILE_STATUS_ACTIVE');
							}
							if($res['status']==0)
							{
								echo constant('TI_INFORMATION_STUDENT_PROFILE_STATUS_DEACTIVE');
							}?>
								
							
							</div>
						</div>
						</div>
					
		</form>
	</div>
</div>

</body></html>