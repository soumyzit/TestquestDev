<?php
include('include/configure.php');
if(!in_array("7.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
if(isset($_GET['sid']))
{
	$stusent_id=decrypt_string($_GET['sid']);
	$query_student_name=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$stusent_id."'"));
}
?>



<div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-lightbulb"></i>
                        <?php echo constant("TI_MAIN_HEADING_RESUTLT_LIST").ucfirst($query_student_name['first_name']);?> </h3>
                    </div>

                </div>
            </div>
        </div>
        <div class="container-fluid padded">
			<div class="box">
            <?php include("message.php");?>
				<div class="box-header">
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant('TI_SUB_HEADING1_RESUTLT_LIST');?> </a></li>				
					</ul>
					<?php if(isset($_GET['pa'])==1){?>
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="student.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
					<?php }else{?>

					<div style="float:right;margin-top:3px;margin-right:3px"><a href="search-bojective-result-by-category.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
					<?php } ?>
				</div>
				<div class="box-content padded">
					<div class="tab-content">           
						<div class="tab-pane box active" id="list">
							<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
								<thead>
									<tr>										
										<th><div><?php echo constant('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_EXAM_NAME');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_CATEGORY_NAME'); ?></div></th> 	
										<th><div><?php echo constant('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_SUB_CATEGORY_NAME'); ?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_SUBJECT_NAME');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_TAKE_EXAM_DATE');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_MAIN_EXAM_RESULT_HISTORY_MARKS');?></div></th>
										<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
									</tr>
								</thead>
								<tbody>
								<?php 
									$query=mysqli_query($con,"select * from main_exam_status where student_id='".$stusent_id."' and status=2" );
									$i=0;
									while($row=mysqli_fetch_array($query))
									{ 
										$query_category_name=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$row['category_id']."'  and languages_id='".$_SESSION['admin_languages_id']."'"));

										$query_subcategory_name=mysqli_fetch_array(mysqli_query($con,"select * from subcategories_description where subcategories_id='".$row['subcategory_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));

										$query_exam_name=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$row['exam_id']."' and languages_id='".$_SESSION['admin_languages_id']."'"));
										$subject_id_explode=explode(",",$row['subject_choose']);
										$count=count($subject_id_explode);
										$subject_name="";
										for($i=0;$i<$count;$i++)
										{
											$query_subject_name=mysqli_fetch_array(mysqli_query($con,"select * from subjects_description where subjects_id='".$subject_id_explode[$i]."'  and languages_id='".$_SESSION['admin_languages_id']."'"));
											$subject_name .=$query_subject_name['subject_name'].', ';
										}
										
										$i++;
										?>
											<tr>								
											<td><?php echo $query_exam_name['exam_name'];?> </td>
											<td><?php echo $query_category_name['categories_name'];?> </td>	
											<td><?php echo $query_subcategory_name['subcategories_name'];?> </td>
											<td><?php echo substr($subject_name,0,-2);?> </td>								
											<td><?php echo date_convert_fech($row['exam_date']);?> </td>
											<td><?php echo $row['user_score']."/".$row['total_score'];?> </td>
											<td align="center">
											
											<a data-toggle="modal"  href="search-bojective-result-details.php?eid=<?php echo encrypt_string($row['exam_id']);?>&edy=<?php echo encrypt_string($row['exam_date']);?>&estid=<?php echo encrypt_string($row['id']);?>&sid=<?php echo $_GET['sid'];?>&token=<?php echo $row['token'];?>" class="btn btn-gray btn-small"><?php echo constant('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_VIEW_BUTTON') ?></a>	


											<?php if($row['user_score']>=$row['passing_score']){?>
												<a data-toggle="modal" target="_new" href="result_pdf.php?exam_id=<?php echo encrypt_string($row['exam_id']);?>&exam_dy=<?php echo encrypt_string($row['exam_date']);?>&exam_st_id=<?php echo encrypt_string($row['id']);?>&sid=<?php echo $_GET['sid'];?>&token=<?php echo $row['token'];?>" class="btn btn-green btn-small"><?php echo constant('TI_BUTTON_MAIN_EXAM_RESULT_HISTORY_CERTIFICATE') ?> </a>
									<?php } ?>
								
									
								</td>
								</tr>
								<?php $subject_name="";
									}
						
								?>                               
							</tbody>
						</table>
					</div>
           
			
			
            
		</div>
	</div>
</div>            </div>       
    <?php include("copyright.php");?>        
	</div>
	</div>

</body> 
</html>