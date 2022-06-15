<?php

if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'administrator':
            outAdministrator();
            break;
        case 'jobseeker':
            outJobSeeker();
            break;
        case 'recruiter':
            outRecruiter();
            break;
    }
}

function outAdministrator()
{
    if (isset($_COOKIE['administrator'])) {
        setcookie('administrator', null, -1, '/JobPortal');
        if (isset($_COOKIE['administrator'])) {
            setcookie('administrator', null, -1, '/');
        }
    }
}

function outJobSeeker()
{
    if (isset($_COOKIE['jobseeker'])) {
        setcookie('jobseeker', null, -1, '/JobPortal');
        if (isset($_COOKIE['jobseeker'])) {
            setcookie('jobseeker', null, -1, '/');
        }
    }
}

function outRecruiter()
{
    if (isset($_COOKIE['recruiter'])) {
        setcookie('recruiter', null, -1, '/JobPortal');
        if (isset($_COOKIE['recruiter'])) {
            setcookie('recruiter', null, -1, '/');
        }
    }
}
