
<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, phone, password, role) 
            VALUES ('$name', '$email', '$phone', '$password', 'job_seeker')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Job seeker registered successfully!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RDC Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* Custom Styles */
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url('images/bg.jpg') no-repeat center center/cover;
            color: white;
            padding: 120px 0;
        }


        .search-bar .form-control,
        .search-bar .form-select {
            border-radius: 50px;
        }

        .search-bar .btn {
            border-radius: 50px;
            background-color: #ff5722;
            border: none;
        }

        .search-bar .btn:hover {
            background-color: #e64a19;
        }


        .job-card {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-primary.active {
            background-color: #0d6efd;
            color: #fff;
        }

        .footer {
            background-color: #222;
            color: #ccc;
        }

        .footer a {
            color: #ff5722;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .signup-card {
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .form-control:focus {
      border-color: #2575fc;
      box-shadow: 0 0 0 0.2rem rgba(37,117,252,0.25);
    }
    .btn-primary {
      background: #2575fc;
      border: none;
    }
    .btn-primary:hover {
      background: #1a5ed1;
    }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

  
    
  

  <div class="container mt-1">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="card signup-card p-4">
          <div class="card-body">
            <h3 class="text-center mb-3 text-primary"><i class="bi bi-person-circle me-2"></i>Job Seeker Signup</h3>
            <p class="text-center text-muted">Create your profile to apply for jobs in RDC</p>
            <form method="POST" action="">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Full Name</label>
                  <input type="text" class="form-control" name="full_name" placeholder="Enter your name" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" name="phone" placeholder="Enter phone number" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" class="form-control" name="password" placeholder="Create password" required>
                </div>
              </div>
              
              
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label" for="terms">
                  I agree to the <a href="#">Terms & Conditions</a>
                </label>
              </div>
              <button type="submit" class="btn btn-primary w-100">Sign Up</button>
            </form>
            <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>















    <!-- Footer Section -->
    <footer class="pt-5 mt-1" style="background-color: #241c75; color: #f8f5f5;">
        <div class="container">

            <!-- Top Columns -->
            <div class="row mb-4">
                <!-- Column 1: Logo -->
                <div class="col-md-4 mb-3 text-center text-md-start">
                    <img src="images/logo-grey.png" alt="RDc Jobs" class="img-fluid bg-white shadow rounded"
                        style="max-width: 180px;">
                    <p class="text-white">India's #1 Healthcare Job Platform</p>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="col-md-4 mb-3 text-center text-md-start">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Frequently Asked Questions</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="#" class="text-white text-decoration-none">All Jobs</a></li>
                        <li><a href="#" class="text-white text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact Info -->
                <div class="col-md-4 mb-3 text-center text-md-start">
                    <h5 class="fw-bold mb-3">Contact Us</h5>
                    <p class="mb-1"><i class="bi bi-telephone me-2"></i>+91-9347118061</p>
                    <p class="mb-1"><i class="bi bi-geo-alt me-2"></i>Corporate Office: 201, Aster Prime Hospital,
                        Ameerpet, Hyderabad, Telangana-500 016</p>
                </div>
            </div>

            <!-- Divider -->
            <hr style="border-color: #f7f7f7;">

            <!-- Bottom Legal & Credits -->
            <div class="row">
                <div class="col-12 text-center small">
                    <p class="mb-1">&copy; 2025 RDC Jobs. All Rights Reserved.</p>
                    <p class="mb-1">
                        <a href="#" class="text-white text-decoration-underline">Privacy Policy</a> |
                        <a href="#" class="text-white text-decoration-underline">Terms & Conditions</a>
                    </p>
                    <p class="mb-0">Developed By – <a href="#" class="text-white text-decoration-underline">Arklytics
                            Solutions
                            & Innovations</a></p>
                </div>
            </div>

        </div>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>