<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'id',
        'name',
        'name_en',
        'name_ja',
        'name_zh',
        'name_vi',
        'display_order',
    ];

    public function stores()
    {
        return $this->hasMany(Store::class, 'building_id');
    }

    /**
     * 번역된 건물 정보 가져오기
     */
    public function getTranslated($lang = 'ko')
    {
        if ($lang === 'ko') {
            return $this;
        }
        
        // DB에서 직접 가져오기
        $columnName = "name_{$lang}";
        
        if (!empty($this->$columnName)) {
            $this->translated_name = $this->$columnName;
        } else {
            $this->translated_name = $this->name;
        }
        
        return $this;
    }
}
