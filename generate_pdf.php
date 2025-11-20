<?php
include 'config.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: records.php");
    exit();
}

$id = intval($_GET['id']);

// Get form data
$sql = "SELECT * FROM medical_forms WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: records.php");
    exit();
}

$form = $result->fetch_assoc();

// Set headers for PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="medical_form_' . $id . '.pdf"');

// Create PDF content
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OLSHCO Medical Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        .form-title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            background-color: #f0f0f0;
            padding: 5px;
        }
        .section {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .section-title {
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .row {
            margin-bottom: 5px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 200px;
        }
        .value {
            display: inline-block;
        }
        .signature {
            margin-top: 20px;
            border-top: 1px solid #000;
            padding-top: 5px;
            width: 300px;
            text-align: center;
        }
        .signature-img {
            max-width: 300px;
            max-height: 100px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>OLSHCO FORM</h1>
        <h2>SCHOOL HEALTH EXAMINATION CARD</h2>
        <h3>(LEARNER\'S MEDICAL FORM)</h3>
    </div>

    <div class="section">
        <div class="section-title">Personal Information</div>
        <div class="row">
            <span class="label">Name:</span>
            <span class="value">' . htmlspecialchars($form['last_name'] . ', ' . $form['first_name'] . ' ' . $form['middle_name']) . '</span>
        </div>
        <div class="row">
            <span class="label">Date of Birth:</span>
            <span class="value">' . htmlspecialchars($form['date_of_birth']) . '</span>
        </div>
        <div class="row">
            <span class="label">Birthplace:</span>
            <span class="value">' . htmlspecialchars($form['birthplace']) . '</span>
        </div>
        <div class="row">
            <span class="label">School ID:</span>
            <span class="value">' . htmlspecialchars($form['school_id']) . '</span>
        </div>
        <div class="row">
            <span class="label">Religion:</span>
            <span class="value">' . htmlspecialchars($form['religion']) . '</span>
        </div>
        <div class="row">
            <span class="label">Learner Reference Number:</span>
            <span class="value">' . htmlspecialchars($form['lrn']) . '</span>
        </div>
        <div class="row">
            <span class="label">Division:</span>
            <span class="value">' . htmlspecialchars($form['division']) . '</span>
        </div>
        <div class="row">
            <span class="label">Parent/Guardian:</span>
            <span class="value">' . htmlspecialchars($form['parent_guardian']) . '</span>
        </div>
        <div class="row">
            <span class="label">Telephone No.:</span>
            <span class="value">' . htmlspecialchars($form['telephone_no']) . '</span>
        </div>
        <div class="row">
            <span class="label">Home Address:</span>
            <span class="value">' . htmlspecialchars($form['home_address']) . '</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Medical History (For Learners)</div>
        
        <div class="row">
            <span class="label">Do you have any allergies?</span>
            <span class="value">' . ($form['allergies_flag'] ? 'Yes' : 'No') . '</span>
        </div>';

if ($form['allergies_flag']) {
    $html .= '
        <div class="row">
            <span class="label">Medicine:</span>
            <span class="value">' . ($form['allergies_medicine'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Pollens:</span>
            <span class="value">' . ($form['allergies_pollens'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Food:</span>
            <span class="value">' . ($form['allergies_food'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Insects:</span>
            <span class="value">' . ($form['allergies_insects'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Others:</span>
            <span class="value">' . htmlspecialchars($form['allergies_others']) . '</span>
        </div>';
}

$html .= '
        <div class="row">
            <span class="label">Do you have any medical condition?</span>
            <span class="value">' . ($form['medical_condition_flag'] ? 'Yes' : 'No') . '</span>
        </div>';

if ($form['medical_condition_flag']) {
    $html .= '
        <div class="row">
            <span class="label">Error of Refraction:</span>
            <span class="value">' . ($form['error_of_refraction'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Asthma:</span>
            <span class="value">' . ($form['asthma'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Seizure:</span>
            <span class="value">' . ($form['seizure'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Heart Problem:</span>
            <span class="value">' . ($form['heart_problem'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Anemia:</span>
            <span class="value">' . ($form['anemia'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Bleeding Disorder:</span>
            <span class="value">' . ($form['bleeding_disorder'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Hernia:</span>
            <span class="value">' . ($form['hernia'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Others:</span>
            <span class="value">' . htmlspecialchars($form['medical_others']) . '</span>
        </div>';
}

$html .= '
        <div class="row">
            <span class="label">Have you ever had surgery/hospitalization?</span>
            <span class="value">' . ($form['surgery_flag'] ? 'Yes' : 'No') . '</span>
        </div>';

if ($form['surgery_flag']) {
    $html .= '
        <div class="row">
            <span class="label">Surgery Details:</span>
            <span class="value">' . htmlspecialchars($form['surgery_details']) . '</span>
        </div>';
}

$html .= '
        <div class="row">
            <span class="label">Does anyone in your family have the following conditions?</span>
        </div>
        <div class="row">
            <span class="label">Tuberculosis:</span>
            <span class="value">' . ($form['family_tuberculosis'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Cancer:</span>
            <span class="value">' . ($form['family_cancer'] ? 'Yes' : 'No') . '</span>
        </div>';

if ($form['family_cancer']) {
    $html .= '
        <div class="row">
            <span class="label">Cancer Type:</span>
            <span class="value">' . htmlspecialchars($form['family_cancer_type']) . '</span>
        </div>';
}

$html .= '
        <div class="row">
            <span class="label">Stroke:</span>
            <span class="value">' . ($form['family_stroke'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Diabetes Mellitus:</span>
            <span class="value">' . ($form['family_diabetes'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Hypertension:</span>
            <span class="value">' . ($form['family_hypertension'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Depression:</span>
            <span class="value">' . ($form['family_depression'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Others:</span>
            <span class="value">' . htmlspecialchars($form['family_others']) . '</span>
        </div>
        
        <div class="row">
            <span class="label">Exposure to cigarette/vape smoke at home?</span>
            <span class="value">' . ($form['smoke_exposure'] ? 'Yes' : 'No') . '</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Immunizations Received</div>
        <div class="row">
            <span class="label">MMR:</span>
            <span class="value">' . ($form['mmr_vaccine'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">DPT:</span>
            <span class="value">' . ($form['dpt_vaccine'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">BCG:</span>
            <span class="value">' . ($form['bcg_vaccine'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Chickenpox:</span>
            <span class="value">' . ($form['chickenpox_vaccine'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Hepatitis B:</span>
            <span class="value">' . ($form['hepatitisb_vaccine'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Polio:</span>
            <span class="value">' . ($form['polio_vaccine'] ? 'Yes' : 'No') . '</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">COVID-19 Vaccine Details</div>
        <div class="row">
            <span class="label">First Dose:</span>
            <span class="value">' . ($form['covid_first_dose'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Second Dose:</span>
            <span class="value">' . ($form['covid_second_dose'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Booster 1:</span>
            <span class="value">' . ($form['covid_booster1'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Booster 2:</span>
            <span class="value">' . ($form['covid_booster2'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Bivalent:</span>
            <span class="value">' . ($form['covid_bivalent'] ? 'Yes' : 'No') . '</span>
        </div>
        <div class="row">
            <span class="label">Have you tested positive for COVID-19?</span>
            <span class="value">' . ($form['covid_positive'] ? 'Yes' : 'No') . '</span>
        </div>';

if ($form['covid_positive']) {
    $html .= '
        <div class="row">
            <span class="label">If yes, when:</span>
            <span class="value">' . htmlspecialchars($form['covid_positive_date']) . '</span>
        </div>';
}

$html .= '
    </div>

    <div class="section">
        <div class="section-title">Signatures</div>
        <div style="display: flex; justify-content: space-between;">
            <div>
                <div class="signature">
                    <img class="signature-img" src="' . $form['student_signature'] . '" alt="Student Signature">
                    <div>Student Signature</div>
                </div>
            </div>
            <div>
                <div class="signature">
                    <img class="signature-img" src="' . $form['parent_signature'] . '" alt="Parent/Guardian Signature">
                    <div>Parent/Guardian Signature</div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 20px; text-align: center;">
            <span class="label">Date:</span>
            <span class="value">' . date('Y-m-d') . '</span>
        </div>
    </div>

    <div class="footer">
        <p>This document was generated from the OLSHCO Medical Form System on ' . date('Y-m-d H:i:s') . '</p>
    </div>
</body>
</html>';

// Use a simple HTML to PDF conversion approach
// Since we don't have external libraries, we'll use browser's print capability
echo $html;
?>