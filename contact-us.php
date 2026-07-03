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

    <!-- Contact Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">

                <!-- Google Map -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <iframe
                                src="https://maps.google.com/maps?q=201%2C%20Aster%20Prime%20Hospital%2C%20Ameerpet%2C%20%2CHyderabad%20-%20500%20016.&amp;t=m&amp;z=14&amp;output=embed&amp;iwloc=near"
                                width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>

                <!-- Address / Call / Email -->
                <div class="col-md-4">
                    <div class="card text-center border-0 shadow-sm h-100">
                        <div class="card-body">
                            <img src="https://mcarejobs.com/wp-content/uploads/2025/07/image-address.jpg" width="50"
                                class="mb-3" alt="Address">
                            <h5 class="fw-bold">Address</h5>
                            <p class="text-muted">Mamatha Road,<br>khammam – 500 016,
                                Telangana.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center border-0 shadow-sm h-100">
                        <div class="card-body">
                            <img src="https://mcarejobs.com/wp-content/uploads/2025/07/smartphone.jpg" width="50"
                                class="mb-3" alt="Call Us">
                            <h5 class="fw-bold">Call Us</h5>
                            <p class="text-muted mb-0">+91 – 934 711 8061</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center border-0 shadow-sm h-100">
                        <div class="card-body">
                            <img src="https://mcarejobs.com/wp-content/uploads/2025/07/email.jpg" width="50"
                                class="mb-3" alt="Email">
                            <h5 class="fw-bold">Email</h5>
                            <p class="text-muted mb-0">admin@rdcjobs.com</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Contact Form -->
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-4">Leave A Message</h3>
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Your Name</label>
                                        <input type="text" class="form-control" placeholder="Name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Your Email</label>
                                        <input type="email" class="form-control" placeholder="Email">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Subject</label>
                                        <input type="text" class="form-control" placeholder="Subject">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Your Comment</label>
                                        <textarea rows="5" class="form-control" placeholder="Comment"></textarea>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary px-4">Send Message</button>
                                </div>
                            </form>
                        </div>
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