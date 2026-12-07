# Quy trình sửa source trên main (Quiz cũ) — 07/12/2026

- Theo chỉ đạo chủ dự án, chỉ sử dụng main cho các chỉnh sửa tiếp theo; không tạo feature branches.
- Commit trực tiếp main; mỗi push phải qua Legacy PHP security smoke. Đây chỉ là lint/smoke chứ không kiểm tra đủ chức năng.
- Không dùng dữ liệu production trong CI, không auto deploy hoặc sửa database production.
- Phải cấu hình biến môi trường DB, SMTP, encryption key trước khi triển khai, thay các credential đã lộ, kiểm tra session, login, ảnh, import và mail trên staging.
- Giữ các branch lịch sử để tra cứu; không tiếp tục làm việc trên đó. Không force push.
- Commit trực tiếp main rủi ro cao hơn PR, nên lưu SHA rollback và kiểm tra CI với mỗi commit.
