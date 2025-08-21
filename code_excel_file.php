<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

$servername = "localhost";
$username = "root";
$password = "";
$database = "registration_db";

// Create database connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to generate a random password
function generateRandomPassword($length = 6) {
    $characters = '1234567890'; // Changed to numeric for consistency
    $password = '';
    $charLength = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[random_int(0, $charLength)];
    }
    return $password;
}

// Function to send password email using PHPMailer
function sendPasswordEmail($email, $firstname, $generatedPassword) {
    $mail = new PHPMailer(true);

    try {
       
        $mail->SMTPDebug = 2; 
        $mail->isSMTP();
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
        error_log("Email sending failed: {$e->getMessage()}");
        return false;
    }
}

if (isset($_POST['save_excel_data'])) {
    $headerRowIndex = (int)$_POST['header_row'];
    $batch = $_POST['batch_no'];
    $file = $_FILES['import_file']['tmp_name'];

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    $headerRowIndexZeroBased = $headerRowIndex - 1;
    $headers = $rows[$headerRowIndexZeroBased];
    $idCol = array_search('ID No', $headers);
    $nameCol = array_search('Name', $headers);
    $emailCol = array_search('E-mail', $headers);
    $deptCol = array_search('Department', $headers);
    $designationCol = array_search('Designation', $headers);

    if ($idCol === false || $nameCol === false || $emailCol === false) {
        die("Column headers not found. Make sure header row contains: ID No, Name, E-mail.");
    }

    $import_success = true;
    $message = "";

    for ($i = $headerRowIndexZeroBased + 1; $i < count($rows); $i++) {
        $row = $rows[$i];

        $student_id = isset($row[$idCol]) ? $conn->real_escape_string(trim($row[$idCol])) : '';
        $firstname = isset($row[$nameCol]) ? $conn->real_escape_string(trim($row[$nameCol])) : '';
        $email = isset($row[$emailCol]) ? $conn->real_escape_string(trim($row[$emailCol])) : '';
        $department = isset($row[$deptCol]) ? $conn->real_escape_string(trim($row[$deptCol])) : '';
        $designation = isset($row[$designationCol]) ? $conn->real_escape_string(trim($row[$designationCol])) : ''; 

        if (!empty($student_id) && !empty($firstname) && !empty($email)) {
            $generatedPassword = generateRandomPassword();
            $hashedPassword    = password_hash($generatedPassword, PASSWORD_DEFAULT);

            $sql_check = "SELECT * FROM users WHERE id = '$student_id'";
            $result_check = $conn->query($sql_check);
            if ($result_check->num_rows > 0) {
                $message .= "User with ID: $student_id already exists.  ";
                $import_success = false;
            } else {
                // Insert user data
                $sql = "INSERT INTO users (id, firstname, email, batch, password, designation, department) 
                        VALUES ('$student_id', '$firstname', '$email', '$batch', '$hashedPassword', '$designation', '$department')"; 
                if ($conn->query($sql) === TRUE) {
                    $emailSent = sendPasswordEmail($email, $firstname, $generatedPassword);
                    if ($emailSent) {
                        $message .= "User with ID: $student_id created and email sent successfully. ";
                    } else {
                        $message .= "User with ID: $student_id created, but email failed to send. ";
                        $import_success = false;
                    }
                } else {
                    $message .= "Error creating user with ID: $student_id: " . $conn->error . " ";
                    $import_success = false;
                }
            }
        } else {
            $message .= "Skipping row for ID: $student_id - Missing required data (ID No, Name, or E-mail). ";
            $import_success = false;
        }
    }
    if($import_success){
         echo "<script>alert('Excel data imported successfully! All users created and emails sent.'); window.location.href='admindash.html';</script>";
    }
    else{
        echo "<script>alert('Excel data imported with some issues. Check details: " . $message . "'); window.location.href='admindash.html';</script>";
    }
   
} else {
    echo "Form not submitted.";
}
$conn->close();
?>
