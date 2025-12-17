<?php
/**
 * SCRIPT CÀI ĐẶT AUDIT LOG TRIGGERS
 * 
 * Tự động đọc và thực thi file SQL tạo bảng history và triggers
 * cho hệ thống theo dõi lịch sử thay đổi dữ liệu
 * 
 * Ngày tạo: 2025-12-15
 */

// Bao gồm file kết nối database
include("db.php");

// Sử dụng kết nối từ db.php
$con = $conn;

// Tên file SQL cần thực thi
$sql_file = 'create_bhld_audit_triggers.sql';

// Kiểm tra file tồn tại
if (!file_exists($sql_file)) {
    die("<h1 style='color:red'>❌ Lỗi: Không tìm thấy file $sql_file</h1>");
}

// Đọc nội dung file SQL
$sql_content = file_get_contents($sql_file);

if ($sql_content === false) {
    die("<h1 style='color:red'>❌ Lỗi: Không thể đọc file SQL</h1>");
}

// Xử lý và phân tích SQL statements
$sql_content = str_replace("\r\n", "\n", $sql_content);
$lines = explode("\n", $sql_content);
$sql_statements = array();
$current_statement = '';
$delimiter = ';';

foreach ($lines as $line) {
    $line = trim($line);
    
    // Bỏ qua dòng trống và comment
    if (empty($line) || substr($line, 0, 2) == '--') {
        continue;
    }
    
    // Xử lý DELIMITER
    if (stripos($line, 'DELIMITER') === 0) {
        $parts = explode(' ', $line);
        if (isset($parts[1])) {
            $delimiter = trim($parts[1]);
        }
        continue;
    }
    
    $current_statement .= $line . "\n";
    
    // Kết thúc statement khi gặp delimiter
    if (substr(rtrim($line), -strlen($delimiter)) == $delimiter) {
        $stmt = substr(trim($current_statement), 0, -strlen($delimiter));
        if (!empty(trim($stmt))) {
            $sql_statements[] = trim($stmt);
        }
        $current_statement = '';
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt Audit Log System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        h2 {
            color: #555;
            margin-top: 30px;
        }
        .success {
            color: green;
            padding: 8px;
            background: #d4edda;
            border-left: 4px solid #28a745;
            margin: 5px 0;
        }
        .error {
            color: red;
            padding: 8px;
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            margin: 5px 0;
        }
        .info {
            color: #0066cc;
            padding: 8px;
            background: #d1ecf1;
            border-left: 4px solid #0066cc;
            margin: 5px 0;
        }
        .summary {
            background: #e9ecef;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .summary h2 {
            margin-top: 0;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            padding: 5px 0;
        }
        li:before {
            content: "✓ ";
            color: green;
            font-weight: bold;
        }
        .statement {
            background: #f8f9fa;
            padding: 5px 10px;
            margin: 3px 0;
            border-radius: 3px;
            font-size: 0.9em;
        }
        .progress {
            background: #e9ecef;
            height: 30px;
            border-radius: 5px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-bar {
            background: #4CAF50;
            height: 100%;
            text-align: center;
            line-height: 30px;
            color: white;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Cài đặt Hệ thống Audit Log</h1>
        
        <div class="info">
            📋 Đang xử lý file: <strong><?php echo $sql_file; ?></strong><br>
            📊 Tổng số statements: <strong><?php echo count($sql_statements); ?></strong>
        </div>

        <h2>⚙️ Đang thực thi...</h2>

        <?php
        // Thực thi từng statement
        $success = 0;
        $error = 0;
        $total = count($sql_statements);

        foreach ($sql_statements as $index => $statement) {
            $stmt_number = $index + 1;
            $progress = round(($stmt_number / $total) * 100);
            
            // Lấy loại statement (CREATE, DROP, INSERT, etc.)
            $stmt_type = strtoupper(substr(trim($statement), 0, 6));
            
            if (mysqli_query($con, $statement)) {
                $success++;
                echo "<div class='success'>";
                echo "✓ Statement #$stmt_number/$total OK - $stmt_type";
                echo "</div>";
            } else {
                $error++;
                echo "<div class='error'>";
                echo "✗ Statement #$stmt_number/$total ERROR<br>";
                echo "<strong>Lỗi:</strong> " . mysqli_error($con);
                echo "</div>";
            }
        }
        ?>

        <div class="progress">
            <div class="progress-bar" style="width: 100%">100% Hoàn thành</div>
        </div>

        <div class="summary">
            <h2>📊 Kết quả cài đặt</h2>
            <p><strong>✅ Thành công:</strong> <?php echo $success; ?> statements</p>
            <p><strong>❌ Lỗi:</strong> <?php echo $error; ?> statements</p>
            <p><strong>📈 Tỷ lệ thành công:</strong> <?php echo $total > 0 ? round(($success/$total)*100, 2) : 0; ?>%</p>
        </div>

        <h2>🔍 Kiểm tra Triggers đã tạo</h2>
        <?php
        $result = mysqli_query($con, "SHOW TRIGGERS WHERE `Table` IN ('bhld_ctu', 'bhld_ctctu')");
        
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<ul>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li><strong>{$row['Trigger']}</strong> - {$row['Event']} - {$row['Table']} - {$row['Timing']}</li>";
            }
            echo "</ul>";
        } else {
            echo "<div class='error'>⚠️ Không tìm thấy trigger nào hoặc có lỗi khi kiểm tra</div>";
        }
        ?>

        <h2>📋 Bảng History đã tạo</h2>
        <?php
        $tables_to_check = array('bhld_ctu_history', 'bhld_ctctu_history');
        echo "<ul>";
        foreach ($tables_to_check as $table) {
            $result = mysqli_query($con, "SHOW TABLES LIKE '$table'");
            if ($result && mysqli_num_rows($result) > 0) {
                // Đếm số dòng trong bảng
                $count_result = mysqli_query($con, "SELECT COUNT(*) as total FROM `$table`");
                $count_row = mysqli_fetch_assoc($count_result);
                echo "<li><strong>$table</strong> - Hiện có {$count_row['total']} bản ghi</li>";
            } else {
                echo "<li style='color:red'><strong>$table</strong> - ⚠️ Chưa được tạo</li>";
            }
        }
        echo "</ul>";
        ?>

        <?php if ($error == 0 && $success > 0): ?>
            <div class="success" style="padding: 20px; margin: 20px 0;">
                <h3 style="margin-top: 0;">🎉 Cài đặt hoàn tất thành công!</h3>
                <p>Hệ thống audit log đã sẵn sàng hoạt động. Mọi thay đổi trên bảng <strong>bhld_ctu</strong> và <strong>bhld_ctctu</strong> sẽ được tự động ghi lại.</p>
            </div>
            
            <a href="view_bhld_history.php" class="btn">📖 Xem Lịch sử thay đổi</a>
        <?php else: ?>
            <div class="error" style="padding: 20px; margin: 20px 0;">
                <h3 style="margin-top: 0;">⚠️ Cài đặt có lỗi</h3>
                <p>Vui lòng kiểm tra lại các lỗi ở trên và thử lại.</p>
            </div>
        <?php endif; ?>

        <h2>💡 Hướng dẫn sử dụng</h2>
        <div class="info">
            <strong>Xem lịch sử thay đổi:</strong><br>
            - Truy cập file: <code>view_bhld_history.php</code><br>
            - Hoặc query trực tiếp: <code>SELECT * FROM bhld_ctu_history ORDER BY action_time DESC</code><br><br>
            
            <strong>Dữ liệu được lưu:</strong><br>
            - Thời gian thay đổi (action_time)<br>
            - Loại thao tác (INSERT/UPDATE/DELETE)<br>
            - Dữ liệu cũ và mới dạng JSON<br>
            - Các trường đã thay đổi<br><br>
            
            <strong>Lưu ý:</strong><br>
            - Triggers hoạt động tự động, không cần sửa code PHP<br>
            - Nên backup database định kỳ<br>
            - Có thể archive dữ liệu history cũ nếu cần
        </div>
    </div>
</body>
</html>
<?php
mysqli_close($con);
?>
