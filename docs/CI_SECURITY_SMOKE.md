## Legacy security smoke CI

GitHub Actions kiểm tra PHP 7.4 syntax của các file cấu hình/controller đã sửa và xác nhận cơ chế biến môi trường/upload guard. Đây **không phải** test nghiệp vụ, không kiểm tra SQL runtime, không quét toàn bộ credential trong Git history. Trước khi merge bắt buộc kiểm thử staging và thu hồi credential đã lộ từ nhà cung cấp.
