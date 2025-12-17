-- ===================================
-- KIỂM TRA DỮ LIỆU: Tìm Nguyên Nhân Tính Ngày Sai
-- ===================================

-- 1. Kiểm tra master record
SELECT 
    mact,
    manv,
    ngct,
    DATE_FORMAT(ngct, '%Y-%m') as nam_thang_tu_ngct,
    mapb,
    madm,
    ghichu
FROM bhld_ctu 
WHERE mact = '2025-12-P09-99-DVL';

-- Kỳ vọng:
-- - mact = '2025-12-P09-99-DVL'
-- - ngct NÊN là '2025-12-XX' (tháng 12/2025)
-- - Nếu ngct KHÁC tháng 12/2025 → ĐÂY LÀ VẤN ĐỀ!


-- ===================================
-- 2. Kiểm tra detail record
SELECT 
    mact,
    mavt,
    sl,
    ngnhan,
    ngnhantt,
    dmtg
FROM bhld_ctctu 
WHERE mact = '2025-12-P09-99-DVL';

-- Kỳ vọng:
-- - dmtg = 4 (bạn xác nhận đã đúng)


-- ===================================
-- 3. Kiểm tra TẤT CẢ record của nhân viên 99-DVL
SELECT 
    mact,
    ngct,
    DATE_FORMAT(ngct, '%Y-%m') as nam_thang,
    mapb,
    madm,
    CONCAT(DATE_FORMAT(ngct, '%Y-%m'), '-', mapb, '-', manv) as mact_tinh_lai
FROM bhld_ctu 
WHERE manv = '99-DVL'
ORDER BY ngct DESC;

-- Mục đích: Xem có bất thường gì không
-- VD: mact không khớp với DATE_FORMAT(ngct, '%Y-%m')


-- ===================================
-- 4. TEST TÍNH TOÁN: Mô phỏng code PHP
SELECT 
    mact,
    ngct,
    4 as dmtg,
    DATE_ADD(ngct, INTERVAL 4 MONTH) as ngct_ky_sau,
    DATE_FORMAT(DATE_ADD(ngct, INTERVAL 4 MONTH), '%Y-%m') as nam_thang_ky_sau,
    CONCAT(
        DATE_FORMAT(DATE_ADD(ngct, INTERVAL 4 MONTH), '%Y-%m'),
        '-',
        mapb,
        '-',
        manv
    ) as mact_ky_sau_tinh_toan
FROM bhld_ctu 
WHERE mact = '2025-12-P09-99-DVL';

-- Kỳ vọng:
-- - ngct_ky_sau = '2026-04-XX' (nếu ngct = '2025-12-XX')
-- - mact_ky_sau_tinh_toan = '2026-04-P09-99-DVL'
-- 
-- Nếu kết quả KHÁC:
-- → ngct trong DB không phải '2025-12-XX'


-- ===================================
-- 5. GIẢI THÍCH VẤN ĐỀ CÓ THỂ:
-- 
-- Tình huống A: mact và ngct KHÔNG KHỚP
-- -----------------------------------------
-- mact = '2025-12-P09-99-DVL'  (format từ năm-tháng)
-- ngct = '2024-04-20'          (ngày thực tế SAI!)
-- 
-- → Code tính: 2024-04 + 4 tháng = 2024-08 (vẫn chưa ra 2028-04)
--
-- Tình huống B: Có nhiều record trùng mact?
-- -----------------------------------------
-- Nếu có 2 record với cùng mact='2025-12-P09-99-DVL'
-- Query SELECT có thể lấy record SAI
--
-- Tình huống C: Session lưu giá trị cũ
-- -----------------------------------------
-- $_SESSION['ngaynhan'] = '20/04/2024' (từ lần trước)
-- → Code dùng 2024-04-20 + 4 = 2024-08 (vẫn chưa khớp)


-- ===================================
-- 6. Kiểm tra có record nào có ngct = 2027-12 không?
SELECT 
    mact,
    manv,
    ngct,
    mapb,
    DATE_ADD(ngct, INTERVAL 4 MONTH) as cong_4_thang
FROM bhld_ctu 
WHERE manv = '99-DVL'
  AND DATE_FORMAT(DATE_ADD(ngct, INTERVAL 4 MONTH), '%Y-%m') = '2028-04';

-- Nếu tìm thấy record → Đây là record đang bị query lấy nhầm!


-- ===================================
-- 7. Kiểm tra có trùng mact không?
SELECT 
    mact,
    COUNT(*) as so_luong,
    GROUP_CONCAT(ngct ORDER BY ngct) as cac_ngct
FROM bhld_ctu 
WHERE mact = '2025-12-P09-99-DVL'
GROUP BY mact
HAVING COUNT(*) > 1;

-- Nếu COUNT(*) > 1 → Có nhiều record trùng mact!
-- → Query SELECT sẽ lấy record đầu tiên (có thể sai!)


-- ===================================
-- 8. CHẠY TOÀN BỘ QUERIES Ở TRÊN VÀ GỬI KẾT QUẢ CHO TÔI
-- ===================================
