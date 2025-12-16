<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header-main-exam.php');
$tab_one = "";
$tab_two = "";
$tab_three = "";
$total_second = "";
$total_first = "";
$demo = $_SERVER['REQUEST_URI'];
function CheckUserGivenAnswer($examId, $token, $studentId, $questionId, $subQuestionId)
{
	global $con;
	$queryTest = mysqli_query($con, "select user_answer FROM main_exam_result where exam_id='" . $examId . "' and token='" . $token . "' and student_id='" . $studentId . "' and question_id='" . $questionId . "' and sub_question_id='" . $subQuestionId . "'");
	if (mysqli_num_rows($queryTest) > 0) {
		$query_user_correct_answer = mysqli_fetch_array($queryTest);
		$UserGivenAnswer = $query_user_correct_answer['user_answer'];
	} else {
		$UserGivenAnswer = '';
	}
	return $UserGivenAnswer;
}
function CheckUserGivenAnswerMultiple($examId, $token, $studentId, $questionId, $subQuestionId)
{
	global $con;
	$queryTest = mysqli_query($con, "select user_answer FROM main_exam_result where exam_id='" . $examId . "' and token='" . $token . "' and student_id='" . $studentId . "' and question_id='" . $questionId . "' and sub_question_id='" . $subQuestionId . "'");
	if (mysqli_num_rows($queryTest) > 0) {
		$query_user_correct_answer = mysqli_fetch_array($queryTest);
		$UserGivenAnswer = explode(",", $query_user_correct_answer['user_answer']);
	} else {
		$UserGivenAnswer = array();
	}
	return $UserGivenAnswer;
}



if (!empty($_GET['eid']) and !empty($_GET['token'])) {
	$exam_id = decrypt_string($_GET['eid']);
	$token = $_GET['token'];
	$token_status = "select id from main_exam_status where exam_id='" . $exam_id . "' and token='" . $token . "' and student_id='" . $_SESSION['student_id'] . "'";
	$check_token_status = mysqli_num_rows(mysqli_query($con, $token_status));
	if ($check_token_status == 1) {
		$exam_finish_time = mysqli_fetch_array(mysqli_query($con, "select * from main_exam_status where exam_id='" . $exam_id . "' and token='" . $token . "' and student_id='" . $_SESSION['student_id'] . "'"));
		if ($exam_finish_time['on_exam_spend_time_by_children'] != "") {
			$to_time = strtotime($exam_finish_time['exam_start_time']);
			$from_time = strtotime($exam_finish_time['on_exam_spend_time_by_children']);
			$spend_time = round(abs($from_time - $to_time) / 60, 2);

			$Query_main_exam = mysqli_fetch_array(mysqli_query($con, "select * from main_exam where exam_id='" . $exam_id . "' and exam_status='1'"));
			$total_exam_time = $Query_main_exam['exam_duration'];
			$blance_time = round($total_exam_time - $spend_time);

			$min = '+' . $blance_time . ' minutes';
			$current_date_time = date("Y-m-d H:i:s");
			$exam_finish_time = date("Y-m-d H:i:s", strtotime($min));
			$exam_finish_time_duplicate = date("M d, Y H:i:s", strtotime($exam_finish_time));

			$query_update = mysqli_query($con, "update main_exam_status set exam_start_time='" . $current_date_time . "', exam_finish_time='" . $exam_finish_time . "', exam_finish_time_duplicate='" . $exam_finish_time_duplicate . "', on_exam_spend_time_by_children='' where exam_id='" . $exam_id . "' and token='" . $token . "' and student_id='" . $_SESSION['student_id'] . "'");

			$exam_finish_time = mysqli_fetch_array(mysqli_query($con, "select exam_finish_time_duplicate from main_exam_status where exam_id='" . $exam_id . "' and token='" . $token . "' and student_id='" . $_SESSION['student_id'] . "'"));

			$examfinishtime = $exam_finish_time['exam_finish_time_duplicate'];
		} else {
			$examfinishtime = $exam_finish_time['exam_finish_time_duplicate'];
		}
	} else {

		$Query_main_exam = mysqli_fetch_array(mysqli_query($con, "select * from main_exam where exam_id='" . $exam_id . "' and exam_status='1'"));



		$min = '+' . $Query_main_exam['exam_duration'] . ' minutes';
		$current_date_time = date("Y-m-d H:i:s");
		$exam_finish_time = date("Y-m-d H:i:s", strtotime($min));
		$exam_finish_time_duplicate = date("M d, Y H:i:s", strtotime($exam_finish_time));
		$query_main_exam_to_question_count = mysqli_query($con, "select main_exam_to_question_id from main_exam_to_question where exam_id ='" . $exam_id . "'");
		$total_question_in_this_exam = mysqli_num_rows($query_main_exam_to_question_count); // total question

		$query_main_exam_to_question = mysqli_query($con, "select SUM(Marks) AS total_marks from main_exam_to_question where exam_id ='" . $exam_id . "'");
		$query_main_exam_to_question_result = mysqli_fetch_array($query_main_exam_to_question);
		$marks_total_in_this_exam = $query_main_exam_to_question_result['total_marks']; //Exam max marks(Total Marks)



		$passing_percentage = $Query_main_exam['passing_percentage'];
		$need_passing_score = (($marks_total_in_this_exam * $passing_percentage) / 100); //passing sore


		$query_no_of_attemps_exam = "select max(noofattemps) from main_exam_status where  exam_id='" . $exam_id . "' and student_id='" . $_SESSION['student_id'] . "'";
		$result_no_of_attemps_exam = mysqli_query($con, $query_no_of_attemps_exam);

		$row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
		$no_of_attemps_exam = $row_no_of_attemps_exam[0] + 1;

		if ($Query_main_exam['negative_marks'] == "") {
			$negative_marks_amount = 0;
		} else {
			$negative_marks_amount = $Query_main_exam['negative_marks'];
		}




		$query_insert = mysqli_query($con, "insert into main_exam_status (category_id, subcategory_id, subject_choose, subject_id, exam_id, center_id, student_id, exam_date, status, noofattemps, user_score, passing_score, total_score, total_question, neg_mark_status, negative_mark, wrong_answer, correct_answer, nogiven_answer, exam_start_time, exam_finish_time,exam_finish_time_duplicate, on_exam_spend_time_by_children, token, student_rank, negative_marks_total, correct_answer_marks) values('" . $Query_main_exam['category_id'] . "', '" . $Query_main_exam['subcategories_id'] . "', '" . $Query_main_exam['subject_choose'] . "', '" . $Query_main_exam['subject_id'] . "', '" . $Query_main_exam['exam_id'] . "', '" . $_SESSION['center_id'] . "', '" . $_SESSION['student_id'] . "', now(), 1, '" . $no_of_attemps_exam . "', '0', '" . $need_passing_score . "', '" . $marks_total_in_this_exam . "', '" . $total_question_in_this_exam . "', '" . $Query_main_exam['neg_mark_status'] . "', '" . $negative_marks_amount . "', 0,0,0,'" . $current_date_time . "', '" . $exam_finish_time . "','" . $exam_finish_time_duplicate . "','','" . $token . "','0','0.00', '0.00')");


		$last_insert_id_for_main_exam_status = mysqli_insert_id($con);

		$exam_finish_time = mysqli_fetch_array(mysqli_query($con, "select exam_finish_time_duplicate from main_exam_status where exam_id='" . $exam_id . "' and token='" . $token . "' and student_id='" . $_SESSION['student_id'] . "' and id='" . $last_insert_id_for_main_exam_status . "'"));

		$examfinishtime = $exam_finish_time['exam_finish_time_duplicate']; // use for timer

	}
}


?>
<script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
<script type="text/javascript" src="demo/js/jquery.plugin.min.js"></script>
<script type="text/javascript" src="demo/js/jquery.countdown.min.js"></script>
<script src="http://code.responsivevoice.org/responsivevoice.js"></script>
<style>
	.countdown-row {
		clear: both;
		width: 100%;
		padding: 0px 2px;
		text-align: center;
	}

	.countdown-show1 .countdown-section {
		width: 98%;
	}

	.countdown-show2 .countdown-section {
		width: 48%;
	}

	.countdown-show3 .countdown-section {
		width: 32.5%;
	}

	.countdown-show4 .countdown-section {
		width: 24.5%;
	}

	.countdown-show5 .countdown-section {
		width: 19.5%;
	}

	.countdown-show6 .countdown-section {
		width: 16.25%;
	}

	.countdown-show7 .countdown-section {
		width: 14%;
	}

	.countdown-section {
		display: block;
		float: left;
		font-size: 80%;
		text-align: center;
	}

	.countdown-amount {
		font-size: 200%;
	}

	.countdown-period {
		display: block;
	}

	.countdown-descr {
		display: block;
		width: 100%;
	}
</style>
<?php
//print_R($_SESSION);
if (!empty($_GET['eid']) and !empty($_GET['token'])) {
	$exam_id = decrypt_string($_GET['eid']);

	$query = mysqli_fetch_array(mysqli_query($con, "SELECT subject_choose,exam_duration,neg_mark_status,negative_marks FROM main_exam where exam_id='" . $exam_id . "'"));

	$query_exam_description = mysqli_fetch_array(mysqli_query($con, "SELECT exam_name FROM main_exam_description where exam_id='" . $exam_id . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));

	$subject_id_explode = explode(',', $query['subject_choose']);

	$count_subjcht_id = count($subject_id_explode);
	$question_ids_for_exam = "";
	for ($t = 0; $t < $count_subjcht_id; $t++) {
		$query_select_main_exam_tab = mysqli_fetch_array(mysqli_query($con, "Select tab_questions_id from main_exam_tab where exam_id='" . $exam_id . "' and exam_tab_subject_id='" . $subject_id_explode[$t] . "'"));

		$question_ids_for_exam .= $query_select_main_exam_tab['tab_questions_id'] . ',';
	}

	$tab_questions_id = substr($question_ids_for_exam, 0, -1);
	$queestion_explode_1 = explode(',', $tab_questions_id);
	$all_question_ids = array_unique($queestion_explode_1);
	$count_queestin_ids = count($all_question_ids);

	for ($JJ = 0; $JJ < $count_queestin_ids; $JJ++) {
		$query_exam_info = mysqli_fetch_array(mysqli_query($con, "SELECT difficulty_level,total_questions FROM question where question_id='" . $queestion_explode_1[$JJ] . "'"));

		if ($query_exam_info['difficulty_level'] == 'Easy') {
			$Easy[] = $query_exam_info['difficulty_level'];
		}
		if ($query_exam_info['difficulty_level'] == 'Medium') {
			$Medium[] = $query_exam_info['difficulty_level'];
		}
		if ($query_exam_info['difficulty_level'] == 'Hard') {
			$Hard[] = $query_exam_info['difficulty_level'];
		}

		$total_questions[] = $query_exam_info['total_questions'];

		$number_of_subquestion_in_a_question = $query_exam_info['total_questions'];

		if ($number_of_subquestion_in_a_question == 1) {
			$query_exam_info_marks = mysqli_fetch_array(mysqli_query($con, "SELECT Marks FROM question_audio_video_paragraph where question_id='" . $queestion_explode_1[$JJ] . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));
			$total_marks[] = $query_exam_info_marks['Marks'];
		} else {
			for ($k = 1; $k <= $number_of_subquestion_in_a_question; $k++) {
				$query_exam_info_marks = mysqli_fetch_array(mysqli_query($con, "SELECT Marks FROM question_audio_video_paragraph where question_id='" . $queestion_explode_1[$JJ] . "' and sub_question_id='" . $k . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));

				$total_marks[] = $query_exam_info_marks['Marks'];
			}
		}
	}
}
?>
<style>
	.modalWindow {
		position: fixed;
		font-family: arial;
		font-size: 100%;
		top: 0;
		right: 0;
		bottom: 0;
		left: 0;
		background: rgba(0, 0, 0, 0.2);
		z-index: 99999;
		opacity: 0;
		-webkit-transition: opacity 400ms ease-in;
		-moz-transition: opacity 400ms ease-in;
		transition: opacity 400ms ease-in;
		pointer-events: none;
	}

	.modalHeader h2 {
		color: #636364;
		border-bottom: 2px groove #efefef;
		font-size: 16px;
	}

	.modalWindow:target {
		opacity: 1;
		pointer-events: auto;
	}

	.modalWindow>div {
		width: 300px;
		position: relative;
		margin: 10% auto;
		-webkit-border-radius: 5px;
		-moz-border-radius: 5px;
		border-radius: 5px;
		background: #fff;
	}

	.modalWindow .modalHeader {
		padding: 5px 20px 0px 20px;
	}

	.modalWindow .modalContent {
		padding: 0px 20px 5px 20px;
	}

	.modalWindow .modalFooter {
		padding: 8px 20px 8px 20px;
	}

	.modalFooter {
		background: #F1F1F1;
		border-top: 1px solid #999;
		-moz-box-shadow: inset 0px 13px 12px -14px #888;
		-webkit-box-shadow: inset 0px 13px 12px -14px #888;
		box-shadow: inset 0px 13px 12px -14px #888;
	}

	.modalFooter p {
		color: #D4482D;
		text-align: right;
		margin: 0;
		padding: 5px;
	}

	.cancel {

		float: right;

	}

	.ok:hover {
		background: #189CDA;
	}

	.close:hover,
	.cancel:hover {
		background: #D4482D;
	}

	.clear {
		float: none;
		clear: both;
	}
</style>

<div class="">
	<br>

	<div class="container-fluid padded">
		<div class="row-fluid">

			<?php
			$sql = "SELECT * FROM student where student_id ='" . $_SESSION['student_id'] . "'";
			$data = mysqli_query($con, $sql);
			$row = mysqli_fetch_object($data);
			if ($row->payment_status == 0) {

			?>
				<div class="span9">
					<div class="box">
						<div class="box-header ">
							<span class="title"><?php echo constant('TI_MAIN_HEADING_MAINEXAM'); ?></span>
							<?php
							$total_second = 0;
							$subject_id_explode = explode(',', $query['subject_choose']);
							// echo $subject_id_explode;
							$count_subject_id = 1;
							// echo $count_subject_id;
							for ($tab = 0; $tab < $count_subject_id; $tab++) {

								$query_sub = mysqli_fetch_array(mysqli_query($con, "select subject_name from subjects_description where subjects_id='" . $subject_id_explode[$tab] . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));

								$query_tab_question_count = mysqli_fetch_array(mysqli_query($con, "SELECT count(*) as total from main_exam_to_question where exam_id='" . $exam_id . "' and  subjects_id='" . $subject_id_explode[$tab] . "'"));
								$count_question = $query_tab_question_count['total'];

								if ($tab == 0) {
									$total_first = 1;
								} else {
									$total_first = $total_second + 1;
								}

								$total_second += $count_question;
							?>

								<button type="submit" class="btn btn-black" style="margin:3px;"
									onclick="showQuestion_tab('#<?php echo '1'; ?>_<?php echo $total_first; ?>');"><?php echo $query_sub['subject_name'] . ' (' . $count_question . ') '; ?>&nbsp;<?php echo $total_first . '-' . $total_second; ?>
								</button>
							<?php } ?>
						</div>



						<div class="box-content scrollable" style="max-height: 520px; min-height:500px; overflow-y: auto">
							<div class="box-section news with-icons">
								<!-- <form method='post' id='quiz_form' action="main_exam_result.php">
							<input type="hidden" name="exam_duration_id" value="<?php echo $lastinsert_id; ?>">  -->
								<table style="width:100%;vertical-align:top" class="table table-normal">
									<tr>
										<td style="vertical-align:top" id="sectiononediv">
											<?php
											$i = 1;
											$m_e_id = 1;
											$query_palette = mysqli_query($con, "SELECT *
FROM main_exam_to_question
WHERE subjects_id = (
    SELECT subjects_id
    FROM main_exam_to_question
    ORDER BY main_exam_to_question_id DESC
    LIMIT 1
)");



											// echo "SELECT question_id,sub_question_id from main_exam_to_question where exam_id='" . $exam_id . "' order by main_exam_to_question_id";


											$TotalNumRows = mysqli_num_rows($query_palette);

											while ($result = mysqli_fetch_array($query_palette)) {

												$quistion_id_sub_id = $result['question_id'] . '_' . $result['sub_question_id'];
												$question = mysqli_fetch_array(mysqli_query($con, "select total_options,question_type,answer_type,total_questions from question where question_id='" . $result['question_id'] . "'"));

												$total_options = $question['total_options'];
												$question_type = $question['question_type'];
												$answer_type = $question['answer_type'];
												$total_sub_questions = $question['total_questions'];


												$query_question_description = mysqli_fetch_array(mysqli_query($con, "SELECT main_question FROM question_description where question_id='" . $result['question_id'] . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));

												$query_question_audio_video_paragraph = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM question_audio_video_paragraph where question_id='" . $result['question_id'] . "' and languages_id='" . $_SESSION['student_languages_id'] . "' and sub_question_id='" . $result['sub_question_id'] . "'"));
											?>

												<div <?php if ($i == 1) {
														} else {
															echo 'style="display: none;"';
														} ?>
													id="<?php echo $m_e_id; ?>_<?php echo $i; ?>"
													class="display_question subject3">

													<form name="<?php echo $quistion_id_sub_id; ?>"
														action="main_exam_question_submit.php" method='post'
														id='<?php echo $quistion_id_sub_id; ?>'>


														<div class="span12">
															<div class="span6">
																<?php echo constant("TI_LABEL_MAIN_EXAM_QUESTION_NO"); ?>
																<?php echo $i; ?>
															</div>
															<div class="span6" style="text-align:right;font-weight:400">

																<?php if ($query_question_audio_video_paragraph['hint'] != "") { ?>
																	<a href="#<?php echo $i; ?>"><span class="title"><i
																				class="icon-history"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_MAINEXAM_HINT'); ?></span></a>

																<?php } ?>
																<?php echo constant('TI_SUB_HEADING1_MAINEXAM_MARKS') ?>
																<?php echo $query_question_audio_video_paragraph['Marks']; ?>
															</div>
														</div>

														<?php if ($query_question_audio_video_paragraph['hint'] != "") { ?>
															<div id="<?php echo $i; ?>" class="modalWindow">

																<div class="box">
																	<div class="box-header">
																		<span class="title"><i class="icon-reorder"></i>
																			<?php echo constant("TI_LABEL_MAIN_EXAM_QUESTION_NO"); ?>
																			<?php echo $i; ?>
																			<?php echo constant('TI_SUB_HEADING1_MAINEXAM_HINT'); ?></span>
																	</div>
																	<div class="box-content scrollable"
																		style="max-height: 288px; min-height:140px overflow-y: auto">
																		<div class="box-section news with-icons"
																			style="text-align:justify">

																			<?php echo $query_question_audio_video_paragraph['hint']; ?>

																		</div>
																		<div style="margin:5px;padding-bottom:3px"><a href="#cancel"
																				title="Cancel"
																				class="btn btn-red cancel"><?php echo constant('TI_BUTTON_CLOSE'); ?></a>
																			<div class="clear"></div>
																		</div>
																	</div>
																</div>
															</div>
														<?php } ?>



														<?php if ($answer_type == '101' and $question_type == '501') { //501=paragraph 101=single Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_description['main_question'] ?>
																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_audio_video_paragraph['sub_question']; ?>
																	</td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);

																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio"
																					name="radio_<?php echo $quistion_id_sub_id; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>

																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '501') { //501=paragraph 102=multi Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_description['main_question'] ?>
																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_audio_video_paragraph['sub_question']; ?>
																	</td>
																</tr>
																<tbody>
																	<?php
																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="checkbox"
																					name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>



														<?php if ($answer_type == '101' and $question_type == '502') { //502=Video 101=single Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<video width="425" height="240" controls preload loop>
																			<source
																				src="../video/<?php echo $query_question_description['main_question']; ?>"
																				type="video/mp4">
																			<source
																				src="../video/<?php echo $query_question_description['main_question']; ?>"
																				type="video/ogg">
																			<?php echo constant('TI_MAIN_EXAM_ERROR_VIDEO_ELEMENT'); ?>
																		</video>
																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_audio_video_paragraph['sub_question']; ?>
																	</td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);

																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio"
																					name="radio_<?php echo $quistion_id_sub_id; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '502') { //502=Video 102=multi Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<video width="425" height="240" controls preload loop>
																			<source
																				src="../video/<?php echo $query_question_description['main_question']; ?>"
																				type="video/mp4">
																			<source
																				src="../video/<?php echo $query_question_description['main_question']; ?>"
																				type="video/ogg">
																			<?php echo constant('TI_MAIN_EXAM_ERROR_VIDEO_ELEMENT'); ?>
																		</video>


																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_audio_video_paragraph['sub_question']; ?>
																	</td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="checkbox"
																					name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>


														<?php if ($answer_type == '101' and $question_type == '503') { //503=Audio 101=single Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<audio controls loop>
																			<source
																				src="../audio/<?php echo $query_question_description['main_question']; ?>"
																				type="audio/ogg">
																			<source
																				src="../audio/<?php echo $query_question_description['main_question']; ?>"
																				type="audio/mpeg">
																			<?php echo constant('TI_MAIN_EXAM_ERROR_AUDIO_ELEMENT'); ?>
																		</audio>


																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_audio_video_paragraph['sub_question']; ?>
																	</td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}

																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio"
																					name="radio_<?php echo $quistion_id_sub_id; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '503') { //503=Audio 102=multi Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<audio controls loop>
																			<source
																				src="../audio/<?php echo $query_question_description['main_question']; ?>"
																				type="audio/ogg">
																			<source
																				src="../audio/<?php echo $query_question_description['main_question']; ?>"
																				type="audio/mpeg">
																			<?php echo constant('TI_MAIN_EXAM_ERROR_AUDIO_ELEMENT'); ?>
																		</audio>


																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_audio_video_paragraph['sub_question']; ?>
																	</td>
																</tr>
																<tbody>
																	<?php
																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}

																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px">

																				<input type="checkbox"
																					name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																	echo 'checked="checked"';
																																} ?>>
																			</td>

																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '504') { //504=multi answer 102=multi Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<!-- <tr>
	<td colspan="3" style="text-align:justify"></td>
	</tr> -->
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_description['main_question'] ?>
																	</td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="checkbox"
																					name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>





														<?php if ($answer_type == '101' and $question_type == '505') { //505=single answer 101=single Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<!-- <tr>
	<td colspan="3" style="text-align:justify"></td>
	</tr> -->
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_description['main_question'] ?>
																	</td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio"
																					name="radio_<?php echo $quistion_id_sub_id; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																	echo 'checked="checked"';
																																} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>


														<?php if ($answer_type == '101' and $question_type == '507') { //507=fill in the blanks 101=single Answer 
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<!-- <tr>
	<td colspan="3" style="text-align:justify"></td>
	</tr> -->
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<?php echo $query_question_description['main_question'] ?>
																	</td>
																</tr>
																<tbody>
																	<?php
																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio"
																					name="radio_<?php echo $quistion_id_sub_id; ?>"
																					value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																							echo 'checked="checked"';
																				} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>
																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>


														<?php } ?>
														<table width="100%">
															<tr>
																<td>
																	<div id="prev-<?php echo $i; ?>" class="btn btn-green">
																		<?php echo constant('TI_PREVIOUS_BUTTON'); ?>
																	</div>
																</td>


																<td style="text-align:center;">
																	<div id="clearAnswer-<?php echo $i; ?>"
																		class="btn btn-black">
																		<?php echo constant('TI_CLEAR_ANSWER_BUTTON'); ?>
																	</div>
																</td>

																<?php if ($i < $TotalNumRows) { ?>
																	<td style="text-align:center;"><input type="submit"
																			name="submit"
																			value="<?php echo constant('TI_MARK_FOR_REVIEW_NEXT_BUTTON'); ?>"
																			id="mnext-<?php echo $i; ?>" class="btn btn-gold" />
																	</td>

																	<td style="text-align:right;"><input type="submit" name="submit"
																			value="<?php echo constant('TI_MARK_FOR_SAVE_NEXT_BUTTON'); ?>"
																			id="next-<?php echo $i; ?>" class="btn btn-green" />
																	</td>
																<?php } else { ?>
																	<td style="text-align:center;"><input type="submit"
																			name="submit"
																			value="<?php echo constant('TI_MARK_FOR_REVIEW_NEXT_BUTTON'); ?>"
																			id="mnext-<?php echo $i; ?>" class="btn btn-gold" />
																	</td>

																	<td style="text-align:right;"><input type="submit" name="submit"
																			value="<?php echo constant('TI_MARK_FOR_SAVE_BUTTON'); ?>"
																			id="next-<?php echo $i; ?>" class="btn btn-green" />
																	</td>

																<?php } ?>
															</tr>
														</table>
													</form>






												</div>
											<?php
												$i++;
											}
											?>
										</td>
									</tr>
									<tr>
										<td>

										</td>
									</tr>
								</table>
								<input type="hidden" name="exam_id" value="<?php echo $_GET['eid']; ?>">
								<!-- </form> -->
							</div>
						</div>
					</div>
				</div>
			<?php		} else { ?>
				<div class="span9">
					<div class="box">
						<div class="box-header ">
							<span class="title"><?php echo constant('TI_MAIN_HEADING_MAINEXAM'); ?></span>

							<?php
							$total_second = 0;
							$subject_id_explode = explode(',', $query['subject_choose']);
							$count_subject_id = count($subject_id_explode);
							for ($tab = 0; $tab < $count_subject_id; $tab++) {

								$query_sub = mysqli_fetch_array(mysqli_query($con, "select subject_name from subjects_description where subjects_id='" . $subject_id_explode[$tab] . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));

								$query_tab_question_count = mysqli_fetch_array(mysqli_query($con, "SELECT count(*) as total from main_exam_to_question where exam_id='" . $exam_id . "' and  subjects_id='" . $subject_id_explode[$tab] . "'"));
								$count_question = $query_tab_question_count['total'];

								if ($tab == 0) {
									$total_first = 1;
								} else {
									$total_first = $total_second + 1;
								}

								$total_second += $count_question;
							?>

								<button type="submit" class="btn btn-black" style="margin:3px;" onclick="showQuestion_tab('#<?php echo '1'; ?>_<?php echo $total_first; ?>');"><?php echo $query_sub['subject_name'] . ' (' . $count_question . ') '; ?>&nbsp;<?php echo $total_first . '-' . $total_second; ?></button>


							<?php }	?>



						</div>
						<div class="box-content scrollable" style="max-height: 520px; min-height:500px; overflow-y: auto">
							<div class="box-section news with-icons">
								<!-- <form method='post' id='quiz_form' action="main_exam_result.php">
							<input type="hidden" name="exam_duration_id" value="<?php echo $lastinsert_id; ?>">  -->
								<table style="width:100%;vertical-align:top" class="table table-normal">
									<tr>
										<td style="vertical-align:top" id="sectiononediv">
											<?php
											$i = 1;
											$m_e_id = 1;
											$query_palette = mysqli_query($con, "SELECT question_id,sub_question_id from main_exam_to_question where exam_id='" . $exam_id . "' order by main_exam_to_question_id");

											$TotalNumRows = mysqli_num_rows($query_palette);

											while ($result = mysqli_fetch_array($query_palette)) {

												$quistion_id_sub_id = $result['question_id'] . '_' . $result['sub_question_id'];
												$question = mysqli_fetch_array(mysqli_query($con, "select total_options,question_type,answer_type,total_questions from question where question_id='" . $result['question_id'] . "'"));

												$total_options = $question['total_options'];
												$question_type = $question['question_type'];
												$answer_type = $question['answer_type'];
												$total_sub_questions = $question['total_questions'];


												$query_question_description = mysqli_fetch_array(mysqli_query($con, "SELECT main_question FROM question_description where question_id='" . $result['question_id'] . "' and languages_id='" . $_SESSION['student_languages_id'] . "'"));

												$query_question_audio_video_paragraph = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM question_audio_video_paragraph where question_id='" . $result['question_id'] . "' and languages_id='" . $_SESSION['student_languages_id'] . "' and sub_question_id='" . $result['sub_question_id'] . "'"));


											?>

												<div <?php if ($i == 1) {
														} else {
															echo 'style="display: none;"';
														} ?> id="<?php echo $m_e_id; ?>_<?php echo $i; ?>" class="display_question subject3">



													<form name="<?php echo $quistion_id_sub_id; ?>" action="main_exam_question_submit.php" method='post' id='<?php echo $quistion_id_sub_id; ?>'>


														<div class="span12">
															<div class="span6"> <?php echo constant("TI_LABEL_MAIN_EXAM_QUESTION_NO"); ?> <?php echo $i; ?></div>
															<div class="span6" style="text-align:right;font-weight:400">

																<?php if ($query_question_audio_video_paragraph['hint'] != "") { ?>
																	<a href="#<?php echo $i; ?>"><span class="title"><i class="icon-history"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_MAINEXAM_HINT'); ?></span></a>

																<?php } ?>
																<?php echo constant('TI_SUB_HEADING1_MAINEXAM_MARKS') ?><?php echo $query_question_audio_video_paragraph['Marks']; ?>
															</div>
														</div>

														<?php if ($query_question_audio_video_paragraph['hint'] != "") { ?>
															<div id="<?php echo $i; ?>" class="modalWindow">

																<div class="box">
																	<div class="box-header">
																		<span class="title"><i class="icon-reorder"></i> <?php echo constant("TI_LABEL_MAIN_EXAM_QUESTION_NO"); ?> <?php echo $i; ?> <?php echo constant('TI_SUB_HEADING1_MAINEXAM_HINT'); ?></span>
																	</div>
																	<div class="box-content scrollable" style="max-height: 288px; min-height:140px; overflow-y: auto">
																		<div class="box-section news with-icons" style="text-align:justify">

																			<?php echo $query_question_audio_video_paragraph['hint']; ?>

																		</div>
																		<div style="margin:5px;padding-bottom:3px"><a href="#cancel" title="Cancel" class="btn btn-red cancel"><?php echo constant('TI_BUTTON_CLOSE'); ?></a>
																			<div class="clear"></div>
																		</div>
																	</div>
																</div>
															</div>
														<?php } ?>



														<?php if ($answer_type == '101' and $question_type == '501') { //501=paragraph 101=single Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_description['main_question'] ?></td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_audio_video_paragraph['sub_question']; ?></td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);

																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio" name="radio_<?php echo $quistion_id_sub_id; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																																						echo 'checked="checked"';
																																																					} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?>

																			</td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '501') { //501=paragraph 102=multi Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_description['main_question'] ?></td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_audio_video_paragraph['sub_question']; ?></td>
																</tr>
																<tbody>
																	<?php
																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="checkbox" name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																																															echo 'checked="checked"';
																																																														} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>



														<?php if ($answer_type == '101' and $question_type == '502') { //502=Video 101=single Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<video width="425" height="240" controls preload loop>
																			<source src="../video/<?php echo $query_question_description['main_question']; ?>" type="video/mp4">
																			<source src="../video/<?php echo $query_question_description['main_question']; ?>" type="video/ogg">
																			<?php echo constant('TI_MAIN_EXAM_ERROR_VIDEO_ELEMENT'); ?>
																		</video>
																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_audio_video_paragraph['sub_question']; ?></td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);

																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio" name="radio_<?php echo $quistion_id_sub_id; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																																						echo 'checked="checked"';
																																																					} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '502') { //502=Video 102=multi Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<video width="425" height="240" controls preload loop>
																			<source src="../video/<?php echo $query_question_description['main_question']; ?>" type="video/mp4">
																			<source src="../video/<?php echo $query_question_description['main_question']; ?>" type="video/ogg">
																			<?php echo constant('TI_MAIN_EXAM_ERROR_VIDEO_ELEMENT'); ?>
																		</video>


																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_audio_video_paragraph['sub_question']; ?></td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="checkbox" name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																																															echo 'checked="checked"';
																																																														} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>


														<?php if ($answer_type == '101' and $question_type == '503') { //503=Audio 101=single Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<audio controls loop>
																			<source src="../audio/<?php echo $query_question_description['main_question']; ?>" type="audio/ogg">
																			<source src="../audio/<?php echo $query_question_description['main_question']; ?>" type="audio/mpeg"><?php echo constant('TI_MAIN_EXAM_ERROR_AUDIO_ELEMENT'); ?>
																		</audio>


																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_audio_video_paragraph['sub_question']; ?></td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}

																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio" name="radio_<?php echo $quistion_id_sub_id; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																																						echo 'checked="checked"';
																																																					} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '503') { //503=Audio 102=multi Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<tr>
																	<td colspan="3" style="text-align:justify">
																		<audio controls loop>
																			<source src="../audio/<?php echo $query_question_description['main_question']; ?>" type="audio/ogg">
																			<source src="../audio/<?php echo $query_question_description['main_question']; ?>" type="audio/mpeg"><?php echo constant('TI_MAIN_EXAM_ERROR_AUDIO_ELEMENT'); ?>
																		</audio>


																	</td>
																</tr>
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_audio_video_paragraph['sub_question']; ?></td>
																</tr>
																<tbody>
																	<?php
																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}

																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px">

																				<input type="checkbox" name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																																										echo 'checked="checked"';
																																																									} ?>>
																			</td>

																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>

														<?php if ($answer_type == '102' and $question_type == '504') { //504=multi answer 102=multi Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<!-- <tr>
	<td colspan="3" style="text-align:justify"></td>
	</tr> -->
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_description['main_question'] ?></td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="checkbox" name="check_<?php echo $quistion_id_sub_id; ?>_<?php echo $arry_explode['1']; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (in_array($arry_explode['1'], CheckUserGivenAnswerMultiple($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']))) {
																																																															echo 'checked="checked"';
																																																														} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>





														<?php if ($answer_type == '101' and $question_type == '505') { //505=single answer 101=single Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<!-- <tr>
	<td colspan="3" style="text-align:justify"></td>
	</tr> -->
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_description['main_question'] ?></td>
																</tr>
																<tbody>
																	<?php

																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio" name="radio_<?php echo $quistion_id_sub_id; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																																						echo 'checked="checked"';
																																																					} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>
														<?php } ?>


														<?php if ($answer_type == '101' and $question_type == '507') { //507=fill in the blanks 101=single Answer
														?>
															<table class="answeers" border="0" width="100%" style="border:0px">
																<!-- <tr>
	<td colspan="3" style="text-align:justify"></td>
	</tr> -->
																<tr>
																	<td colspan="3" style="text-align:justify"><?php echo $query_question_description['main_question'] ?></td>
																</tr>
																<tbody>
																	<?php
																	$array_options_push = array();
																	for ($opt_arr = 1; $opt_arr <= $total_options; $opt_arr++) {
																		$options = 'options_' . $opt_arr;
																		array_push($array_options_push, $options);
																	}
																	shuffle($array_options_push);
																	$length_array_options_push = count($array_options_push);
																	for ($opt = 0; $opt < $length_array_options_push; $opt++) {
																		$arry_explode = explode("_", $array_options_push[$opt]);
																	?>
																		<tr>
																			<td style="width:13px"><?php echo $opt + 1; ?></td>
																			<td style="width:13px"><input type="radio" name="radio_<?php echo $quistion_id_sub_id; ?>" value="<?php echo $arry_explode['1']; ?>" <?php if (CheckUserGivenAnswer($exam_id, $token, $_SESSION['student_id'], $result['question_id'], $result['sub_question_id']) == $arry_explode['1']) {
																																																						echo 'checked="checked"';
																																																					} ?>></td>
																			<td><?php echo $query_question_audio_video_paragraph[$array_options_push[$opt]]; ?></td>
																		</tr>
																	<?php } ?>
																</tbody>
															</table>


														<?php } ?>
														<table width="100%">
															<tr>
																<td>
																	<div id="prev-<?php echo $i; ?>" class="btn btn-green"><?php echo constant('TI_PREVIOUS_BUTTON'); ?></div>
																</td>


																<td style="text-align:center;">
																	<div id="clearAnswer-<?php echo $i; ?>" class="btn btn-black"><?php echo constant('TI_CLEAR_ANSWER_BUTTON'); ?></div>
																</td>

																<?php if ($i < $TotalNumRows) { ?>
																	<td style="text-align:center;"><input type="submit" name="submit" value="<?php echo constant('TI_MARK_FOR_REVIEW_NEXT_BUTTON'); ?>" id="mnext-<?php echo $i; ?>" class="btn btn-gold" /></td>

																	<td style="text-align:right;"><input type="submit" name="submit" value="<?php echo constant('TI_MARK_FOR_SAVE_NEXT_BUTTON'); ?>" id="next-<?php echo $i; ?>" class="btn btn-green" /></td>
																<?php } else { ?>
																	<td style="text-align:center;"><input type="submit" name="submit" value="<?php echo constant('TI_MARK_FOR_REVIEW_NEXT_BUTTON'); ?>" id="mnext-<?php echo $i; ?>" class="btn btn-gold" /></td>

																	<td style="text-align:right;"><input type="submit" name="submit" value="<?php echo constant('TI_MARK_FOR_SAVE_BUTTON'); ?>" id="next-<?php echo $i; ?>" class="btn btn-green" /></td>

																<?php } ?>
															</tr>
														</table>
													</form>






												</div>
											<?php
												$i++;
											}
											?>
										</td>
									</tr>
									<tr>
										<td>
										</td>
									</tr>
								</table>
								<input type="hidden" name="exam_id" value="<?php echo $_GET['eid']; ?>">
								<!-- </form> -->
							</div>
						</div>
					</div>
				</div>




			<?php } ?>

			<!---CALENDAR ENDS-->




			<div class="span3">
				<div class="box">
					<div class="box-header">
						<span class="title"><i class="icon-reorder"></i> <?php echo constant('TI_LABEL_QUESTION_TIME_LEFT'); ?></span>
					</div>
					<div class="box-content scrollable" style="max-height: 66px; overflow-y: auto">
						<div class="box-section-time news with-icons">
							<table align="center" width="100%" border="0" valign="top" style="vertical-align:top">

								<tr>
									<td>

										<!-- <span id="mins"></span>:<span id="seconds"></span> -->

										<div id="timer">
											<div id="maincount"></div>
										</div>


										<style>
											#timer-beep {
												position: absolute;
												top: -100000em;
											}
										</style>

										<div class="timer22" style="display:none">
											<span class="minutes">11</span>:<span class="seconds">00</span>
										</div>
										<audio id="timer-beep">
											<source src="sound/Strange.mp3" />
											<source src="sound/Strange.mp3" />
										</audio>
										<?php
										$exam_sound_time = mysqli_fetch_array(mysqli_query($con, "select exam_finish_time from main_exam_status where exam_id='" . $exam_id . "' and token='" . $token . "' and student_id='" . $_SESSION['student_id'] . "'"));
										$finish_time_for_sound_array = explode(":", $exam_sound_time['exam_finish_time']);


										$finish_time_for_sound = $finish_time_for_sound_array['1'];
										$diff = strtotime($exam_sound_time['exam_finish_time']) - strtotime(date("G:i:s"));
										$beeptime = $diff - 600; //60*10=600,10=10 min, 60= 1 min
										?>

									</td>


								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div class="span3">
				<div class="box">
					<div class="box-header">
						<span class="title"><i class="icon-question-sign"></i>&nbsp;<?php echo $query_exam_description['exam_name']; ?></span>
					</div>
					<div class="box-content scrollable" style="max-height: 150px; overflow-y: auto">
						<div class="box-section news with-icons">
							<table align="center" width="100%" border="0" valign="top" style="vertical-align:top">
								<tr>
									<td colspan="2" class="news-title" valign="top" style="padding:0px"> <?php echo constant('TI_LABEL_QUESTION_EXAM'); ?> <?php echo $query_exam_description['exam_name']; ?></td>
								</tr>
								<tr>
									<td class="news-title" style="padding:0px"><?php echo constant('TI_LABEL_TOTAL_QUESTIONS'); ?></td>
									<td class="news-title" style="padding:0px"><?php echo array_sum($total_questions); ?></td>
								</tr>
								<tr>
									<td class="news-title" style="padding:0px"><?php echo constant('TI_LABEL_TOTAL_MARKS'); ?></td>
									<td class="news-title" style="padding:0px"><?php echo array_sum($total_marks); ?></td>
								</tr>

								<tr>
									<td class="news-title" style="padding:0px"><?php echo constant('TI_LABEL_QUESTION_DURATION'); ?></td>
									<td class="news-title" style="padding:0px"><?php echo $query['exam_duration']; ?> <?php echo constant('TI_LABEL_QUESTION_MIN'); ?></td>
								</tr>

								<tr>
									<td class="news-title" style="padding:0px"><?php echo constant("TI_LABEL_QUESTION_NEGATIVE_MARK"); ?></td>
									<td style="padding:0px"><?php if ($query['neg_mark_status'] == 1) { ?><div style="float:left"><i class="icon-ok-sign icon-2x"></i></div>
											<div class="news-title">&nbsp;&nbsp; <?php echo $query['negative_marks']; ?></div><?php } else { ?><i class="icon-remove-sign icon-2x"></i><?php } ?>
									</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>


			<div class="span3">
				<div class="box">
					<div class="box-header">
						<span class="title"><i class="icon-question-sign"></i>&nbsp;<?php echo constant('TI_LABEL_QUESTION_PALETTE'); ?></span>
					</div>
					<div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
						<div class="box-section news with-icons">
							<div class="col-md-12">
								<div>

									<div class="box_palette red_palette inline" rel="tooltip" data-placement="top" data-original-title=" <?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_NOTANSWERED'); ?>"></div>

									<div class="box_palette purpul_palette inline" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_MARKED'); ?>"></div>


									<div class="box_palette orange_palette inline" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_ANSWERED_MARKED'); ?>"></div>

									<div class="box_palette blue_palette inline" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_NOTVISITED'); ?>"></div>

									<div class="box_palette green_palette inline" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_HEADING_TERMSANDCONDITIONS_CIRCLE_ANSWERED'); ?>"></div>

									<span><?php echo constant("TI_MAIN_EXAM_INFORMATION"); ?></span>
									<div>
										<br /><br />
										<div class="number-plate">
											<?php
											$j = 1;

											$sql = "SELECT * FROM student where student_id ='" . $_SESSION['student_id'] . "'";
											$data = mysqli_query($con, $sql);
											$row = mysqli_fetch_object($data);
											if ($row->payment_status == 0) {
												$query_palette = mysqli_query($con, "SELECT *
FROM main_exam_to_question
WHERE subjects_id = (
    SELECT subjects_id
    FROM main_exam_to_question
    ORDER BY main_exam_to_question_id DESC
    LIMIT 1
)");
											} else {
												$query_palette = mysqli_query($con, "SELECT * from main_exam_to_question where exam_id='" . $exam_id . "' order by main_exam_to_question_id");
											}
											while ($result_palette = mysqli_fetch_array($query_palette)) {
											?>

												<li id="number-<?php echo $m_e_id; ?>_<?php echo $j; ?>" onclick="showQuestion('#<?php echo $m_e_id; ?>_<?php echo $j; ?>');" class="btn bg-primary numbers z-answered" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_TOOLTIP_HEADING_PRACTILCE_EXAM_QUESTION') . ' ' . $j; ?>"><?php echo $j; ?> </li>

											<?php $j++;
											} ?>
										</div>
										<div id="output_question"></div>


										<div style="text-align:center">
											<table align="center" width="100%" border="0" valign="top" style="vertical-align:top">
												<tr>
													<td style="text-align:center">
														<script>
															function myFunction() {
																document.getElementById("FinishExam").submit();
															}
														</script>
														<?php if ($row->payment_status == 1) { ?>
															<form method='post' id='FinishExam' action="objective-exam-finish.php?eid=<?php echo $_GET['eid']; ?>&token=<?php echo $_GET['token']; ?>">

																<input id="finish" class="btn btn-red" value="<?php echo constant('TI_BUTTON_PRACTILCE_EXAM_FINISH'); ?>" name="Finish" onclick="myFunction()" type="button">

															</form>
														<?php  } else { ?>

															<?php
															$pay_eid = $_GET['eid'];

															$eid_parts = explode('.', $pay_eid);

															// print_r($eid_parts);

															$second_part = $eid_parts[1]; 
															?>
															<a class="btn btn-success" href="code.php?eid=<?php echo $second_part; ?>" target="_blank">Pay Now For More Questions</a>
															<!-- <button  class="btn btn-success"> Pay Now For More Questions </button> -->

														<?php } ?>


													</td>
												</tr>
											</table>
										</div>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>

			<script type="text/javascript">
				$(document).ready(function() {
					$("form").submit(function() {
						// Getting the form ID
						var formID = $(this).attr('id');
						var formDetails = $('#' + formID);
						$.ajax({
							type: "POST",
							url: 'objective-exam-question-save.php?id=' + formID + '&token=<?php echo $_GET["token"] ?>&exam_id=<?php echo $_GET["eid"] ?>',
							data: formDetails.serialize(),
							success: function(data) {
								// Inserting html into the result div
								$('#output_question').html(data);
								$(".display_question:visible").next().fadeIn(1000).prev().hide();

							},
							error: function(jqXHR, text, error) {
								// Displaying if there are any errors
								$('#output_question').html(error);
							}
						});
						return false;
					});
				});
			</script>


			<script>
				$(document).ready(function() {


					sendRequest();

					function sendRequest() {
						$.ajax({
							url: "main_exam_spend_time.php?exam_id=<?php echo $_GET['eid'] ?>&token=<?php echo $_GET['token']; ?>",
							success: function(data) {
								$('#listposts').html(data); //insert text of test.php into your div

							},

							complete: function() {
								// Schedule the next request when the current one's complete
								setInterval(sendRequest, 45000); // The interval set to 5 seconds
							}

						});

					};







					document.onkeydown = function(e) {
						return (e.which || e.keyCode) != 116;
					};

					$(document).bind('contextmenu', function(e) {
						e.preventDefault();
					});

					updateSummary();
					$(".display_question").each(function(e) {
						if (e != 0)
							$(this).hide();
					});

					// for Next Button		
					var i;
					for (i = 1; i <= '<?php echo array_sum($total_questions) ?>'; i++) {
						//text += "The number is " + i + "<br>";


						$("#next-" + i).click(function() {
							$("#prev-" + i).show();
							var numberPlateId = "#" + "number-" + $(".display_question:visible").attr('id');

							//alert(numberPlateId);
							if (($(".display_question:visible table input:radio:checked").length == 0) && ($(".display_question:visible table input:checkbox:checked").length == 0))
								$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('n-answered');
							else
								$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('q-answered');
							if ($(".display_question:visible").next().length != 0) {
								//alert();

								next().fadeIn(1000).prev().hide();
								//$(".display_question:visible").next().fadeIn(1000).prev().hide();
							} else {
								next().fadeIn(1000).prev().hide();
								//$(this).hide();
							}
							updateSummary();
							return false;
						});


					}

					// for mark for review Button
					var kk;
					for (kk = 1; kk <= '<?php echo array_sum($total_questions) ?>'; kk++) {

						$("#mnext-" + kk).click(function() {
							$("#prev-" + kk).show();

							var numberPlateId = "#" + "number-" + $(".display_question:visible").attr('id');


							if (($(".display_question:visible table input:radio:checked").length == 0) && ($(".display_question:visible table input:checkbox:checked").length == 0)) {
								$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('mns-answered');
							} else {
								$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('m-answered');
							}


							if ($(".display_question:visible").next().length != 0) {
								next().fadeIn(1000).prev().hide();
								//$(".display_question:visible").next().fadeIn(1000).prev().hide();
							} else {

								//$(this).hide();
							}
							updateSummary();
							return false;
						});

					}


					// for pervious Button
					var jj;
					for (jj = 1; jj <= '<?php echo array_sum($total_questions) ?>'; jj++) {

						$("#prev-" + jj).click(function() {
							$("#next").show();
							if ($(".display_question:visible").prev().length != 0)
								$(".display_question:visible").prev().fadeIn(1000).next().hide();
							else {

								//$(this).hide();
							}
							updateSummary();
							return false;
						});

					}

					var tt;
					for (tt = 1; tt <= '<?php echo array_sum($total_questions) ?>'; tt++) {

						$("#clearAnswer-" + tt).click(function() {
							//$("#next").show();
							var numberPlateId = "#" + "number-" + $(".display_question:visible").attr('id');

							if ($(".display_question:visible table input:radio:checked").length != 0) {
								$(".display_question:visible table input:radio:checked").removeAttr("checked");
								$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('z-answered');
							} else if ($(".display_question:visible table input:checkbox:checked").length != 0) {
								$(".display_question:visible table input:checkbox:checked").removeAttr("checked");
								$(numberPlateId).removeClass('q-answered m-answered n-answered z-answered mns-answered').addClass('z-answered');
							} else {
								alert('<?php echo constant("TI_MAIN_EXAM_ERROR_NO_ANSWER_SELECTED") ?>');
							}

							updateSummary();
							return false;
						});

					}
					var mins = 60;
					var sec = 60;

					//intilizetimer();




				});

				function showSubjectQuestions(id) {
					$('.display_question').hide();
					$('#' + id + '_1').fadeIn(1000);
				}

				function showQuestion_tab(id) {


					$('.display_question').hide();
					$(id).fadeIn(1000);
				}

				function showQuestion(id) {

					$('.display_question').hide();
					$(id).fadeIn(1000);
				}

				function updateSummary() {
					$(".am-answered").text($(".number-plate .m-answered").length);
					$(".az-answered").text($(".number-plate .z-answered").length);
					$(".an-answered").text($(".number-plate .n-answered").length);
					$(".aq-answered").text($(".number-plate .q-answered").length);
					$(".amns-answered").text($(".number-plate .mns-answered").length);


				}


				$(document).ready(function() {
					liftoffTime = new Date("<?php echo $examfinishtime; ?>"); //finish time
					$("#maincount").countdown({
						until: liftoffTime,
						format: 'HMS',
						serverSync: serverTime,
						alwaysExpire: true,
						onExpiry: liftOff
					});

					function serverTime() {
						var time = null;
						$.ajax({
							url: "/demo/ServerTimes",
							async: false,
							dataType: 'text',
							success: function(text) {
								time = new Date(text);
							},
							error: function(http, message, exc) {
								time = new Date();
							}
						});
						return time;
					}

					function liftOff() {
						//window.location = 'result.php';

						alert('<?php echo constant("TI_EXAM_TIME_FINISH_ALERT"); ?>');
						$('#finish').removeAttr('onclick');
						$('#finish').click();
						//$('form').submit();
						document.getElementById("FinishExam").submit();
					}
				});

				$.fn.timer22 = function(callback) {
					callback = callback || function() {};
					return this.each(function() {
						var $timer = $(this),
							$minutesEl = $timer.find('.minutes'),
							$secondsEl = $timer.find('.seconds'),
							interval = 1000,
							timer = null,
							start = <?php echo $beeptime; ?>,
							minutesText = $minutesEl.text(),
							minutes = (minutesText[0] == '0') ? minutesText[1] : minutesText[0],
							m = Number(minutes);

						timer = setInterval(function() {
							start--;
							if (start == 0) {
								start = 60;

								$secondsEl.text('00');

								m--;

								if (m == 0) {
									clearInterval(timer);
									$minutesEl.text('00');
									callback();

								}
							} else {

								if (start >= 10) {

									$secondsEl.text(start.toString());

								} else {

									$secondsEl.text('0' + start.toString());


								}
								if (minutes.length == 2) {
									$minutesEl.text(m.toString());
								} else {
									if (m == 1) {
										$minutesEl.text('00');
									} else {
										$minutesEl.text('0' + m.toString());
									}
								}

							}

						}, interval);

					});

				};

				$(function() {
					$('.timer22').timer22(function() {
						//document.getElementById( 'timer-beep' ).play();
						responsiveVoice.speak("Ten Minuts Left", "UK English Male", {
							pitch: 1
						}, {
							rate: 1
						}, {
							volume: 1
						});
					});

				});
			</script>









			<?php include("copyright.php"); ?>
		</div>

		</body>




		<link href="css/question.css" media="screen" rel="stylesheet" type="text/css" />

		</html>