<?php
session_start();
include '../db.php'; // adjust path if needed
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

<?php


// Only allow admin
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    echo 'Access denied';
    exit();
}

if(isset($_POST['id'], $_POST['action'])){
    $id = intval($_POST['id']);
    $action = $_POST['action'];

    if($action === 'approve') $status = 'approved';
    elseif($action === 'reject') $status = 'rejected';
    else {
        echo 'Invalid action';
        exit();
    }

    $update = mysqli_query($conn, "UPDATE applications SET status='$status' WHERE id=$id");
    if($update){
        echo 'Application ' . $status . ' successfully';
    } else {
        echo 'Failed to update status';
    }
} else {
    echo 'Invalid request';
}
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
    body { background-color: #f4f6f9; font-family: 'Segoe UI'; }
    .sidebar { height: 100vh; background: #0b2239; color: #fff; position: fixed; top: 0; left: 0; width: 240px; padding-top: 60px; }
    .sidebar a { color: #fff; display: block; padding: 12px 20px; text-decoration: none; }
    .sidebar a:hover, .sidebar a.active { background: #11395b; }
    .content { margin-left: 240px; padding: 20px; }
    .badge { font-size: 0.8rem; }
</style>
</head>
<body>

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
            <th>Action</th> <!-- New column -->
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
            <td><span class="badge bg-info" id="status-<?= $row['id'] ?>"><?= htmlspecialchars($row['status']) ?></span></td>
            <td>
                <button class="btn btn-success btn-sm action-btn" data-id="<?= $row['id'] ?>" data-action="approve">Approve</button>
                <button class="btn btn-danger btn-sm action-btn" data-id="<?= $row['id'] ?>" data-action="reject">Reject</button>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

    </div>
</div>






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){
    $('.action-btn').click(function(){
        var appId = $(this).data('id');
        var action = $(this).data('action');

        if(confirm('Are you sure you want to ' + action + ' this application?')) {
            $.ajax({
                url: 'my-applications.php',
                type: 'POST',
                data: { id: appId, action: action },
                success: function(response){
                    alert(response);
                    // Update status badge without page reload
                    if(action == 'approve'){
                        $('#status-' + appId).text('approved').removeClass('bg-info').addClass('bg-success');
                    } else if(action == 'reject'){
                        $('#status-' + appId).text('rejected').removeClass('bg-info').addClass('bg-danger');
                    }
                }
            });
        }
    });
});
</script>






</body>
</html>

