<?php
session_start();
include '../db.php';

// ✅ Optional: Admin authentication check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

// ✅ Total Employers
$total_employers_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'employer'");
$total_employers = mysqli_fetch_assoc($total_employers_result)['total'];

// ✅ Fetch Employer List with Job Count
$sql = "
    SELECT u.id, u.employer_name, u.type, u.city, u.state, u.phone, u.email, u.created_at, 
           COUNT(j.id) AS job_count
    FROM users u
    LEFT JOIN jobs j ON j.employer_id = u.id
    WHERE u.role = 'employer'
    GROUP BY u.id
    ORDER BY u.created_at DESC
";
$employers = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Employer List | RDC Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        
        body { background-color: #f4f6f9; font-family: 'Segoe UI'; }
        .sidebar { height: 100vh; background: #0b2239; color: #fff; position: fixed; top: 0; left: 0; width: 240px; padding-top: 60px; }
        .sidebar a { color: #fff; display: block; padding: 12px 20px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #11395b; }
        .content { margin-left: 240px; padding: 20px; }
        .badge { font-size: 0.8rem; }


        .content {
            padding: 20px;
        }

        .card-counter {
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table thead {
            background-color: #241c75;
            color: white;
        }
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
                    <h3><i class="bi bi-building me-2"></i>Employer List</h3>
                </div>

                <!-- Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card card-counter bg-primary text-white text-center p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5>Total Employers</h5>
                                    <h2><?php echo $total_employers; ?></h2>
                                </div>
                                <i class="bi bi-people" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employer Table -->
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Registered Employers</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Employer Name</th>
                                        <th>Type</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Jobs Posted</th>
                                        <th>Registered On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($employers) > 0) {
                                        $i = 1;
                                        while ($row = mysqli_fetch_assoc($employers)) {
                                            echo "<tr>
                                                <td>{$i}</td>
                                                <td>{$row['employer_name']}</td>
                                                <td>{$row['type']}</td>
                                                <td>{$row['city']}</td>
                                                <td>{$row['state']}</td>
                                                <td>{$row['phone']}</td>
                                                <td>{$row['email']}</td>
                                                <td class='text-center'><span class='badge bg-success'>{$row['job_count']}</span></td>
                                                <td>" . date('d M Y', strtotime($row['created_at'])) . "</td>
                                            </tr>";
                                            $i++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='9' class='text-center text-muted'>No employers found.</td></tr>";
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
