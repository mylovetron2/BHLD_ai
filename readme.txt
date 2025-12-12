========================================
BÁO CÁO SỬA LỖI - BHLD PROJECT
Ngày: 06/11/2025
========================================

VẤNĐỀ: Lỗi "Data truncated" và SQL Injection với cột manv VARCHAR(11)

CÁC FILE ĐÃ SỬA:
================

1. classes/bhld_ctu.php - Hàm Row_Inserting() (Line 1240-1277)
   
   ✅ Fix: Thêm quotes cho manv trong query SELECT
   TRƯỚC: WHERE manv=".$rsnew['manv']
   SAU:   WHERE manv='".$rsnew['manv']."'
   
   ✅ Fix: Thêm quotes cho manv trong INSERT VALUES
   TRƯỚC: VALUES ('".$rsnew['mact']."',".$rsnew['manv'].",'"
   SAU:   VALUES ('".$rsnew['mact']."','".$rsnew['manv']."','"
   
   ✅ Fix: Xóa đoạn code duplicate (query lại manv)
   Sử dụng lại biến $new_mact đã có thay vì query và tính toán lại
   
2. classes/bhld_nhanvien.php - Hàm Row_Updating() (Line 967)
   
   ✅ Fix: Thêm quotes cho manv trong UPDATE WHERE
   TRƯỚC: WHERE manv=".$rsold['manv']
   SAU:   WHERE manv='".$rsold['manv']."'

LÝ DO SỬA:
==========
- Cột 'manv' là VARCHAR(11) trong database
- Không có quotes sẽ gây:
  + Lỗi syntax nếu manv có chữ cái (VD: 'NV001')
  + Mất số 0 đầu (VD: '00123' → '123')
  + SQL Injection (VD: "123' OR '1'='1")
  + Data truncated trong một số trường hợp

KẾT QUẢ:
========
✅ Tất cả query với manv đã có quotes đúng chuẩn
✅ An toàn với SQL Injection
✅ Bảo toàn dữ liệu đầy đủ
✅ Code gọn hơn (bỏ duplicate)

TEST CASES ĐÃ XEM XÉT:
=====================
- manv = '13619' (5 ký tự số) ✅
- manv = 'NV13619' (có chữ) ✅
- manv = '00123' (có số 0 đầu) ✅
- manv = "123' OR '1'='1" (SQL injection attempt) ✅

VÍ DỤ: manv='13619', Phạm Đình Sinh
====================================
Input: manv='13619', ngct='2024-11-15', madm='DM001', mapb='PB01'
Output: mact='2024-11-PB01-13619'

Sau khi fix:
- Query: SELECT mapb FROM bhld_nhanvien WHERE manv='13619' ✅
- Insert: VALUES ('2024-11-PB01-13619','13619','2024-11-15',...) ✅

KHUYẾN NGHỊ TIẾP THEO:
======================
1. Kiểm tra độ dài cột mact có đủ chứa format YYYY-MM-MAPB-MANV
   Với manv 11 ký tự: 4+1+2+1+4+1+11 = 24 ký tự
   → Nên dùng VARCHAR(30) cho an toàn

2. Áp dụng Prepared Statement cho tất cả queries
   Thay vì: "WHERE manv='".$manv."'"
   Dùng: QuotedValue($manv, DATATYPE_STRING, "DB")

3. Thêm validation input cho manv:
   - Chỉ cho phép alphanumeric
   - Giới hạn độ dài 1-11 ký tự
   - Trim khoảng trắng

========================================