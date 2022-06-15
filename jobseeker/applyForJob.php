<?php
require_once('../config.php');
if(isset($_POST['greetig']) && isset($_POST['js_id']) && isset($_POST['job_id']) && isset($_POST['job_location'])){
    // Generate app Id
    $app_id = chr(rand(66, 89)) . chr(rand(66, 89)) . rand(0000, 1111) . round(microtime(true));

    $greetig = mysqli_real_escape_string($conn, $_POST['greetig']);
    $js_id = mysqli_real_escape_string($conn, $_POST['js_id']);
    $job_id = mysqli_real_escape_string($conn, $_POST['job_id']);
    $job_location = mysqli_real_escape_string($conn, $_POST['job_location']);

    // Current Date
    $applied_at = date("Y-m-d H:i:s");
    $sql = "INSERT INTO applications(app_id, job_id, js_id, greetig,job_location, applied_at) 
            VALUES ('$app_id','$job_id',$js_id,'$greetig','$job_location','$applied_at')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = 'Applied for <b> Job </b> successfully.';

            $_SESSION['j_page'] = 'viewApplications';
            echo '<script>window.location.href = "../jobseeker.php";</script>';
            exit();
        } 
} else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'All fileds are mandatory.';
            
    header('Location: ../jobs.php');
    exit();
}