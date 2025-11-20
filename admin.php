<?php
// Include database configuration
include 'config.php';

// Start session for admin authentication
session_start();

// Check if admin is logged in, if not redirect to login page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // If login form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
        // Simple admin authentication (in a real app, use proper password hashing)
        $admin_username = "admin";
        $admin_password = "admin123"; // This should be hashed in a real application
        
        if ($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin_username;
            // Redirect to prevent form resubmission
            header("Location: admin.php");
            exit();
        } else {
            $login_error = "Invalid username or password";
        }
    }
    
    // Display login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>OLSHCO Medical Forms - Admin Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Admin Login</h4>
                        </div>
                        <div class="card-body">
                            <?php if (isset($login_error)): ?>
                                <div class="alert alert-danger"><?php echo $login_error; ?></div>
                            <?php endif; ?>
                            
                            <form method="post" action="admin.php">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Login</button>
                                <a href="index.php" class="btn btn-secondary ms-2">Back to Home</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Admin is logged in, display admin panel
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OLSHCO Medical Forms - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="admin.php">OLSHCO Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="records.php">View Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Main Site</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3">
                        Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <a href="admin.php?logout=1" class="btn btn-outline-light btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <?php
    // Handle logout
    if (isset($_GET['logout']) && $_GET['logout'] == 1) {
        session_unset();
        session_destroy();
        header("Location: admin.php");
        exit();
    }

    // Handle record deletion
    if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $delete_sql = "DELETE FROM medical_forms WHERE id = $id";
        
        if ($conn->query($delete_sql) === TRUE) {
            $delete_message = "Record deleted successfully";
        } else {
            $delete_error = "Error deleting record: " . $conn->error;
        }
    }
    ?>

    <div class="container mt-4">
        <?php if (isset($delete_message)): ?>
            <div class="alert alert-success"><?php echo $delete_message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($delete_error)): ?>
            <div class="alert alert-danger"><?php echo $delete_error; ?></div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Admin Dashboard</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                            // Get total records count
                            $count_sql = "SELECT COUNT(*) as total FROM medical_forms";
                            $count_result = $conn->query($count_sql);
                            $total_records = $count_result->fetch_assoc()['total'];
                            
                            // Get records with allergies
                            $allergies_sql = "SELECT COUNT(*) as total FROM medical_forms WHERE allergies_flag = 1";
                            $allergies_result = $conn->query($allergies_sql);
                            $allergies_count = $allergies_result->fetch_assoc()['total'];
                            
                            // Get records with medical conditions
                            $medical_sql = "SELECT COUNT(*) as total FROM medical_forms WHERE medical_condition_flag = 1";
                            $medical_result = $conn->query($medical_sql);
                            $medical_count = $medical_result->fetch_assoc()['total'];
                            
                            // Get records with COVID positive history
                            $covid_sql = "SELECT COUNT(*) as total FROM medical_forms WHERE covid_positive = 1";
                            $covid_result = $conn->query($covid_sql);
                            $covid_count = $covid_result->fetch_assoc()['total'];
                            ?>
                            
                            <div class="col-md-3 mb-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Records</h5>
                                        <h2><?php echo $total_records; ?></h2>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="card bg-warning text-dark">
                                    <div class="card-body">
                                        <h5 class="card-title">With Allergies</h5>
                                        <h2><?php echo $allergies_count; ?></h2>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="card bg-info text-dark">
                                    <div class="card-body">
                                        <h5 class="card-title">With Medical Conditions</h5>
                                        <h2><?php echo $medical_count; ?></h2>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">COVID-19 History</h5>
                                        <h2><?php echo $covid_count; ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <a href="export.php?format=csv" class="btn btn-success me-2">
                                    <i class="bi bi-file-earmark-excel"></i> Export to CSV
                                </a>
                                <a href="export.php?format=xlsx" class="btn btn-success">
                                    <i class="bi bi-file-earmark-excel"></i> Export to XLSX
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Medical Forms</h5>
                <form class="d-flex" method="get" action="admin.php">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search by name or ID" 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="btn btn-outline-light" type="submit">Search</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>School ID</th>
                                <th>Date of Birth</th>
                                <th>Allergies</th>
                                <th>Medical Condition</th>
                                <th>Submission Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Build query based on search parameter
                            $sql = "SELECT * FROM medical_forms";
                            
                            if (isset($_GET['search']) && !empty($_GET['search'])) {
                                $search = $conn->real_escape_string($_GET['search']);
                                $sql .= " WHERE last_name LIKE '%$search%' OR first_name LIKE '%$search%' OR 
                                         middle_name LIKE '%$search%' OR school_id LIKE '%$search%' OR lrn LIKE '%$search%'";
                            }
                            
                            $sql .= " ORDER BY submission_date DESC LIMIT 10";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['id'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['last_name'] . ", " . $row['first_name'] . " " . $row['middle_name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['school_id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['date_of_birth']) . "</td>";
                                    echo "<td>" . ($row['allergies_flag'] ? '<span class="badge bg-warning text-dark">Yes</span>' : 'No') . "</td>";
                                    echo "<td>" . ($row['medical_condition_flag'] ? '<span class="badge bg-info text-dark">Yes</span>' : 'No') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['submission_date']) . "</td>";
                                    echo "<td>
                                            <a href='view_form.php?id=" . $row['id'] . "' class='btn btn-sm btn-info me-1'><i class='bi bi-eye'></i></a>
                                            <a href='generate_pdf.php?id=" . $row['id'] . "' class='btn btn-sm btn-secondary me-1' target='_blank'><i class='bi bi-file-pdf'></i></a>
                                            <a href='admin.php?delete=" . $row['id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure you want to delete this record?\");'><i class='bi bi-trash'></i></a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center'>No records found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <a href="records.php" class="btn btn-primary">View All Records</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">© <?php echo date('Y'); ?> OLSHCO Medical Form System - Admin Panel</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>