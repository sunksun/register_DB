<?php
/**
 * ไฟล์บันทึกข้อมูลการสมัครสมาชิก
 * Save Student Registration Data
 */

// ตั้งค่า error reporting ให้ไม่แสดง error จริง แต่เก็บไว้ใช้งาน
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// ตั้งค่า Content-Type เป็น JSON ก่อนใช้ header อื่นๆ
header('Content-Type: application/json; charset=utf-8');

// ตั้งค่าฐานข้อมูล
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_db');
define('DB_CHARSET', 'utf8mb4');

// ตั้งค่า Timezone
date_default_timezone_set('Asia/Bangkok');

// ตรวจสอบ Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'วิธี request ไม่ถูกต้อง'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ฟังก์ชันตรวจสอบและทำความสะอาดข้อมูล
function sanitizeInput($data) {
    return trim(stripslashes(htmlspecialchars($data)));
}

// สร้างการเชื่อมต่อฐานข้อมูล
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ: ' . $conn->connect_error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ตั้งค่า charset
if (!$conn->set_charset(DB_CHARSET)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'ตั้งค่า charset ไม่สำเร็จ'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// รับข้อมูลจากฟอร์ม
$student_id = isset($_POST['student_id']) ? sanitizeInput($_POST['student_id']) : '';
$national_id = isset($_POST['national_id']) ? sanitizeInput($_POST['national_id']) : '';
$name_thai = isset($_POST['name_thai']) ? sanitizeInput($_POST['name_thai']) : '';
$name_eng = isset($_POST['name_eng']) ? sanitizeInput($_POST['name_eng']) : '';
$faculty = isset($_POST['faculty']) ? sanitizeInput($_POST['faculty']) : '';
$center = isset($_POST['center']) ? sanitizeInput($_POST['center']) : '';
$major = isset($_POST['major']) ? sanitizeInput($_POST['major']) : '';
$minor = isset($_POST['minor']) ? sanitizeInput($_POST['minor']) : '';
$education_level = isset($_POST['education_level']) ? sanitizeInput($_POST['education_level']) : '';
$degree_name = isset($_POST['degree_name']) ? sanitizeInput($_POST['degree_name']) : '';
$admission_year = isset($_POST['admission_year']) ? sanitizeInput($_POST['admission_year']) : '';
$student_status = isset($_POST['student_status']) ? sanitizeInput($_POST['student_status']) : '';
$admission_method = isset($_POST['admission_method']) ? sanitizeInput($_POST['admission_method']) : '';
$graduation_date = isset($_POST['graduation_date']) ? sanitizeInput($_POST['graduation_date']) : '';
$previous_education = isset($_POST['previous_education']) ? sanitizeInput($_POST['previous_education']) : '';
$previous_school = isset($_POST['previous_school']) ? sanitizeInput($_POST['previous_school']) : '';
$academic_advisor = isset($_POST['academic_advisor']) ? sanitizeInput($_POST['academic_advisor']) : '';

// ตรวจสอบข้อมูลที่จำเป็นต้องกรอก
$errors = [];

if (empty($student_id)) {
    $errors[] = 'กรุณากรอกรหัสนักศึกษา';
}

if (empty($national_id) || strlen($national_id) !== 13 || !is_numeric($national_id)) {
    $errors[] = 'กรุณากรอกเลขบัตรประชาชน 13 หลัก';
}

if (empty($name_thai)) {
    $errors[] = 'กรุณากรอกชื่อ (ภาษาไทย)';
}

if (empty($name_eng)) {
    $errors[] = 'กรุณากรอกชื่อ (ภาษาอังกฤษ)';
}

if (empty($faculty)) {
    $errors[] = 'กรุณากรอกคณะ';
}

if (empty($center)) {
    $errors[] = 'กรุณากรอกศูนย์';
}

if (empty($major)) {
    $errors[] = 'กรุณากรอกสาขาวิชา';
}

if (empty($education_level)) {
    $errors[] = 'กรุณาเลือกระดับการศึกษา';
}

if (empty($degree_name)) {
    $errors[] = 'กรุณากรอกชื่อปริญญา';
}

if (empty($admission_year)) {
    $errors[] = 'กรุณากรอกปีการศึกษาที่เข้า';
}

if (empty($student_status)) {
    $errors[] = 'กรุณาเลือกสถานภาพ';
}

if (empty($admission_method)) {
    $errors[] = 'กรุณาเลือกวิธีรับเข้า';
}

if (empty($previous_education)) {
    $errors[] = 'กรุณาเลือกวุฒิก่อนเข้ารับการศึกษา';
}

if (empty($previous_school)) {
    $errors[] = 'กรุณากรอกชื่อโรงเรียน/สถาบัน';
}

// หากมีข้อผิดพลาด ให้ส่งกลับข้อมูล
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(', ', $errors)
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ตรวจสอบว่า Student ID มีอยู่แล้วหรือไม่
$check_sql = "SELECT Student_id FROM student_info WHERE Student_id = ?";
$check_stmt = $conn->prepare($check_sql);

if (!$check_stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'ข้อผิดพลาดในการเตรียมคำสั่ง SQL'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$check_stmt->bind_param('i', $student_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    http_response_code(409);
    echo json_encode([
        'success' => false,
        'message' => 'รหัสนักศึกษานี้มีอยู่ในระบบแล้ว'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$check_stmt->close();

// บันทึกข้อมูลลงฐานข้อมูล
$insert_sql = "INSERT INTO student_info (
    Student_id, 
    national_id, 
    name_thai, 
    name_eng, 
    Faculty, 
    center, 
    major, 
    minor, 
    education_Level, 
    degree_Name, 
    admission_Academic_Year, 
    student_Status, 
    admission_Method, 
    graduation_Date, 
    previous_Education, 
    previous_School, 
    academic_Advisor
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$insert_stmt = $conn->prepare($insert_sql);

if (!$insert_stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'ข้อผิดพลาดในการเตรียมคำสั่ง SQL: ' . $conn->error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Bind parameters
$insert_stmt->bind_param(
    'issssssssssssssss',
    $student_id,
    $national_id,
    $name_thai,
    $name_eng,
    $faculty,
    $center,
    $major,
    $minor,
    $education_level,
    $degree_name,
    $admission_year,
    $student_status,
    $admission_method,
    $graduation_date,
    $previous_education,
    $previous_school,
    $academic_advisor
);

// ดำเนินการบันทึก
if ($insert_stmt->execute()) {
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'บันทึกข้อมูลสำเร็จ!',
        'student_id' => $student_id
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $insert_stmt->error
    ], JSON_UNESCAPED_UNICODE);
}

$insert_stmt->close();
$conn->close();

?>
