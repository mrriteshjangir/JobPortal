<?php

if (!isset($_COOKIE['jobseeker']) && !isset($_COOKIE['recruiter']) && !isset($_COOKIE['administrator'])) {
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = '<b>Note : </b> You are not logged in.';

    header("Location: index.php");
    exit();
}
