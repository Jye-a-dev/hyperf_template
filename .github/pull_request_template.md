## Mô tả thay đổi (Description)

<!-- Mô tả ngắn gọn mục đích của PR này -->

## Loại thay đổi (Type of Change)

- [ ] `feat`: Tính năng mới
- [ ] `fix`: Sửa lỗi
- [ ] `refactor`: Tái cấu trúc code (không đổi behavior)
- [ ] `docs`: Cập nhật tài liệu
- [ ] `chore`: Cấu hình, tooling, dependencies

## Checklist

- [ ] Đã thêm `declare(strict_types=1);` ở tất cả các file PHP mới/sửa đổi
- [ ] Sử dụng PHP 8 Attributes (`#[Controller]`, `#[GetMapping]`, v.v.), không dùng DocBlock annotations cũ
- [ ] Đã bổ sung OpenAPI 3.1 Attributes (`#[OA\*]`) cho các endpoint, DTO, Request mới
- [ ] Đã chạy `npm run type-check` (PHPStan) không lỗi
- [ ] Đã chạy `npm run lint` (Pint) không lỗi
