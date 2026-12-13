<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Download extends Model
{
    protected $table = 'history';

    protected $fillable = [
        'user_id',
        'resource_type',
        'search_filters',
        'ip_address',
    ];

    protected $casts = [
        'search_filters' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
