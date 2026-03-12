<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreImage extends Model
{
    protected $fillable = [
        'store_id',
        'image_path',
        'image_type',
        'display_order',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
