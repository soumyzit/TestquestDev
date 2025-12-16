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
						<i class="fab fa-first-order"></i>
						<?php echo constant('TI_MAIN_HEADING_EXAM_INDIVIDUAL');?>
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
							<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_EXAM_INDIVIDUAL');?></a>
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
$query=mysqli_query($con,"SELECT * FROM main_exam INNER join main_exam_description ON main_exam.exam_id = main_exam_description.exam_id where languages_id='".$_SESSION['student_languages_id']."' and exam_status=1 and main_exam.category_id='".$category_id."' and main_exam.subcategories_id='".$subcategories_id."' and sale_exam_without_packages_status=1");

if(mysqli_num_rows($query)>=1)
{
	while($row_result=mysqli_fetch_array($query))
	{			
		$exam_check=mysqli_query($con,"select * from student_buy_packages where exam_id='".$row_result['exam_id']."' and student_id='".$_SESSION['student_id']."' and package_or_individual_exam_buy_status=1");
		if(mysqli_num_rows($exam_check)>0)
		{
			
		}
		else
		{
		?>
			<div class="columns">
				<ul class="price">
					<li class="header" <?php if($tt%2==0){echo 'style="background-color:#7087a3"';}?>><?php echo $row_result['exam_name'];?></li>
					<?php if(number_format($row_result['exam_price'],2)=='0.00'){?>
					<li class="grey"><?php echo constant('TI_MESSAGE_PACKAGES_FREE');?></li>
					<?php }else{?>
					<li class="grey"><?php echo $_SESSION['student_currency_symbol'].'&nbsp;'.number_format($row_result['exam_price'],2);?></li>
					<?php }?>

					<?php
					$subject_id_explode=explode(',',$row_result['subject_choose']);		
					$count_subjcht_id=count($subject_id_explode);
					$question_ids_for_exam="";
					$subject_name="";
					for($t=0; $t<$count_subjcht_id; $t++)
					{								
						$query_select_main_exam_tab=mysqli_fetch_array(mysqli_query($con,"Select * from main_exam_tab where exam_id='".$row_result['exam_id']."' and exam_tab_subject_id='".$subject_id_explode[$t]."'"));
						$question_ids_for_exam.=$query_select_main_exam_tab['tab_questions_id'].',';

						$query_subject=mysqli_fetch_array(mysqli_query($con,"Select * from subjects_description where subjects_id='".$subject_id_explode[$t]."' and languages_id='".$_SESSION['student_languages_id']."'"));

						$subject_name.=$query_subject['subject_name'].'<BR>';

					}		
					?>
					<li rel="tooltip" data-placement="top" data-original-title="<?php echo constant ("TI_TOOLTIP_EXAM_BUY_SUBJECT_NAME")?>"><?php echo substr($subject_name,0,-4);?></li>
					<?php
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

						if($query_exam_info['difficulty_level']=='Easy')
						{
						
							$Easy[]=$query_exam_info['total_questions'];
						}
						if($query_exam_info['difficulty_level']=='Medium')
						{
						
							$Medium[]=$query_exam_info['total_questions'];
						}
						if($query_exam_info['difficulty_level']=='Hard')
						{						
							$Hard[]=$query_exam_info['total_questions'];
						}

						$total_questions[]=$query_exam_info['total_questions'];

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
					<li><?php echo constant('TI_EXAM_INDIVIDUAL_LAVEL_TOTAL_QUESTIOIN').'&nbsp;:&nbsp;'.array_sum($total_questions);?></li>
					<li><?php echo constant('TI_EXAM_INDIVIDUAL_DIFFICULTY_LAVEL_HARD_QUESTION').'&nbsp;:&nbsp;'.$hard_question;?></li>
					<li><?php echo constant('TI_EXAM_INDIVIDUAL_DIFFICULTY_LAVEL_MEDIUM_QUESTION').'&nbsp;:&nbsp;'.$Medium_question;?></li>
					<li><?php echo constant('TI_EXAM_INDIVIDUAL_DIFFICULTY_LAVEL_EASY_QUESTION').'&nbsp;:&nbsp;'.$Easy_question;?></li>
					<?php
					if($Walet_Balance_amount >=$row_result['exam_price'])
					{	
					?>	
						<li class="grey"><a data-toggle="modal" href="#modal-delete" onclick="modal_delete('buy.php?exam_id=<?php echo encrypt_string($row_result['exam_id']);?>')" class="btn btn-green btn-block"><?php echo constant('TI_BUTTON_EXAM_INDIVIDUAL_BUYNOW');?></a></li>
						<?php }
						else
						{
						?>
						<li class="grey"><a href="#" class="btn btn-gray btn-block" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_MESSAGE_EXAM_INDIVIDUAL_WALLET_AMOUNT_LOW');?>"><?php echo constant('TI_BUTTON_EXAM_INDIVIDUAL_BUYNOW');?></a></li>
						<?php
					}
						$subject_name="";
						unset($total_questions);
						unset($Easy);
						unset($Medium);
						unset($Hard);
						?>
				</ul>
			</div> 
		<?php
		}
	}	
}
else
{
	echo '<br/>';
	echo constant('TI_MESSAGE_EXAM_INDIVIDUAL_PACKAGES_CHECK_ABALITT');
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
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_EXAM_INDIVIDUAL_BUY_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_EXAM_INDIVIDUAL_BUY');?></div>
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