<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    public $timestamps = false; // A tabela só utiliza downloaded_at[cite: 1]

    protected $fillable = [
        'user_id',
        'resource_type',
        'search_filters',
        'ip_address',
        'downloaded_at',
    ];

    protected $casts = [
        'search_filters' => 'array',
        'downloaded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
