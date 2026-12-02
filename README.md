# Hyperf API Template

Template REST API chuẩn production xây dựng trên **Hyperf v3.2** (tương thích v3.1+), sử dụng **PHP 8 Attributes**, `declare(strict_types=1);` toàn dự án, **OpenAPI 3.1 / Swagger UI**, và bộ công cụ kiểm tra chất lượng tự động.

## Công nghệ & Phiên bản đã cài đặt

### PHP / Composer (`composer.lock`)

- `hyperf/framework`: `v3.2.0`
- `hyperf/http-server`: `v3.2.0`
- `hyperf/di`: `v3.2.2`
- `hyperf/config`: `v3.2.0`
- `hyperf/command`: `v3.2.6`
- `hyperf/validation`: `v3.2.6`
- `hyperf/logger`: `v3.2.4`
- `hyperf/watcher`: `v3.2.2`
- `hyperf/rate-limit`: `v3.2.0`
- `hyperf/swagger`: `v3.2.2`
- `zircote/swagger-php`: `4.11.1`
- `vlucas/phpdotenv`: `v5.8.1`
- `phpstan/phpstan`: `2.3.7` (Level 8)
- `laravel/pint`: `v1.32.3`

### Node.js / Tooling (`package.json`)

- `husky`: `^9.1.7`
- `lint-staged`: `^17.6.3`
- `@commitlint/cli`: `^21.3.0`
- `@commitlint/config-conventional`: `^21.3.0`
- `prettier`: `^3.10.1`

## Yêu cầu hệ thống

- **PHP**: `>= 8.3` (khuyến nghị chạy trên Linux / WSL2 / Docker với `ext-swoole` hoặc `ext-swow` và `ext-posix` để khởi chạy server coroutine).
- **Composer**: `>= 2.x`
- **Node.js**: `22+` (`.nvmrc`)

## Bắt đầu nhanh (Quick Start)

1. Sao chép biến môi trường:
   ```bash
   cp .env.example .env
   ```
2. Cài đặt dependencies:
   ```bash
   composer install
   npm install
   ```
   _(Trên Windows chưa có `ext-swoole`/`ext-posix`, có thể cài đặt bằng `composer install --ignore-platform-req=ext-swoole --ignore-platform-req=ext-posix` để chạy static analysis & lint)._
3. Khởi tạo DI proxy và chạy server phát triển (hot-reload):
   ```bash
   npm run build
   npm run dev
   ```
4. Truy cập các endpoint mặc định trên cổng `3000`:
   - API Health Check: `http://localhost:3000/api/health`
   - Swagger UI: `http://localhost:3000/docs`
   - OpenAPI JSON: `http://localhost:3000/openapi.json` và `http://localhost:3000/docs-json`
   - Example CRUD API: `http://localhost:3000/api/examples`

## Biến môi trường (`.env`)

| Biến             | Mặc định                | Mô tả                                         |
| ---------------- | ----------------------- | --------------------------------------------- |
| `APP_NAME`       | `hyperf-api`            | Tên ứng dụng                                  |
| `APP_ENV`        | `development`           | Môi trường chạy (`development`, `production`) |
| `APP_URL`        | `http://localhost:3000` | URL gốc của ứng dụng                          |
| `PORT`           | `3000`                  | Cổng HTTP server (`0.0.0.0:3000`)             |
| `API_PREFIX`     | `/api`                  | Tiền tố đường dẫn API                         |
| `SWAGGER_PATH`   | `/docs`                 | Đường dẫn Swagger UI                          |
| `CORS_ORIGIN`    | `*`                     | Giá trị `Access-Control-Allow-Origin`         |
| `LOG_LEVEL`      | `debug`                 | Mức log Monolog JSON                          |
| `RATE_LIMIT_MAX` | `60`                    | Số request tối đa trong chu kỳ                |
| `RATE_LIMIT_TTL` | `60`                    | Thời gian cửa sổ rate limit (giây)            |

## Cấu trúc thư mục

```text
├── app/
│   ├── Config/EnvValidator.php        # Kiểm tra biến môi trường fail-fast khi boot
│   ├── Controller/
│   │   ├── HealthController.php       # GET /api/health
│   │   └── SwaggerController.php      # /docs, /docs-json, /openapi.json
│   ├── Exception/Handler/             # Global JSON exception handler
│   ├── Middleware/                    # Request-ID + JSON logger, CORS, Security Headers
│   ├── Modules/Example/               # Module mẫu (Controller, Service, Dto, Request)
│   └── Support/ApiResponse.php        # Chuẩn hóa response { success, data, message, timestamp }
├── bin/hyperf.php                     # Entrypoint CLI & Server
├── config/                            # Cấu hình Hyperf (server, logger, middlewares, exceptions)
├── .github/pull_request_template.md   # Mẫu Pull Request
├── AGENTS.md                          # Quy tắc dành cho AI coding agents
└── CLAUDE.md                          # Tham chiếu @AGENTS.md
```

## Scripts hữu ích

- `npm run dev`: Chạy server với hot-reload (`php bin/hyperf.php server:watch`)
- `npm run build`: Tạo DI proxy cache (`php bin/hyperf.php di:init-proxy`)
- `npm run start`: Chạy server production (`php bin/hyperf.php start`)
- `npm run type-check`: Phân tích tĩnh với PHPStan Level 8 (`./vendor/bin/phpstan analyse`)
- `npm run lint`: Kiểm tra chuẩn code PSR-12 & strict types với Laravel Pint (`./vendor/bin/pint --test`)
- `npm run format`: Tự động format code PHP (Pint) và JSON/MD (Prettier)

## Quy ước Commit (Conventional Commits)

Dự án sử dụng `commitlint` + `husky` để kiểm tra message commit theo chuẩn Conventional Commits:

- `feat: thêm module quản lý user`
- `fix: xử lý lỗi validate trường title`
- `docs: cập nhật hướng dẫn cài đặt`
- `chore: nâng cấp phiên bản phpstan`
