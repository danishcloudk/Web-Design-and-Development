<?php
include 'db.php';

// Create uploads folder if it doesn't exist
if (!is_dir('uploads')) {
    mkdir('uploads', 0755, true);
}

$full_name   = mysqli_real_escape_string($conn, $_POST['full_name']);
$father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
$cnic        = mysqli_real_escape_string($conn, $_POST['cnic']);
$email       = mysqli_real_escape_string($conn, $_POST['email']);
$phone       = mysqli_real_escape_string($conn, $_POST['phone']);
$photo_name  = '';

// Handle photo upload
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext     = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $photo_name = uniqid('emp_') . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo_name);
    }
}

$query = "INSERT INTO employees (full_name, father_name, cnic, email, phone, photo)
          VALUES ('$full_name', '$father_name', '$cnic', '$email', '$phone', '$photo_name')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php?msg=added");
} else {
    header("Location: index.php?error=" . urlencode("Data Insertion Failed: " . mysqli_error($conn)));
}
?>
