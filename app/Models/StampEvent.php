<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\TranslationService;

class StampEvent extends Model
{
    protected $fillable = [
        'title', 'start_date', 'end_date', 'target_count',
        'reward_title', 'reward_text', 'is_active', 'complete_text',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function stores()
    {
        return $this->belongsToMany(Store::class, 'stamp_event_store', 'stamp_event_id', 'store_id')
            ->withPivot('display_order')
            ->withTimestamps()
            ->orderBy('stamp_event_store.display_order', 'asc');
    }

    /**
     * 번역된 스탬프 이벤트 정보 가져오기
     */
    public function getTranslated($lang = 'ko')
    {
        if ($lang === 'ko') {
            return $this;
        }

        $translator = app(TranslationService::class);

        // HTML 엔티티 디코딩 후 번역
        if ($this->title) {
            $decodedTitle = html_entity_decode($this->title, ENT_QUOTES, 'UTF-8');
            $this->translated_title = $translator->translate($decodedTitle, $lang);
        }

        if ($this->reward_title) {
            $decodedRewardTitle = html_entity_decode($this->reward_title, ENT_QUOTES, 'UTF-8');
            $this->translated_reward_title = $translator->translate($decodedRewardTitle, $lang);
        }

        if ($this->reward_text) {
            $decodedRewardText = html_entity_decode($this->reward_text, ENT_QUOTES, 'UTF-8');
            $this->translated_reward_text = $translator->translate($decodedRewardText, $lang);
        }

        if ($this->complete_text) {
            $decodedCompleteText = html_entity_decode($this->complete_text, ENT_QUOTES, 'UTF-8');
            $this->translated_complete_text = $translator->translate($decodedCompleteText, $lang);
        }

        return $this;
    }
}
