<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\TranslationService;

class Product extends Model
{
    protected $fillable = [
        'store_id',
        'name',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * 이 상품에 포함된 재료들
     */
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'ingredient_product', 'product_id', 'ingredient_id')
            ->withPivot('note')
            ->withTimestamps()
            ->orderBy('ingredients.sort_order'); // 테이블명 명시
    }

    /**
     * 동물성 재료만
     */
    public function animalIngredients()
    {
        return $this->ingredients()->where('type', 'animal');
    }

    /**
     * 알레르기 재료만
     */
    public function allergenIngredients()
    {
        return $this->ingredients()->where('type', 'allergen');
    }

    /**
     * 번역된 상품 정보 가져오기
     */
    public function getTranslated($lang = 'ko')
    {
        if ($lang === 'ko') {
            return $this;
        }

        $translator = app(TranslationService::class);

        // 상품명 번역
        if ($this->name) {
            $decodedName = html_entity_decode($this->name, ENT_QUOTES, 'UTF-8');
            $this->translated_name = $translator->translate($decodedName, $lang);
        }

        return $this;
    }
}