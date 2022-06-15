<?php
function signupValid()
{
    $errors = array();

    // For Name Validation <--- Code Starts Here

    if (!$_POST['usrName']) {
        $errors['nameErr'] = "Name could not be empty";
    } else if (!preg_match("#^[A-Za-z ]*$#", $_POST['usrName'])) {
        $errors['nameErr'] = "Name can't be like this";
    } else if (strlen($_POST['usrName']) <= 2) {
        $errors['nameErr'] = "Name could not be less than 2 Characters";
    } else if (strlen($_POST['usrName']) > 50) {
        $errors['nameErr'] = "Name could not be more than 50 Characters";
    }

    // For Name Validation <--- Code Ends Here

    // For Email Validation <--- Code Starts Here

    if (!$_POST['usrEmail']) {
        $errors['emailErr'] = "Email could not be empty";
    } else if (!filter_var($_POST['usrEmail'], FILTER_VALIDATE_EMAIL)) {
        $errors['emailErr'] = "Not a valid email structure";
    } else if (strlen($_POST['usrEmail']) <= 10) {
        $errors['emailErr'] = "Email could not be less than 10 Characters";
    } else if (strlen($_POST['usrEmail']) > 100) {
        $errors['emailErr'] = "Email could not be more than 100 Characters";
    }

    // For Email Validation <--- Code Ends Here


    // For Password Validation <--- Code Starts Here

    if (!$_POST['usrPass']) {
        $errors['passErr'] = "Password could not be empty";
    } elseif (!preg_match("#[0-9]+#", $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Number!";
    } elseif (!preg_match("#[A-Z]+#", $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Capital Letter!";
    } elseif (!preg_match("#[a-z]+#", $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Lowercase Letter!";
    } elseif (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Special Character !" . "<br>";
    } else if (strlen($_POST['usrPass']) <= 6) {
        $errors['passErr'] = "Password could not be less than 6 Characters";
    } else if (strlen($_POST['usrPass']) >= 15) {
        $errors['passErr'] = "Password could not be more than 15 Characters";
    }
    // For Password Validation <--- Code Ends Here

    return $errors;
}

function loginValid()
{
    $errors = array();

    // For Email Validation <--- Code Starts Here

    if (!$_POST['usrEmail']) {
        $errors['emailErr'] = "Email could not be empty";
    } else if (!filter_var($_POST['usrEmail'], FILTER_VALIDATE_EMAIL)) {
        $errors['emailErr'] = "Not a valid email structure";
    } else if (strlen($_POST['usrEmail']) <= 10) {
        $errors['emailErr'] = "Email could not be less than 10 Characters";
    } else if (strlen($_POST['usrEmail']) > 100) {
        $errors['emailErr'] = "Email could not be more than 100 Characters";
    }

    // For Email Validation <--- Code Ends Here


    // For Password Validation <--- Code Starts Here

    if (!$_POST['usrPass']) {
        $errors['passErr'] = "Password could not be empty";
    } elseif (!preg_match("#[0-9]+#", $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Number!";
    } elseif (!preg_match("#[A-Z]+#", $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Capital Letter!";
    } elseif (!preg_match("#[a-z]+#", $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Lowercase Letter!";
    } elseif (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $_POST['usrPass'])) {
        $errors['passErr'] = "Your Password Must Contain At Least 1 Special Character !" . "<br>";
    } else if (strlen($_POST['usrPass']) <= 6) {
        $errors['passErr'] = "Password could not be less than 6 Characters";
    } else if (strlen($_POST['usrPass']) >= 15) {
        $errors['passErr'] = "Password could not be more than 15 Characters";
    }
    // For Password Validation <--- Code Ends Here

    return $errors;
}