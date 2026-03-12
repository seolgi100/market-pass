<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'id',
        'name',
        'name_en',
        'name_ja',
        'name_zh',
        'name_vi',
        'available_for_foreigners',
        'display_order'
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * 번역된 이름 가져오기
     */
    public function getTranslatedName($lang = 'ko')
    {
        if ($lang === 'ko') {
            return $this->name;
        }

        $column = "name_{$lang}";
        return $this->$column ?? $this->name;
    }

    /**
     * 점포와의 관계
     */
    public function stores()
    {
        return $this->belongsToMany(Store::class, 'store_payment_methods', 'payment_method_id', 'store_id');
    }
}