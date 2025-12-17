# HƯỚNG DẪN TẠO HỆ THỐNG AUDIT LOG VỚI MYSQL TRIGGERS

## 📋 MÔ TẢ TỔNG QUAN

Hệ thống audit log tự động ghi lại tất cả các thao tác INSERT, UPDATE, DELETE trên các bảng MySQL sử dụng Triggers. Không cần sửa code PHP hiện tại.

**Áp dụng cho:** 2 bảng `bhld_ctu` và `bhld_ctct` (Bảo hiểm lao động)

**Công nghệ:** MySQL Triggers + PHP + JSON

---

## 🎯 MỤC TIÊU

✅ Tự động ghi log mọi thao tác trên database  
✅ Lưu trữ dữ liệu cũ và mới dạng JSON  
✅ Theo dõi ai, khi nào, làm gì  
✅ Có thể truy vấn và khôi phục dữ liệu  
✅ Không cần sửa code hiện tại  

---

## 📦 CÁC THÀNH PHẦN

### 1. Bảng History (2 bảng)
- `bhld_ctu_history` - Lịch sử bảng bhld_ctu
- `bhld_ctct_history` - Lịch sử bảng bhld_ctct

### 2. MySQL Triggers (6 triggers)
- `bhld_ctu_after_insert` - Ghi log khi INSERT vào bhld_ctu
- `bhld_ctu_after_update` - Ghi log khi UPDATE bhld_ctu
- `bhld_ctu_before_delete` - Ghi log khi DELETE từ bhld_ctu
- `bhld_ctct_after_insert` - Ghi log khi INSERT vào bhld_ctct
- `bhld_ctct_after_update` - Ghi log khi UPDATE bhld_ctct
- `bhld_ctct_before_delete` - Ghi log khi DELETE từ bhld_ctct

### 3. PHP Files (3 files)
- `create_bhld_triggers.sql` - File SQL tạo bảng và triggers
- `setup_bhld_triggers.php` - Script cài đặt tự động
- `view_bhld_history.php` - Giao diện xem lịch sử

---

## 🔧 BƯỚC 1: TẠO CẤU TRÚC BẢNG

### Cấu trúc bảng History

```sql
CREATE TABLE IF NOT EXISTS `[TABLE_NAME]_history` (
    `stt` INT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY(`stt`),
    `record_id` INT NOT NULL COMMENT 'ID của record gốc',
    `action_type` ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
    `action_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `username` VARCHAR(100) DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `old_data` TEXT DEFAULT NULL COMMENT 'Dữ liệu cũ (JSON)',
    `new_data` TEXT DEFAULT NULL COMMENT 'Dữ liệu mới (JSON)',
    `changed_fields` TEXT DEFAULT NULL COMMENT 'Các trường thay đổi',
    `note` VARCHAR(255) DEFAULT NULL,
    
    INDEX `idx_record_id` (`record_id`),
    INDEX `idx_action_time` (`action_time`),
    INDEX `idx_action_type` (`action_type`),
    INDEX `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Thay thế:** `[TABLE_NAME]` bằng tên bảng của bạn (ví dụ: `bhld_ctu`)

---

## 🔧 BƯỚC 2: TẠO TRIGGERS

### Template Trigger cho INSERT

```sql
DELIMITER $$
CREATE TRIGGER `[TABLE_NAME]_after_insert` 
AFTER INSERT ON `[TABLE_NAME]`
FOR EACH ROW
BEGIN
    DECLARE v_new_data TEXT;
    
    -- Tạo JSON chứa tất cả fields của bảng
    SET v_new_data = JSON_OBJECT(
        'stt', NEW.stt,
        'field1', IFNULL(NEW.field1, ''),
        'field2', IFNULL(NEW.field2, ''),
        'field3', IFNULL(NEW.field3, 0)
        -- Thêm tất cả các field của bảng ở đây
    );
    
    INSERT INTO `[TABLE_NAME]_history` (
        `record_id`,
        `action_type`,
        `new_data`,
        `note`
    ) VALUES (
        NEW.stt,
        'INSERT',
        v_new_data,
        'Thêm mới bản ghi'
    );
END$$
DELIMITER ;
```

### Template Trigger cho UPDATE

```sql
DELIMITER $$
CREATE TRIGGER `[TABLE_NAME]_after_update` 
AFTER UPDATE ON `[TABLE_NAME]`
FOR EACH ROW
BEGIN
    DECLARE v_old_data TEXT;
    DECLARE v_new_data TEXT;
    DECLARE v_changed_fields TEXT;
    
    -- JSON dữ liệu cũ
    SET v_old_data = JSON_OBJECT(
        'stt', OLD.stt,
        'field1', IFNULL(OLD.field1, ''),
        'field2', IFNULL(OLD.field2, '')
    );
    
    -- JSON dữ liệu mới
    SET v_new_data = JSON_OBJECT(
        'stt', NEW.stt,
        'field1', IFNULL(NEW.field1, ''),
        'field2', IFNULL(NEW.field2, '')
    );
    
    -- Xác định các field đã thay đổi
    SET v_changed_fields = CONCAT_WS(', ',
        IF(OLD.field1 <> NEW.field1 OR (OLD.field1 IS NULL AND NEW.field1 IS NOT NULL) OR (OLD.field1 IS NOT NULL AND NEW.field1 IS NULL), 'field1', NULL),
        IF(OLD.field2 <> NEW.field2 OR (OLD.field2 IS NULL AND NEW.field2 IS NOT NULL) OR (OLD.field2 IS NOT NULL AND NEW.field2 IS NULL), 'field2', NULL)
    );
    
    -- Chỉ ghi log nếu có thay đổi
    IF v_changed_fields IS NOT NULL AND v_changed_fields <> '' THEN
        INSERT INTO `[TABLE_NAME]_history` (
            `record_id`,
            `action_type`,
            `old_data`,
            `new_data`,
            `changed_fields`,
            `note`
        ) VALUES (
            OLD.stt,
            'UPDATE',
            v_old_data,
            v_new_data,
            v_changed_fields,
            'Cập nhật bản ghi'
        );
    END IF;
END$$
DELIMITER ;
```

### Template Trigger cho DELETE

```sql
DELIMITER $$
CREATE TRIGGER `[TABLE_NAME]_before_delete` 
BEFORE DELETE ON `[TABLE_NAME]`
FOR EACH ROW
BEGIN
    DECLARE v_old_data TEXT;
    
    -- Lưu dữ liệu trước khi xóa
    SET v_old_data = JSON_OBJECT(
        'stt', OLD.stt,
        'field1', IFNULL(OLD.field1, ''),
        'field2', IFNULL(OLD.field2, '')
    );
    
    INSERT INTO `[TABLE_NAME]_history` (
        `record_id`,
        `action_type`,
        `old_data`,
        `note`
    ) VALUES (
        OLD.stt,
        'DELETE',
        v_old_data,
        'Xóa bản ghi'
    );
END$$
DELIMITER ;
```

---

## 🔧 BƯỚC 3: TẠO FILE SQL HOÀN CHỈNH

Tạo file `create_audit_triggers.sql` với nội dung:

```sql
-- ================================================================
-- TẠO HỆ THỐNG AUDIT LOG
-- ================================================================

-- 1. TẠO BẢNG HISTORY
CREATE TABLE IF NOT EXISTS `bhld_ctu_history` (
    -- Copy cấu trúc từ BƯỚC 1
);

CREATE TABLE IF NOT EXISTS `bhld_ctct_history` (
    -- Copy cấu trúc từ BƯỚC 1
);

-- 2. XÓA TRIGGERS CŨ (nếu có)
DROP TRIGGER IF EXISTS `bhld_ctu_after_insert`;
DROP TRIGGER IF EXISTS `bhld_ctu_after_update`;
DROP TRIGGER IF EXISTS `bhld_ctu_before_delete`;
DROP TRIGGER IF EXISTS `bhld_ctct_after_insert`;
DROP TRIGGER IF EXISTS `bhld_ctct_after_update`;
DROP TRIGGER IF EXISTS `bhld_ctct_before_delete`;

-- 3. TẠO TRIGGERS MỚI
-- Copy từ các template ở BƯỚC 2
-- Thay [TABLE_NAME] bằng bhld_ctu và bhld_ctct

-- 4. KIỂM TRA
SHOW TRIGGERS WHERE `Table` IN ('bhld_ctu', 'bhld_ctct');
```

**Quan trọng:** Phải thay thế tất cả các field trong JSON_OBJECT theo đúng cấu trúc bảng thực tế của bạn!

---

## 🔧 BƯỚC 4: TẠO SCRIPT CÀI ĐẶT PHP

Tạo file `setup_audit_triggers.php`:

```php
<?php
include("select_data.php"); // File kết nối database của bạn

$sql_file = 'create_audit_triggers.sql';
$sql_content = file_get_contents($sql_file);

if ($sql_content === false) {
    die("Không thể đọc file SQL");
}

// Xử lý và thực thi SQL
$sql_content = str_replace("\r\n", "\n", $sql_content);
$lines = explode("\n", $sql_content);
$sql_statements = array();
$current_statement = '';
$delimiter = ';';

foreach ($lines as $line) {
    $line = trim($line);
    
    // Bỏ qua comment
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
    
    // Kết thúc statement
    if (substr(rtrim($line), -strlen($delimiter)) == $delimiter) {
        $stmt = substr(trim($current_statement), 0, -strlen($delimiter));
        if (!empty(trim($stmt))) {
            $sql_statements[] = trim($stmt);
        }
        $current_statement = '';
    }
}

// Thực thi
echo "<h1>Cài đặt Audit Log System</h1>";
$success = 0;
$error = 0;

foreach ($sql_statements as $index => $statement) {
    if (mysqli_query($con, $statement)) {
        $success++;
        echo "<p style='color:green'>✓ Statement #" . ($index+1) . " OK</p>";
    } else {
        $error++;
        echo "<p style='color:red'>✗ Statement #" . ($index+1) . " ERROR: " . mysqli_error($con) . "</p>";
    }
}

echo "<h2>Kết quả: $success thành công, $error lỗi</h2>";

// Kiểm tra triggers
$result = mysqli_query($con, "SHOW TRIGGERS WHERE `Table` IN ('bhld_ctu', 'bhld_ctct')");
echo "<h2>Triggers đã tạo:</h2><ul>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>{$row['Trigger']} - {$row['Event']} - {$row['Table']}</li>";
}
echo "</ul>";
?>
```

---

## 🔧 BƯỚC 5: TẠO GIAO DIỆN XEM LỊCH SỬ

Tạo file `view_history.php`:

```php
<?php
include("select_data.php");

$table = isset($_GET['table']) ? $_GET['table'] : 'bhld_ctu';
$record_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$history_table = $table . '_history';

// WHERE clause
$where = '';
if ($record_id > 0) {
    $where = "WHERE record_id = $record_id";
}

// Query
$sql = "SELECT * FROM `$history_table` $where ORDER BY action_time DESC LIMIT 100";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lịch sử thay đổi</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #4CAF50; color: white; }
        .action-insert { background: #d4edda; }
        .action-update { background: #fff3cd; }
        .action-delete { background: #f8d7da; }
        pre { background: #f8f9fa; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Lịch sử thay đổi - <?php echo $table; ?></h1>
    
    <form method="GET">
        <input type="hidden" name="table" value="<?php echo $table; ?>">
        <label>Bảng:</label>
        <select name="table" onchange="this.form.submit()">
            <option value="bhld_ctu" <?php echo $table=='bhld_ctu'?'selected':''; ?>>bhld_ctu</option>
            <option value="bhld_ctct" <?php echo $table=='bhld_ctct'?'selected':''; ?>>bhld_ctct</option>
        </select>
        
        <label>Record ID:</label>
        <input type="number" name="id" value="<?php echo $record_id; ?>">
        <button type="submit">Lọc</button>
    </form>
    
    <table>
        <tr>
            <th>STT</th>
            <th>Record ID</th>
            <th>Thao tác</th>
            <th>Thời gian</th>
            <th>Username</th>
            <th>Trường thay đổi</th>
            <th>Dữ liệu</th>
        </tr>
        <?php
        $stt = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $action_class = 'action-' . strtolower($row['action_type']);
            ?>
            <tr class="<?php echo $action_class; ?>">
                <td><?php echo $stt++; ?></td>
                <td><?php echo $row['record_id']; ?></td>
                <td><strong><?php echo $row['action_type']; ?></strong></td>
                <td><?php echo $row['action_time']; ?></td>
                <td><?php echo $row['username'] ?: 'N/A'; ?></td>
                <td><?php echo $row['changed_fields'] ?: 'N/A'; ?></td>
                <td>
                    <?php if ($row['old_data']): ?>
                        <strong>Cũ:</strong>
                        <pre><?php echo json_encode(json_decode($row['old_data']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                    <?php endif; ?>
                    
                    <?php if ($row['new_data']): ?>
                        <strong>Mới:</strong>
                        <pre><?php echo json_encode(json_decode($row['new_data']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                    <?php endif; ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
```

---

## 📝 CHECKLIST TRIỂN KHAI

### Chuẩn bị
- [ ] Backup database trước khi thực hiện
- [ ] Xác định tên bảng cần audit
- [ ] Lấy danh sách tất cả các field của bảng
- [ ] Xác định field nào là primary key

### Tạo file
- [ ] Tạo file SQL với triggers (thay thế tên bảng và field)
- [ ] Tạo file PHP setup
- [ ] Tạo file PHP xem lịch sử

### Cài đặt
- [ ] Upload files lên server
- [ ] Chạy setup PHP hoặc import SQL
- [ ] Kiểm tra triggers: `SHOW TRIGGERS`
- [ ] Kiểm tra bảng history tồn tại

### Test
- [ ] Thử INSERT một record → Kiểm tra log
- [ ] Thử UPDATE một record → Kiểm tra log
- [ ] Thử DELETE một record → Kiểm tra log
- [ ] Xem lịch sử qua PHP interface

---

## ⚠️ LƯU Ý QUAN TRỌNG

### 1. Thay đổi Field Names
**PHẢI** thay thế tất cả field trong JSON_OBJECT theo cấu trúc bảng thực tế:

```sql
-- VÍ DỤ: Nếu bảng có các field: id, hoten, ngaysinh, chucvu
SET v_new_data = JSON_OBJECT(
    'id', NEW.id,
    'hoten', IFNULL(NEW.hoten, ''),
    'ngaysinh', IFNULL(NEW.ngaysinh, ''),
    'chucvu', IFNULL(NEW.chucvu, '')
);
```

### 2. Primary Key
Thay `stt` bằng primary key của bảng:
```sql
'record_id', NEW.stt  -- Nếu PK là 'stt'
'record_id', NEW.id   -- Nếu PK là 'id'
```

### 3. Kiểm tra Delimiter
Khi copy-paste SQL vào phpMyAdmin, có thể cần:
- Chọn "Delimiter" là `$$` trước khi execute
- Hoặc tách riêng từng trigger ra execute

### 4. Username và IP
Triggers không thể lấy session PHP:
- `username` và `ip_address` sẽ NULL khi thao tác từ SQL
- Chỉ ghi được khi thao tác qua PHP có set session

### 5. Performance
- Mỗi thao tác sẽ tốn thêm 1 INSERT vào bảng history
- Cân nhắc thêm index cho các trường hay query
- Nên archive/xóa dữ liệu cũ định kỳ

---

## 🔍 CÁCH LẤY DANH SÁCH FIELD CỦA BẢNG

### Cách 1: MySQL Query
```sql
DESCRIBE bhld_ctu;
-- Hoặc
SHOW COLUMNS FROM bhld_ctu;
```

### Cách 2: phpMyAdmin
1. Chọn database
2. Click vào tên bảng
3. Tab "Structure"
4. Copy tên các field

### Cách 3: PHP
```php
$result = mysqli_query($con, "DESCRIBE bhld_ctu");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . "\n";
}
```

---

## 💡 VÍ DỤ CỤ THỂ

Giả sử bảng `bhld_ctu` có cấu trúc:
```sql
CREATE TABLE bhld_ctu (
    stt INT PRIMARY KEY AUTO_INCREMENT,
    hoten VARCHAR(100),
    ngaysinh DATE,
    chucvu VARCHAR(50),
    donvi VARCHAR(100),
    sobhxh VARCHAR(20),
    mucluong DECIMAL(15,2)
);
```

Thì JSON_OBJECT sẽ là:
```sql
SET v_new_data = JSON_OBJECT(
    'stt', NEW.stt,
    'hoten', IFNULL(NEW.hoten, ''),
    'ngaysinh', IFNULL(NEW.ngaysinh, ''),
    'chucvu', IFNULL(NEW.chucvu, ''),
    'donvi', IFNULL(NEW.donvi, ''),
    'sobhxh', IFNULL(NEW.sobhxh, ''),
    'mucluong', IFNULL(NEW.mucluong, 0)
);
```

Và changed_fields:
```sql
SET v_changed_fields = CONCAT_WS(', ',
    IF(OLD.hoten <> NEW.hoten OR ..., 'hoten', NULL),
    IF(OLD.ngaysinh <> NEW.ngaysinh OR ..., 'ngaysinh', NULL),
    IF(OLD.chucvu <> NEW.chucvu OR ..., 'chucvu', NULL),
    IF(OLD.donvi <> NEW.donvi OR ..., 'donvi', NULL),
    IF(OLD.sobhxh <> NEW.sobhxh OR ..., 'sobhxh', NULL),
    IF(OLD.mucluong <> NEW.mucluong OR ..., 'mucluong', NULL)
);
```

---

## 🆘 TROUBLESHOOTING

### Lỗi: "Trigger already exists"
```sql
DROP TRIGGER IF EXISTS trigger_name;
```

### Lỗi: "Unknown column in NEW/OLD"
→ Kiểm tra tên field có đúng không

### Lỗi: "Syntax error near DELIMITER"
→ phpMyAdmin: Chọn delimiter là `$$` trước khi execute

### Không ghi log
→ Kiểm tra:
1. Trigger có tồn tại: `SHOW TRIGGERS`
2. Bảng history có tồn tại: `SHOW TABLES LIKE '%_history'`
3. User có quyền: `GRANT TRIGGER ON database.* TO user@localhost`

### Xem log lỗi MySQL
```sql
SHOW VARIABLES LIKE 'log_error';
```

---

## 📚 TÀI LIỆU THAM KHẢO

- MySQL Triggers: https://dev.mysql.com/doc/refman/8.0/en/triggers.html
- JSON Functions: https://dev.mysql.com/doc/refman/8.0/en/json-functions.html
- mysqli PHP: https://www.php.net/manual/en/book.mysqli.php

---

## ✅ KẾT LUẬN

Sau khi hoàn thành, hệ thống sẽ:
- ✅ Tự động ghi log mọi thay đổi
- ✅ Lưu trữ đầy đủ dữ liệu cũ/mới
- ✅ Có thể truy vấn lịch sử
- ✅ Không ảnh hưởng code hiện tại
- ✅ Có thể khôi phục dữ liệu

**Thời gian triển khai:** 30-60 phút (tùy số lượng bảng và field)

**Độ khó:** ⭐⭐⭐ (Trung bình - cần hiểu SQL và Triggers)

---

**Người tạo:** Auto-generated  
**Ngày tạo:** 2025-12-15  
**Phiên bản:** 1.0
