<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OLSHCO Medical Form System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">OLSHCO Medical Form System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="form.php">New Form</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="records.php">View Records</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero shadow-soft">
                    <div class="text-center">
                        <h1 class="fw-bold">Welcome to OLSHCO Medical Form System</h1>
                        <p class="lead mt-3">Digitize the School Health Examination Card, keep records organized, and quickly export or print as needed.</p>
                        <div class="mt-4">
                            <a href="form.php" class="btn btn-success btn-lg me-3">Fill New Form</a>
                            <a href="records.php" class="btn btn-outline-success btn-lg">View Records</a>
                            <a href="admin.php" class="btn btn-primary btn-lg ms-3">Admin Panel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 py-3 bg-light text-center">
        <div class="container">
            <p>OLSHCO Medical Form System &copy; <?php echo date('Y'); ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>