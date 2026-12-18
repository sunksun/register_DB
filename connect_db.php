<?php
/**
 * ไฟล์เชื่อมต่อฐานข้อมูล
 * Database Connection File
 */

// ตั้งค่าฐานข้อมูล
define('DB_HOST', 'localhost');      // ที่อยู่ของเซิร์ฟเวอร์
define('DB_USER', 'root');           // ชื่อผู้ใช้ฐานข้อมูล
define('DB_PASS', '');               // รหัสผ่านฐานข้อมูล
define('DB_NAME', 'student_db');     // ชื่อฐานข้อมูล
define('DB_CHARSET', 'utf8mb4');     // ชุดอักขระ

// ตั้งค่า Timezone
date_default_timezone_set('Asia/Bangkok');

// ตั้งค่า error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// สร้างการเชื่อมต่อ
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ: ' . $conn->connect_error
    ]);
    exit;
}

// ตั้งค่า charset เป็น utf8mb4 เพื่อรองรับภาษาไทย
if (!$conn->set_charset(DB_CHARSET)) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'ตั้งค่า charset ไม่สำเร็จ'
    ]);
    exit;
}

// ตั้งค่า SQL mode (ไม่บังคับ แต่แนะนำสำหรับความเข้ากันได้)
$conn->query("SET sql_mode = ''");

?>
