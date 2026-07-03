<?php
session_start();
include '../db.php';

// Handle approve/reject
if (isset($_GET['id'], $_GET['action'])) {
    $job_id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') $status = 'approved';
    elseif ($action === 'reject') $status = 'rejected';
    elseif ($action === 'delete') {
        $delete = mysqli_query($conn, "DELETE FROM jobs WHERE id=$job_id");
        if ($delete) {
            echo "<script>alert('Job deleted successfully'); window.location='admin-dashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to delete job'); window.location='admin-dashboard.php';</script>";
        }
        exit();
    }

    if ($action === 'approve' || $action === 'reject') {
        $update = mysqli_query($conn, "UPDATE jobs SET status='$status' WHERE id=$job_id");
        if ($update) {
            header("Location: admin-dashboard.php");
            exit();
        } else {
            echo "Error updating job: " . mysqli_error($conn);
        }
    }
}




// ✅ Simple admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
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

<!-- Content -->
<div class="content">
    <div class="container-fluid">
        <h2 class="mb-4">Admin Dashboard</h2>

        <div class="card p-3 mb-4">
            <h5>📋 Jobs Pending Approval</h5>
            <table id="pendingJobsTable" class="table table-bordered table-striped align-middle mt-3">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Job Title</th>
                        <th>Employer</th>
                        <th>Location</th>
                        <th>Posted On</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $jobs = mysqli_query($conn,"SELECT j.*, u.employer_name 
                                            FROM jobs j 
                                            JOIN users u ON j.employer_id = u.id 
                                            WHERE j.status='pending' 
                                            ORDER BY j.created_at DESC");
                $i = 1;
                while($row = mysqli_fetch_assoc($jobs)){ ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['job_title']) ?></td>
                        <td><?= htmlspecialchars($row['employer_name']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                        <td><span class="badge bg-warning text-dark"><?= $row['status'] ?></span></td>
                        <td>
                            <button class="btn btn-success btn-sm action-btn" data-id="<?= $row['id'] ?>" data-action="approve">Approve</button>
                            <button class="btn btn-danger btn-sm action-btn" data-id="<?= $row['id'] ?>" data-action="reject">Reject</button>
                        </td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="card p-3">
            <h5>✅ Approved Jobs</h5>
            <table id="approvedJobsTable" class="table table-bordered table-striped align-middle mt-3">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Job Title</th>
                        <th>Employer</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Posted On</th>
                        <th>Manage</th>
                    </tr>
                </thead>
                <tbody>
                <?php
               $approved = mysqli_query($conn, "
                    SELECT j.*, 
                        CASE 
                            WHEN j.employer_id = 999 THEN 'Admin'
                            ELSE u.employer_name
                        END AS employer_name
                    FROM jobs j
                    LEFT JOIN users u ON j.employer_id = u.id
                    WHERE j.status='approved'
                    ORDER BY j.created_at DESC
                ");


                $n=1;
                while($row = mysqli_fetch_assoc($approved)){ ?>
                    <tr>
                        <td><?= $n++ ?></td>
                        <td><?= htmlspecialchars($row['job_title']) ?></td>
                        <td><?= htmlspecialchars($row['employer_name']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><span class="badge bg-success"><?= $row['status'] ?></span></td>
                        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-danger btn-sm action-btn" data-id="<?= $row['id'] ?>" data-action="delete">Delete</button>

                            
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>








<!-- Confirm Action Modal -->
<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmActionModalLabel">Confirm Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to <span id="actionType"></span> this job?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="#" id="confirmActionBtn" class="btn btn-primary">Yes, proceed</a>
      </div>
    </div>
  </div>
</div>




<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmActionModal'));
    const confirmActionBtn = document.getElementById('confirmActionBtn');
    const actionTypeSpan = document.getElementById('actionType');

    document.querySelectorAll('.action-btn').forEach(button => {
        button.addEventListener('click', function() {
            const jobId = this.getAttribute('data-id');
            const action = this.getAttribute('data-action');
            actionTypeSpan.textContent = action;
            confirmActionBtn.href = `admin-dashboard.php?id=${jobId}&action=${action}`;
            confirmModal.show();
        });
    });
    
</script>

<script>
$(document).ready(function() {
    $('#pendingJobsTable').DataTable({
        "pageLength": 5,
        "lengthMenu": [5, 10, 20, 50],
        "order": [[ 0, "asc" ]],
        "columnDefs": [
            { "orderable": false, "targets": 5 } // Disable ordering on Action column
        ]
    });

    $('#approvedJobsTable').DataTable({
        "pageLength": 5,
        "lengthMenu": [5, 10, 20, 50],
        "order": [[ 0, "asc" ]],
        "columnDefs": [
            { "orderable": false, "targets": 5 } // Disable ordering on Manage column
        ]
    });
});
</script>



</body>
</html>
