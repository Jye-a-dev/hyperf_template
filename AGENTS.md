# AGENTS.md — Hyperf v3.1+ API Guidelines

## 1. Runtime & Type Safety

- Target **PHP 8.3+** and **Hyperf v3.1+**.
- Every PHP file MUST start with `declare(strict_types=1);`.
- Use constructor property promotion (`private readonly Service $service`) and `final readonly` classes for DTOs.
- All code must pass PHPStan Level 8 (`npm run type-check`) and Laravel Pint (`npm run lint`).

## 2. PHP 8 Attributes Only (No Legacy DocBlocks)

- **REQUIRED**: Use PHP 8 Attributes: `#[Controller]`, `#[GetMapping]`, `#[PostMapping]`, `#[PatchMapping]`, `#[DeleteMapping]`, `#[Inject]`, `#[RateLimit]`.
- **FORBIDDEN**: Legacy DocBlock annotations (`@Controller()`, `@Inject()`, `@GetMapping()`, `@PostMapping()`, `@Middleware()`). Never use `@var` or `@return` to replace real PHP type hints.

## 3. OpenAPI 3.1 / Swagger (Mandatory)

- Every new endpoint MUST include `OpenApi\Attributes` (`#[OA\Get]`, `#[OA\Post]`, `#[OA\Patch]`, `#[OA\Delete]`).
- Every new DTO and `FormRequest` MUST define `#[OA\Schema]` and `#[OA\Property]` attributes.
- Global `bearerAuth` security scheme is defined on `SwaggerController`; protected endpoints must declare `security: [['bearerAuth' => []]]`.

## 4. Module Architecture

- Organize features under `app/Modules/<Feature>/` with `Controller/`, `Service/`, `Dto/`, and `Request/`.
- Keep Controllers thin: delegate business logic to Services, validate input via `FormRequest`, and return `ApiResponse::success(...)` (`{ success, data, message, timestamp }`).
- Read configuration via `Hyperf\Support\env()` or config files; validate required env vars in `App\Config\EnvValidator`.

## 5. Verification Before Commit

- Run `npm run type-check` (`./vendor/bin/phpstan analyse`) and `npm run lint` (`./vendor/bin/pint --test`).
- Follow Conventional Commits (`feat:`, `fix:`, `chore:`, `docs:`, `refactor:`).
