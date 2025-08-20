<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function perPage(Request $request, int $default = 10): int
    {
        $fromQuery  = (int) $request->query('per_page', 0);
        $fromHeader = (int) $request->header('X-Per-Page', 0);
        $perPage = $fromQuery ?: $fromHeader ?: $default;
        return max(1, min(200, $perPage));
    }
}
