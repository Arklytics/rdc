<?php
session_start();
include 'db.php'; // adjust path if needed
$user_id = $_SESSION['user_id'];

// Fetch applications with job info + user info
$result = mysqli_query($conn, "
    SELECT a.*, j.job_title, j.location, j.job_type, u.full_name AS full_name
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN users u ON a.user_id = u.id
    WHERE a.user_id = $user_id
    ORDER BY a.applied_on DESC
");


?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | RDC Jobs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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

<!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <img src="images/logo-grey.png" width="150" class="img-fluid bg-white shadow rounded mb-2">
            <p class="small">Welcome,<br><strong>
                    <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                </strong></p>
        </div>
        <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="all-jobs.php"><i class="bi bi-search me-2"></i> Browse Jobs</a>
        <a href="my-applications.php"><i class="bi bi-clipboard-check me-2"></i> My Applications</a>
        <a href="saved-jobs.php"><i class="bi bi-heart me-2"></i> Saved Jobs</a>
        <a href="seeker-profile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>



<div class="content">
    <div class="container mt-4">
        <h3>My Applications</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Applied On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['job_title']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['job_type']) ?></td>
                    <td><?= date('d M Y', strtotime($row['applied_on'])) ?></td>
                    <td><span class="badge bg-info"><?= htmlspecialchars($row['status']) ?></span></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>





</body>
</html>

