<?php
session_start();
include 'db.php';

// ✅ Redirect if not logged in or not employer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['user_id'];

// ✅ Fetch employer details
$sql = "SELECT employer_name, type, state, city, address, phone, email, number_of_beds, number_of_employees, created_at 
        FROM users 
        WHERE id = '$employer_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Profile | RDC Jobs</title>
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
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #3b2fa3;
        }

        .content {
            margin-left: 240px;
            padding: 20px;
        }

        .profile-table th {
            width: 30%;
            background-color: #f8f9fa;
        }

        .profile-header {
            background-color: #241c75;
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <img src="images/logo-grey.png" width="150" class="img-fluid bg-white shadow rounded mb-2">
            <p class="small">Welcome,<br><strong><?php echo htmlspecialchars($_SESSION['employer_name']); ?></strong></p>
        </div>
        <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="post-job.php"><i class="bi bi-plus-circle me-2"></i> Post a Job</a>
        <a href="job-listings.php"><i class="bi bi-briefcase me-2"></i> My Job Listings</a>
        <a href="profile.php" class="active"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="profile-header text-center">
            <h2><i class="bi bi-hospital me-2"></i><?php echo htmlspecialchars($user['employer_name']); ?></h2>
            <p class="mb-0"><?php echo htmlspecialchars($user['type']); ?> | Registered on 
                <?php echo date("d M Y", strtotime($user['created_at'])); ?>
            </p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3 text-primary"><i class="bi bi-person-lines-fill me-2"></i>Profile Information</h4>

                <div class="table-responsive">
                    <table class="table table-bordered profile-table">
                        <tbody>
                            <tr>
                                <th>Hospital/Clinic Name</th>
                                <td><?php echo htmlspecialchars($user['employer_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Type</th>
                                <td><?php echo htmlspecialchars($user['type']); ?></td>
                            </tr>
                            <tr>
                                <th>State</th>
                                <td><?php echo htmlspecialchars($user['state']); ?></td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td><?php echo htmlspecialchars($user['city']); ?></td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td><?php echo htmlspecialchars($user['address']); ?></td>
                            </tr>
                            <tr>
                                <th>Mobile Number</th>
                                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                            </tr>
                            <tr>
                                <th>Number of Beds</th>
                                <td><?php echo htmlspecialchars($user['number_of_beds']); ?></td>
                            </tr>
                            <tr>
                                <th>Number of Employees</th>
                                <td><?php echo htmlspecialchars($user['number_of_employees']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end">
                    <a href="edit-profile.php" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-1"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
