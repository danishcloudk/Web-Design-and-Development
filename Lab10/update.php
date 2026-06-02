<?php
include 'db.php';

// Create uploads folder if it doesn't exist
if (!is_dir('uploads')) {
    mkdir('uploads', 0755, true);
}

$id          = (int) $_POST['id'];
$full_name   = mysqli_real_escape_string($conn, $_POST['full_name']);
$father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
$cnic        = mysqli_real_escape_string($conn, $_POST['cnic']);
$email       = mysqli_real_escape_string($conn, $_POST['email']);
$phone       = mysqli_real_escape_string($conn, $_POST['phone']);
$old_photo   = $_POST['old_photo'];
$photo_name  = $old_photo; // keep existing photo by default

// Handle new photo upload
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext     = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $photo_name = uniqid('emp_') . '.' . $ext;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo_name)) {
            // Delete old photo if it exists
            if (!empty($old_photo) && file_exists('uploads/' . $old_photo)) {
                unlink('uploads/' . $old_photo);
            }
        }
    }
}

$query = "UPDATE employees SET
          full_name   = '$full_name',
          father_name = '$father_name',
          cnic        = '$cnic',
          email       = '$email',
          phone       = '$phone',
          photo       = '$photo_name'
          WHERE id = $id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php?msg=updated");
} else {
    header("Location: index.php?error=" . urlencode("Record Update Failed: " . mysqli_error($conn)));
}
?>
