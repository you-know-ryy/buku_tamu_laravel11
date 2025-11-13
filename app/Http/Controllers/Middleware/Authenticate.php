<?php
namespace App\Http\Middleware;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
class Authenticate extends Middleware
{

    protected function redirectTo($request)
{
    if (! $request->expectsJson()) {
        return '/'; // atau route('landing') jika Anda punya route landing
    }
}
}