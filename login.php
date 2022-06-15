<?php
require_once('./config.php');

$pageTitle = 'Login';

if (isset($_POST['Login'])) {
	$email = mysqli_real_escape_string($conn, $_POST['usrEmail']);
	$pass = mysqli_real_escape_string($conn, $_POST['usrPass']);

	// Check User Type
	if (isset($_GET['q'])) {
		if ($_GET['q'] == 'jobseeker') {
			login($conn, 'jobseeker', 'js_id', $email, $pass);
		} else if ($_GET['q'] == 'recruiter') {
			login($conn, 'recruiter', 'rec_id', $email, $pass);
		} else {
			header('Location: index.php');
			exit();
		}
	} else {
		login($conn, 'administrator', 'email', $email, $pass);
	}
}


function login($conn, $cId, $cVal, $email, $pass)
{
	$sql = "SELECT * FROM " . $cId . " WHERE email = '$email'";
	$result = $conn->query($sql);
	if ($result->num_rows > 0) {
		while ($row = $result->fetch_assoc()) {
			if ($row['pass'] == md5($pass)) {
				if ($row['ac_status'] == 1) {
					$_SESSION['note_type'] = 'success';
					$_SESSION['note_text'] = 'Welcome  <b>' . $row['fullname'] . '</b> .';

					setcookie($cId, $row[$cVal], time() + (86400 * 30));

					header('Location: ' . $cId . '.php');
					exit();
				} else {
					$_SESSION['note_type'] = 'warning';
					$_SESSION['note_text'] = 'Your account is Blocked.';
				}
			} else {
				$_SESSION['note_type'] = 'error';
				$_SESSION['note_text'] = 'Password is wrong.';
			}
		}
	} else {
		$_SESSION['note_type'] = 'error';
		$_SESSION['note_text'] = 'This email is not registerd.';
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
				<img src="./assets/images/login.png" class="rj-logo" alt="">
			</div>
			<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
				<h1 class="text-center h1 mb-5">🚀 LOGIN HERE </h1>
				<form action="" method="post" autocomplete="off">

					<div class="mb-3">
						<input type="email" id="email" name="usrEmail" placeholder="Enter Your Email" class="form-control" />
					</div>

					<div class="input-group mb-3">
						<input type="password" name="usrPass" id="password" data-toggle="password" placeholder="Enter Your Password" class="form-control" />
						<span class="input-group-text">
							<i class="fa fa-eye"></i>
						</span>
					</div>

					<a href="signup.php" class="text-decoration-none">New User ? Create account here !</a>

					<div class="mt-3">
						<button class="btn btn-info" type="submit" name="Login">Login</button>
						<button class="btn btn-secondary" type="reset">Clear</button>
					</div>
				</form>

			</div>
		</div>
	</div>

	<!-- Footer -->
	<?php require_once('./includes/footer.php'); ?>

	<!-- Scripts -->
	<?php require_once('./includes/script.php'); ?>
</body>

</html>