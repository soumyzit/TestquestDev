<?php
ini_set ( 'memory_limit', '256M' );
include('include/configure.php');
if(!in_array("17", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}

include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
//print_R($languages);
 
 
$message_success='';
$error='';
if (isset($_POST['submit'])) 
{ 

include_once("xlsxwriter.class.php");
 
 
############ Languages ############
$header_languages = array(
	'info'=>'string',
    'languages_id'=>'string',
    'name'=>'string',
    'code'=>'string',  
	'image'=>'string', 
	'directory'=>'string',
	'sort_order'=>'string',	
);
$query_languages=mysqli_query($con,"SELECT languages_id, name, code, image, directory, sort_order FROM languages");
$LanguagesDimArray = array();
while($data_languages=mysqli_fetch_array($query_languages))
{ 
	$LanguagesDimArray []= array ('', $data_languages['languages_id'],$data_languages['name'], $data_languages['code'], $data_languages['image'], $data_languages['directory'], $data_languages['sort_order']);
} 
 
 
 
 
 

############ SUBJECT ############
$header_subject = array(
	'info'=>'string',
    'subjects_id'=>'string',
    'subjects_status'=>'string',
    'subject_name'=>'string',  
	'languages_id'=>'string', 	
);
$query_subject=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id");
$SubjectDimArray = array();
while($data_subject=mysqli_fetch_array($query_subject))
{ 
	$SubjectDimArray []= array ('', $data_subject['subjects_id'],$data_subject['subjects_status'],$data_subject['subject_name'], $data_subject['languages_id']);
}


############ Question ############
$header_question = array(
	'info'=>'string',
    'question_id'=>'string',
    'subjects_id'=>'string',
    'difficulty_level'=>'string',  
	'total_questions'=>'string', 
	'answer_type'=>'string',
	'question_type'=>'string',
	'total_options'=>'string',
	'question_status'=>'string',
	'center_id'=>'string',
	'create_by'=>'string',
	'approval'=>'string',	
);






$query_question=mysqli_query($con,"SELECT * from question order by question_id");
$QuestionDimArray = array();
while($data_question=mysqli_fetch_array($query_question))
{ 
	$QuestionDimArray []= array ('', $data_question['question_id'],$data_question['subjects_id'],$data_question['difficulty_level'], $data_question['total_questions'], $data_question['answer_type'], $data_question['question_type'], $data_question['total_options'], $data_question['question_status'], $data_question['center_id'], $data_question['create_by'], $data_question['approval']);
}


############ Option ############
$header_Option = array(
	'info'=>'string',
    'question_id'=>'string',
    'subjects_id'=>'string',
    'languages_id'=>'string',  
	'sub_question_id'=>'string', 
	'sub_question'=>'string',
	'hint'=>'string',
	'explanation'=>'string',
	'options_1'=>'string',
	'options_2'=>'string',
	'options_3'=>'string',
	'options_4'=>'string',	
	'options_5'=>'string',
	'options_6'=>'string',
	'Marks'=>'string',
	'correct_answer'=>'string',);
$query_Option=mysqli_query($con,"SELECT * from question_audio_video_paragraph order by question_id");
$OptionDimArray = array();
while($data_Option=mysqli_fetch_array($query_Option))
{ 
	$OptionDimArray []= array ('', $data_Option['question_id'],$data_Option['subjects_id'],$data_Option['languages_id'], $data_Option['sub_question_id'], $data_Option['sub_question'], $data_Option['hint'], $data_Option['explanation'], $data_Option['options_1'], $data_Option['options_2'], $data_Option['options_3'], $data_Option['options_4'], $data_Option['options_5'], $data_Option['options_6'], $data_Option['Marks'], $data_Option['correct_answer']);
		for($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_question_description=mysqli_query($con,"SELECT * from question_description where question_id='2' and languages_id='".$languages[$i]['id']."' order by question_id question_id");
		}
	
	
	
	
	
}


############ Question description ############
$header_question_description = array(
	'info'=>'string',
    'question_id'=>'string',
    'subjects_id'=>'string',
    'languages_id'=>'string',  
	'main_question'=>'string', 	
);
$query_question_description=mysqli_query($con,"SELECT * from question_description order by question_id");
$QuestionDescriptionDimArray = array();
while($data_question_description=mysqli_fetch_array($query_question_description))
{ 
	$QuestionDescriptionDimArray []= array ('', $data_question_description['question_id'],$data_question_description['subjects_id'],$data_question_description['languages_id'], $data_question_description['main_question']);
}

############ END ############
$dop_filename = 'TI_OES_'.date('Y_m_d_H_i_s').'.xlsx';

$writer = new XLSXWriter();
$writer->setAuthor('Textus Intentio');

$writer->writeSheet($LanguagesDimArray,'Langues',$header_languages); // Excel sheet 1

$writer->writeSheet($SubjectDimArray,'Subject',$header_subject); // Excel sheet 2

$writer->writeSheet($QuestionDimArray,'Question',$header_question); // Excel sheet 3

$writer->writeSheet($OptionDimArray,'Question Option',$header_Option); // Excel sheet 4

$writer->writeSheet($QuestionDescriptionDimArray,'Question Description',$header_question_description); // Excel sheet 5


$result_file=$writer->writeToFile('export/'.$dop_filename);
	

	if(file_exists('export/'.$dop_filename))
	{
		$message_success .=$dop_filename." ".constant('TI_EXPORT_ADD_MESSAGE');
	}
	else
	{
		$error .=  constant('TI_EXPORT_FILE_MYSQL_ERROR');
	}
	
}

?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-file-export"></i>
                        <?php echo constant('TI_MAIN_HEADING_EXPORT');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_EXPORT');?></a>
							</li>
							<li>
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_EXPORT');?></a>
								
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_EXPORT_FILENAME');?></div></th>  
											
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 
											$log_directory = 'export';

											$results_array = array();

											if (is_dir($log_directory))
											{
													if ($handle = opendir($log_directory))
													{
															//Notice the parentheses I added:
															while(($file = readdir($handle)) !== FALSE)
															{
																 if ($file != "." && $file != "..")
																 {
																	$results_array[] = $file;
																 }
															}
															closedir($handle);
													}
											}


											foreach($results_array as $value)
											{
												?>

											<tr>
												
												<td><?php echo ucfirst($value );?>
												
												<?php echo $filename = tempnam("C:\Windows\Temp", "xlsx_writer_");?>
												</td>
												
												<td align="center">

													<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('export-file-delete.php?bid=<?php echo $value;?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>

													<a data-toggle="modal" href="download.php?action=downloadfile&file=export/<?php echo $value;?>" class="btn btn-green btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_DONLOAD_FILE_BUTTON');?>"><i class="fas fa-file-download"></i></a>
												
												</td>
											</tr>
												<?php
											}
											?>
											                            
										</tbody>
									</table>
								</div>
        
			<div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                	<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">	
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXPORT_INFORMATION');?></label>
                                <div class="controls">
									<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EXPORT_EXPORT_FILE');?></button>
									<input type="hidden" value="Add File" name="submit">
                                </div>
                            </div>
						</div>					
                       
                    </form>                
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

<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CLOSE');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_EXPORT_MESSAGE_DELETE_FILE');?></div>
    <div class="modal-footer">
    	<a href="export_table_delete.php?b_id=<?php echo $value;?>" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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

function modal_status_active(param1)
{
	document.getElementById('active_link').href = param1;
}

function modal_status_deactive(param1)
{
	document.getElementById('deactive_link').href = param1;
}
</script>
</html>