<?php
/**
 * TEST TRIGGERS
 * Kiểm tra xem triggers có hoạt động không
 */

include("db.php");

echo "<h1>🧪 Test Triggers - Kiểm tra Audit Log</h1>";
echo "<style>
    body { font-family: Arial; padding: 20px; }
    .success { color: green; background: #d4edda; padding: 10px; margin: 10px 0; border-radius: 5px; }
    .error { color: red; background: #f8d7da; padding: 10px; margin: 10px 0; border-radius: 5px; }
    .info { color: #0066cc; background: #d1ecf1; padding: 10px; margin: 10px 0; border-radius: 5px; }
    table { border-collapse: collapse; width: 100%; margin: 20px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #4CAF50; color: white; }
    pre { background: #f8f9fa; padding: 10px; overflow-x: auto; }
</style>";

// 1. Kiểm tra bảng history tồn tại
echo "<h2>1️⃣ Kiểm tra bảng History</h2>";
$tables = array('bhld_ctu_history', 'bhld_ctctu_history');
foreach ($tables as $table) {
    $result = mysqli_query($con, "SHOW TABLES LIKE '$table'");
    if ($result && mysqli_num_rows($result) > 0) {
        echo "<div class='success'>✓ Bảng <strong>$table</strong> tồn tại</div>";
    } else {
        echo "<div class='error'>✗ Bảng <strong>$table</strong> KHÔNG tồn tại - Cần chạy setup_bhld_audit_triggers.php</div>";
    }
}

// 2. Kiểm tra triggers tồn tại
echo "<h2>2️⃣ Kiểm tra Triggers</h2>";
$result = mysqli_query($con, "SHOW TRIGGERS WHERE `Table` IN ('bhld_ctu', 'bhld_ctctu')");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>Trigger</th><th>Event</th><th>Table</th><th>Timing</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td><strong>{$row['Trigger']}</strong></td>";
        echo "<td>{$row['Event']}</td>";
        echo "<td>{$row['Table']}</td>";
        echo "<td>{$row['Timing']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='error'>✗ KHÔNG có triggers nào - Cần chạy setup_bhld_audit_triggers.php</div>";
}

// 3. Kiểm tra dữ liệu trong bảng history
echo "<h2>3️⃣ Kiểm tra dữ liệu History gần đây</h2>";

echo "<h3>📋 bhld_ctu_history (10 bản ghi mới nhất)</h3>";
$result = mysqli_query($con, "SELECT * FROM bhld_ctu_history ORDER BY action_time DESC LIMIT 10");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>STT</th><th>Record ID</th><th>Action</th><th>Time</th><th>Changed Fields</th><th>Data</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['stt']}</td>";
        echo "<td><strong>{$row['record_id']}</strong></td>";
        echo "<td><span style='padding:3px 8px; background:";
        echo ($row['action_type']=='INSERT'?'#d4edda':($row['action_type']=='UPDATE'?'#fff3cd':'#f8d7da'));
        echo "'>{$row['action_type']}</span></td>";
        echo "<td>{$row['action_time']}</td>";
        echo "<td>{$row['changed_fields']}</td>";
        echo "<td><small>" . substr($row['new_data'] ?: $row['old_data'], 0, 100) . "...</small></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='info'>ℹ️ Chưa có dữ liệu nào trong bhld_ctu_history</div>";
}

echo "<h3>📋 bhld_ctctu_history (10 bản ghi mới nhất)</h3>";
$result = mysqli_query($con, "SELECT * FROM bhld_ctctu_history ORDER BY action_time DESC LIMIT 10");
if ($result && mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>STT</th><th>Record ID</th><th>Action</th><th>Time</th><th>Changed Fields</th><th>Data</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['stt']}</td>";
        echo "<td><strong>{$row['record_id_mact']}/{$row['record_id_mavt']}</strong></td>";
        echo "<td><span style='padding:3px 8px; background:";
        echo ($row['action_type']=='INSERT'?'#d4edda':($row['action_type']=='UPDATE'?'#fff3cd':'#f8d7da'));
        echo "'>{$row['action_type']}</span></td>";
        echo "<td>{$row['action_time']}</td>";
        echo "<td>{$row['changed_fields']}</td>";
        echo "<td><small>" . substr($row['new_data'] ?: $row['old_data'], 0, 100) . "...</small></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='info'>ℹ️ Chưa có dữ liệu nào trong bhld_ctctu_history</div>";
}

// 4. Test trigger (nếu có quyền)
echo "<h2>4️⃣ Test Trigger (thử thao tác)</h2>";
echo "<div class='info'>";
echo "<p><strong>Để test trigger hoạt động:</strong></p>";
echo "<ol>";
echo "<li>Thêm mới một record vào bảng <code>bhld_ctu</code> hoặc <code>bhld_ctctu</code></li>";
echo "<li>Cập nhật một record hiện có</li>";
echo "<li>Reload trang này để xem history có ghi lại không</li>";
echo "</ol>";
echo "<p><strong>Nếu không thấy log:</strong></p>";
echo "<ul>";
echo "<li>Kiểm tra MySQL error log</li>";
echo "<li>Chạy lệnh: <code>SHOW TRIGGERS</code> trong phpMyAdmin</li>";
echo "<li>Kiểm tra quyền user: <code>GRANT TRIGGER ON database.* TO user@localhost</code></li>";
echo "</ul>";
echo "</div>";

// 5. Kiểm tra MySQL error log (nếu có quyền)
echo "<h2>5️⃣ Kiểm tra lỗi MySQL</h2>";
$result = mysqli_query($con, "SHOW VARIABLES LIKE 'log_error'");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<div class='info'>";
    echo "<strong>MySQL Error Log:</strong> " . ($row['Value'] ?: 'Không có');
    echo "</div>";
}

// 6. Test query trực tiếp
echo "<h2>6️⃣ Debug - Kiểm tra trigger có chạy không</h2>";
echo "<pre>";
echo "-- Chạy query này trong phpMyAdmin để test:\n\n";
echo "-- 1. Xem danh sách record hiện tại:\n";
echo "SELECT * FROM bhld_ctu LIMIT 5;\n\n";
echo "-- 2. Thử update một record (thay 'MACT001' bằng mã thực tế):\n";
echo "UPDATE bhld_ctu SET ghichu = CONCAT(ghichu, ' - test') WHERE mact = 'MACT001' LIMIT 1;\n\n";
echo "-- 3. Kiểm tra history ngay sau đó:\n";
echo "SELECT * FROM bhld_ctu_history ORDER BY action_time DESC LIMIT 5;\n\n";
echo "-- 4. Nếu vẫn không có dữ liệu, kiểm tra trigger:\n";
echo "SHOW TRIGGERS WHERE `Table` = 'bhld_ctu';\n";
echo "</pre>";

echo "<h2>✅ Kết luận</h2>";
echo "<div class='info'>";
echo "<p><strong>Nếu triggers không hoạt động:</strong></p>";
echo "<ol>";
echo "<li>Xóa và tạo lại triggers bằng: <a href='setup_bhld_audit_triggers.php'>setup_bhld_audit_triggers.php</a></li>";
echo "<li>Kiểm tra MySQL version có hỗ trợ triggers (5.0.2+)</li>";
echo "<li>Kiểm tra quyền user có TRIGGER privilege</li>";
echo "<li>Xem lại cấu trúc bảng có đúng không</li>";
echo "</ol>";
echo "</div>";

mysqli_close($con);
?>
