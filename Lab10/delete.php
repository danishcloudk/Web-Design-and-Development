<?php
include 'db.php';

$id = (int) $_GET['id'];

// First get the photo filename so we can delete it
$result = mysqli_query($conn, "SELECT photo FROM employees WHERE id = $id");
$row    = mysqli_fetch_assoc($result);

$query = "DELETE FROM employees WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Delete photo file from server if it exists
    if (!empty($row['photo']) && file_exists('uploads/' . $row['photo'])) {
        unlink('uploads/' . $row['photo']);
    }
    header("Location: index.php?msg=deleted");
} else {
    header("Location: index.php?error=" . urlencode("Record Deletion Failed: " . mysqli_error($conn)));
}
?>
