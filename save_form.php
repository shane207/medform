<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic information
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $middle_name = isset($_POST['middle_name']) ? $conn->real_escape_string($_POST['middle_name']) : '';
    $date_of_birth = $conn->real_escape_string($_POST['date_of_birth']);
    $birthplace = isset($_POST['birthplace']) ? $conn->real_escape_string($_POST['birthplace']) : '';
    $school_id = isset($_POST['school_id']) ? $conn->real_escape_string($_POST['school_id']) : '';
    $religion = isset($_POST['religion']) ? $conn->real_escape_string($_POST['religion']) : '';
    $lrn = isset($_POST['lrn']) ? $conn->real_escape_string($_POST['lrn']) : '';
    $division = isset($_POST['division']) ? $conn->real_escape_string($_POST['division']) : '';
    $parent_guardian = isset($_POST['parent_guardian']) ? $conn->real_escape_string($_POST['parent_guardian']) : '';
    $telephone_no = isset($_POST['telephone_no']) ? $conn->real_escape_string($_POST['telephone_no']) : '';
    $home_address = isset($_POST['home_address']) ? $conn->real_escape_string($_POST['home_address']) : '';
    
    // Allergies
    $allergies_flag = isset($_POST['allergies_flag']) ? (int)$_POST['allergies_flag'] : 0;
    $allergies_medicine = isset($_POST['allergies_medicine']) ? 1 : 0;
    $allergies_pollens = isset($_POST['allergies_pollens']) ? 1 : 0;
    $allergies_food = isset($_POST['allergies_food']) ? 1 : 0;
    $allergies_insects = isset($_POST['allergies_insects']) ? 1 : 0;
    $allergies_others = isset($_POST['allergies_others']) ? $conn->real_escape_string($_POST['allergies_others']) : '';
    
    // Medical conditions
    $medical_condition_flag = isset($_POST['medical_condition_flag']) ? (int)$_POST['medical_condition_flag'] : 0;
    $error_of_refraction = isset($_POST['error_of_refraction']) ? 1 : 0;
    $asthma = isset($_POST['asthma']) ? 1 : 0;
    $seizure = isset($_POST['seizure']) ? 1 : 0;
    $heart_problem = isset($_POST['heart_problem']) ? 1 : 0;
    $anemia = isset($_POST['anemia']) ? 1 : 0;
    $bleeding_disorder = isset($_POST['bleeding_disorder']) ? 1 : 0;
    $hernia = isset($_POST['hernia']) ? 1 : 0;
    $medical_others = isset($_POST['medical_others']) ? $conn->real_escape_string($_POST['medical_others']) : '';
    
    // Surgery
    $surgery_flag = isset($_POST['surgery_flag']) ? (int)$_POST['surgery_flag'] : 0;
    $surgery_details = isset($_POST['surgery_details']) ? $conn->real_escape_string($_POST['surgery_details']) : '';
    
    // Family medical history
    $family_tuberculosis = isset($_POST['family_tuberculosis']) ? 1 : 0;
    $family_cancer = isset($_POST['family_cancer']) ? 1 : 0;
    $family_cancer_type = isset($_POST['family_cancer_type']) ? $conn->real_escape_string($_POST['family_cancer_type']) : '';
    $family_stroke = isset($_POST['family_stroke']) ? 1 : 0;
    $family_diabetes = isset($_POST['family_diabetes']) ? 1 : 0;
    $family_hypertension = isset($_POST['family_hypertension']) ? 1 : 0;
    $family_depression = isset($_POST['family_depression']) ? 1 : 0;
    $family_others = isset($_POST['family_others']) ? $conn->real_escape_string($_POST['family_others']) : '';
    
    // Smoke exposure
    $smoke_exposure = isset($_POST['smoke_exposure']) ? (int)$_POST['smoke_exposure'] : 0;
    
    // Immunizations
    $mmr_vaccine = isset($_POST['mmr_vaccine']) ? 1 : 0;
    $dpt_vaccine = isset($_POST['dpt_vaccine']) ? 1 : 0;
    $bcg_vaccine = isset($_POST['bcg_vaccine']) ? 1 : 0;
    $chickenpox_vaccine = isset($_POST['chickenpox_vaccine']) ? 1 : 0;
    $hepatitisb_vaccine = isset($_POST['hepatitisb_vaccine']) ? 1 : 0;
    $polio_vaccine = isset($_POST['polio_vaccine']) ? 1 : 0;
    
    // COVID-19
    $covid_first_dose = isset($_POST['covid_first_dose']) ? 1 : 0;
    $covid_second_dose = isset($_POST['covid_second_dose']) ? 1 : 0;
    $covid_booster1 = isset($_POST['covid_booster1']) ? 1 : 0;
    $covid_booster2 = isset($_POST['covid_booster2']) ? 1 : 0;
    $covid_bivalent = isset($_POST['covid_bivalent']) ? 1 : 0;
    $covid_positive = isset($_POST['covid_positive']) ? (int)$_POST['covid_positive'] : 0;
    $covid_positive_date = isset($_POST['covid_positive_date']) && !empty($_POST['covid_positive_date']) ? $conn->real_escape_string($_POST['covid_positive_date']) : NULL;
    
    // Signatures
    $student_signature = isset($_POST['student_signature']) ? $conn->real_escape_string($_POST['student_signature']) : '';
    $parent_signature = isset($_POST['parent_signature']) ? $conn->real_escape_string($_POST['parent_signature']) : '';
    
    // Insert data into database
    $sql = "INSERT INTO medical_forms (
        last_name, first_name, middle_name, date_of_birth, birthplace, school_id, religion, lrn, division,
        parent_guardian, telephone_no, home_address, allergies_flag, allergies_medicine, allergies_pollens,
        allergies_food, allergies_insects, allergies_others, medical_condition_flag, error_of_refraction,
        asthma, seizure, heart_problem, anemia, bleeding_disorder, hernia, medical_others, surgery_flag,
        surgery_details, family_tuberculosis, family_cancer, family_cancer_type, family_stroke, family_diabetes,
        family_hypertension, family_depression, family_others, smoke_exposure, mmr_vaccine, dpt_vaccine,
        bcg_vaccine, chickenpox_vaccine, hepatitisb_vaccine, polio_vaccine, covid_first_dose, covid_second_dose,
        covid_booster1, covid_booster2, covid_bivalent, covid_positive, covid_positive_date, student_signature,
        parent_signature
    ) VALUES (
        '$last_name', '$first_name', '$middle_name', '$date_of_birth', '$birthplace', '$school_id', '$religion',
        '$lrn', '$division', '$parent_guardian', '$telephone_no', '$home_address', $allergies_flag, $allergies_medicine,
        $allergies_pollens, $allergies_food, $allergies_insects, '$allergies_others', $medical_condition_flag,
        $error_of_refraction, $asthma, $seizure, $heart_problem, $anemia, $bleeding_disorder, $hernia,
        '$medical_others', $surgery_flag, '$surgery_details', $family_tuberculosis, $family_cancer, '$family_cancer_type',
        $family_stroke, $family_diabetes, $family_hypertension, $family_depression, '$family_others', $smoke_exposure,
        $mmr_vaccine, $dpt_vaccine, $bcg_vaccine, $chickenpox_vaccine, $hepatitisb_vaccine, $polio_vaccine,
        $covid_first_dose, $covid_second_dose, $covid_booster1, $covid_booster2, $covid_bivalent, $covid_positive,
        " . ($covid_positive_date ? "'$covid_positive_date'" : "NULL") . ", '$student_signature', '$parent_signature'
    )";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        header("Location: view_form.php?id=$last_id&success=1");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    header("Location: form.php");
    exit();
}

$conn->close();
?>