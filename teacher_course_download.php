<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Ensure this is the correct password for your MySQL server
$dbname = "registration_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get filter inputs
$batch = isset($_GET['batch']) ? trim($_GET['batch']) : null;
$course_code = isset($_GET['course_code']) ? trim($_GET['course_code']) : null;
$format = isset($_GET['format']) ? trim($_GET['format']) : 'csv'; // Default to CSV

// Base query
$sql = "SELECT * FROM teacher_course_feedback WHERE 1=1";

// Build conditions
$params = [];
$param_types = "";

if (!empty($batch)) {
    $sql .= " AND batch = ?";
    $params[] = $batch;
    $param_types .= "s";
}

if (!empty($course_code)) {
    $sql .= " AND course_code_title = ?";
    $params[] = $course_code;
    $param_types .= "s";
}

// Prepare statement
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

// Bind params if present
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Define columns
$columns = [
    'teacher_name', 'designation', 'session', 'batch', 'course_code_title',
    'course_content_relevance', 'course_objectives', 'course_alignment', 'teaching_methods',
    'innovative_tools', 'real_world', 'assessment_alignment', 'assessment_fairness', 'feedback',
    'engagement', 'collaboration', 'critical_thinking', 'learning_resources', 'supplementary_materials',
    'course_effectiveness', 'program_objectives', 'student_satisfaction', 'comments', 'signature'
];

// Check format
if ($format === 'csv') {
    $filename = "feedback_data.csv";

    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    // Open output stream
    $output = fopen('php://output', 'w');

    // Write column headers
    fputcsv($output, $columns);

    // Write rows
    while ($row = $result->fetch_assoc()) {
        $output_row = [];
        foreach ($columns as $col) {
            $output_row[] = $row[$col] ?? ''; // Handle missing columns safely
        }
        fputcsv($output, $output_row);
    }

    fclose($output);
    exit();

} elseif ($format === 'pdf') {
    // Include FPDF (ensure the path is correct)
    require_once 'fpdf.php';

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 10); // Bold font for headers

    // Define column widths
    $attributeColumnWidth = 60; // Width for the attribute column
    $dataColumnWidth = 120;     // Width for the data column

    // Table header
    $pdf->Cell($attributeColumnWidth, 10, 'Attribute', 1, 0, 'C'); // Attribute column header (center-aligned)
    $pdf->Cell($dataColumnWidth, 10, 'Data', 1, 1, 'C');           // Data column header (center-aligned)

    $pdf->SetFont('Arial', '', 10); // Regular font for rows

    // Table rows
    while ($row = $result->fetch_assoc()) {
        foreach ($columns as $col) {
            $pdf->Cell($attributeColumnWidth, 10, $col, 1, 0, 'C'); // Attribute name (center-aligned)
            $pdf->Cell($dataColumnWidth, 10, $row[$col] ?? '', 1, 1, 'C'); // Corresponding data (center-aligned)
        }
        $pdf->Ln(); // Line break after each record
    }

    $pdf->Output('feedback_data.pdf', 'D');
    exit();

} else {
    die("Invalid format selected.");
}

$conn->close();
?>
