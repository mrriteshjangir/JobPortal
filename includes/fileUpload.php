<?php
$status = -1;

$rand = 0000;

$temp = explode(".", $_FILES['myFile']['name']);

$newFileName = $fileInit . round(microtime(true)) . "-" . $rand++ . "." . end($temp);

$path = $dir . $newFileName;

$ext = pathinfo($_FILES['myFile']['name'], PATHINFO_EXTENSION);

if ($type == 'image') {
    if ($_FILES['myFile']['size'] == NULL) {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "Logo is mandatory";
    } else if ($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'svg') {
        if (!file_exists($path)) {
            if ($_FILES['myFile']['size'] < !500000) {
                $status = 0;
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = "The limit of logo is exiced.The allowed size is 500 KB.";
            }
        } else {
            $status = 0;
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = "This logo is already uploaded.";
        }
    } else {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "<b> " . strtoupper($ext) . " </b> type of logo is not allowed here.";
    }
} else if ($type == 'document') {
    if ($_FILES['myFile']['size'] == NULL) {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "Document upload is mandatory";
    } else if ($ext == 'pdf' || $ext == 'doc' || $ext == 'docx') {
        if (!file_exists($path)) {
            if ($_FILES['myFile']['size'] < !500000) {
                $status = 0;
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = "The limit of Document is exiced.The allowed size is 500 KB.";
            }
        } else {
            $status = 0;
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = "This Document is already uploaded.";
        }
    } else {
        $status = 0;
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = "<b> " . strtoupper($ext) . " </b>  type of Document is not allowed here.";
    }
} else {
    $status = 0;
    $_SESSION['note_type'] = 'error';
    $_SESSION['note_text'] = "<b> Note : </b> file type is missing.";
}