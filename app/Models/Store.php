<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\TranslationService;

class Store extends Model
{
    protected $fillable = [
        'qr_token',
        'building_id',
        'number',
        'name',
        'description',
        'category',
        'phone',
        'opening_hours',
        'payment_methods',
    ];

    protected $casts = [
        'number' => 'integer',
    ];

    // 관계: 점포는 하나의 동에 속함
    public function building()
    {
        return $this->belongsTo(Building::class, 'building_id');
    }

    // 관계: 점포는 하나의 카테고리에 속함
    public function categoryInfo()
    {
        return $this->belongsTo(Category::class, 'category');
    }

    // 관계: 점포는 여러 상품을 가짐
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // 관계: 점포는 여러 이미지를 가짐
    public function images()
    {
        return $this->hasMany(StoreImage::class);
    }

    // 접근자: 위치 정보 (예: "다동 15번")
    public function getLocationAttribute()
    {
        return $this->building->name . ' ' . $this->number . '번';
    }

    // 접근자: 그리드 행 계산 (8x10 그리드)
    public function getGridRowAttribute()
    {
        return floor(($this->number - 1) / 8);
    }

    // 접근자: 그리드 열 계산
    public function getGridColAttribute()
    {
        return ($this->number - 1) % 8;
    }

    /**
     * 결제 방식과의 관계
     */
    public function paymentMethods()
    {
        return $this->belongsToMany(
            PaymentMethod::class, 
            'store_payment_methods', 
            'store_id', 
            'payment_method_id'
        )->orderBy('display_order');
    }

    /**
     * 번역된 결제 방식 가져오기
     */
    public function getTranslatedPaymentMethods($lang = 'ko', $foreignersOnly = false)
    {
        $query = $this->paymentMethods();

        // 외국인만 사용 가능한 것만 필터링
        if ($foreignersOnly) {
            $query->where('available_for_foreigners', true);
        }

        return $query->get()->map(function($method) use ($lang) {
            return $method->getTranslatedName($lang);
        })->toArray();
    }

    /*
     * 번역된 점포 정보 가져오기
     */
    /**
     * 번역된 점포 정보 가져오기
     */
    public function getTranslated($lang = 'ko')
    {
        if ($lang === 'ko') {
            return $this;
        }

        $translator = app(TranslationService::class);

        // 점포명 번역
        $this->translated_name = $translator->translate($this->name, $lang);

         if ($this->description) {
            $decodedDescription = html_entity_decode($this->description, ENT_QUOTES, 'UTF-8');
            $this->translated_description = $translator->translate($decodedDescription, $lang);
        }

        // 결제 방식은 별도로 처리 (relation 사용)
        $this->translated_payment_methods = $this->getTranslatedPaymentMethods(
            $lang, 
            $foreignersOnly = true  // 외국어일 때는 외국인 사용 가능한 것만
        );

        return $this;
    }

    public function stampEvents()
    {
        return $this->belongsToMany(StampEvent::class, 'stamp_event_store')
            ->withPivot('display_order')
            ->withTimestamps();
    }

}
