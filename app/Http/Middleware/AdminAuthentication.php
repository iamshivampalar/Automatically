<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthentication
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isAuthenticated($request)) {
            return $next($request);
        }

        if ($request->isMethod('POST') && $request->path() === 'admin/login') {
            return $this->attemptLogin($request);
        }

        return $this->showLoginForm($request);
    }

    private function isAuthenticated(Request $request): bool
    {
        return $request->session()->get('admin_authenticated') === true;
    }

    private function attemptLogin(Request $request): Response
    {
        $password = $request->input('password');
        $adminPassword = config('app.admin_password', env('ADMIN_PASSWORD', ''));

        if (empty($adminPassword)) {
            // If no admin password is configured, deny all access
            return response('Admin password not configured. Set ADMIN_PASSWORD in .env', 503);
        }

        if (hash_equals($adminPassword, $password)) {
            $request->session()->put('admin_authenticated', true);
            $request->session()->regenerate();

            $intended = $request->session()->pull('url.intended', '/');

            return redirect($intended);
        }

        return response()->view('auth.login', ['error' => 'Invalid password.'], 401);
    }

    private function showLoginForm(Request $request): Response
    {
        if ($request->path() !== 'admin/login') {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        return response()->view('auth.login', ['error' => null], 401);
    }
}
