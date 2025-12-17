-- ================================================================
-- HỆ THỐNG AUDIT LOG CHO BẢNG bhld_ctu và bhld_ctctu
-- Tự động ghi lại mọi thao tác INSERT, UPDATE, DELETE
-- Ngày tạo: 2025-12-15
-- ================================================================

-- ================================================================
-- BƯỚC 1: TẠO BẢNG HISTORY
-- ================================================================

-- Bảng lịch sử cho bhld_ctu
CREATE TABLE IF NOT EXISTS `bhld_ctu_history` (
    `stt` INT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY(`stt`),
    `record_id` VARCHAR(50) NOT NULL COMMENT 'Mã chứng từ gốc',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Lịch sử thay đổi bảng bhld_ctu';

-- Bảng lịch sử cho bhld_ctctu
CREATE TABLE IF NOT EXISTS `bhld_ctctu_history` (
    `stt` INT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY(`stt`),
    `record_id_mact` VARCHAR(50) NOT NULL COMMENT 'Mã chứng từ',
    `record_id_mavt` INT NOT NULL COMMENT 'Mã vật tư',
    `action_type` ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
    `action_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `username` VARCHAR(100) DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `old_data` TEXT DEFAULT NULL COMMENT 'Dữ liệu cũ (JSON)',
    `new_data` TEXT DEFAULT NULL COMMENT 'Dữ liệu mới (JSON)',
    `changed_fields` TEXT DEFAULT NULL COMMENT 'Các trường thay đổi',
    `note` VARCHAR(255) DEFAULT NULL,
    
    INDEX `idx_record_id_mact` (`record_id_mact`),
    INDEX `idx_record_id_mavt` (`record_id_mavt`),
    INDEX `idx_action_time` (`action_time`),
    INDEX `idx_action_type` (`action_type`),
    INDEX `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Lịch sử thay đổi bảng bhld_ctctu';

-- ================================================================
-- BƯỚC 2: XÓA TRIGGERS CŨ (NẾU CÓ)
-- ================================================================

DROP TRIGGER IF EXISTS `bhld_ctu_after_insert`;
DROP TRIGGER IF EXISTS `bhld_ctu_after_update`;
DROP TRIGGER IF EXISTS `bhld_ctu_before_delete`;
DROP TRIGGER IF EXISTS `bhld_ctctu_after_insert`;
DROP TRIGGER IF EXISTS `bhld_ctctu_after_update`;
DROP TRIGGER IF EXISTS `bhld_ctctu_before_delete`;

-- ================================================================
-- BƯỚC 3: TẠO TRIGGERS CHO BẢNG bhld_ctu
-- ================================================================

-- TRIGGER: INSERT vào bhld_ctu
DELIMITER $$
CREATE TRIGGER `bhld_ctu_after_insert` 
AFTER INSERT ON `bhld_ctu`
FOR EACH ROW
BEGIN
    DECLARE v_new_data TEXT;
    
    -- Tạo JSON đơn giản (không escape, MySQL tự xử lý)
    SET v_new_data = CONCAT(
        'mact:', IFNULL(NEW.mact, ''), ' | ',
        'ngct:', IFNULL(NEW.ngct, ''), ' | ',
        'mapb:', IFNULL(NEW.mapb, ''), ' | ',
        'manv:', IFNULL(NEW.manv, ''), ' | ',
        'ghichu:', IFNULL(NEW.ghichu, ''), ' | ',
        'madm:', IFNULL(NEW.madm, '')
    );
    
    INSERT INTO `bhld_ctu_history` (
        `record_id`,
        `action_type`,
        `new_data`,
        `note`
    ) VALUES (
        NEW.mact,
        'INSERT',
        v_new_data,
        'Thêm mới chứng từ'
    );
END$$
DELIMITER ;

-- TRIGGER: UPDATE bhld_ctu
DELIMITER $$
CREATE TRIGGER `bhld_ctu_after_update` 
AFTER UPDATE ON `bhld_ctu`
FOR EACH ROW
BEGIN
    DECLARE v_old_data TEXT;
    DECLARE v_new_data TEXT;
    DECLARE v_changed_fields TEXT;
    
    -- Dữ liệu cũ (format đơn giản)
    SET v_old_data = CONCAT(
        'mact:', IFNULL(OLD.mact, ''), ' | ',
        'ngct:', IFNULL(OLD.ngct, ''), ' | ',
        'mapb:', IFNULL(OLD.mapb, ''), ' | ',
        'manv:', IFNULL(OLD.manv, ''), ' | ',
        'ghichu:', IFNULL(OLD.ghichu, ''), ' | ',
        'madm:', IFNULL(OLD.madm, '')
    );
    
    -- Dữ liệu mới (format đơn giản)
    SET v_new_data = CONCAT(
        'mact:', IFNULL(NEW.mact, ''), ' | ',
        'ngct:', IFNULL(NEW.ngct, ''), ' | ',
        'mapb:', IFNULL(NEW.mapb, ''), ' | ',
        'manv:', IFNULL(NEW.manv, ''), ' | ',
        'ghichu:', IFNULL(NEW.ghichu, ''), ' | ',
        'madm:', IFNULL(NEW.madm, '')
    );
    
    -- Xác định các field đã thay đổi
    SET v_changed_fields = CONCAT_WS(', ',
        IF(IFNULL(OLD.mact, '') <> IFNULL(NEW.mact, ''), 'mact', NULL),
        IF(IFNULL(OLD.ngct, '') <> IFNULL(NEW.ngct, ''), 'ngct', NULL),
        IF(IFNULL(OLD.mapb, '') <> IFNULL(NEW.mapb, ''), 'mapb', NULL),
        IF(IFNULL(OLD.manv, '') <> IFNULL(NEW.manv, ''), 'manv', NULL),
        IF(IFNULL(OLD.ghichu, '') <> IFNULL(NEW.ghichu, ''), 'ghichu', NULL),
        IF(IFNULL(OLD.madm, '') <> IFNULL(NEW.madm, ''), 'madm', NULL)
    );
    
    -- Luôn ghi log (bỏ điều kiện IF để test)
    INSERT INTO `bhld_ctu_history` (
        `record_id`,
        `action_type`,
        `old_data`,
        `new_data`,
        `changed_fields`,
        `note`
    ) VALUES (
        OLD.mact,
        'UPDATE',
        v_old_data,
        v_new_data,
        v_changed_fields,
        'Cập nhật chứng từ'
    );
END$$
DELIMITER ;

-- TRIGGER: DELETE từ bhld_ctu
DELIMITER $$
CREATE TRIGGER `bhld_ctu_before_delete` 
BEFORE DELETE ON `bhld_ctu`
FOR EACH ROW
BEGIN
    DECLARE v_old_data TEXT;
    
    -- Lưu dữ liệu trước khi xóa (format đơn giản)
    SET v_old_data = CONCAT(
        'mact:', IFNULL(OLD.mact, ''), ' | ',
        'ngct:', IFNULL(OLD.ngct, ''), ' | ',
        'mapb:', IFNULL(OLD.mapb, ''), ' | ',
        'manv:', IFNULL(OLD.manv, ''), ' | ',
        'ghichu:', IFNULL(OLD.ghichu, ''), ' | ',
        'madm:', IFNULL(OLD.madm, '')
    );
    
    INSERT INTO `bhld_ctu_history` (
        `record_id`,
        `action_type`,
        `old_data`,
        `note`
    ) VALUES (
        OLD.mact,
        'DELETE',
        v_old_data,
        'Xóa chứng từ'
    );
END$$
DELIMITER ;

-- ================================================================
-- BƯỚC 4: TẠO TRIGGERS CHO BẢNG bhld_ctctu
-- ================================================================

-- TRIGGER: INSERT vào bhld_ctctu
DELIMITER $$
CREATE TRIGGER `bhld_ctctu_after_insert` 
AFTER INSERT ON `bhld_ctctu`
FOR EACH ROW
BEGIN
    DECLARE v_new_data TEXT;
    
    -- Tạo format đơn giản
    SET v_new_data = CONCAT(
        'mact:', IFNULL(NEW.mact, ''), ' | ',
        'mavt:', IFNULL(NEW.mavt, 0), ' | ',
        'dmtg:', IFNULL(NEW.dmtg, 0), ' | ',
        'sl:', IFNULL(NEW.sl, 0), ' | ',
        'ngnhan:', IFNULL(NEW.ngnhan, ''), ' | ',
        'ngnhantt:', IFNULL(NEW.ngnhantt, '')
    );
    
    INSERT INTO `bhld_ctctu_history` (
        `record_id_mact`,
        `record_id_mavt`,
        `action_type`,
        `new_data`,
        `note`
    ) VALUES (
        NEW.mact,
        NEW.mavt,
        'INSERT',
        v_new_data,
        'Thêm mới chi tiết chứng từ'
    );
END$$
DELIMITER ;

-- TRIGGER: UPDATE bhld_ctctu
DELIMITER $$
CREATE TRIGGER `bhld_ctctu_after_update` 
AFTER UPDATE ON `bhld_ctctu`
FOR EACH ROW
BEGIN
    DECLARE v_old_data TEXT;
    DECLARE v_new_data TEXT;
    DECLARE v_changed_fields TEXT;
    
    -- Dữ liệu cũ (format đơn giản)
    SET v_old_data = CONCAT(
        'mact:', IFNULL(OLD.mact, ''), ' | ',
        'mavt:', IFNULL(OLD.mavt, 0), ' | ',
        'dmtg:', IFNULL(OLD.dmtg, 0), ' | ',
        'sl:', IFNULL(OLD.sl, 0), ' | ',
        'ngnhan:', IFNULL(OLD.ngnhan, ''), ' | ',
        'ngnhantt:', IFNULL(OLD.ngnhantt, '')
    );
    
    -- Dữ liệu mới (format đơn giản)
    SET v_new_data = CONCAT(
        'mact:', IFNULL(NEW.mact, ''), ' | ',
        'mavt:', IFNULL(NEW.mavt, 0), ' | ',
        'dmtg:', IFNULL(NEW.dmtg, 0), ' | ',
        'sl:', IFNULL(NEW.sl, 0), ' | ',
        'ngnhan:', IFNULL(NEW.ngnhan, ''), ' | ',
        'ngnhantt:', IFNULL(NEW.ngnhantt, '')
    );
    
    -- Xác định các field đã thay đổi
    SET v_changed_fields = CONCAT_WS(', ',
        IF(IFNULL(OLD.mact, '') <> IFNULL(NEW.mact, ''), 'mact', NULL),
        IF(IFNULL(OLD.mavt, 0) <> IFNULL(NEW.mavt, 0), 'mavt', NULL),
        IF(IFNULL(OLD.dmtg, 0) <> IFNULL(NEW.dmtg, 0), 'dmtg', NULL),
        IF(IFNULL(OLD.sl, 0) <> IFNULL(NEW.sl, 0), 'sl', NULL),
        IF(IFNULL(OLD.ngnhan, '') <> IFNULL(NEW.ngnhan, ''), 'ngnhan', NULL),
        IF(IFNULL(OLD.ngnhantt, '') <> IFNULL(NEW.ngnhantt, ''), 'ngnhantt', NULL)
    );
    
    -- Luôn ghi log (bỏ điều kiện IF để test)
    INSERT INTO `bhld_ctctu_history` (
        `record_id_mact`,
        `record_id_mavt`,
        `action_type`,
        `old_data`,
        `new_data`,
        `changed_fields`,
        `note`
    ) VALUES (
        OLD.mact,
        OLD.mavt,
        'UPDATE',
        v_old_data,
        v_new_data,
        v_changed_fields,
        'Cập nhật chi tiết chứng từ'
    );
END$$
DELIMITER ;

-- TRIGGER: DELETE từ bhld_ctctu
DELIMITER $$
CREATE TRIGGER `bhld_ctctu_before_delete` 
BEFORE DELETE ON `bhld_ctctu`
FOR EACH ROW
BEGIN
    DECLARE v_old_data TEXT;
    
    -- Lưu dữ liệu trước khi xóa (format đơn giản)
    SET v_old_data = CONCAT(
        'mact:', IFNULL(OLD.mact, ''), ' | ',
        'mavt:', IFNULL(OLD.mavt, 0), ' | ',
        'dmtg:', IFNULL(OLD.dmtg, 0), ' | ',
        'sl:', IFNULL(OLD.sl, 0), ' | ',
        'ngnhan:', IFNULL(OLD.ngnhan, ''), ' | ',
        'ngnhantt:', IFNULL(OLD.ngnhantt, '')
    );
    
    INSERT INTO `bhld_ctctu_history` (
        `record_id_mact`,
        `record_id_mavt`,
        `action_type`,
        `old_data`,
        `note`
    ) VALUES (
        OLD.mact,
        OLD.mavt,
        'DELETE',
        v_old_data,
        'Xóa chi tiết chứng từ'
    );
END$$
DELIMITER ;

-- ================================================================
-- BƯỚC 5: KIỂM TRA TRIGGERS ĐÃ TẠO
-- ================================================================

-- Xem danh sách triggers vừa tạo
SHOW TRIGGERS WHERE `Table` IN ('bhld_ctu', 'bhld_ctctu');

-- Kiểm tra cấu trúc bảng history
DESCRIBE bhld_ctu_history;
DESCRIBE bhld_ctctu_history;

-- ================================================================
-- HOÀN THÀNH
-- ================================================================
-- Hệ thống audit log đã được cài đặt thành công!
-- 
-- Các bảng đã tạo:
-- - bhld_ctu_history: Lịch sử thay đổi bảng bhld_ctu
-- - bhld_ctctu_history: Lịch sử thay đổi bảng bhld_ctctu
-- 
-- Các triggers đã tạo:
-- - bhld_ctu_after_insert, bhld_ctu_after_update, bhld_ctu_before_delete
-- - bhld_ctctu_after_insert, bhld_ctctu_after_update, bhld_ctctu_before_delete
-- 
-- Để xem lịch sử:
-- SELECT * FROM bhld_ctu_history ORDER BY action_time DESC;
-- SELECT * FROM bhld_ctctu_history ORDER BY action_time DESC;
-- ================================================================
