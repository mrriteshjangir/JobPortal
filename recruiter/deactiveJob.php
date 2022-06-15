<?php
include('../config.php');
include("../includes/verifyLogin.php");

$id = $_GET['q'];

if (isset($_GET['q'])) {

  $sql = "UPDATE jobs SET job_status = 0 WHERE job_id='$id'";
  if ($conn->query($sql) === TRUE) {
    $_SESSION['note_type'] = 'success';
    $_SESSION['note_text'] = '<b> Job </b>is deactivated successfully.';
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';
  }

  header('Location: '. $_SERVER['HTTP_REFERER']);
  
  $_SESSION['r_page'] = 'viewJobs';

  die();
}