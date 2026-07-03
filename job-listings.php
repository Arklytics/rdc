<?php
session_start();
include 'db.php';

// ✅ Protect employer page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['user_id'];

// 🔍 Search Handling
$search = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// 📄 Pagination Setup
$limit = 5; // Jobs per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 📝 Count total jobs for pagination
$count_sql = "SELECT COUNT(*) AS total FROM jobs 
              WHERE employer_id = '$employer_id' 
              AND (job_title LIKE '%$search%' 
              OR location LIKE '%$search%' 
              OR qualification LIKE '%$search%')";
$count_result = mysqli_query($conn, $count_sql);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $limit);

// 🧠 Fetch jobs with search & pagination
$sql = "SELECT * FROM jobs 
        WHERE employer_id = '$employer_id' 
        AND (job_title LIKE '%$search%' 
        OR location LIKE '%$search%' 
        OR qualification LIKE '%$search%')
        ORDER BY id DESC 
        LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Job Listings | Employer</title>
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

        table thead th {
            background-color: #241c75;
            color: white;
        }

        table td,
        table th {
            vertical-align: middle !important;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <img src="images/logo-grey.png" width="150" class="img-fluid bg-white shadow rounded mb-2">
            <p class="small">Welcome,<br><strong>
                    <?php echo htmlspecialchars($_SESSION['employer_name']); ?>
                </strong></p>
        </div>
        <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="post-job.php"><i class="bi bi-plus-circle me-2"></i> Post a Job</a>
        <a href="job-listings.php" class="active"><i class="bi bi-briefcase me-2"></i> My Job Listings</a>
        <a href="profile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>

    <div class="content">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="text-primary"><i class="bi bi-briefcase me-2"></i>My Job Listings</h3>
                <form class="d-flex" method="GET" action="">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search jobs..."
                        value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                </form>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Job Title</th>
                            <th>Location</th>
                            <th>Qualification</th>
                            <th>Sub-Qualification</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count = $offset + 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                            <td><i class="bi bi-geo-alt text-primary me-1"></i><?php echo htmlspecialchars($row['location']); ?></td>
                            <td><?php echo htmlspecialchars($row['qualification']); ?></td>
                            <td><?php echo htmlspecialchars($row['sub_qualification']); ?></td>
                            <td><?php echo htmlspecialchars($row['salary_range']); ?></td>
                            <td>
                                <?php if ($row['status'] === 'Active'): ?>
                                <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($row['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit-job.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-1" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="delete-job.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Delete"
                                    onclick="return confirm('Are you sure you want to delete this job?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- 🔸 Pagination -->
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                    </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <?php else: ?>
            <div class="alert alert-info">
                You haven’t posted any jobs yet. <a href="post-job.php" class="alert-link">Post your first job</a>.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
