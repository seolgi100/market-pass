<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StampVisit extends Model
{
    protected $fillable = [
        'user_session','event_id','store_id','qr_token','visited_at'
    ];


    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(StampEvent::class, 'event_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
