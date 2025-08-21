<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

$servername = "localhost";
$username = "root";
$password = "";
$database = "registration_db";


$conn = new mysqli($servername, $username, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function generateRandomPassword($length = 6) {
    $characters = '1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $password = '';
    $charLength = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[random_int(0, $charLength)];
    }
    return $password;
}


function sendPasswordEmail($email, $firstname, $generatedPassword) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 2; 
        $mail->isSMTP();
        // Enable detailed debug output
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'obe0015@gmail.com'; 
        $mail->Password   = 'sontqonlznvgbzes'; 
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        $mail->setFrom('obe0015@gmail.com', 'BAUET Registration');
        $mail->addAddress($email, $firstname);

        
        $mail->isHTML(true);
        $mail->Subject = 'Your BAUET Account Password';
        $mail->Body    = "Dear <b>$firstname</b>,<br><br>Your account has been created.<br>Your password is: <b>$generatedPassword</b><br><br>Please log in and change it soon.<br><br>Thanks,<br>BAUET";
        $mail->AltBody = "Dear $firstname, Your account has been created. Your password is: $generatedPassword. Please log in and change it soon. Thanks, BAUET";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email error: " . $mail->ErrorInfo);
        return false;
    }
}

// Collect form data
$firstname   = $_POST['firstname'];
$student_id  = $_POST['id'];
$batch       = $_POST['batch'];
$department  = $_POST['department'];
$designation = $_POST['designation'];
$email       = $_POST['email'];


$allowedDesignations = ['Student', 'Teacher', 'Alumni', 'Admin'];
if (!in_array($designation, $allowedDesignations)) {
    die("Invalid designation: " . htmlspecialchars($designation));
}

$generatedPassword = generateRandomPassword(); // Generate the password

$sql = "INSERT INTO users (firstname, id, batch, department, designation, email, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $firstname, $student_id, $batch, $department, $designation, $email, $generatedPassword);

if ($stmt->execute()) {
    if (sendPasswordEmail($email, $firstname, $generatedPassword)) {
        echo "<script>alert('Registration successful! Password sent to your email.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Registration successful, but email failed to send.'); window.location.href='login.html';</script>";
    }
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
