<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SetAppTimezone
{
    public function handle(Request $request, Closure $next)
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set(config('app.timezone'));
        //Carbon::setTimezone('Asia/Jakarta');

        return $next($request);
    }
}
