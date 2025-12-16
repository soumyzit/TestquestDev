<?php
include('include/configure.php');
include('login_check.php');

include('include/meta_tag.php');
include ('message.php');

$message_success = "";
// $debug = true;
function debug_log($msg)
{
  global $debug;
  if ($debug) echo "<pre>$msg</pre>";
}

if (isset($_GET['qid'])) {
  $question_id = decrypt_string($_GET['qid']);

  if ($question_id > 0) {
    // DELETE from question_audio_video_paragraph
    $stmt = mysqli_prepare(
      $con,
      "DELETE FROM question_audio_video_paragraph WHERE question_id = ?"
    );
    mysqli_stmt_bind_param($stmt, 'i', $question_id);
    if (mysqli_stmt_execute($stmt)) {
      // sdebug_log("✅ Deleted from question_audio_video_paragraph");
    } else {
      debug_log("Error:-" . mysqli_error($con));
    }

    // DELETE from question_description
    $stmt = mysqli_prepare(
      $con,
      "DELETE FROM question_description WHERE question_id = ?"
    );
    mysqli_stmt_bind_param($stmt, 'i', $question_id);
    if (mysqli_stmt_execute($stmt)) {
      // debug_log("✅ Deleted from question_description");
    } else {
      debug_log("Error:-" . mysqli_error($con));
    }

    //Delete from question
    $stmt = mysqli_prepare(
      $con,
      "DELETE FROM question WHERE question_id = ?"
    );
    mysqli_stmt_bind_param($stmt, 'i', $question_id);
    if (mysqli_stmt_execute($stmt)) {
      // debug_log(" Deleted from question");
    } else {
      debug_log("Error:- " . mysqli_error($con));
    }

    if ($stmt) {
      // $message_success = "Question deleted successfully";
      // header("Location: objective-questions-view.php?sid=".$_GET['sid']);
        $_SESSION['message_success'] = constant('TI_MESSAGE_VIEWQUESTION_SUCCESSFULLY_DELETE');
        redirect_to("objective-questions-view.php?sid=" . $_GET['sid']);
        exit(); 
     
      // $redirect_url = "objective-questions.php";
      // if (isset($_GET['sid'])) {
      //   $redirect_url .= "?sid=" . urlencode($_GET['sid']);
      // }
      // header("Location: " . $redirect_url);
      // exit();
    }
  } else {
    debug_log(" Parsed ID is invalid: " . htmlspecialchars($_GET['qid']));
    debug_log("Simulated query: DELETE FROM question WHERE id = $question_id");
  }
} else {
  debug_log(" Missing qid");
  debug_log("Simulated query: DELETE FROM question WHERE id = 'not set'");
}
