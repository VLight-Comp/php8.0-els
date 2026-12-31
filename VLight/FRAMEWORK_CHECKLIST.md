# BÁO CÁO KIỂM TRA FRAMEWORK WEBSITE DOANH NGHIỆP

> Đặt file này ở thư mục gốc dự án (ví dụ `docs/FRAMEWORK_CHECKLIST.md`).
> Mỗi lần hoàn thành một hạng mục, đánh dấu `[x]`, ghi ngày và ghi chú.
> Rà soát lại toàn bộ file trước mỗi lần release.

---

## 0. Thông tin dự án

| Mục | Giá trị |
|---|---|
| Tên dự án | |
| Phiên bản framework | |
| PHP tối thiểu | |
| CSDL | MySQL / MariaDB / SQLite |
| Người phụ trách | |
| Ngày rà soát gần nhất | |

### Quy ước

- **Mức ưu tiên**
  - **P0**: bắt buộc, thiếu thì không chạy được hoặc không an toàn
  - **P1**: cần có trước khi đưa lên production
  - **P2**: nên có, nâng cao chất lượng
- **Trạng thái**: `[ ]` chưa làm · `[~]` đang làm (ghi vào cột ghi chú) · `[x]` xong và đã kiểm tra
- Một hạng mục chỉ được đánh `[x]` khi **tất cả tiêu chí kiểm tra** bên dưới nó đều đạt.

---

## 1. Lõi (Core)

### 1.1 Front controller và Autoload — P0
- [ ] Mọi request đi qua một file duy nhất (`public/index.php`)
- [ ] Thư mục `public/` là document root; code, config, storage nằm ngoài web root
- [ ] Autoloader PSR-4 tự viết (không phụ thuộc Composer)

**Tiêu chí kiểm tra**
- Truy cập trực tiếp `/app/`, `/config/`, `/storage/`, `/.env` → trả 403/404
- Tạo class mới đúng namespace → tự load, không cần `require`

### 1.2 Router — P0
- [ ] Hỗ trợ GET, POST, PUT, PATCH, DELETE (method spoofing qua `_method`)
- [ ] Tham số động `/tin-tuc/{slug}`, ràng buộc regex `{id:\d+}`
- [ ] Nhóm route (prefix, middleware chung)
- [ ] Đặt tên route và sinh URL từ tên: `route('news.show', ['slug' => 'abc'])`
- [ ] Trả 404 khi không khớp, 405 khi sai method
- [ ] Cache bảng route khi chạy production

**Tiêu chí kiểm tra**
- URL có/không có dấu `/` cuối xử lý nhất quán (redirect 301 về một dạng)
- Route `/admin/*` không lọt ra ngoài khi chưa đăng nhập

### 1.3 Request / Response — P0
- [ ] Object Request bọc query, body, JSON body, header, cookie, file, IP thật (sau proxy tin cậy)
- [ ] Object Response: HTML, JSON, redirect, download, status code, header
- [ ] Helper `back()` kèm dữ liệu cũ (`old()`) và lỗi validation

**Tiêu chí kiểm tra**
- Gửi JSON với `Content-Type: application/json` → đọc được bằng `$request->input()`
- Không controller nào gọi trực tiếp `$_GET`, `$_POST`, `echo`, `header()`

### 1.4 Middleware — P0
- [ ] Chuỗi middleware chạy trước và sau controller
- [ ] Middleware toàn cục, theo nhóm và theo route
- [ ] Có sẵn: Auth, Guest, CSRF, RateLimit, MaintenanceMode

**Tiêu chí kiểm tra**
- Middleware có thể dừng chuỗi và trả response sớm
- Thứ tự chạy đúng như khai báo

### 1.5 Container / DI — P1
- [ ] Đăng ký và resolve service (`bind`, `singleton`)
- [ ] Tự inject dependency vào constructor controller

### 1.6 Config và môi trường — P0
- [ ] Đọc `.env` (parser tự viết), có `.env.example` trong repo
- [ ] `.env` nằm trong `.gitignore`
- [ ] Phân biệt `APP_ENV=local|staging|production`, `APP_DEBUG`
- [ ] Cache config khi production

**Tiêu chí kiểm tra**
- Clone dự án mới + copy `.env.example` → chạy được sau khi điền thông số DB

### 1.7 Xử lý lỗi — P0
- [x] Bắt mọi exception/error/fatal (`set_exception_handler`, `register_shutdown_function`)
- [x] Debug: hiện stack trace; production: trang lỗi thân thiện, không lộ đường dẫn hay SQL
- [x] Trang lỗi riêng cho 403, 404, 419 (CSRF hết hạn), 429, 500, 503
- [x] Mọi lỗi được ghi log

**Tiêu chí kiểm tra**
- Đặt `APP_DEBUG=false`, cố tình gây lỗi → không lộ thông tin nội bộ

> **Đã xong 2026-12-10.** Bổ sung `get419pages()` và `get429pages()` vào `src/Helper/default_pages.php` (403/404/500/503 đã có sẵn).
> Kiểm tra: với `APP_ENVIRONMENT=production` + `APP_DEBUG=false`, exception và fatal đều trả trang 500 chung — không lộ đường dẫn, tên class, SQL hay stack trace; ở chế độ debug vẫn hiện đầy đủ trace; cả hai loại lỗi đều được ghi vào `public/logs/php_errors.log`.

---

## 2. Dữ liệu

### 2.1 Database layer — P0
- [ ] PDO wrapper, kết nối lazy (chỉ mở khi cần)
- [ ] 100% truy vấn dùng prepared statement
- [ ] Transaction (`beginTransaction`, `commit`, `rollBack`, closure helper)
- [ ] Charset `utf8mb4`, collation hỗ trợ tiếng Việt

**Tiêu chí kiểm tra**
- Tìm trong code: không có nối chuỗi biến người dùng vào SQL
- Lưu và đọc lại chuỗi tiếng Việt có dấu và emoji → không lỗi font

### 2.2 Query builder — P1
- [ ] `select`, `where`, `orWhere`, `whereIn`, `join`, `orderBy`, `limit`, `groupBy`
- [ ] `insert`, `update`, `delete`, `count`, `exists`
- [ ] Phân trang trả về dữ liệu và thông tin trang

### 2.3 Model / ORM nhẹ — P1
- [ ] CRUD cơ bản, `fillable` / `guarded` chống mass assignment
- [ ] Quan hệ: hasOne, hasMany, belongsTo, belongsToMany
- [ ] Timestamps tự động, soft delete

### 2.4 Migration và Seed — P1
- [ ] Bảng lưu lịch sử migration
- [ ] Lệnh `migrate`, `migrate:rollback`, `migrate:fresh`, `db:seed`

**Tiêu chí kiểm tra**
- CSDL trống + `migrate` + `db:seed` → có đủ dữ liệu mẫu và tài khoản admin

### 2.5 Validation — P0
- [ ] Rule khai báo: required, email, min, max, numeric, unique, exists, confirmed, file, mimes, size, regex
- [ ] Thông báo lỗi tiếng Việt, tùy chỉnh được theo field
- [ ] Validate xong trả dữ liệu đã lọc (chỉ các field đã khai báo)

---

## 3. Bảo mật

### 3.1 Xác thực (Auth) — P0
- [ ] Đăng nhập, đăng xuất, ghi nhớ đăng nhập (token, không lưu mật khẩu)
- [ ] Quên mật khẩu: token một lần, có hạn dùng
- [ ] `password_hash` / `password_verify`, tự rehash khi thuật toán đổi
- [ ] Khóa tạm sau N lần đăng nhập sai

**Tiêu chí kiểm tra**
- Token reset dùng lần 2 → bị từ chối
- Sau khi đăng nhập, session ID được tạo lại (`session_regenerate_id`)

### 3.2 Phân quyền — P0
- [ ] Role và permission (bảng `roles`, `permissions`, bảng nối)
- [ ] Kiểm tra quyền trong controller, middleware và view (`can('post.edit')`)

**Tiêu chí kiểm tra**
- User thường gọi trực tiếp URL admin hoặc API sửa dữ liệu → 403

### 3.3 Chống tấn công phổ biến — P0
- [ ] **CSRF**: token cho mọi form POST/PUT/DELETE
- [ ] **XSS**: view tự escape; xuất HTML thô phải khai báo rõ
- [ ] **SQL injection**: xem mục 2.1
- [ ] **Session**: cookie `HttpOnly`, `Secure`, `SameSite=Lax`
- [ ] **Header bảo mật**: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, CSP cơ bản, HSTS khi có HTTPS
- [ ] **Rate limit**: login, form liên hệ, API
- [ ] **Open redirect**: chỉ redirect về domain nội bộ

**Tiêu chí kiểm tra**
- Gửi form không có token → 419
- Nhập `<script>alert(1)</script>` vào mọi ô → hiển thị dạng text

### 3.4 Upload file an toàn — P0
- [ ] Kiểm tra MIME thật (`finfo`), không chỉ dựa vào đuôi file
- [ ] Đổi tên file ngẫu nhiên, giới hạn dung lượng
- [ ] Thư mục upload chặn thực thi PHP (`.htaccess` / cấu hình Nginx)
- [ ] Ảnh: tạo thumbnail, xóa metadata EXIF

**Tiêu chí kiểm tra**
- Upload `shell.php` đổi tên thành `shell.jpg` → bị từ chối hoặc không thực thi được

---

## 4. Hiển thị và nội dung

### 4.1 Template engine — P0
- [ ] Layout, section, partial/component
- [ ] Auto-escape mặc định
- [ ] Cache template đã biên dịch

### 4.2 Đa ngôn ngữ (i18n) — P1
- [ ] File ngôn ngữ `lang/vi`, `lang/en`; helper `__('key')`
- [ ] Chuyển ngôn ngữ qua URL (`/en/...`) hoặc session
- [ ] Định dạng ngày, số, tiền tệ theo locale

### 4.3 SEO — P1
- [ ] Meta title, description, canonical theo từng trang
- [ ] Open Graph và Twitter Card
- [ ] Sinh slug tiếng Việt không dấu tự động
- [ ] `sitemap.xml` tự động, `robots.txt`
- [ ] Schema.org (Organization, Article, BreadcrumbList)
- [ ] Quản lý redirect 301 khi đổi URL

**Tiêu chí kiểm tra**
- Không có hai trang cùng title hoặc cùng canonical
- `sitemap.xml` hợp lệ, chỉ chứa trang công khai

### 4.4 Asset — P2
- [ ] Versioning chống cache (`app.css?v=hash`)
- [ ] Gộp, nén CSS/JS khi build
- [ ] Ảnh lazy-load, hỗ trợ WebP

---

## 5. Vận hành

### 5.1 Cache — P1
- [ ] Driver file (mặc định), có thể mở rộng sang Redis/APCu
- [ ] `get`, `set`, `remember`, `forget`, TTL
- [ ] Cache toàn trang cho trang công khai, tự xóa khi nội dung đổi

### 5.2 Mail — P1
- [ ] Gửi SMTP tự viết (TLS/SSL, AUTH), không cần thư viện ngoài
- [ ] Mail theo template HTML và bản text
- [ ] Driver `log` khi dev (ghi mail ra file thay vì gửi)

**Tiêu chí kiểm tra**
- Form liên hệ gửi mail thành công đến hộp thư thật trên staging

### 5.3 Queue và Cron — P2
- [ ] Queue dùng bảng CSDL, có retry và lưu job lỗi
- [ ] Bộ lập lịch: một dòng cron gọi `schedule:run` mỗi phút

### 5.4 CLI — P1
- [ ] `make:controller`, `make:model`, `make:migration`, `make:middleware`
- [ ] `migrate`, `db:seed`, `cache:clear`, `route:list`, `down` / `up` (bảo trì)

### 5.5 Logging — P0
- [x] Log theo ngày, theo mức (debug, info, warning, error, critical)
- [x] Tự xóa log cũ sau N ngày
- [x] Không ghi mật khẩu, token, số thẻ vào log

> **Đã xong 2026-12-10.** `src/Application/Log.php` (PSR-3): mỗi ngày một file `app-YYYY-MM-DD.log`;
> `LOG_LEVEL` trở thành ngưỡng lọc thay vì ghi đè mức của lời gọi (lỗi cũ: `error()` bị ghi thành `INFO`);
> `LOG_RETENTION_DAYS` (mặc định 14) tự xóa file cũ; khóa ngữ cảnh chứa mật khẩu/token/thẻ bị thay bằng
> `[REDACTED]`, số thẻ hợp lệ theo Luhn bị che còn 4 số cuối. Thêm nội suy `{placeholder}`,
> `InvalidArgumentException` khi mức không hợp lệ, và mở gói `context['exception']`.
> **Lưu ý:** bí mật nối thẳng vào chuỗi message thì không được che — phải truyền qua `$context`.

---

## 6. Module nghiệp vụ

### 6.1 Admin panel / CMS — P1
- [ ] Dashboard tổng quan
- [ ] Trang tĩnh (Giới thiệu, Liên hệ…), Tin tức và danh mục
- [ ] Banner/slider, menu kéo thả
- [ ] Trình soạn thảo WYSIWYG có lọc HTML

### 6.2 Media manager — P1
- [ ] Upload nhiều file, thư mục, tìm kiếm, chọn ảnh khi soạn bài

### 6.3 Form và liên hệ — P1
- [ ] Lưu liên hệ vào CSDL, gửi mail thông báo cho admin
- [ ] Chống spam: honeypot, rate limit, có thể bật captcha

### 6.4 Người dùng và hệ thống — P1
- [ ] Quản lý user, role, permission trong admin
- [ ] Audit log: ai làm gì, lúc nào, dữ liệu trước và sau
- [ ] Trang cài đặt: tên công ty, logo, hotline, mạng xã hội, mã tracking

---

## 7. Chất lượng và triển khai

### 7.1 Kiểm thử — P1
- [ ] Bộ test tối thiểu cho router, validation, auth, query builder
- [ ] Script chạy test bằng một lệnh

### 7.2 Hiệu năng — P2
- [ ] Bật OPcache
- [ ] Trang chủ phản hồi < 200 ms (không tính mạng) khi có cache
- [ ] Không có truy vấn N+1 ở trang danh sách

### 7.3 Triển khai — P1
- [ ] Tài liệu cài đặt (README): yêu cầu hệ thống, các bước cài
- [ ] Cấu hình mẫu Apache (`.htaccess`) và Nginx
- [ ] Script backup CSDL và thư mục upload
- [ ] Checklist trước release: `APP_DEBUG=false`, HTTPS, cache config/route, quyền thư mục `storage/`

---

## 8. Tổng hợp tiến độ

| Nhóm | Tổng mục | Đã xong | Ghi chú |
|---|---|---|---|
| 1. Lõi | 7 | 1 | 1.7 đạt; 1.1–1.6 còn thiếu |
| 2. Dữ liệu | 5 | 0 | |
| 3. Bảo mật | 4 | 0 | 3.4 đã vá lỗ hổng upload, chưa đủ tiêu chí |
| 4. Hiển thị và nội dung | 4 | 0 | |
| 5. Vận hành | 5 | 1 | 5.5 đạt; 5.2 còn chờ kiểm tra gửi thật trên staging |
| 6. Module nghiệp vụ | 4 | 0 | |
| 7. Chất lượng và triển khai | 3 | 0 | |
| **Tổng** | **32** | **2** | |

**Điều kiện lên production:** toàn bộ mục **P0** và **P1** đã `[x]`.

---

## 9. Nhật ký rà soát

| Ngày | Người rà soát | Phiên bản | Kết quả / Việc còn tồn |
|---|---|---|---|
| 2026-12-10 | Claude Code | 2026.10.26-dev | 5.5 Logging: đạt. Còn tồn: 12/14 mục P0 chưa đạt (1.1, 1.2, 1.3, 1.4, 1.6, 2.1, 2.5, 3.1, 3.2, 3.3, 3.4, 4.1). 5.2 Mail: đã thêm bản text + driver `log`, chưa đánh `[x]` vì tiêu chí cần gửi thật trên staging. |
| 2026-12-10 | Claude Code | 2026.10.26-dev | 1.7 Xử lý lỗi: đạt. Còn tồn: 13/14 mục P0 chưa đạt (1.1, 1.2, 1.3, 1.4, 1.6, 2.1, 2.5, 3.1, 3.2, 3.3, 3.4, 4.1, 5.5) → chưa đủ điều kiện lên production. |
| | | | |
