<?php
require_once '../config/init.php';
require_once '../config/Database.php';

check_login();
check_admin();

$database = new Database();
$db = $database->getConnection();

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = sanitize($_POST['student_id']);
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $dob = sanitize($_POST['dob']);
    $gender = sanitize($_POST['gender']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $enrollment_date = sanitize($_POST['enrollment_date']);
    $status = sanitize($_POST['status']);

    // Check if student_id or email already exists for another student
    $check_stmt = $db->prepare("SELECT id FROM students WHERE (student_id = :student_id OR email = :email) AND id != :id");
    $check_stmt->execute([':student_id' => $student_id, ':email' => $email, ':id' => $id]);
    
    if ($check_stmt->rowCount() > 0) {
        $error = "Student ID or Email already exists for another student.";
    } else {
        $query = "UPDATE students SET 
                  student_id = :student_id, 
                  first_name = :first_name, 
                  last_name = :last_name, 
                  dob = :dob, 
                  gender = :gender, 
                  email = :email, 
                  phone = :phone, 
                  address = :address, 
                  enrollment_date = :enrollment_date, 
                  status = :status 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        
        $params = [
            ':student_id' => $student_id,
            ':first_name' => $first_name,
            ':last_name' => $last_name,
            ':dob' => $dob,
            ':gender' => $gender,
            ':email' => $email,
            ':phone' => $phone,
            ':address' => $address,
            ':enrollment_date' => $enrollment_date,
            ':status' => $status,
            ':id' => $id
        ];

        if ($stmt->execute($params)) {
            flash_message('success', 'Student updated successfully.');
            header("Location: students.php");
            exit();
        } else {
            $error = "Failed to update student. Please try again.";
        }
    }
}

// Fetch current student data
$stmt = $db->prepare("SELECT * FROM students WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header("Location: students.php");
    exit();
}

$student = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<?php include '../includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:text-3xl sm:truncate">
                Edit Student: <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
            </h2>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <a href="students.php" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Back to Students
            </a>
        </div>
    </div>

    <?php if(isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $error; ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6">
        <form action="student_edit.php?id=<?php echo $id; ?>" method="POST" id="editStudentForm" onsubmit="return validateForm('editStudentForm')">
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Student ID</label>
                    <div class="mt-1">
                        <input type="text" name="student_id" id="student_id" required value="<?php echo htmlspecialchars($student['student_id']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email Address</label>
                    <div class="mt-1">
                        <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($student['email']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">First Name</label>
                    <div class="mt-1">
                        <input type="text" name="first_name" id="first_name" required value="<?php echo htmlspecialchars($student['first_name']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Last Name</label>
                    <div class="mt-1">
                        <input type="text" name="last_name" id="last_name" required value="<?php echo htmlspecialchars($student['last_name']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="dob" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date of Birth</label>
                    <div class="mt-1">
                        <input type="date" name="dob" id="dob" required value="<?php echo htmlspecialchars($student['dob']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gender</label>
                    <div class="mt-1">
                        <select id="gender" name="gender" required class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                            <option value="Male" <?php echo $student['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo $student['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo $student['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                    <div class="mt-1">
                        <input type="text" name="phone" id="phone" required value="<?php echo htmlspecialchars($student['phone']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                    <div class="mt-1">
                        <textarea id="address" name="address" rows="3" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2"><?php echo htmlspecialchars($student['address']); ?></textarea>
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="enrollment_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Enrollment Date</label>
                    <div class="mt-1">
                        <input type="date" name="enrollment_date" id="enrollment_date" required value="<?php echo htmlspecialchars($student['enrollment_date']); ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <div class="mt-1">
                        <select id="status" name="status" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md px-3 py-2 border">
                            <option value="Active" <?php echo $student['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo $student['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="Graduated" <?php echo $student['status'] == 'Graduated' ? 'selected' : ''; ?>>Graduated</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-5 mt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button type="button" onclick="window.location.href='students.php'" class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Cancel
                </button>
                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Update Student
                </button>
            </div>
        </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
