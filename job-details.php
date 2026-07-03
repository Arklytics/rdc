<?php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$job_id = intval($_GET['id']);
$query = mysqli_query($conn, "
    SELECT j.*, 
        CASE 
            WHEN j.employer_id = 999 THEN 'Admin'
            ELSE u.employer_name
        END AS employer_name
    FROM jobs j
    LEFT JOIN users u ON j.employer_id = u.id
    WHERE j.id = $job_id AND j.status = 'approved'
    LIMIT 1
");

if (mysqli_num_rows($query) === 0) {
    echo "<div class='container mt-5'><h4>Job not found or not approved.</h4></div>";
    exit();
}

$job = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($job['job_title']) ?> | Job Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    body { background-color: #f8f9fa; }
    .job-detail-header {
        background-color: #0b2239;
        color: #fff;
        padding: 30px 0;
        text-align: center;
    }
    .job-detail-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-top: -50px;
        padding: 25px;
    }
</style>
</head>
<body>

<div class="job-detail-header">
    <div class="container">
        <h2><?= htmlspecialchars($job['job_title']) ?></h2>
        <p class="mb-0"><?= htmlspecialchars($job['employer_name']) ?></p>
    </div>
</div>

<div class="container">
    <div class="job-detail-card">
        <p><i class="bi bi-geo-alt me-2 text-danger"></i> <strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
        <p class="mb-1">
                    <i class="bi bi-cash-coin me-2 text-success"></i>
                    <strong>Rs:</strong> <?= htmlspecialchars($job['salary_range']) ?> - 
                             / month
        </p>
        <p><i class="bi bi-clock-history me-2 text-primary"></i> 
            <strong>Job Type:</strong> <?= htmlspecialchars($job['job_type']) ?>
        </p>
        <p><i class="bi bi-calendar-event me-2 text-info"></i> 
            <strong>Posted On:</strong> <?= date('F d, Y', strtotime($job['created_at'])) ?>
        </p>

        <?php if (!empty($job['description'])): ?>
            <hr>
            <h5>Job Description</h5>
            <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
        <?php endif; ?>

        <div class="mt-4">
            <a href="apply-job.php?id=<?= $job['id'] ?>" class="btn btn-success">
                <i class="bi bi-send me-1"></i> Apply Now
            </a>
            <a href="save-job.php" class="btn btn-danger ms-2">
                <i class="bi bi-arrow-left"></i> save Jobs
            </a>
            <a href="index.php" class="btn btn-secondary ms-2">
                <i class="bi bi-arrow-left"></i> Back to Jobs
            </a>

        </div>
    </div>
</div>

</body>
</html>
