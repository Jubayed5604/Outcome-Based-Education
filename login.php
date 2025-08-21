<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "registration_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id']; 
$passwordInput = $_POST['password'];

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Directly compare the input password with the stored password
    if ($passwordInput === $row['password']) {
        $_SESSION['id'] = $id;
        $designation = $row['designation'];
        switch ($designation) {
            case 'Admin':
                header("Location: admindash.html");
                break;
            case 'Teacher':
                header("Location: teacherdash.html");
                break;
            case 'Student':
                header("Location: studentdash.html");
                break;
            case 'Alumni':
                header("Location: alumnidash.html");
                break;
            default:
                header("Location: index.html");
        }
        exit();
    } else {
        echo "<script>alert('Incorrect password!'); window.location.href='login.html';</script>";
    }
} else {
    echo "<script>alert('User ID not found!'); window.location.href='login.html';</script>";
}

$conn->close();
?>
