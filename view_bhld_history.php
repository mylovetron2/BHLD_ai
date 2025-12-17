<?php
/**
 * GIAO DIỆN XEM LỊCH SỬ THAY ĐỔI
 * 
 * Hiển thị lịch sử các thao tác INSERT, UPDATE, DELETE
 * trên bảng bhld_ctu và bhld_ctctu
 * 
 * Ngày tạo: 2025-12-15
 */

include("db.php");

// Sử dụng kết nối từ db.php
$con = $conn;

// Lấy tham số từ URL
$table = isset($_GET['table']) ? $_GET['table'] : 'bhld_ctu';
$record_id = isset($_GET['id']) ? trim($_GET['id']) : '';
$action_type = isset($_GET['action']) ? $_GET['action'] : '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// Validate table name
if (!in_array($table, ['bhld_ctu', 'bhld_ctctu'])) {
    $table = 'bhld_ctu';
}

$history_table = $table . '_history';
$offset = ($page - 1) * $limit;

// Build WHERE clause
$where_conditions = array();
if (!empty($record_id)) {
    if ($table == 'bhld_ctu') {
        $where_conditions[] = "record_id = '" . mysqli_real_escape_string($con, $record_id) . "'";
    } else {
        $where_conditions[] = "record_id_mact = '" . mysqli_real_escape_string($con, $record_id) . "'";
    }
}
if (!empty($action_type)) {
    $where_conditions[] = "action_type = '" . mysqli_real_escape_string($con, $action_type) . "'";
}

$where = '';
if (count($where_conditions) > 0) {
    $where = "WHERE " . implode(' AND ', $where_conditions);
}

// Query lấy dữ liệu
$sql = "SELECT * FROM `$history_table` $where ORDER BY action_time DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($con, $sql);

// Query đếm tổng số records
$count_sql = "SELECT COUNT(*) as total FROM `$history_table` $where";
$count_result = mysqli_query($con, $count_sql);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $limit);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử thay đổi - <?php echo strtoupper($table); ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-top: 0;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        .filter-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .filter-form label {
            display: inline-block;
            width: 120px;
            font-weight: bold;
            color: #555;
        }
        .filter-form select,
        .filter-form input {
            padding: 8px;
            margin: 5px 10px 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-width: 200px;
        }
        .filter-form button {
            padding: 8px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .filter-form button:hover {
            background: #45a049;
        }
        .stats {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .stats span {
            margin-right: 20px;
            font-weight: bold;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #4CAF50;
            color: white;
            font-weight: bold;
            position: sticky;
            top: 0;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .action-INSERT {
            background: #d4edda !important;
        }
        .action-UPDATE {
            background: #fff3cd !important;
        }
        .action-DELETE {
            background: #f8d7da !important;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 12px;
        }
        .badge-insert {
            background: #28a745;
            color: white;
        }
        .badge-update {
            background: #ffc107;
            color: #000;
        }
        .badge-delete {
            background: #dc3545;
            color: white;
        }
        pre {
            background: #f8f9fa;
            padding: 10px;
            overflow-x: auto;
            border-radius: 4px;
            font-size: 12px;
            margin: 5px 0;
        }
        .json-key {
            color: #0066cc;
            font-weight: bold;
        }
        .json-value {
            color: #d63384;
        }
        .changed-fields {
            color: #0066cc;
            font-weight: bold;
        }
        .pagination {
            margin: 20px 0;
            text-align: center;
        }
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 2px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
        }
        .pagination a:hover {
            background: #4CAF50;
            color: white;
        }
        .pagination .current {
            background: #4CAF50;
            color: white;
            font-weight: bold;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }
        .btn-clear {
            background: #6c757d;
            margin-left: 10px;
        }
        .btn-clear:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📖 Lịch sử thay đổi - <?php echo strtoupper($table); ?></h1>
        
        <!-- Form Filter -->
        <div class="filter-form">
            <form method="GET">
                <div style="margin-bottom: 10px;">
                    <label>📋 Bảng:</label>
                    <select name="table" onchange="this.form.submit()">
                        <option value="bhld_ctu" <?php echo $table=='bhld_ctu'?'selected':''; ?>>bhld_ctu (Chứng từ)</option>
                        <option value="bhld_ctctu" <?php echo $table=='bhld_ctctu'?'selected':''; ?>>bhld_ctctu (Chi tiết chứng từ)</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 10px;">
                    <label>🔍 Record ID:</label>
                    <input type="text" name="id" value="<?php echo htmlspecialchars($record_id); ?>" placeholder="Nhập mã chứng từ...">
                </div>
                
                <div style="margin-bottom: 10px;">
                    <label>⚡ Loại thao tác:</label>
                    <select name="action">
                        <option value="">Tất cả</option>
                        <option value="INSERT" <?php echo $action_type=='INSERT'?'selected':''; ?>>INSERT - Thêm mới</option>
                        <option value="UPDATE" <?php echo $action_type=='UPDATE'?'selected':''; ?>>UPDATE - Cập nhật</option>
                        <option value="DELETE" <?php echo $action_type=='DELETE'?'selected':''; ?>>DELETE - Xóa</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 10px;">
                    <label>📊 Hiển thị:</label>
                    <select name="limit">
                        <option value="50" <?php echo $limit==50?'selected':''; ?>>50 bản ghi</option>
                        <option value="100" <?php echo $limit==100?'selected':''; ?>>100 bản ghi</option>
                        <option value="200" <?php echo $limit==200?'selected':''; ?>>200 bản ghi</option>
                        <option value="500" <?php echo $limit==500?'selected':''; ?>>500 bản ghi</option>
                    </select>
                </div>
                
                <button type="submit">🔍 Lọc</button>
                <button type="button" class="btn-clear" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF']; ?>?table=<?php echo $table; ?>'">🔄 Xóa bộ lọc</button>
            </form>
        </div>

        <!-- Statistics -->
        <div class="stats">
            <span>📊 Tổng số: <?php echo number_format($total_records); ?> bản ghi</span>
            <span>📄 Trang: <?php echo $page; ?>/<?php echo $total_pages; ?></span>
            <span>📅 Cập nhật: <?php echo date('d/m/Y H:i:s'); ?></span>
        </div>

        <!-- Data Table -->
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">STT</th>
                        <th style="width: 150px;">Record ID</th>
                        <th style="width: 100px;">Thao tác</th>
                        <th style="width: 160px;">Thời gian</th>
                        <th style="width: 100px;">Username</th>
                        <th style="width: 150px;">Trường thay đổi</th>
                        <th>Dữ liệu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = $offset + 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $action_class = 'action-' . $row['action_type'];
                        $badge_class = 'badge-' . strtolower($row['action_type']);
                        
                        // Xử lý record_id tùy theo bảng
                        if ($table == 'bhld_ctu') {
                            $display_id = $row['record_id'];
                        } else {
                            $display_id = $row['record_id_mact'] . ' / ' . $row['record_id_mavt'];
                        }
                        ?>
                        <tr class="<?php echo $action_class; ?>">
                            <td><?php echo $stt++; ?></td>
                            <td><strong><?php echo htmlspecialchars($display_id); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $row['action_type']; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i:s', strtotime($row['action_time'])); ?></td>
                            <td><?php echo htmlspecialchars($row['username'] ?: 'N/A'); ?></td>
                            <td class="changed-fields">
                                <?php 
                                if (!empty($row['changed_fields'])) {
                                    echo htmlspecialchars($row['changed_fields']);
                                } else {
                                    echo '<span style="color:#999">-</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['old_data']): ?>
                                    <strong>📂 Dữ liệu cũ:</strong>
                                    <pre><?php 
                                        $old_json = json_decode($row['old_data'], true);
                                        echo json_encode($old_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                                    ?></pre>
                                <?php endif; ?>
                                
                                <?php if ($row['new_data']): ?>
                                    <strong>📁 Dữ liệu mới:</strong>
                                    <pre><?php 
                                        $new_json = json_decode($row['new_data'], true);
                                        echo json_encode($new_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                                    ?></pre>
                                <?php endif; ?>
                                
                                <?php if ($row['note']): ?>
                                    <strong>📝 Ghi chú:</strong> <em><?php echo htmlspecialchars($row['note']); ?></em>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php
                    // Build base URL with filters
                    $base_url = $_SERVER['PHP_SELF'] . '?table=' . $table;
                    if (!empty($record_id)) $base_url .= '&id=' . urlencode($record_id);
                    if (!empty($action_type)) $base_url .= '&action=' . urlencode($action_type);
                    $base_url .= '&limit=' . $limit;
                    
                    // Previous
                    if ($page > 1) {
                        echo '<a href="' . $base_url . '&page=' . ($page-1) . '">« Trước</a>';
                    }
                    
                    // Pages
                    $start = max(1, $page - 5);
                    $end = min($total_pages, $page + 5);
                    
                    if ($start > 1) {
                        echo '<a href="' . $base_url . '&page=1">1</a>';
                        if ($start > 2) echo '<span>...</span>';
                    }
                    
                    for ($i = $start; $i <= $end; $i++) {
                        if ($i == $page) {
                            echo '<span class="current">' . $i . '</span>';
                        } else {
                            echo '<a href="' . $base_url . '&page=' . $i . '">' . $i . '</a>';
                        }
                    }
                    
                    if ($end < $total_pages) {
                        if ($end < $total_pages - 1) echo '<span>...</span>';
                        echo '<a href="' . $base_url . '&page=' . $total_pages . '">' . $total_pages . '</a>';
                    }
                    
                    // Next
                    if ($page < $total_pages) {
                        echo '<a href="' . $base_url . '&page=' . ($page+1) . '">Sau »</a>';
                    }
                    ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="no-data">
                <h2>📭 Không có dữ liệu</h2>
                <p>Không tìm thấy lịch sử thay đổi nào với bộ lọc hiện tại.</p>
                <?php if (!empty($record_id) || !empty($action_type)): ?>
                    <button onclick="window.location.href='<?php echo $_SERVER['PHP_SELF']; ?>?table=<?php echo $table; ?>'" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Xóa bộ lọc
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Footer Info -->
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;">
            <h3>💡 Hướng dẫn sử dụng</h3>
            <ul style="list-style: none; padding: 0;">
                <li>✓ <strong>Màu xanh lá:</strong> Thao tác INSERT (Thêm mới)</li>
                <li>✓ <strong>Màu vàng:</strong> Thao tác UPDATE (Cập nhật)</li>
                <li>✓ <strong>Màu đỏ:</strong> Thao tác DELETE (Xóa)</li>
            </ul>
            <p><strong>Dữ liệu JSON:</strong> Hiển thị giá trị của các trường trước và sau khi thay đổi</p>
            <p><strong>Trường thay đổi:</strong> Danh sách các trường đã được sửa đổi trong thao tác UPDATE</p>
        </div>
    </div>
</body>
</html>
<?php
mysqli_close($con);
?>
