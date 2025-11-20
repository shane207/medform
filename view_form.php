<?php 
include 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: records.php");
    exit();
}

$id = (int)$_GET['id'];
$sql = "SELECT * FROM medical_forms WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: records.php");
    exit();
}

$form = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Form - OLSHCO Medical Form System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-header {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .form-container {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .section-title {
            background-color: #e8f5e9;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #4CAF50;
        }
        .form-label {
            font-weight: bold;
        }
        .signature-container {
            border: 1px solid #ddd;
            padding: 10px;
            background-color: white;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .success-alert {
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; display: none;}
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
                        <a class="nav-link" href="records.php">View Records</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="alert alert-success success-alert">
            Form submitted successfully!
        </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Medical Form Details</h2>
            <div>
                <a href="records.php" class="btn btn-outline-secondary me-2">Back to Records</a>
                <a href="generate_pdf.php?id=<?php echo $id; ?>" class="btn btn-primary" target="_blank">Generate PDF</a>
            </div>
        </div>

        <div class="form-header mb-4">
            <h2>SCHOOL HEALTH EXAMINATION CARD</h2>
            <p>(LEARNER'S MEDICAL FORM)</p>
        </div>

        <div class="form-container">
            <h4 class="section-title">Personal Information</h4>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Last Name:</label>
                    <p><?php echo htmlspecialchars($form['last_name']); ?></p>
                </div>
                <div class="col-md-4">
                    <label class="form-label">First Name:</label>
                    <p><?php echo htmlspecialchars($form['first_name']); ?></p>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Middle Name:</label>
                    <p><?php echo htmlspecialchars($form['middle_name']); ?></p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Date of Birth:</label>
                    <p><?php echo htmlspecialchars($form['date_of_birth']); ?></p>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Birthplace:</label>
                    <p><?php echo htmlspecialchars($form['birthplace']); ?></p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">School ID#:</label>
                    <p><?php echo htmlspecialchars($form['school_id']); ?></p>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Religion:</label>
                    <p><?php echo htmlspecialchars($form['religion']); ?></p>
                </div>
                <div class="col-md-3">
                    <label class="form-label">LRN:</label>
                    <p><?php echo htmlspecialchars($form['lrn']); ?></p>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Division:</label>
                    <p><?php echo htmlspecialchars($form['division']); ?></p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Parent/Guardian:</label>
                    <p><?php echo htmlspecialchars($form['parent_guardian']); ?></p>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Telephone No.:</label>
                    <p><?php echo htmlspecialchars($form['telephone_no']); ?></p>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Home Address:</label>
                <p><?php echo nl2br(htmlspecialchars($form['home_address'])); ?></p>
            </div>
        </div>

        <div class="form-container">
            <h4 class="section-title">Medical History</h4>
            
            <!-- Allergies -->
            <div class="mb-4">
                <label class="form-label">1. Do you have any allergies?</label>
                <p><?php echo $form['allergies_flag'] ? 'Yes' : 'No'; ?></p>
                
                <?php if ($form['allergies_flag']): ?>
                <div class="ms-4">
                    <label class="form-label">Types of allergies:</label>
                    <ul>
                        <?php if ($form['allergies_medicine']): ?><li>Medicine</li><?php endif; ?>
                        <?php if ($form['allergies_pollens']): ?><li>Pollens</li><?php endif; ?>
                        <?php if ($form['allergies_food']): ?><li>Food</li><?php endif; ?>
                        <?php if ($form['allergies_insects']): ?><li>Stinging Insects</li><?php endif; ?>
                        <?php if (!empty($form['allergies_others'])): ?><li>Others: <?php echo htmlspecialchars($form['allergies_others']); ?></li><?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Medical Conditions -->
            <div class="mb-4">
                <label class="form-label">2. Do you have any ongoing medical condition?</label>
                <p><?php echo $form['medical_condition_flag'] ? 'Yes' : 'No'; ?></p>
                
                <?php if ($form['medical_condition_flag']): ?>
                <div class="ms-4">
                    <label class="form-label">Medical conditions:</label>
                    <ul>
                        <?php if ($form['error_of_refraction']): ?><li>Error of refraction</li><?php endif; ?>
                        <?php if ($form['asthma']): ?><li>Asthma</li><?php endif; ?>
                        <?php if ($form['seizure']): ?><li>Seizure</li><?php endif; ?>
                        <?php if ($form['heart_problem']): ?><li>Heart problem</li><?php endif; ?>
                        <?php if ($form['anemia']): ?><li>Anemia</li><?php endif; ?>
                        <?php if ($form['bleeding_disorder']): ?><li>Bleeding disorder</li><?php endif; ?>
                        <?php if ($form['hernia']): ?><li>Hernia (painful bulge in the groin area)</li><?php endif; ?>
                        <?php if (!empty($form['medical_others'])): ?><li>Others: <?php echo htmlspecialchars($form['medical_others']); ?></li><?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Surgery/Hospitalization -->
            <div class="mb-4">
                <label class="form-label">3. Have you ever had surgery/hospitalization?</label>
                <p><?php echo $form['surgery_flag'] ? 'Yes' : 'No'; ?></p>
                
                <?php if ($form['surgery_flag'] && !empty($form['surgery_details'])): ?>
                <div class="ms-4">
                    <label class="form-label">Details:</label>
                    <p><?php echo nl2br(htmlspecialchars($form['surgery_details'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Family Medical History -->
            <div class="mb-4">
                <label class="form-label">4. Family medical history:</label>
                <div class="ms-4">
                    <ul>
                        <?php if ($form['family_tuberculosis']): ?><li>Tuberculosis</li><?php endif; ?>
                        <?php if ($form['family_cancer']): ?><li>Cancer<?php if (!empty($form['family_cancer_type'])): ?> (Type: <?php echo htmlspecialchars($form['family_cancer_type']); ?>)<?php endif; ?></li><?php endif; ?>
                        <?php if ($form['family_stroke']): ?><li>Stroke</li><?php endif; ?>
                        <?php if ($form['family_diabetes']): ?><li>Diabetes Mellitus</li><?php endif; ?>
                        <?php if ($form['family_hypertension']): ?><li>Hypertension</li><?php endif; ?>
                        <?php if ($form['family_depression']): ?><li>Depression</li><?php endif; ?>
                        <?php if (!empty($form['family_others'])): ?><li>Others: <?php echo htmlspecialchars($form['family_others']); ?></li><?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Smoke Exposure -->
            <div class="mb-4">
                <label class="form-label">5. Exposure to cigarette/vape smoke at home?</label>
                <p><?php echo $form['smoke_exposure'] ? 'Yes' : 'No'; ?></p>
            </div>
            
            <!-- Immunizations -->
            <div class="mb-4">
                <label class="form-label">6. Immunizations Received:</label>
                <div class="ms-4">
                    <ul>
                        <?php if ($form['mmr_vaccine']): ?><li>MMR</li><?php endif; ?>
                        <?php if ($form['dpt_vaccine']): ?><li>DPT</li><?php endif; ?>
                        <?php if ($form['bcg_vaccine']): ?><li>BCG</li><?php endif; ?>
                        <?php if ($form['chickenpox_vaccine']): ?><li>Chicken pox</li><?php endif; ?>
                        <?php if ($form['hepatitisb_vaccine']): ?><li>Hepatitis B</li><?php endif; ?>
                        <?php if ($form['polio_vaccine']): ?><li>Polio</li><?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- COVID-19 Vaccine -->
            <div class="mb-4">
                <label class="form-label">7. Covid 19 Vaccine Details:</label>
                <div class="ms-4">
                    <ul>
                        <?php if ($form['covid_first_dose']): ?><li>First Dose</li><?php endif; ?>
                        <?php if ($form['covid_second_dose']): ?><li>2nd Dose</li><?php endif; ?>
                        <?php if ($form['covid_booster1']): ?><li>Booster 1</li><?php endif; ?>
                        <?php if ($form['covid_booster2']): ?><li>Booster 2</li><?php endif; ?>
                        <?php if ($form['covid_bivalent']): ?><li>Bivalent</li><?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- COVID-19 Positive -->
            <div class="mb-4">
                <label class="form-label">8. Have you tested positive for COVID-19?</label>
                <p><?php echo $form['covid_positive'] ? 'Yes' : 'No'; ?></p>
                
                <?php if ($form['covid_positive'] && !empty($form['covid_positive_date'])): ?>
                <div class="ms-4">
                    <label class="form-label">Date:</label>
                    <p><?php echo htmlspecialchars($form['covid_positive_date']); ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Signatures -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Student Signature:</label>
                    <div class="signature-container">
                        <?php if (!empty($form['student_signature'])): ?>
                            <img src="<?php echo $form['student_signature']; ?>" alt="Student Signature" style="max-width: 100%; max-height: 100%;">
                        <?php else: ?>
                            <span class="text-muted">No signature provided</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Parent/Guardian Signature:</label>
                    <div class="signature-container">
                        <?php if (!empty($form['parent_signature'])): ?>
                            <img src="<?php echo $form['parent_signature']; ?>" alt="Parent/Guardian Signature" style="max-width: 100%; max-height: 100%;">
                        <?php else: ?>
                            <span class="text-muted">No signature provided</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="text-end">
                <p><strong>Submission Date:</strong> <?php echo date('F d, Y', strtotime($form['submission_date'])); ?></p>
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