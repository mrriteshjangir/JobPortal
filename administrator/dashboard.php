<?php
$countJob = mysqli_query($conn, "SELECT count(*) as total from jobs WHERE job_status = 1");
$jobs = mysqli_fetch_assoc($countJob);

$countJs = mysqli_query($conn, "SELECT count(*) as total from jobseeker WHERE ac_status = 1");
$jss = mysqli_fetch_assoc($countJs);

$countRec = mysqli_query($conn, "SELECT count(*) as total from recruiter WHERE ac_status = 1");
$recs = mysqli_fetch_assoc($countRec);

$countApp = mysqli_query($conn, "SELECT count(*) as total from applications");
$apps = mysqli_fetch_assoc($countApp);

$adminAc = mysqli_query($conn, "SELECT * FROM `administrator`");
$adm = mysqli_fetch_assoc($adminAc);
?>
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-primary" role="alert">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="w-100 m-0">Date : <Span class="badge bg-dark ms-3"><?php echo date("D , M Y "); ?></Span></h3>
                </div>
                <div class="col-md-6">
                    <h3 class="w-100 text-end m-0">Time : <Span class="badge bg-dark ms-3" id="time"></Span></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
            <div class="card-header">Active Jobs</div>
            <div class="card-body">
                <h2 class="card-title"><?php echo $jobs['total']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
            <div class="card-header">Active Applications</div>
            <div class="card-body">
                <h2 class="card-title"><?php echo $apps['total']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3" style="max-width: 18rem;">
            <div class="card-header">Active Job Seekers</div>
            <div class="card-body">
                <h2 class="card-title"><?php echo $jss['total']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-dark bg-info mb-3" style="max-width: 18rem;">
            <div class="card-header">Active Recruiters</div>
            <div class="card-body">
                <h2 class="card-title"><?php echo $recs['total']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <form action="administrator.php" method="post">
            <div class="row">
                <div class="col-md-5">
                    <label for="fullname" class="form-label">Edit Name</label>
                    <input type="text" class="form-control" value="<?php echo $adm['fullname']; ?>" id="fullname" placeholder="John Deo" name="fullname" required>
                </div>
                <div class="col-md-5">
                    <label for="email" class="form-label">Edit Email address</label>
                    <input type="email" class="form-control" value="<?php echo $adm['email']; ?>" id="email" placeholder="name@example.com" name="email" required>
                </div>
                <div class="col-md-2">
                    <button class="w-100 btn btn-dark text-light btn-sm" type="reset">Clear</button>
                    <button class="w-100 btn btn-info text-dark btn-sm mt-1" type="submit" name="updateAc">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>