<?php
session_start();
include '../db.php';

// ✅ Admin authentication check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

// ✅ Total Job Seekers
$total_jobseekers_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'job_seeker'");
$total_jobseekers = mysqli_fetch_assoc($total_jobseekers_result)['total'];

// ✅ Fetch Job Seeker List with Applications Count
$sql = "
    select * from users where role='job_seeker'
";
$jobseekers = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Job Seeker List | RDC Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI'; }
        .sidebar { height: 100vh; background: #0b2239; color: #fff; position: fixed; top: 0; left: 0; width: 240px; padding-top: 60px; }
        .sidebar a { color: #fff; display: block; padding: 12px 20px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #11395b; }
        .content { margin-left: 240px; padding: 20px; }
        .table thead { background-color: #241c75; color: white; }
        .card-counter { border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="sidebar">
                <div class="text-center mb-4">
                    <h5>Admin Panel</h5>
                    <p class="small">Welcome, <strong><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></strong></p>
                </div>
                <a href="admin-dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="admin-post-job.php"><i class="bi bi-plus-circle me-2"></i> Post Job</a>
                <a href="categories.php"><i class="bi bi-plus-circle me-2"></i> Categories</a>
                <a href="admin-employer-list.php"><i class="bi bi-plus-circle me-2"></i>Employer</a>
                <a href="admin-jobseeker-list.php" class="active"><i class="bi bi-person-lines-fill me-2"></i> Job Seekers</a>
                <a href="my-applications.php" class="active"><i class="bi bi-person-lines-fill me-2"></i>Applied jobs</a>
                <a href="admin-logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </div>

            <!-- ✅ Content Area -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="bi bi-person-lines-fill me-2"></i> Job Seeker List</h3>
                </div>

                <!-- Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card card-counter bg-success text-white text-center p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5>Total Job Seekers</h5>
                                    <h2><?php echo $total_jobseekers; ?></h2>
                                </div>
                                <i class="bi bi-people" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Seeker Table -->
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Registered Job Seekers</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                       
                                        
                                        <th>Registered On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($jobseekers) > 0) {
                                        $i = 1;
                                        while ($row = mysqli_fetch_assoc($jobseekers)) {
                                            echo "<tr>
                                                <td>{$i}</td>
                                                <td>{$row['full_name']}</td>
                                                <td>{$row['email']}</td>
                                                <td>{$row['phone']}</td>
                                                
                                                
                                                <td>" . date('d M Y', strtotime($row['created_at'])) . "</td>
                                            </tr>";
                                            $i++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' class='text-center text-muted'>No job seekers found.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div> <!-- End Content -->

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
