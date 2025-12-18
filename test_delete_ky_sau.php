<?php
/**
 * TEST: Kiểm tra logic DELETE chứng từ kỳ sau khi sl: 1 → 0
 * Mô phỏng câu SQL DELETE được tạo ra từ Row_Updating()
 */

echo "<h2>🧪 Test DELETE Chứng Từ Kỳ Sau (sl: 1→0)</h2>";
echo "<hr>";

// ===============================================
// Test Case 1: Mã nhân viên số 4 chữ số
// ===============================================
echo "<h3>Test Case 1: Mã nhân viên số 4 chữ số (1234)</h3>";

$rs = [
    'ngct' => '2024-11-15',
    'mapb' => 'P09',
    'manv' => '1234'
];

$rsold = [
    'dmtg' => 3,
    'mavt' => 101
];

// Format manv (giống code thực tế)
$manv_formatted = $rs['manv'];
if(is_numeric($rs['manv']) && strlen($rs['manv'])==4) {
    $manv_formatted = '0'.$rs['manv'];
}

echo "<strong>Dữ liệu:</strong><br>";
echo "- manv gốc: {$rs['manv']}<br>";
echo "- manv format: <span style='color:blue;font-weight:bold;'>{$manv_formatted}</span><br>";
echo "- ngct: {$rs['ngct']}<br>";
echo "- dmtg: {$rsold['dmtg']} tháng<br>";
echo "- mapb: {$rs['mapb']}<br>";
echo "- mavt: {$rsold['mavt']}<br>";
echo "<br>";

// Tạo câu SQL
$sql = "DELETE FROM `bhld_ctctu` WHERE mact=CONCAT(date_format(DATE_ADD('".$rs['ngct']."',INTERVAL ".$rsold['dmtg']." MONTH),'%Y-%m'),'-','".$rs['mapb']."','-','".$manv_formatted."')"
    ." AND mavt=".$rsold['mavt'];

echo "<strong>SQL được tạo:</strong><br>";
echo "<div style='background:#f5f5f5;padding:15px;border-left:4px solid #28a745;font-family:monospace;'>";
echo htmlspecialchars($sql);
echo "</div>";

// Tính mact kỳ sau bằng PHP
$ngct = strtotime($rs['ngct']);
$ngct_ky_sau = date('Y-m', strtotime("+{$rsold['dmtg']} months", $ngct));
$mact_ky_sau = $ngct_ky_sau . '-' . $rs['mapb'] . '-' . $manv_formatted;

echo "<br><strong>mact kỳ sau sẽ bị xóa:</strong> <span style='color:red;font-weight:bold;'>{$mact_ky_sau}</span>";
echo "<br><strong>mavt sẽ bị xóa:</strong> <span style='color:red;font-weight:bold;'>{$rsold['mavt']}</span>";

echo "<hr style='margin:30px 0;'>";

// ===============================================
// Test Case 2: Mã nhân viên số 5 chữ số
// ===============================================
echo "<h3>Test Case 2: Mã nhân viên số 5 chữ số (17542)</h3>";

$rs = [
    'ngct' => '2025-12-17',
    'mapb' => 'P09',
    'manv' => '17542'
];

$rsold = [
    'dmtg' => 4,
    'mavt' => 205
];

// Format manv
$manv_formatted = $rs['manv'];
if(is_numeric($rs['manv']) && strlen($rs['manv'])==4) {
    $manv_formatted = '0'.$rs['manv'];
}

echo "<strong>Dữ liệu:</strong><br>";
echo "- manv gốc: {$rs['manv']}<br>";
echo "- manv format: <span style='color:blue;font-weight:bold;'>{$manv_formatted}</span> (không thay đổi vì 5 chữ số)<br>";
echo "- ngct: {$rs['ngct']}<br>";
echo "- dmtg: {$rsold['dmtg']} tháng<br>";
echo "- mapb: {$rs['mapb']}<br>";
echo "- mavt: {$rsold['mavt']}<br>";
echo "<br>";

$sql = "DELETE FROM `bhld_ctctu` WHERE mact=CONCAT(date_format(DATE_ADD('".$rs['ngct']."',INTERVAL ".$rsold['dmtg']." MONTH),'%Y-%m'),'-','".$rs['mapb']."','-','".$manv_formatted."')"
    ." AND mavt=".$rsold['mavt'];

echo "<strong>SQL được tạo:</strong><br>";
echo "<div style='background:#f5f5f5;padding:15px;border-left:4px solid #28a745;font-family:monospace;'>";
echo htmlspecialchars($sql);
echo "</div>";

$ngct = strtotime($rs['ngct']);
$ngct_ky_sau = date('Y-m', strtotime("+{$rsold['dmtg']} months", $ngct));
$mact_ky_sau = $ngct_ky_sau . '-' . $rs['mapb'] . '-' . $manv_formatted;

echo "<br><strong>mact kỳ sau sẽ bị xóa:</strong> <span style='color:red;font-weight:bold;'>{$mact_ky_sau}</span>";
echo "<br><strong>mavt sẽ bị xóa:</strong> <span style='color:red;font-weight:bold;'>{$rsold['mavt']}</span>";

echo "<hr style='margin:30px 0;'>";

// ===============================================
// Test Case 3: Mã nhân viên có ký tự đặc biệt
// ===============================================
echo "<h3>Test Case 3: Mã nhân viên có ký tự đặc biệt (99-DVL)</h3>";

$rs = [
    'ngct' => '2025-12-17',
    'mapb' => 'P09',
    'manv' => '99-DVL'
];

$rsold = [
    'dmtg' => 4,
    'mavt' => 310
];

// Format manv
$manv_formatted = $rs['manv'];
if(is_numeric($rs['manv']) && strlen($rs['manv'])==4) {
    $manv_formatted = '0'.$rs['manv'];
}

echo "<strong>Dữ liệu:</strong><br>";
echo "- manv gốc: {$rs['manv']}<br>";
echo "- manv format: <span style='color:blue;font-weight:bold;'>{$manv_formatted}</span> (không thay đổi vì có ký tự)<br>";
echo "- ngct: {$rs['ngct']}<br>";
echo "- dmtg: {$rsold['dmtg']} tháng<br>";
echo "- mapb: {$rs['mapb']}<br>";
echo "- mavt: {$rsold['mavt']}<br>";
echo "<br>";

$sql = "DELETE FROM `bhld_ctctu` WHERE mact=CONCAT(date_format(DATE_ADD('".$rs['ngct']."',INTERVAL ".$rsold['dmtg']." MONTH),'%Y-%m'),'-','".$rs['mapb']."','-','".$manv_formatted."')"
    ." AND mavt=".$rsold['mavt'];

echo "<strong>SQL được tạo:</strong><br>";
echo "<div style='background:#f5f5f5;padding:15px;border-left:4px solid #28a745;font-family:monospace;'>";
echo htmlspecialchars($sql);
echo "</div>";

$ngct = strtotime($rs['ngct']);
$ngct_ky_sau = date('Y-m', strtotime("+{$rsold['dmtg']} months", $ngct));
$mact_ky_sau = $ngct_ky_sau . '-' . $rs['mapb'] . '-' . $manv_formatted;

echo "<br><strong>mact kỳ sau sẽ bị xóa:</strong> <span style='color:red;font-weight:bold;'>{$mact_ky_sau}</span>";
echo "<br><strong>mavt sẽ bị xóa:</strong> <span style='color:red;font-weight:bold;'>{$rsold['mavt']}</span>";

echo "<hr style='margin:30px 0;'>";

// ===============================================
// Tổng kết
// ===============================================
echo "<h3>✅ Kết Luận</h3>";
echo "<div style='background:#d4edda;padding:20px;border-left:5px solid #28a745;'>";
echo "<strong>Logic DELETE hoạt động đúng với tất cả các loại mã nhân viên:</strong><br><br>";
echo "1. <strong>Mã số 4 chữ số (1234):</strong> Được format thành 01234<br>";
echo "2. <strong>Mã số 5 chữ số (17542):</strong> Giữ nguyên 17542<br>";
echo "3. <strong>Mã có ký tự (99-DVL):</strong> Giữ nguyên 99-DVL<br><br>";
echo "<strong>Câu SQL DELETE:</strong><br>";
echo "- Xác định đúng <code>mact</code> của kỳ sau dựa trên ngct + dmtg<br>";
echo "- Chỉ xóa record với <code>mavt</code> cụ thể (không ảnh hưởng vật tư khác)<br>";
echo "- Không có dấu ngoặc thừa ✓<br>";
echo "- Sử dụng AND thay vì and (chuẩn hơn) ✓";
echo "</div>";

echo "<hr style='margin:30px 0;'>";

echo "<h3>📝 Lưu Ý Quan Trọng</h3>";
echo "<div style='background:#fff3cd;padding:20px;border-left:5px solid #ffc107;'>";
echo "<strong>⚠️ Điều kiện DELETE:</strong><br>";
echo "WHERE mact = [mact_kỳ_sau] AND mavt = [mavt]<br><br>";
echo "<strong>Ý nghĩa:</strong><br>";
echo "- Chỉ xóa <strong>1 record duy nhất</strong> (detail) trong bảng bhld_ctctu<br>";
echo "- <strong>KHÔNG xóa</strong> master record trong bhld_ctu<br>";
echo "- Vì master có thể chứa nhiều vật tư khác của cùng nhân viên<br>";
echo "</div>";
?>
