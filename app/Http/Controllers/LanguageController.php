<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TranslationService;
use Illuminate\Support\Str;


class LanguageController extends Controller
{
    protected $translationService;
    
    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
    }
    
    /**
     * 언어 설정 페이지
     */
    public function index()
    {
        $languages = $this->translationService->getSupportedLanguages();
        $currentLang = session('locale', 'ko');
        
        return view('language', compact('languages', 'currentLang'));
    }
    
    /**
     * 언어 변경
     */
    public function setLanguage(Request $request)
    {
        $lang = $request->input('lang', 'ko');
        
        // 지원하는 언어인지 확인
        $supportedLanguages = array_keys($this->translationService->getSupportedLanguages());
        if (!in_array($lang, $supportedLanguages)) {
            return redirect()->back()->with('error', 'Unsupported language');
        }
        
        // 세션에 저장
        session(['locale' => $lang]);
        
        return redirect()->back()->with('success', __('language_applied'));
    }
    /**
     * QR 진입 시 언어 선택 페이지 (next로 복귀)
     */
    public function pick(Request $request)
    {
        $languages = $this->translationService->getSupportedLanguages();
        $currentLang = session('locale', ''); // 일부러 빈값도 허용

        // 돌아갈 목적지 (없으면 홈)
        $next = $request->query('next', '/');

        // 외부 사이트로 튀는 open redirect 방지: 반드시 / 로 시작하게
        if (!Str::startsWith($next, '/')) $next = '/';

        return view('language-pick', compact('languages', 'currentLang', 'next'));
    }

    /**
     * 언어 저장 + next로 이동 (QR 플로우 전용)
     */
    public function apply(Request $request)
    {
        $lang = $request->input('lang', 'ko');
        $next = $request->input('next', '/');

        $supportedLanguages = array_keys($this->translationService->getSupportedLanguages());
        if (!in_array($lang, $supportedLanguages, true)) {
            $lang = 'ko';
        }

        session(['locale' => $lang]);

        if (!Str::startsWith($next, '/')) $next = '/';

        return redirect($next);
    }
}
