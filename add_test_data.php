<?php
define('IN_SITE', true);
require_once './config.php';
require_once './includes/connect.php'; // $conn là PDO

try {
    // 1. Lấy tất cả sinh viên
    $students = $conn->query("SELECT id FROM user WHERE role_id = 3")->fetchAll(PDO::FETCH_COLUMN);

    // 2. Lấy tất cả khóa học
    $courses = $conn->query("SELECT id FROM course")->fetchAll(PDO::FETCH_COLUMN);

    // 3. Gán tất cả sinh viên vào tất cả khóa học (nếu chưa có)
    $stmtEnroll = $conn->prepare("
        INSERT INTO enrollments (student_id, course_id)
        SELECT :student_id, :course_id
        WHERE NOT EXISTS (
            SELECT 1 FROM enrollments 
            WHERE student_id = :student_id AND course_id = :course_id
        )
    ");
    foreach ($students as $student_id) {
        foreach ($courses as $course_id) {
            $stmtEnroll->execute([':student_id' => $student_id, ':course_id' => $course_id]);
        }
    }

    // 4. Lấy tất cả assignments
    $assignments = $conn->query("SELECT id, course_id FROM assignments")->fetchAll(PDO::FETCH_ASSOC);

    // 5. Tạo submissions cho tất cả sinh viên của từng assignment
    $stmtSub = $conn->prepare("
        INSERT INTO submissions (assignment_id, student_id)
        SELECT :assignment_id, :student_id
        WHERE NOT EXISTS (
            SELECT 1 FROM submissions 
            WHERE assignment_id = :assignment_id AND student_id = :student_id
        )
    ");
    foreach ($assignments as $a) {
        foreach ($students as $student_id) {
            $stmtSub->execute([':assignment_id' => $a['id'], ':student_id' => $student_id]);
        }
    }

    echo "<h3 style='color:green'>✅ Đã thêm enrollments & submissions cho tất cả sinh viên và khóa học.</h3>";
    echo "<a href='index.php?module=grades&action=input'>➡ Vào trang nhập điểm</a>";

} catch (PDOException $e) {
    echo "<h3 style='color:red'>❌ Lỗi: " . $e->getMessage() . "</h3>";
}
