<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    // Allow your reverse proxy (or use specific IPs if you prefer)
    protected $proxies = '*';

    // Make sure proto/host/port are honored
    protected $headers = Request::HEADER_X_FORWARDED_ALL;
}
