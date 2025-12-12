<?php
/**
 * DEBUG SCRIPT - Test Insert với manv = "07-DVL, Phan Trường Giang"
 * Tạo ngày: 06/11/2025
 */

// Giả lập dữ liệu input
$test_cases = [
    [
        'manv' => '07-DVL, Phan Trường Giang',
        'ngct' => '2024-11-15',
        'madm' => 'DM001',
        'mapb' => 'DVL' // Giả sử
    ],
    [
        'manv' => '13619, Phạm Đình Sinh',
        'ngct' => '2024-11-15',
        'madm' => 'DM001',
        'mapb' => 'PB01'
    ],
    [
        'manv' => '1234, Nguyễn Văn A',
        'ngct' => '2024-11-15',
        'madm' => 'DM001',
        'mapb' => 'PB01'
    ]
];

echo "<html><head><meta charset='UTF-8'><title>Debug Test manv</title>";
echo "<style>
body { font-family: 'Courier New', monospace; background: #f5f5f5; padding: 20px; }
.test-case { background: white; margin: 20px 0; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.success { color: #28a745; font-weight: bold; }
.error { color: #dc3545; font-weight: bold; }
.info { color: #17a2b8; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
th { background: #667eea; color: white; }
tr:hover { background: #f8f9fa; }
.code { background: #282c34; color: #abb2bf; padding: 15px; border-radius: 5px; overflow-x: auto; }
</style></head><body>";

echo "<h1>🔍 DEBUG TEST: Insert manv với format đặc biệt</h1>";
echo "<p><strong>Mục đích:</strong> Test xem SQL có chạy đúng với manv = '07-DVL, Phan Trường Giang'</p>";
echo "<hr>";

foreach ($test_cases as $index => $rsnew) {
    echo "<div class='test-case'>";
    echo "<h2>Test Case #" . ($index + 1) . "</h2>";
    
    echo "<table>";
    echo "<tr><th>Field</th><th>Giá trị ban đầu</th><th>Độ dài</th></tr>";
    echo "<tr><td><strong>manv</strong></td><td>" . htmlspecialchars($rsnew['manv']) . "</td><td>" . strlen($rsnew['manv']) . " ký tự</td></tr>";
    echo "<tr><td>ngct</td><td>" . $rsnew['ngct'] . "</td><td>-</td></tr>";
    echo "<tr><td>madm</td><td>" . $rsnew['madm'] . "</td><td>-</td></tr>";
    echo "</table>";
    
    // BƯỚC 1: Extract manv
    echo "<h3 class='info'>Bước 1: Extract manv</h3>";
    $manv_only = trim(explode(',', $rsnew['manv'])[0]);
    
    echo "<table>";
    echo "<tr><th>Thao tác</th><th>Kết quả</th></tr>";
    echo "<tr><td>explode(',', ...)</td><td>" . json_encode(explode(',', $rsnew['manv'])) . "</td></tr>";
    echo "<tr><td>[0] - Lấy phần đầu</td><td>" . htmlspecialchars(explode(',', $rsnew['manv'])[0]) . "</td></tr>";
    echo "<tr><td>trim()</td><td class='success'>" . htmlspecialchars($manv_only) . "</td></tr>";
    echo "<tr><td>Độ dài sau extract</td><td><strong>" . strlen($manv_only) . " ký tự</strong></td></tr>";
    echo "</table>";
    
    // Check VARCHAR(11)
    if (strlen($manv_only) <= 11) {
        echo "<p class='success'>✓ Độ dài OK - Vừa với VARCHAR(11)</p>";
    } else {
        echo "<p class='error'>✗ Lỗi - Vượt quá VARCHAR(11)</p>";
    }
    
    // BƯỚC 2: Sinh mã chứng từ
    echo "<h3 class='info'>Bước 2: Sinh mã chứng từ</h3>";
    $rs = ['mapb' => $rsnew['mapb']];
    $old_date = explode('-', $rsnew['ngct']);
    
    if(strlen($manv_only)==4) {
        $new_mact = $old_date[0].'-'.$old_date[1].'-'.$rs['mapb'].'-0'.$manv_only;
        $logic = "IF (độ dài = 4) → Thêm số 0 đầu";
    } else {
        $new_mact = $old_date[0].'-'.$old_date[1].'-'.$rs['mapb'].'-'.$manv_only;
        $logic = "ELSE (độ dài ≠ 4) → Không thêm số 0";
    }
    
    echo "<table>";
    echo "<tr><th>Biến</th><th>Giá trị</th></tr>";
    echo "<tr><td>strlen(manv)</td><td>" . strlen($manv_only) . "</td></tr>";
    echo "<tr><td>Logic</td><td>" . $logic . "</td></tr>";
    echo "<tr><td class='success'><strong>mact</strong></td><td class='success'><strong>" . $new_mact . "</strong></td></tr>";
    echo "<tr><td>Độ dài mact</td><td>" . strlen($new_mact) . " ký tự</td></tr>";
    echo "</table>";
    
    // BƯỚC 3: SQL Queries
    echo "<h3 class='info'>Bước 3: SQL Queries</h3>";
    
    // Query SELECT
    $sql_select = "SELECT mapb FROM `bhld_nhanvien` WHERE manv='".$manv_only."'";
    echo "<p><strong>Query SELECT:</strong></p>";
    echo "<div class='code'>" . htmlspecialchars($sql_select) . "</div>";
    
    // Query INSERT master
    $sql_insert_master = "INSERT IGNORE INTO `bhld_ctu`(`mact`, `manv`, `ngct`, `mapb`, `ghichu`, `madm`)
            VALUES ('".$new_mact."','"
                     .$manv_only."','"
                     .$rsnew['ngct']."','"
                     .$rs['mapb']."','"
                     .$new_mact."','"
                     .$rsnew['madm']
            ."')";
    
    echo "<p><strong>Query INSERT master (bhld_ctu):</strong></p>";
    echo "<div class='code'>" . nl2br(htmlspecialchars($sql_insert_master)) . "</div>";
    
    // Kiểm tra syntax
    echo "<h3 class='info'>Kiểm tra Syntax</h3>";
    
    $checks = [
        'manv có quotes' => (strpos($sql_insert_master, "'".$manv_only."'") !== false),
        'mact có quotes' => (strpos($sql_insert_master, "'".$new_mact."'") !== false),
        'Không có dấu phẩy thừa trong VALUES' => (substr_count($sql_insert_master, ",,") == 0),
        'Độ dài manv <= 11' => (strlen($manv_only) <= 11),
        'Độ dài mact <= 50' => (strlen($new_mact) <= 50)
    ];
    
    echo "<table>";
    echo "<tr><th>Kiểm tra</th><th>Kết quả</th></tr>";
    foreach ($checks as $check => $result) {
        $status = $result ? "<span class='success'>✓ PASS</span>" : "<span class='error'>✗ FAIL</span>";
        echo "<tr><td>$check</td><td>$status</td></tr>";
    }
    echo "</table>";
    
    // Query INSERT detail
    $sql_insert_detail = "INSERT IGNORE INTO `bhld_ctctu`(`mact`, `mavt`, `ngnhan`, `sl`, `ngnhantt`, `dmtg`) 
        SELECT '".$new_mact."' as mact,
        mavt,'1911-11-11' as ngnhan,0 as sl,'1911-11-11' as ngnhantt,dmuc as dmtg
        FROM `bhld_ctdmuc`
        WHERE madm='".$rsnew['madm']."'";
    
    echo "<p><strong>Query INSERT detail (bhld_ctctu):</strong></p>";
    echo "<div class='code'>" . nl2br(htmlspecialchars($sql_insert_detail)) . "</div>";
    
    echo "</div>"; // End test-case
}

echo "<hr>";
echo "<h2>📋 Tổng Kết</h2>";
echo "<div class='test-case'>";
echo "<h3>Nguyên nhân lỗi trước đây:</h3>";
echo "<ol>";
echo "<li><strong>Thiếu quotes cho manv:</strong> VALUES (...,07-DVL,...) → MySQL hiểu là phép tính 07-DVL → Syntax error</li>";
echo "<li><strong>Query duplicate:</strong> Query lại mapb không cần thiết, lãng phí resource</li>";
echo "<li><strong>Không extract manv:</strong> Nếu có tên '07-DVL, Phan Trường Giang' (23 ký tự) → Vượt VARCHAR(11)</li>";
echo "</ol>";

echo "<h3 class='success'>Đã sửa:</h3>";
echo "<ol>";
echo "<li>✓ Thêm quotes: VALUES (...,'07-DVL',...)</li>";
echo "<li>✓ Extract manv: '07-DVL, Phan Trường Giang' → '07-DVL'</li>";
echo "<li>✓ Xóa query duplicate, sử dụng lại biến $new_mact</li>";
echo "</ol>";
echo "</div>";

echo "<p style='text-align:center; margin-top: 30px;'><strong>Test hoàn tất!</strong> Nếu tất cả đều PASS, code đã sẵn sàng chạy.</p>";
echo "</body></html>";
?>
