<?php
include('include/configure.php');
if(!in_array("13.3", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";
//print_R($_SESSION);
?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-google-wallet"></i>
                        <?php echo constant("TI_MAIN_HEADING_CASH_DEPOSITE");?> </h3>
                    </div>
                </div>
            </div>
        </div>       
		<div class="container-fluid padded">
			<div class="box">
				<?php include("message.php");?>
					<div class="box-header">    
						<ul class="nav nav-tabs nav-tabs-left">
							<li class="active">
								<a href="#list" data-toggle="tab"><i class="icon-money"></i><?php echo constant('TI_SUB_HEADING1_CASH_DEPOSITE');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											<th><div><?php echo constant("TI_TABLE_HEADING_CASH_DEPOSITE_NAME");?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_CASH_DEPOSITE_ACCOUNTNO');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_CASH_DEPOSITE_ACCOUNT_TYPE');?></div></th> 

											<th><div><?php echo constant('TI_TABLE_HEADING_CASH_DEPOSITE_AMOUNT');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_CASH_DEPOSITE_DATE');?></div></th> 
											
											
											
										</tr>
									</thead>
									<tbody>
										<?php 
										
											$query=mysqli_query($con,"SELECT * FROM off_line_payment_by_admin order by deposite_date  DESC");		
											while($row=mysqli_fetch_array($query))
											{ 
												if($row['student_id']!=0)
												{
													$student_result=mysqli_fetch_array(mysqli_query($con,"select first_name,second_name,surname_name from student where student_id='".$row['student_id']."'"));
												}


												if($row['center_id']!=0)
												{
													$center_result=mysqli_fetch_array(mysqli_query($con,"select institution_name from center where center_id='".$row['center_id']."'"));
												}
											?>
											<tr>
											<?php if($row['center_id']==0 and $row['student_id']!=0){?>
											<td><?php echo ucfirst($student_result['first_name']).' '.ucfirst($student_result['second_name']).' '.ucfirst($student_result['surname_name']);?></td>
											<?php }?>

												<?php if($row['center_id']!=0 and $row['student_id']==0){?>
												<td><?php echo ucfirst($center_result['institution_name']);?></td>
												<?php }?>										

												<td><?php echo $row['student_account_no'];?></td>

												<?php if($row['center_id']!=0 and $row['student_id']==0){?>
												<td><?php echo constant('TI_TABLE_VALUE_CASH_DEPOSITE_CENTER');?></td>
												<?php }?>

												<?php if($row['center_id']==0 and $row['student_id']!=0){?>
												<td><?php echo constant('TI_TABLE_VALUE_CASH_DEPOSITE_STUDENT');?></td>
												<?php }?>
												<td><?php echo $_SESSION['admin_currency_symbol'].' '.floatval($row['deposite_amount']);?></td>
												
												
												
												<td><?php echo date_convert_fech($row['deposite_date']);?></td>
																								
											</tr>
											<?php } ?>                                
										</tbody>
									</table>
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