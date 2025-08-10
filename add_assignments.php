<?php
define('IN_SITE', true);
require_once './config.php';
require_once './includes/connect.php'; // $conn là PDO

try {
    // 1. Thêm bài tập 1 cho tất cả khóa học
    $sql1 = "
        INSERT INTO assignments (course_id, title, description, due_date)
        SELECT id, CONCAT('Bài tập 1 - ', name), 'Mô tả bài tập 1', '2025-08-31 23:59:59'
        FROM course
    ";
    $conn->exec($sql1);

    // 2. Thêm bài tập 2 cho tất cả khóa học
    $sql2 = "
        INSERT INTO assignments (course_id, title, description, due_date)
        SELECT id, CONCAT('Bài tập 2 - ', name), 'Mô tả bài tập 2', '2025-09-15 23:59:59'
        FROM course
    ";
    $conn->exec($sql2);

    // 3. Tạo submissions cho tất cả sinh viên đã đăng ký
    // (tránh trùng bằng cách chỉ thêm nếu chưa tồn tại)
    $sql3 = "
        INSERT INTO submissions (assignment_id, student_id)
        SELECT a.id, e.student_id
        FROM assignments a
        JOIN enrollments e ON a.course_id = e.course_id
        LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = e.student_id
        WHERE s.id IS NULL
    ";
    $conn->exec($sql3);

    echo "<h3 style='color: green'>✅ Đã thêm bài tập và submissions thành công!</h3>";
    echo "<a href='index.php?module=grades&action=input'>➡ Vào trang nhập điểm</a>";

} catch (PDOException $e) {
    echo "<h3 style='color: red'>❌ Lỗi: " . $e->getMessage() . "</h3>";
}
