<?php

namespace Tests\Unit;

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_it_adds_baseline_security_headers()
    {
        $request = Request::create('/', 'GET');
        $response = new Response();
        $middleware = new SecurityHeaders();

        $result = $middleware->handle($request, function () use ($response) {
            return $response;
        });

        $this->assertSame('nosniff', $result->headers->get('X-Content-Type-Options'));
        $this->assertSame(
            'strict-origin-when-cross-origin',
            $result->headers->get('Referrer-Policy')
        );
    }
}
