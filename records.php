<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - OLSHCO Medical Form System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .search-container {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .action-buttons .btn {
            margin-right: 5px;
        }
    </style>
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="form.php">New Form</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="records.php">View Records</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <h2 class="mb-4">Medical Records</h2>
        <?php if (isset($_GET['deleted'])): ?>
            <?php if ($_GET['deleted'] == '1'): ?>
                <div class="alert alert-success rounded-12 shadow-soft">Record deleted successfully.</div>
            <?php else: ?>
                <div class="alert alert-danger rounded-12 shadow-soft">Unable to delete record. Please try again.</div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="search-container">
            <form method="GET" action="records.php">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Search by name, ID, or LRN" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="filter">
                            <option value="">All Records</option>
                            <option value="allergies" <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'allergies') ? 'selected' : ''; ?>>Has Allergies</option>
                            <option value="medical_condition" <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'medical_condition') ? 'selected' : ''; ?>>Has Medical Condition</option>
                            <option value="covid_positive" <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'covid_positive') ? 'selected' : ''; ?>>COVID-19 Positive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="records.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    </div>
                    <div class="col-md-2 text-end">
                        <div class="dropdown">
                            <button class="btn btn-success dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                Export
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                                <li><a class="dropdown-item" href="export.php?format=csv<?php echo isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : ''; ?><?php echo isset($_GET['filter']) ? '&filter='.urlencode($_GET['filter']) : ''; ?>">Export to CSV</a></li>
                                <li><a class="dropdown-item" href="export.php?format=xlsx<?php echo isset($_GET['search']) ? '&search='.urlencode($_GET['search']) : ''; ?><?php echo isset($_GET['filter']) ? '&filter='.urlencode($_GET['filter']) : ''; ?>">Export to XLSX</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>School ID</th>
                        <th>LRN</th>
                        <th>Submission Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build query based on search and filter parameters
                    $sql = "SELECT id, last_name, first_name, middle_name, date_of_birth, school_id, lrn, submission_date FROM medical_forms";
                    
                    $where_clauses = array();
                    
                    if (isset($_GET['search']) && !empty($_GET['search'])) {
                        $search = $conn->real_escape_string($_GET['search']);
                        $where_clauses[] = "(last_name LIKE '%$search%' OR first_name LIKE '%$search%' OR middle_name LIKE '%$search%' OR school_id LIKE '%$search%' OR lrn LIKE '%$search%')";
                    }
                    
                    if (isset($_GET['filter']) && !empty($_GET['filter'])) {
                        switch ($_GET['filter']) {
                            case 'allergies':
                                $where_clauses[] = "allergies_flag = 1";
                                break;
                            case 'medical_condition':
                                $where_clauses[] = "medical_condition_flag = 1";
                                break;
                            case 'covid_positive':
                                $where_clauses[] = "covid_positive = 1";
                                break;
                        }
                    }
                    
                    if (!empty($where_clauses)) {
                        $sql .= " WHERE " . implode(" AND ", $where_clauses);
                    }
                    
                    $sql .= " ORDER BY submission_date DESC";
                    
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $full_name = $row["last_name"] . ", " . $row["first_name"];
                            if (!empty($row["middle_name"])) {
                                $full_name .= " " . $row["middle_name"];
                            }
                            
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . htmlspecialchars($full_name) . "</td>";
                            echo "<td>" . htmlspecialchars($row["date_of_birth"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["school_id"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["lrn"]) . "</td>";
                            echo "<td>" . date('M d, Y', strtotime($row["submission_date"])) . "</td>";
                            echo "<td class='action-buttons'>";
                            echo "<a href='view_form.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary'><i class='bi bi-eye'></i> View</a>";
                            echo "<a href='generate_pdf.php?id=" . $row["id"] . "' class='btn btn-sm btn-secondary'><i class='bi bi-file-pdf'></i> PDF</a>";
                            echo "<a href='delete_record.php?id=" . $row["id"] . "&return=records' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this record? This cannot be undone.')\"><i class='bi bi-trash'></i> Delete</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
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