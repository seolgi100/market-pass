<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\TranslationService;

class Ingredient extends Model
{
    protected $fillable = [
        'type',
        'code',
        'name',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * 이 재료를 포함한 상품들
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'ingredient_product')
            ->withPivot('note')
            ->withTimestamps();
    }

    /**
     * 번역된 재료명 가져오기 (DB 컬럼 사용)
     */
    public function getTranslatedName($lang = 'ko')
    {
        return match($lang) {
            'ko' => $this->name,
            'en' => $this->name_en ?? $this->name,
            'ja' => $this->name_ja ?? $this->name,
            'zh' => $this->name_zh ?? $this->name,
            'vi' => $this->name_vi ?? $this->name,
            default => $this->name,
        };
    }

    /**
     * 타입별 재료 조회
     */
    public function scopeAnimal($query)
    {
        return $query->where('type', 'animal');
    }

    public function scopeAllergen($query)
    {
        return $query->where('type', 'allergen');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}