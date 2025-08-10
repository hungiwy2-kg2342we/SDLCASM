<?php
if (!defined('IN_SITE')) {
    die('The request not found');
}

// CSS trang nhập điểm
echo "
<style>
    body { 
        font-family: 'Segoe UI', Tahoma, sans-serif; 
        background: #f4f6f9; 
        padding: 20px; 
        color: #333;
    }
    h2 { 
        color: #2c3e50; 
        margin-bottom: 20px; 
        font-size: 22px; 
    }
    table { 
        border-collapse: collapse; 
        width: 100%; 
        background: #fff; 
        border-radius: 8px; 
        overflow: hidden; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.05); 
    }
    th, td { 
        padding: 12px 15px; 
        text-align: center; 
    }
    th { 
        background: linear-gradient(45deg, #4CAF50, #45a049); 
        color: white; 
        font-weight: 500; 
    }
    tr:nth-child(even) { 
        background-color: #f9f9f9; 
    }
    tr:hover { 
        background-color: #f1f1f1; 
    }
    input[type='number'] { 
        width: 80px; 
        padding: 6px; 
        border: 1px solid #ccc; 
        border-radius: 4px; 
        text-align: center; 
        font-size: 14px; 
    }
    button { 
        background: linear-gradient(45deg, #4CAF50, #45a049); 
        color: white; 
        padding: 10px 20px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        font-size: 15px; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        transition: 0.3s; 
    }
    button:hover { 
        background: linear-gradient(45deg, #45a049, #4CAF50); 
        transform: translateY(-1px); 
    }
    a { 
        text-decoration: none; 
        color: #2196F3; 
        font-weight: 500; 
    }
    a:hover { 
        text-decoration: underline; 
    }
    .msg-success { 
        background: #d4edda; 
        color: #155724; 
        padding: 12px; 
        border-radius: 5px; 
        margin-bottom: 20px; 
        border: 1px solid #c3e6cb; 
    }
    .assignment-list { 
        list-style: none; 
        padding: 0; 
    }
    .assignment-list li { 
        background: #fff; 
        margin-bottom: 8px; 
        padding: 10px 15px; 
        border-radius: 6px; 
        box-shadow: 0 1px 3px rgba(0,0,0,0.05); 
        transition: 0.2s; 
    }
    .assignment-list li:hover { 
        background: #f1f9ff; 
        transform: translateX(3px); 
    }
</style>
";

// Lấy danh sách assignments
$sql_assignments = "
    SELECT a.id, a.title, c.name AS course_name
    FROM assignments a
    JOIN course c ON a.course_id = c.id
";
$stmt = $conn->prepare($sql_assignments);
$stmt->execute();
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Xử lý lưu điểm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['grades'])) {
    foreach ($_POST['grades'] as $submission_id => $grade) {
        $grade = trim($grade) === '' ? null : floatval($grade);
        $update_sql = "UPDATE submissions SET grade = :grade WHERE id = :id";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->execute([
            ':grade' => $grade,
            ':id'    => $submission_id
        ]);
    }
    echo "<div class='msg-success'>✅ Cập nhật điểm thành công!</div>";
}

// Nếu chọn assignment để nhập điểm
if (!empty($_GET['assignment_id'])) {
    $assignment_id = intval($_GET['assignment_id']);

    $sql_students = "
        SELECT s.id AS submission_id, u.fullname, u.email, s.grade
        FROM submissions s
        JOIN user u ON s.student_id = u.id
        WHERE s.assignment_id = :assignment_id
    ";
    $stmt_students = $conn->prepare($sql_students);
    $stmt_students->execute([':assignment_id' => $assignment_id]);
    $students = $stmt_students->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Nhập điểm cho Assignment #{$assignment_id}</h2>";
    echo "<form method='post'>";
    echo "<table>";
    echo "<tr><th>STT</th><th>Tên sinh viên</th><th>Email</th><th>Điểm</th></tr>";
    $i = 1;
    foreach ($students as $row) {
        $grade_val = $row['grade'] !== null ? $row['grade'] : '';
        echo "<tr>
                <td>{$i}</td>
                <td>{$row['fullname']}</td>
                <td>{$row['email']}</td>
                <td><input type='number' step='0.1' min='0' max='10' name='grades[{$row['submission_id']}]' value='{$grade_val}'></td>
              </tr>";
        $i++;
    }
    echo "</table><br>";
    echo "<div style='margin-top:15px; display:flex; gap:10px;'>";
    echo "    <button type='submit'>💾 Lưu điểm</button>";
    echo "    <a href='?module=grades&action=input' 
            style='background:#3498db; color:white; padding:9px 15px; border-radius:5px; text-decoration:none;'>⬅ Quay lại</a>";
    echo "    <a href='index.php' 
            style='background:#e67e22; color:white; padding:9px 15px; border-radius:5px; text-decoration:none;'>🏠 Về trang chủ</a>";
    echo "</div>";

    echo "</form>";

} else {
    echo "<h2>Chọn bài tập để nhập điểm</h2>";
    if (empty($assignments)) {
        echo "<p>⚠ Chưa có bài tập nào.</p>";
    } else {
        echo "<ul class='assignment-list'>";
        foreach ($assignments as $a) {
            echo "<li>📚 <a href='?module=grades&action=input&assignment_id={$a['id']}'>
                        {$a['title']} - {$a['course_name']}
                  </a></li>";
        }
        echo "</ul>";
    }
}
?>
