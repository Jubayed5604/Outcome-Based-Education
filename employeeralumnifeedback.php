<?php
require('fpdf.php'); // Include the FPDF library

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "registration_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function sanitize($data, $conn) {
        return $conn->real_escape_string(trim($data));
    }
    $company_name = sanitize($_POST['company_name'], $conn);
    $contact_person = sanitize($_POST['contact_person'], $conn);
    $contact_email = sanitize($_POST['contact_email'], $conn);
    $contact_phone = sanitize($_POST['contact_phone'], $conn);
    $graduate_name = sanitize($_POST['graduate_name'], $conn);
    $job_title = sanitize($_POST['job_title'], $conn);
    $employment_duration = sanitize($_POST['employment_duration'], $conn);
    $job_knowledge = sanitize($_POST['job_knowledge'], $conn);
    $technical_skills = sanitize($_POST['technical_skills'], $conn);
    $communication_skills = sanitize($_POST['communication_skills'], $conn);
    $teamwork = sanitize($_POST['teamwork'], $conn);
    $problem_solving = sanitize($_POST['problem_solving'], $conn);
    $work_ethics = sanitize($_POST['work_ethics'], $conn);
    $adaptability = sanitize($_POST['adaptability'], $conn);
    $leadership = sanitize($_POST['leadership'], $conn);
    $overall_performance = sanitize($_POST['overall_performance'], $conn);
    $weaknesses = sanitize($_POST['weaknesses'], $conn);
    $training_details = sanitize($_POST['training_details'], $conn);
    $hiring_likelihood = sanitize($_POST['hiring_likelihood'], $conn);
    $general_comments = sanitize($_POST['general_comments'], $conn);
    $signature_date = sanitize($_POST['signature_date'], $conn);


    $insertSQL = "INSERT INTO employer_feedback (
        company_name, contact_person, contact_email, contact_phone,
        graduate_name, job_title, employment_duration, job_knowledge,
        technical_skills, communication_skills, teamwork, problem_solving,
        work_ethics, adaptability, leadership, overall_performance,
        weaknesses, training_details, hiring_likelihood, general_comments, signature_date
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insertSQL);
    $stmt->bind_param(
        "sssssssssssssssssssss",
        $company_name, $contact_person, $contact_email, $contact_phone,
        $graduate_name, $job_title, $employment_duration, $job_knowledge,
        $technical_skills, $communication_skills, $teamwork, $problem_solving,
        $work_ethics, $adaptability, $leadership, $overall_performance,
        $weaknesses, $training_details, $hiring_likelihood, $general_comments, $signature_date
    );

    if ($stmt->execute()) {
        echo "<script>alert('Feedback submitted successfully!'); window.location.href='employeeralumnifeedback.html';</script>";
    } else {
        echo "Error saving feedback: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
