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
            transition: all 0.3s ease-in-out;
            cursor: pointer;
            border-radius: 12px;
        }

        .job-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            transition: all 0.3s ease-in-out;
            border-radius: 30px;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: scale(1.05);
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

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top"
        style="background: linear-gradient(to right, #90cff6, #5929f8); padding: 1.2rem 0;">
        <div class="container">

            <!-- Logo Left -->
            <a class="navbar-brand" href="index.php">
                <img src="images/logo-grey.png" alt="Logo" width="150px" class="img-fluid bg-white shadow rounded">
            </a>

            <!-- Toggler (mobile view) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links Center -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="all-jobs.php">All Jobs</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="about-us.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="contact-us.php">Contact Us</a>
                    </li>
                </ul>
            </div>

            <!-- Login/Register Right -->
            <div class="d-none d-lg-block">
                <a href="employeer.php" class="btn btn-outline-light fw-bold">Employeer</a>
                <a href="jobseeker.php" class="btn btn-outline-light fw-bold">jobseeker</a>
            </div>

        </div>
    </nav>




    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="fw-bold">India's #1 Healthcare Job Platform</h1>
            <div class="row justify-content-center mt-4 search-bar">
                <div class="col-md-3 mb-2">
                    <input type="text" class="form-control" placeholder="Job title, keywords...">
                </div>
                <div class="col-md-3 mb-2">
                    <select class="form-select">
                        <option>City</option>
                        <option>Hyderabad</option>
                        <option>Delhi</option>
                        <option>Bangalore</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select class="form-select">
                        <option>All Categories</option>
                        <option>Doctors</option>
                        <option>Nursing</option>
                        <option>Medical Colleges</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button class="btn w-100 text-white">Find Jobs</button>
                </div>
            </div>
            <p class="mt-3">Browse Jobs: Cardiologist, Neurologist, Gynecologist, Radiologist, Pediatrician</p>
        </div>
    </section>



    <!-- Popular Jobs Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <!-- Section Heading -->
            <h2 class="text-center fw-bold text-warning">Most Popular Jobs</h2>
            <p class="text-center text-muted mb-4">
                <b>Discover the most in-demand medical job openings across India.</b><br>
                From top hospitals to specialized clinics, these roles are trending among healthcare professionals.
                Apply now to land your next opportunity with ease.
            </p>

            <!-- Category Filters -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                <button class="btn btn-outline-primary rounded-pill px-3 active">Latest Jobs</button>
                <button class="btn btn-outline-primary rounded-pill px-3">Hospital Jobs Doctors</button>
                <button class="btn btn-outline-primary rounded-pill px-3">Hospital Management</button>
                <button class="btn btn-outline-primary rounded-pill px-3">Nursing</button>
            </div>
        </div>
    </section>

    <!-- Job Cards Section (different background color) -->
    <section class="py-5" style="background-color: #eaf6f9;">
        <div class="container">
            <div class="row g-4">


                <?php
                        include 'db.php';

                        // Fetch approved jobs
                        $approvedJobs = mysqli_query($conn, "
                            SELECT j.*, 
                                CASE 
                                    WHEN j.employer_id = 999 THEN 'Admin'
                                    ELSE u.employer_name
                                END AS employer_name
                            FROM jobs j
                            LEFT JOIN users u ON j.employer_id = u.id
                            WHERE j.status = 'approved'
                            ORDER BY j.created_at DESC limit 6
                        ");
                    ?>

                <div class="container my-4">
                    <h3 class="mb-4">Latest Approved Jobs</h3>
                    <div class="row">
                        <?php 
                        if (mysqli_num_rows($approvedJobs) > 0) {
                            while ($job = mysqli_fetch_assoc($approvedJobs)) { 
                                $postedDate = date('F d, Y', strtotime($job['created_at']));
                        ?>
                        <div class="col-md-4 mb-4">
                            <a href="job-details.php?id=<?= $job['id'] ?>" class="text-decoration-none text-dark">
                                <div class="card shadow-sm border-0 job-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <?= htmlspecialchars($job['job_title']) ?>
                                            <span class="badge bg-success ms-2">Featured</span>
                                        </h5>
                                        <p class="text-muted mb-1">
                                            <i class="bi bi-hospital me-2 text-danger"></i>
                                            <?= htmlspecialchars($job['employer_name']) ?>
                                        </p>
                                        <p class="mb-1">
                                            <i class="bi bi-calendar-event me-2 text-info"></i>
                                            <?= $postedDate ?>
                                        </p>
                                        <p class="mb-1">
                                            <i class="bi bi-cash-coin me-2 text-success"></i>
                                            <strong>Rs:</strong>
                                            <?= htmlspecialchars($job['salary_range']) ?> -
                                            / month
                                        </p>
                                        <p>
                                            <span class="badge bg-primary">
                                                <i class="bi bi-clock-history me-1"></i>
                                                <?= htmlspecialchars($job['job_type']) ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php 
            } 
                    } else {
                        echo "<p>No approved jobs found.</p>";
                    }
                    ?>
                    </div>
                </div>


            </div>

            <!-- View More Button -->
            <div class="text-center mt-5">
                <a href="all-jobs.php">
                    <button class="btn btn-primary btn-lg px-4 shadow">
                        <i class="bi bi-arrow-right-circle me-2"></i> View More
                    </button>
                </a>
            </div>
        </div>
    </section>




    <!-- Call-to-Action Section -->
    <section class="py-5 text-center" style="background-color: #70a8fc; color: white;">
        <div class="container">
            <h2 class="fw-bold mb-3">Looking for Your Dream Job or Top Talent?</h2>
            <p class="mb-4 fs-5">
                Post your resume to get noticed by top hospitals, or hire the best healthcare professionals instantly.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a href="#" class="btn btn-light btn-lg fw-bold">Creat Account</a>
                <a href="#" class="btn btn-outline-light btn-lg fw-bold">Hire Top Talent</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold text-warning mb-4">What Our Users Say</h2>
            <p class="text-center text-muted mb-5">
                Hear from healthcare professionals who found their dream job through our platform.
            </p>

            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <!-- Testimonial 1 -->
                    <div class="carousel-item active">
                        <div class="d-flex flex-column align-items-center">
                            <img src="images/t1.webp" class="rounded-circle mb-3" alt="User 1" width="100" height="100">
                            <p class="text-center fst-italic mb-2">
                                "Thanks to this platform, I landed my dream job at a top hospital within weeks!"
                            </p>
                            <h6 class="fw-bold mb-0">Dr. Priya Sharma</h6>
                            <small class="text-muted">Cardiologist, Delhi</small>
                            <!-- 5 Star Rating -->
                            <div class="text-warning mt-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="carousel-item">
                        <div class="d-flex flex-column align-items-center">
                            <img src="images/t2.jpg" class="rounded-circle mb-3" alt="User 2" width="100" height="100">
                            <p class="text-center fst-italic mb-2">
                                "The application process was smooth and I was able to connect with top recruiters
                                instantly."
                            </p>
                            <h6 class="fw-bold mb-0">Ramesh Kumar</h6>
                            <small class="text-muted">Nurse, Bangalore</small>
                            <!-- 5 Star Rating -->
                            <div class="text-warning mt-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="carousel-item">
                        <div class="d-flex flex-column align-items-center">
                            <img src="images/t3.webp" class="rounded-circle mb-3" alt="User 3" width="100" height="100">
                            <p class="text-center fst-italic mb-2">
                                "A highly efficient platform for posting resumes and finding the right job quickly."
                            </p>
                            <h6 class="fw-bold mb-0">Dr. Anjali Verma</h6>
                            <small class="text-muted">Neurologist, Hyderabad</small>
                            <!-- 5 Star Rating -->
                            <div class="text-warning mt-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Carousel Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>






    <!-- Footer Section -->
    <footer class="pt-5" style="background-color: #241c75; color: #f8f5f5;">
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