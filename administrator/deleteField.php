<?php
include('../config.php');
include("../includes/verifyLogin.php");

$id = $_GET['q'];

if (isset($_GET['q'])) {

  $sql = "DELETE FROM fields WHERE fld_id='$id'";
  if ($conn->query($sql) === TRUE) {
    $_SESSION['note_type'] = 'success';
    $_SESSION['note_text'] = '<b> Field </b>is deleted successfully.';
  } else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = '<b>Note : </b> Something went wrong.';
  }

  header('Location: '. $_SERVER['HTTP_REFERER']);
  
  $_SESSION['a_page'] = 'viewFields';

  die();
}