<?php
include('include/configure.php');

// Get and sanitize exam ID and token
$exam_id = decrypt_string($_GET["eid"]);
$token = $_GET['token'];

// Fetch main exam data
$query_exam = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM main_exam WHERE exam_id='" . $exam_id . "'"));

// Fetch exam description in selected language
$query_description = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM main_exam_description WHERE exam_id='" . $exam_id . "' AND languages_id='" . $_SESSION['student_languages_id'] . "'"));

// Check re-exam rule
if ($query_exam['re_exam_day'] == 0) {
    // No re-exam waiting period

    $query1 = "
        SELECT MAX(id) AS main_exam_status_id, MAX(exam_date) AS max_date 
        FROM main_exam_status 
        WHERE subject_choose = '" . $query_exam['subject_choose'] . "' 
            AND center_id = '" . $_SESSION['center_id'] . "' 
            AND exam_id = '" . $exam_id . "' 
            AND student_id = '" . $_SESSION['student_id'] . "'
    ";

    $result1 = mysqli_query($con, $query1);
    $row1 = mysqli_fetch_array($result1);

    $date2 = $row1['max_date'] ?? '';
    $main_exam_status_id = $row1['main_exam_status_id'] ?? '';

    // Get the latest exam status
    $Exam_status = '';
    if (!empty($main_exam_status_id)) {
        $query_status_result = mysqli_fetch_array(mysqli_query($con, "
            SELECT * 
            FROM main_exam_status 
            WHERE subject_choose = '" . $query_exam['subject_choose'] . "' 
                AND center_id = '" . $_SESSION['center_id'] . "' 
                AND exam_id = '" . $exam_id . "' 
                AND student_id = '" . $_SESSION['student_id'] . "' 
                AND id = '" . $main_exam_status_id . "'
        "));
        $Exam_status = $query_status_result['status'] ?? '';
    }

    // Show buttons based on exam status
    if ($Exam_status == 1) {
        // In progress
        ?>
        <a style="cursor:pointer;" onclick="isChecked(); return false;">
            <div class="btn btn-gray btn-small">
                <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
            </div>
        </a>
        <?php
    } elseif ($Exam_status == 2) {
        // Completed
        ?>
        <a style="cursor:pointer;">
            <div class="btn btn-black btn-small">
                <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM'); ?>
            </div>
        </a>
        <?php
    } else {
        // First attempt or status unknown
        $date1 = date('Y-m-d');
        $days = floor(abs((strtotime($date1) - strtotime($date2))) / (60 * 60 * 24));
        $re_exam_day = $query_exam['re_exam_day'];
        if ($days >= $re_exam_day) {
            ?>
            <a style="cursor:pointer;" onclick="isChecked(); return false;">
                <div class="btn btn-gray btn-small">
                    <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
                </div>
            </a>
            <?php
        } else {
            ?>
            <a style="cursor:pointer;">
                <div class="btn btn-red btn-small">
                    <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
                </div>
            </a>
            <?php
        }
    }
} else {
    // Re-exam waiting period is set

    $query1 = "
        SELECT MAX(id) AS main_exam_status_id, MAX(exam_date) AS max_date 
        FROM main_exam_status 
        WHERE subject_choose = '" . $query_exam['subject_choose'] . "' 
            AND center_id = '" . $_SESSION['center_id'] . "' 
            AND exam_id = '" . $exam_id . "' 
            AND student_id = '" . $_SESSION['student_id'] . "'
    ";

    $result1 = mysqli_query($con, $query1);
    $row1 = mysqli_fetch_array($result1);

    $date2 = $row1['max_date'] ?? '';
    $main_exam_status_id = $row1['main_exam_status_id'] ?? '';

    if (empty($main_exam_status_id)) {
        $Exam_status = 0;
    } else {
        $query_status_result = mysqli_fetch_array(mysqli_query($con, "
            SELECT * 
            FROM main_exam_status 
            WHERE subject_choose = '" . $query_exam['subject_choose'] . "' 
                AND center_id = '" . $_SESSION['center_id'] . "' 
                AND exam_id = '" . $exam_id . "' 
                AND student_id = '" . $_SESSION['student_id'] . "' 
                AND id = '" . $main_exam_status_id . "'
        "));
        $Exam_status = $query_status_result['status'] ?? '';
    }

    // Show button based on exam status and re-exam timing
    $date1 = date('Y-m-d');
    $days = floor(abs((strtotime($date1) - strtotime($date2))) / (60 * 60 * 24));
    $re_exam_day = $query_exam['re_exam_day'];

    if ($Exam_status == 1) {
        ?>
        <a style="cursor:pointer;" onclick="isChecked(); return false;">
            <div class="btn btn-gray btn-small">
                <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
            </div>
        </a>
        <?php
    } elseif ($Exam_status == 2) {
        if ($days >= $re_exam_day) {
            ?>
            <a style="cursor:pointer;" onclick="isChecked(); return false;">
                <div class="btn btn-gray btn-small">
                    <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
                </div>
            </a>
            <?php
        } else {
            ?>
            <a style="cursor:pointer;">
                <div class="btn btn-black btn-small">
                    <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
                </div>
            </a>
            <?php
        }
    } else {
        if ($days >= $re_exam_day) {
            ?>
            <a style="cursor:pointer;" onclick="isChecked(); return false;">
                <div class="btn btn-gray btn-small">
                    <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
                </div>
            </a>
            <?php
        } else {
            ?>
            <a style="cursor:pointer;">
                <div class="btn btn-red btn-small">
                    <i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM'); ?>
                </div>
            </a>
            <?php
        }
    }
}
?>
