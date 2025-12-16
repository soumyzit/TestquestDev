<?php
include('include/configure.php');

if (!in_array("6.2", $explode_permistion)) {
    redirect_to("dashboard.php");
}
include('login_check.php');

if (!empty($_GET['sid'])) {
   $student_id = decrypt_string($_GET['sid']); 

//  echo"SELECT * FROM student WHERE student_id = '$student_id'";die;
    $select2 =$con->query("SELECT * FROM student WHERE student_id = '$student_id'");
    //  mysqli_query($con, "SELECT payment_status FROM student WHERE student_id = '$student_id'");
    
    if ($row2 = mysqli_fetch_assoc($select2)) {
        $current_status = $row2['payment_status'];
        $new_status = ($current_status == 0) ? 1 : 0;


        //  echo"UPDATE student SET payment_status = '$new_status' WHERE student_id = '$student_id'";die;
        $update =$con->query("UPDATE student SET payment_status = '$new_status' WHERE student_id = '$student_id'"); 
        // mysqli_query($con, "UPDATE student SET payment_status = '$new_status' WHERE student_id = '$student_id'");
        
        if ($update) {
            redirect_to("student.php");
        } else {
            echo "Update failed: " . mysqli_error($con);
        }
    } else {
        echo "Invalid Exam ID";
    }
}
?>
