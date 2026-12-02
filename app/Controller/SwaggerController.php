<?php

declare(strict_types=1);

namespace App\Controller;

use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Contract\ResponseInterface;
use OpenApi\Attributes as OA;
use OpenApi\Generator;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

#[OA\Info(
    version: '1.0.0',
    title: 'Hyperf API Template',
    description: 'Production-ready Hyperf v3.1+ REST API with OpenAPI 3.1, PHP 8 Attributes, and strict typing.',
)]
#[OA\Server(url: 'http://localhost:3000', description: 'Local Development')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
)]
#[Controller]
final class SwaggerController
{
    #[GetMapping(path: '/docs')]
    public function ui(ResponseInterface $response): PsrResponseInterface
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hyperf API Docs</title>
  <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css" />
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
  <script>
    window.ui = SwaggerUIBundle({
      url: '/openapi.json',
      dom_id: '#swagger-ui',
      presets: [SwaggerUIBundle.presets.apis, SwaggerUIBundle.SwaggerUIStandalonePreset],
      layout: 'BaseLayout',
    });
  </script>
</body>
</html>
HTML;

        return $response->html($html);
    }

    #[GetMapping(path: '/docs-json')]
    public function docsJson(ResponseInterface $response): PsrResponseInterface
    {
        return $this->openapiJson($response);
    }

    #[GetMapping(path: '/openapi.json')]
    public function openapiJson(ResponseInterface $response): PsrResponseInterface
    {
        $openapi = Generator::scan([BASE_PATH . '/app']);
        $json = $openapi !== null ? $openapi->toJson() : '{}';

        return $response->raw($json)->withHeader('Content-Type', 'application/json; charset=utf-8');
    }
}
