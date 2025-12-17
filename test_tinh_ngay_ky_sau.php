<?php
/**
 * TEST LOGIC TÍNH NGÀY KỲ SAU
 * Tạo ngày: 17/12/2024
 */

// Test cases
$test_cases = [
    [
        'manv' => '17542',
        'ngct' => '2024-11-15',  // Ngày chứng từ kỳ hiện tại
        'dmtg' => 3,              // Định mức 3 tháng
        'ngnhan' => '2024-11-15', // Ngày nhận
        'ngnhantt' => '2025-02-15', // Ngày hẹn trả (ngnhan + 3 tháng)
        'description' => 'Nhân viên 17542 - Định mức 3 tháng'
    ],
    [
        'manv' => '08-DVL',
        'ngct' => '2024-11-01',
        'dmtg' => 1,
        'ngnhan' => '2024-11-01',
        'ngnhantt' => '2024-12-01',
        'description' => 'Nhân viên 08-DVL - Định mức 1 tháng'
    ],
    [
        'manv' => '99-DVL',
        'ngct' => '2024-10-20',
        'dmtg' => 6,
        'ngnhan' => '2024-10-20',
        'ngnhantt' => '2025-04-20',
        'description' => 'Nhân viên 99-DVL - Định mức 6 tháng'
    ],
];

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>🧪 Test Tính Ngày Kỳ Sau</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; }
        .container { max-width: 1500px; margin: 0 auto; background: white; border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        h1 { color: #667eea; text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; text-align: left; font-weight: 600; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid #dee2e6; background: white; font-size: 13px; }
        tr:hover td { background: #f8f9fa; }
        .alert { padding: 20px; border-radius: 10px; margin: 20px 0; border-left: 5px solid; }
        .alert-info { background: #d1ecf1; border-color: #0c5460; color: #0c5460; }
        .alert-warning { background: #fff3cd; border-color: #856404; color: #856404; }
        .alert-success { background: #d4edda; border-color: #155724; color: #155724; }
        .code { background: #282c34; color: #abb2bf; padding: 15px; border-radius: 8px; font-family: 'Courier New', monospace; margin: 10px 0; }
        .highlight-good { background: #d4edda; padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .highlight-bad { background: #f8d7da; padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .section { background: #f8f9fa; padding: 25px; border-radius: 15px; margin: 25px 0; border-left: 5px solid #667eea; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🧪 Test Logic Tính Ngày Cho Chứng Từ Kỳ Sau</h1>
    
    <div class='alert alert-info'>
        <h3>❓ Câu hỏi cần trả lời:</h3>
        <p><strong>Khi tạo chứng từ kỳ sau, ngày (ngct) của kỳ sau NÊN được tính như thế nào?</strong></p>
        <br>
        <p><strong>Option 1:</strong> ngct_kỳ_sau = ngct_hiện_tại + dmtg tháng</p>
        <p><strong>Option 2:</strong> ngct_kỳ_sau = ngnhantt_hiện_tại (ngày hẹn trả)</p>
        <p><strong>Option 3:</strong> Khác?</p>
    </div>
    
    <h2>📊 Phân Tích Chi Tiết Từng Trường Hợp</h2>";

foreach ($test_cases as $index => $test) {
    echo "<div class='section'>
        <h3>Test Case #" . ($index + 1) . ": {$test['description']}</h3>
        
        <h4>Thông tin kỳ hiện tại:</h4>
        <table>
            <tr>
                <th>Field</th>
                <th>Giá trị</th>
                <th>Ý nghĩa</th>
            </tr>
            <tr>
                <td><strong>manv</strong></td>
                <td>{$test['manv']}</td>
                <td>Mã nhân viên</td>
            </tr>
            <tr>
                <td><strong>ngct</strong></td>
                <td>{$test['ngct']}</td>
                <td>Ngày chứng từ (master)</td>
            </tr>
            <tr>
                <td><strong>ngnhan</strong></td>
                <td>{$test['ngnhan']}</td>
                <td>Ngày nhận thiết bị (detail)</td>
            </tr>
            <tr>
                <td><strong>ngnhantt</strong></td>
                <td>{$test['ngnhantt']}</td>
                <td>Ngày hẹn trả thiết bị (ngnhan + dmtg)</td>
            </tr>
            <tr>
                <td><strong>dmtg</strong></td>
                <td>{$test['dmtg']} tháng</td>
                <td>Định mức thời gian</td>
            </tr>
        </table>
        
        <h4>Tính toán ngày cho kỳ sau:</h4>";
    
    // Option 1: Dùng ngct + dmtg
    $date1 = new DateTime($test['ngct']);
    $date1->modify("+{$test['dmtg']} month");
    $ngct_option1 = $date1->format('Y-m-d');
    $mact_option1 = $date1->format('Y-m');
    
    // Option 2: Dùng ngnhantt
    $date2 = new DateTime($test['ngnhantt']);
    $ngct_option2 = $date2->format('Y-m-d');
    $mact_option2 = $date2->format('Y-m');
    
    // Option 3: Dùng ngnhantt (format chỉ năm-tháng)
    $date3 = new DateTime($test['ngnhantt']);
    // Lấy ngày đầu tháng
    $date3->modify('first day of this month');
    $ngct_option3 = $date3->format('Y-m-d');
    $mact_option3 = $date3->format('Y-m');
    
    echo "<table>
            <tr>
                <th style='width: 20%;'>Option</th>
                <th style='width: 30%;'>Công thức</th>
                <th style='width: 20%;'>ngct kỳ sau</th>
                <th style='width: 20%;'>mact (Năm-Tháng)</th>
                <th style='width: 10%;'>Đúng?</th>
            </tr>
            <tr>
                <td><strong>Option 1</strong><br>(Code hiện tại)</td>
                <td>
                    <code>DATE_ADD('{$test['ngct']}', {$test['dmtg']} MONTH)</code><br>
                    <small>Dùng ngày chứng từ hiện tại + dmtg</small>
                </td>
                <td><span class='highlight-good'>$ngct_option1</span></td>
                <td>$mact_option1</td>
                <td>✓ ?</td>
            </tr>
            <tr>
                <td><strong>Option 2</strong></td>
                <td>
                    <code>ngnhantt = '{$test['ngnhantt']}'</code><br>
                    <small>Dùng ngày hẹn trả (đã tính sẵn)</small>
                </td>
                <td><span class='highlight-good'>$ngct_option2</span></td>
                <td>$mact_option2</td>
                <td>✓ ?</td>
            </tr>
            <tr>
                <td><strong>Option 3</strong></td>
                <td>
                    <code>Ngày 01/{$mact_option3}</code><br>
                    <small>Lấy tháng từ ngnhantt, set ngày = 01</small>
                </td>
                <td><span class='highlight-good'>$ngct_option3</span></td>
                <td>$mact_option3</td>
                <td>?</td>
            </tr>
        </table>
        
        <div class='alert alert-warning'>
            <strong>❓ Câu hỏi:</strong> Option nào là ĐÚNG theo nghiệp vụ của bạn?
            <br><br>
            <strong>Option 1:</strong> Giữ nguyên ngày (15) qua các kỳ → 15/11/2024 → 15/02/2025 → 15/05/2025<br>
            <strong>Option 2:</strong> Giữ nguyên ngày, giống Option 1 (vì ngnhantt = ngct + dmtg)<br>
            <strong>Option 3:</strong> Luôn bắt đầu đầu tháng → 15/11/2024 → 01/02/2025 → 01/08/2025
        </div>
    </div>";
}

echo "
    <h2>🔍 Phân Tích Code Hiện Tại</h2>
    <div class='section'>
        <h3>File: classes/bhld_ctctu.php - Row_Updating()</h3>
        
        <h4>Code đang dùng (Line ~1188-1195):</h4>
        <div class='code'>
// INSERT master record cho kỳ kế tiếp<br>
\$sql=\"INSERT IGNORE INTO `bhld_ctu`(`mact`, `manv`, `ngct`, `mapb`, `ghichu`, `madm`)<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;VALUES(CONCAT(<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;date_format(<strong>DATE_ADD('\$ngaynhan_future', INTERVAL \$dmtg MONTH)</strong>, '%Y-%m'),<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'-', '\$mapb', '-', '\$manv_formatted'<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;),<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'\$manv',<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>DATE_ADD('\$ngaynhan_future', INTERVAL \$dmtg MONTH)</strong>,  ← ngct kỳ sau<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'\$mapb', '\$ghichu', '\$madm')\";<br>
        </div>
        
        <p><strong>\$ngaynhan_future</strong> được xác định như sau:</p>
        <div class='code'>
if(isset(\$_SESSION['ngaynhan']) && \$_SESSION['ngaynhan']!='') {<br>
&nbsp;&nbsp;&nbsp;&nbsp;// Convert session date: dd/mm/yyyy → yyyy-mm-dd<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$ngaytemp = explode('/', \$_SESSION['ngaynhan']);<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$ngaynhan_future = \$ngaytemp[2].'-'.\$ngaytemp[1].'-'.\$ngaytemp[0];<br>
} else {<br>
&nbsp;&nbsp;&nbsp;&nbsp;// Nếu không có session, dùng ngày từ master<br>
&nbsp;&nbsp;&nbsp;&nbsp;\$ngaynhan_future = <strong>\$rs['ngct']</strong>;  ← Đang dùng ngày chứng từ hiện tại<br>
}<br>
        </div>
        
        <h4>Vấn đề có thể là:</h4>
        <ul>
            <li><strong>Trường hợp 1:</strong> Nếu không có session → Dùng \$rs['ngct'] (ngày chứng từ hiện tại)</li>
            <li><strong>Trường hợp 2:</strong> Nếu có session → Dùng ngày user nhập (có thể không khớp với ngnhantt)</li>
        </ul>
    </div>
    
    <h2>💡 Đề Xuất Giải Pháp</h2>
    <div class='alert alert-success'>
        <h3>Option A: Dùng ngnhantt thay vì ngct (KHUYẾN NGHỊ nếu logic nghiệp vụ là liên tục)</h3>
        <p><strong>Ý tưởng:</strong> Kỳ sau bắt đầu từ ngày hẹn trả của kỳ hiện tại</p>
        <div class='code'>
// Thay vì:<br>
\$ngaynhan_future = \$rs['ngct'];<br>
<br>
// Dùng:<br>
\$ngaynhan_future = \$rsnew['ngnhantt'];  // Ngày hẹn trả vừa tính ở trên<br>
// Hoặc:<br>
\$ngaynhan_future = date('Y-m-d', strtotime(\$rs['ngct'].' + '.\$rsold['dmtg'].' month'));
        </div>
        
        <h3>Option B: Giữ nguyên logic, nhưng không dùng session (nếu logic hiện tại đúng)</h3>
        <p><strong>Ý tưởng:</strong> Luôn dùng ngày từ master record, bỏ qua session</p>
        <div class='code'>
// Bỏ check session, luôn dùng ngày master<br>
\$ngaynhan_future = \$rs['ngct'];
        </div>
        
        <h3>Option C: Sử dụng ngày đầu tháng</h3>
        <p><strong>Ý tưởng:</strong> Kỳ sau luôn bắt đầu ngày 01 của tháng hẹn trả</p>
        <div class='code'>
// Tính tháng hẹn trả<br>
\$date = new DateTime(\$rs['ngct']);<br>
\$date->modify('+'.\$rsold['dmtg'].' month');<br>
\$date->modify('first day of this month');<br>
\$ngaynhan_future = \$date->format('Y-m-d');
        </div>
    </div>
    
    <h2>📝 Hành Động Tiếp Theo</h2>
    <div class='alert alert-warning'>
        <h3>Vui lòng cho biết:</h3>
        <ol>
            <li><strong>Ví dụ cụ thể</strong> về ngày đang bị sai (Input và Output mong muốn)</li>
            <li><strong>Logic nghiệp vụ</strong> của bạn là gì:
                <ul>
                    <li>Kỳ sau bắt đầu từ ngày hẹn trả?</li>
                    <li>Kỳ sau bắt đầu từ ngày chứng từ + dmtg?</li>
                    <li>Luôn bắt đầu đầu tháng?</li>
                </ul>
            </li>
            <li><strong>Session 'ngaynhan'</strong> có được dùng không? Nếu có, mục đích là gì?</li>
        </ol>
    </div>
    
</div>
</body>
</html>";
?>
