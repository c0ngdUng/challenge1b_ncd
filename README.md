# Challenge 1B - Lớp mình

Ứng dụng quản lý một lớp học bằng Laravel 12, PHP 8.4 và MySQL, sử dụng Blade, CSS và JavaScript thuần cho giao diện.

## Thành phần

| Đường dẫn | Công dụng |
| --- | --- |
| app/Http/Controllers/ | Xử lý đăng nhập, sinh viên, hồ sơ, lời nhắn, bài tập, bài nộp và challenge |
| app/Http/Middleware/ | Kiểm tra vai trò và thiết lập HTTP headers |
| app/Http/Requests/, app/Rules/ | Kiểm tra thông tin sinh viên và file upload |
| app/Models/ | Model Eloquent và quan hệ dữ liệu |
| app/Services/ | Lưu trữ file tài liệu riêng tư |
| resources/views/ | Giao diện các trang bằng Blade |
| public/ | Document root; index.php, CSS, JavaScript và favicon |
| routes/ | Khai báo đường dẫn và lệnh console |
| config/, bootstrap/ | Cấu hình và khởi tạo Laravel |
| database/migrations/ | Tạo cấu trúc database |
| database/seeders/ | Khởi tạo bốn tài khoản theo yêu cầu |
| database/challenge1b_ncd.sql | Bản schema + seed gộp để import vào database trống |
| database/factories/ | Dữ liệu phục vụ kiểm thử |
| docker/ | Cấu hình FrankenPHP/Caddy, PHP và script khởi động Docker |
| storage/ | Nơi Laravel tạo file riêng tư, cache và log khi chạy |
| tests/, phpunit.xml | Kiểm tra chức năng và phân quyền |
| .env.example | Cấu hình mẫu; sao chép thành .env trước khi chạy local |
| composer.json, composer.lock, artisan | Thư viện PHP và công cụ dòng lệnh Laravel |
| Dockerfile | Đóng gói ứng dụng bằng PHP 8.4 và FrankenPHP/Caddy |
| railway.json | Khai báo Dockerfile và healthcheck cho Railway; production hiện cấu hình trực tiếp trên dịch vụ |

## Chức năng

- Giáo viên thêm, sửa, xóa sinh viên với username, mật khẩu, họ tên, email, điện thoại.
- Sinh viên sửa email, điện thoại và mật khẩu của mình; không tự sửa username/họ tên.
- Thành viên đã đăng nhập xem danh sách/hồ sơ và gửi lời nhắn trên hồ sơ người khác; chỉ người gửi sửa/xóa tin của mình.
- Giáo viên upload đề bài; sinh viên tải đề, nộp và nộp lại đúng bài tập.
- Chỉ giáo viên xem danh sách và tải bài nộp của lớp; sinh viên xem trạng thái bài làm của chính mình.
- Giáo viên tạo challenge bằng gợi ý và file TXT; sinh viên nhập đúng tên file để đọc nội dung. Tên file gốc là đáp án, không lưu thêm đáp án trong database.

## Bốn tài khoản theo yêu cầu

| Vai trò | Tài khoản | Mật khẩu |
| --- | --- | --- |
| Giáo viên | teacher1 | 123456a@A |
| Giáo viên | teacher2 | 123456a@A |
| Sinh viên | student1 | 123456a@A |
| Sinh viên | student2 | 123456a@A |
