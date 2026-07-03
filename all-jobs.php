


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

        .job-card {
            transition: all 0.3s ease-in-out;
            cursor: pointer;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
        }

        .btn-primary {
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: scale(1.03);
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <section class="py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row g-4">

                <!-- Left Sidebar (Filters) -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4"><i class="bi bi-funnel me-2 text-primary"></i>Filter Jobs</h5>

                            <!-- Job Title -->
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-briefcase me-2 text-secondary"></i>Job
                                    Title</label>
                                <input type="text" id="filterTitle" class="form-control" placeholder="e.g., Staff Nurse">
                            </div>

                            <!-- Job Category -->
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-diagram-3 me-2 text-secondary"></i>Job
                                    Category</label>
                                <select id="filterCategory" class="form-select">
                                    <option value="">All Categories</option>
                                    <option value="Doctors">Doctors</option>
                                    <option value="Nursing">Nursing</option>
                                    <option value="Technician">Technician</option>
                                </select>
                            </div>

                            <!-- Qualification 
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-mortarboard me-2 text-secondary"></i>Required
                                    Qualifications</label>
                                <input type="text" class="form-control" placeholder="Enter qualifications">
                            </div> -->

                            <!-- Job Type 
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-clock me-2 text-secondary"></i>Job
                                    Type</label>
                                <select class="form-select">
                                    <option>Full Time</option>
                                    <option>Part Time</option>
                                    <option>Contract</option>
                                    <option>Internship</option>
                                </select>
                            </div> -->

                            <!-- Experience -->
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-award me-2 text-secondary"></i>Required
                                    Experience</label>
                                <input type="text" id="filterExperience" class="form-control" placeholder="e.g., 2+ Years">
                            </div>

                            <!-- Location -->
                            <div class="mb-3">
                                <label class="form-label"><i
                                        class="bi bi-geo-alt me-2 text-secondary"></i>Location</label>
                                <input type="text" id="filterLocation" class="form-control" placeholder="Enter location">
                            </div>

                            <button id="filterBtn" class="btn btn-primary w-100 mt-2">Filter Jobs</button>

                            <!-- Job Alert 
                            <h6 class="fw-bold mt-4"><i class="bi bi-bell me-2 text-warning"></i>Job Alert</h6>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Alert Title">
                            </div>
                            <div class="mb-3">
                                <select class="form-select">
                                    <option>Daily</option>
                                    <option>Weekly</option>
                                    <option>Monthly</option>
                                </select>
                            </div> 
                            <button class="btn btn-primary w-100"><i class="bi bi-save2 me-2"></i>Save Job
                                Alert</button> -->
                        </div>
                    </div>
                </div>

                <!-- Right Job Listings -->
                <div class="col-md-8">
                    <!-- Sort By -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <label for="sortJobs" class="me-2 fw-bold mb-0"><i class="bi bi-sort-down me-2"></i>Sort
                                By:</label>
                            <select id="sortJobs" class="form-select w-auto">
                                <option>Latest Posted Jobs</option>
                                <option>Oldest Jobs</option>
                                <option>Highest Salary</option>
                                <option>Lowest Salary</option>
                            </select>
                        </div>
                    </div>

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
                            ORDER BY j.created_at DESC
                        ");
                    ?>

                    <div class="container my-4">
    <h3 class="mb-4">Latest Approved Jobs</h3>
    <div id="jobListingContainer" class="row">
        <?php 
        if (mysqli_num_rows($approvedJobs) > 0) {
            while ($job = mysqli_fetch_assoc($approvedJobs)) { 
                $postedDate = date('F d, Y', strtotime($job['created_at']));
        ?>
        <div class="col-md-4 mb-4 job-item">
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
                            <strong>Rs:</strong> <?= htmlspecialchars($job['salary_range']) ?> - 
                             / month
                        </p>
                        <p>
                            <span class="badge bg-primary">
                                <i class="bi bi-clock-history me-1"></i> <?= htmlspecialchars($job['job_type']) ?>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
       $('#filterBtn').click(function(e){
    e.preventDefault();

    var title = $('#filterTitle').val().toLowerCase();
    var category = $('#filterCategory').val().toLowerCase();
    var experience = $('#filterExperience').val().toLowerCase();
    var location = $('#filterLocation').val().toLowerCase();

    $('.job-item').each(function(){
        var jobTitle = $(this).find('.card-title').text().toLowerCase();
        var jobCategory = $(this).find('.job-category').text().toLowerCase();
        var jobExperience = $(this).find('.job-experience').text().toLowerCase();
        var jobLocation = $(this).find('.job-location').text().toLowerCase();

        if( (title === '' || jobTitle.includes(title)) &&
            (category === '' || jobCategory.includes(category)) &&
            (experience === '' || jobExperience.includes(experience)) &&
            (location === '' || jobLocation.includes(location)) ) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});

    </script>

</body>

</html>