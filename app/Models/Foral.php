<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foral extends Model
{
    protected $table = 'forals';

    protected $fillable = [
        'created_user_id',
        'edited_user_id',
        'issuer_id',
        'locality_id',
        'source',
        'volume',
        'item',
        'page',
        'ini_page',
        'end_page',
        'title',
        'date',
        'year',
        'diploma_family',
        'handwritten_source',
        'notes',
        'summary',
        'transcription',
    ];

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function editedUser()
    {
        return $this->belongsTo(User::class, 'edited_user_id');
    }

    public function issuer()
    {
        return $this->belongsTo(Issuer::class);
    }

    public function locality()
    {
        return $this->belongsTo(Locality::class);
    }
}
