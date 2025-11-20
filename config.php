<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "olshcare_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) !== TRUE) {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($dbname);

// Create medical_forms table if not exists
$sql = "CREATE TABLE IF NOT EXISTS medical_forms (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    date_of_birth DATE NOT NULL,
    birthplace VARCHAR(100),
    school_id VARCHAR(50),
    religion VARCHAR(50),
    lrn VARCHAR(50),
    division VARCHAR(50),
    parent_guardian VARCHAR(100),
    telephone_no VARCHAR(20),
    home_address TEXT,
    allergies_flag BOOLEAN DEFAULT FALSE,
    allergies_medicine BOOLEAN DEFAULT FALSE,
    allergies_pollens BOOLEAN DEFAULT FALSE,
    allergies_food BOOLEAN DEFAULT FALSE,
    allergies_insects BOOLEAN DEFAULT FALSE,
    allergies_others TEXT,
    medical_condition_flag BOOLEAN DEFAULT FALSE,
    error_of_refraction BOOLEAN DEFAULT FALSE,
    asthma BOOLEAN DEFAULT FALSE,
    seizure BOOLEAN DEFAULT FALSE,
    heart_problem BOOLEAN DEFAULT FALSE,
    anemia BOOLEAN DEFAULT FALSE,
    bleeding_disorder BOOLEAN DEFAULT FALSE,
    hernia BOOLEAN DEFAULT FALSE,
    medical_others TEXT,
    surgery_flag BOOLEAN DEFAULT FALSE,
    surgery_details TEXT,
    family_tuberculosis BOOLEAN DEFAULT FALSE,
    family_cancer BOOLEAN DEFAULT FALSE,
    family_cancer_type VARCHAR(100),
    family_stroke BOOLEAN DEFAULT FALSE,
    family_diabetes BOOLEAN DEFAULT FALSE,
    family_hypertension BOOLEAN DEFAULT FALSE,
    family_depression BOOLEAN DEFAULT FALSE,
    family_others TEXT,
    smoke_exposure BOOLEAN DEFAULT FALSE,
    mmr_vaccine BOOLEAN DEFAULT FALSE,
    dpt_vaccine BOOLEAN DEFAULT FALSE,
    bcg_vaccine BOOLEAN DEFAULT FALSE,
    chickenpox_vaccine BOOLEAN DEFAULT FALSE,
    hepatitisb_vaccine BOOLEAN DEFAULT FALSE,
    polio_vaccine BOOLEAN DEFAULT FALSE,
    covid_first_dose BOOLEAN DEFAULT FALSE,
    covid_second_dose BOOLEAN DEFAULT FALSE,
    covid_booster1 BOOLEAN DEFAULT FALSE,
    covid_booster2 BOOLEAN DEFAULT FALSE,
    covid_bivalent BOOLEAN DEFAULT FALSE,
    covid_positive BOOLEAN DEFAULT FALSE,
    covid_positive_date DATE,
    student_signature TEXT,
    parent_signature TEXT,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) !== TRUE) {
    die("Error creating table: " . $conn->error);
}

// Connection will be used in other files
?>