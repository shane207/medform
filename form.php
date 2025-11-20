<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OLSHCO Medical Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jSignature/2.1.3/jSignature.min.css">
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
        .signature-pad {
            border: 1px solid #ccc;
            border-radius: 3px;
            width: 100%;
            height: 150px;
            background-color: #fff;
        }
        .section-title {
            background-color: #e8f5e9;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #4CAF50;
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
                        <a class="nav-link active" href="form.php">New Form</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="records.php">View Records</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="form-header mb-4">
            <h2>SCHOOL HEALTH EXAMINATION CARD</h2>
            <p>(LEARNER'S MEDICAL FORM)</p>
        </div>

        <form action="save_form.php" method="POST" id="medicalForm">
            <div class="form-container">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="last_name" class="form-label">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                    </div>
                    <div class="col-md-4">
                        <label for="first_name" class="form-label">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                    </div>
                    <div class="col-md-4">
                        <label for="middle_name" class="form-label">Middle Name:</label>
                        <input type="text" class="form-control" id="middle_name" name="middle_name">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="date_of_birth" class="form-label">Date of Birth:</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                    </div>
                    <div class="col-md-6">
                        <label for="birthplace" class="form-label">Birthplace:</label>
                        <input type="text" class="form-control" id="birthplace" name="birthplace">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="school_id" class="form-label">School ID#:</label>
                        <input type="text" class="form-control" id="school_id" name="school_id">
                    </div>
                    <div class="col-md-3">
                        <label for="religion" class="form-label">Religion:</label>
                        <input type="text" class="form-control" id="religion" name="religion">
                    </div>
                    <div class="col-md-3">
                        <label for="lrn" class="form-label">Learner Reference Number (LRN):</label>
                        <input type="text" class="form-control" id="lrn" name="lrn">
                    </div>
                    <div class="col-md-3">
                        <label for="division" class="form-label">Division:</label>
                        <input type="text" class="form-control" id="division" name="division">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="parent_guardian" class="form-label">Parent/Guardian:</label>
                        <input type="text" class="form-control" id="parent_guardian" name="parent_guardian">
                    </div>
                    <div class="col-md-6">
                        <label for="telephone_no" class="form-label">Telephone No.:</label>
                        <input type="text" class="form-control" id="telephone_no" name="telephone_no">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="home_address" class="form-label">Home Address:</label>
                    <textarea class="form-control" id="home_address" name="home_address" rows="3"></textarea>
                </div>
            </div>

            <div class="form-container">
                <h4 class="section-title">Medical History (For Learners)</h4>
                
                <!-- Question 1: Allergies -->
                <div class="mb-4">
                    <div class="mb-3">
                        <label class="form-label">1. Do you have any allergies?</label>
                        <div class="form-check form-check-inline ms-3">
                            <input class="form-check-input" type="radio" name="allergies_flag" id="allergies_yes" value="1">
                            <label class="form-check-label" for="allergies_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="allergies_flag" id="allergies_no" value="0" checked>
                            <label class="form-check-label" for="allergies_no">No</label>
                        </div>
                    </div>
                    
                    <div id="allergies_details" class="ms-4 mb-3" style="display: none;">
                        <label class="form-label">If Yes, please identify below:</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="allergies_medicine" id="allergies_medicine" value="1">
                                    <label class="form-check-label" for="allergies_medicine">Medicine</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="allergies_pollens" id="allergies_pollens" value="1">
                                    <label class="form-check-label" for="allergies_pollens">Pollens</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="allergies_food" id="allergies_food" value="1">
                                    <label class="form-check-label" for="allergies_food">Food</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="allergies_insects" id="allergies_insects" value="1">
                                    <label class="form-check-label" for="allergies_insects">Stinging Insects</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="allergies_others" class="form-label">Others:</label>
                            <input type="text" class="form-control" id="allergies_others" name="allergies_others">
                        </div>
                    </div>
                </div>

                <!-- Question 2: Medical Conditions -->
                <div class="mb-4">
                    <div class="mb-3">
                        <label class="form-label">2. Do you have any ongoing medical condition?</label>
                        <div class="form-check form-check-inline ms-3">
                            <input class="form-check-input" type="radio" name="medical_condition_flag" id="medical_condition_yes" value="1">
                            <label class="form-check-label" for="medical_condition_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="medical_condition_flag" id="medical_condition_no" value="0" checked>
                            <label class="form-check-label" for="medical_condition_no">No</label>
                        </div>
                    </div>
                    
                    <div id="medical_condition_details" class="ms-4 mb-3" style="display: none;">
                        <label class="form-label">If Yes, please identify below:</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="error_of_refraction" id="error_of_refraction" value="1">
                                    <label class="form-check-label" for="error_of_refraction">Error of refraction</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="asthma" id="asthma" value="1">
                                    <label class="form-check-label" for="asthma">Asthma</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="seizure" id="seizure" value="1">
                                    <label class="form-check-label" for="seizure">Seizure</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="heart_problem" id="heart_problem" value="1">
                                    <label class="form-check-label" for="heart_problem">Heart problem</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="anemia" id="anemia" value="1">
                                    <label class="form-check-label" for="anemia">Anemia</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bleeding_disorder" id="bleeding_disorder" value="1">
                                    <label class="form-check-label" for="bleeding_disorder">Bleeding disorder</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="hernia" id="hernia" value="1">
                                    <label class="form-check-label" for="hernia">Hernia (painful bulge in the groin area)</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="medical_others" class="form-label">Others:</label>
                            <input type="text" class="form-control" id="medical_others" name="medical_others">
                        </div>
                    </div>
                </div>

                <!-- Question 3: Surgery/Hospitalization -->
                <div class="mb-4">
                    <div class="mb-3">
                        <label class="form-label">3. Have you ever had surgery/hospitalization?</label>
                        <div class="form-check form-check-inline ms-3">
                            <input class="form-check-input" type="radio" name="surgery_flag" id="surgery_yes" value="1">
                            <label class="form-check-label" for="surgery_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="surgery_flag" id="surgery_no" value="0" checked>
                            <label class="form-check-label" for="surgery_no">No</label>
                        </div>
                    </div>
                    
                    <div id="surgery_details" class="ms-4 mb-3" style="display: none;">
                        <label for="surgery_details_text" class="form-label">If Yes, please identify below:</label>
                        <textarea class="form-control" id="surgery_details_text" name="surgery_details" rows="2"></textarea>
                    </div>
                </div>

                <!-- Question 4: Family Medical History -->
                <div class="mb-4">
                    <label class="form-label">4. Does anyone in your family have the following conditions:</label>
                    <div class="ms-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="family_tuberculosis" id="family_tuberculosis" value="1">
                                    <label class="form-check-label" for="family_tuberculosis">Tuberculosis</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="family_cancer" id="family_cancer" value="1">
                                    <label class="form-check-label" for="family_cancer">Cancer</label>
                                </div>
                                <div class="form-check cancer-type" style="display: none;">
                                    <label for="family_cancer_type" class="form-label">If yes, what kind?</label>
                                    <input type="text" class="form-control" id="family_cancer_type" name="family_cancer_type">
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="family_stroke" id="family_stroke" value="1">
                                    <label class="form-check-label" for="family_stroke">Stroke</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="family_diabetes" id="family_diabetes" value="1">
                                    <label class="form-check-label" for="family_diabetes">Diabetes Mellitus</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="family_hypertension" id="family_hypertension" value="1">
                                    <label class="form-check-label" for="family_hypertension">Hypertension</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="family_depression" id="family_depression" value="1">
                                    <label class="form-check-label" for="family_depression">Depression</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="family_others" class="form-label">Others:</label>
                            <input type="text" class="form-control" id="family_others" name="family_others">
                        </div>
                    </div>
                </div>

                <!-- Question 5: Smoke Exposure -->
                <div class="mb-4">
                    <label class="form-label">5. Exposure to cigarette/vape smoke at home?</label>
                    <div class="form-check form-check-inline ms-3">
                        <input class="form-check-input" type="radio" name="smoke_exposure" id="smoke_yes" value="1">
                        <label class="form-check-label" for="smoke_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="smoke_exposure" id="smoke_no" value="0" checked>
                        <label class="form-check-label" for="smoke_no">No</label>
                    </div>
                </div>

                <!-- Question 6: Immunizations -->
                <div class="mb-4">
                    <label class="form-label">6. Immunizations Received:</label>
                    <div class="ms-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="mmr_vaccine" id="mmr_vaccine" value="1">
                                    <label class="form-check-label" for="mmr_vaccine">MMR</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dpt_vaccine" id="dpt_vaccine" value="1">
                                    <label class="form-check-label" for="dpt_vaccine">DPT</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bcg_vaccine" id="bcg_vaccine" value="1">
                                    <label class="form-check-label" for="bcg_vaccine">BCG</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="chickenpox_vaccine" id="chickenpox_vaccine" value="1">
                                    <label class="form-check-label" for="chickenpox_vaccine">Chicken pox</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="hepatitisb_vaccine" id="hepatitisb_vaccine" value="1">
                                    <label class="form-check-label" for="hepatitisb_vaccine">Hepatitis B</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="polio_vaccine" id="polio_vaccine" value="1">
                                    <label class="form-check-label" for="polio_vaccine">Polio</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question 7: COVID-19 Vaccine -->
                <div class="mb-4">
                    <label class="form-label">7. Covid 19 Vaccine Details:</label>
                    <div class="ms-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="covid_first_dose" id="covid_first_dose" value="1">
                                    <label class="form-check-label" for="covid_first_dose">First Dose</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="covid_second_dose" id="covid_second_dose" value="1">
                                    <label class="form-check-label" for="covid_second_dose">2nd Dose</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="covid_booster1" id="covid_booster1" value="1">
                                    <label class="form-check-label" for="covid_booster1">Booster 1</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="covid_booster2" id="covid_booster2" value="1">
                                    <label class="form-check-label" for="covid_booster2">Booster 2</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="covid_bivalent" id="covid_bivalent" value="1">
                                    <label class="form-check-label" for="covid_bivalent">Bivalent</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question 8: COVID-19 Positive -->
                <div class="mb-4">
                    <div class="mb-3">
                        <label class="form-label">8. Have you tested positive for COVID-19?</label>
                        <div class="form-check form-check-inline ms-3">
                            <input class="form-check-input" type="radio" name="covid_positive" id="covid_positive_yes" value="1">
                            <label class="form-check-label" for="covid_positive_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="covid_positive" id="covid_positive_no" value="0" checked>
                            <label class="form-check-label" for="covid_positive_no">No</label>
                        </div>
                    </div>
                    
                    <div id="covid_positive_details" class="ms-4 mb-3" style="display: none;">
                        <label for="covid_positive_date" class="form-label">If yes, when:</label>
                        <input type="date" class="form-control" id="covid_positive_date" name="covid_positive_date">
                    </div>
                </div>

                <div class="mb-4">
                    <p>I certify that the above information is true and correct.</p>
                </div>

                <!-- Signatures -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Student Signature:</label>
                        <div id="student_signature" class="signature-pad"></div>
                        <input type="hidden" name="student_signature" id="student_signature_data">
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="clear_student_signature">Clear</button>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Parent/Guardian Signature:</label>
                        <div id="parent_signature" class="signature-pad"></div>
                        <input type="hidden" name="parent_signature" id="parent_signature_data">
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="clear_parent_signature">Clear</button>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 offset-md-6">
                        <label for="submission_date" class="form-label">Date:</label>
                        <input type="date" class="form-control" id="submission_date" name="submission_date" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg">Submit Form</button>
                </div>
            </div>
        </form>
    </div>

    <footer class="mt-5 py-3 bg-light text-center">
        <div class="container">
            <p>OLSHCO Medical Form System &copy; <?php echo date('Y'); ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jSignature/2.1.3/jSignature.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize signature pads
            $("#student_signature").jSignature();
            $("#parent_signature").jSignature();
            
            // Clear signature buttons
            $("#clear_student_signature").click(function() {
                $("#student_signature").jSignature("reset");
                $("#student_signature_data").val("");
            });
            
            $("#clear_parent_signature").click(function() {
                $("#parent_signature").jSignature("reset");
                $("#parent_signature_data").val("");
            });
            
            // Toggle sections based on radio button selections
            $('input[name="allergies_flag"]').change(function() {
                if ($(this).val() == "1") {
                    $("#allergies_details").show();
                } else {
                    $("#allergies_details").hide();
                }
            });
            
            $('input[name="medical_condition_flag"]').change(function() {
                if ($(this).val() == "1") {
                    $("#medical_condition_details").show();
                } else {
                    $("#medical_condition_details").hide();
                }
            });
            
            $('input[name="surgery_flag"]').change(function() {
                if ($(this).val() == "1") {
                    $("#surgery_details").show();
                } else {
                    $("#surgery_details").hide();
                }
            });
            
            $('input[name="covid_positive"]').change(function() {
                if ($(this).val() == "1") {
                    $("#covid_positive_details").show();
                } else {
                    $("#covid_positive_details").hide();
                }
            });
            
            // Show cancer type field if cancer is checked
            $("#family_cancer").change(function() {
                if ($(this).is(":checked")) {
                    $(".cancer-type").show();
                } else {
                    $(".cancer-type").hide();
                }
            });
            
            // Form submission
            $("#medicalForm").submit(function() {
                // Capture signatures
                if (!$("#student_signature").jSignature("isEmptyStrict")) {
                    $("#student_signature_data").val($("#student_signature").jSignature("getData"));
                }
                
                if (!$("#parent_signature").jSignature("isEmptyStrict")) {
                    $("#parent_signature_data").val($("#parent_signature").jSignature("getData"));
                }
                
                return true;
            });
        });
    </script>
</body>
</html>