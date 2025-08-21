<?php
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

// Check if form data is received
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic info (strings) — note: match input 'name' exactly from HTML
    $teacher_name = $_POST['teacherName'] ?? '';  // from HTML: teacherName
    $designation = $_POST['designation'] ?? '';
    $session = $_POST['session'] ?? '';
    $batch = $_POST['batch'] ?? '';
    $course_code_title = $_POST['course'] ?? '';  // from HTML: course

    // Ratings (integers)
    $course_content_relevance = (int) ($_POST['course_content_relevance'] ?? 0);
    $course_objectives = (int) ($_POST['course_objectives'] ?? 0);
    $course_alignment = (int) ($_POST['course_alignment'] ?? 0);
    $teaching_methods = (int) ($_POST['teaching_methods'] ?? 0);
    $innovative_tools = (int) ($_POST['innovative_tools'] ?? 0);
    $real_world = (int) ($_POST['real_world'] ?? 0);
    $assessment_alignment = (int) ($_POST['assessment_alignment'] ?? 0);
    $assessment_fairness = (int) ($_POST['assessment_fairness'] ?? 0);
    $feedback = (int) ($_POST['feedback'] ?? 0);
    $engagement = (int) ($_POST['engagement'] ?? 0);
    $collaboration = (int) ($_POST['collaboration'] ?? 0);
    $critical_thinking = (int) ($_POST['critical_thinking'] ?? 0);
    $learning_resources = (int) ($_POST['learning_resources'] ?? 0);
    $supplementary_materials = (int) ($_POST['supplementary_materials'] ?? 0);
    $course_effectiveness = (int) ($_POST['course_effectiveness'] ?? 0);
    $program_objectives = (int) ($_POST['program_objectives'] ?? 0);
    $student_satisfaction = (int) ($_POST['student_satisfaction'] ?? 0);

    // Additional comments and signature (strings)
    $comments = $_POST['comments'] ?? '';
    $signature = $_POST['signature'] ?? '';

    // Prepare the SQL statement with placeholders (24 columns)
    $sql = "INSERT INTO teacher_course_feedback 
        (teacher_name, designation, session, batch, course_code_title, 
        course_content_relevance, course_objectives, course_alignment, 
        teaching_methods, innovative_tools, real_world, 
        assessment_alignment, assessment_fairness, feedback, 
        engagement, collaboration, critical_thinking, 
        learning_resources, supplementary_materials, course_effectiveness, 
        program_objectives, student_satisfaction, comments, signature) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare statement
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error preparing the statement: " . $conn->error);
    }

    // Bind the parameters:
    // 5 strings (s) + 17 integers (i) + 2 strings (s) = "sssssiiiiiiiiiiiiiiiiiiss"
    $stmt->bind_param(
        "sssssiiiiiiiiiiiiiiiiiss",
        $teacher_name, $designation, $session, $batch, $course_code_title, 
        $course_content_relevance, $course_objectives, $course_alignment, 
        $teaching_methods, $innovative_tools, $real_world, 
        $assessment_alignment, $assessment_fairness, $feedback, 
        $engagement, $collaboration, $critical_thinking, 
        $learning_resources, $supplementary_materials, $course_effectiveness, 
        $program_objectives, $student_satisfaction, $comments, $signature
    );

    // Execute the statement
    if ($stmt->execute()) {
        echo "Data inserted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
