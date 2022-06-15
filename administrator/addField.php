<?php
require_once('../config.php');
if (isset($_POST['fld_title'])) {

    $fld_title = mysqli_real_escape_string($conn, $_POST['fld_title']);

    // Current Date
    $applied_on = date("Y-m-d H:i:s");
    $sql = "INSERT INTO fields(fld_title , posted_on) VALUES ('$fld_title','$applied_on')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = 'Field for <b> ' . $fld_title . ' </b> added successfully.';

        $_SESSION['a_page'] = 'viewFields';
        echo '<script>window.location.href = "../administrator.php";</script>';
        exit();
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohh! Something went wrong';

        $_SESSION['a_page'] = 'viewFields';
        echo '<script>window.location.href = "../administrator.php";</script>';
        exit();
    }
} else {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = 'All fileds are mandatory.';

    $_SESSION['a_page'] = 'viewFields';
    echo '<script>window.location.href = "../administrator.php";</script>';
    exit();
}