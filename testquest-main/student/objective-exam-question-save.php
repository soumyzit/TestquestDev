<?php
include('include/configure.php');
include('login_check.php');

if (isset($_GET['exam_id']) && isset($_GET['id']) && isset($_GET['token'])) {
    $token = $_GET['token'];
    $exam_id = decrypt_string($_GET['exam_id']);
    $exam_start_time = date("H:i:s");

    // Validate and extract question and subquestion ID
    $quesData = explode('_', trim($_GET['id']));
    if (count($quesData) < 2) {
        echo "Invalid question identifier.";
        exit;
    }

    $question_id = intval($quesData[0]);
    $subquestion_id = intval($quesData[1]);

    $token_status_query = "SELECT * FROM main_exam_status WHERE exam_id='$exam_id' AND token='$token' AND student_id='{$_SESSION['student_id']}'";
    $check_token_status = mysqli_num_rows(mysqli_query($con, $token_status_query));

    if ($check_token_status == 1) {
        $query_main_exam_status = mysqli_fetch_array(mysqli_query($con, "SELECT id FROM main_exam_status WHERE exam_id='$exam_id' AND student_id='{$_SESSION['student_id']}' AND token='$token'"));
        $last_insert_id_for_main_exam_status = $query_main_exam_status['id'];
    } else {
        $Query_main_exam = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM main_exam WHERE exam_id='$exam_id' AND exam_status='1'"));

        $min = '+' . $Query_main_exam['exam_duration'] . ' minutes';
        $current_date_time = date("Y-m-d H:i:s");
        $exam_finish_time = date("Y-m-d H:i:s", strtotime($min));
        $exam_finish_time_duplicate = date("M d, Y H:i:s", strtotime($exam_finish_time));

        $query_main_exam_to_question_count = mysqli_query($con, "SELECT main_exam_to_question_id FROM main_exam_to_question WHERE exam_id ='$exam_id'");
        $total_question_in_this_exam = mysqli_num_rows($query_main_exam_to_question_count);

        $query_main_exam_to_question = mysqli_query($con, "SELECT SUM(Marks) AS total_marks FROM main_exam_to_question WHERE exam_id ='$exam_id'");
        $query_main_exam_to_question_result = mysqli_fetch_array($query_main_exam_to_question);
        $marks_total_in_this_exam = $query_main_exam_to_question_result['total_marks'];

        $passing_percentage = $Query_main_exam['passing_percentage'];
        $need_passing_score = (($marks_total_in_this_exam * $passing_percentage) / 100);

        $query_no_of_attemps_exam = "SELECT MAX(noofattemps) FROM main_exam_status WHERE exam_id='$exam_id' AND children_id='{$_SESSION['children_id']}'";
        $result_no_of_attemps_exam = mysqli_query($con, $query_no_of_attemps_exam);
        $row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
        $no_of_attemps_exam = $row_no_of_attemps_exam[0] + 1;
    }

    $exam_answer = $_POST;

    $query_main_exam_to_question = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM main_exam_to_question WHERE exam_id='$exam_id' AND question_id='$question_id' AND sub_question_id='$subquestion_id'"));
    $answer_type = !empty($query_main_exam_to_question['answer_type'])?$query_main_exam_to_question['answer_type']:'';
    $ans_value = "";
    $result_match = 0;

    if ($answer_type == '101') { // Radio (Single choice)
        $radio_box_value = 'radio_' . $question_id . '_' . $subquestion_id;
        $ans_value = isset($exam_answer[$radio_box_value]) ? $exam_answer[$radio_box_value] : "";

        if ($ans_value === $query_main_exam_to_question['correct_answer']) {
            $result_match = 1;
        } elseif ($ans_value === "") {
            $result_match = 2;
        }

        $existing_result_query = mysqli_query($con, "SELECT * FROM main_exam_result WHERE token='$token' AND student_id='{$_SESSION['student_id']}' AND exam_id='$exam_id' AND question_id='$question_id' AND sub_question_id='$subquestion_id'");
        if (mysqli_num_rows($existing_result_query) == 1) {
            $query_update = mysqli_query($con, "UPDATE main_exam_result SET user_answer='$ans_value', result='$result_match' WHERE token='$token' AND student_id='{$_SESSION['student_id']}' AND exam_id='$exam_id' AND question_id='$question_id' AND sub_question_id='$subquestion_id'");
        } else {
            $query_insert = mysqli_query($con, "INSERT INTO main_exam_result (exam_id, student_id, center_id, subjects_id, question_id, sub_question_id, user_answer, correct_answer, result, Marks, exam_given_date, main_exam_status_id, token) 
            VALUES ('$exam_id', '{$_SESSION['student_id']}', '{$_SESSION['center_id']}', '{$query_main_exam_to_question['subjects_id']}', '$question_id', '$subquestion_id', '$ans_value', '{$query_main_exam_to_question['correct_answer']}', '$result_match', '{$query_main_exam_to_question['Marks']}', NOW(), '$last_insert_id_for_main_exam_status', '$token')");
        }
    }

    if ($answer_type == '102') { // Checkbox (Multiple choice)
        for ($opt = 1; $opt <= 6; $opt++) {
            $check_box_value = 'check_' . $question_id . '_' . $subquestion_id . '_' . $opt;
            $ans_value .= isset($exam_answer[$check_box_value]) ? $exam_answer[$check_box_value] . ',' : ',';
        }

        $ans_value_sub = rtrim($ans_value, ',');

        if ($ans_value_sub === $query_main_exam_to_question['correct_answer']) {
            $result_match = 1;
        } elseif ($ans_value_sub === ",,,,,") {
            $result_match = 2;
        } else {
            $result_match = 0;
        }

        $existing_result_query = mysqli_query($con, "SELECT * FROM main_exam_result WHERE token='$token' AND student_id='{$_SESSION['student_id']}' AND exam_id='$exam_id' AND question_id='$question_id' AND sub_question_id='$subquestion_id'");
        if (mysqli_num_rows($existing_result_query) == 1) {
            $query_update = mysqli_query($con, "UPDATE main_exam_result SET user_answer='$ans_value_sub', result='$result_match' WHERE token='$token' AND student_id='{$_SESSION['student_id']}' AND exam_id='$exam_id' AND question_id='$question_id' AND sub_question_id='$subquestion_id'");
        } else {
            $query_insert = mysqli_query($con, "INSERT INTO main_exam_result (exam_id, student_id, center_id, subjects_id, question_id, sub_question_id, user_answer, correct_answer, result, Marks, exam_given_date, main_exam_status_id, token) 
            VALUES ('$exam_id', '{$_SESSION['student_id']}', '{$_SESSION['center_id']}', '{$query_main_exam_to_question['subjects_id']}', '$question_id', '$subquestion_id', '$ans_value_sub', '{$query_main_exam_to_question['correct_answer']}', '$result_match', '{$query_main_exam_to_question['Marks']}', NOW(), '$last_insert_id_for_main_exam_status', '$token')");
        }
    }
} else {
    echo "Invalid or missing parameters.";
    exit;
}
?>
