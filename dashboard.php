
<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($sql);
$role = $user['role']; // 'employer' or 'jobseeker'


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard | RDC Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }

        .sidebar {
            height: 100vh;
            background-color: #241c75;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            padding-top: 60px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #3b2fa3;
        }

        .content {
            margin-left: 240px;
            padding: 20px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="text-center mb-4">
        <img src="images/logo-grey.png" width="150" class="img-fluid bg-white shadow rounded">
        <p class="small mt-2">Welcome,<br><strong>
            <?php echo htmlspecialchars($role == 'employer' ? $user['employer_name'] : $user['full_name']); ?>
        </strong></p>
    </div>

    <?php if($role == 'employer'){ ?>
        <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="post-job.php"><i class="bi bi-plus-circle me-2"></i> Post a Job</a>
        <a href="job-listings.php"><i class="bi bi-briefcase me-2"></i> My Job Listings</a>
        <a href="profile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    <?php } else { ?>
        <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="all-jobs.php"><i class="bi bi-search me-2"></i> Browse Jobs</a>
        <a href="my-applications.php"><i class="bi bi-clipboard-check me-2"></i> My Applications</a>
        <a href="saved-jobs.php"><i class="bi bi-heart me-2"></i> Saved Jobs</a>
        <a href="seeker-profile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    <?php } ?>
</div>

<div class="content">
    <div class="container-fluid">
        <h2 class="mb-4"><?php echo $role=='employer' ? 'Employer Dashboard' : 'Job Seeker Dashboard'; ?></h2>

        <?php if($role=='employer'){ ?>
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-4">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="bi bi-briefcase-fill text-primary fs-2"></i>
                            <h5 class="mt-2">My Job Listings</h5>
                            <p class="text-muted">View and manage your posted jobs</p>
                            <a href="job-listings.php" class="btn btn-sm btn-primary">Manage Jobs</a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="bi bi-plus-circle-fill text-success fs-2"></i>
                            <h5 class="mt-2">Post New Job</h5>
                            <p class="text-muted">Create new job opportunities</p>
                            <a href="post-job.php" class="btn btn-sm btn-success">Post Job</a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4">
                    <div class="card text-center p-3">
                        <div class="card-body">
                            <i class="bi bi-person-fill text-warning fs-2"></i>
                            <h5 class="mt-2">Profile</h5>
                            <p class="text-muted">Update your organization details</p>
                            <a href="profile.php" class="btn btn-sm btn-warning text-white">Edit Profile</a>
                        </div>
                    </div>
                </div>
            </div>

        <?php } else { ?>
            <!-- Job Seeker Dashboard Cards and Recent Applications -->
             <!-- Content -->
            <div class="content">
                <div class="container-fluid">
                   

                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="card text-center p-3">
                                <i class="bi bi-search text-primary fs-2"></i>
                                <h5 class="mt-2">Browse Jobs</h5>
                                <p class="text-muted">Explore new job opportunities</p>
                                <a href="all-jobs.php" class="btn btn-sm btn-primary">Search Jobs</a>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center p-3">
                                <i class="bi bi-clipboard-check text-success fs-2"></i>
                                <h5 class="mt-2">My Applications</h5>
                                <p class="text-muted">Track your job applications</p>
                                <a href="my-applications.php" class="btn btn-sm btn-success">View</a>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center p-3">
                                <i class="bi bi-heart text-danger fs-2"></i>
                                <h5 class="mt-2">Saved Jobs</h5>
                                <p class="text-muted">Jobs you bookmarked</p>
                                <a href="saved-jobs.php" class="btn btn-sm btn-danger">View</a>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center p-3">
                                <i class="bi bi-person-circle text-warning fs-2"></i>
                                <h5 class="mt-2">Profile</h5>
                                <p class="text-muted">Update your details</p>
                                <a href="seeker-profile.php" class="btn btn-sm btn-warning text-white">Edit</a>
                            </div>
                        </div>
                    </div>

                    <!-- Optional: Latest Applied Jobs Table -->
                    <div class="mt-5">
                        <div class="card p-4">
                            <h5 class="mb-3">📄 Recent Applications</h5>
                            <table class="table table-bordered table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job Title</th>
                                        <th>Employer</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $apps = mysqli_query($conn,"SELECT a.*, j.job_title, u.employer_name 
                                        FROM applications a
                                        JOIN jobs j ON a.job_id=j.id
                                        JOIN users u ON j.employer_id=u.id
                                        WHERE a.seeker_id='$seeker_id' 
                                        ORDER BY a.applied_at DESC LIMIT 5");
                                        $i=1;
                                        while($row=mysqli_fetch_assoc($apps)){ ?>
                                            <tr>
                                        <td>
                                            <?= $i++ ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['job_title']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['employer_name']) ?>
                                        </td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($row['applied_at'])) ?>
                                        </td>
                                        <td><span class="badge bg-info">
                                                <?= htmlspecialchars($row['status']) ?>
                                            </span></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        <?php } ?>

         <!-- Welcome Message -->
            <div class="mt-5">
                <div class="card p-4">
                    <h5>👋 Hello Employer!</h5>
                    <p>Welcome to your RDC Jobs Employer Dashboard. Here you can manage job postings, track applicants,
                        and update your hospital/clinic details.</p>
                </div>
            </div>
    </div>
</div>

<style>
                body {
                    background-color: #f4f6f9;
                    font-family: 'Segoe UI';
                }

                .sidebar {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 240px;
                    height: 100vh;
                    background: #241c75;
                    color: #fff;
                    padding-top: 60px;
                }

                .sidebar a {
                    display: block;
                    color: #fff;
                    padding: 12px 20px;
                    text-decoration: none;
                }

                .sidebar a:hover,
                .sidebar a.active {
                    background: #3b2fa3;
                }

                .content {
                    margin-left: 240px;
                    padding: 20px;
                }

                .card {
                    border-radius: 10px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                }
            </style>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>