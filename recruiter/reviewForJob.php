<?php
require_once('../config.php');
if(isset($_POST['app_status']) && isset($_POST['remark']) && isset($_POST['app_id'])){
    
    $app_status = mysqli_real_escape_string($conn, $_POST['app_status']);
    $remark = mysqli_real_escape_string($conn, $_POST['remark']);
    $app_id = mysqli_real_escape_string($conn, $_POST['app_id']);
    
    $sql = "UPDATE applications SET app_status = $app_status , remark = '$remark' WHERE app_id = '$app_id'";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['note_type'] = 'success';
            $_SESSION['note_text'] = '<b>Review</b> added successfully.';

            $_SESSION['r_page'] = 'viewApplications';
            echo '<script>window.location.href = "../recruiter.php";</script>';
            exit();
        } 
} else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'All fileds are mandatory.';

    $_SESSION['r_page'] = 'viewApplications';
            
    header('Location: ../recruiter.php');
    exit();
}