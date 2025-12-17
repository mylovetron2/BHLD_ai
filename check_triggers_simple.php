<?php
/**
 * KIỂM TRA ĐỠN GIẢN - DEBUG TRIGGERS
 */

// Sử dụng kết nối từ db.php
require_once('db.php');
$con = $conn; // db.php sử dụng biến $conn

if (!$con) {
    die("<h1 style='color:red'>❌ Lỗi kết nối: " . mysqli_connect_error() . "</h1>");
}

mysqli_set_charset($con, 'utf8mb4');

echo "<h1>🔍 Kiểm tra Triggers - Debug</h1>";
echo "<style>
    body { font-family: Arial; padding: 20px; background: #f5f5f5; }
    .box { background: white; padding: 20px; margin: 20px 0; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .success { color: green; background: #d4edda; padding: 10px; margin: 10px 0; border-radius: 5px; }
    .error { color: red; background: #f8d7da; padding: 10px; margin: 10px 0; border-radius: 5px; }
    .info { color: #0066cc; background: #d1ecf1; padding: 10px; margin: 10px 0; border-radius: 5px; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #4CAF50; color: white; }
    pre { background: #f8f9fa; padding: 10px; overflow-x: auto; border-radius: 4px; }
    code { background: #f8f9fa; padding: 2px 6px; border-radius: 3px; }
</style>";

echo "<div class='box'>";
echo "<h2>📊 Thông tin kết nối</h2>";
echo "<div class='success'>";
echo "✓ Kết nối thành công!<br>";
echo "📍 Database: <strong>$dbname</strong><br>";
echo "👤 User: <strong>$username</strong><br>";
echo "🖥️ Host: <strong>$host</strong>";
echo "</div>";
echo "</div>";

// 1. Liệt kê TẤT CẢ các bảng trong database
echo "<div class='box'>";
echo "<h2>1️⃣ Danh sách TẤT CẢ các bảng trong database</h2>";
$result = mysqli_query($con, "SHOW TABLES");
if ($result) {
    $table_count = 0;
    $has_ctu_history = false;
    $has_ctctu_history = false;
    
    echo "<table>";
    echo "<tr><th>STT</th><th>Tên bảng</th><th>Loại</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        $table_count++;
        $table_name = $row[0];
        $type = '';
        
        if ($table_name == 'bhld_ctu_history') {
            $has_ctu_history = true;
            $type = '<span style="color:green;font-weight:bold">✓ HISTORY TABLE</span>';
        } elseif ($table_name == 'bhld_ctctu_history') {
            $has_ctctu_history = true;
            $type = '<span style="color:green;font-weight:bold">✓ HISTORY TABLE</span>';
        } elseif ($table_name == 'bhld_ctu') {
            $type = '<span style="color:blue">📋 Main Table</span>';
        } elseif ($table_name == 'bhld_ctctu') {
            $type = '<span style="color:blue">📋 Main Table</span>';
        }
        
        echo "<tr>";
        echo "<td>$table_count</td>";
        echo "<td><strong>$table_name</strong></td>";
        echo "<td>$type</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p>📊 Tổng số bảng: <strong>$table_count</strong></p>";
    
    if ($has_ctu_history && $has_ctctu_history) {
        echo "<div class='success'>✓ CẢ HAI bảng history đều tồn tại!</div>";
    } else {
        echo "<div class='error'>";
        if (!$has_ctu_history) echo "✗ Bảng <strong>bhld_ctu_history</strong> KHÔNG tồn tại<br>";
        if (!$has_ctctu_history) echo "✗ Bảng <strong>bhld_ctctu_history</strong> KHÔNG tồn tại";
        echo "</div>";
    }
} else {
    echo "<div class='error'>❌ Lỗi: " . mysqli_error($con) . "</div>";
}
echo "</div>";

// 2. Kiểm tra cấu trúc bảng history
echo "<div class='box'>";
echo "<h2>2️⃣ Cấu trúc bảng bhld_ctu_history</h2>";
$result = mysqli_query($con, "DESCRIBE bhld_ctu_history");
if ($result) {
    echo "<table>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td><strong>{$row['Field']}</strong></td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='error'>❌ Không thể DESCRIBE bảng: " . mysqli_error($con) . "</div>";
}
echo "</div>";

// 3. Đếm số record trong history
echo "<div class='box'>";
echo "<h2>3️⃣ Số lượng records trong bảng History</h2>";
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM bhld_ctu_history");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<div class='info'>📊 <strong>bhld_ctu_history:</strong> {$row['total']} bản ghi</div>";
} else {
    echo "<div class='error'>❌ Lỗi query bhld_ctu_history: " . mysqli_error($con) . "</div>";
}

$result = mysqli_query($con, "SELECT COUNT(*) as total FROM bhld_ctctu_history");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<div class='info'>📊 <strong>bhld_ctctu_history:</strong> {$row['total']} bản ghi</div>";
} else {
    echo "<div class='error'>❌ Lỗi query bhld_ctctu_history: " . mysqli_error($con) . "</div>";
}
echo "</div>";

// 4. Kiểm tra triggers
echo "<div class='box'>";
echo "<h2>4️⃣ Danh sách Triggers</h2>";
$result = mysqli_query($con, "SHOW TRIGGERS WHERE `Table` IN ('bhld_ctu', 'bhld_ctctu')");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>Trigger</th><th>Event</th><th>Table</th><th>Timing</th><th>Statement (preview)</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        $statement_preview = substr($row['Statement'], 0, 100) . '...';
        echo "<tr>";
        echo "<td><strong>{$row['Trigger']}</strong></td>";
        echo "<td><span style='padding:3px 8px; background:#fff3cd; border-radius:3px'>{$row['Event']}</span></td>";
        echo "<td><strong>{$row['Table']}</strong></td>";
        echo "<td>{$row['Timing']}</td>";
        echo "<td><small>$statement_preview</small></td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<div class='success'>✓ Có " . mysqli_num_rows($result) . " triggers</div>";
} else {
    echo "<div class='error'>❌ KHÔNG có triggers nào! Cần chạy setup_bhld_audit_triggers.php</div>";
}
echo "</div>";

// 5. Test đọc dữ liệu gần nhất
echo "<div class='box'>";
echo "<h2>5️⃣ Dữ liệu History gần nhất (Top 5)</h2>";

echo "<h3>📋 bhld_ctu_history</h3>";
$result = mysqli_query($con, "SELECT * FROM bhld_ctu_history ORDER BY action_time DESC LIMIT 5");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>STT</th><th>Record ID</th><th>Action</th><th>Time</th><th>Changed</th><th>Data (preview)</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        $data_preview = substr($row['new_data'] ?: $row['old_data'], 0, 80);
        echo "<tr>";
        echo "<td>{$row['stt']}</td>";
        echo "<td><strong>{$row['record_id']}</strong></td>";
        echo "<td><span style='padding:3px 8px; background:";
        echo ($row['action_type']=='INSERT'?'#d4edda':($row['action_type']=='UPDATE'?'#fff3cd':'#f8d7da'));
        echo "; border-radius:3px'>{$row['action_type']}</span></td>";
        echo "<td>{$row['action_time']}</td>";
        echo "<td>{$row['changed_fields']}</td>";
        echo "<td><small>$data_preview...</small></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='info'>ℹ️ Chưa có dữ liệu trong bhld_ctu_history</div>";
}

echo "<h3>📋 bhld_ctctu_history</h3>";
$result = mysqli_query($con, "SELECT * FROM bhld_ctctu_history ORDER BY action_time DESC LIMIT 5");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>STT</th><th>Record ID</th><th>Action</th><th>Time</th><th>Changed</th><th>Data (preview)</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        $data_preview = substr($row['new_data'] ?: $row['old_data'], 0, 80);
        echo "<tr>";
        echo "<td>{$row['stt']}</td>";
        echo "<td><strong>{$row['record_id_mact']}/{$row['record_id_mavt']}</strong></td>";
        echo "<td><span style='padding:3px 8px; background:";
        echo ($row['action_type']=='INSERT'?'#d4edda':($row['action_type']=='UPDATE'?'#fff3cd':'#f8d7da'));
        echo "; border-radius:3px'>{$row['action_type']}</span></td>";
        echo "<td>{$row['action_time']}</td>";
        echo "<td>{$row['changed_fields']}</td>";
        echo "<td><small>$data_preview...</small></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='info'>ℹ️ Chưa có dữ liệu trong bhld_ctctu_history</div>";
}
echo "</div>";

// 6. Hướng dẫn test trigger
echo "<div class='box'>";
echo "<h2>6️⃣ Test Trigger hoạt động</h2>";
echo "<div class='info'>";
echo "<p><strong>Để test xem trigger có hoạt động không:</strong></p>";
echo "<pre style='background:#fff; border:1px solid #ddd; padding:10px;'>";
echo "-- Bước 1: Xem một record hiện tại\n";
echo "SELECT * FROM bhld_ctu LIMIT 1;\n\n";
echo "-- Bước 2: Update record đó (thay 'YOUR_MACT' bằng mact thực tế)\n";
echo "UPDATE bhld_ctu \n";
echo "SET ghichu = CONCAT(IFNULL(ghichu, ''), ' - test trigger ') \n";
echo "WHERE mact = 'YOUR_MACT' LIMIT 1;\n\n";
echo "-- Bước 3: Kiểm tra history ngay lập tức\n";
echo "SELECT * FROM bhld_ctu_history \n";
echo "WHERE record_id = 'YOUR_MACT' \n";
echo "ORDER BY action_time DESC LIMIT 1;\n\n";
echo "-- Nếu có dữ liệu => Trigger hoạt động! ✓\n";
echo "-- Nếu không có => Trigger có vấn đề ✗";
echo "</pre>";
echo "</div>";
echo "</div>";

// 7. Thông tin cấu hình MySQL
echo "<div class='box'>";
echo "<h2>7️⃣ Thông tin MySQL</h2>";
$result = mysqli_query($con, "SELECT VERSION() as version");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<div class='info'>📌 MySQL Version: <strong>{$row['version']}</strong></div>";
}

$result = mysqli_query($con, "SHOW VARIABLES LIKE 'log_error'");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<div class='info'>📝 Error Log: <code>{$row['Value']}</code></div>";
}
echo "</div>";

echo "<div class='box'>";
echo "<h2>✅ Tóm tắt</h2>";
echo "<p><strong>Nếu bạn thấy:</strong></p>";
echo "<ul>";
echo "<li>✓ Bảng history tồn tại</li>";
echo "<li>✓ Triggers đã được tạo</li>";
echo "<li>✗ Nhưng không có dữ liệu trong history khi update</li>";
echo "</ul>";
echo "<p><strong>Thì:</strong></p>";
echo "<ol>";
echo "<li>Chạy test query ở Bước 6 trong phpMyAdmin</li>";
echo "<li>Xem MySQL error log để tìm lỗi</li>";
echo "<li>Xóa và tạo lại triggers: <a href='setup_bhld_audit_triggers.php'>setup_bhld_audit_triggers.php</a></li>";
echo "</ol>";
echo "</div>";

mysqli_close($con);
?>
