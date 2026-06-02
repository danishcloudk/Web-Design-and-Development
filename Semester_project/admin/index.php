<?php
require_once '../config/init.php';
require_once '../config/Database.php';

check_login();
check_admin();

$database = new Database();
$db = $database->getConnection();

// Get counts for analytics
$student_count_stmt = $db->query("SELECT COUNT(*) FROM students");
$total_students = $student_count_stmt->fetchColumn();

$active_student_count_stmt = $db->query("SELECT COUNT(*) FROM students WHERE status = 'Active'");
$active_students = $active_student_count_stmt->fetchColumn();

$course_count_stmt = $db->query("SELECT COUNT(*) FROM courses");
$total_courses = $course_count_stmt->fetchColumn();
?>

<?php include '../includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard Overview</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Welcome to the administration panel.</p>
    </div>

    <!-- Analytics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-primary">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 dark:bg-indigo-900 text-primary">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <div class="ml-5">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Students</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $total_students; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900 text-green-500">
                    <i class="fas fa-user-check fa-2x"></i>
                </div>
                <div class="ml-5">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Active Students</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $active_students; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 dark:bg-yellow-900 text-yellow-500">
                    <i class="fas fa-book fa-2x"></i>
                </div>
                <div class="ml-5">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Courses</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-white"><?php echo $total_courses; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Quick Actions</h2>
        <div class="flex gap-4">
            <a href="/project/admin/student_add.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <i class="fas fa-plus mr-2"></i> Add New Student
            </a>
            <a href="/project/admin/students.php" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                View All Students
            </a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
