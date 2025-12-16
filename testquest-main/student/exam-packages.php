<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
$query_wallet_check_amount=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM wallet where w_account_number='".$_SESSION['student_account_number']."' ORDER BY w_id DESC LIMIT 1"));
//echo "SELECT * FROM wallet where w_account_number='".$_SESSION['student_account_number']."' ORDER BY w_id DESC LIMIT 1";exit;
if($query_wallet_check_amount['w_account_number']==$_SESSION['student_account_number'])
{
	$Walet_Balance_amount=$query_wallet_check_amount['w_net_balance'];
}
else
{
	$Walet_Balance_amount='0.00';
}


$stmt = $con -> prepare("SELECT student_id, category_id, subcategories_id FROM student WHERE student_id=?");
$stmt -> bind_param("i", $_SESSION['student_id']);
$stmt -> execute();
$stmt->store_result();
$stmt->bind_result($student_id, $category_id, $subcategories_id);
$stmt->fetch();

?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
						<i class="fas fa-box"></i>
						<?php echo constant('TI_MAIN_HEADING_EXAMBUY');?>
					</h3>
				</div>
			</div>
		</div>
	</div>
        
     
	<div class="container-fluid padded">
			<div class="box">				
				<div class="box-header">    
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active">
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_EXAMBUY');?></a>
						</li>
						
					</ul>  
				</div>
				<div class="box-content padded">
					<div class="tab-content">        
						<div class="tab-pane box active " id="list">
						<?php 
						$tt=1;
						$exam_id_explode="";
						$current_date=date('Y-m-d');

						// echo"SELECT * FROM packages INNER join packages_description ON packages.packages_id = packages_description.packages_id where languages_id='".$_SESSION['student_languages_id']."' and packages_status=1 and end_date >='".$current_date."' and packages.category_id='".$category_id."' and packages.subcategories_id='".$subcategories_id."'";
						$query=mysqli_query($con,"SELECT * FROM packages INNER join packages_description ON packages.packages_id = packages_description.packages_id where languages_id='".$_SESSION['student_languages_id']."' and packages_status=1 and end_date >='".$current_date."' and packages.category_id='".$category_id."'  AND packages.subcategories_id IN (".$subcategories_id.")");

						if(mysqli_num_rows($query)>=1)
						{

						while($row_result=mysqli_fetch_array($query))
						
						{	

//echo $row_result['category_id'];exit;
							$query_buy_packages=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM student_buy_packages where packages_id='".$row_result['packages_id']."' and student_id ='".$_SESSION['student_id']."' and status=1"));

							$query_student=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM student where category_id='".$row_result['category_id']."' and student_id ='".$_SESSION['student_id']."' and status=1"));

						//	echo "SELECT * FROM student_buy_packages WHERE packages_id = '" . $row_result['packages_id'] . "' AND student_id = '" . $_SESSION['student_id'] . "' AND status = 1";
//print_r($query_buy_packages);
							$currency = $row_result['exam_price'];//exit;

							if($row_result['exam_id']!="")
							{
								$exam_id_explode=explode(",",$row_result['exam_id']);
							}
							$exam_id_count=count($exam_id_explode);
							
							?>

						<div class="columns">
						<?php if($row_result['ribbon_status']==1){?>
							<div class="ribbon"><span><?php echo $row_result['ribbon_text']?></span></div>
						<?php } ?>
						  <ul class="price">
							<li class="header" <?php if($tt%2==0){echo 'style="background-color:#7087a3"';}?>><?php echo $row_result['package_name'];?></li>
							<?php if(number_format($currency,2)=='0.00'){?>

							<li class="grey"><?php echo constant('TI_MESSAGE_PACKAGES_FREE');?></li>
						
							<?php }else{?>
							
							<li class="grey"><?php echo $_SESSION['student_currency_symbol'].'&nbsp;'.number_format($currency,2);?></li>
							<?php }?>
						<?php for($ii=0;$ii<$exam_id_count;$ii++){				
							
							$query2=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam where exam_id='".$exam_id_explode[$ii]."'"));

							$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id_explode[$ii]."' and languages_id='".$_SESSION['student_languages_id']."'"));

							$subject_id_explode=explode(',',$query2['subject_choose']);
							
							$count_subjcht_id=count($subject_id_explode);
							$question_ids_for_exam="";

							for($t=0; $t<$count_subjcht_id; $t++)
							{					
								
								// echo"Select * from main_exam_tab where exam_id='".$exam_id_explode[$ii]."' and exam_tab_subject_id='".$subject_id_explode[$t]."'";
								$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from main_exam_tab where exam_id='".$exam_id_explode[$ii]."' and exam_tab_subject_id='".$subject_id_explode[$t]."'"));
								$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';
							}		
							$tab_questions_id=substr($question_ids_for_exam,0,-1);
							$queestion_explode_1=explode(',',$tab_questions_id);
							$all_question_ids=array_unique($queestion_explode_1);	
							$count_queestin_ids=count($all_question_ids);									
					
							$Easy=array();
							$Medium=array();
							$Hard=array();
							$Easy_question=array();
							$hard_question=array();
							$Medium_question=array();
							for($JJ=0;$JJ<$count_queestin_ids;$JJ++)
							{

								$query_exam_info=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question where question_id='".$queestion_explode_1[$JJ]."'"));
								
								
								
								// echo "SELECT * FROM question where question_id='".$queestion_explode_1[$JJ]."'";
								if($query_exam_info['difficulty_level']=='Easy')
								{
									//$Easy[]=$query_exam_info['difficulty_level'];
									$Easy[]=$query_exam_info['total_questions'];
								}
								if($query_exam_info['difficulty_level']=='Medium')
								{
									//$Medium[]=$query_exam_info['difficulty_level'];
									$Medium[]=$query_exam_info['total_questions'];
								}
								if($query_exam_info['difficulty_level']=='Hard')
								{
									//$Hard[]=$query_exam_info['difficulty_level'];
									$Hard[]=$query_exam_info['total_questions'];
								}
								
								
								$total_questions[]=$query_exam_info['total_questions'];
								//echo "SELECT * FROM question_audio_video_paragraph where question_id='".$queestion_explode_1[$JJ]."' and languages_id='".$_SESSION['student_languages_id']."'";
								$query_exam_info_marks=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM question_audio_video_paragraph where question_id='".$queestion_explode_1[$JJ]."' and languages_id='".$_SESSION['student_languages_id']."'"));
									
								$total_marks[]=$query_exam_info_marks['Marks'];
							}						
							if(empty($Hard))
							{
								$hard_question=0;
							}
							else
							{
								$hard_question= array_sum($Hard);
							}

							if(empty($Medium))
							{
								$Medium_question=0;
							}
							else
							{
								$Medium_question= array_sum($Medium);
							}

							if(empty($Easy))
							{
								$Easy_question=0;
							}
							else
							{
								$Easy_question= array_sum($Easy);
							}
							?>
							<li><a rel="tooltip" data-placement="top" data-original-title="<?php echo '<table>
							<tr><td>'.constant('TI_PACKAGES_LAVEL_TOTAL_QUESTIOIN').'&nbsp;:&nbsp;'.array_sum($total_questions).'</td></tr>
							<tr><td>'.constant('TI_PACKAGES_DIFFICULTY_LAVEL_HARD_QUESTION').'&nbsp;:&nbsp;'.$hard_question.'</td></tr>
							<tr><td>'.constant('TI_PACKAGES_DIFFICULTY_LAVEL_MEDIUM_QUESTION').'&nbsp;:&nbsp;'.$Medium_question.'</td></tr>
							<tr><td>'.constant('TI_PACKAGES_DIFFICULTY_LAVEL_EASY_QUESTION').'&nbsp;:&nbsp;'.$Easy_question.'</td></tr></table>';?>"><?php echo $query_exam_description['exam_name'];?></a></li>
						<?php 
							unset($total_questions);
							unset($Easy);
							unset($Medium);
							unset($Hard);
							
							}  // echo $query_buy_packages['packges_expiry_date'];exit;?> 
							<?php  //$query_student['registration_date'];
							// if ( empty($query_buy_packages['packges_expiry_date']) || strtotime($current_date) < strtotime($query_student['registration_date']))
								if ( strtotime($current_date) < strtotime($query_student['registration_date'])||(strtotime($current_date) > strtotime($query_buy_packages['packges_expiry_date']) ))
								{
									if($Walet_Balance_amount>=number_format($currency,2))
									{      //echo $row_result['packages_id'];?>						

							<li class="grey">
							<a href="packages_buy.php?packages_id=<?php echo $row_result['packages_id']; ?>" class="btn btn-green btn-block">
								<?php echo constant('TI_BUTTON_EXAMBUY_BUYNOW'); ?>
							</a>
							</li>
<!-- 
									<li class="grey"><a data-toggle="modal" href="#modal-delete" onclick="modal_delete('packages_buy.php?packages_id=<?php echo $row_result['packages_id'];?>')" class="btn btn-green btn-block"><?php echo constant('TI_BUTTON_EXAMBUY_BUYNOW');?></a></li> -->
									<?php }
									else
									{
									?>
									<li class="grey"><a href="#" class="btn btn-gray btn-block" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_MESSAGE_PACKAGES_WALLET_AMOUNT_LOW');?>"><?php echo constant('TI_BUTTON_EXAMBUY_BUYNOW');?></a></li>
									<?php
									}
								}
								else
								{	
									?><li class="grey"><a href="#" class="btn btn-red btn-block" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_BUTTON_EXAMBUY_ALLTEADYBUY').date_convert_fech($query_buy_packages['packges_expiry_date']);?>"><?php echo constant('TI_BUTTON_EXAMBUY_ALLTEADYBUY').date_convert_fech($query_buy_packages['packges_expiry_date']);?></a></li><?php
								}
								?>					   
							
						  </ul>
						</div>

						<?php
							$tt++;
						$question_ids_for_exam="";
						
						}
						}
						else
						{
							echo '<br/>';
							echo constant('TI_MESSAGE_EXAMBUY_PACKAGES_CHECK_ABALITT');
							echo '<br/>';
						}
						?>					
						</div>           
					</div>
				</div>
			</div>            
		</div>       
		 <?php include("copyright.php");?>     
	</div>
</div>
</body> 
<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_PACKAGES_BUY_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_PACKAGES_BUY');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>









<script>
function modal(param1 ,param2 ,param3)
{
	document.getElementById('modal-body').innerHTML = 
		'<iframe id="frame1" src="category-edit.php?c_id='+param2+'" width="100%" height="100%" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel').innerHTML = param1.replace("_"," ");
}

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}


</script>
</html>