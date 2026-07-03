<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['employer_name'] = $user['employer_name'];  // ✅ use $user here
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'job_seeker') {
                header("Location: dashboard.php");
                exit();
            } elseif ($user['role'] === 'employer') {
                header("Location: dashboard.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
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
      background: linear-gradient(to right, #877c92ff, #a5c1f3ff);

    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.3rem;
    }

    .login-card {
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .form-control:focus {
      border-color: #2575fc;
      box-shadow: 0 0 0 0.2rem rgba(37, 117, 252, 0.25);
    }

    .btn-primary {
      background: #2575fc;
      border: none;
    }

    .btn-primary:hover {
      background: #1a5ed1;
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
  </style>
</head>

<body>

  <?php include 'header.php'; ?>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="card login-card p-4">
          <div class="card-body">
            <h3 class="text-center mb-3 text-primary">
              <i class="bi bi-person-circle me-2"></i>Login
            </h3>
            <p class="text-center text-muted">Welcome back! Please login to your account</p>

            <form method="POST" action="">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>

              <?php if (isset($error)) { ?>
              <div class="alert alert-danger mt-3">
                <?php echo $error; ?>
              </div>
              <?php } ?>
            </form>


            <p class="text-center mt-3">Don’t have an account? <a href="#">Sign Up</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>