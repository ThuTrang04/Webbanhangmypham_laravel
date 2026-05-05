# Thiết kế Giao diện Mỹ phẩm Cao cấp (Pink & Rose Gold)

Tài liệu này chi tiết hóa các thay đổi để chuyển đổi giao diện hiện tại sang phong cách mỹ phẩm chuyên nghiệp theo Phương án 2.

## 1. Mục tiêu
*   Chuyển đổi tông màu chủ đạo sang hồng và vàng đồng (Rose Gold).
*   Nâng cấp Typography để tạo cảm giác sang trọng.
*   Làm mềm giao diện bằng cách bo góc và đổ bóng tinh tế.

## 2. Bảng màu (Color Palette)
| Biến màu | Mã màu | Ứng dụng |
| :--- | :--- | :--- |
| `brand-primary` | `#831843` (Deep Rose) | Header, Footer, Tiêu đề lớn |
| `brand-action` | `#db2777` (Pink 600) | Nút bấm, Icon, Điểm nhấn chính |
| `brand-surface` | `#fff5f7` (Blush White) | Nền trang, Nền card |
| `brand-text` | `#4c0519` (Dark Burgundy) | Nội dung văn bản chính |
| `brand-border` | `#fbcfe8` (Soft Pink) | Đường kẻ, Viền card |
| `brand-gold` | `#d4af37` (Rose Gold) | Viền nút premium, Icon đặc biệt |

## 3. Typography
*   **Tiêu đề (H1-H6)**: Sử dụng font `Playfair Display` (Serif) để tạo nét cổ điển, sang trọng.
*   **Văn bản nội dung**: Tiếp tục sử dụng `Inter` (Sans-serif) để đảm bảo độ đọc tốt.

## 4. Cấu trúc UI & Hiệu ứng
*   **Bo góc (Border Radius)**: Tăng từ mặc định lên `rounded-2xl` cho card và `rounded-full` cho các nút bấm chính để tạo sự mềm mại.
*   **Đổ bóng (Shadows)**: Sử dụng `shadow-pink` (đổ bóng có sắc hồng nhạt) thay vì màu xám mặc định.
*   **Gradients**: Kết hợp `from-pink-600 to-rose-500` cho các nút bấm quan trọng.

## 5. Danh sách thay đổi (Todo)
- [ ] Cập nhật cấu hình Tailwind trong `master.blade.php`.
- [ ] Thêm Google Font `Playfair Display`.
- [ ] Thay đổi màu sắc của bong bóng Messenger.
- [ ] Tinh chỉnh Header & Footer sang tông hồng/vàng đồng.
- [ ] Cập nhật hiệu ứng hover cho các sản phẩm.

## 6. Tiêu chí thành công
*   Giao diện đồng bộ trên tất cả các trang (Trang chủ, Sản phẩm, Giỏ hàng).
*   Tốc độ tải trang không bị ảnh hưởng đáng kể.
*   Độ tương phản văn bản đạt chuẩn WCAG để dễ đọc.
