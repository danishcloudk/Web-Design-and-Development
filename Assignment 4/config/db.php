<?php
$db_file = __DIR__ . '/../database.sqlite';
$is_new = !file_exists($db_file);

try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    if ($is_new) {
        $schema = file_get_contents(__DIR__ . '/../database.sql');
        $pdo->exec($schema);
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
