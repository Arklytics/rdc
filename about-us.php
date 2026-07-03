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
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- About Us Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side: Image/Icon -->
                <div class="col-md-5 text-center mb-4 mb-md-0">
                    <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="About Us"
                        class="img-fluid rounded-circle shadow" style="max-width: 250px;">
                </div>

                <!-- Right Side: Text -->
                <div class="col-md-7">
                    <h2 class="fw-bold text-primary mb-3">About Us</h2>
                    <h5 class="text-dark mb-3">Welcome to <span class="text-warning">RDC Jobs</span> – India’s Trusted
                        Medical Job Portal.</h5>
                    <p class="text-muted">
                        <strong>RDC Jobs</strong> is your one-stop destination for medical and healthcare
                        career opportunities across India. Our platform is specially designed to connect
                        hospitals, clinics, and healthcare institutions with qualified professionals like
                        doctors, nurses, lab technicians, pharmacists, and more.
                    </p>
                    <p class="text-muted">
                        Whether you are a healthcare professional seeking your dream job or an employer
                        looking for the right candidate, <span class="fw-bold text-dark">RDC Jobs</span>
                        ensures a seamless and trusted hiring experience.
                    </p>

                    <!-- Highlighted points -->
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> 100%
                            Healthcare-Focused Platform</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Verified Job Listings
                            Across India</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Trusted by Hospitals
                            & Professionals</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="py-5 text-white"
        style="background: url('images/bg2.jpg') no-repeat center center/cover; position: relative;">

        <!-- Overlay -->
        <div style="background: rgba(0,0,0,0.6); position: absolute; inset: 0;"></div>

        <div class="container position-relative text-center" style="z-index: 1;">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <!-- Heading -->
                    <h1 class="fw-bold mb-3">Your Dream Jobs Are Waiting</h1>

                    <!-- Description -->
                    <p class="lead mb-4">
                        Discover the best healthcare opportunities across India — from top hospitals,
                        clinics, labs, and wellness centers. Whether you're a nurse, doctor, pharmacist,
                        lab technician, or healthcare admin, your next career move starts here.
                    </p>

                    <!-- Highlight Line -->
                    <h5 class="fw-bold mb-4">Search. Apply. Get Hired.</h5>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-center gap-3">
                        <a href="all-jobs.php" class="btn btn-warning btn-lg fw-bold px-4">🔍 Search Job</a>
                        <a href="#" class="btn btn-light btn-lg fw-bold px-4">📄 Apply Job Now</a>
                    </div>
                </div>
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