<?php
include 'config.php';

// Check if format is specified
if (!isset($_GET['format']) || ($_GET['format'] != 'csv' && $_GET['format'] != 'xlsx')) {
    header("Location: records.php");
    exit();
}

$format = $_GET['format'];

// Build query based on search and filter parameters (same as records.php)
$sql = "SELECT * FROM medical_forms";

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

// Define column headers
$headers = [
    'ID', 'Last Name', 'First Name', 'Middle Name', 'Date of Birth', 'Birthplace',
    'School ID', 'Religion', 'LRN', 'Division', 'Parent/Guardian', 'Telephone No.',
    'Home Address', 'Has Allergies', 'Allergies - Medicine', 'Allergies - Pollens',
    'Allergies - Food', 'Allergies - Insects', 'Allergies - Others',
    'Has Medical Condition', 'Error of Refraction', 'Asthma', 'Seizure',
    'Heart Problem', 'Anemia', 'Bleeding Disorder', 'Hernia', 'Medical - Others',
    'Had Surgery', 'Surgery Details', 'Family - Tuberculosis', 'Family - Cancer',
    'Family - Cancer Type', 'Family - Stroke', 'Family - Diabetes',
    'Family - Hypertension', 'Family - Depression', 'Family - Others',
    'Smoke Exposure', 'MMR Vaccine', 'DPT Vaccine', 'BCG Vaccine',
    'Chickenpox Vaccine', 'Hepatitis B Vaccine', 'Polio Vaccine',
    'COVID - First Dose', 'COVID - Second Dose', 'COVID - Booster 1',
    'COVID - Booster 2', 'COVID - Bivalent', 'COVID Positive',
    'COVID Positive Date', 'Submission Date'
];

// Prepare data
$data = [];
$data[] = $headers;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            $row['id'],
            $row['last_name'],
            $row['first_name'],
            $row['middle_name'],
            $row['date_of_birth'],
            $row['birthplace'],
            $row['school_id'],
            $row['religion'],
            $row['lrn'],
            $row['division'],
            $row['parent_guardian'],
            $row['telephone_no'],
            $row['home_address'],
            $row['allergies_flag'] ? 'Yes' : 'No',
            $row['allergies_medicine'] ? 'Yes' : 'No',
            $row['allergies_pollens'] ? 'Yes' : 'No',
            $row['allergies_food'] ? 'Yes' : 'No',
            $row['allergies_insects'] ? 'Yes' : 'No',
            $row['allergies_others'],
            $row['medical_condition_flag'] ? 'Yes' : 'No',
            $row['error_of_refraction'] ? 'Yes' : 'No',
            $row['asthma'] ? 'Yes' : 'No',
            $row['seizure'] ? 'Yes' : 'No',
            $row['heart_problem'] ? 'Yes' : 'No',
            $row['anemia'] ? 'Yes' : 'No',
            $row['bleeding_disorder'] ? 'Yes' : 'No',
            $row['hernia'] ? 'Yes' : 'No',
            $row['medical_others'],
            $row['surgery_flag'] ? 'Yes' : 'No',
            $row['surgery_details'],
            $row['family_tuberculosis'] ? 'Yes' : 'No',
            $row['family_cancer'] ? 'Yes' : 'No',
            $row['family_cancer_type'],
            $row['family_stroke'] ? 'Yes' : 'No',
            $row['family_diabetes'] ? 'Yes' : 'No',
            $row['family_hypertension'] ? 'Yes' : 'No',
            $row['family_depression'] ? 'Yes' : 'No',
            $row['family_others'],
            $row['smoke_exposure'] ? 'Yes' : 'No',
            $row['mmr_vaccine'] ? 'Yes' : 'No',
            $row['dpt_vaccine'] ? 'Yes' : 'No',
            $row['bcg_vaccine'] ? 'Yes' : 'No',
            $row['chickenpox_vaccine'] ? 'Yes' : 'No',
            $row['hepatitisb_vaccine'] ? 'Yes' : 'No',
            $row['polio_vaccine'] ? 'Yes' : 'No',
            $row['covid_first_dose'] ? 'Yes' : 'No',
            $row['covid_second_dose'] ? 'Yes' : 'No',
            $row['covid_booster1'] ? 'Yes' : 'No',
            $row['covid_booster2'] ? 'Yes' : 'No',
            $row['covid_bivalent'] ? 'Yes' : 'No',
            $row['covid_positive'] ? 'Yes' : 'No',
            $row['covid_positive_date'],
            $row['submission_date']
        ];
    }
}

// Generate filename
$filename = 'olshco_medical_forms_' . date('Y-m-d_H-i-s');

if ($format == 'csv') {
    // CSV Export
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
} else if ($format == 'xlsx') {
    // XLSX Export using PhpSpreadsheet library
    // If PhpSpreadsheet is not installed, we'll create a simple CSV as fallback
    if (file_exists('vendor/autoload.php')) {
        require 'vendor/autoload.php';
        
        try {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Add data to spreadsheet
            $rowIndex = 1;
            foreach ($data as $row) {
                $colIndex = 1;
                foreach ($row as $cell) {
                    $sheet->setCellValueByColumnAndRow($colIndex, $rowIndex, $cell);
                    $colIndex++;
                }
                $rowIndex++;
            }
            
            // Auto-size columns
            foreach (range('A', $sheet->getHighestDataColumn()) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            // Create writer and output file
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
            $writer->save('php://output');
            exit();
        } catch (Exception $e) {
            // Fallback to CSV if any error occurs
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
            
            fclose($output);
            exit();
        }
    } else {
        // Fallback to CSV if PhpSpreadsheet is not installed
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit();
    }
}
?>
