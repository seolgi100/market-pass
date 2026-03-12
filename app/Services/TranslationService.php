<?php

namespace App\Services;

use Google\Cloud\Translate\V2\TranslateClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    protected $translate;
    
    // 지원 언어 목록
    protected $supportedLanguages = [
        'ko' => ['name' => '한국어', 'flag' => '🇰🇷'],
        'en' => ['name' => 'English', 'flag' => '🇺🇸'],
        'ja' => ['name' => '日本語', 'flag' => '🇯🇵'],
        'zh' => ['name' => '中文', 'flag' => '🇨🇳'],
        'vi' => ['name' => 'Tiếng Việt', 'flag' => '🇻🇳']
    ];
    
    public function __construct()
    {
        $this->translate = new TranslateClient([
            'key' => config('services.google.translate_api_key')
        ]);
    }
    
    /**
     * 텍스트 번역 (캐싱 적용)
     */
    public function translate($text, $targetLang = 'en', $sourceLang = 'ko')
    {
        // 한국어면 그대로 반환
        if ($targetLang === 'ko') {
            return $text;
        }
        
        // 빈 값 체크
        if (empty($text)) {
            return $text;
        }
        
        // 캐시 키 생성
        $cacheKey = "translation_{$sourceLang}_{$targetLang}_" . md5($text);
        
        // 캐시에서 먼저 확인 (30일 보관)
        return Cache::remember($cacheKey, 60*60*24*30, function() use ($text, $targetLang, $sourceLang) {
            try {
                $result = $this->translate->translate($text, [
                    'source' => $sourceLang,
                    'target' => $targetLang,
                ]);
                
                return $result['text'];
            } catch (\Exception $e) {
                Log::error('Translation error: ' . $e->getMessage());
                return $text; // 에러시 원문 반환
            }
        });
    }
    
    /**
     * 지원 언어 목록 반환
     */
    public function getSupportedLanguages()
    {
        return $this->supportedLanguages;
    }
}