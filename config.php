<?php
date_default_timezone_set('Asia/Kolkata');
$username = "root";
$password = "";
$server = "localhost";
$db = "JobPortal";
$conn = new mysqli($server, $username, $password, $db);

// Project Name
$projectTitle = 'Job Portal';

// Start Session
session_start();

// Logged Users value
if (isset($_COOKIE['administrator'])) {
    setName($conn, 'administrator', 'email');
} else if (isset($_COOKIE['jobseeker'])) {
    setName($conn, 'jobseeker', 'js_id');
} else if (isset($_COOKIE['recruiter'])) {
    setName($conn, 'recruiter', 'rec_id');
}

// Sets Name of logged user
function setName($conn, $usr, $by)
{
    global $loggedUsrName;
    $fetchUser = "SELECT * FROM " . $usr . " WHERE " . $by . " = '" . $_COOKIE[$usr] . "'";
    $resUser = $conn->query($fetchUser);
    if ($resUser->num_rows > 0) {
        while ($User = $resUser->fetch_assoc()) {
            $loggedUsrName = $User['fullname'];
        }
    }
}

function getTime($oldTime)
{
    $newT = new DateTime($oldTime);
    $date = $newT->format('d/m/y');
    $time = $newT->format('h:i A');
    return array($date, $time);
}

// Change password
if (isset($_POST['udatePass'])) {
    function changeMyPassword($conn, $tbl, $usr)
    {
        $oldPass = mysqli_real_escape_string($conn, $_POST['old']);
        $newPass = mysqli_real_escape_string($conn, $_POST['new']);

        $newPass = md5($newPass);

        if ($tbl != 'administrator') {
            $fetch = "SELECT pass FROM " . $tbl . " WHERE " . $usr . " = " . $_COOKIE[$tbl] . "";
        } else {
            $fetch = "SELECT pass FROM " . $tbl . " WHERE " . $usr . " = '" . $_COOKIE[$tbl] . "'";
        }

        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                if (md5($oldPass) == $row['pass']) {
                    if ($tbl != 'administrator') {
                        $sql = "UPDATE " . $tbl . " SET pass = '$newPass' WHERE " . $usr . " = " . $_COOKIE[$tbl] . "";
                    } else {
                        $sql = "UPDATE " . $tbl . " SET pass = '$newPass' WHERE " . $usr . " = '" . $_COOKIE[$tbl] . "'";
                    }

                    if ($conn->query($sql) === TRUE) {
                        $_SESSION['note_type'] = 'success';
                        $_SESSION['note_text'] = '<b> Password </b> updated successfully.';

                        header('Location: ' . $_SERVER['HTTP_REFERER']);
                        exit();
                    } else {
                        $_SESSION['note_type'] = 'error';
                        $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

                        header('Location: ' . $_SERVER['HTTP_REFERER']);
                        exit();
                    }
                } else {
                    echo $conn->error;
                    $_SESSION['note_type'] = 'error';
                    $_SESSION['note_text'] = 'Ohhh ! Old password is wrong.';

                    header('Location: ' . $_SERVER['HTTP_REFERER']);
                    exit();
                }
            }
        }
    }

    if (isset($_COOKIE['administrator'])) {
        changeMyPassword($conn, "administrator", "email");
    } else if (isset($_COOKIE['jobseeker'])) {
        changeMyPassword($conn, "jobseeker", "js_id");
    } else if (isset($_COOKIE['recruiter'])) {
        changeMyPassword($conn, "recruiter", "rec_id");
    }
}
