<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Redirect;

class HandleRankMathRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = trim($request->path(), '/');

        // Check if legacy /product/{slug}
        if (str_starts_with($path, 'product/')) {
            $productSlug = substr($path, strlen('product/'));
            return redirect('/' . trim($productSlug, '/') . '/', 301);
        }

        // Lookup from cached redirect map instead of querying MySQL on every request
        $redirectMap = Cache::remember('rankmath.redirects.map', 3600, function () {
            $map = [];
            foreach (Redirect::all(['source_pattern', 'destination_url', 'status_code']) as $row) {
                $key = trim((string) $row->source_pattern, '/');
                if ($key !== '') {
                    $map[$key] = [
                        'dest' => $row->destination_url,
                        'code' => $row->status_code ?: 301,
                    ];
                }
            }
            return $map;
        });

        $redirect = $redirectMap[$path] ?? null;

        if ($redirect) {
            $destination = $redirect['dest'];
            if (!str_starts_with($destination, 'http://') && !str_starts_with($destination, 'https://')) {
                $destination = '/' . ltrim($destination, '/');
            }
            if (!str_ends_with($destination, '/') && !preg_match('/\.[a-zA-Z0-9]{2,5}$/', parse_url($destination, PHP_URL_PATH) ?? '')) {
                $destination = rtrim($destination, '/') . '/';
            }
            return redirect($destination, $redirect['code']);
        }

        return $next($request);
    }
}
