<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
if(isset($_SESSION['faculty_subject_name']))
{
	$faculty_subject=explode(',',$_SESSION['faculty_subject_name']);
}
else
{
	$faculty_subject=array();
}
?>

	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-book"></i>
                        <?php echo constant('TI_MAIN_HEADING_SUBJECT');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_SUBJECT');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_NUMBER');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_SUBJECT_SUBJECT_NAME');?></div></th>				
											
											
										</tr>
									</thead>
									<tbody>
										<?php 
											$query=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['faculty_languages_id']."'");
											$i=1;
											while($row=mysqli_fetch_array($query))
											{
												
												if (in_array($row['subjects_id'], $faculty_subject))
												{


											?>
											<tr>										
												<td><?php echo $i;?></td>
												<td><?php echo $row['subject_name'];?></td>





											
												
											</tr>
											<?php $i++;} 
											}?>                                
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