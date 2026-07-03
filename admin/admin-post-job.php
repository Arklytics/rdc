<?php
session_start();
include '../db.php';

// ✅ Admin session check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

$success = $error = "";

/* --------------------------
   AJAX HANDLERS FOR DROPDOWNS
-----------------------------*/

// ✅ Sub Qualification AJAX
if (isset($_POST['action']) && $_POST['action'] === 'get_sub_qualifications') {
    $qualification_id = (int)$_POST['qualification_id'];
    $result = mysqli_query($conn, "SELECT id, name FROM sub_qualifications WHERE qualification_id = $qualification_id ORDER BY name");
    echo '<option value="">Select Sub-Qualification</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
    }
    exit;
}

// ✅ Specialization AJAX
if (isset($_POST['action']) && $_POST['action'] === 'get_specializations') {
    $sub_qualification_id = (int)$_POST['sub_qualification_id'];
    $result = mysqli_query($conn, "SELECT id, name FROM specializations WHERE sub_qualification_id = $sub_qualification_id ORDER BY name");
    echo '<option value="">Select Specialization</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
    }
    exit;
}

/* --------------------------
   JOB POSTING FORM SUBMISSION
-----------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $job_type = mysqli_real_escape_string($conn, $_POST['job_type']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $sub_qualification = mysqli_real_escape_string($conn, $_POST['sub_qualification']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary_range = mysqli_real_escape_string($conn, $_POST['salary_range']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $employer_id = 999; // Admin default
    $status = 'approved';

    // ✅ Handle image upload
    $job_image = "";
    if (!empty($_FILES['job_image']['name'])) {
        $file_name = time() . '_' . basename($_FILES['job_image']['name']);
        $target_path = "../uploads/job_images/" . $file_name;
        if (move_uploaded_file($_FILES['job_image']['tmp_name'], $target_path)) {
            $job_image = $file_name;
        } else {
            $error = "Failed to upload job image.";
        }
    }

    // ✅ Insert into DB
    if (empty($error)) {
        $sql = "INSERT INTO jobs (employer_id, job_title, job_type, qualification, sub_qualification, specialization, category, location, salary_range, description, job_image, status, created_at)
                VALUES ('$employer_id', '$job_title', '$job_type', '$qualification', '$sub_qualification', '$specialization', '$category', '$location', '$salary_range', '$description', '$job_image', '$status', NOW())";

        if (mysqli_query($conn, $sql)) {
            $success = "✅ Job posted successfully by Admin!";
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Post Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI'; }
        .sidebar { height: 100vh; background: #0b2239; color: #fff; position: fixed; top: 0; left: 0; width: 240px; padding-top: 60px; }
        .sidebar a { color: #fff; display: block; padding: 12px 20px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #11395b; }
        .content { margin-left: 240px; padding: 20px; }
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
    <div class="container">
        <div class="card p-4 shadow-sm border-0">
            <h3 class="mb-3 text-primary"><i class="bi bi-plus-circle me-2"></i>Admin - Post a New Job</h3>
            <p class="text-muted mb-4">Fill in the job details below to create a new job listing as Admin.</p>

            <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="job_title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Type</label>
                    <select name="job_type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="Full-Time">Full-Time</option>
                        <option value="Part-Time">Part-Time</option>
                        <option value="Contract">Contract</option>
                        <option value="Internship">Internship</option>
                    </select>
                </div>

                <!-- Qualification -->
                <div class="mb-3">
                    <label class="form-label">Qualification</label>
                    <select name="qualification" id="qualification" class="form-select" required>
                        <option value="">Select Qualification</option>
                        <?php
                        $q = mysqli_query($conn, "SELECT id, name FROM qualifications ORDER BY name");
                        while($row = mysqli_fetch_assoc($q)){
                            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- Sub Qualification -->
                <div class="mb-3">
                    <label class="form-label">Sub-Qualification</label>
                    <select name="sub_qualification" id="sub_qualification" class="form-select" required>
                        <option value="">Select Sub-Qualification</option>
                    </select>
                </div>

                <!-- Specialization -->
                <div class="mb-3">
                    <label class="form-label">Specialization</label>
                    <select name="specialization" id="specialization" class="form-select" required>
                        <option value="">Select Specialization</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">Select Category</option>
                        <option value="Hospital">Hospital</option>
                        <option value="Clinic">Clinic</option>
                        <option value="Diagnostic Center">Diagnostic Center</option>
                        <option value="Pharmacy">Pharmacy</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Salary Range</label>
                    <input type="text" name="salary_range" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Description</label>
                    <textarea name="description" rows="5" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Image (optional)</label>
                    <input type="file" name="job_image" class="form-control" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary w-100">Post Job</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

  // Load Sub Qualifications
  $('#qualification').change(function () {
    var qualificationId = $(this).val();
    $('#sub_qualification').html('<option value="">Loading...</option>');
    $('#specialization').html('<option value="">Select Specialization</option>');

    if (qualificationId !== "") {
      $.post('admin-post-job.php', { action: 'get_sub_qualifications', qualification_id: qualificationId }, function (data) {
        $('#sub_qualification').html(data);
      });
    } else {
      $('#sub_qualification').html('<option value="">Select Sub-Qualification</option>');
    }
  });

  // Load Specializations
  $('#sub_qualification').change(function () {
    var subQualificationId = $(this).val();
    $('#specialization').html('<option value="">Loading...</option>');

    if (subQualificationId !== "") {
      $.post('admin-post-job.php', { action: 'get_specializations', sub_qualification_id: subQualificationId }, function (data) {
        $('#specialization').html(data);
      });
    } else {
      $('#specialization').html('<option value="">Select Specialization</option>');
    }
  });

});
</script>

</body>
</html>
