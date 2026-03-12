<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

class AdminBaseController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // 로그인/로그아웃 라우트는 통과
            if ($request->is('panel/login') || $request->is('panel/logout')) {
                return $next($request);
            }

            if (!$request->session()->get('is_admin')) {
                return redirect()->route('admin.login');
            }

            return $next($request);
        });
    }
}
