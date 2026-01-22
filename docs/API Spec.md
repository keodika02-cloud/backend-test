# **BÁO CÁO ĐẶC TẢ KỸ THUẬT: HRM & CRM SUPER APP**

Phiên bản: 23.0 (Enterprise Ultra-Short \+ Security Contract)  
Tiền tố (Prefix): /v1/  
Tiêu chuẩn: Enterprise Security & Store Compliance

## **PHẦN I: TIÊU CHUẨN GIAO TIẾP (COMMUNICATION CONTRACT)**

Hệ thống tuân thủ nghiêm ngặt cấu trúc Envelope để đảm bảo tính nhất quán cho Frontend và Mobile App.

### **1.1. Cấu trúc Envelope Chuẩn**

Mọi phản hồi (Response) từ Server đều phải tuân thủ định dạng sau:

{  
  "code": 200,             // HTTP Status Code (Duplicate để tiện parse)  
  "status": "success",     // success | fail | error  
  "message": "Thành công",  
  "data": {},              // Payload chính (Object hoặc Array)  
  "meta": {                // Metadata (BẮT BUỘC cho danh sách)  
    "current\_page": 1,  
    "limit": 20,  
    "total\_records": 150,  
    "total\_pages": 8,  
    "has\_next": true  
  },  
  "error": null,           // Chỉ xuất hiện khi status \!= success  
  "trace\_id": "ulid\_01HR..." // ID truy vết log (Zipkin/Jaeger)  
}

*Ví dụ khi lỗi:*

{  
  "code": 422,  
  "status": "fail",  
  "message": "Dữ liệu không hợp lệ",  
  "data": null,  
  "error": {  
    "type": "VALIDATION\_ERROR",  
    "details": "Trường 'phone' không đúng định dạng VN"  
  },  
  "trace\_id": "ulid\_err\_999"  
}

### **1.2. Quy tắc Phân trang (Pagination)**

* **Mặc định:** page=1, limit=20.  
* **Giới hạn:** limit tối đa là 100 để bảo vệ DB.  
* **Query:** GET /v1/list/PRODUCTS?page=2\&limit=50

## **PHẦN II: BẢO MẬT & KIỂM SOÁT (SECURITY)**

### **2.1. Kiểm soát Truy cập (Access Control)**

1. **Automatic Scope Injection:**  
   * Developer **TUYỆT ĐỐI KHÔNG** viết WHERE tenant\_id \= ... thủ công.  
   * Middleware phải tự bóc X-Tenant-ID từ Header và tiêm vào Eloquent Global Scope.  
2. **Stateful Kill Switch:**  
   * Mỗi khi Token được sử dụng, Middleware kiểm tra user\_sessions.is\_revoked trong Redis.  
3. **Force Logout:**  
   * Khi User đổi mật khẩu hoặc bị Admin khóa, hệ thống set is\_revoked \= true. Toàn bộ token đang sống sẽ chết trong \< 1 giây.

### **2.2. Webhook & Idempotency**

* **Signature:** Bắt buộc kiểm tra Hmac-SHA256 cho mọi Webhook (Zalo/Payment).  
* **Idempotency:** Sử dụng Redis SETNX webhook:{message\_id} 24h để chặn xử lý trùng lặp đơn hàng/thanh toán.

## **PHẦN III: GIỚI HẠN TỰ VỆ (THROTTLING & RESILIENCE)**

Hệ thống được thiết kế để chịu tải hàng triệu người dùng mà không sập ("Fail-Safe").

### **3.1. Rate Limiting (Token Bucket)**

* **Public API (/boot, /login):** 60 requests/phút/IP.  
* **Private API (/act, /sync):** 200 requests/phút/User.

### **3.2. Circuit Breaker (Cầu chì)**

* Nếu kết nối tới dịch vụ bên thứ 3 (S3, Zalo, Firebase) lỗi \> 50% trong 10 giây \-\> Hệ thống **ngắt kết nối tạm thời** (Open Circuit) và trả về lỗi 503 ngay lập tức để bảo vệ tài nguyên Server. Tự động thử lại (Half-Open) sau 60 giây.

## **PHẦN IV: CHI TIẾT API & JSON (ULTRA-SHORT)**

### **1\. NHÓM HỆ THỐNG (SYSTEM)**

#### **1.1. Boot (Khởi động)**

Endpoint: GET /v1/boot  
Security: Stateless, check X-Tenant-ID.  
**Response JSON:**

{  
  "code": 200, "status": "success", "message": "Ready",  
  "data": {  
    "ver": { "ios": "1.2", "force": false },  
    "theme": { "color": "\#007AFF" },  
    "review": { "is": true, "hide": \["pay", "loan"\] }, // Review Mode  
    "menu": \[ { "id": "HRM", "screen": "HRM\_HOME" } \]  
  },  
  "trace\_id": "ulid\_boot\_1"  
}

#### **1.2. Screen (Vẽ màn hình động)**

Endpoint: GET /v1/screen/{code}  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Success",  
  "data": {  
    "title": "Chi tiết KH",  
    "blocks": \[ { "type": "INFO", "data": { "name": "Nguyen A" } } \]  
  },  
  "trace\_id": "ulid\_scr\_2"  
}

#### **1.3. List (Danh sách đa năng)**

Endpoint: GET /v1/list/{code}  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Success",  
  "data": \[ { "id": 1, "name": "Product A" } \],  
  "meta": { "current\_page": 1, "total\_records": 100, "has\_next": true },  
  "trace\_id": "ulid\_lst\_3"  
}

### **2\. NHÓM NGHIỆP VỤ (CORE BUSINESS)**

#### **2.1. Action (Thực thi nghiệp vụ "Một cửa")**

Endpoint: POST /v1/act  
Mô tả: Xử lý Create/Update/Delete cho mọi module.  
**Request JSON:**

{  
  "cmd": "CREATE\_ORDER",   
  "mod": "CRM",  
  "data": { "cus\_id": 99, "items": \[...\] }  
}

**Response JSON:**

{  
  "code": 200, "status": "success", "message": "Tạo đơn thành công",  
  "data": { "id": "ORD-2026-001" },  
  "trace\_id": "ulid\_act\_4"  
}

#### **2.2. Sync (Đồng bộ Offline)**

Endpoint: POST /v1/sync  
Idempotency: Dùng tid (transaction id) để chặn trùng.  
**Request JSON:**

{  
  "logs": \[  
    { "tid": "loc\_1", "cmd": "CHECKIN", "ts": 170000, "data": { "lat": 10.1 } }  
  \]  
}

**Response JSON:**

{  
  "code": 200, "status": "success", "message": "Đồng bộ hoàn tất",  
  "data": {  
    "synced": \[ { "tid": "loc\_1", "sid": 5001 } \],  
    "failed": \[\]  
  },  
  "trace\_id": "ulid\_sync\_5"  
}

### **3\. NHÓM TIỆN ÍCH (UTILITIES)**

#### **3.1. Up (Upload)**

Endpoint: POST /v1/up  
Header: X-Tenant-ID  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Upload OK",  
  "data": { "id": "f\_123", "url": "https://cdn.../img.jpg" },  
  "trace\_id": "ulid\_up\_6"  
}

#### **3.2. Noti (Thông báo)**

Endpoint: GET /v1/noti  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Success",  
  "data": \[ { "id": 1, "title": "Lương về", "is\_read": false } \],  
  "meta": { "total\_records": 5, "page": 1 },  
  "trace\_id": "ulid\_nt\_7"  
}

### **4\. NHÓM STORE & BẢO MẬT**

#### **4.1. Login**

Endpoint: POST /v1/login  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Chào mừng trở lại",  
  "data": { "token": "eyJ...", "user": { "id": 1, "role": "ADMIN" } },  
  "trace\_id": "ulid\_lg\_8"  
}

#### **4.2. Report (Safety/UGC)**

Endpoint: POST /v1/report  
Mô tả: Bắt buộc để Apple duyệt.  
Request: { "target": "cmt\_1", "reason": "spam" }  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Đã nhận báo cáo",  
  "trace\_id": "ulid\_rpt\_9"  
}

#### **4.3. Delete (Xóa tài khoản)**

Endpoint: DELETE /v1/me  
Mô tả: Deep Delete dữ liệu cá nhân.  
Response JSON:  
{  
  "code": 200, "status": "success", "message": "Tài khoản sẽ xóa sau 30 ngày",  
  "trace\_id": "ulid\_del\_10"  
}

## **PHẦN V: QUY TẮC XỬ LÝ LỖI (ERROR CODES)**

Frontend sử dụng mã này để hiển thị thông báo đa ngôn ngữ (i18n):

| Code | Ý nghĩa | Hành động Frontend |
| :---- | :---- | :---- |
| 401\_UNAUTHORIZED | Token hết hạn/sai | Chuyển về màn hình Login |
| 403\_FORBIDDEN | Không có quyền (RBAC) | Hiển thị Toast "Truy cập bị từ chối" |
| 429\_TOO\_MANY\_REQUESTS | Bị giới hạn tốc độ | Hiển thị đếm ngược chờ đợi (Cooldown) |
| 503\_SERVICE\_UNAVAILABLE | Hệ thống quá tải/Bảo trì | Hiển thị màn hình bảo trì (Maintenance Mode) |
| 422\_VALIDATION\_ERROR | Dữ liệu sai | Hiển thị lỗi đỏ dưới input field |

**Tài liệu này là đặc tả chính thức cho dự án HRM & CRM Super App (Phiên bản Enterprise).**