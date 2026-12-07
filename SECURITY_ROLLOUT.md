# Legacy Quiz — hướng dẫn bảo mật, chưa áp dụng production

PR này chuyển thông tin kết nối khỏi source. Trước khi merge phải cấu hình environment ở máy chủ/secret manager:
- QUIZ_DB_HOST, QUIZ_DB_USER, QUIZ_DB_PASSWORD, QUIZ_DB_NAME
- QUIZ_LEGACY_ENCRYPTION_KEY (chỉ cung cấp ngoài Git). Mã hóa phiên và hash mật khẩu legacy phụ thuộc giá trị cũ; đừng đổi nóng nếu chưa có kế hoạch nâng cấp hash và migrate.
- QUIZ_BASE_URL (URL HTTPS), QUIZ_HTTPS_ONLY=1 nếu HTTPS đã cấu hình đúng.
- QUIZ_SMTP_HOST, QUIZ_SMTP_PORT, QUIZ_SMTP_USER, QUIZ_SMTP_PASSWORD, QUIZ_SMTP_FROM, QUIZ_SMTP_CRYPTO=tls.

CẢNH BÁO: Có thông tin DB, mail và key từng được commit vào repo công khai. Dù xóa khỏi source hiện tại, lịch sử/fork/cache vẫn có thể chứa bản cũ. **Thu hồi/thay đổi thông tin bị lộ ngay tại nhà cung cấp dịch vụ**, kiểm tra tài khoản và log; không ghi bí mật mới vào Git. Việc dọn lịch sử phải làm sau khi thay khóa và có phương án coordinated rewrite.

Trước triển khai phải kiểm thử login, email, URL, HTTPS session, form, upload, import trên staging. Chưa bật CSRF toàn cục do template cũ chưa được kiểm toán. Không deploy từ PR này nếu chưa chuẩn bị đầy đủ biến môi trường.
