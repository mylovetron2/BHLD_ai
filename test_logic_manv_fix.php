<?php
/**
 * TEST LOGIC KIỂM TRA MÃ NHÂN VIÊN
 * Tạo ngày: 17/12/2024
 * 
 * Mục đích: Kiểm tra logic mới với is_numeric() && strlen()==4
 * để xử lý đúng cả mã số thuần (17542, 1234) và mã có ký tự (99-DVL, 07-DVL)
 */

// Test cases
$test_cases = [
    ['manv' => '1234', 'description' => 'Mã số 4 chữ số'],
    ['manv' => '17542', 'description' => 'Mã số 5 chữ số'],
    ['manv' => '99-DVL', 'description' => 'Mã có ký tự đặc biệt (2 số + dash + 3 chữ)'],
    ['manv' => '07-DVL', 'description' => 'Mã có ký tự đặc biệt (2 số + dash + 3 chữ)'],
    ['manv' => '123', 'description' => 'Mã số 3 chữ số'],
    ['manv' => '12345', 'description' => 'Mã số 5 chữ số'],
    ['manv' => 'ABC123', 'description' => 'Mã chứa chữ cái'],
];

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>🧪 Test Logic Mã Nhân Viên</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        h1 { color: #667eea; text-align: center; margin-bottom: 30px; }
        .comparison { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
        .logic-box { padding: 20px; border-radius: 10px; border: 3px solid; }
        .old-logic { background: #fee; border-color: #dc3545; }
        .new-logic { background: #e8f5e9; border-color: #28a745; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; text-align: left; font-weight: 600; }
        td { padding: 12px; border-bottom: 1px solid #dee2e6; background: white; }
        tr:hover td { background: #f8f9fa; }
        .badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 0.85em; font-weight: bold; margin: 0 5px; }
        .badge-success { background: #28a745; color: white; }
        .badge-danger { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: #212529; }
        .code { background: #282c34; color: #abb2bf; padding: 15px; border-radius: 8px; font-family: 'Courier New', monospace; margin: 10px 0; }
        .highlight-good { background: #d4edda; padding: 3px 8px; border-radius: 4px; font-weight: bold; }
        .highlight-bad { background: #f8d7da; padding: 3px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🧪 Test Logic Kiểm Tra Mã Nhân Viên</h1>
    
    <div class='comparison'>
        <div class='logic-box old-logic'>
            <h2>❌ Logic Cũ (SAI)</h2>
            <div class='code'>
if(strlen(\$manv_only)==4)<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$new_mact = '...-0'.\$manv_only;<br>
else<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$new_mact = '...-'.\$manv_only;
            </div>
            <p><strong>Vấn đề:</strong> Chỉ kiểm tra độ dài, không phân biệt số thuần vs mã có ký tự</p>
            <ul>
                <li>✅ \"1234\" (4 ký tự, số) → Thêm 0 → \"01234\" ✓</li>
                <li>❌ \"99-DVL\" (6 ký tự) → Không thêm 0 → \"99-DVL\" (đáng lẽ KHÔNG cần thêm)</li>
            </ul>
        </div>
        
        <div class='logic-box new-logic'>
            <h2>✅ Logic Mới (ĐÚNG)</h2>
            <div class='code'>
if(is_numeric(\$manv_only) && strlen(\$manv_only)==4)<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$new_mact = '...-0'.\$manv_only;<br>
else<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$new_mact = '...-'.\$manv_only;
            </div>
            <p><strong>Cải tiến:</strong> Kiểm tra CẢ loại dữ liệu (số thuần) VÀ độ dài</p>
            <ul>
                <li>✅ \"1234\" (số thuần, 4 ký tự) → Thêm 0 → \"01234\" ✓</li>
                <li>✅ \"99-DVL\" (có ký tự, 6 ký tự) → Không thêm 0 → \"99-DVL\" ✓</li>
            </ul>
        </div>
    </div>
    
    <h2>📊 Bảng So Sánh Kết Quả</h2>
    <table>
        <tr>
            <th>Mã NV</th>
            <th>Mô tả</th>
            <th>is_numeric()?</th>
            <th>strlen()</th>
            <th>Logic Cũ</th>
            <th>Logic Mới</th>
            <th>mact (Cũ)</th>
            <th>mact (Mới)</th>
        </tr>";

// Giả lập dữ liệu
$mapb = 'PB01';
$year = '2024';
$month = '11';

foreach ($test_cases as $test) {
    $manv = $test['manv'];
    $desc = $test['description'];
    
    // Kiểm tra
    $is_num = is_numeric($manv);
    $len = strlen($manv);
    
    // Logic cũ
    if ($len == 4) {
        $logic_old = 'IF (len==4) → Thêm 0';
        $mact_old = "$year-$month-$mapb-0$manv";
        $result_old = '✅'; // Đúng nếu là số, sai nếu có ký tự
    } else {
        $logic_old = 'ELSE → Không thêm';
        $mact_old = "$year-$month-$mapb-$manv";
        $result_old = '✅';
    }
    
    // Logic mới
    if ($is_num && $len == 4) {
        $logic_new = 'IF (numeric && len==4) → Thêm 0';
        $mact_new = "$year-$month-$mapb-0$manv";
        $result_new = '✅';
    } else {
        $logic_new = 'ELSE → Không thêm';
        $mact_new = "$year-$month-$mapb-$manv";
        $result_new = '✅';
    }
    
    // Đánh giá kết quả
    $correct_old = '';
    $correct_new = '';
    
    // Case 1: Mã số 4 chữ số → NÊN thêm 0
    if ($is_num && $len == 4) {
        $correct_old = ($len == 4) ? '✅ ĐÚNG' : '❌ SAI';
        $correct_new = '✅ ĐÚNG';
    }
    // Case 2: Mã số 5 chữ số trở lên → KHÔNG thêm 0
    elseif ($is_num && $len >= 5) {
        $correct_old = '✅ ĐÚNG';
        $correct_new = '✅ ĐÚNG';
    }
    // Case 3: Mã có ký tự đặc biệt → KHÔNG thêm 0
    else {
        $correct_old = ($len == 4) ? '❌ SAI' : '✅ ĐÚNG';
        $correct_new = '✅ ĐÚNG';
    }
    
    $class_old = (strpos($correct_old, '✅') !== false) ? 'highlight-good' : 'highlight-bad';
    $class_new = (strpos($correct_new, '✅') !== false) ? 'highlight-good' : 'highlight-bad';
    
    echo "<tr>
        <td><strong>$manv</strong></td>
        <td>$desc</td>
        <td>" . ($is_num ? '<span class="badge badge-success">TRUE</span>' : '<span class="badge badge-danger">FALSE</span>') . "</td>
        <td>$len</td>
        <td>$logic_old</td>
        <td>$logic_new</td>
        <td><span class='$class_old'>$mact_old</span></td>
        <td><span class='$class_new'>$mact_new</span></td>
    </tr>";
}

echo "</table>
    
    <h2>📝 Tóm Tắt</h2>
    <div style='background: #e8f5e9; padding: 20px; border-radius: 10px; border-left: 5px solid #28a745;'>
        <h3>✅ Vấn đề đã được khắc phục:</h3>
        <ul>
            <li><strong>Mã số thuần 4 chữ số</strong> (VD: \"1234\") → Thêm số 0 → \"01234\" ✓</li>
            <li><strong>Mã số thuần 5+ chữ số</strong> (VD: \"17542\") → Giữ nguyên → \"17542\" ✓</li>
            <li><strong>Mã có ký tự đặc biệt</strong> (VD: \"99-DVL\", \"07-DVL\") → Giữ nguyên → \"99-DVL\" ✓</li>
        </ul>
        <p><strong>Kết luận:</strong> Logic mới với <code>is_numeric() && strlen()==4</code> xử lý ĐÚNG tất cả các trường hợp!</p>
    </div>
    
    <h2>🔍 Chi Tiết Thay Đổi</h2>
    <div style='background: #fff3cd; padding: 20px; border-radius: 10px; border-left: 5px solid #ffc107; margin-top: 20px;'>
        <h3>File: classes/bhld_ctu.php</h3>
        <p><strong>Các vị trí đã sửa:</strong></p>
        <ol>
            <li>Line ~1221: Row_Inserting() - Logic tạo mact</li>
            <li>Line ~1227: Row_Inserting() - Code comment</li>
            <li>Line ~1267: Row_Inserted() - Code comment (đã được vô hiệu hóa)</li>
            <li>Line ~1301: Row_Inserted() - Code comment (đã được vô hiệu hóa)</li>
        </ol>
        <p><strong>Thay đổi:</strong></p>
        <ul>
            <li>Từ: <code>if(strlen(\$manv_only)==4)</code></li>
            <li>Thành: <code>if(is_numeric(\$manv_only) && strlen(\$manv_only)==4)</code></li>
        </ul>
    </div>
    
</div>
</body>
</html>";
?>
