<?php
session_start();

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /project/login.php");
        exit();
    }
}

function check_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: /project/login.php");
        exit();
    }
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function flash_message($name, $message = '', $type = 'success') {
    if (!empty($message)) {
        $_SESSION[$name] = ['message' => $message, 'type' => $type];
    } elseif (isset($_SESSION[$name])) {
        $msg = $_SESSION[$name]['message'];
        $type = $_SESSION[$name]['type'];
        
        $color = $type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
        
        echo "<div class='border px-4 py-3 rounded relative mb-4 {$color}' role='alert'>
                <span class='block sm:inline'>{$msg}</span>
              </div>";
        unset($_SESSION[$name]);
    }
}
?>
