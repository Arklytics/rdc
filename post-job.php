<?php
session_start();
include 'db.php';

// ✅ Protect employer page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: login.php");
    exit();
}

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employer_id = $_SESSION['user_id'];
    $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $job_type = mysqli_real_escape_string($conn, $_POST['job_type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary_range = mysqli_real_escape_string($conn, $_POST['salary_range']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $sub_qualification = mysqli_real_escape_string($conn, $_POST['sub_qualification']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);


    // Handle image upload
    $job_image = null; // default if no image uploaded
    if (isset($_FILES['job_image']) && $_FILES['job_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['job_image']['tmp_name'];
        $file_name = time() . '_' . basename($_FILES['job_image']['name']);
        $file_size = $_FILES['job_image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_ext, $allowed)) {
            $error = "❌ Only JPG, PNG, GIF files are allowed!";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error = "❌ File size must be less than 2MB!";
        } else {
            $upload_dir = 'uploads/jobs/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            if (move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
                $job_image = $file_name;
            } else {
                $error = "❌ Failed to upload image!";
            }
        }
    }

    if (!$error) {
        $sql = "INSERT INTO jobs (
            employer_id, job_title, job_type, qualification, sub_qualification, specialization, category, location, salary_range, description, job_image,status
        ) VALUES (
            '$employer_id', '$job_title', '$job_type', '$qualification', '$sub_qualification', '$specialization', '$category', '$location', '$salary_range', '$description', '$job_image','pending'
        )";


        if (mysqli_query($conn, $sql)) {
            $success = "✅ Job posted successfully!";
        } else {
            $error = "❌ Error: " . mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job | Employer</title>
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
                    <?php echo htmlspecialchars($_SESSION['employer_name']); ?>
                </strong></p>
        </div>
        <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="post-job.php" class="active"><i class="bi bi-plus-circle me-2"></i> Post a Job</a>
        <a href="job-listings.php"><i class="bi bi-briefcase me-2"></i> My Job Listings</a>
        <a href="profile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container">
            <div class="card p-4">
                <h3 class="mb-3 text-primary"><i class="bi bi-plus-circle me-2"></i>Post a New Job</h3>
                <p class="text-muted mb-4">Fill in the job details below to create a new job listing.</p>

                <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-control" placeholder="e.g. Staff Nurse"
                            required>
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

                    

                    <div class="mb-3">
                        <label class="form-label">Qualification</label>
                        <select name="qualification" id="qualification" class="form-select" required>
                            <option value="">Select Qualification</option>
                            <option value="MBBS">MBBS</option>
                            <option value="BSc Nursing">BSc Nursing</option>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Allied Health">Allied Health</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sub-Qualification</label>
                        <select name="sub_qualification" id="sub_qualification" class="form-select" required>
                            <option value="">Select Sub-Qualification</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Specialization</label>
                        <select name="specialization" class="form-select" required>
                            <option value="">Select Specialization</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="General Medicine">General Medicine</option>
                            <!-- Add more as needed -->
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
                            <!-- Add more as needed -->
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. Hyderabad, Telangana"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salary Range</label>
                        <input type="text" name="salary_range" class="form-control"
                            placeholder="e.g. ₹25,000 - ₹35,000">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Job Description</label>
                        <textarea name="description" rows="5" class="form-control"
                            placeholder="Write job responsibilities, skills, qualifications..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Job Image(optional)</label>
                        <input type="file" name="job_image" class="form-control" accept="image/*">
                        <small class="text-muted">Optional: Upload a job-related image or logo (JPG, PNG, max
                            2MB)</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Post Job</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const qualificationSelect = document.getElementById('qualification');
        const subQualificationSelect = document.getElementById('sub_qualification');

        const subQualificationOptions = {
            "MBBS": ["MD", "MS", "DM", "MCh", "PhD"],
            "BSc Nursing": ["MSc Nursing", "PhD", "PG Diploma"],
            "Pharmacy": ["B.Pharm", "M.Pharm", "Pharm.D", "PhD"],
            "Allied Health": ["MSc Allied Health", "PhD"],
            "Other": ["N/A"]
        };

        qualificationSelect.addEventListener('change', function () {
            const selected = this.value;
            subQualificationSelect.innerHTML = '<option value="">Select Sub-Qualification</option>'; // Reset

            if (subQualificationOptions[selected]) {
                subQualificationOptions[selected].forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub;
                    option.textContent = sub;
                    subQualificationSelect.appendChild(option);
                });
            }
        });
    </script>

</body>

</html>