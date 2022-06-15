<nav class="navbar navbar-expand-lg navbar-light bg-light p-2 shadow">
  <div class="container">
    <a class="navbar-brand" href="./index.php">
      <img src="./assets/images/logo.png" alt="" width="50" height="44" class="d-inline-block rounded-circle">
      <?php
      $values = explode(" ", $projectTitle);
      echo '
            <h3 class="d-inline align-text-top ms-3">' . $values[0] . ' </h3>
            <h3 class="d-inline align-text-top text-info me-5"> ' . $values[1] . '</h3>
            ';
      ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item me-1">
          <a class="nav-link <?php if ($pageTitle == 'Home') {
                                echo 'active';
                              } ?>" aria-current="page" href="./index.php">Home</a>
        </li>
        <li class="nav-item me-1">
          <a class="nav-link <?php if ($pageTitle == 'About Us') {
                                echo 'active';
                              } ?>" href="about.php">About Us</a>
        </li>
        <li class="nav-item me-1">
          <a class="nav-link <?php if ($pageTitle == 'Jobs') {
                                echo 'active';
                              } ?>" href="jobs.php">Jobs</a>
        </li>
        <li class="nav-item me-1">
          <a class="nav-link <?php if ($pageTitle == 'Recruiters') {
                                echo 'active';
                              } ?>" href="recruiters.php">Recruiters</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($pageTitle == 'Contact Us') {
                                echo 'active';
                              } ?>" href="contact.php">Contact Us</a>
        </li>
      </ul>
      <?php if (!isset($_COOKIE['jobseeker']) && !isset($_COOKIE['recruiter']) && !isset($_COOKIE['administrator'])) { ?>
        <div>
          <div class="btn-group dropend">
            <a class="btn btn-outline-info  dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Login
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="./login.php?q=jobseeker">Job Seeker</a></li>
              <li><a class="dropdown-item" href="./login.php?q=recruiter">Recruiter</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="./login.php">Administrator</a></li>
            </ul>
          </div>
          <a class="btn btn-outline-secondary" href="./signup.php">Sign Up</a>
        </div>
      <?php } else if (isset($_COOKIE['jobseeker'])) { ?>
        <div>
          <a class="btn btn-outline-info" href="./jobseeker.php">Dashboard</a>
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#changePass">
            Change Password
          </button>
          <input class="btn btn-outline-secondary logout" type="submit" name="jobseeker" value="Logout" />
        </div>
      <?php } else if (isset($_COOKIE['recruiter'])) { ?>
        <div>
          <a class="btn btn-outline-info" href="./recruiter.php">Dashboard</a>
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#changePass">
            Change Password
          </button>
          <input class="btn btn-outline-secondary logout" type="submit" name="recruiter" value="Logout" />
        </div>
      <?php } else if (isset($_COOKIE['administrator'])) { ?>
        <div>
          <a class="btn btn-outline-info" href="./administrator.php">Dashboard</a>
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#changePass">
            Change Password
          </button>
          <input class="btn btn-outline-secondary logout" type="submit" name="administrator" value="Logout" />
        </div>
      <?php } ?>
    </div>
  </div>
</nav>

<div class="modal fade" id="changePass" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Change Password 🔐</h5>
        <button type="close" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post" autocomplete="off">
          <div class="input-group mb-3">
            <input type="password" name="old" id="password" data-toggle="password" placeholder="Enter Your Old Password" class="form-control" required />
            <span class="input-group-text">
              <i class="fa fa-eye"></i>
            </span>
          </div>
          <div class="input-group mb-3">
            <input type="password" name="new" id="password" data-toggle="password" placeholder="Enter Your New Password" class="form-control" required />
            <span class="input-group-text">
              <i class="fa fa-eye"></i>
            </span>
          </div>
          <button class="btn btn-info" type="submit" name="udatePass">Update</button>
          <button class="btn btn-outline-secondary" type="reset">Clear</button>
        </form>
      </div>
    </div>
  </div>
</div>