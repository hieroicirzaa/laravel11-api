<?php

namespace App\Docs;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(title="Laravel API", version="1.0.0")
 *
 * @OA\Server(
 *   url=L5_SWAGGER_CONST_HOST,
 *   description="Base URL"
 * )
 *
 * @OA\SecurityScheme(
 *   securityScheme="sanctum",
 *   type="http",
 *   scheme="bearer",
 *   bearerFormat="Token"
 * )
 */
final class OpenApi {}
