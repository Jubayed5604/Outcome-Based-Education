<?php
// filepath: d:\Project\htdocs\Project Website\employeer_download.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "registration_db";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set headers to force CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=employeeralumnifeedback.csv');

// Open output stream
$output = fopen('php://output', 'w');

// Write the column headers
fputcsv($output, [
    'Company Name', 'Contact Person', 'Contact Email', 'Contact Phone',
    'Graduate Name', 'Job Title', 'Employment Duration', 'Job Knowledge',
    'Technical Skills', 'Communication Skills', 'Teamwork', 'Problem Solving',
    'Work Ethics', 'Adaptability', 'Leadership', 'Overall Performance',
    'Weaknesses', 'Training Details', 'Hiring Likelihood', 'General Comments', 'Signature Date'
]);

// Fetch data from the database
$sql = "SELECT * FROM employer_feedback";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Write each row to the CSV file
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['company_name'], $row['contact_person'], $row['contact_email'], $row['contact_phone'],
            $row['graduate_name'], $row['job_title'], $row['employment_duration'], $row['job_knowledge'],
            $row['technical_skills'], $row['communication_skills'], $row['teamwork'], $row['problem_solving'],
            $row['work_ethics'], $row['adaptability'], $row['leadership'], $row['overall_performance'],
            $row['weaknesses'], $row['training_details'], $row['hiring_likelihood'], $row['general_comments'], $row['signature_date']
        ]);
    }
} else {
    // If no data is found, write a message
    fputcsv($output, ['No feedback data available.']);
}

// Close the output stream
fclose($output);

// Close the database connection
$conn->close();
?>