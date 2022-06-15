<?php
require_once("./config.php");
$pageTitle = 'Home';
?>
<!DOCTYPE html>
<html>

<head>
  <?php require_once('./includes/head.php'); ?>
  <style>
    .slider {
      width: 100%;
      height: 360px;
    }
  </style>
</head>

<body>
  <!--header starts here-->
  <?php require_once('./includes/navbar.php'); ?>
  <!--header ends here-->
  <div class="container-fluid">
    <div class="row rj-box pt-5">
      <div class="col-md-5">
        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="./assets/images/slide_1.jpg" class="d-block slider" alt="...">
            </div>
            <div class="carousel-item">
              <img src="./assets/images/slide_2.jpg" class="d-block slider" alt="...">
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-7 text-center">
        <?php
        $Loc = array();
        $fetch = "SELECT * FROM jobs INNER JOIN recruiter ON jobs.rec_id = recruiter.rec_id WHERE jobs.job_status = 1 AND recruiter.ac_status = 1 AND jobs.apply_by > '" . date('Y-m-d') . "'";
        $result = $conn->query($fetch);
        if ($result->num_rows > 0) {
        ?>
          <h1>Your Future Begins Here</h1>
          <p>More than <?php echo $result->num_rows;?>+ Jobs Available </p>
          <form action="search.php" method="post">
            <div class="input-group m-auto mb-2" style="width: 70%;">
              <input type="text" class="form-control" name="job_title" placeholder="Looking for a Job" />
              <select name="location" class="form-control" style="max-width:fit-content">
                <option value="all">All Locations</option>
                <?php
                while ($row = $result->fetch_assoc()) {
                  $arrayLoc = explode(",", $row['locations']);
                  foreach ($arrayLoc as $signleLoc) {
                    $signleLoc = trim($signleLoc);
                    array_push($Loc, ucfirst($signleLoc));
                  }
                }
                $Loc = array_unique($Loc);
                foreach ($Loc as $one) {
                  echo '<option value=' . ucfirst($one) . '>' . ucfirst($one) . '</option>';
                }
                ?>
              </select>
            </div>
            <button type="submit" class="btn btn-outline-info">Search</button>
          </form>
        <?php }
        ?>
      </div>
    </div>
  </div>

  <!--find job by category section starts here-->
  <!-- <section class="bg-info p-3">
    <div class="container text-center">
      <h1 class="mb-5 h1 text-capitalize">Find by job title</h1>
      <div class="row">
        <div class="col-lg-4 text-center mb-3">
          <i class="fa fa-briefcase fa-3x d-block text-dark"></i>
          <a class="text-decoration-none h4 text-dark" href="search.php?field=software">Software</a>
          <p class="fw-light text-dark">Or kind rest bred with am shed then.</p>
        </div>
        <div class="col-lg-4 text-center mb-3">
          <i class="fa fa-wrench fa-3x d-block text-dark"></i>
          <a class="text-decoration-none h4 text-dark" href="search.php?field=mechanical">Mechanical</a>
          <p class="fw-light text-dark">In raptures building an bringing be.</p>
        </div>
        <div class="col-lg-4 text-center mb-3">
          <i class="fa fa-heart fa-3x d-block text-dark"></i>
          <a class="text-decoration-none h4 text-dark" href="search.php?field=customer-service">Customer Service</a>
          <p class="fw-light text-dark">Or kind rest bred with am shed then.</p>
        </div>

        <div class="col-lg-4 text-center mb-3">
          <i class="fa fa-credit-card fa-3x d-block text-dark"></i>
          <a class="text-decoration-none h4 text-dark" href="search.php?field=accounting">Accounting</a>
          <p class="fw-light text-dark">Or kind rest bred with am shed then.</p>
        </div>
        <div class="col-lg-4 text-center mb-3">
          <i class="fa fa-graduation-cap fa-3x d-block text-dark"></i>
          <a class="text-decoration-none h4 text-dark" href="search.php?field=education">Education</a>
          <p class="fw-light text-dark">Or kind rest bred with am shed then.</p>
        </div>
        <div class="col-lg-4 text-center mb-3">
          <i class="fa fa-usd fa-3x d-block text-dark"></i>
          <a class="text-decoration-none h4 text-dark" href="search.php?field=marketing">Marketing</a>
          <p class="fw-light text-dark">Or kind rest bred with am shed then.</p>
        </div>
        <div class="col-lg-12 mt-5">
          <a class="text-decoration-none btn btn-light p-2 h4" href="search.php">Browse All Category</a>
        </div>
      </div>
    </div>
    </div>
  </section> -->
  <!--find job by category section ends here-->

  <!--Top recruiters starts here-->
  <section class="pt-4 pb-4 bg-info">
    <div class="container">
      <div class="row">
        <h1 class="h1 text-center">Our Top Recruiters </h1>
        <div class="parent">
          <div class="child d-flex justify-content-start">
            <?php
            $fetchRec = "SELECT * FROM recruiter ORDER BY reg_date";
            $resRec = $conn->query($fetchRec);
            if ($resRec->num_rows > 0) {
              while ($Rec = $resRec->fetch_assoc()) {
                echo '
                <a href="' . $Rec['website'] . '" class="border border-info rounded d-inline me-1 shadow-lg bg-light" target="_blank">
                  <img class="recLogo p-2" src="' . $Rec['logo'] . '" alt="' . $Rec['company_name'] . '"/>
                </a>
              ';
              }
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--Top recruiters ends here-->

  <!--recent jobs starts here-->
  <!-- <section class="mb-3">
    <div class="container">
      <div class="row">
        <h1>Recently Posted Jobs</h1>
        <div class="scrollBox">
          <div class="col-md-3 col-md-offset-9">
            <div class="pull-right hidden-xs">
              <a class="fa fa-chevron-left btn btn-success" data-bs-target="#carouselExampleControls" data-bs-slide="prev"></a>
              <a class="right fa fa-chevron-right btn btn-success" data-bs-target="#carouselExampleControls" data-bs-slide="next"></a>
            </div>
          </div>
        </div>
        <div id="carouselExampleControls" class="carousel slide hidden-xs" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item rec-item active">
              <div class="row mt-2">
                <div class="col-sm-4 col-md-3 col-6 scrollitem">
                  <div class="card pt-2 pe-2 ps-2 bg-light shadow">
                    <img src="" class="card-img-top" alt="...">
                    <div class="card-body pb-0">
                      <h5 class="card-title text-center border-top">
                        <a href="" target="_blank" class="text-decoration-none text-info"></a>
                      </h5>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->
  <!--recent jobs ends here-->

  <!--footer section starts here-->
  <?php require_once('./includes/footer.php'); ?>
  <!--footer section ends here-->

  <?php require_once('./includes/script.php'); ?>
</body>

</html>