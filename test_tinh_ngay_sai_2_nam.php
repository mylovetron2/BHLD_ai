<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔬 Test Tính Toán Ngày - Sai 2 Năm</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #1e1e1e; color: #d4d4d4; }
        .result { background: #2d2d30; padding: 15px; margin: 10px 0; border-left: 4px solid #007acc; }
        .error { border-left-color: #f48771; }
        .success { border-left-color: #89d185; }
        h2 { color: #4ec9b0; }
    </style>
</head>
<body>
<h1>🔬 Phân Tích: Tại Sao Luôn Sai 2 Năm?</h1>

<?php
// Test với 2 trường hợp thực tế

$tests = [
    [
        'mact' => '2025-12-P09-99-DVL',
        'dmtg' => 4,
        'expected' => '2026-04-P09-99-DVL',
        'actual' => '2028-04-P09-99-DVL'
    ],
    [
        'mact' => '2025-12-P09-19999',
        'dmtg' => 6,
        'expected' => '2026-06-P09-19999',
        'actual' => '2028-06-P09-19999'
    ]
];

foreach ($tests as $i => $test) {
    $num = $i + 1;
    echo "<h2>Test Case #{$num}</h2>";
    
    // Parse mact
    $parts = explode('-', $test['mact']);
    $year = $parts[0];
    $month = $parts[1];
    $mapb = $parts[2];
    $manv = implode('-', array_slice($parts, 3));
    
    echo "<div class='result'>";
    echo "<strong>Input:</strong><br>";
    echo "mact: {$test['mact']}<br>";
    echo "dmtg: {$test['dmtg']} tháng<br>";
    echo "<br>";
    
    // Giả định ngct từ mact
    $ngct = "$year-$month-01";
    
    // Test 1: PHP strtotime
    $result_php = date('Y-m', strtotime("$ngct +{$test['dmtg']} month"));
    echo "<strong>PHP strtotime:</strong> $result_php ";
    if ($result_php == substr($test['expected'], 0, 7)) {
        echo "<span style='color: #89d185;'>✓ ĐÚNG</span>";
    } else {
        echo "<span style='color: #f48771;'>✗ SAI</span>";
    }
    echo "<br>";
    
    // Test 2: MySQL DATE_ADD (simulate)
    $date = new DateTime($ngct);
    $date->modify("+{$test['dmtg']} month");
    $result_mysql = $date->format('Y-m');
    echo "<strong>MySQL DATE_ADD:</strong> $result_mysql ";
    if ($result_mysql == substr($test['expected'], 0, 7)) {
        echo "<span style='color: #89d185;'>✓ ĐÚNG</span>";
    } else {
        echo "<span style='color: #f48771;'>✗ SAI</span>";
    }
    echo "<br><br>";
    
    // Phân tích lỗi
    $actual_ym = substr($test['actual'], 0, 7);
    $actual_parts = explode('-', $actual_ym);
    $actual_year = (int)$actual_parts[0];
    $actual_month = (int)$actual_parts[1];
    
    $expected_parts = explode('-', substr($test['expected'], 0, 7));
    $expected_year = (int)$expected_parts[0];
    $expected_month = (int)$expected_parts[1];
    
    $year_diff = $actual_year - $expected_year;
    $month_diff_total = ($actual_year - $expected_year) * 12 + ($actual_month - $expected_month);
    
    echo "<strong>Kết quả thực tế:</strong> {$test['actual']}<br>";
    echo "<strong>Kết quả mong đợi:</strong> {$test['expected']}<br>";
    echo "<strong>Chênh lệch:</strong> $year_diff năm = $month_diff_total tháng<br>";
    echo "</div>";
    
    // Phân tích để tìm pattern
    if ($year_diff == 2) {
        echo "<div class='result error'>";
        echo "<strong>⚠️ VẤN ĐỀ:</strong> Luôn sai đúng 2 năm (24 tháng)!<br><br>";
        echo "<strong>Các khả năng:</strong><br>";
        echo "1. <code>\$ngaynhan_future</code> đang lấy từ record có ngct = <strong>2027-12-XX</strong> (2 năm sau)<br>";
        echo "2. Code đang cộng thêm 24 tháng vào kết quả<br>";
        echo "3. dmtg thực tế = {$test['dmtg']} + 24 = " . ($test['dmtg'] + 24) . " tháng<br>";
        echo "</div>";
    }
}

// TEST NGƯỢC LẠI: Nếu kết quả là 2028-04, thì ngày bắt đầu là gì?
echo "<h2>🔄 Tính Ngược</h2>";

foreach ($tests as $i => $test) {
    $num = $i + 1;
    echo "<div class='result success'>";
    echo "<strong>Test #{$num}:</strong><br>";
    echo "Kết quả thực tế: {$test['actual']}<br>";
    echo "dmtg: {$test['dmtg']} tháng<br><br>";
    
    // Parse actual result
    $actual_ym = substr($test['actual'], 0, 7);
    
    // Tính ngược: ngày bắt đầu = kết quả - dmtg
    $date_actual = new DateTime($actual_ym . '-01');
    $date_actual->modify("-{$test['dmtg']} month");
    $reverse = $date_actual->format('Y-m');
    
    echo "→ Nếu kết quả là $actual_ym thì ngày bắt đầu phải là: <strong>$reverse</strong><br><br>";
    
    $expected_ym = substr($test['expected'], 0, 7);
    $date_expected = new DateTime($expected_ym . '-01');
    $date_expected->modify("-{$test['dmtg']} month");
    $reverse_expected = $date_expected->format('Y-m');
    
    echo "→ Nếu kết quả ĐÚNG là $expected_ym thì ngày bắt đầu phải là: <strong>$reverse_expected</strong><br><br>";
    
    echo "<strong>💡 KẾT LUẬN:</strong><br>";
    echo "Code đang dùng ngày <strong>$reverse</strong> thay vì <strong>$reverse_expected</strong><br>";
    echo "Chênh lệch: " . (((int)substr($reverse, 0, 4)) - ((int)substr($reverse_expected, 0, 4))) . " năm<br>";
    echo "</div>";
}

// GIẢI PHÁP
echo "<h2>✅ Giải Pháp</h2>";
echo "<div class='result success'>";
echo "<strong>Vấn đề xác định:</strong> \$ngaynhan_future bị lấy sai record (record 2 năm sau)<br><br>";

echo "<strong>Kiểm tra trong DB:</strong><br>";
echo "<pre style='background: #000; padding: 10px; border-radius: 5px;'>";
echo "-- Kiểm tra master record\n";
echo "SELECT mact, ngct, DATE_FORMAT(ngct, '%Y-%m') as ym\n";
echo "FROM bhld_ctu \n";
echo "WHERE mact = '2025-12-P09-99-DVL';\n\n";

echo "-- Nếu ngct = 2025-12-XX → ĐÚNG\n";
echo "-- Nếu ngct = 2027-12-XX → ĐÂY LÀ VẤN ĐỀ!";
echo "</pre>";
echo "</div>";

?>

<h2>📋 Hành Động Tiếp Theo</h2>
<div class='result'>
<strong>1. Kiểm tra giá trị ngct trong DB:</strong><br>
<code>SELECT mact, ngct FROM bhld_ctu WHERE mact IN ('2025-12-P09-99-DVL', '2025-12-P09-19999');</code><br><br>

<strong>2. Kiểm tra PHP error log</strong> (đã có code log debug)<br><br>

<strong>3. Nếu ngct ĐÚNG trong DB:</strong><br>
→ Vấn đề là $_SESSION['ngaynhan'] lưu giá trị sai<br>
→ Hoặc query SELECT lấy record khác (có nhiều record trùng mact)<br><br>

<strong>4. Nếu ngct SAI trong DB:</strong><br>
→ Kiểm tra code tạo mact ban đầu (Row_Inserting)<br>
→ mact được tạo từ ngct, nếu ngct sai thì mact cũng sai
</div>

</body>
</html>
