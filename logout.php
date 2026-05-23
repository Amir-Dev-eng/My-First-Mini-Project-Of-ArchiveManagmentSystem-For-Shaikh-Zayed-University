<?php
session_start();
include 'connection.php'; // ستا DB connection

// ------------------------
// 1. بیک اپ فولډر جوړول
$backupDir = __DIR__ . '/dbbackup/';
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// ------------------------
// 2. بیک اپ فایل نوم (مثلاً: backup-2025-08-26.sql)
$date = date('Y-m-d_H-i-s');
$backupFile = $backupDir . "backup-$date.sql";

// ------------------------
// 3. MySQL بیک اپ کمانډ
$dbHost = 'localhost';
$dbUser = 'root';       // خپل DB username
$dbPass = '';           // خپل DB password
$dbName = 'archive_system';   // خپل DB نوم

// XAMPP کې د mysqldump بشپړ مسیر
$mysqldump = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';

// د بیک اپ کمانډ
$command = "\"$mysqldump\" --user=$dbUser --password=$dbPass --host=$dbHost $dbName > \"$backupFile\"";

// اجرا کول
exec($command, $output, $return_var);

if($return_var !== 0){
    echo "د بیک اپ پر مهال ستونزه رامنځته شوه!";
} else {
    echo "بیک اپ په بریالیتوب سره جوړ شو: $backupFile";
}

// ------------------------
// 4. logout او session ختمول
session_unset();
session_destroy();
header("Location: index.php");
exit;
?>