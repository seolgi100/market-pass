<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // URL 파라미터 또는 세션에서 언어 가져오기
        $locale = $request->input('lang', session('locale', 'ko'));
        
        // 지원하는 언어인지 확인
        $supportedLocales = ['ko', 'en', 'ja', 'zh', 'vi'];
        if (!in_array($locale, $supportedLocales)) {
            $locale = 'ko';
        }
        
        // 세션에 저장
        session(['locale' => $locale]);
        
        // Laravel 언어 설정
        app()->setLocale($locale);
        
        return $next($request);
    }
}
