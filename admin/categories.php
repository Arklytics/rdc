<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_qualification'])) {
        $name = mysqli_real_escape_string($conn, $_POST['qualification_name']);
        $insert = mysqli_query($conn, "INSERT INTO qualifications (name) VALUES ('$name')");
        $success = $insert ? "Qualification added successfully!" : "Error: " . mysqli_error($conn);
    }

    if (isset($_POST['add_subqualification'])) {
        $qualification_id = intval($_POST['qualification_id']);
        $name = mysqli_real_escape_string($conn, $_POST['sub_qualification_name']);
        $insert = mysqli_query($conn, "INSERT INTO sub_qualifications (qualification_id, name) VALUES ('$qualification_id','$name')");
        $success = $insert ? "Sub-Qualification added successfully!" : "Error: " . mysqli_error($conn);
    }

    if (isset($_POST['add_specialization'])) {
        $sub_id = intval($_POST['sub_qualification_id']);
        $name = mysqli_real_escape_string($conn, $_POST['specialization_name']);
        $insert = mysqli_query($conn, "INSERT INTO specializations (sub_qualification_id, name) VALUES ('$sub_id','$name')");
        $success = $insert ? "Specialization added successfully!" : "Error: " . mysqli_error($conn);
    }
}

$qualifications = mysqli_query($conn, "SELECT * FROM qualifications ORDER BY name ASC");
$sub_qualifications = mysqli_query($conn, "SELECT sq.*, q.name as qualification_name FROM sub_qualifications sq JOIN qualifications q ON sq.qualification_id = q.id ORDER BY q.name, sq.name");
$specializations = mysqli_query($conn, "SELECT s.*, sq.name as sub_name, q.name as qualification_name FROM specializations s JOIN sub_qualifications sq ON s.sub_qualification_id = sq.id JOIN qualifications q ON sq.qualification_id = q.id ORDER BY q.name, sq.name, s.name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | RDC Jobs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI';
    }
    .sidebar {
        background: #0b2239;
        color: #fff;
        min-height: 100vh;
        border-radius: 10px;
        padding: 20px;
    }
    .sidebar h5 {
        font-size: 1.2rem;
    }
    .sidebar a {
        color: #fff;
        display: block;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin-bottom: 5px;
        transition: background 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
        background: #11395b;
    }
    .content-card {
        border-radius: 10px;
    }
</style>
</head>
<body>

<div class="container-fluid py-3">
    <div class="row">
        <!-- ✅ Sidebar -->
        <div class="col-md-3 col-lg-2 mb-4">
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
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <h2 class="mb-4">Manage Qualifications, Sub-Qualifications, Specializations</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Qualification Form -->
            <div class="card p-3 mb-3 content-card shadow-sm">
                <h5>Add Qualification</h5>
                <form method="POST">
                    <div class="input-group">
                        <input type="text" name="qualification_name" class="form-control" placeholder="Qualification Name" required>
                        <button type="submit" name="add_qualification" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>

            <!-- Sub-Qualification Form -->
            <div class="card p-3 mb-3 content-card shadow-sm">
                <h5>Add Sub-Qualification</h5>
                <form method="POST">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <select name="qualification_id" class="form-select" required>
                                <option value="">Select Qualification</option>
                                <?php while($q = mysqli_fetch_assoc($qualifications)): ?>
                                    <option value="<?= $q['id'] ?>"><?= htmlspecialchars($q['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="sub_qualification_name" class="form-control" placeholder="Sub-Qualification Name" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="add_subqualification" class="btn btn-primary w-100">Add</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Specialization Form -->
            <div class="card p-3 mb-3 content-card shadow-sm">
                <h5>Add Specialization</h5>
                <form method="POST">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="sub_qualification_id" class="form-select" required>
                                <option value="">Select Sub-Qualification</option>
                                <?php mysqli_data_seek($sub_qualifications, 0); while($sq = mysqli_fetch_assoc($sub_qualifications)): ?>
                                    <option value="<?= $sq['id'] ?>"><?= htmlspecialchars($sq['qualification_name'].' → '.$sq['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="specialization_name" class="form-control" placeholder="Specialization Name" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="add_specialization" class="btn btn-primary w-100">Add</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Display Existing -->
            <div class="card p-3 content-card shadow-sm">
                <h5>Existing Qualifications</h5>
                <ul>
                    <?php mysqli_data_seek($qualifications, 0); while($q = mysqli_fetch_assoc($qualifications)): ?>
                        <li><?= htmlspecialchars($q['name']) ?></li>
                    <?php endwhile; ?>
                </ul>

                <h5>Existing Sub-Qualifications</h5>
                <ul>
                    <?php mysqli_data_seek($sub_qualifications, 0); while($sq = mysqli_fetch_assoc($sub_qualifications)): ?>
                        <li><?= htmlspecialchars($sq['qualification_name'].' → '.$sq['name']) ?></li>
                    <?php endwhile; ?>
                </ul>

                <h5>Existing Specializations</h5>
                <ul>
                    <?php mysqli_data_seek($specializations, 0); while($s = mysqli_fetch_assoc($specializations)): ?>
                        <li><?= htmlspecialchars($s['qualification_name'].' → '.$s['sub_name'].' → '.$s['name']) ?></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
