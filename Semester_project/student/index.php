<?php
require_once '../config/init.php';
require_once '../config/Database.php';

check_login();
if ($_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Fetch student details based on user_id or email
$stmt = $db->prepare("SELECT * FROM students WHERE email = (SELECT email FROM users WHERE id = :user_id LIMIT 1)");
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$student_info = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch all courses
$courses_stmt = $db->query("SELECT * FROM courses ORDER BY created_at DESC LIMIT 10");
$courses = $courses_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch timetable
$timetable_stmt = $db->query("SELECT t.*, c.course_code, c.course_name FROM timetable t JOIN courses c ON t.course_id = c.id ORDER BY FIELD(t.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), t.start_time");
$timetable = $timetable_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch attendance
$attendance_records = [];
if ($student_info) {
    $attendance_stmt = $db->prepare("SELECT a.*, c.course_code FROM attendance a JOIN courses c ON a.course_id = c.id WHERE a.student_id = :student_id ORDER BY a.date DESC LIMIT 5");
    $attendance_stmt->execute([':student_id' => $student_info['id']]);
    $attendance_records = $attendance_stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Handle profile picture upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture']) && $student_info) {
    $target_dir = "../assets/uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION));
    $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
    
    if (in_array($file_extension, $allowed_extensions)) {
        $new_filename = "student_" . $student_info['id'] . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $db_filepath = "assets/uploads/" . $new_filename;
            $update_stmt = $db->prepare("UPDATE students SET profile_picture = :pic WHERE id = :id");
            $update_stmt->execute([':pic' => $db_filepath, ':id' => $student_info['id']]);
            flash_message('success', 'Profile picture updated successfully!');
            $student_info['profile_picture'] = $db_filepath;
        } else {
            flash_message('error', 'Failed to move uploaded file.', 'error');
        }
    } else {
        flash_message('error', 'Invalid file type. Only JPG, PNG, and GIF are allowed.', 'error');
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Student Dashboard</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
        </div>
        <div class="hidden sm:block">
            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                Academic Year 2025-2026
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column (Profile & Announcements) -->
        <div class="lg:col-span-1 space-y-8">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6 flex items-center justify-between">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        My Profile
                    </h3>
                    <?php if ($student_info && !empty($student_info['profile_picture'])): ?>
                        <img src="/project/<?php echo htmlspecialchars($student_info['profile_picture']); ?>" class="w-8 h-8 rounded-full object-cover" alt="Avatar">
                    <?php else: ?>
                        <i class="fas fa-user-circle text-gray-400 text-2xl"></i>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <?php flash_message('success'); ?>
                    <?php flash_message('error'); ?>
                    
                    <?php if ($student_info): ?>
                        <div class="flex flex-col items-center mb-6">
                            <div class="relative w-24 h-24 mb-4">
                                <?php if (!empty($student_info['profile_picture'])): ?>
                                    <img src="/project/<?php echo htmlspecialchars($student_info['profile_picture']); ?>" class="w-24 h-24 rounded-full object-cover border-2 border-primary shadow-sm" alt="Profile Picture">
                                <?php else: ?>
                                    <div class="w-24 h-24 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 text-4xl shadow-sm">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <form action="index.php" method="POST" enctype="multipart/form-data" class="flex flex-col items-center w-full max-w-xs">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">Update Picture</label>
                                <div class="flex items-center space-x-2">
                                    <input type="file" name="profile_picture" accept="image/*" required class="block w-full text-xs text-gray-900 border border-gray-300 rounded cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-primary rounded hover:bg-indigo-700 focus:ring-2 focus:outline-none focus:ring-primary">Upload</button>
                                </div>
                            </form>
                        </div>

                        <div class="space-y-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Student ID</p>
                                <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student_info['student_id']); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Program Status</p>
                                <p>
                                    <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        <?php echo htmlspecialchars($student_info['status']); ?>
                                    </span>
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</p>
                                <p class="text-gray-900 dark:text-white"><?php echo htmlspecialchars($student_info['email']); ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-6">
                            <i class="fas fa-id-card text-gray-300 dark:text-gray-600 text-4xl mb-3"></i>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Your profile has not been fully configured by an administrator yet. Please contact the administration office.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Announcements -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-bullhorn text-primary"></i> Announcements
                    </h3>
                </div>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <p class="text-sm font-medium text-primary">Midterm Exam Schedule Released</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Check the portal for your exact dates and room assignments.</p>
                    </li>
                    <li class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <p class="text-sm font-medium text-primary">Library Renovation Notice</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">The main library will be closed this weekend for maintenance.</p>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right Column (Courses & Overview) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow border-t-4 border-primary text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">12</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 uppercase">Credits Earned</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow border-t-4 border-green-500 text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">3.8</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 uppercase">Current GPA</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow border-t-4 border-yellow-500 text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">4</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 uppercase">Active Courses</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow border-t-4 border-red-500 text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">0</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 uppercase">Missing Tasks</p>
                </div>
            </div>

            <!-- Weekly Timetable -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-calendar-alt text-primary"></i> Class Timetable
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Day</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Time</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Course</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Room</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php if(count($timetable) > 0): ?>
                                <?php foreach($timetable as $class): ?>
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($class['day_of_week']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400"><?php echo date('H:i', strtotime($class['start_time'])) . ' - ' . date('H:i', strtotime($class['end_time'])); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <span class="font-semibold text-primary"><?php echo htmlspecialchars($class['course_code']); ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($class['room']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">No classes scheduled.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6 flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-clipboard-check text-primary"></i> Recent Attendance
                    </h3>
                </div>
                <div class="p-0">
                    <?php if (count($attendance_records) > 0): ?>
                        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php foreach ($attendance_records as $record): ?>
                                <li class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                                            <?php echo htmlspecialchars($record['course_code']); ?>
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            <?php echo htmlspecialchars($record['date']); ?>
                                        </p>
                                    </div>
                                    <?php 
                                        $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
                                        if($record['status'] == 'Absent') $statusClass = 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
                                        if($record['status'] == 'Late') $statusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
                                    ?>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($record['status']); ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-center py-6">
                            <p class="text-sm text-gray-500 dark:text-gray-400">No recent attendance records found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Available Courses -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6 flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-book-open text-primary"></i> Course Catalog
                    </h3>
                    <a href="#" class="text-sm text-primary hover:underline">View All</a>
                </div>
                <div class="p-0">
                    <?php if (count($courses) > 0): ?>
                        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php foreach ($courses as $course): ?>
                                <li class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                                            <?php echo htmlspecialchars($course['course_code']); ?> - <?php echo htmlspecialchars($course['course_name']); ?>
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            <?php echo htmlspecialchars($course['credits']); ?> Credits
                                        </p>
                                    </div>
                                    <button class="px-3 py-1 text-xs border border-primary text-primary rounded hover:bg-primary hover:text-white transition">
                                        Details
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-sm text-gray-500 dark:text-gray-400">No courses are currently available in the catalog.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="bg-gradient-to-r from-primary to-indigo-600 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-lg font-semibold mb-2">Need Help?</h3>
                <p class="text-indigo-100 text-sm mb-4">If you are facing any issues with your profile or course registration, reach out to the student support center.</p>
                <button class="bg-white text-primary px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-50 transition shadow">Contact Support</button>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
