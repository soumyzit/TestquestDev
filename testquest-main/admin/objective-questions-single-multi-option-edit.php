<?php
include('include/configure.php');
if (!in_array("4.2", $explode_permistion)) //100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success = '';
$error = '';
$option_1 = '';
$option_2 = '';
$option_3 = '';
$option_4 = '';
$option_5 = '';
$option_6 = '';
$Answer_1 = '';
$Answer_2 = '';
$Answer_3 = '';
$Answer_4 = '';
$Answer_5 = '';
$Answer_6 = '';
if (isset($_POST['submit']) and $_POST['subjects_id'] != "" and $_POST['question_id'] != "") {
	$subjects_id = decrypt_string($_POST['subjects_id']);
	$question_id = decrypt_string($_POST['question_id']);

	$total_questions = 1;
	$answer_type = '102';
	$question_type = '504';

	$query_update_question = mysqli_query($con, "update question set difficulty_level='" . $_POST['difficulty_level'] . "', total_options='" . $_POST['total_options'] . "' where question_id='" . $question_id . "' and subjects_id='" . $subjects_id . "'");

	$query_question_description_delete = mysqli_query($con, "delete from question_description where question_id='" . $question_id . "'");

	$lastinsert_id = mysqli_insert_id($con);

	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) {
		$query_question_description = mysqli_query($con, "INSERT INTO question_description (question_id, subjects_id, languages_id, main_question) VALUES('" . $question_id . "','" . $subjects_id . "','" . $languages[$i]['id'] . "','" . $_POST['question'][$languages[$i]['id']] . "')");
	}

	$query_question_audio_video_paragraph_delete = mysqli_query($con, "delete from question_audio_video_paragraph where question_id='" . $question_id . "'");

	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) {
		for ($o = 1, $p = $_POST['total_options']; $o <= $p; $o++) {
			if ($o == 1) {
				$option_11 = 'option_' . $o;
				$option_1 = isset($_POST[$option_11][$languages[$i]['id']]) ? $_POST[$option_11][$languages[$i]['id']] : false;
			}
			if ($o == 2) {
				$option_22 = 'option_' . $o;
				$option_2 = isset($_POST[$option_22][$languages[$i]['id']]) ? $_POST[$option_22][$languages[$i]['id']] : false;
			}
			if ($o == 3) {
				$option_33 = 'option_' . $o;
				$option_3 = isset($_POST[$option_33][$languages[$i]['id']]) ? $_POST[$option_33][$languages[$i]['id']] : false;
			}
			if ($o == 4) {
				$option_44 = 'option_' . $o;
				$option_4 = isset($_POST[$option_44][$languages[$i]['id']]) ? $_POST[$option_44][$languages[$i]['id']] : false;
			}
			if ($o == 5) {
				$option_55 = 'option_' . $o;
				$option_5 = isset($_POST[$option_55][$languages[$i]['id']]) ? $_POST[$option_55][$languages[$i]['id']] : false;
			}
			if ($o == 6) {
				$option_66 = 'option_' . $o;
				$option_6 = isset($_POST[$option_66][$languages[$i]['id']]) ? $_POST[$option_66][$languages[$i]['id']] : false;
			}
			if ($answer_type == '102') {
				if ($o == 1) {

					$Answer_11 = 'Answer_' . $o;
					$Answer_1 = isset($_POST[$Answer_11]) ? $_POST[$Answer_11] : false;
				}

				if ($o == 2) {
					$Answer_22 = 'Answer_' . $o;
					$Answer_2 = isset($_POST[$Answer_22]) ? $_POST[$Answer_22] : false;
				}
				if ($o == 3) {
					$Answer_33 = 'Answer_' . $o;
					$Answer_3 = isset($_POST[$Answer_33]) ? $_POST[$Answer_33] : false;
				}
				if ($o == 4) {
					$Answer_44 = 'Answer_' . $o;
					$Answer_4 = isset($_POST[$Answer_44]) ? $_POST[$Answer_44] : false;
				}
				if ($o == 5) {
					$Answer_55 = 'Answer_' . $o;
					$Answer_5 = isset($_POST[$Answer_55]) ? $_POST[$Answer_55] : false;
				}
				if ($o == 6) {
					$Answer_66 = 'Answer_' . $o;
					$Answer_6 = isset($_POST[$Answer_66]) ? $_POST[$Answer_66] : false;
				}
			}
		}

		if ($answer_type == '102') {
			$correct_answer = $Answer_1 . ',' . $Answer_2 . ',' . $Answer_3 . ',' . $Answer_4 . ',' . $Answer_5 . ',' . $Answer_6;
			$query_question_description = mysqli_query($con, "INSERT INTO question_audio_video_paragraph (question_id, subjects_id, languages_id, sub_question_id, sub_question,  hint, explanation, options_1, options_2, options_3, options_4, options_5, options_6, Marks, correct_answer) VALUES('" . $question_id . "','" . $subjects_id . "', '" . $languages[$i]['id'] . "','0','', '" . $_POST['hint'][$languages[$i]['id']] . "', '" . $_POST['explanation'][$languages[$i]['id']] . "',	'" . $option_1 . "', '" . $option_2 . "', '" . $option_3 . "', '" . $option_4 . "', '" . $option_5 . "', '" . $option_6 . "', '" . $_POST['marks'] . "','" . $correct_answer . "')");
		}
	}
	if ($query_question_description) {
		$message_success .= constant('TI_QUESTION_EDIT_MESSAGE');
	} else {
		$error .=  constant('TI_QUESTION_EDIT_MYSQL_ERROR');
	}
}
if (!empty($_GET['qid']) and !empty($_GET['sid'])) {
	$question_id = decrypt_string($_GET['qid']);
	$subjects_id = decrypt_string($_GET['sid']);

	$query_question = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM question where question_id='" . $question_id . "' and  subjects_id='" . $subjects_id . "'"));

	$query_question_audio_video_paragrap_answer = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM question_audio_video_paragraph where question_id='" . $question_id . "' and languages_id='" . $_SESSION['admin_languages_id'] . "'"));
	$correct_answer_explode = explode(",", $query_question_audio_video_paragrap_answer['correct_answer']);
} else {
	redirect_to('subject.php');
}



?>

<script language="javascript" type="text/javascript">
	function getXMLHTTP() {
		var xmlhttp = false;
		try {
			xmlhttp = new XMLHttpRequest();
		} catch (e) {
			try {
				xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
			} catch (e) {
				try {
					xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				} catch (e1) {
					xmlhttp = false;
				}
			}
		}

		return xmlhttp;
	}


	function getsubject(total_options, question_id, subject_id) {
		var strURL = "objective-questions-multi-total-options-edit.php?total_options=" + total_options + "&question_id=" + question_id + "&subject_id=" + subject_id;
		var req = getXMLHTTP();

		if (req) {

			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {
						document.getElementById('totaloptiondiv').innerHTML = req.responseText;


						<?php
						for ($q = 1, $m = 7; $q < $m; $q++) {
							for ($t = 0, $d = sizeof($languages); $t < $d; $t++) {
						?>
								CKEDITOR.replace("option_<?php echo $q; ?>[<?php echo $languages[$t]['id']; ?>]");
								CKEDITOR.config.allowedContent = true;


						<?php
							}
						} ?>
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}
			}

			req.open("GET", strURL, true);
			req.send(null);
		}

	}
</script>









<div class="main-content">
	<div class="container-fluid">
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"> <i class="icon-question-sign"></i><?php echo constant('TI_MAIN_HEADING_VIEWQUESTION'); ?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_VIEWQUESTION') . constant('TI_SUB_HEADING3_VIEWQUESTION_TYPE_3'); ?></a>
					</li>
				</ul>
				<div style="float:right;margin-top:3px;margin-right:3px"><a href="objective-questions-view.php?sid=<?php echo $_GET['sid']; ?>" class="btn btn-black" /><?php echo constant('TI_BUTTON_BACK'); ?> </a></div>
			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<?php include("message.php"); ?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
							<div class="padded">
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls">
										<div class="box closable-chat-box">
											<div class="box-content padded"></div>
										</div>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS'); ?></label>
									<div class="controls">
										<?php
										echo get_question_for_edit($question_id);
										?>
									</div>
								</div>
							</div>

							<div class="padded">
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_TOTAL_OPTIONS'); ?></label>
									<div class="controls">
										<select name="total_options" onChange="getsubject(this.value,<?php echo $question_id; ?>,<?php echo $subjects_id; ?>)">
											<option value=""><?php echo constant('TI_DROPDOWN_VIEWQUESTION_TOTAL_OPTIONS'); ?></option>
											<option value="1" <?php if ($query_question['total_options'] == '1') {
																					echo 'selected="selected"';
																				} ?>>1</option>
											<option value="2" <?php if ($query_question['total_options'] == '2') {
																					echo 'selected="selected"';
																				} ?>>2</option>
											<option value="3" <?php if ($query_question['total_options'] == '3') {
																					echo 'selected="selected"';
																				} ?>>3</option>
											<option value="4" <?php if ($query_question['total_options'] == '4') {
																					echo 'selected="selected"';
																				} ?>>4</option>
											<option value="5" <?php if ($query_question['total_options'] == '5') {
																					echo 'selected="selected"';
																				} ?>>5</option>
											<option value="6" <?php if ($query_question['total_options'] == '6') {
																					echo 'selected="selected"';
																				} ?>>6</option>
										</select>
									</div>
								</div>
							</div>
							<div class="padded">
								<!-- <div id="totaloptiondiv"></div>	 -->
								<div class="control-group" id="totaloptiondiv">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_OPTIONS'); ?></label>
									<div class="controls">
										<table class="QuestionTableGenerator"><!-- fitst start -->
											<tr>
												<td>
													<?php
													$total_options = $query_question['total_options'] + 1;
													for ($q = 1, $m = $total_options; $q < $m; $q++) {

													?>
														<table><!-- second start -->
															<tr>
																<td style="text-align:center">
																	<input type="checkbox" name="Answer_<?php echo $q; ?>" value="<?php echo $q; ?>" <?php if (in_array($q, $correct_answer_explode)) {
																																																								echo 'checked="checked"';
																																																							} ?>>
																</td>
																<?php
																for ($i = 0, $n = sizeof($languages); $i < $n; $i++) {
																	$query_question_audio_video_paragrap_options = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM question_audio_video_paragraph where question_id='" . $question_id . "' and languages_id='" . $languages[$i]['id'] . "'"));

																	$options = 'options_' . $q;
																?>
																	<td>

																		<span style="font-weight:500;"><?php echo constant('TI_LABEL_VIEWQUESTION_OPTION') . $q; ?><i class="icon-long-arrow-right"></i><?php echo $languages[$i]['name'] ?><span>&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory']; ?>/images/<?php echo $languages[$i]['image'] ?>" title="<?php echo $languages[$i]['name'] ?>"><br /><br />

																				<textarea rows="5" cols="50" name="option_<?php echo $q; ?>[<?php echo $languages[$i]['id']; ?>]" class="validate[required]" id="option_<?php echo $q; ?>[<?php echo $languages[$i]['id']; ?>]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_OPTION') . $q; ?>"><?php echo $query_question_audio_video_paragrap_options[$options]; ?></textarea>

																				<script>
																					CKEDITOR.replace("option_<?php echo $q; ?>[<?php echo $languages[$i]['id']; ?>]");
																					CKEDITOR.config.allowedContent = true;
																				</script>


																	</td>
																<?php
																}
																?>
															</tr>
														</table><!-- second end -->
													<?php } ?>
												</td>
											</tr>
										</table>
									</div>
								</div>

							</div>

							<div class="padded">
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS'); ?></label>
									<div class="controls">
										<?php echo get_marks_for_edit($question_id); ?>
									</div>
								</div>
							</div>
							<div class="padded">
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL'); ?></label>
									<div class="controls">
										<select name="difficulty_level">
											<option value="Easy" <?php if ($query_question['difficulty_level'] == 'Easy') {
																							echo 'selected="selected"';
																						} ?>><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_EASY'); ?></option>
											<option value="Medium" <?php if ($query_question['difficulty_level'] == 'Medium') {
																								echo 'selected="selected"';
																							} ?>><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_MEDIUM'); ?></option>
											<option value="Hard" <?php if ($query_question['difficulty_level'] == 'Hard') {
																							echo 'selected="selected"';
																						} ?>><?php echo constant('TI_QUESTION_DIFFICULTY_LAVEL_HARD'); ?></option>
										</select>
									</div>
								</div>
							</div>




							<div class="padded">
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_HINT'); ?></label>
									<div class="controls">
										<?php
										echo get_hint_for_edit($question_id);
										?>
									</div>
								</div>
							</div>





							<div class="padded">
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_EXPLANATION'); ?></label>
									<div class="controls">
										<?php
										echo get_explanation_for_edit($question_id);
										?>
									</div>
								</div>
							</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_VIEWQUESTION_EDIT_QUESTION'); ?></button>
								<input type="hidden" value="Add Question" name="submit">
								<input type="hidden" value="<?php echo $_REQUEST['sid']; ?>" name="subjects_id">
								<input type="hidden" value="<?php echo $_REQUEST['qid']; ?>" name="question_id">

							</div>
						</form>
					</div>
				</div>


			</div>
		</div>
	</div>
</div>
<?php include("copyright.php"); ?>
</div>
</div>
</body>

</html>