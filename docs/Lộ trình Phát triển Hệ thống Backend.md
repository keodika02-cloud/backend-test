# **LỘ TRÌNH TRIỂN KHAI BACKEND ENTERPRISE (API V2)**

Dự án: HRM & CRM Super App \- Quốc Việt  
Kiến trúc: Unified API & Server-Driven UI

## **GIAI ĐOẠN 1: THIẾT LẬP HẠ TẦNG (INFRASTRUCTURE)**

*Mục tiêu: Đảm bảo môi trường chạy ổn định và có khả năng truy vết lỗi.*

1. **Server & Framework:**  
   * Cài đặt Laravel 12.x \+ PHP 8.5.  
   * Cấu hình Laravel Sail (Docker) cho môi trường phát triển.  
   * Thiết lập SSL và Domain hoa.maytinhquocviet.com.  
2. **Core Contract (Giao diện nhất quán):**  
   * Triển khai ApiResponse Trait để đảm bảo mọi response đều ở dạng **Envelope**.  
   * Triển khai AddTraceId Middleware: Gắn mã định danh duy nhất vào Header X-Trace-ID cho mọi request.  
3. **Security:**  
   * Cấu hình Laravel Sanctum cho Mobile Auth.  
   * Thiết lập Rate Limiting (Throttling) theo spec: 60req/phút cho Boot, 200req/phút cho Action.

## **GIAI ĐOẠN 2: CƠ SỞ DỮ LIỆU & MÔ HÌNH (DATABASE & MODELS)**

*Mục tiêu: Xây dựng kho lưu trữ cho nghiệp vụ và cấu hình giao diện.*

1. **Nghiệp vụ Chấm công:**  
   * Tạo bảng attendances với các trường: tid (unique), user\_id, image\_path, location (lat/lng), wifi\_mac, device\_info.  
2. **Server-Driven UI (SDUI):**  
   * Tạo bảng app\_screens: Lưu cấu trúc JSON màn hình.  
   * Tạo bảng app\_styles: Lưu thuộc tính CSS động.  
   * Tạo bảng app\_actions: Lưu định nghĩa các lệnh (navigate, call\_api).  
3. **Hệ thống:**  
   * Tạo bảng settings cho API /v1/boot (version, maintenance\_mode).

## **GIAI ĐOẠN 3: TRIỂN KHAI UNIFIED API (ROUTER TỔNG)**

*Mục tiêu: Giảm thiểu số lượng Route, tăng khả năng mở rộng không giới hạn.*

1. **Router Tổng (/v1/act):**  
   * Sử dụng **Strategy Pattern**.  
   * Tạo thư mục app/Services/Actions/.  
   * Viết CheckInAction, RequestLeaveAction.  
2. **Danh sách Đa năng (/v1/list/{code}):**  
   * Tạo thư mục app/Services/Lists/.  
   * Viết UserList, AttendanceHistoryList.  
3. **Bộ trộn giao diện (Hydration Engine):**  
   * Hoàn thiện hàm hydrateLayout trong ScreenController để tự động trộn Style/Action vào JSON layout trước khi trả về App.

## **GIAI ĐOẠN 4: CHẾ ĐỘ NGOẠI TUYẾN & TIỆN ÍCH (OFFLINE & UTILS)**

*Mục tiêu: Đảm bảo App chạy tốt khi mất mạng.*

1. **Sync API (/v1/sync):**  
   * Xử lý mảng logs gửi lên từ SQLite của Mobile.  
   * Cơ chế **Idempotency**: Kiểm tra tid trong database để ngăn chặn việc lưu trùng dữ liệu khi App gửi lại nhiều lần.  
2. **Media Engine (/v1/up):**  
   * Xử lý upload ảnh selfie, avatar.  
   * Tự động nén ảnh và phân thư mục theo ngày tháng năm.

## **GIAI ĐOẠN 5: KIỂM THỬ & NGHIỆM THU (TESTING)**

*Mục tiêu: Đảm bảo hệ thống chịu tải và không sai sót logic.*

1. **Automated Testing:**  
   * Viết Feature Test bằng Pest cho luồng Login \-\> Upload \-\> Checkin.  
   * Kiểm tra tính nhất quán của trace\_id trong mọi response lỗi.  
2. **Integration Test (Postman):**  
   * Tạo Collection Postman hoàn chỉnh.  
   * Test kịch bản Offline: Gửi 10 tid giống nhau, Server chỉ được phép lưu 1\.  
3. **Monitor:**  
   * Kiểm tra log qua storage/logs/laravel.log bằng Trace ID.

**Ghi chú cho AI Agent:** Hãy thực hiện từng file một, sau mỗi file cần chạy php artisan route:list và php artisan test để đảm bảo không phá vỡ cấu trúc hiện tại.