<?php
include "db.php";

if (isset($_POST['submit'])) {
    $course_code = $_POST['course_code'];
    $course_title = $_POST['course_title'];
    $credit_hour = $_POST['credit_hour'];
    $contact_hour = $_POST['contact_hour'];
    $department = $_POST['department'];

    $sql = "INSERT INTO courses(course_code, course_title, credit_hour, contact_hour, department)
            VALUES('$course_code','$course_title','$credit_hour','$contact_hour','$department')";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab Exam</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Course Registration</h2>

    <form method="POST" onsubmit="return validateForm()">

        <input type="text" id="course_code" name="course_code" placeholder="Course Code">

        <input type="text" id="course_title" name="course_title" placeholder="Course Title">

        <input type="number" id="credit_hour" name="credit_hour" placeholder="Credit Hour">

        <input type="number" id="contact_hour" name="contact_hour" placeholder="Contact Hour">

        <input type="text" id="department" name="department" placeholder="Department">

        <button type="submit" name="submit">Register Course</button>
    </form>

    <h3>Registered Courses</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Course Code</th>
            <th>Title</th>
            <th>Credit Hour</th>
            <th>Contact Hour</th>
            <th>Department</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM courses");

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['course_code']}</td>
                <td>{$row['course_title']}</td>
                <td>{$row['credit_hour']}</td>
                <td>{$row['contact_hour']}</td>
                <td>{$row['department']}</td>
            </tr>";
        }
        ?>
    </table>

</div>

<script src="script.js"></script>

</body>
</html>