<?php
require_once('./config.php');
require_once('./includes/verifyLogin.php');

$pageTitle = 'Administrator';
if(isset($_POST['updateAc'])){
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE administrator SET fullname = '$fullname', email = '$email'";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['note_type'] = 'success';
        $_SESSION['note_text'] = '<b> Account </b> upadted successfully.';

        setcookie('administrator', $email, time() + (86400 * 30));

        $_SESSION['a_page'] = 'dashboard';
        echo '<script>window.location.href = "administrator.php";</script>';
        exit();
    } else {
        $_SESSION['note_type'] = 'error';
        $_SESSION['note_text'] = 'Ohh! Something went wrong';

        $_SESSION['a_page'] = 'dashboard';
        echo '<script>window.location.href = "administrator.php";</script>';
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php require_once('./includes/head.php'); ?>
</head>

<body onload="startTime()">
    <!-- Navbar -->
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container mt-5 mb-5" id="main-box">
        <h1 class="h1 text-center text-capitalize"> 🎀 welcome, <?php echo $loggedUsrName; ?> 🎀</h1>
        <div class="row border border-info border-2 rounded p-4 " id="row">
            <div class="d-flex align-items-start">
                <div class="nav flex-column nav-pills me-3 col-3 col-md-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="btn btn-secondary mb-3 border-0 btn-dashboard <?php if (!isset($_SESSION['a_page'])) {
                                                                                        echo 'active';
                                                                                    } else if (isset($_SESSION['a_page'])) {
                                                                                        if ($_SESSION['a_page'] == 'dashboard') {
                                                                                            echo 'active';
                                                                                        }
                                                                                    } ?>" data-bs-toggle="pill" data-bs-target="#dashboard" aria-controls="dashboard" aria-selected="true">Dashboard</button>
                    <button class="btn btn-secondary mb-3 border-0 <?php if (isset($_SESSION['a_page'])) {
                                                                        if ($_SESSION['a_page'] == 'viewFields') {
                                                                            echo 'active';
                                                                        }
                                                                    } ?>" data-bs-toggle="pill" data-bs-target="#fields-list" aria-controls="fields-list" aria-selected="false">Job Feilds</button>
                    <button class="btn btn-secondary mb-3 border-0 <?php if (isset($_SESSION['a_page'])) {
                                                                        if ($_SESSION['a_page'] == 'jobList') {
                                                                            echo 'active';
                                                                        }
                                                                    } ?>" data-bs-toggle="pill" data-bs-target="#jobs-list" aria-controls="jobs-list" aria-selected="false">Jobs list</button>
                    <button class="btn btn-secondary mb-3 border-0 <?php if (isset($_SESSION['a_page'])) {
                                                                        if ($_SESSION['a_page'] == 'jsList') {
                                                                            echo 'active';
                                                                        }
                                                                    } ?>" data-bs-toggle="pill" data-bs-target="#js-list" aria-controls="js-list" aria-selected="false">Job Seekers</button>
                    <button class="btn btn-secondary mb-3 border-0 <?php if (isset($_SESSION['a_page'])) {
                                                                        if ($_SESSION['a_page'] == 'recList') {
                                                                            echo 'active';
                                                                        }
                                                                    } ?>" data-bs-toggle="pill" data-bs-target="#rec-list" aria-controls="rec-list" aria-selected="false">Recruiters</button>
                    <input class="btn btn-secondary border-0 logout" type="submit" name="administrator" value="Logout" />
                </div>
                <div class="tab-content border-start border-info border-5 ps-3 col-9 col-md-10" id="tabContent">
                    <div class="tab-pane fade <?php if (!isset($_SESSION['a_page'])) {
                                                    echo 'show active';
                                                } else if (isset($_SESSION['a_page'])) {
                                                    if ($_SESSION['a_page'] == 'dashboard') {
                                                        echo 'show active';
                                                    }
                                                } ?>" id="dashboard" role="tabpanel">
                        <?php require_once("./administrator/dashboard.php"); ?>
                    </div>
                    <div class="tab-pane fade <?php if (isset($_SESSION['a_page'])) {
                                                    if ($_SESSION['a_page'] == 'viewFields') {
                                                        echo 'show active';
                                                    }
                                                } ?>" id="fields-list" role="tabpanel">
                        <?php require_once("./administrator/fieldList.php"); ?>
                    </div>
                    <div class="tab-pane fade <?php if (isset($_SESSION['a_page'])) {
                                                    if ($_SESSION['a_page'] == 'jobList') {
                                                        echo 'show active';
                                                    }
                                                } ?>" id="jobs-list" role="tabpanel">
                        <?php require_once("./administrator/jobList.php"); ?>
                    </div>
                    <div class="tab-pane fade <?php if (isset($_SESSION['a_page'])) {
                                                    if ($_SESSION['a_page'] == 'jsList') {
                                                        echo 'show active';
                                                    }
                                                } ?>" id="js-list" role="tabpanel">
                        <?php require_once("./administrator/jsList.php"); ?>
                    </div>
                    <div class="tab-pane fade <?php if (isset($_SESSION['a_page'])) {
                                                    if ($_SESSION['a_page'] == 'recList') {
                                                        echo 'show active';
                                                    }
                                                } ?>" id="rec-list" role="tabpanel">
                        <?php require_once("./administrator/recList.php"); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="updateFld" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Fld Information</h5>
                    <button type="button" class="btn-close btn-sm bg-danger" data-bs-dismiss="modal" aria-label="Close" onclick=' window.location.href="administrator.php" ;'></button>
                </div>
                <div class="modal-body">
                    <?php require_once("./administrator/editFld.php"); ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <?php require_once('./includes/footer.php'); ?>

    <!-- Scripts -->
    <?php require_once('./includes/script.php'); ?>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.btn-dashboard').click(function() {
                $.post('./administrator/session.php');
            });
        });


        function startTime() {
            const today = new Date();
            let h = today.getHours();
            let m = today.getMinutes();
            let s = today.getSeconds();
            m = checkTime(m);
            s = checkTime(s);
            h = make12(h);
            n = checkTime(h[0]);
            document.getElementById('time').innerHTML = n + ":" + m + ":" + s + h[1];
            setTimeout(startTime, 1000);
        }

        function checkTime(i) {
            if (i < 10) {
                i = "0" + i
            }; // add zero in front of numbers < 10
            return i;
        }

        function make12(i) {
            if (i > 12) {
                i = i - 12;
                t = ' PM';
            } else {
                i = i;
                t = ' AM';
            }
            return [i, t];
        }
    </script>
    <?php
    if (isset($_GET['q'])) {
        echo '<script type="text/javascript">
            $(window).on("load", function() {
                $("#updateFld").modal("show");
              });
            </script>
        ';
    }

    ?>
</body>

</html>