<?php

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(title: "API Games", version: "1.0.0")]
#[OA\Server(url: "http://localhost:8000/api")]
class SwaggerConfig{}

