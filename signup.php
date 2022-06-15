<?php
require_once('./config.php');
require_once('./includes/inputValidate.php');

$pageTitle = 'Signup';

$errList = array();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $usrName = mysqli_real_escape_string($conn, $_POST['usrName']);
    $usrEmail = mysqli_real_escape_string($conn, $_POST['usrEmail']);
    $usrPass = mysqli_real_escape_string($conn, $_POST['usrPass']);

    $usrType = mysqli_real_escape_string($conn, $_POST['usrType']);

    $currentDate = date("Y-m-d H:i:s");

    $usrId = rand(000, 111) . round(microtime(true));

    $errList = signupValid();
    $encPass = md5($usrPass);

    if (!count($errList)) {
        if ($usrType == 'recruiter') {
            $fetch = "SELECT email FROM recruiter WHERE email = '$usrEmail'";
            $insert = "INSERT INTO recruiter(rec_id, fullname, email, pass, reg_date)VALUES($usrId, '$usrName', '$usrEmail', '$encPass', '$currentDate')";
        } else if ($usrType == 'jobseeker') {
            $fetch = "SELECT email FROM jobseeker WHERE email = '$usrEmail'";
            $insert = "INSERT INTO jobseeker(js_id, fullname, email, pass, reg_date)VALUES($usrId, '$usrName', '$usrEmail', '$encPass', '$currentDate')";
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';

            header('Location: index.php');
            exit();
        }

        $isAny = $conn->query($fetch);
        if ($isAny->num_rows < 1) {
            if ($conn->query($insert) === TRUE) {
                $_SESSION['note_type'] = 'success';
                $_SESSION['note_text'] = 'Account created successfully for <b>' . $usrName . '</b>. ';

                header('Location: login.php');
                exit();
            } else {
                $_SESSION['note_type'] = 'error';
                $_SESSION['note_text'] = 'Ohhh ! Something went wrong.';
            }
        } else {
            $_SESSION['note_type'] = 'error';
            $_SESSION['note_text'] = 'You have already registered with us. Try login.';
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <?php require_once('./includes/head.php'); ?>
</head>

<body>
    <!-- Navbar -->
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container">
        <div class="row shadow-lg p-5 m-5 pt-5 rounded rj-box">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <h1 class="text-center h1 mb-5">🚀 SIGNUP HERE </h1>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" autocomplete="off">

                    <div class="mb-3">
                        <input type="text" name="usrName" placeholder="Enter Your name" class="form-control" />
                    </div>
                    <?php if (isset($errList['nameErr'])) {
                        echo "<span class='text-danger'>" . $errList['nameErr'] . "</span>";
                    } ?>

                    <div class="mb-3">
                        <input type="email" name="usrEmail" placeholder="Enter Your Email" class="form-control" />
                    </div>
                    <?php if (isset($errList['emailErr'])) {
                        echo "<span class='text-danger'>" . $errList['emailErr'] . "</span>";
                    } ?>

                    <div class="input-group mb-3">
                        <input type="password" name="usrPass" id="password" data-toggle="password" placeholder="Enter Your Password" class="form-control" />
                        <span class="input-group-text">
                            <i class="fa fa-eye"></i>
                        </span>
                    </div>
                    <?php if (isset($errList['passErr'])) {
                        echo "<span class='text-danger'>" . $errList['passErr'] . "</span>";
                    } ?>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="jobseeker" name="usrType" id="jobseeker" checked>
                            <label class="form-check-label" for="jobseeker">
                                Create account as Job Seeker.
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="recruiter" name="usrType" id="recruiter">
                            <label class="form-check-label" for="recruiter">
                                Create account as Recruiter.
                            </label>
                        </div>
                    </div>

                    <a href="login.php" class="text-decoration-none">Already a User ? Login here !</a>

                    <div class="mt-3">
                        <button class="btn btn-info" type="submit" name="signup">Signup</button>
                        <button class="btn btn-secondary" type="reset">Clear</button>
                    </div>

                </form>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="text-align: right;">
                <img src="./assets/images/signup.png" class="rj-logo" alt="">
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php require_once('./includes/footer.php'); ?>

    <!-- Scripts -->
    <?php require_once('./includes/script.php'); ?>
</body>

</html>