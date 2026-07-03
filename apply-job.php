<?php
session_start();
include 'db.php';

// ✅ Step 1: Check login (assuming you store user info in session)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Step 2: Check for job ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$job_id = intval($_GET['id']);

// ✅ Step 3: Fetch job details
$jobQuery = mysqli_query($conn, "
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

if (mysqli_num_rows($jobQuery) === 0) {
    echo "<div class='container mt-5'><h4>Job not found or not available for applications.</h4></div>";
    exit();
}

$job = mysqli_fetch_assoc($jobQuery);

// ✅ Step 4: Check if already applied
$check = mysqli_query($conn, "SELECT * FROM applications WHERE user_id=$user_id AND job_id=$job_id");
if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('You have already applied for this job.'); window.location='job-details.php?id=$job_id';</script>";
    exit();
}

// ✅ Step 5: Insert application
$insert = mysqli_query($conn, "
    INSERT INTO applications (job_id, user_id) 
    VALUES ($job_id, $user_id)
");

if ($insert) {
    ?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    </head>
    <body>
        <div class="container mt-5 text-center">
            <div class="alert alert-success p-4 rounded shadow">
                <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                <h3>Application Submitted Successfully!</h3>
                <p>You applied for <strong><?= htmlspecialchars($job['job_title']) ?></strong> at <strong><?= htmlspecialchars($job['employer_name']) ?></strong>.</p>
                <a href="job-details.php?id=<?= $job['id'] ?>" class="btn btn-primary mt-3">
                    <i class="bi bi-arrow-left"></i> Back to Job Details
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "<script>alert('Failed to apply. Please try again.'); window.location='job-details.php?id=$job_id';</script>";
}
?>
