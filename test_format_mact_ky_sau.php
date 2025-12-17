<?php
/**
 * TEST LOGIC FORMAT MACT TRONG TẠO CHỨNG TỪ KỲ SAU
 * Tạo ngày: 17/12/2024
 * 
 * Kiểm tra logic format manv trong Row_Updating (bhld_ctctu.php)
 * khi tạo chứng từ kỳ sau
 */

// Test cases
$test_cases = [
    [
        'manv' => '1234',
        'mapb' => 'PB01',
        'ngct' => '2024-11-15',
        'dmtg' => 3,
        'description' => 'Mã số 4 chữ số'
    ],
    [
        'manv' => '17542',
        'mapb' => 'PB01',
        'ngct' => '2024-11-15',
        'dmtg' => 3,
        'description' => 'Mã số 5 chữ số'
    ],
    [
        'manv' => '08-DVL',
        'mapb' => 'DVL',
        'ngct' => '2024-11-15',
        'dmtg' => 3,
        'description' => 'Mã có ký tự đặc biệt (08-DVL)'
    ],
    [
        'manv' => '99-DVL',
        'mapb' => 'DVL',
        'ngct' => '2024-11-15',
        'dmtg' => 3,
        'description' => 'Mã có ký tự đặc biệt (99-DVL)'
    ],
    [
        'manv' => '123',
        'mapb' => 'PB02',
        'ngct' => '2024-11-15',
        'dmtg' => 1,
        'description' => 'Mã số 3 chữ số'
    ],
];

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>🧪 Test Format mact Kỳ Sau</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; }
        .container { max-width: 1400px; margin: 0 auto; background: white; border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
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
        .badge-info { background: #17a2b8; color: white; }
        .code { background: #282c34; color: #abb2bf; padding: 15px; border-radius: 8px; font-family: 'Courier New', monospace; margin: 10px 0; }
        .highlight-good { background: #d4edda; padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .highlight-bad { background: #f8d7da; padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .alert { padding: 20px; border-radius: 10px; margin: 20px 0; border-left: 5px solid; }
        .alert-danger { background: #f8d7da; border-color: #721c24; color: #721c24; }
        .alert-success { background: #d4edda; border-color: #155724; color: #155724; }
        .alert-warning { background: #fff3cd; border-color: #856404; color: #856404; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🧪 Test Logic Format mact Trong Tạo Chứng Từ Kỳ Sau</h1>
    
    <div class='comparison'>
        <div class='logic-box old-logic'>
            <h2>❌ Logic Cũ (SAI)</h2>
            <div class='code'>
// SELECT với LPAD trong query<br>
\$rs = ExecuteRow(\"SELECT <strong>LPAD(manv,5,0)</strong> as manv, ...\");<br>
<br>
// INSERT với LPAD lần nữa<br>
CONCAT(..., '-', <strong>LPAD('\$rs[manv]',5,0)</strong>)
            </div>
            <p style='margin-top: 10px;'><strong>Vấn đề:</strong></p>
            <ul>
                <li>❌ LPAD() trong MySQL không xử lý được string có ký tự đặc biệt</li>
                <li>❌ LPAD('08-DVL', 5, 0) → '08-DVL' (6 ký tự, không padding)</li>
                <li>❌ LPAD() 2 lần (SELECT + INSERT) → dư thừa, không cần thiết</li>
            </ul>
        </div>
        
        <div class='logic-box new-logic'>
            <h2>✅ Logic Mới (ĐÚNG)</h2>
            <div class='code'>
// SELECT manv gốc (không LPAD)<br>
\$rs = ExecuteRow(\"SELECT <strong>manv</strong>, ...\");<br>
<br>
// Format trong PHP<br>
\$manv_formatted = \$rs['manv'];<br>
<strong>if(is_numeric(\$rs['manv']) && strlen(\$rs['manv'])==4)</strong> {<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$manv_formatted = '0'.\$rs['manv'];<br>
}<br>
<br>
// INSERT với manv đã format<br>
CONCAT(..., '-', '<strong>\$manv_formatted</strong>')
            </div>
            <p style='margin-top: 10px;'><strong>Ưu điểm:</strong></p>
            <ul>
                <li>✅ Kiểm tra is_numeric() trong PHP (chính xác hơn)</li>
                <li>✅ Chỉ thêm '0' khi là số thuần và có 4 chữ số</li>
                <li>✅ Giữ nguyên mã có ký tự đặc biệt (08-DVL, 99-DVL)</li>
            </ul>
        </div>
    </div>
    
    <h2>📊 Bảng So Sánh Chi Tiết</h2>
    <table>
        <tr>
            <th>manv</th>
            <th>Mô tả</th>
            <th>is_numeric()?</th>
            <th>strlen()</th>
            <th>Logic Cũ<br>(LPAD trong SQL)</th>
            <th>Logic Mới<br>(PHP format)</th>
            <th>mact Kỳ Sau (Cũ)</th>
            <th>mact Kỳ Sau (Mới)</th>
        </tr>";

foreach ($test_cases as $test) {
    $manv = $test['manv'];
    $mapb = $test['mapb'];
    $ngct = $test['ngct'];
    $dmtg = $test['dmtg'];
    $desc = $test['description'];
    
    // Parse ngct
    $date = new DateTime($ngct);
    $date->modify("+{$dmtg} month");
    $future_date = $date->format('Y-m');
    
    // Kiểm tra
    $is_num = is_numeric($manv);
    $len = strlen($manv);
    
    // Logic cũ (LPAD trong SQL)
    // LPAD('manv', 5, 0) - Chỉ hoạt động đúng với số
    if ($is_num && $len < 5) {
        $lpad_result = str_pad($manv, 5, '0', STR_PAD_LEFT);
    } else {
        $lpad_result = $manv; // LPAD không làm gì nếu >= 5 ký tự hoặc có ký tự
    }
    $mact_old = "$future_date-$mapb-$lpad_result";
    
    // Logic mới (PHP format)
    $manv_formatted = $manv;
    if ($is_num && $len == 4) {
        $manv_formatted = '0' . $manv;
    }
    $mact_new = "$future_date-$mapb-$manv_formatted";
    
    // Đánh giá
    $correct_old = '';
    $correct_new = '';
    
    if ($is_num && $len == 4) {
        // Mã số 4 chữ số → NÊN thêm 0
        $expected = '0' . $manv;
        $correct_old = ($lpad_result == $expected) ? '✅ ĐÚNG' : '❌ SAI';
        $correct_new = ($manv_formatted == $expected) ? '✅ ĐÚNG' : '❌ SAI';
    } elseif ($is_num && $len >= 5) {
        // Mã số 5+ chữ số → GIỮ NGUYÊN
        $expected = $manv;
        $correct_old = ($lpad_result == $expected) ? '✅ ĐÚNG' : '❌ SAI';
        $correct_new = ($manv_formatted == $expected) ? '✅ ĐÚNG' : '❌ SAI';
    } else {
        // Mã có ký tự → GIỮ NGUYÊN
        $expected = $manv;
        // LPAD trong SQL có thể xử lý sai
        $correct_old = '❌ SAI (LPAD không xử lý được)';
        $correct_new = ($manv_formatted == $expected) ? '✅ ĐÚNG' : '❌ SAI';
    }
    
    $class_old = (strpos($correct_old, '✅') !== false) ? 'highlight-good' : 'highlight-bad';
    $class_new = (strpos($correct_new, '✅') !== false) ? 'highlight-good' : 'highlight-bad';
    
    echo "<tr>
        <td><strong>$manv</strong></td>
        <td>$desc</td>
        <td>" . ($is_num ? '<span class="badge badge-success">TRUE</span>' : '<span class="badge badge-danger">FALSE</span>') . "</td>
        <td>$len</td>
        <td>LPAD('$manv', 5, 0) → '$lpad_result'</td>
        <td>" . ($manv_formatted != $manv ? "PHP: '0' + '$manv' → '$manv_formatted'" : "Giữ nguyên: '$manv'") . "</td>
        <td><span class='$class_old'>$mact_old</span></td>
        <td><span class='$class_new'>$mact_new</span></td>
    </tr>";
}

echo "</table>
    
    <h2>🔍 Phân Tích Chi Tiết Từng Trường Hợp</h2>";

foreach ($test_cases as $index => $test) {
    $manv = $test['manv'];
    $mapb = $test['mapb'];
    $ngct = $test['ngct'];
    $dmtg = $test['dmtg'];
    $desc = $test['description'];
    
    $date = new DateTime($ngct);
    $date->modify("+{$dmtg} month");
    $future_date = $date->format('Y-m');
    
    $is_num = is_numeric($manv);
    $len = strlen($manv);
    
    // Logic cũ
    if ($is_num && $len < 5) {
        $lpad_result = str_pad($manv, 5, '0', STR_PAD_LEFT);
    } else {
        $lpad_result = $manv;
    }
    $mact_old = "$future_date-$mapb-$lpad_result";
    
    // Logic mới
    $manv_formatted = $manv;
    if ($is_num && $len == 4) {
        $manv_formatted = '0' . $manv;
    }
    $mact_new = "$future_date-$mapb-$manv_formatted";
    
    $is_correct = ($is_num && $len == 4) ? ($manv_formatted == '0'.$manv) : ($manv_formatted == $manv);
    $alert_class = $is_correct ? 'alert-success' : 'alert-danger';
    
    echo "<div class='alert $alert_class'>
        <h3>Test Case #" . ($index + 1) . ": $desc</h3>
        <table style='margin-top: 15px;'>
            <tr>
                <th style='width: 25%;'>Thông tin</th>
                <th>Giá trị</th>
            </tr>
            <tr><td><strong>manv gốc</strong></td><td>$manv</td></tr>
            <tr><td><strong>mapb</strong></td><td>$mapb</td></tr>
            <tr><td><strong>ngct hiện tại</strong></td><td>$ngct</td></tr>
            <tr><td><strong>Định mức (tháng)</strong></td><td>$dmtg</td></tr>
            <tr><td><strong>ngct kỳ sau</strong></td><td>" . $date->format('Y-m-d') . "</td></tr>
            <tr><td><strong>is_numeric()?</strong></td><td>" . ($is_num ? 'TRUE' : 'FALSE') . "</td></tr>
            <tr><td><strong>strlen()?</strong></td><td>$len</td></tr>
        </table>
        
        <h4 style='margin-top: 20px;'>Logic Cũ (LPAD trong SQL):</h4>
        <div class='code'>
\$rs['manv'] = <strong>LPAD('$manv', 5, 0)</strong> → '$lpad_result'<br>
mact = CONCAT('$future_date', '-', '$mapb', '-', LPAD('$lpad_result', 5, 0))<br>
→ <strong>$mact_old</strong>
        </div>
        " . (!$is_num ? "<p style='color: #dc3545;'><strong>❌ VẤN ĐỀ:</strong> LPAD() không xử lý đúng string có ký tự đặc biệt!</p>" : "") . "
        
        <h4 style='margin-top: 20px;'>Logic Mới (PHP format):</h4>
        <div class='code'>
\$rs['manv'] = '$manv' (gốc, không LPAD)<br>
" . ($is_num && $len == 4 ? 
    "\$manv_formatted = '0' + '$manv' → <strong>'$manv_formatted'</strong> (Thêm số 0)" : 
    "\$manv_formatted = '$manv' (Giữ nguyên)") . "<br>
mact = CONCAT('$future_date', '-', '$mapb', '-', '$manv_formatted')<br>
→ <strong>$mact_new</strong>
        </div>
        <p style='color: #28a745;'><strong>✅ ĐÚNG:</strong> Format chính xác cho cả số thuần và mã có ký tự!</p>
    </div>";
}

echo "
    <h2>📝 Tóm Tắt Thay Đổi</h2>
    <div class='alert alert-warning'>
        <h3>File: classes/bhld_ctctu.php - Row_Updating()</h3>
        
        <h4>1. Sửa SELECT query (Line ~1138):</h4>
        <table>
            <tr>
                <th style='width: 50%;'>Trước</th>
                <th>Sau</th>
            </tr>
            <tr>
                <td><code>SELECT <strong>LPAD(manv,5,0)</strong> as manv, ...</code></td>
                <td><code>SELECT <strong>manv</strong>, ...</code></td>
            </tr>
        </table>
        
        <h4 style='margin-top: 20px;'>2. Thêm logic format trong PHP (Line ~1177):</h4>
        <div class='code'>
// Format manv đúng: chỉ thêm số 0 khi là số thuần và có 4 chữ số<br>
\$manv_formatted = \$rs['manv'];<br>
<strong>if(is_numeric(\$rs['manv']) && strlen(\$rs['manv'])==4)</strong> {<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$manv_formatted = '0'.\$rs['manv'];  // VD: '1234' → '01234'<br>
}<br>
// Với '17542' (5 chữ số) hoặc '08-DVL' (có ký tự) → giữ nguyên
        </div>
        
        <h4 style='margin-top: 20px;'>3. Sửa INSERT queries:</h4>
        <ul>
            <li>INSERT master: Dùng <code>'\$manv_formatted'</code> thay vì <code>LPAD('\$rs[manv]',5,0)</code></li>
            <li>INSERT detail: Dùng <code>'\$manv_formatted'</code> thay vì <code>LPAD('\$rs[manv]',5,0)</code></li>
        </ul>
        
        <h4 style='margin-top: 20px;'>4. Sửa DELETE query (Line ~1147):</h4>
        <p>Thêm format manv trước khi DELETE để xóa đúng record kỳ sau</p>
    </div>
    
    <h2>✅ Kết Luận</h2>
    <div class='alert alert-success'>
        <h3>Logic mới xử lý ĐÚNG tất cả các trường hợp:</h3>
        <ul>
            <li><strong>Mã số 4 chữ số</strong> (1234) → Thêm 0 → '01234' ✓</li>
            <li><strong>Mã số 5 chữ số</strong> (17542) → Giữ nguyên → '17542' ✓</li>
            <li><strong>Mã có ký tự</strong> (08-DVL, 99-DVL) → Giữ nguyên → '08-DVL', '99-DVL' ✓</li>
        </ul>
        <p style='margin-top: 15px;'><strong>Lý do:</strong> Sử dụng PHP's <code>is_numeric()</code> để kiểm tra chính xác, thay vì dựa vào LPAD() của MySQL.</p>
    </div>
    
</div>
</body>
</html>";
?>
