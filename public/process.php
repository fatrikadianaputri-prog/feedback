<?php
include "../config/database.php";

// pastikan semua field ada agar tidak muncul undefined index
$name         = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : "";
$email        = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : "";
$password_raw = isset($_POST['password']) ? $_POST['password'] : "";
$hobby        = isset($_POST['hobby']) ? $conn->real_escape_string($_POST['hobby']) : "";
$comments     = isset($_POST['comments']) ? $conn->real_escape_string($_POST['comments']) : "";
$location     = isset($_POST['location']) ? $conn->real_escape_string($_POST['location']) : "";
$satisfaction = isset($_POST['satisfaction']) ? $conn->real_escape_string($_POST['satisfaction']) : "";
$emotions     = isset($_POST['emotions']) ? $_POST['emotions'] : [];

$password = password_hash($password_raw, PASSWORD_BCRYPT);

// upload foto
$photoName = null;
if (!empty($_FILES['photo']['name'])) {
    $photoName = time() . "_" . basename($_FILES['photo']['name']);
    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photoName);
}

// =============================
// INSERT ke tabel users
// =============================
$sql = "INSERT INTO users (name, email, password, hobby)
        VALUES ('$name', '$email', '$password', '$hobby')";




$user_id = mysqli_insert_id($conn);

// =============================
// INSERT ke tabel feedbacks
// =============================
$sql = "INSERT INTO feedbacks (user_id, satisfaction, comments, photo, location)
        VALUES ('$user_id', '$satisfaction', '$comments', '$photoName', '$location')";

mysqli_error($conn);


$feedback_id = mysqli_insert_id($conn);

// =============================
// INSERT ke tabel feedback_emotions
// =============================
foreach ($emotions as $emotion_id) {
    $sql = "INSERT INTO feedback_emotions (feedback_id, emotion_id)
            VALUES ('$feedback_id', '$emotion_id')";
    mysqli_query($conn, $sql);
}

echo "Feedback berhasil dikirim!";
?>
